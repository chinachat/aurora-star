<?php
/**
 * 首页 CMS 布局：设置、侧栏模块与前台渲染。
 *
 * 启用后，博客首页改为「主栏 + 侧栏」：
 *   主栏 = 精选头条 + 最新文章（列表）+ 资源下载模块（需 aurora-star-filemanager 插件）
 *   侧栏 = 可排序、可配置的五类模块（站点信息 / 推荐文章 / 标签云 / 日历 / 友情链接）
 *
 * 设置保存在 option `aurora_star_home` 里，由「Aurora Star 主题 → 首页布局」管理。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AURORA_STAR_HOME_OPTION', 'aurora_star_home' );

/**
 * 侧栏模块的清单与字段 schema。
 *
 * @return array
 */
function aurora_star_home_module_schema() {
	return array(
		'site'      => array(
			'label'  => __( '站点信息', 'aurora-star' ),
			'fields' => array(
				'title' => array(
					'type'    => 'text',
					'label'   => __( '标题', 'aurora-star' ),
					'default' => __( '站点信息', 'aurora-star' ),
				),
				'text'  => array(
					'type'    => 'textarea',
					'label'   => __( '简介', 'aurora-star' ),
					'default' => '',
					'hint'    => __( '留空则显示站点副标题。', 'aurora-star' ),
				),
				'stats' => array(
					'type'    => 'checkbox',
					'label'   => __( '显示统计（文章 / 下载 / 标签 / 建站天数）', 'aurora-star' ),
					'default' => 1,
				),
			),
		),
		'recommend' => array(
			'label'  => __( '推荐文章', 'aurora-star' ),
			'fields' => array(
				'title'  => array(
					'type'    => 'text',
					'label'   => __( '标题', 'aurora-star' ),
					'default' => __( '推荐文章', 'aurora-star' ),
				),
				'count'  => array(
					'type'    => 'number',
					'label'   => __( '显示条数', 'aurora-star' ),
					'default' => 4,
					'min'     => 1,
					'max'     => 12,
				),
				'source' => array(
					'type'    => 'select',
					'label'   => __( '排序依据', 'aurora-star' ),
					'default' => 'date',
					'choices' => array(
						'date'     => __( '最新发布', 'aurora-star' ),
						'views'    => __( '阅读最多', 'aurora-star' ),
						'comments' => __( '评论最多', 'aurora-star' ),
					),
				),
			),
		),
		'tags'      => array(
			'label'  => __( '标签云', 'aurora-star' ),
			'fields' => array(
				'title' => array(
					'type'    => 'text',
					'label'   => __( '标题', 'aurora-star' ),
					'default' => __( '标签云', 'aurora-star' ),
				),
				'count' => array(
					'type'    => 'number',
					'label'   => __( '显示数量', 'aurora-star' ),
					'default' => 20,
					'min'     => 4,
					'max'     => 60,
				),
			),
		),
		'calendar'  => array(
			'label'  => __( '日历', 'aurora-star' ),
			'fields' => array(
				'title' => array(
					'type'    => 'text',
					'label'   => __( '标题', 'aurora-star' ),
					'default' => __( '日历', 'aurora-star' ),
				),
			),
		),
		'links'     => array(
			'label'  => __( '友情链接', 'aurora-star' ),
			'fields' => array(
				'title' => array(
					'type'    => 'text',
					'label'   => __( '标题', 'aurora-star' ),
					'default' => __( '友情链接', 'aurora-star' ),
				),
				'links' => array(
					'type'    => 'textarea',
					'label'   => __( '链接列表', 'aurora-star' ),
					'default' => '',
					'hint'    => __( '每行一条，格式：名称 | https://example.com', 'aurora-star' ),
				),
				'blank' => array(
					'type'    => 'checkbox',
					'label'   => __( '在新标签页打开', 'aurora-star' ),
					'default' => 1,
				),
			),
		),
	);
}

/**
 * 单个模块的默认值。
 *
 * @param string $type 模块类型。
 * @return array
 */
function aurora_star_home_module_default( $type ) {
	$schema = aurora_star_home_module_schema();

	if ( ! isset( $schema[ $type ] ) ) {
		return array();
	}

	$module = array(
		'type'    => $type,
		'enabled' => 1,
	);

	foreach ( $schema[ $type ]['fields'] as $key => $field ) {
		$module[ $key ] = $field['default'];
	}

	return $module;
}

/**
 * 全部设置的默认值。
 *
 * @return array
 */
function aurora_star_home_defaults() {
	$modules = array();

	foreach ( array_keys( aurora_star_home_module_schema() ) as $type ) {
		$modules[] = aurora_star_home_module_default( $type );
	}

	return array(
		'enabled'         => 0,
		'featured'        => 1,
		'featured_source' => 'latest',
		'downloads'         => 1,
		'downloads_count'   => 4,
		'downloads_title'   => __( '资源下载', 'aurora-star' ),
		'slider_enabled'    => 0,
		'slider_interval'   => 6,
		'slider_auto_height' => 1,
		'slider_on_archive' => 0,
		'slider_on_search'  => 0,
		'slider'            => array(),
		'modules'           => $modules,
	);
}

/**
 * 读取设置（与默认值合并，并补齐缺失的模块与字段）。
 *
 * @return array
 */
function aurora_star_home_settings() {
	$defaults = aurora_star_home_defaults();
	$saved    = get_option( AURORA_STAR_HOME_OPTION, array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$settings = array_merge( $defaults, $saved );

	$schema  = aurora_star_home_module_schema();
	$seen    = array();
	$modules = array();

	foreach ( (array) ( isset( $saved['modules'] ) ? $saved['modules'] : array() ) as $module ) {
		if ( ! is_array( $module ) || empty( $module['type'] ) || ! is_string( $module['type'] ) ) {
			continue;
		}

		$type = $module['type'];

		if ( ! isset( $schema[ $type ] ) || isset( $seen[ $type ] ) ) {
			continue;
		}

		$seen[ $type ] = true;
		$modules[]     = array_merge( aurora_star_home_module_default( $type ), $module );
	}

	foreach ( $schema as $type => $unused ) {
		if ( ! isset( $seen[ $type ] ) ) {
			$modules[] = aurora_star_home_module_default( $type );
		}
	}

	$settings['modules'] = $modules;

	return $settings;
}

/**
 * 清洗单个模块字段。
 *
 * @param array $field 字段定义。
 * @param mixed $value 原始值。
 * @return mixed
 */
function aurora_star_home_sanitize_field( $field, $value ) {
	switch ( $field['type'] ) {
		case 'checkbox':
			return empty( $value ) ? 0 : 1;

		case 'number':
			$min = isset( $field['min'] ) ? (int) $field['min'] : 0;
			$max = isset( $field['max'] ) ? (int) $field['max'] : 100;
			return min( $max, max( $min, (int) $value ) );

		case 'select':
			return ( is_string( $value ) && isset( $field['choices'][ $value ] ) ) ? $value : $field['default'];

		case 'textarea':
			return sanitize_textarea_field( (string) $value );

		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * 一张幻灯片（全栏滑块推荐里的条目）的字段默认值。
 *
 * @return array
 */
function aurora_star_home_slide_defaults() {
	return array(
		'enabled' => 1,
		'tag'     => '',
		'title'   => '',
		'text'    => '',
		'link'    => '',
		'image'   => '',
		'cta'     => '',
		'focus'   => 'center',
		'new_tab' => 0,
	);
}

/**
 * 清洗一张幻灯片。
 *
 * @param array $slide 原始数据。
 * @return array
 */
function aurora_star_home_sanitize_slide( $slide ) {
	return array(
		'enabled' => empty( $slide['enabled'] ) ? 0 : 1,
		'tag'     => isset( $slide['tag'] ) ? sanitize_text_field( (string) $slide['tag'] ) : '',
		'title'   => isset( $slide['title'] ) ? sanitize_text_field( (string) $slide['title'] ) : '',
		'text'    => isset( $slide['text'] ) ? sanitize_textarea_field( (string) $slide['text'] ) : '',
		'link'    => isset( $slide['link'] ) ? esc_url_raw( trim( (string) $slide['link'] ) ) : '',
		'image'   => isset( $slide['image'] ) ? esc_url_raw( trim( (string) $slide['image'] ) ) : '',
		'cta'     => isset( $slide['cta'] ) ? sanitize_text_field( (string) $slide['cta'] ) : '',
		'focus'   => ( isset( $slide['focus'] ) && in_array( $slide['focus'], array( 'center', 'top', 'bottom', 'left', 'right' ), true ) ) ? $slide['focus'] : 'center',
		'new_tab' => empty( $slide['new_tab'] ) ? 0 : 1,
	);
}

/**
 * 保存前清洗整个设置数组（register_setting 的 sanitize_callback）。
 *
 * @param mixed $input 表单提交的数据。
 * @return array
 */
function aurora_star_home_sanitize( $input ) {
	$defaults = aurora_star_home_defaults();

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$out = array(
		'enabled'         => empty( $input['enabled'] ) ? 0 : 1,
		'featured'        => empty( $input['featured'] ) ? 0 : 1,
		'featured_source' => ( isset( $input['featured_source'] ) && 'sticky' === $input['featured_source'] ) ? 'sticky' : 'latest',
		'downloads'       => empty( $input['downloads'] ) ? 0 : 1,
		'downloads_count' => min( 12, max( 1, isset( $input['downloads_count'] ) ? (int) $input['downloads_count'] : 4 ) ),
		'downloads_title' => ( isset( $input['downloads_title'] ) ? sanitize_text_field( (string) $input['downloads_title'] ) : $defaults['downloads_title'] ),
		'slider_enabled'    => empty( $input['slider_enabled'] ) ? 0 : 1,
		'slider_interval'   => min( 30, max( 0, isset( $input['slider_interval'] ) ? (int) $input['slider_interval'] : 6 ) ),
		'slider_auto_height' => empty( $input['slider_auto_height'] ) ? 0 : 1,
		'slider_on_archive' => empty( $input['slider_on_archive'] ) ? 0 : 1,
		'slider_on_search'  => empty( $input['slider_on_search'] ) ? 0 : 1,
	);

	$schema  = aurora_star_home_module_schema();
	$seen    = array();
	$modules = array();

	foreach ( (array) ( isset( $input['modules'] ) ? $input['modules'] : array() ) as $module ) {
		if ( ! is_array( $module ) || empty( $module['type'] ) || ! is_string( $module['type'] ) ) {
			continue;
		}

		$type = sanitize_key( $module['type'] );

		// 只接受白名单里的类型，且每种只留一个。
		if ( ! isset( $schema[ $type ] ) || isset( $seen[ $type ] ) ) {
			continue;
		}

		$seen[ $type ] = true;

		$clean = array(
			'type'    => $type,
			'enabled' => empty( $module['enabled'] ) ? 0 : 1,
		);

		foreach ( $schema[ $type ]['fields'] as $key => $field ) {
			$clean[ $key ] = aurora_star_home_sanitize_field( $field, isset( $module[ $key ] ) ? $module[ $key ] : null );
		}

		$modules[] = $clean;
	}

	// 表单里没出现的类型补到末尾，保证五种模块始终可管理。
	foreach ( $schema as $type => $unused ) {
		if ( ! isset( $seen[ $type ] ) ) {
			$modules[] = aurora_star_home_module_default( $type );
		}
	}

	$out['modules'] = $modules;

	// 全栏滑块推荐：至少要有标题或链接，空条目丢掉。
	$slides = array();

	foreach ( (array) ( isset( $input['slider'] ) ? $input['slider'] : array() ) as $slide ) {
		if ( ! is_array( $slide ) ) {
			continue;
		}

		$clean = aurora_star_home_sanitize_slide( $slide );

		if ( '' === $clean['title'] && '' === $clean['link'] ) {
			continue;
		}

		$slides[] = $clean;
	}

	$out['slider'] = $slides;

	return $out;
}

/**
 * 当前是否使用 CMS 首页（只在博客首页生效）。
 *
 * @return bool
 */
function aurora_star_home_is_cms() {
	if ( ! is_home() ) {
		return false;
	}

	$settings = aurora_star_home_settings();

	return ! empty( $settings['enabled'] );
}

/**
 * 启用的侧栏模块（保持设置里的顺序）。
 *
 * @return array
 */
function aurora_star_home_active_modules() {
	$settings = aurora_star_home_settings();
	$active   = array();

	foreach ( (array) $settings['modules'] as $module ) {
		if ( ! empty( $module['enabled'] ) && ! empty( $module['type'] ) ) {
			$active[] = $module;
		}
	}

	return $active;
}

/**
 * 全栏滑块推荐的条目：只取启用的、且标题与链接都齐全的。
 *
 * @return array
 */
function aurora_star_home_slider_items() {
	$settings = aurora_star_home_settings();
	$items    = array();

	foreach ( (array) $settings['slider'] as $slide ) {
		if ( ! is_array( $slide ) ) {
			continue;
		}

		$slide = array_merge( aurora_star_home_slide_defaults(), $slide );

		if ( empty( $slide['enabled'] ) || '' === $slide['link'] || '' === $slide['title'] ) {
			continue;
		}

		$items[] = $slide;
	}

	return $items;
}

/**
 * 当前页面是否显示全栏滑块推荐。
 *
 * 首页（CMS 或卡片 / 列表 / 紧凑网格）默认显示；归档、搜索页需在设置里额外勾选。
 *
 * @return bool
 */
function aurora_star_home_slider_active() {
	$settings = aurora_star_home_settings();

	if ( empty( $settings['slider_enabled'] ) || empty( $settings['slider'] ) ) {
		return false;
	}

	if ( is_home() ) {
		return true;
	}

	if ( is_archive() && ! empty( $settings['slider_on_archive'] ) ) {
		return true;
	}

	if ( is_search() && ! empty( $settings['slider_on_search'] ) ) {
		return true;
	}

	return false;
}

/**
 * 前台：全栏滑块推荐。
 *
 * 同一个组件——CMS 首页横跨「主栏 + 侧栏」，普通列表布局与容器同宽。
 *
 * @return void
 */
function aurora_star_home_render_slider() {
	if ( ! aurora_star_home_slider_active() ) {
		return;
	}

	$items = aurora_star_home_slider_items();

	if ( empty( $items ) ) {
		return;
	}

	$settings = aurora_star_home_settings();
	$interval = isset( $settings['slider_interval'] ) ? max( 0, min( 30, (int) $settings['slider_interval'] ) ) : 6;
	$count    = count( $items );
	$auto_h   = ! empty( $settings['slider_auto_height'] ) ? '1' : '0';

	// 第一张有图的图片：JS 用它按原始比例撑高滑块（图片完整显示，不裁剪）。
	$first_image = '';
	foreach ( $items as $aurora_slide ) {
		if ( ! empty( $aurora_slide['image'] ) ) {
			$first_image = (string) $aurora_slide['image'];
			break;
		}
	}

	// 图片焦点 → background-position。
	$focus_map = array(
		'center' => 'center',
		'top'    => 'center top',
		'bottom' => 'center bottom',
		'left'   => 'left center',
		'right'  => 'right center',
	);

	// 没配图片时的兜底渐变（与图样一致）。
	$fallbacks = array(
		'linear-gradient(135deg, #312e81 0%, #6366f1 55%, #8b5cf6 100%)',
		'linear-gradient(135deg, #0c4a6e 0%, #0ea5e9 55%, #6366f1 100%)',
		'linear-gradient(135deg, #134e4a 0%, #0d9488 55%, #10b981 100%)',
		'linear-gradient(135deg, #7c2d12 0%, #ea580c 55%, #f59e0b 100%)',
	);
	?>
	<section class="ash-slider" role="region" aria-label="<?php esc_attr_e( '推荐', 'aurora-star' ); ?>" data-interval="<?php echo esc_attr( (string) $interval ); ?>" data-auto-height="<?php echo esc_attr( $auto_h ); ?>" data-image="<?php echo esc_attr( $first_image ); ?>">
		<div class="ash-slider__viewport">
			<?php $aurora_i = 0; ?>
			<?php foreach ( $items as $aurora_slide ) : ?>
				<article class="ash-slide<?php echo 0 === $aurora_i ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $aurora_i ? 'false' : 'true'; ?>">
					<a class="ash-slide__link" href="<?php echo esc_url( $aurora_slide['link'] ); ?>"<?php echo ! empty( $aurora_slide['new_tab'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php if ( ! empty( $aurora_slide['image'] ) ) : ?>
							<?php $aurora_focus = ( isset( $aurora_slide['focus'] ) && isset( $focus_map[ $aurora_slide['focus'] ] ) ) ? $focus_map[ $aurora_slide['focus'] ] : 'center'; ?><div class="ash-slide__media" style="<?php echo esc_attr( 'background-image:url(' . esc_url_raw( $aurora_slide['image'] ) . ');' . ( 'center' !== $aurora_focus ? 'background-position:' . $aurora_focus . ';' : '' ) ); ?>"></div>
						<?php else : ?>
							<div class="ash-slide__media" style="<?php echo esc_attr( 'background:' . $fallbacks[ $aurora_i % count( $fallbacks ) ] . ';' ); ?>"></div>
						<?php endif; ?>
						<div class="ash-slide__body">
							<?php if ( '' !== $aurora_slide['tag'] ) : ?>
								<span class="ash-slide__eyebrow"><i class="fa-solid fa-star" aria-hidden="true"></i> <?php echo esc_html( $aurora_slide['tag'] ); ?></span>
							<?php endif; ?>
							<h2 class="ash-slide__title"><?php echo esc_html( $aurora_slide['title'] ); ?></h2>
							<?php if ( '' !== $aurora_slide['text'] ) : ?>
								<p class="ash-slide__desc"><?php echo esc_html( $aurora_slide['text'] ); ?></p>
							<?php endif; ?>
							<span class="ash-slide__cta"><?php echo esc_html( '' !== $aurora_slide['cta'] ? $aurora_slide['cta'] : __( '查看详情', 'aurora-star' ) ); ?> <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
						</div>
					</a>
				</article>
				<?php $aurora_i++; ?>
			<?php endforeach; ?>
		</div>

		<?php if ( $count > 1 ) : ?>
			<button type="button" class="ash-slider__arrow ash-slider__arrow--prev" aria-label="<?php esc_attr_e( '上一张', 'aurora-star' ); ?>"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
			<button type="button" class="ash-slider__arrow ash-slider__arrow--next" aria-label="<?php esc_attr_e( '下一张', 'aurora-star' ); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>

			<div class="ash-slider__dots">
				<?php for ( $aurora_d = 0; $aurora_d < $count; $aurora_d++ ) : ?>
					<button type="button" class="ash-slider__dot<?php echo 0 === $aurora_d ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: 幻灯片序号。 */ __( '第 %d 张', 'aurora-star' ), $aurora_d + 1 ) ); ?>"></button>
				<?php endfor; ?>
			</div>
			<span class="ash-slider__count" aria-hidden="true"><?php echo esc_html( sprintf( '%02d / %02d', 1, $count ) ); ?></span>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * 头条文章：首页主查询的第一篇（只在第一页）。
 *
 * @return WP_Post|null
 */
function aurora_star_home_featured_post() {
	if ( is_paged() ) {
		return null;
	}

	$settings = aurora_star_home_settings();
	$source   = isset( $settings['featured_source'] ) ? (string) $settings['featured_source'] : 'latest';

	// 置顶来源：取最近发布的已发布置顶文章；没有可用置顶时回退到首页首篇，
	// 避免管理员勾选后因暂无置顶而导致精选区域凭空消失。
	if ( 'sticky' === $source ) {
		$sticky_ids = array_values( array_filter( array_map( 'absint', (array) get_option( 'sticky_posts', array() ) ) ) );
		if ( ! empty( $sticky_ids ) ) {
			$sticky = get_posts(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'post__in'            => $sticky_ids,
					'posts_per_page'      => 1,
					'orderby'             => 'date',
					'order'               => 'DESC',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
			if ( ! empty( $sticky ) ) {
				return $sticky[0];
			}
		}
	}

	$query = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;

	if ( ! $query || empty( $query->posts ) ) {
		return null;
	}

	return $query->posts[0];
}

/**
 * 站点运行天数：距最早一篇已发布文章的天数（至少 1）。
 *
 * @return int
 */
function aurora_star_home_site_days() {
	$first = get_posts(
		array(
			'post_type'      => 'any',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'ASC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( empty( $first ) ) {
		return 1;
	}

	$stamp = (int) get_post_time( 'U', false, $first[0] );

	if ( $stamp <= 0 ) {
		return 1;
	}

	return max( 1, (int) floor( ( time() - $stamp ) / DAY_IN_SECONDS ) + 1 );
}

/**
 * 站点信息模块用到的统计。
 *
 * @return array 每项：[ value, label ].
 */
function aurora_star_home_stats() {
	$stats = array();

	$posts = wp_count_posts( 'post' );
	$stats[] = array(
		'value' => isset( $posts->publish ) ? (int) $posts->publish : 0,
		'label' => __( '文章', 'aurora-star' ),
	);

	if ( post_type_exists( 'asfm_download' ) ) {
		$downloads = wp_count_posts( 'asfm_download' );
		$stats[]   = array(
			'value' => isset( $downloads->publish ) ? (int) $downloads->publish : 0,
			'label' => __( '下载', 'aurora-star' ),
		);
	}

	$tags = wp_count_terms(
		array(
			'taxonomy'   => 'post_tag',
			'hide_empty' => true,
		)
	);

	if ( ! is_wp_error( $tags ) ) {
		$stats[] = array(
			'value' => (int) $tags,
			'label' => __( '标签', 'aurora-star' ),
		);
	}

	$stats[] = array(
		'value' => aurora_star_home_site_days(),
		'label' => __( '天', 'aurora-star' ),
	);

	return $stats;
}

/**
 * 标签字号档位：按文章数相对最大值的比例分 1–4 档。
 *
 * @param int $count 该标签文章数。
 * @param int $max   最大文章数。
 * @return int 1–4
 */
function aurora_star_home_tag_size( $count, $max ) {
	$max = max( 1, (int) $max );
	$ratio = (int) $count / $max;

	if ( $ratio >= 0.7 ) {
		return 4;
	}

	if ( $ratio >= 0.45 ) {
		return 3;
	}

	if ( $ratio >= 0.25 ) {
		return 2;
	}

	return 1;
}

/**
 * 解析友情链接文本框 → 链接数组。
 *
 * 每行一条：名称 | https://example.com
 *
 * @param string $raw 原始文本。
 * @return array 每项 [ name, url ].
 */
function aurora_star_home_parse_links( $raw ) {
	$links = array();

	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts = explode( '|', $line, 2 );
		$name  = trim( $parts[0] );
		$url   = isset( $parts[1] ) ? trim( $parts[1] ) : '';

		if ( '' === $name || '' === $url ) {
			continue;
		}

		$url = esc_url_raw( $url );

		if ( '' === $url ) {
			continue;
		}

		$links[] = array(
			'name' => sanitize_text_field( $name ),
			'url'  => $url,
		);
	}

	return $links;
}

/**
 * 前台：头条卡片。
 *
 * @param WP_Post $post 头条文章。
 * @return void
 */
function aurora_star_home_render_featured( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$permalink = get_permalink( $post );

	if ( ! $permalink ) {
		return;
	}

	$title   = get_the_title( $post );
	$excerpt = aurora_star_get_excerpt( $post );
	$cats    = get_the_category( $post->ID );
	$cat     = ( is_array( $cats ) && ! empty( $cats ) ) ? $cats[0]->name : '';
	$image   = aurora_star_thumbnail_html( 'aurora-star-hero', array( 'class' => 'ash-feat__img', 'alt' => '' ), $post->ID );
	$pinned  = is_sticky( $post->ID );
	?>
	<article class="ash-feat">
		<a class="ash-feat__link" href="<?php echo esc_url( $permalink ); ?>">
			<div class="ash-feat__media<?php echo '' !== $image ? ' has-image' : ''; ?>">
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- aurora_star_thumbnail_html() 返回 wp_get_attachment_image() 的已转义 HTML。 ?>
				<span class="ash-feat__badge"><i class="fa-solid <?php echo $pinned ? 'fa-thumbtack' : 'fa-star'; ?>" aria-hidden="true"></i> <?php echo $pinned ? esc_html__( '置顶精选', 'aurora-star' ) : esc_html__( '精选', 'aurora-star' ); ?></span>
				<?php if ( '' !== $cat ) : ?>
					<span class="ash-feat__cat"><?php echo esc_html( $cat ); ?></span>
				<?php endif; ?>
			</div>
			<div class="ash-feat__body">
				<h2 class="ash-feat__title"><?php echo esc_html( $title ); ?></h2>
				<?php if ( '' !== $excerpt ) : ?>
					<p class="ash-feat__excerpt"><?php echo esc_html( $excerpt ); ?></p>
				<?php endif; ?>
				<div class="ash-feat__meta">
					<span><i class="fa-regular fa-clock" aria-hidden="true"></i> <time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $post ) ); ?></time></span>
					<span><i class="fa-regular fa-eye" aria-hidden="true"></i> <?php echo esc_html( number_format_i18n( aurora_star_get_views( $post->ID ) ) ); ?></span>
					<span class="ash-feat__more"><?php esc_html_e( '阅读全文', 'aurora-star' ); ?> <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></span>
				</div>
			</div>
		</a>
	</article>
	<?php
}

/**
 * 前台：侧栏模块分发。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_module( $module ) {
	$type = isset( $module['type'] ) ? (string) $module['type'] : '';

	switch ( $type ) {
		case 'site':
			aurora_star_home_render_site( $module );
			break;

		case 'recommend':
			aurora_star_home_render_recommend( $module );
			break;

		case 'tags':
			aurora_star_home_render_tags( $module );
			break;

		case 'calendar':
			aurora_star_home_render_calendar( $module );
			break;

		case 'links':
			aurora_star_home_render_links( $module );
			break;
	}
}

/**
 * 前台：站点信息模块。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_site( $module ) {
	$name = get_bloginfo( 'name' );
	$desc = isset( $module['text'] ) ? trim( (string) $module['text'] ) : '';

	if ( '' === $desc ) {
		$desc = (string) get_bloginfo( 'description' );
	}

	$icon_url = get_site_icon_url( 96 );
	$title    = isset( $module['title'] ) ? (string) $module['title'] : '';
	?>
	<section class="ash-card ash-site">
		<div class="ash-site__head">
			<?php if ( $icon_url ) : ?>
				<img class="ash-site__avatar" src="<?php echo esc_url( $icon_url ); ?>" alt="" width="48" height="48" loading="lazy" />
			<?php else : ?>
				<span class="ash-site__avatar" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
			<?php endif; ?>
			<div>
				<h3 class="ash-site__name"><?php echo esc_html( $name ); ?></h3>
				<?php if ( '' !== $title ) : ?>
					<p class="ash-site__sub"><?php echo esc_html( $title ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( '' !== $desc ) : ?>
			<p class="ash-site__desc"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $module['stats'] ) ) : ?>
			<div class="ash-stats">
				<?php foreach ( aurora_star_home_stats() as $stat ) : ?>
					<div>
						<strong><?php echo esc_html( number_format_i18n( $stat['value'] ) ); ?></strong>
						<span><?php echo esc_html( $stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * 前台：推荐文章模块。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_recommend( $module ) {
	$count  = isset( $module['count'] ) ? max( 1, min( 12, (int) $module['count'] ) ) : 4;
	$source = isset( $module['source'] ) ? (string) $module['source'] : 'date';

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( 'views' === $source ) {
		$args['meta_key'] = AURORA_STAR_VIEW_META; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	} elseif ( 'comments' === $source ) {
		$args['orderby'] = 'comment_count';
		$args['order']   = 'DESC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return;
	}
	?>
	<section class="ash-card">
		<div class="ash-head">
			<h3><i class="fa-solid fa-fire" aria-hidden="true"></i><?php echo esc_html( (string) $module['title'] ); ?></h3>
		</div>
		<ul class="ash-rec">
			<?php while ( $query->have_posts() ) : ?>
				<?php $query->the_post(); ?>
				<li>
					<a href="<?php echo esc_url( (string) get_permalink() ); ?>">
						<span class="ash-rec__thumb" aria-hidden="true"><i class="fa-regular fa-file-lines"></i></span>
						<span>
							<span class="ash-rec__t"><?php echo esc_html( get_the_title() ); ?></span>
							<span class="ash-rec__m"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?> · <?php echo esc_html( number_format_i18n( aurora_star_get_views( get_the_ID() ) ) ); ?> <?php esc_html_e( '阅读', 'aurora-star' ); ?></span>
						</span>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	</section>
	<?php
	wp_reset_postdata();
}

/**
 * 前台：标签云模块。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_tags( $module ) {
	$count = isset( $module['count'] ) ? max( 4, min( 60, (int) $module['count'] ) ) : 20;
	$tags  = get_tags(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => $count,
			'hide_empty' => true,
		)
	);

	if ( is_wp_error( $tags ) || empty( $tags ) ) {
		return;
	}

	$max = 1;

	foreach ( $tags as $tag ) {
		$max = max( $max, (int) $tag->count );
	}
	?>
	<section class="ash-card">
		<div class="ash-head">
			<h3><i class="fa-solid fa-tags" aria-hidden="true"></i><?php echo esc_html( (string) $module['title'] ); ?></h3>
		</div>
		<div class="ash-tags">
			<?php foreach ( $tags as $tag ) : ?>
				<?php $tag_link = get_tag_link( $tag->term_id ); ?>
				<?php if ( ! is_wp_error( $tag_link ) ) : ?>
					<a class="sz-<?php echo (int) aurora_star_home_tag_size( (int) $tag->count, $max ); ?>" href="<?php echo esc_url( (string) $tag_link ); ?>"><?php echo esc_html( $tag->name ); ?><sup><?php echo esc_html( number_format_i18n( $tag->count ) ); ?></sup></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

/**
 * 前台：日历模块（用 WordPress 自带的 get_calendar()）。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_calendar( $module ) {
	$calendar = get_calendar( true, false );

	if ( '' === trim( (string) $calendar ) ) {
		return;
	}
	?>
	<section class="ash-card">
		<div class="ash-head">
			<h3><i class="fa-regular fa-calendar" aria-hidden="true"></i><?php echo esc_html( (string) $module['title'] ); ?></h3>
		</div>
		<div class="ash-cal">
			<?php echo wp_kses_post( $calendar ); ?>
		</div>
	</section>
	<?php
}

/**
 * 前台：友情链接模块。
 *
 * @param array $module 模块配置。
 * @return void
 */
function aurora_star_home_render_links( $module ) {
	$links = aurora_star_home_parse_links( isset( $module['links'] ) ? $module['links'] : '' );

	if ( empty( $links ) ) {
		return;
	}

	$blank = ! empty( $module['blank'] );
	?>
	<section class="ash-card">
		<div class="ash-head">
			<h3><i class="fa-solid fa-link" aria-hidden="true"></i><?php echo esc_html( (string) $module['title'] ); ?></h3>
		</div>
		<div class="ash-links">
			<?php foreach ( $links as $link ) : ?>
				<a href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $blank ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $link['name'] ); ?> <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

/**
 * 前台：资源下载模块（aurora-star-filemanager 的 asfm_download CPT）。
 *
 * 插件没启用、类型不存在或没有条目时什么也不输出，主题其余部分照常。
 *
 * @return void
 */
function aurora_star_home_render_downloads() {
	$settings = aurora_star_home_settings();

	if ( empty( $settings['downloads'] ) || ! post_type_exists( 'asfm_download' ) ) {
		return;
	}

	$count = max( 1, min( 12, (int) $settings['downloads_count'] ) );

	$query = new WP_Query(
		array(
			'post_type'           => 'asfm_download',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $query->have_posts() ) {
		return;
	}

	$total     = wp_count_posts( 'asfm_download' );
	$total     = isset( $total->publish ) ? (int) $total->publish : 0;
	$archive   = get_post_type_archive_link( 'asfm_download' );
	$title     = (string) $settings['downloads_title'];
	$subtitle  = '';

	if ( class_exists( '\AuroraStar\FileManager\Settings' ) && method_exists( '\AuroraStar\FileManager\Settings', 'get' ) ) {
		$subtitle = (string) \AuroraStar\FileManager\Settings::get( 'front_subtitle', '' );
	}

	if ( '' === $subtitle ) {
		$subtitle = __( '软件、驱动与素材，支持多条下载线路。', 'aurora-star' );
	}

	$icon_classes = array( 'ash-dl__icon', 'ash-dl__icon ash-dl__icon--alt', 'ash-dl__icon ash-dl__icon--green', 'ash-dl__icon ash-dl__icon--warm' );
	?>
	<section class="ash-module">
		<div class="ash-module__head">
			<div class="ash-module__title">
				<span class="ash-module__icon" aria-hidden="true"><i class="fa-solid fa-cloud-arrow-down"></i></span>
				<div>
					<h2><?php echo esc_html( $title ); ?> <span class="ash-count"><?php echo esc_html( number_format_i18n( $total ) ); ?> <?php esc_html_e( '个资源', 'aurora-star' ); ?></span></h2>
					<p><?php echo esc_html( $subtitle ); ?></p>
				</div>
			</div>
			<?php if ( $archive ) : ?>
				<a class="ash-more" href="<?php echo esc_url( (string) $archive ); ?>"><?php esc_html_e( '查看全部资源', 'aurora-star' ); ?> <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
			<?php endif; ?>
		</div>

		<div class="ash-dls">
			<?php $index = 0; ?>
			<?php while ( $query->have_posts() ) : ?>
				<?php
				$query->the_post();
				$post_id  = (int) get_the_ID();
				$version  = (string) get_post_meta( $post_id, '_asfm_version', true );
				$size     = (int) get_post_meta( $post_id, '_asfm_size', true );
				$dl_count = (int) get_post_meta( $post_id, '_asfm_download_count', true );
				$plats    = get_post_meta( $post_id, '_asfm_platform', true );
				$plats    = is_array( $plats ) ? array_values( array_filter( array_map( 'strval', $plats ) ) ) : array();
				$platform = $plats ? $plats[0] : '';

				$platform_label = $platform;
				if ( '' !== $platform && class_exists( '\AuroraStar\FileManager\Platforms' ) && method_exists( '\AuroraStar\FileManager\Platforms', 'label' ) ) {
					$platform_label = (string) \AuroraStar\FileManager\Platforms::label( $platform );
				}

				$dl_link = '';
				if ( class_exists( '\AuroraStar\FileManager\PublicSite\Site' ) && method_exists( '\AuroraStar\FileManager\PublicSite\Site', 'download_url' ) ) {
					$dl_link = (string) \AuroraStar\FileManager\PublicSite\Site::download_url( $post_id );
				}
				if ( '' === $dl_link ) {
					$dl_link = (string) get_permalink( $post_id );
				}

				$size_label = '';
				if ( $size > 0 ) {
					if ( class_exists( '\AuroraStar\FileManager\Services\Storage' ) && method_exists( '\AuroraStar\FileManager\Services\Storage', 'format_bytes' ) ) {
						$size_label = (string) \AuroraStar\FileManager\Services\Storage::format_bytes( $size );
					} else {
						$size_label = (string) size_format( $size );
					}
				}

				$icon_class = $icon_classes[ $index % count( $icon_classes ) ];
				$index++;
				?>
				<article class="ash-dl">
					<div class="ash-dl__top">
						<span class="<?php echo esc_attr( $icon_class ); ?>" aria-hidden="true"><i class="fa-solid fa-file-zipper"></i></span>
						<?php if ( '' !== $platform_label ) : ?>
							<span class="ash-dl__os"><?php echo esc_html( $platform_label ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="ash-dl__title"><a href="<?php echo esc_url( (string) get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
					<p class="ash-dl__desc"><?php echo esc_html( aurora_star_get_excerpt( $post_id, 60 ) ); ?></p>
					<div class="ash-dl__meta">
						<?php if ( '' !== $version ) : ?>
							<b><?php echo esc_html( 'v' . ltrim( $version, 'vV' ) ); ?></b>
						<?php endif; ?>
						<?php if ( '' !== $size_label ) : ?>
							<span><?php echo esc_html( $size_label ); ?></span>
						<?php endif; ?>
						<span><?php echo esc_html( number_format_i18n( $dl_count ) ); ?> <?php esc_html_e( '次下载', 'aurora-star' ); ?></span>
					</div>
					<a class="ash-dl__btn" href="<?php echo esc_url( $dl_link ); ?>"><i class="fa-solid fa-download" aria-hidden="true"></i> <?php esc_html_e( '立即下载', 'aurora-star' ); ?></a>
				</article>
			<?php endwhile; ?>
		</div>

		<?php if ( $archive ) : ?>
			<div class="ash-module__foot">
				<a class="ash-all" href="<?php echo esc_url( (string) $archive ); ?>"><?php esc_html_e( '查看全部', 'aurora-star' ); ?> <?php echo esc_html( number_format_i18n( $total ) ); ?> <?php esc_html_e( '个资源', 'aurora-star' ); ?> <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
			</div>
		<?php endif; ?>
	</section>
	<?php
	wp_reset_postdata();
}

/**
 * 前台样式：只在 CMS 首页加载。
 *
 * @return void
 */
function aurora_star_home_enqueue_assets() {
	if ( aurora_star_home_is_cms() ) {
		wp_enqueue_style(
			'aurora-star-home',
			AURORA_STAR_URI . '/assets/css/home.css',
			array( 'aurora-star-components' ),
			AURORA_STAR_VERSION
		);
	}

	// 全栏滑块推荐：首页（任何布局）或设置里勾选的归档 / 搜索页。
	if ( aurora_star_home_slider_active() ) {
		wp_enqueue_style(
			'aurora-star-slider',
			AURORA_STAR_URI . '/assets/css/slider.css',
			array( 'aurora-star-components' ),
			AURORA_STAR_VERSION
		);

		wp_enqueue_script(
			'aurora-star-slider',
			AURORA_STAR_URI . '/assets/js/slider.js',
			array(),
			AURORA_STAR_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aurora_star_home_enqueue_assets' );
