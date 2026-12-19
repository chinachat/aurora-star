<?php
/**
 * 首页 CMS 布局：后台「Aurora Star 主题 → 首页布局」页面。
 *
 * 用 Settings API 保存（option 名 aurora_star_home）。
 * 侧栏模块用 jQuery UI sortable 拖拽排序；上移/下移按钮为键盘/无鼠标时的等效操作。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 必须排在主题顶级菜单之后（admin-menu.php 的 Aurora Star 主题菜单，优先级 10）。
 *
 * add_submenu_page() 会用 get_plugin_page_hookname() 给回调算一个 hook 名；
 * 如果父菜单还没注册，hook 名会变成 `admin_page_aurora-star-home`，
 * 而页面加载时按「{父菜单}_page_aurora-star-home」去找回调 →
 * 回调不触发，页面一片空白（就是「首页布局无法打开」的那次 bug）。
 * 所以这里用优先级 20，保证父菜单先注册。
 */
add_action( 'admin_menu', 'aurora_star_home_admin_menu', 20 );
add_action( 'admin_init', 'aurora_star_home_admin_init' );
add_action( 'admin_enqueue_scripts', 'aurora_star_home_admin_assets' );

/**
 * 在主题顶级菜单下加「首页布局」子页。
 *
 * @return void
 */
function aurora_star_home_admin_menu() {
	add_submenu_page(
		'aurora-star-settings',
		__( 'Aurora Star 首页布局', 'aurora-star' ),
		__( '首页布局', 'aurora-star' ),
		'manage_options',
		'aurora-star-home',
		'aurora_star_home_admin_page'
	);
}

/**
 * 注册设置。
 *
 * @return void
 */
function aurora_star_home_admin_init() {
	register_setting(
		'aurora_star_home_group',
		AURORA_STAR_HOME_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aurora_star_home_sanitize',
			'default'           => aurora_star_home_defaults(),
		)
	);
}

/**
 * 只在「首页布局」页面加载资源。
 *
 * @return void
 */
function aurora_star_home_admin_assets() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( 'aurora-star-home' !== $page ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_style( 'aurora-star-home-admin', AURORA_STAR_URI . '/assets/css/home-admin.css', array(), AURORA_STAR_VERSION );
	wp_enqueue_script(
		'aurora-star-home-admin',
		AURORA_STAR_URI . '/assets/js/home-admin.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		AURORA_STAR_VERSION,
		true
	);
}

/**
 * 渲染单个模块字段。
 *
 * @param string $type  模块类型。
 * @param int    $index 模块在列表里的下标（表单数组键）。
 * @param string $key   字段键。
 * @param array  $field 字段定义。
 * @param mixed  $value 当前值。
 * @return void
 */
function aurora_star_home_admin_field( $type, $index, $key, $field, $value ) {
	$name = 'aurora_star_home[modules][' . (int) $index . '][' . $key . ']';
	$id   = 'ash-' . $type . '-' . $index . '-' . $key;
	$hint = isset( $field['hint'] ) ? (string) $field['hint'] : '';
	?>
	<div class="ash-field ash-field--<?php echo esc_attr( $field['type'] ); ?>">
		<?php if ( 'checkbox' === $field['type'] ) : ?>
			<label for="<?php echo esc_attr( $id ); ?>">
				<input id="<?php echo esc_attr( $id ); ?>" type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( ! empty( $value ) ); ?> />
				<?php echo esc_html( $field['label'] ); ?>
			</label>
		<?php else : ?>
			<label class="ash-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>

			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" class="large-text" rows="3" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php elseif ( 'select' === $field['type'] ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
					<?php foreach ( $field['choices'] as $choice_value => $choice_label ) : ?>
						<option value="<?php echo esc_attr( (string) $choice_value ); ?>" <?php selected( (string) $value, (string) $choice_value ); ?>><?php echo esc_html( $choice_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'number' === $field['type'] ) : ?>
				<input id="<?php echo esc_attr( $id ); ?>" class="small-text" type="number" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" min="<?php echo esc_attr( (string) $field['min'] ); ?>" max="<?php echo esc_attr( (string) $field['max'] ); ?>" />
			<?php else : ?>
				<input id="<?php echo esc_attr( $id ); ?>" class="regular-text" type="text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" />
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( '' !== $hint ) : ?>
			<p class="description"><?php echo esc_html( $hint ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * 全栏滑块推荐：每张幻灯片的字段定义。
 *
 * @return array
 */
function aurora_star_home_slide_fields() {
	return array(
		'tag'     => array(
			'type'  => 'text',
			'label' => __( '角标', 'aurora-star' ),
			'hint'  => __( '如「推荐 · 新版本」；留空不显示。', 'aurora-star' ),
		),
		'title'   => array(
			'type'  => 'text',
			'label' => __( '标题', 'aurora-star' ),
			'hint'  => __( '必填；没有标题的幻灯片不显示。', 'aurora-star' ),
		),
		'text'    => array(
			'type'  => 'textarea',
			'label' => __( '描述', 'aurora-star' ),
			'hint'  => '',
		),
		'link'    => array(
			'type'  => 'text',
			'label' => __( '链接', 'aurora-star' ),
			'hint'  => __( '必填；如 https://example.com。', 'aurora-star' ),
		),
		'cta'     => array(
			'type'  => 'text',
			'label' => __( '按钮文字', 'aurora-star' ),
			'hint'  => __( '留空时显示「查看详情」。', 'aurora-star' ),
		),
		'image'   => array(
			'type'  => 'text',
			'label' => __( '图片 URL', 'aurora-star' ),
			'hint'  => __( '留空用主色渐变兜底。', 'aurora-star' ),
			'media' => true,
		),
		'focus'   => array(
			'type'    => 'select',
			'label'   => __( '图片焦点', 'aurora-star' ),
			'hint'    => __( '图片被裁剪时，决定保留哪一块。', 'aurora-star' ),
			'choices' => array(
				'center' => __( '居中（默认）', 'aurora-star' ),
				'top'    => __( '顶部', 'aurora-star' ),
				'bottom' => __( '底部', 'aurora-star' ),
				'left'   => __( '左侧', 'aurora-star' ),
				'right'  => __( '右侧', 'aurora-star' ),
			),
		),
		'new_tab' => array(
			'type'  => 'checkbox',
			'label' => __( '在新标签页打开', 'aurora-star' ),
		),
	);
}

/**
 * 渲染一张幻灯片的表单字段（后台；模板里 $index 是 __INDEX__）。
 *
 * @param string|int $index 幻灯片序号。
 * @param string     $key   字段键。
 * @param array      $field 字段定义。
 * @param mixed      $value 当前值。
 * @return void
 */
function aurora_star_home_admin_slide_field( $index, $key, $field, $value ) {
	$name  = 'aurora_star_home[slider][' . $index . '][' . $key . ']';
	$id    = 'ash-slide-' . $index . '-' . $key;
	$hint  = isset( $field['hint'] ) ? (string) $field['hint'] : '';
	$media = ! empty( $field['media'] );
	?>
	<div class="ash-field ash-field--<?php echo esc_attr( $field['type'] ); ?>">
		<?php if ( 'checkbox' === $field['type'] ) : ?>
			<label for="<?php echo esc_attr( $id ); ?>">
				<input id="<?php echo esc_attr( $id ); ?>" type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( ! empty( $value ) ); ?> />
				<?php echo esc_html( $field['label'] ); ?>
			</label>
		<?php else : ?>
			<label class="ash-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" class="large-text" rows="2" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php elseif ( 'select' === $field['type'] ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
					<?php foreach ( $field['choices'] as $aurora_choice_value => $aurora_choice_label ) : ?>
						<option value="<?php echo esc_attr( (string) $aurora_choice_value ); ?>" <?php selected( (string) $value, (string) $aurora_choice_value ); ?>><?php echo esc_html( $aurora_choice_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php else : ?>
				<input id="<?php echo esc_attr( $id ); ?>" class="regular-text" type="text" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" />
			<?php endif; ?>
			<?php if ( $media ) : ?>
				<button type="button" class="button button-secondary ash-admin-media"><?php esc_html_e( '从媒体库选图', 'aurora-star' ); ?></button>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( '' !== $hint ) : ?>
			<p class="description"><?php echo esc_html( $hint ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
/**
 * 「首页布局」页面。
 *
 * @return void
 */
function aurora_star_home_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = aurora_star_home_settings();
	$schema   = aurora_star_home_module_schema();
	?>
	<div class="wrap ash-admin">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<?php settings_errors(); ?>

		<p class="ash-admin__intro">
			<?php esc_html_e( '首页使用「主栏 + 侧栏」的 CMS 布局：主栏是精选头条、最新文章和资源下载；侧栏模块可以启用、配置并拖拽排序。', 'aurora-star' ); ?>
			<?php esc_html_e( '侧栏模块的顺序就是拖拽后的顺序，改完请点「保存更改」。', 'aurora-star' ); ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'aurora_star_home_group' ); ?>

			<h2 class="title"><?php esc_html_e( '首页开关', 'aurora-star' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( '启用 CMS 首页', 'aurora-star' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="aurora_star_home[enabled]" value="1" <?php checked( ! empty( $settings['enabled'] ) ); ?> />
							<?php esc_html_e( '在博客首页使用 CMS 布局', 'aurora-star' ); ?>
						</label>
						<p class="description"><?php esc_html_e( '关闭后恢复原来的文章网格。只在「设置 → 阅读」中作为文章页的首页生效。', 'aurora-star' ); ?></p>
					</td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( '精选头条', 'aurora-star' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="aurora_star_home[featured]" value="1" <?php checked( ! empty( $settings['featured'] ) ); ?> />
							<?php esc_html_e( '在首页主栏顶部展示精选头条（仅第一页）', 'aurora-star' ); ?>
						</label>
						<p>
							<label for="ash-featured-source"><?php esc_html_e( '精选来源', 'aurora-star' ); ?></label>
							<select id="ash-featured-source" name="aurora_star_home[featured_source]">
								<option value="latest" <?php selected( isset( $settings['featured_source'] ) ? $settings['featured_source'] : 'latest', 'latest' ); ?>><?php esc_html_e( '首页第一篇文章（按发布时间）', 'aurora-star' ); ?></option>
								<option value="sticky" <?php selected( isset( $settings['featured_source'] ) ? $settings['featured_source'] : 'latest', 'sticky' ); ?>><?php esc_html_e( '置顶文章优先', 'aurora-star' ); ?></option>
							</select>
						</p>
						<p class="description">
							<?php esc_html_e( '选择“置顶文章优先”时，展示最近发布的已发布置顶文章；没有置顶时自动回退为首页第一篇文章。', 'aurora-star' ); ?>
							<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=post&show_sticky=1' ) ); ?>"><?php esc_html_e( '管理置顶文章', 'aurora-star' ); ?></a>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( '资源下载模块', 'aurora-star' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="aurora_star_home[downloads]" value="1" <?php checked( ! empty( $settings['downloads'] ) ); ?> />
							<?php esc_html_e( '显示资源下载模块', 'aurora-star' ); ?>
						</label>
						<p class="description"><?php esc_html_e( '需要启用 aurora-star-filemanager 插件；插件未启用时模块自动隐藏，不会留下空位。', 'aurora-star' ); ?></p>

						<p>
							<label for="ash-downloads-title"><?php esc_html_e( '模块标题', 'aurora-star' ); ?></label>
							<input id="ash-downloads-title" class="regular-text" type="text" name="aurora_star_home[downloads_title]" value="<?php echo esc_attr( (string) $settings['downloads_title'] ); ?>" />
						</p>
						<p>
							<label for="ash-downloads-count"><?php esc_html_e( '显示条数', 'aurora-star' ); ?></label>
							<input id="ash-downloads-count" class="small-text" type="number" name="aurora_star_home[downloads_count]" value="<?php echo esc_attr( (string) $settings['downloads_count'] ); ?>" min="1" max="12" />
						</p>
					</td>
				</tr>
			</table>

			<?php $aurora_slides = isset( $settings['slider'] ) ? (array) $settings['slider'] : array(); ?>
			<?php $aurora_next_slide = 0; ?>
			<?php foreach ( $aurora_slides as $aurora_si => $aurora_unused_slide ) : ?>
				<?php $aurora_next_slide = max( $aurora_next_slide, (int) $aurora_si + 1 ); ?>
			<?php endforeach; ?>

			<h2 class="title"><?php esc_html_e( '全栏滑块推荐', 'aurora-star' ); ?></h2>
			<p class="description"><?php esc_html_e( '放在首页最顶部、横跨整栏的轮播推荐。每张幻灯片一个链接、一张图。', 'aurora-star' ); ?></p>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( '启用滑块', 'aurora-star' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="aurora_star_home[slider_enabled]" value="1" <?php checked( ! empty( $settings['slider_enabled'] ) ); ?> />
							<?php esc_html_e( '在首页顶部显示全栏滑块推荐', 'aurora-star' ); ?>
						</label>
						<p class="description"><?php esc_html_e( '同一个滑块会出现在 CMS 首页和三种文章列表布局（卡片 / 列表 / 紧凑网格）的顶部。', 'aurora-star' ); ?></p>
						<p>
							<label><input type="checkbox" name="aurora_star_home[slider_on_archive]" value="1" <?php checked( ! empty( $settings['slider_on_archive'] ) ); ?> /> <?php esc_html_e( '文章归档页也显示', 'aurora-star' ); ?></label>
							&nbsp;&nbsp;
							<label><input type="checkbox" name="aurora_star_home[slider_on_search]" value="1" <?php checked( ! empty( $settings['slider_on_search'] ) ); ?> /> <?php esc_html_e( '搜索结果页也显示', 'aurora-star' ); ?></label>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( '轮播间隔', 'aurora-star' ); ?></th>
					<td>
						<input class="small-text" type="number" name="aurora_star_home[slider_interval]" value="<?php echo esc_attr( (string) $settings['slider_interval'] ); ?>" min="0" max="30" /> <?php esc_html_e( '秒（0 = 不自动播放）', 'aurora-star' ); ?>
						<p class="description"><?php esc_html_e( '鼠标悬停 / 键盘聚焦时暂停；系统开启「减弱动态效果」时不自动播放。', 'aurora-star' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( '图片适配', 'aurora-star' ); ?></th>
					<td>
						<label><input type="checkbox" name="aurora_star_home[slider_auto_height]" value="1" <?php checked( ! empty( $settings['slider_auto_height'] ) ); ?> /> <?php esc_html_e( '按图片原比例自适应高度（图片完整显示，不裁剪）', 'aurora-star' ); ?></label>
						<p class="description"><?php esc_html_e( '开启后滑块高度随第一张图片的比例变化；关闭则固定 320px 高、上下裁剪。每张幻灯片还可以单独设置「图片焦点」。', 'aurora-star' ); ?></p>
					</td>
				</tr>
			</table>

			<ul class="ash-admin-modules ash-admin-slides" id="ash-admin-slides" data-next-index="<?php echo esc_attr( (string) $aurora_next_slide ); ?>">
				<?php $aurora_snum = 0; ?>
				<?php foreach ( $aurora_slides as $aurora_si => $aurora_slide ) : ?>
					<?php
					$aurora_slide = array_merge( aurora_star_home_slide_defaults(), (array) $aurora_slide );
					$aurora_snum++;
					?>
					<li class="ash-admin-module ash-admin-slide">
						<div class="ash-admin-module__head">
							<span class="ash-admin-module__handle" title="<?php esc_attr_e( '拖动排序', 'aurora-star' ); ?>">
								<span class="dashicons dashicons-menu" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( '拖动排序', 'aurora-star' ); ?></span>
							</span>
							<strong class="ash-admin-module__name"><?php echo esc_html( sprintf( /* translators: %d: 幻灯片序号。 */ __( '幻灯片 %d', 'aurora-star' ), $aurora_snum ) ); ?></strong>
							<label class="ash-admin-module__enable">
								<input type="checkbox" name="aurora_star_home[slider][<?php echo (int) $aurora_si; ?>][enabled]" value="1" <?php checked( ! empty( $aurora_slide['enabled'] ) ); ?> />
								<?php esc_html_e( '启用', 'aurora-star' ); ?>
							</label>
							<span class="ash-admin-module__actions">
								<button type="button" class="button-link ash-admin-move" data-dir="up" aria-label="<?php esc_attr_e( '上移', 'aurora-star' ); ?>">↑</button>
								<button type="button" class="button-link ash-admin-move" data-dir="down" aria-label="<?php esc_attr_e( '下移', 'aurora-star' ); ?>">↓</button>
								<button type="button" class="button-link ash-admin-slide-remove"><?php esc_html_e( '删除', 'aurora-star' ); ?></button>
							</span>
						</div>

						<div class="ash-admin-module__body">
							<?php foreach ( aurora_star_home_slide_fields() as $aurora_skey => $aurora_sfield ) : ?>
								<?php
								$aurora_svalue = isset( $aurora_slide[ $aurora_skey ] ) ? $aurora_slide[ $aurora_skey ] : '';
								aurora_star_home_admin_slide_field( $aurora_si, $aurora_skey, $aurora_sfield, $aurora_svalue );
								?>
							<?php endforeach; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>

			<p>
				<button type="button" class="button" id="ash-admin-add-slide">＋ <?php esc_html_e( '添加幻灯片', 'aurora-star' ); ?></button>
				<span class="description"><?php esc_html_e( '每张幻灯片需要「标题」和「链接」才会显示；全部停用时整块不输出。改完记得保存。', 'aurora-star' ); ?></span>
			</p>

			<template id="ash-admin-slide-template">
				<li class="ash-admin-module ash-admin-slide">
					<div class="ash-admin-module__head">
						<span class="ash-admin-module__handle" title="<?php esc_attr_e( '拖动排序', 'aurora-star' ); ?>">
							<span class="dashicons dashicons-menu" aria-hidden="true"></span>
							<span class="screen-reader-text"><?php esc_html_e( '拖动排序', 'aurora-star' ); ?></span>
						</span>
						<strong class="ash-admin-module__name"><?php esc_html_e( '新幻灯片', 'aurora-star' ); ?></strong>
						<label class="ash-admin-module__enable">
							<input type="checkbox" name="aurora_star_home[slider][__INDEX__][enabled]" value="1" checked="checked" />
							<?php esc_html_e( '启用', 'aurora-star' ); ?>
						</label>
						<span class="ash-admin-module__actions">
							<button type="button" class="button-link ash-admin-move" data-dir="up" aria-label="<?php esc_attr_e( '上移', 'aurora-star' ); ?>">↑</button>
							<button type="button" class="button-link ash-admin-move" data-dir="down" aria-label="<?php esc_attr_e( '下移', 'aurora-star' ); ?>">↓</button>
							<button type="button" class="button-link ash-admin-slide-remove"><?php esc_html_e( '删除', 'aurora-star' ); ?></button>
						</span>
					</div>
					<div class="ash-admin-module__body">
						<?php foreach ( aurora_star_home_slide_fields() as $aurora_skey => $aurora_sfield ) : ?>
							<?php aurora_star_home_admin_slide_field( '__INDEX__', $aurora_skey, $aurora_sfield, '' ); ?>
						<?php endforeach; ?>
					</div>
				</li>
			</template>
			<h2 class="title"><?php esc_html_e( '侧栏模块', 'aurora-star' ); ?></h2>
			<p class="description">
				<?php esc_html_e( '拖动模块左侧的手柄排序；也可用 ↑ ↓ 按钮或键盘调整。取消「启用」可以把模块收起来（字段会保留）。', 'aurora-star' ); ?>
			</p>

			<ul class="ash-admin-modules" id="ash-admin-modules">
				<?php foreach ( $settings['modules'] as $aurora_index => $aurora_module ) : ?>
					<?php
					$aurora_type = (string) $aurora_module['type'];

					if ( ! isset( $schema[ $aurora_type ] ) ) {
						continue;
					}
					$aurora_label = $schema[ $aurora_type ]['label'];
					?>
					<li class="ash-admin-module" data-type="<?php echo esc_attr( $aurora_type ); ?>">
						<div class="ash-admin-module__head">
							<span class="ash-admin-module__handle" title="<?php esc_attr_e( '拖动排序', 'aurora-star' ); ?>">
								<span class="dashicons dashicons-menu" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( '拖动排序', 'aurora-star' ); ?></span>
							</span>
							<strong class="ash-admin-module__name"><?php echo esc_html( $schema[ $aurora_type ]['label'] ); ?></strong>
							<label class="ash-admin-module__enable">
								<input type="checkbox" name="aurora_star_home[modules][<?php echo (int) $aurora_index; ?>][enabled]" value="1" aria-label="<?php echo esc_attr( sprintf( __( '启用 %s', 'aurora-star' ), $aurora_label ) ); ?>" <?php checked( ! empty( $aurora_module['enabled'] ) ); ?> />
								<?php esc_html_e( '启用', 'aurora-star' ); ?>
							</label>
							<span class="ash-admin-module__actions">
								<button type="button" class="button-link ash-admin-move" data-dir="up" aria-label="<?php echo esc_attr( sprintf( __( '上移 %s', 'aurora-star' ), $aurora_label ) ); ?>">↑</button>
								<button type="button" class="button-link ash-admin-move" data-dir="down" aria-label="<?php echo esc_attr( sprintf( __( '下移 %s', 'aurora-star' ), $aurora_label ) ); ?>">↓</button>
							</span>
						</div>

						<input type="hidden" name="aurora_star_home[modules][<?php echo (int) $aurora_index; ?>][type]" value="<?php echo esc_attr( $aurora_type ); ?>" />

						<div class="ash-admin-module__body">
							<?php foreach ( $schema[ $aurora_type ]['fields'] as $aurora_key => $aurora_field ) : ?>
								<?php
								$aurora_value = isset( $aurora_module[ $aurora_key ] ) ? $aurora_module[ $aurora_key ] : $aurora_field['default'];
								aurora_star_home_admin_field( $aurora_type, $aurora_index, $aurora_key, $aurora_field, $aurora_value );
								?>
							<?php endforeach; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php submit_button( __( '保存更改', 'aurora-star' ) ); ?>
		</form>
	</div>
	<?php
}
