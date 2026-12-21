<?php
/**
 * Template Name: FAQ
 *
 * H2 = topic, H3 = question, text below = answer.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

adiva_page_assets();
get_header();

while ( have_posts() ) :
	the_post();
	$adiva_page = adiva_page_content();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'dpage dpage--faq' ); ?>>
		<header class="phero phero--center">
			<?php echo adiva_backdrop( 'aurora', 'dots', 'mandala', 'grain' ); // phpcs:ignore -- fixed markup. ?>
			<div class="container phero__inner">
				<?php adiva_page_hero_text( $adiva_page ); ?>
				<?php if ( count( $adiva_page['sections'] ) > 1 ) : ?>
					<nav class="topics" aria-label="<?php esc_attr_e( 'Topics', 'adiva' ); ?>">
						<?php foreach ( $adiva_page['sections'] as $adiva_s ) : ?>
							<a href="#<?php echo esc_attr( $adiva_s['id'] ); ?>"><?php echo esc_html( $adiva_s['title'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
		</header>

		<div class="container faq">
			<?php if ( $adiva_page['raw'] ) : ?>
				<div class="entry-content"><?php echo $adiva_page['raw']; // phpcs:ignore -- the_content(). ?></div>
			<?php endif; ?>
			<?php
			foreach ( $adiva_page['sections'] as $adiva_s ) :
				$adiva_qa = preg_split( '#<h3\b[^>]*>(.*?)</h3>#is', $adiva_s['html'], -1, PREG_SPLIT_DELIM_CAPTURE );
				?>
				<section class="faq__group" id="<?php echo esc_attr( $adiva_s['id'] ); ?>">
					<h2><?php echo esc_html( $adiva_s['title'] ); ?></h2>
					<div class="faq__list">
						<?php echo $adiva_qa[0]; // phpcs:ignore -- the_content(). ?>
						<?php for ( $adiva_i = 1, $adiva_n = count( $adiva_qa ); $adiva_i < $adiva_n; $adiva_i += 2 ) : ?>
							<details class="qa">
								<summary><span><?php echo wp_kses_post( $adiva_qa[ $adiva_i ] ); ?></span><i aria-hidden="true"></i></summary>
								<div class="qa__a"><?php echo $adiva_qa[ $adiva_i + 1 ]; // phpcs:ignore -- the_content(). ?></div>
							</details>
						<?php endfor; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>

		<?php
		adiva_page_cta(
			__( 'Still wondering?', 'adiva' ),
			__( 'Ask us anything. A real person reads every message.', 'adiva' ),
			array( array( __( 'Contact us', 'adiva' ), adiva_page_url( 'contact-us' ) ), array( __( 'Start a return', 'adiva' ), adiva_page_url( 'start-a-return' ) ) )
		);
		?>
	</article>
	<?php
endwhile;

get_footer();
