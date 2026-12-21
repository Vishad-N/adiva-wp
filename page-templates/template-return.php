<?php
/**
 * Template Name: Start a Return
 *
 * How it works (numbered list in the editor) beside the return request form.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

adiva_page_assets();
get_header();

while ( have_posts() ) :
	the_post();
	$adiva_page  = adiva_page_content();
	$adiva_steps = adiva_list_items( $adiva_page['intro'] );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'dpage dpage--return' ); ?>>
		<header class="phero phero--form">
			<?php echo adiva_backdrop( 'aurora', 'dots', 'mandala', 'grain' ); // phpcs:ignore -- fixed markup. ?>
			<div class="container phero__grid">
				<div class="phero__text">
					<?php adiva_page_hero_text( $adiva_page ); ?>
					<?php if ( $adiva_steps ) : ?>
						<ol class="stitchlist">
							<?php foreach ( $adiva_steps as $adiva_s ) : ?>
								<li><strong><?php echo wp_kses_post( $adiva_s[0] ); ?></strong> <span><?php echo wp_kses_post( $adiva_s[1] ); ?></span></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
					<p class="phero__more"><a href="<?php echo esc_url( adiva_page_url( 'return-policy' ) ); ?>"><?php esc_html_e( 'Read the Return Policy', 'adiva' ); ?></a></p>
				</div>
				<?php adiva_form( 'return' ); ?>
			</div>
		</header>
		<?php if ( $adiva_page['raw'] || $adiva_page['sections'] ) : ?>
			<div class="container container--narrow"><div class="entry-content">
				<?php
				echo $adiva_page['raw']; // phpcs:ignore -- the_content().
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
