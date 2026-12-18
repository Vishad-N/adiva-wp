<?php
/**
 * Collections rail: every remaining banner in a swipeable, snapping row.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_keys = array();
foreach ( adiva_home_slots() as $adiva_k => $adiva_s ) {
	if ( 'collections' === $adiva_s['group'] ) {
		$adiva_keys[] = $adiva_k;
	}
}
?>
<section class="section collections carousel-section" aria-labelledby="collections-title">
	<div class="container">
		<?php adiva_section_heading( adiva_home_heading( 'collections' ), '', '', 'collections-title' ); ?>
		<div class="carousel" data-carousel>
			<button class="carousel__arrow carousel__arrow--prev" type="button" data-prev disabled>
				<?php echo adiva_icon( 'left', 20 ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Previous', 'adiva' ); ?></span>
			</button>
			<ul class="carousel__track collections__track" role="list" tabindex="0" aria-label="<?php echo esc_attr( adiva_home_heading( 'collections' ) ); ?>">
				<?php foreach ( $adiva_keys as $adiva_k ) : ?>
					<?php
					$adiva_img = adiva_home_image( $adiva_k, '(min-width: 1100px) 44vw, (min-width: 768px) 60vw, 88vw', array( 'class' => 'banner-card__img' ) );
					if ( ! $adiva_img ) {
						continue;
					}
					?>
					<li class="carousel__slide">
						<a class="banner-card banner-card--rail" href="<?php echo esc_url( adiva_home_link( $adiva_k ) ); ?>">
							<?php echo $adiva_img; // phpcs:ignore -- escaped inside. ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<button class="carousel__arrow carousel__arrow--next" type="button" data-next>
				<?php echo adiva_icon( 'right', 20 ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Next', 'adiva' ); ?></span>
			</button>
			<div class="carousel__dots" data-dots></div>
		</div>
	</div>
</section>
