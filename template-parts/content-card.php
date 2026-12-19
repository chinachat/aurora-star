<?php
/**
 * 卡片式文章条目（首页/归档列表）。
 *
 * @package Aurora Star
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<a class="post-card__link" href="<?php the_permalink(); ?>">
		<?php if ( aurora_star_should_show_card_media() ) : ?>
			<div class="post-card__media">
				<?php echo aurora_star_thumbnail_html( 'aurora-star-card', array( 'class' => 'post-card__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php else : ?>
			<div class="post-card__media post-card__media--placeholder">
				<i class="fa-regular fa-image" aria-hidden="true"></i>
			</div>
		<?php endif; ?>

		<?php if ( is_sticky() ) : ?>
			<span class="aurora-pin-badge post-card__pin"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> <?php esc_html_e( '置顶', 'aurora-star' ); ?></span>
		<?php endif; ?>

		<div class="post-card__body">
			<?php
			$cats = get_the_category();
			if ( ! empty( $cats ) ) :
				?>
				<div class="post-card__cats">
					<?php
					foreach ( array_slice( $cats, 0, 2 ) as $cat ) {
						echo '<span class="post-card__cat">' . esc_html( $cat->name ) . '</span>';
					}
					?>
				</div>
			<?php endif; ?>

			<h2 class="post-card__title"><?php the_title(); ?></h2>

			<?php $aurora_excerpt = aurora_star_get_excerpt(); ?>
			<?php if ( '' !== $aurora_excerpt ) : ?>
				<div class="post-card__excerpt"><?php echo esc_html( $aurora_excerpt ); ?></div>
			<?php endif; ?>

			<div class="post-card__meta">
				<span class="post-card__meta-item">
					<i class="fa-regular fa-clock" aria-hidden="true"></i>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</span>
				<span class="post-card__meta-item">
					<i class="fa-regular fa-eye" aria-hidden="true"></i>
					<span class="screen-reader-text"><?php esc_html_e( '阅读数', 'aurora-star' ); ?></span>
					<?php echo esc_html( number_format_i18n( aurora_star_get_views( get_the_ID() ) ) ); ?>
				</span>
				<span class="post-card__meta-item post-card__meta-more">
					<?php esc_html_e( '阅读全文', 'aurora-star' ); ?>
					<i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
				</span>
			</div>
		</div>
	</a>
</article>
