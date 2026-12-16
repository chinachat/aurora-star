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
							// 第一页的头条已经占用了第一篇，列表里从第二篇开始。
							$aurora_skip = $aurora_featured ? 1 : 0;
							$aurora_i    = 0;

							foreach ( $GLOBALS['wp_query']->posts as $aurora_post ) {
								if ( $aurora_i < $aurora_skip ) {
									$aurora_i++;
									continue;
								}

								$aurora_i++;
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
