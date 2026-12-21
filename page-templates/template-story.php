<?php
/**
 * Template Name: Brand Story
 *
 * Editorial layout for About Us, Our Story, Sustainability and Behind the
 * Product. Each H2 in the editor becomes a section: text beside a photo, a
 * values grid (bulleted list), numbered steps (numbered list) or a quote band
 * (quote block).
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

adiva_page_assets();
get_header();

// Photos per page: hero first, then one per text section. Homepage image slots.
$adiva_photos = array(
	'our-story'          => array( 'hero_4', 'hero_3', 'fairtrade' ),
	'behind-the-product' => array( 'tile_clothing' ),
	'sustainability'     => array( 'hero_2', 'tile_bags', 'welcome', 'fairtrade' ),
);

while ( have_posts() ) :
	the_post();
	$adiva_page = adiva_page_content();
	$adiva_pics = $adiva_photos[ (string) get_post_field( 'post_name', get_the_ID() ) ] ?? array( 'hero_mobile', 'welcome', 'fairtrade' );
	$adiva_hero = adiva_arch_photo( array_shift( $adiva_pics ), '(min-width: 900px) 1180px, 220vw', true );
	$adiva_side = 0;
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'dpage dpage--story' ); ?>>
		<header class="phero phero--split">
			<?php echo adiva_backdrop( 'aurora', 'dots', 'mandala', 'grain' ); // phpcs:ignore -- fixed markup. ?>
			<div class="container phero__grid">
				<div class="phero__text">
					<?php adiva_page_hero_text( $adiva_page ); ?>
					<a class="button" href="<?php echo esc_url( adiva_shop_url() ); ?>"><?php esc_html_e( 'Shop the collection', 'adiva' ); ?></a>
				</div>
				<?php echo $adiva_hero; // phpcs:ignore -- built from escaped parts. ?>
			</div>
		</header>

		<?php if ( $adiva_page['raw'] ) : ?>
			<div class="container container--story"><div class="entry-content story__content"><?php echo $adiva_page['raw']; // phpcs:ignore -- the_content(). ?></div></div>
		<?php endif; ?>

		<?php
		foreach ( $adiva_page['sections'] as $adiva_s ) :
			$adiva_quote = '';
			$adiva_html  = $adiva_s['html'];
			if ( preg_match( '#<blockquote\b[^>]*>(.*?)</blockquote>#is', $adiva_html, $adiva_m ) ) {
				$adiva_quote = $adiva_m[1];
				$adiva_html  = trim( str_replace( $adiva_m[0], '', $adiva_html ) );
			}
			$adiva_ordered = (bool) preg_match( '#^<ol\b#i', $adiva_html );
			$adiva_list    = $adiva_ordered || preg_match( '#^<ul\b#i', $adiva_html ) ? adiva_list_items( $adiva_html ) : array();

			if ( $adiva_list ) :
				?>
				<section class="pband <?php echo $adiva_ordered ? 'pband--steps' : 'pband--values'; ?>">
					<?php echo adiva_backdrop( 'mandala' ); // phpcs:ignore -- fixed markup. ?>
					<div class="container">
						<h2 class="pband__title" data-reveal><?php echo esc_html( $adiva_s['title'] ); ?></h2>
						<<?php echo $adiva_ordered ? 'ol' : 'ul'; ?> class="<?php echo $adiva_ordered ? 'steps' : 'values'; ?>">
							<?php foreach ( $adiva_list as $adiva_i => $adiva_item ) : ?>
								<li data-reveal style="--i:<?php echo (int) $adiva_i; ?>">
									<h3><?php echo wp_kses_post( $adiva_item[0] ); ?></h3>
									<?php if ( $adiva_item[1] ) : ?>
										<p><?php echo wp_kses_post( $adiva_item[1] ); ?></p>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</<?php echo $adiva_ordered ? 'ol' : 'ul'; ?>>
					</div>
				</section>
				<?php
			else :
				$adiva_pic = $adiva_pics ? adiva_arch_photo( array_shift( $adiva_pics ), '(min-width: 900px) 1010px, 190vw' ) : '';
				?>
				<section class="chapter<?php echo $adiva_pic ? ( $adiva_side++ % 2 ? ' chapter--flip' : '' ) : ' chapter--solo'; ?>">
					<div class="container chapter__grid">
						<?php echo $adiva_pic; // phpcs:ignore -- built from escaped parts. ?>
						<div class="chapter__text" data-reveal>
							<h2><?php echo esc_html( $adiva_s['title'] ); ?></h2>
							<?php echo adiva_flourish(); // phpcs:ignore ?>
							<?php echo $adiva_html; // phpcs:ignore -- the_content(). ?>
						</div>
					</div>
				</section>
				<?php
			endif;

			if ( $adiva_quote ) :
				?>
				<section class="pquote">
					<?php echo adiva_backdrop( 'aurora', 'threads', 'grain' ); // phpcs:ignore -- fixed markup. ?>
					<blockquote class="container pquote__text" data-reveal><?php echo $adiva_quote; // phpcs:ignore -- the_content(). ?></blockquote>
				</section>
				<?php
			endif;
		endforeach;

		adiva_page_cta(
			__( 'Find the piece that finds you.', 'adiva' ),
			__( 'Hand-beaded, hand-embroidered, and never quite the same twice.', 'adiva' ),
			array( array( __( 'Shop now', 'adiva' ), adiva_shop_url() ), array( __( 'Say hello', 'adiva' ), adiva_page_url( 'contact-us' ) ) )
		);
		?>
	</article>
	<?php
endwhile;

get_footer();
