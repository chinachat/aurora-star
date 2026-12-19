<?php
/**
 * 首页 CMS 布局：主栏（头条 + 最新文章 + 资源下载）+ 侧栏模块。
 *
 * 由 index.php 在 aurora_star_home_is_cms() 为真时载入。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aurora_home     = aurora_star_home_settings();
$aurora_featured = ( ! empty( $aurora_home['featured'] ) && ! is_paged() ) ? aurora_star_home_featured_post() : null;
$aurora_modules  = aurora_star_home_active_modules();
?>
<div class="container aurora-star-layout">
	<div class="ash-wrap">
		<?php aurora_star_home_render_slider(); ?>

		<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></h1>
		<div class="ash-grid">
			<div class="ash-main">

				<?php if ( $aurora_featured ) : ?>
					<?php aurora_star_home_render_featured( $aurora_featured ); ?>
				<?php endif; ?>

				<?php if ( have_posts() ) : ?>
					<section class="ash-posts">
						<div class="ash-sec-head">
							<h2><i class="fa-regular fa-file-lines" aria-hidden="true"></i> <?php esc_html_e( '最新文章', 'aurora-star' ); ?></h2>
						</div>

						<div class="post-grid post-grid--list">
							<?php
							// 精选可能来自任意置顶文章，不一定是主查询的第一篇；
							// 按文章 ID 去重，避免“最新文章”列表重复出现同一篇。
							$aurora_featured_id = $aurora_featured ? (int) $aurora_featured->ID : 0;

							foreach ( $GLOBALS['wp_query']->posts as $aurora_post ) {
								if ( (int) $aurora_post->ID === $aurora_featured_id ) {
									continue;
								}

								$GLOBALS['post'] = $aurora_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
								setup_postdata( $aurora_post );
								get_template_part( 'template-parts/content', 'card' );
							}

							wp_reset_postdata();
							?>
						</div>

						<?php
						the_posts_pagination(
							array(
								'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i> ' . esc_html__( '上一页', 'aurora-star' ),
								'next_text' => esc_html__( '下一页', 'aurora-star' ) . ' <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
								'class'     => 'aurora-star-pagination',
							)
						);
						?>
					</section>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>

				<?php aurora_star_home_render_downloads(); ?>

			</div>

			<?php if ( $aurora_modules ) : ?>
				<aside class="ash-sidebar">
					<?php foreach ( $aurora_modules as $aurora_module ) : ?>
						<?php aurora_star_home_render_module( $aurora_module ); ?>
					<?php endforeach; ?>
				</aside>
			<?php endif; ?>
		</div>
	</div>
</div>
