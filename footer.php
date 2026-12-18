<?php
/**
 * Footer: newsletter band, brand column + three link columns, legal bar,
 * then the off-canvas drawers and Quick View dialog.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_nl_msg = adiva_newsletter_message();
$adiva_social = array_filter(
	array(
		'instagram' => adiva_mod( 'adiva_social_instagram' ),
		'facebook'  => adiva_mod( 'adiva_social_facebook' ),
		'pinterest' => adiva_mod( 'adiva_social_pinterest' ),
		'youtube'   => adiva_mod( 'adiva_social_youtube' ),
		'tiktok'    => adiva_mod( 'adiva_social_tiktok' ),
		'x'         => adiva_mod( 'adiva_social_x' ),
		'whatsapp'  => adiva_mod( 'adiva_social_whatsapp' ),
		'linkedin'  => adiva_mod( 'adiva_social_linkedin' ),
	)
);
$adiva_social_names = array(
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'pinterest' => 'Pinterest',
	'youtube'   => 'YouTube',
	'tiktok'    => 'TikTok',
	'x'         => 'X',
	'whatsapp'  => 'WhatsApp',
	'linkedin'  => 'LinkedIn',
);
?>
</main>

<footer class="site-footer">
	<section class="newsletter" id="newsletter" aria-labelledby="newsletter-title">
		<div class="newsletter__inner container">
			<div class="newsletter__copy">
				<p class="eyebrow"><?php esc_html_e( 'Join the tribe', 'adiva' ); ?></p>
				<h2 class="newsletter__title" id="newsletter-title"><?php esc_html_e( 'Stories, new arrivals and first dibs on sales.', 'adiva' ); ?></h2>
			</div>
			<form class="newsletter__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="adiva_newsletter">
				<?php wp_nonce_field( 'adiva_newsletter', 'adiva_nl_nonce' ); ?>
				<label class="screen-reader-text" for="nl-email"><?php esc_html_e( 'Email address', 'adiva' ); ?></label>
				<input id="nl-email" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'adiva' ); ?>">
				<input class="hp-field" type="text" name="adiva_website" tabindex="-1" autocomplete="off" aria-hidden="true">
				<button class="button" type="submit"><?php esc_html_e( 'Subscribe', 'adiva' ); ?></button>
				<?php if ( $adiva_nl_msg ) : ?>
					<p class="newsletter__msg" role="status"><?php echo esc_html( $adiva_nl_msg ); ?></p>
				<?php endif; ?>
			</form>
		</div>
	</section>

	<div class="site-footer__body">
	<?php
	// Palace-arcade photo behind the footer, tinted maroon (Customize → Homepage images → Footer background).
	$adiva_fbg = adiva_home_image_source( 'footer_bg' );
	if ( $adiva_fbg ) :
		$adiva_fbg_sm = get_theme_mod( 'adiva_img_footer_bg' ) ? $adiva_fbg['src'] : adiva_asset( 'images/home/footer-bg-1200.webp' );
		?>
		<div class="site-footer__backdrop" aria-hidden="true" style="--footer-bg:url('<?php echo esc_url( $adiva_fbg['src'] ); ?>');--footer-bg-sm:url('<?php echo esc_url( $adiva_fbg_sm ); ?>')"></div>
	<?php endif; ?>
	<div class="site-footer__main container">
		<div class="footer-brand">
			<a class="wordmark wordmark--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="wordmark__name"><span class="wordmark__a">A</span>Diva</span>
				<span class="wordmark__tag"><?php esc_html_e( 'Made in India', 'adiva' ); ?></span>
			</a>
			<p class="footer-brand__text"><?php esc_html_e( 'Handcrafted bags, clothing and accessories for the free-spirited woman. Handmade, sustainably made, cruelty free and fair trade.', 'adiva' ); ?></p>
			<?php if ( $adiva_social ) : ?>
				<p class="social__label"><?php esc_html_e( 'Follow the journey', 'adiva' ); ?></p>
				<ul class="social">
					<?php foreach ( $adiva_social as $net => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank" title="<?php echo esc_attr( $adiva_social_names[ $net ] ); ?>"><?php echo adiva_icon( $net, 18 ); // phpcs:ignore ?><span class="screen-reader-text"><?php echo esc_html( $adiva_social_names[ $net ] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php
		adiva_footer_column( 'footer-collections' );
		adiva_footer_column( 'footer-company' );
		adiva_footer_column( 'footer-help' );
		?>
	</div>

	<div class="site-footer__legal">
		<div class="container site-footer__legal-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Made with love in India.', 'adiva' ); ?></p>
			<p class="secure"><?php echo adiva_icon( 'lock', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'Guaranteed secure checkout', 'adiva' ); ?></p>
			<ul class="payments" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'adiva' ); ?>">
				<?php foreach ( array_filter( array_map( 'trim', explode( ',', (string) get_theme_mod( 'adiva_payment_methods', 'Visa, Mastercard, Amex, PayPal, Apple Pay, UPI' ) ) ) ) as $adiva_pm ) : ?>
					<li class="payments__item"><?php echo adiva_payment_logo( $adiva_pm ); // phpcs:ignore -- built from fixed markup; text is escaped. ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/global/overlays' ); ?>

<?php wp_footer(); ?>
</body>
</html>
