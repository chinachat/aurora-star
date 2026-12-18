<?php
/**
 * 文章置顶：沿用 WordPress 原生 sticky 数据，提供后台快捷开关与状态展示。
 *
 * 置顶读写统一通过 stick_post() / unstick_post()，所以核心编辑器的
 * “置顶”设置、REST 的 sticky 字段和本主题的后台列完全兼容。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 当前用户是否可以切换文章置顶状态。
 *
 * 与 WordPress 核心 REST 的 sticky 权限保持一致：需要能编辑其他文章
 * 且能发布文章；普通 Author / Contributor 只能看到只读置顶状态。
 *
 * @param int $post_id 文章 ID。
 * @return bool
 */
function aurora_star_can_toggle_sticky( $post_id ) {
	$pto = get_post_type_object( 'post' );
	$post = get_post( $post_id );
	if ( ! $pto || ! $post || 'post' !== $post->post_type || in_array( $post->post_status, array( 'trash', 'auto-draft' ), true ) ) {
		return false;
	}

	return current_user_can( 'edit_post', $post_id )
		&& current_user_can( $pto->cap->edit_others_posts )
		&& current_user_can( $pto->cap->publish_posts );
}

/**
 * 切换一篇文章的置顶状态。
 *
 * @param int $post_id 文章 ID。
 * @return bool|WP_Error 成功时返回切换后的状态（true=已置顶），失败返回 WP_Error。
 */
function aurora_star_toggle_sticky_post( $post_id ) {
	$post_id = absint( $post_id );
	$post    = $post_id ? get_post( $post_id ) : null;
	if ( ! $post || 'post' !== $post->post_type || in_array( $post->post_status, array( 'trash', 'auto-draft' ), true ) ) {
		return new WP_Error( 'aurora_star_invalid_post', __( '无效的文章。', 'aurora-star' ), array( 'status' => 400 ) );
	}

	if ( ! aurora_star_can_toggle_sticky( $post_id ) ) {
		return new WP_Error( 'aurora_star_sticky_forbidden', __( '你没有权限置顶这篇文章。', 'aurora-star' ), array( 'status' => 403 ) );
	}

	$was_sticky = is_sticky( $post_id );
	if ( $was_sticky ) {
		unstick_post( $post_id );
	} else {
		stick_post( $post_id );
	}

	return ! $was_sticky;
}

/**
 * 处理后台列表的置顶 / 取消置顶表单。
 *
 * @return void
 */
function aurora_star_handle_toggle_sticky() {
	$raw_id = isset( $_POST['post_id'] ) ? wp_unslash( $_POST['post_id'] ) : 0; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$post_id = is_scalar( $raw_id ) ? absint( $raw_id ) : 0;
	$raw_nonce = isset( $_POST['_aurora_star_sticky_nonce'] ) ? wp_unslash( $_POST['_aurora_star_sticky_nonce'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$nonce   = is_string( $raw_nonce ) ? sanitize_text_field( $raw_nonce ) : '';

	if ( ! $post_id || ! wp_verify_nonce( $nonce, 'aurora_star_toggle_sticky_' . $post_id ) ) {
		wp_die( esc_html__( '安全校验失败，请返回重试。', 'aurora-star' ), '', array( 'response' => 403 ) );
	}

	$result = aurora_star_toggle_sticky_post( $post_id );
	if ( is_wp_error( $result ) ) {
		wp_die( esc_html( $result->get_error_message() ), '', array( 'response' => (int) $result->get_error_data()['status'] ) );
	}

	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = admin_url( 'edit.php?post_type=post' );
	}
	$redirect = remove_query_arg( 'aurora_sticky', $redirect );
	$redirect = add_query_arg( 'aurora_sticky', $result ? '1' : '0', $redirect );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_aurora_star_toggle_sticky', 'aurora_star_handle_toggle_sticky' );

/**
 * 后台文章列表增加“置顶”列。
 *
 * @param array $columns 原有列。
 * @return array
 */
function aurora_star_sticky_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['aurora_star_sticky'] = __( '置顶', 'aurora-star' );
		}
	}
	return $out;
}
add_filter( 'manage_post_posts_columns', 'aurora_star_sticky_columns' );

/**
 * 输出置顶列内容。
 *
 * @param string $column  列名。
 * @param int    $post_id 文章 ID。
 * @return void
 */
function aurora_star_sticky_column_content( $column, $post_id ) {
	if ( 'aurora_star_sticky' !== $column ) {
		return;
	}

	$post_id = (int) $post_id;
	$sticky  = is_sticky( $post_id );
	$title   = get_the_title( $post_id );

	if ( aurora_star_can_toggle_sticky( $post_id ) ) {
		$label = sprintf(
			/* translators: %s: 文章标题。 */
			__( '置顶《%s》', 'aurora-star' ),
			$title
		);
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="aurora-sticky-form">
			<input type="hidden" name="action" value="aurora_star_toggle_sticky" />
			<input type="hidden" name="post_id" value="<?php echo (int) $post_id; ?>" />
			<?php wp_nonce_field( 'aurora_star_toggle_sticky_' . $post_id, '_aurora_star_sticky_nonce', false ); ?>
			<button type="submit" class="aurora-sticky-toggle<?php echo $sticky ? ' is-sticky' : ''; ?>" aria-pressed="<?php echo $sticky ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $label ); ?>">
				<span class="dashicons <?php echo $sticky ? 'dashicons-star-filled' : 'dashicons-star-empty'; ?>" aria-hidden="true"></span>
				<span class="aurora-sticky-state"><?php echo $sticky ? esc_html__( '已置顶', 'aurora-star' ) : esc_html__( '置顶', 'aurora-star' ); ?></span>
			</button>
		</form>
		<?php
		return;
	}
	?>
	<span class="aurora-sticky-readonly<?php echo $sticky ? ' is-sticky' : ''; ?>">
		<span class="dashicons <?php echo $sticky ? 'dashicons-star-filled' : 'dashicons-star-empty'; ?>" aria-hidden="true"></span>
		<span><?php echo $sticky ? esc_html__( '已置顶', 'aurora-star' ) : esc_html__( '未置顶', 'aurora-star' ); ?></span>
	</span>
	<?php
}
add_action( 'manage_post_posts_custom_column', 'aurora_star_sticky_column_content', 10, 2 );

/**
 * 置顶操作后的后台提示。
 *
 * @return void
 */
function aurora_star_sticky_admin_notice() {
	$state = isset( $_GET['aurora_sticky'] ) ? sanitize_key( wp_unslash( $_GET['aurora_sticky'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! in_array( $state, array( '0', '1' ), true ) ) {
		return;
	}
	$message = '1' === $state ? __( '文章已置顶。', 'aurora-star' ) : __( '已取消文章置顶。', 'aurora-star' );
	echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $message ) . '</p></div>';
}
add_action( 'admin_notices', 'aurora_star_sticky_admin_notice' );

/**
 * 只在文章列表页加载置顶列样式。
 *
 * @param string $hook 当前后台页面。
 * @return void
 */
function aurora_star_sticky_admin_assets( $hook ) {
	if ( 'edit.php' !== $hook || ! function_exists( 'get_current_screen' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_style(
		'aurora-star-admin-sticky',
		AURORA_STAR_URI . '/assets/css/admin-sticky.css',
		array( 'dashicons' ),
		AURORA_STAR_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'aurora_star_sticky_admin_assets' );
