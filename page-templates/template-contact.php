<?php
/**
 * Template Name: Contact
 *
 * Hero text and contact details beside the message form. Details come from
 * Customize → ADiva Theme → Contact details.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

adiva_page_assets();
get_header();

while ( have_posts() ) :
	the_post();
	$adiva_page    = adiva_page_content();
	$adiva_details = adiva_contact_details();
	$adiva_help    = array(
		array( 'return', __( 'Start a return', 'adiva' ), __( 'Request a refund or an exchange online.', 'adiva' ), 'start-a-return' ),
		array( 'truck', __( 'Shipping', 'adiva' ), __( 'Dispatch, delivery times and customs.', 'adiva' ), 'shipping-info' ),
		array( 'chat', __( 'Common questions', 'adiva' ), __( 'Care, orders and payment.', 'adiva' ), 'faq' ),
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'dpage dpage--contact' ); ?>>
		<header class="phero phero--form">
			<?php echo adiva_backdrop( 'aurora', 'dots', 'mandala', 'grain' ); // phpcs:ignore -- fixed markup. ?>
			<div class="container phero__grid">
				<div class="phero__text">
					<?php adiva_page_hero_text( $adiva_page ); ?>
					<?php if ( $adiva_details ) : ?>
						<ul class="cdetails">
							<?php foreach ( $adiva_details as $adiva_d ) : ?>
								<li>
									<span class="cdetails__icon"><?php echo adiva_icon( $adiva_d['icon'], 20 ); // phpcs:ignore ?></span>
									<span class="cdetails__text">
										<strong><?php echo esc_html( $adiva_d['label'] ); ?></strong>
										<?php if ( $adiva_d['url'] ) : ?>
											<a href="<?php echo esc_url( $adiva_d['url'] ); ?>"><?php echo esc_html( $adiva_d['value'] ); ?></a>
										<?php else : ?>
											<span><?php echo nl2br( esc_html( $adiva_d['value'] ) ); ?></span>
										<?php endif; ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<?php adiva_editor_note( __( 'Add your email, phone, hours and address under Appearance → Customize → ADiva Theme → Contact details.', 'adiva' ) ); ?>
					<?php endif; ?>
				</div>
				<?php adiva_form( 'contact' ); ?>
			</div>
		</header>

		<section class="helpers">
			<div class="container">
				<h2 class="helpers__title" data-reveal><?php esc_html_e( 'Quick answers', 'adiva' ); ?></h2>
				<ul class="helpers__list">
					<?php foreach ( $adiva_help as $adiva_i => $adiva_h ) : ?>
						<li data-reveal style="--i:<?php echo (int) $adiva_i; ?>">
							<a href="<?php echo esc_url( adiva_page_url( $adiva_h[3] ) ); ?>">
								<?php echo adiva_icon( $adiva_h[0], 26 ); // phpcs:ignore ?>
								<strong><?php echo esc_html( $adiva_h[1] ); ?></strong>
								<span><?php echo esc_html( $adiva_h[2] ); ?></span>
								<?php echo adiva_icon( 'right', 18 ); // phpcs:ignore ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<?php if ( $adiva_page['raw'] || $adiva_page['intro'] || $adiva_page['sections'] ) : ?>
			<div class="container container--narrow"><div class="entry-content">
				<?php
				echo $adiva_page['raw'] . $adiva_page['intro']; // phpcs:ignore -- the_content().
				foreach ( $adiva_page['sections'] as $adiva_s ) {
					echo '<h2>' . esc_html( $adiva_s['title'] ) . '</h2>' . $adiva_s['html']; // phpcs:ignore -- the_content().
				}
				?>
			</div></div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
