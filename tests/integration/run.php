<?php
/**
 * WordPress 集成回归测试。
 *
 * 运行方式：
 *   wp --path=/path/to/wordpress eval-file wp-content/themes/aurora-star/tests/integration/run.php
 *
 * 脚本会自行创建 Author / Contributor / Administrator 测试数据，不依赖主题演示数据。
 * 需要 WordPress 已加载主题（aurora-star）且当前使用 PHP 7.4+。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$GLOBALS['aurora_it_count'] = 0;

/**
 * 断言。
 *
 * @param bool   $condition 条件。
 * @param string $message   描述。
 * @return void
 */
function aurora_it_assert( $condition, $message ) {
	$GLOBALS['aurora_it_count']++;
	if ( ! $condition ) {
		throw new RuntimeException( 'Integration test failed: ' . $message );
	}
}

/**
 * 断言全等。
 *
 * @param mixed  $expected 期望。
 * @param mixed  $actual   实际。
 * @param string $message  描述。
 * @return void
 */
function aurora_it_same( $expected, $actual, $message ) {
	aurora_it_assert( $expected === $actual, $message . ' (expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . ')' );
}

/**
 * 断言文本包含子串。
 *
 * @param string $needle   子串。
 * @param string $haystack 文本。
 * @param string $message  描述。
 * @return void
 */
function aurora_it_contains( $needle, $haystack, $message ) {
	aurora_it_assert( false !== strpos( (string) $haystack, (string) $needle ), $message . ' (missing ' . $needle . ')' );
}

/**
 * 创建一个带唯一登录名的测试用户。
 *
 * @param string $role 角色。
 * @return int
 */
function aurora_it_user( $role ) {
	$suffix = strtolower( wp_generate_password( 7, false ) );
	$id     = wp_create_user( 'aurora_it_' . $role . '_' . $suffix, 'test-password-' . $suffix, $role . '-' . $suffix . '@example.test' );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	$user = new WP_User( $id );
	$user->set_role( $role );
	return (int) $id;
}

/**
 * 取得管理员 ID。
 *
 * @return int
 */
function aurora_it_admin_id() {
	$admins = get_users(
		array(
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		)
	);
	if ( empty( $admins ) ) {
		throw new RuntimeException( 'No administrator account found for integration tests.' );
	}
	return (int) $admins[0];
}

/**
 * 通过 REST 导入一段 Markdown。
 *
 * @param int   $user_id 当前操作用户。
 * @param array $payload 请求参数。
 * @return array{response:WP_REST_Response,data:mixed}
 */
function aurora_it_import( $user_id, $payload ) {
	wp_set_current_user( $user_id );
	$request = new WP_REST_Request( 'POST', '/mdp/v1/import' );
	$request->set_header( 'content-type', 'application/json' );
	$request->set_body( wp_json_encode( $payload ) );
	$response = rest_do_request( $request );
	return array(
		'response' => $response,
		'data'     => $response->get_data(),
	);
}

/**
 * 模拟前台 singular 请求对正文应用 the_content 过滤器。
 *
 * @param int $post_id 文章 ID。
 * @return string
 */
function aurora_it_render_singular( $post_id ) {
	$old_query = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;
	$old_post  = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
	$query     = new WP_Query(
		array(
			'p'         => $post_id,
			'post_type' => 'post',
		)
	);
	if ( empty( $query->posts ) ) {
		return '';
	}
	$GLOBALS['wp_query'] = $query;
	$GLOBALS['post']     = $query->posts[0];
	setup_postdata( $GLOBALS['post'] );
	$html = apply_filters( 'the_content', $query->posts[0]->post_content );
	$GLOBALS['wp_query'] = $old_query;
	$GLOBALS['post']     = $old_post;
	if ( $old_post instanceof WP_Post ) {
		setup_postdata( $old_post );
	}
	return $html;
}

$admin_id      = aurora_it_admin_id();
$author_id     = aurora_it_user( 'author' );
$contributor_id = aurora_it_user( 'contributor' );
$suffix        = strtolower( wp_generate_password( 6, false ) );
$plugin        = Mdp_Plugin::instance();

echo "1. REST metadata / preview / front-end trust boundary\n";
wp_set_current_user( $author_id );
$author_post = wp_insert_post(
	array(
		'post_title'   => 'Integration Author Post ' . $suffix,
		'post_content' => 'ORIGINAL',
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => $author_id,
	),
	true
);
aurora_it_assert( ! is_wp_error( $author_post ), 'Author can create a post' );
$author_post = (int) $author_post;

$payload = '<img src=x onerror="window.__auroraXss=1">';
$request = new WP_REST_Request( 'POST', '/wp/v2/posts/' . $author_post );
$request->set_header( 'content-type', 'application/json' );
$request->set_body(
	wp_json_encode(
		array(
			'content' => '',
			'meta'    => array(
				'_mdp_markdown' => $payload,
				'_mdp_enabled'  => '1',
				'_mdp_toc'      => $payload,
			),
		)
	)
);
$response = rest_do_request( $request );
aurora_it_same( 200, $response->get_status(), 'core REST update still succeeds for own post' );
aurora_it_assert( false === strpos( (string) get_post_meta( $author_post, '_mdp_markdown', true ), 'onerror' ), 'REST cannot write executable Markdown source' );
aurora_it_assert( false === strpos( (string) get_post_meta( $author_post, '_mdp_toc', true ), 'onerror' ), 'REST cannot write executable TOC meta' );

// 模拟历史版本 / 其他代码路径已经写入原始 meta，验证读取和输出端仍安全。
update_post_meta( $author_post, '_mdp_markdown', $payload );
update_post_meta( $author_post, '_mdp_enabled', '1' );
update_post_meta( $author_post, '_mdp_toc', $payload ); // registered sanitize_callback should filter this.
aurora_it_assert( false === strpos( (string) get_post_meta( $author_post, '_mdp_toc', true ), 'onerror' ), 'registered TOC meta sanitize_callback filters raw update' );
wp_update_post( wp_slash( array( 'ID' => $author_post, 'post_content' => '' ) ) );
$frontend = aurora_it_render_singular( $author_post );
aurora_it_assert( '' !== $frontend, 'front-end fallback produces content' );
aurora_it_assert( false === strpos( $frontend, 'onerror' ), 'front-end empty-content fallback applies KSES to raw Markdown meta' );

// 即使有人绕过 sanitize_meta 直接写库，[mdp_toc] 输出也必须再次过滤。
global $wpdb;
wp_update_post( wp_slash( array( 'ID' => $author_post, 'post_content' => '[mdp_toc]' ) ) );
delete_post_meta( $author_post, '_mdp_toc' );
$wpdb->insert(
	$wpdb->postmeta,
	array(
		'post_id'    => $author_post,
		'meta_key'   => '_mdp_toc',
		'meta_value' => $payload,
	)
);
wp_cache_delete( $author_post, 'post_meta' );
$frontend = aurora_it_render_singular( $author_post );
aurora_it_assert( false === strpos( $frontend, 'onerror' ), '[mdp_toc] output filters legacy raw TOC meta even when inserted directly into the database' );

wp_set_current_user( $admin_id );
$preview = new WP_REST_Request( 'POST', '/mdp/v1/preview' );
$preview->set_header( 'content-type', 'application/json' );
$preview->set_body( wp_json_encode( array( 'markdown' => $payload ) ) );
$preview_response = rest_do_request( $preview );
aurora_it_same( 200, $preview_response->get_status(), 'preview endpoint responds' );
aurora_it_assert( false === strpos( (string) $preview_response->get_data()['html'], 'onerror' ), 'admin preview of untrusted Markdown is KSES-filtered' );

// 管理员重新保存 / 批量重渲染低权限作者的原文时，也必须继续过滤。
$plugin->editor->render_post( $author_post, $payload );
aurora_it_assert( false === strpos( (string) get_post_field( 'post_content', $author_post ), 'onerror' ), 'admin re-render of an Author post does not trust its raw HTML' );

echo "2. Import authorization / protected metadata / timestamp / slashing\n";
$target_slug = 'aurora-it-admin-target-' . $suffix;
$target_id   = wp_insert_post(
	array(
		'post_title'   => 'Admin owned integration target ' . $suffix,
		'post_name'    => $target_slug,
		'post_content' => 'ADMIN ORIGINAL CONTENT',
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => $admin_id,
	),
	true
);
$target_id = (int) $target_id;

$overwrite = aurora_it_import(
	$contributor_id,
	array(
		'content'   => "---\ntitle: OVERWRITTEN\nslug: {$target_slug}\n---\n\nATTACKER CONTENT\n",
		'duplicate' => 'update',
		'author'    => $contributor_id,
		'status'    => 'pending',
	)
);
aurora_it_same( 200, $overwrite['response']->get_status(), 'import request returns envelope' );
aurora_it_same( 'error', $overwrite['data']['results'][0]['status'], 'Contributor cannot update another user\'s post' );
$target_after = get_post( $target_id );
aurora_it_same( 'ADMIN ORIGINAL CONTENT', trim( $target_after->post_content ), 'admin post content is unchanged after unauthorized update attempt' );
aurora_it_same( 'publish', $target_after->post_status, 'admin post status is unchanged after unauthorized update attempt' );
aurora_it_same( $admin_id, (int) $target_after->post_author, 'admin post author is unchanged' );

$author_page = aurora_it_import(
	$author_id,
	array(
		'content'   => "---\ntitle: Unauthorized page {$suffix}\n---\n\nPAGE BODY\n",
		'post_type' => 'page',
		'status'    => 'publish',
	)
);
aurora_it_same( 'error', $author_page['data']['results'][0]['status'], 'Author cannot publish a page despite publish_posts' );

$contrib_page = aurora_it_import(
	$contributor_id,
	array(
		'content'   => "---\ntitle: Unauthorized contributor page {$suffix}\n---\n\nPAGE BODY\n",
		'post_type' => 'page',
		'status'    => 'draft',
	)
);
aurora_it_same( 'error', $contrib_page['data']['results'][0]['status'], 'Contributor cannot create a page' );

$spoof = aurora_it_import(
	$contributor_id,
	array(
		'content' => "---\ntitle: Spoofed author {$suffix}\n---\n\nBODY\n",
		'author'  => $admin_id,
	)
);
aurora_it_same( 'error', $spoof['data']['results'][0]['status'], 'Contributor cannot attribute content to an administrator' );

$meta_import = aurora_it_import(
	$contributor_id,
	array(
		'content' => "---\ntitle: Meta policy {$suffix}\nmeta__wp_page_template: attacker.php\nmeta_public_note: <b>hello</b>\n---\n\nBODY\n",
		'status'  => 'draft',
	)
);
aurora_it_same( 'created', $meta_import['data']['results'][0]['status'], 'Contributor creates own draft with public metadata' );
$meta_post_id = (int) $meta_import['data']['results'][0]['post_id'];
aurora_it_same( '', (string) get_post_meta( $meta_post_id, '_wp_page_template', true ), 'protected underscore metadata is not writable through front matter' );
aurora_it_same( 'hello', (string) get_post_meta( $meta_post_id, 'public_note', true ), 'public metadata is sanitized and stored' );

wp_set_current_user( $admin_id );
$backslash = aurora_it_import(
	$admin_id,
	array(
		'content' => "---\ntitle: Backslash integration {$suffix}\n---\n\n```js\nconst re = /\\d+\\s*/;\n```\n",
		'status'  => 'draft',
	)
);
$backslash_id = (int) $backslash['data']['results'][0]['post_id'];
aurora_it_assert( false !== strpos( (string) get_post_meta( $backslash_id, '_mdp_markdown', true ), '\\d+' ), 'source meta preserves regex backslashes' );
aurora_it_assert( false !== strpos( (string) get_post_field( 'post_content', $backslash_id ), '\\d+' ), 'rendered HTML preserves regex backslashes' );

$old_timezone = get_option( 'timezone_string' );
$old_gmt      = get_option( 'gmt_offset' );
update_option( 'timezone_string', 'Asia/Shanghai' );
update_option( 'gmt_offset', 8 );
try {
	$dated = aurora_it_import(
		$admin_id,
		array(
			'content' => "---\ntitle: Timezone integration {$suffix}\ndate: 2024-05-20 10:00:00\n---\n\nBODY\n",
			'status'  => 'draft',
		)
	);
	$dated_id = (int) $dated['data']['results'][0]['post_id'];
	aurora_it_same( '2024-05-20 10:00:00', get_post( $dated_id )->post_date, 'naive front matter date is interpreted in the site timezone without double offset' );
} finally {
	update_option( 'timezone_string', $old_timezone );
	update_option( 'gmt_offset', $old_gmt );
}

echo "3. TOC / password / cache / rerender / privacy\n";
$password_post = wp_insert_post(
	array(
		'post_title'    => 'Password TOC integration ' . $suffix,
		'post_status'   => 'publish',
		'post_type'     => 'post',
		'post_author'   => $admin_id,
		'post_password' => 'integration-secret',
		'post_content'  => '<h2 id="private-heading">PRIVATE HEADING ' . $suffix . '</h2><p>' . str_repeat( 'protected body text ', 30 ) . '</p>',
	),
	true
);
wp_set_current_user( 0 );
aurora_it_same( '', aurora_star_toc( $password_post ), 'password-protected post returns no TOC while locked' );

$toc_post = wp_insert_post(
	array(
		'post_title'   => 'TOC attrs integration ' . $suffix,
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => $admin_id,
		'post_content' => '<h2 id="alpha">ALPHA</h2><p>first</p><h3 id="beta">BETA</h3><p>second</p>',
	),
	true
);
update_post_meta( $toc_post, '_mdp_toc', '<nav class="cached-default">DEFAULT CACHE</nav>' );
$GLOBALS['post'] = get_post( $toc_post );
setup_postdata( $GLOBALS['post'] );
$custom_toc = do_shortcode( '[mdp_toc title="Custom TOC" min="2" max="2"]' );
aurora_it_contains( 'Custom TOC', $custom_toc, 'TOC shortcode applies title override even when cache meta exists' );
aurora_it_contains( 'ALPHA', $custom_toc, 'TOC shortcode includes H2' );
aurora_it_assert( false === strpos( $custom_toc, 'BETA' ), 'TOC shortcode applies max level override' );
$markdown_no_toc = do_shortcode( '[markdown toc="false"]' . "\n## NO TOC\n\ntext\n" . '[/markdown]' );
aurora_it_assert( false === strpos( $markdown_no_toc, 'mdp-toc' ), '[markdown toc="false"] disables TOC generation' );
$unclosed_md = str_repeat( '[markdown]', 30000 );
$start       = microtime( true );
$scanned     = $plugin->shortcodes->pre_render_markdown_blocks( $unclosed_md );
$elapsed     = microtime( true ) - $start;
aurora_it_same( $unclosed_md, $scanned, 'unclosed [markdown] payload is left untouched' );
aurora_it_assert( $elapsed < 1.5, 'unclosed [markdown] scanning stays linear (took ' . round( $elapsed, 3 ) . 's)' );
$fenced_shortcode = "```\n[markdown]\n**demo**\n[/markdown]\n```";
aurora_it_same( $fenced_shortcode, $plugin->shortcodes->pre_render_markdown_blocks( $fenced_shortcode ), 'shortcode-looking text inside raw fenced code is not executed' );
$icon = do_shortcode( '[icon name="fa-solid fa-star" color="red;background:url(https://evil.example/x)"]' );
aurora_it_assert( false === strpos( $icon, 'background' ), 'icon shortcode rejects injected CSS declarations' );
$icon_ok = do_shortcode( '[icon name="fa-solid fa-star" color="#ff0000"]' );
aurora_it_contains( 'color:#ff0000', $icon_ok, 'icon shortcode accepts hex color' );

$disabled_id = wp_insert_post(
	array(
		'post_title'   => 'Disabled markdown rerender ' . $suffix,
		'post_status'  => 'draft',
		'post_type'    => 'post',
		'post_author'  => $admin_id,
		'post_content' => 'NEW CONTENT AFTER DISABLE',
	),
	true
);
update_post_meta( $disabled_id, '_mdp_markdown', 'OLD STALE **MARKDOWN**' );
update_post_meta( $disabled_id, '_mdp_enabled', '0' );
$page = 1;
do {
	$batch = $plugin->editor->rerender_batch(
		array(
			'post_types' => array( 'post' ),
			'page'       => $page,
			'per_page'   => 50,
		)
	);
	$page++;
} while ( empty( $batch['done'] ) && $page <= 100 );
aurora_it_same( 'NEW CONTENT AFTER DISABLE', trim( (string) get_post_field( 'post_content', $disabled_id ) ), 'batch rerender does not overwrite a post whose Markdown mode is disabled' );
aurora_it_same( '0', (string) get_post_meta( $disabled_id, '_mdp_enabled', true ), 'disabled Markdown flag remains zero' );

$old_show_avatars = get_option( 'show_avatars' );
update_option( 'show_avatars', 0 );
$comment_id = wp_insert_comment(
	array(
		'comment_post_ID'      => $target_id,
		'comment_author'       => 'Integration Privacy',
		'comment_author_email' => 'integration-private-' . $suffix . '@example.test',
		'comment_content'      => 'fixture',
		'comment_approved'     => 1,
	)
);
$avatar = aurora_star_comment_avatar( get_comment( $comment_id ), 48 );
aurora_it_assert( false === strpos( $avatar, 'secure.gravatar.com' ), 'disabled avatars never fall back to remote Gravatar' );
aurora_it_contains( 'avatar-fallback.svg', $avatar, 'disabled avatars use the local placeholder' );
update_option( 'show_avatars', $old_show_avatars );

if ( '' === aurora_star_geoip_file_version() ) {
	$geo_before = get_comment_meta( $comment_id, '_aurora_star_geo', true );
	aurora_it_same( '', $geo_before, 'no GeoIP result is cached before any lookup' );
	aurora_it_same( array(), aurora_star_get_comment_geo( $comment_id ), 'lookup without database returns empty result' );
	aurora_it_same( '', get_comment_meta( $comment_id, '_aurora_star_geo', true ), 'missing database does not persist a permanent negative cache' );
} else {
	echo "   (GeoIP database present; skipped no-database negative-cache assertion)\n";
}

echo "4. Sticky posts / CMS featured source / Markdown media editor\n";
$old_sticky  = get_option( 'sticky_posts', array() );
$old_home    = get_option( 'aurora_star_home', null );
$old_wpquery = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;
update_option( 'sticky_posts', array() );

$sticky_id = wp_insert_post(
	array(
		'post_title'   => 'Older pinned post ' . $suffix,
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => $admin_id,
		'post_date'    => '2020-01-02 03:04:05',
		'post_content' => 'Pinned integration content',
	),
	true
);
$newer_id = wp_insert_post(
	array(
		'post_title'   => 'Newer regular post ' . $suffix,
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => $admin_id,
		'post_content' => 'Newer integration content',
	),
	true
);
wp_set_current_user( $admin_id );
aurora_it_same( true, aurora_star_toggle_sticky_post( $sticky_id ), 'administrator can pin a post' );
aurora_it_assert( is_sticky( $sticky_id ), 'core sticky state is set by the toggle helper' );
$column_html = call_user_func(
	function ( $post_id ) {
		ob_start();
		aurora_star_sticky_column_content( 'aurora_star_sticky', $post_id );
		return ob_get_clean();
	},
	$sticky_id
);
aurora_it_contains( 'aurora-sticky-toggle', $column_html, 'post list renders an interactive pin toggle for editors' );
aurora_it_contains( 'aria-pressed="true"', $column_html, 'pin toggle exposes its pressed state' );

wp_set_current_user( $author_id );
$forbidden_toggle = aurora_star_toggle_sticky_post( $sticky_id );
aurora_it_assert( is_wp_error( $forbidden_toggle ), 'Author without sticky capability is rejected' );
aurora_it_assert( is_sticky( $sticky_id ), 'rejected toggle leaves sticky state unchanged' );

wp_set_current_user( $admin_id );
aurora_it_same( false, aurora_star_toggle_sticky_post( $sticky_id ), 'administrator can unpin a post' );
aurora_it_assert( ! is_sticky( $sticky_id ), 'unpin clears core sticky state' );
aurora_it_same( true, aurora_star_toggle_sticky_post( $sticky_id ), 'administrator can re-pin a post' );

aurora_it_same( 'latest', aurora_star_home_defaults()['featured_source'], 'CMS featured source defaults to latest post' );
aurora_it_same( 'latest', aurora_star_home_sanitize( array( 'featured_source' => 'invalid' ) )['featured_source'], 'invalid featured source falls back to latest' );
aurora_it_same( 'sticky', aurora_star_home_sanitize( array( 'featured_source' => 'sticky' ) )['featured_source'], 'sticky featured source is allowed' );

update_option(
	'aurora_star_home',
	array(
		'enabled'         => 1,
		'featured'        => 1,
		'featured_source' => 'sticky',
	)
);
$featured_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => array( $newer_id, $sticky_id ),
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'posts_per_page'      => 2,
	)
);
$GLOBALS['wp_query'] = $featured_query;
$featured            = aurora_star_home_featured_post();
aurora_it_assert( $featured instanceof WP_Post, 'sticky featured source returns a post' );
aurora_it_same( $sticky_id, (int) $featured->ID, 'CMS featured picks the published sticky post even when a newer regular post exists' );

update_option( 'sticky_posts', array() );
$featured_fallback = aurora_star_home_featured_post();
aurora_it_same( $newer_id, (int) $featured_fallback->ID, 'CMS featured falls back to the first latest post when no sticky exists' );

$GLOBALS['wp_query'] = $old_wpquery;
update_option( 'sticky_posts', $old_sticky );
if ( null === $old_home || false === $old_home ) {
	delete_option( 'aurora_star_home' );
} else {
	update_option( 'aurora_star_home', $old_home );
}

wp_set_current_user( $admin_id );
unset( $_GET['page'] );
$plugin->admin->enqueue( 'post.php' );
aurora_it_assert( wp_script_is( 'mdp-editor', 'enqueued' ), 'Markdown editor script is enqueued on post.php' );
aurora_it_assert( wp_script_is( 'media-views', 'enqueued' ), 'WordPress media views are enqueued for the Markdown image button' );
aurora_it_assert( wp_script_is( 'media-editor', 'enqueued' ), 'WordPress media editor is enqueued for the Markdown image button' );
$editor_js = file_get_contents( dirname( __DIR__, 2 ) . '/assets/markdown/editor.js' );
aurora_it_contains( "imageFrame.on( 'close'", $editor_js, 'editor restores focus/selection when the media frame closes' );
aurora_it_contains( 'insertSelectedImage(', $editor_js, 'editor inserts the selected media attachment into the saved selection' );

echo "5. Admin login gate token / URL / visibility / rotation\n";
$old_gate_token  = get_option( AURORA_STAR_ADMIN_GATE_OPTION, false );
$old_gate_public = get_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, false );
$old_gate_cookie = isset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] ) ? $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] : null;
$old_gate_query  = isset( $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] ) ? $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] : null;

$gate_token = aurora_star_admin_gate_token();
aurora_it_assert( (bool) preg_match( '/^[a-f0-9]{48}$/', $gate_token ), 'admin gate token is 192-bit lowercase hex' );
aurora_it_assert( aurora_star_admin_gate_token_valid( $gate_token ), 'correct gate token validates' );
aurora_it_assert( ! aurora_star_admin_gate_token_valid( 'wrong-token' ), 'wrong gate token is rejected' );
aurora_it_assert( ! aurora_star_admin_gate_token_valid( '' ), 'empty gate token is rejected' );
aurora_it_assert( ! aurora_star_admin_gate_token_valid( array( $gate_token ) ), 'array gate token is rejected' );
aurora_it_contains( AURORA_STAR_ADMIN_GATE_QUERY . '=' . $gate_token, aurora_star_admin_gate_login_url(), 'gate login URL contains the random code' );

$expected_cookie = aurora_star_admin_gate_cookie_value();
$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $expected_cookie;
aurora_it_assert( aurora_star_admin_gate_cookie_valid(), 'signed gate cookie validates' );
$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $expected_cookie . 'x';
aurora_it_assert( ! aurora_star_admin_gate_cookie_valid(), 'tampered gate cookie is rejected' );
unset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );

update_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, 1, false );
wp_set_current_user( 0 );
$public_footer_url = aurora_star_admin_gate_footer_url();
aurora_it_contains( 'aurora_gate=' . $gate_token, $public_footer_url, 'public footer entry exposes the gated login URL' );
update_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, 0, false );
aurora_it_same( '', aurora_star_admin_gate_footer_url(), 'hidden footer entry is absent for logged-out visitors' );
$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $expected_cookie;
aurora_it_contains( 'aurora_gate=' . $gate_token, aurora_star_admin_gate_footer_url(), 'hidden mode keeps footer entry for a browser with a valid gate cookie' );
unset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );
wp_set_current_user( $admin_id );
$logged_in_footer_url = aurora_star_admin_gate_footer_url();
aurora_it_contains( 'aurora_gate=' . $gate_token, $logged_in_footer_url, 'logged-in editors still see the gated footer entry in hidden mode' );
wp_set_current_user( 0 );

$rotated_token = aurora_star_admin_gate_rotate_token();
aurora_it_assert( $rotated_token !== $gate_token, 'rotating the gate generates a different token' );
aurora_it_assert( ! aurora_star_admin_gate_token_valid( $gate_token ), 'old gate token is invalid after rotation' );
aurora_it_assert( aurora_star_admin_gate_token_valid( $rotated_token ), 'new gate token validates after rotation' );
$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $expected_cookie;
aurora_it_assert( ! aurora_star_admin_gate_cookie_valid(), 'old gate cookie is invalid after token rotation' );
unset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );

if ( false === $old_gate_token ) {
	delete_option( AURORA_STAR_ADMIN_GATE_OPTION );
} else {
	update_option( AURORA_STAR_ADMIN_GATE_OPTION, $old_gate_token, false );
}
if ( false === $old_gate_public ) {
	delete_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION );
} else {
	update_option( AURORA_STAR_ADMIN_GATE_PUBLIC_OPTION, $old_gate_public, false );
}
if ( null === $old_gate_cookie ) {
	unset( $_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] );
} else {
	$_COOKIE[ AURORA_STAR_ADMIN_GATE_COOKIE ] = $old_gate_cookie;
}
if ( null === $old_gate_query ) {
	unset( $_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] );
} else {
	$_GET[ AURORA_STAR_ADMIN_GATE_QUERY ] = $old_gate_query;
}

wp_set_current_user( 0 );

echo "\nIntegration tests: {$GLOBALS['aurora_it_count']} assertions, 0 failures\n";
