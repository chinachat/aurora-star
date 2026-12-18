<?php
/**
 * 后台登录入口随机码门禁。
 *
 * - 随机码使用 192 位随机数的十六进制表示（48 位十六进制字符）。
 * - 直接访问 wp-login.php 而不携带正确随机码时返回标准 404。
 * - 进入登录表单后使用短期 HttpOnly Cookie 记住已验证状态，登录表单提交
 *   不必在 action URL 中携带随机码；注销、正常退出后清除。
 * - 找回密码邮件链接（带有效 reset key）与受密码保护文章表单不受影响。
 * - 原生的评论登录链接、/wp-admin 未登录跳转在“公开页脚入口”开启时自动带随机码；
 *   关闭公开入口后，请使用主题设置页显示的入口链接登录。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AURORA_STAR_ADMIN_GATE_QUERY' ) ) {
	define( 'AURORA_STAR_ADMIN_GATE_QUERY', 'aurora_gate' );
}
if ( ! defined( 'AURORA_STAR_ADMIN_GATE_OPTION' ) ) {
	define( 'AURORA_STAR_ADMIN_GATE_OPTION', 'aurora_star_admin_gate_token' );
}
if ( ! defined( 'AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION' ) ) {
	define( 'AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION', 'aurora_star_admin_gate_public' );
}
if ( ! defined( 'AURORA_STAR_ADMIN_GATE_COOKIE' ) ) {
	define( 'AURORA_STAR_ADMIN_GATE_COOKIE', 'aurora_star_admin_gate' );
}

/**
 * 门禁是否启用。
 *
 * 可在 wp-config.php 中临时加入
 * `define( 'AURORA_STAR_DISABLE_ADMIN_GATE', true );` 以恢复原生登录页
 * （例如站点所有者遗失入口链接时用于紧急恢复）。
 *
 * @return bool
 */
function aurora_star_admin_gate_enabled() {
	if ( defined( 'AURORA_STAR_DISABLE_ADMIN_GATE' ) && AURORA_STAR_DISABLE_ADMIN_GATE ) {
		return false;
	}
	return (bool) apply_filters( 'aurora_star_admin_gate_enabled', true );
}

/**
 * 生成新的随机入口码。
 *
 * @return string 48 位十六进制字符串。
 */
function aurora_star_admin_gate_generate_token() {
	try {
		return bin2hex( random_bytes( 24 ) );
	} catch ( Throwable $e ) {
		// 极旧 / 异常的随机源环境回退；仍然只保留十六进制 48 位（192 bit）。
		return substr( hash( 'sha256', wp_generate_password( 64, true, true ) . microtime( true ) . wp_rand() ), 0, 48 );
	}
}

/**
 * 取得当前入口码；首次使用时自动生成并保存。
 *
 * @return string
 */
function aurora_star_admin_gate_token() {
	$token = get_option( AURORA_STAR_ADMIN_GATE_OPTION, '' );
	if ( is_string( $token ) && preg_match( '/^[a-f0-9]{48}$/', $token ) ) {
		return $token;
	}

	$new = aurora_star_admin_gate_generate_token();
	if ( add_option( AURORA_STAR_ADMIN_GATE_OPTION, $new, '', 'no' ) ) {
		return $new;
	}

	// 并发首次请求：以已成功写入的值为准，避免前后请求使用不同随机码。
	$existing = get_option( AURORA_STAR_ADMIN_GATE_OPTION, '' );
	if ( is_string( $existing ) && preg_match( '/^[a-f0-9]{48}$/', $existing ) ) {
		return $existing;
	}

	update_option( AURORA_STAR_ADMIN_GATE_OPTION, $new, false );
	return $new;
}

/**
 * 入口随机码是否匹配。
 *
 * @param mixed $candidate 请求中的随机码。
 * @return bool
 */
function aurora_star_admin_gate_token_valid( $candidate ) {
	if ( ! is_string( $candidate ) || '' === $candidate ) {
		return false;
	}
	return hash_equals( aurora_star_admin_gate_token(), $candidate );
}

/**
 * 是否在页脚向未登录访客公开后台入口。
 *
 * @return bool
 */
function aurora_star_admin_gate_footer_public_enabled() {
	return (bool) get_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, 1 );
}

/**
 * 带随机码的后台登录入口 URL。
 *
 * @return string
 */
function aurora_star_admin_gate_login_url() {
	$url = wp_login_url();
	if ( ! aurora_star_admin_gate_enabled() ) {
		return $url;
	}
	return add_query_arg( AURORA_STAR_ADMIN_GATE_QUERY, aurora_star_admin_gate_token(), $url );
}

/**
 * 给任意登录 URL 追加随机码。
 *
 * @param string $url 登录 URL。
 * @return string
 */
function aurora_star_admin_gate_add_token( $url ) {
	if ( ! aurora_star_admin_gate_enabled() ) {
		return $url;
	}
	return add_query_arg( AURORA_STAR_ADMIN_GATE_QUERY, aurora_star_admin_gate_token(), $url );
}

/**
 * 页脚实际输出的后台入口 URL；返回空串时不显示。
 *
 * 公开模式：未登录访客也能看到入口并登录；登录后的编辑者点击会直接转到后台。
 * 非公开模式：只对已登录且可编辑内容的用户显示；未登录访客看不到随机码。
 *
 * @return string
 */
function aurora_star_admin_gate_footer_url() {
	if ( ! aurora_star_admin_gate_enabled() ) {
		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
			return admin_url();
		}
		return '';
	}

	if ( is_user_logged_in() ) {
		return current_user_can( 'edit_posts' ) ? aurora_star_admin_gate_login_url() : '';
	}

	// 隐藏模式：已登录编辑者之外，仅对仍持有有效门禁 Cookie 的浏览器
	// 保留入口（例如登录会话过期但 12 小时门禁 Cookie 尚未过期）。
	return ( aurora_star_admin_gate_footer_public_enabled() || aurora_star_admin_gate_cookie_valid() )
		? aurora_star_admin_gate_login_url()
		: '';
}

/**
 * 门禁 Cookie 的值（不直接存原始随机码，使用 WordPress 盐值签名）。
 *
 * @return string
 */
function aurora_star_admin_gate_cookie_value() {
	return hash_hmac( 'sha256', 'aurora-star-admin-gate|' . aurora_star_admin_gate_token(), wp_salt( 'auth' ) );
}

/**
 * 记录已经通过随机码验证的短期 Cookie。
 *
 * @return void
 */
function aurora_star_admin_gate_remember() {
	$value = aurora_star_admin_gate_cookie_value();
	$args  = array(
		'expires'  => time() + 12 * HOUR_IN_SECONDS,
		'path'     => COOKIEPATH ? COOKIEPATH : '/',
		'domain'   => defined( 'COOKIE_DOMAIN' ) ? (string) COOKIE_DOMAIN : '',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	);
	if ( ! headers_sent() ) {
		setcookie( AURORA_STAR_ADMIN_GATE_COOKIE, $value, $args );
	}
	$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $value;
}

/**
 * 清除门禁 Cookie。
 *
 * @return void
 */
function aurora_star_admin_gate_clear_cookie() {
	$args = array(
		'expires'  => time() - YEAR_IN_SECONDS,
		'path'     => COOKIEPATH ? COOKIEPATH : '/',
		'domain'   => defined( 'COOKIE_DOMAIN' ) ? (string) COOKIE_DOMAIN : '',
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	);
	if ( ! headers_sent() ) {
		setcookie( AURORA_STAR_ADMIN_GATE_COOKIE, '', $args );
	}
	unset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );
}

/**
 * 当前请求是否携带有效的门禁 Cookie。
 *
 * @return bool
 */
function aurora_star_admin_gate_cookie_valid() {
	if ( empty( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] ) || ! is_string( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] ) ) {
		return false;
	}
	return hash_equals( aurora_star_admin_gate_cookie_value(), $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );
}

/**
 * 输出与普通 404 一致的响应并结束请求。
 *
 * @return void
 */
function aurora_star_admin_gate_not_found() {
	status_header( 404 );
	nocache_headers();
	if ( ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
	wp_die(
		esc_html__( '页面不存在。', 'aurora-star' ),
		esc_html__( '404 Not Found', 'aurora-star' ),
		array(
			'response'  => 404,
			'back_link' => false,
		)
	);
}

/**
 * 校验 wp-login.php 请求。
 *
 * 允许不涉及账号密码暴破的流程（受密码保护文章、退出、邮件确认），
 * 以及携带有效 reset key 的邮件重置链接；其余请求必须带正确随机码或
 * 已通过验证的门禁 Cookie，否则原样返回 404。
 *
 * @return void
 */
function aurora_star_admin_gate_login_init() {
	if ( ! aurora_star_admin_gate_enabled() ) {
		return;
	}

	$action = isset( $GLOBALS['action'] ) && is_string( $GLOBALS['action'] ) ? $GLOBALS['action'] : 'login';

	// 这些入口本身由核心 nonce / 一次性 key / 密码保护机制保护，不是登录密码暴破面。
	if ( in_array( $action, array( 'postpass', 'logout', 'confirmaction', 'confirm_admin_email' ), true ) ) {
		return;
	}

	// 密码重置邮件：只有有效 key + login 才放行，并视为已通过入口验证，
	// 这样重置完成后的“登录”链接不会落入 404。
	if ( in_array( $action, array( 'resetpass', 'rp' ), true ) && isset( $_GET['key'], $_GET['login'] ) && is_string( $_GET['key'] ) && is_string( $_GET['login'] ) && function_exists( 'check_password_reset_key' ) ) {
		$reset_user = check_password_reset_key( wp_unslash( $_GET['key'] ), wp_unslash( $_GET['login'] ) );
		if ( ! is_wp_error( $reset_user ) ) {
			aurora_star_admin_gate_remember();
			return;
		}
	}

	if ( aurora_star_admin_gate_cookie_valid() ) {
		return;
	}

	$provided = isset( $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] ) && is_string( $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] )
		? wp_unslash( $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] )
		: '';

	if ( aurora_star_admin_gate_token_valid( $provided ) ) {
		aurora_star_admin_gate_remember();

		// 已登录的编辑者点开页脚入口时直接进入后台。
		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) && in_array( $action, array( 'login', '' ), true ) && empty( $_REQUEST['redirect_to'] ) ) {
			wp_safe_redirect( admin_url() );
			exit;
		}

		// GET 验证成功后重定向到不带随机码的地址，避免随机码停留在地址栏 /
		// 页面中的链接或被登录页加载的第三方资源作为 Referer 带走。
		if ( isset( $_SERVER['REQUEST_METHOD'] ) && in_array( strtoupper( (string) $_SERVER['REQUEST_METHOD'] ), array( 'GET', 'HEAD' ), true ) ) {
			$target = remove_query_arg( AURORA_STAR_ADMIN_GATE_QUERY, wp_unslash( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '/wp-login.php' ) );
			wp_safe_redirect( $target );
			exit;
		}
		return;
	}

	aurora_star_admin_gate_not_found();
}
add_action( 'login_init', 'aurora_star_admin_gate_login_init', 1 );

/**
 * 公开页脚入口开启时，为 WordPress 生成的登录 URL 自动附带随机码，
 * 保证评论登录链接、/wp-admin 未登录跳转等正常可用。
 *
 * @param string $login_url 登录 URL。
 * @return string
 */
function aurora_star_admin_gate_filter_login_url( $login_url ) {
	if ( ! aurora_star_admin_gate_enabled() || ! aurora_star_admin_gate_footer_public_enabled() ) {
		return $login_url;
	}
	return aurora_star_admin_gate_add_token( $login_url );
}
add_filter( 'login_url', 'aurora_star_admin_gate_filter_login_url' );

/**
 * 注销后如回到登录页，确保跳转目标带随机码，避免退出后立刻 404。
 *
 * @param string $redirect_to           目标 URL。
 * @param string $requested_redirect_to 用户请求的目标 URL。
 * @return string
 */
function aurora_star_admin_gate_logout_redirect( $redirect_to, $requested_redirect_to = '' ) {
	if ( ! aurora_star_admin_gate_enabled() ) {
		return $redirect_to;
	}
	$target = '' === (string) $redirect_to ? wp_login_url() : (string) $redirect_to;
	if ( false !== strpos( $target, 'wp-login.php' ) ) {
		return aurora_star_admin_gate_add_token( $target );
	}
	return $redirect_to;
}
add_filter( 'logout_redirect', 'aurora_star_admin_gate_logout_redirect', 10, 2 );

/**
 * 注销时清除门禁 Cookie；如重定向回登录页会由带码 URL 重新验证。
 *
 * @return void
 */
function aurora_star_admin_gate_logout_cleanup() {
	aurora_star_admin_gate_clear_cookie();
}
add_action( 'wp_logout', 'aurora_star_admin_gate_logout_cleanup' );

/**
 * 重新生成随机码，使旧的登录入口与旧门禁 Cookie 全部失效。
 *
 * @return string 新随机码。
 */
function aurora_star_admin_gate_rotate_token() {
	$token = aurora_star_admin_gate_generate_token();
	update_option( AURORA_STAR_ADMIN_GATE_OPTION, $token, false );
	aurora_star_admin_gate_clear_cookie();
	return $token;
}

/**
 * 处理主题设置页保存的“公开显示”设置 / 重新生成随机码。
 *
 * @return void
 */
function aurora_star_admin_gate_handle_manage() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( '你没有权限管理后台入口。', 'aurora-star' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'aurora_star_admin_gate_manage', 'aurora_star_admin_gate_nonce' );

	$task   = isset( $_POST['aurora_gate_task'] ) ? sanitize_key( wp_unslash( $_POST['aurora_gate_task'] ) ) : 'save';
	$public = isset( $_POST['aurora_star_admin_gate_public'] ) && '1' === sanitize_key( wp_unslash( $_POST['aurora_star_admin_gate_public'] ) ) ? 1 : 0;
	update_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, $public, false );

	$notice = 'saved';
	if ( 'rotate' === $task ) {
		aurora_star_admin_gate_rotate_token();
		$notice = 'rotated';
	}

	wp_safe_redirect(
		add_query_arg(
			'aurora_gate_notice',
			$notice,
			admin_url( 'admin.php?page=aurora-star-settings' )
		)
	);
	exit;
}
add_action( 'admin_post_aurora_star_admin_gate_manage', 'aurora_star_admin_gate_handle_manage' );

/**
 * 主题设置页的“后台登录入口”面板。
 *
 * @return void
 */
function aurora_star_render_admin_gate_panel() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$public = aurora_star_admin_gate_footer_public_enabled();
	$notice = isset( $_GET['aurora_gate_notice'] ) ? sanitize_key( wp_unslash( $_GET['aurora_gate_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'rotated' === $notice ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( '后台入口随机码已重新生成，旧入口链接已全部失效。', 'aurora-star' ) . '</p></div>';
	} elseif ( 'saved' === $notice ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( '后台入口显示设置已保存。', 'aurora-star' ) . '</p></div>';
	}
	?>
	<h2 style="margin-top: 32px;"><?php esc_html_e( '后台登录入口', 'aurora-star' ); ?></h2>
	<?php if ( ! aurora_star_admin_gate_enabled() ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( '后台入口随机码门禁当前已通过常量 / 过滤器禁用，wp-login.php 恢复为 WordPress 原生行为。', 'aurora-star' ); ?></p></div>
	<?php endif; ?>
	<table class="widefat striped" style="max-width: 860px;">
		<tbody>
			<tr>
				<th style="width: 160px;"><?php esc_html_e( '入口链接', 'aurora-star' ); ?></th>
				<td>
					<input type="text" readonly class="large-text code" value="<?php echo esc_attr( aurora_star_admin_gate_login_url() ); ?>" onclick="this.select();" aria-label="<?php esc_attr_e( '后台登录入口链接', 'aurora-star' ); ?>" />
					<p class="description">
						<?php esc_html_e( '这是带随机码的登录入口。关闭“公开页脚入口”后，未登录访客直接访问 wp-login.php 会得到 404；请把本链接加入书签或妥善保存，不要公开张贴。', 'aurora-star' ); ?>
					</p>
				</td>
			</tr>
		</tbody>
	</table>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width: 860px; margin-top: 14px;">
		<input type="hidden" name="action" value="aurora_star_admin_gate_manage" />
		<?php wp_nonce_field( 'aurora_star_admin_gate_manage', 'aurora_star_admin_gate_nonce' ); ?>
		<p>
			<label>
				<input type="checkbox" name="aurora_star_admin_gate_public" value="1" <?php checked( $public ); ?> />
				<?php esc_html_e( '在页脚向所有未登录访客显示后台入口（随机码会出现在公开 HTML 中）', 'aurora-star' ); ?>
			</label>
		</p>
		<p class="description">
			<?php esc_html_e( '为了真正隐藏后台登录地址，建议取消勾选：此时只有已登录的编辑者能在页脚看到后台入口；未登录时请使用上面的链接。开启会暴露随机码，只建议作为降低通用扫描命中率的辅助手段。', 'aurora-star' ); ?>
		</p>
		<p>
			<button type="submit" name="aurora_gate_task" value="save" class="button button-primary"><?php esc_html_e( '保存显示设置', 'aurora-star' ); ?></button>
			<button type="submit" name="aurora_gate_task" value="rotate" class="button button-link-delete" onclick="return confirm('<?php echo esc_js( __( '重新生成后旧入口链接会立即失效，确定继续？', 'aurora-star' ) ); ?>');"><?php esc_html_e( '重新生成随机码', 'aurora-star' ); ?></button>
		</p>
	</form>
	<?php
}
