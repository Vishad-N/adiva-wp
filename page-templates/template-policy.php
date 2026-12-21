<?php
/**
 * Template Name: Policy
 *
 * Shipping, returns and privacy: highlight cards (list under the intro), a
 * contents list that follows the reader, and comfortable reading sections.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

adiva_page_assets();
get_header();

while ( have_posts() ) :
	the_post();
	$adiva_page  = adiva_page_content();
	$adiva_facts = adiva_list_items( $adiva_page['intro'] );
	$adiva_out   = 'data-privacy-opt-out' === get_post_field( 'post_name', get_the_ID() );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'dpage dpage--policy' ); ?>>
		<header class="phero phero--center">
			<?php echo adiva_backdrop( 'aurora', 'jali', 'mandala', 'grain' ); // phpcs:ignore -- fixed markup. ?>
			<div class="container phero__inner">
				<?php adiva_page_hero_text( $adiva_page ); ?>
			</div>
		</header>

		<?php if ( $adiva_facts ) : ?>
			<div class="container">
				<ul class="facts">
					<?php foreach ( $adiva_facts as $adiva_f ) : ?>
						<li><strong><?php echo wp_kses_post( $adiva_f[0] ); ?></strong><span><?php echo wp_kses_post( $adiva_f[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div class="container policy<?php echo count( $adiva_page['sections'] ) > 2 ? ' policy--toc' : ''; ?>">
			<?php if ( count( $adiva_page['sections'] ) > 2 ) : ?>
				<nav class="toc" aria-label="<?php esc_attr_e( 'On this page', 'adiva' ); ?>" data-toc>
					<p><?php esc_html_e( 'On this page', 'adiva' ); ?></p>
					<ol>
						<?php foreach ( $adiva_page['sections'] as $adiva_s ) : ?>
							<li><a href="#<?php echo esc_attr( $adiva_s['id'] ); ?>"><?php echo esc_html( $adiva_s['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>
			<div class="policy__body">
				<?php
				if ( ! $adiva_facts ) {
					echo $adiva_page['raw'] . $adiva_page['intro']; // phpcs:ignore -- the_content().
				}
				foreach ( $adiva_page['sections'] as $adiva_s ) :
					?>
					<section id="<?php echo esc_attr( $adiva_s['id'] ); ?>">
						<h2><?php echo esc_html( $adiva_s['title'] ); ?></h2>
						<?php echo $adiva_s['html']; // phpcs:ignore -- the_content(). ?>
					</section>
				<?php endforeach; ?>
				<?php if ( $adiva_out ) : ?>
					<h2 class="policy__form-title"><?php esc_html_e( 'Make your request', 'adiva' ); ?></h2>
					<?php adiva_form( 'optout' ); ?>
				<?php endif; ?>
			</div>
		</div>

		<?php
		adiva_page_cta(
			__( 'Need a hand?', 'adiva' ),
			__( 'If anything here is unclear, ask us. A real person reads every message.', 'adiva' ),
			array( array( __( 'Contact us', 'adiva' ), adiva_page_url( 'contact-us' ) ), array( __( 'Read the FAQ', 'adiva' ), adiva_page_url( 'faq' ) ) )
		);
		?>
	</article>
	<?php
endwhile;

get_footer();
