<?php
/**
 * 主页/索引模板。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 首页 CMS 布局（主栏 + 侧栏）：在「Aurora Star 主题 → 首页布局」里开启。
if ( aurora_star_home_is_cms() ) {
	get_template_part( 'template-parts/home-cms' );
	get_footer();
	return;
}
?>

<div class="container aurora-star-layout">
	<?php aurora_star_home_render_slider(); ?>

	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="page-header">
			<h1 class="page-title"><?php single_post_title(); ?></h1>
		</header>
	<?php elseif ( is_front_page() ) : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="<?php echo esc_attr( aurora_star_post_grid_class() ); ?>">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i> ' . __( '上一页', 'aurora-star' ),
				'next_text' => __( '下一页', 'aurora-star' ) . ' <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
				'class'     => 'aurora-star-pagination',
			)
		);
		?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>

<?php
get_footer();
