<?php
/**
 * Full-width lifestyle banner (Customizer → Homepage images). The image
 * carries its own lettering, so no text is added on top.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_img = adiva_home_image( 'lifestyle', '100vw', array( 'class' => 'lifestyle__img' ) );
if ( ! $adiva_img ) {
	return;
}
$adiva_custom = (bool) get_theme_mod( 'adiva_img_lifestyle', '' );
?>
<section class="lifestyle" aria-label="<?php echo esc_attr( adiva_home_label( 'lifestyle' ) ); ?>" data-reveal>
	<a class="lifestyle__link" href="<?php echo esc_url( adiva_home_link( 'lifestyle' ) ); ?>">
		<picture>
			<?php if ( ! $adiva_custom ) : ?>
				<source media="(max-width: 640px)" srcset="<?php echo esc_url( adiva_asset( 'images/home/lifestyle-beaded-bags-mobile.webp' ) ); ?>" width="1012" height="1012">
			<?php endif; ?>
			<?php echo $adiva_img; // phpcs:ignore -- escaped inside. ?>
		</picture>
	</a>
</section>
