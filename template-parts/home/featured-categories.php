<?php
/**
 * Featured categories: four large banners (Customizer → Homepage images).
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_keys = array( 'featured_1', 'featured_2', 'featured_3', 'featured_4' );
?>
<section class="section featured-cats" aria-labelledby="featured-cats-title">
	<div class="container">
		<?php adiva_section_heading( adiva_home_heading( 'featured' ), '', '', 'featured-cats-title' ); ?>
		<ul class="banner-grid" role="list">
			<?php foreach ( $adiva_keys as $adiva_i => $adiva_k ) : ?>
				<?php
				$adiva_img = adiva_home_image( $adiva_k, '(min-width: 768px) 46vw, 92vw', array( 'class' => 'banner-card__img' ) );
				if ( ! $adiva_img ) {
					continue;
				}
				?>
				<li class="banner-grid__item" data-reveal style="--i:<?php echo (int) $adiva_i; ?>">
					<a class="banner-card" href="<?php echo esc_url( adiva_home_link( $adiva_k ) ); ?>">
						<?php echo $adiva_img; // phpcs:ignore -- escaped inside. ?>
						<span class="banner-card__go" aria-hidden="true"><?php echo adiva_icon( 'arrow', 18 ); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
