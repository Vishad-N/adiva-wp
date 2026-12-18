<?php
/**
 * "As seen on" infinite marquee.
 *
 * Shows publication names from the Customizer as a marquee. Until real press
 * exists it shows the #ADivaTribe photo grid instead (product photos if
 * those are cleared) — we never imply coverage that hasn't happened.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_press = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) adiva_mod( 'adiva_press' ) ) ) );
?>
<section class="marquee-section as-seen<?php echo $adiva_press ? '' : ' as-seen--grid'; ?>" aria-labelledby="as-seen-title">
	<h2 class="marquee-section__label" id="as-seen-title">
		<?php echo $adiva_press ? esc_html__( 'As seen on', 'adiva' ) : esc_html__( 'Spotted on the road · #ADivaTribe', 'adiva' ); ?>
	</h2>
	<?php if ( $adiva_press ) : ?>
	<div class="marquee" data-marquee>
			<ul class="marquee__track marquee__track--press">
				<?php for ( $adiva_r = 0; $adiva_r < 2; $adiva_r++ ) : ?>
					<?php foreach ( $adiva_press as $adiva_name ) : ?>
						<li<?php echo $adiva_r ? ' aria-hidden="true"' : ''; ?>><?php echo esc_html( $adiva_name ); ?></li>
					<?php endforeach; ?>
				<?php endfor; ?>
			</ul>
	</div>
	<?php else : ?>
		<?php
		// Customer photos (Customizer → Homepage images → #ADivaTribe); product photos if none are set.
		$adiva_tribe = array();
		foreach ( range( 1, 6 ) as $adiva_n ) {
			$adiva_img = adiva_home_image( 'tribe_' . $adiva_n, '(min-width: 1000px) 300px, (min-width: 700px) 30vw, 46vw', array( 'class' => 'tribe-grid__img' ) );
			if ( $adiva_img ) {
				$adiva_tribe[] = array( 'img' => $adiva_img, 'url' => adiva_home_link( 'tribe_' . $adiva_n ) ) + adiva_home_tribe_tag( $adiva_n );
			}
		}
		if ( ! $adiva_tribe ) {
			foreach ( adiva_get_products( array( 'limit' => 6, 'orderby' => 'popularity' ) ) as $adiva_p ) {
				$adiva_tribe[] = array(
					'img' => '<img class="tribe-grid__img" src="' . esc_url( $adiva_p['image'] ) . '" alt="' . esc_attr( $adiva_p['image_alt'] ?: $adiva_p['title'] ) . '" width="600" height="600" loading="lazy" decoding="async">',
					'url' => $adiva_p['url'],
					'tag' => '',
					'line' => '',
				);
			}
		}
		?>
		<ul class="tribe-grid" role="list">
			<?php foreach ( $adiva_tribe as $adiva_i => $adiva_t ) : ?>
				<li data-reveal style="--i:<?php echo (int) $adiva_i; ?>">
					<a class="tribe-grid__item" href="<?php echo esc_url( $adiva_t['url'] ); ?>">
						<span class="tribe-grid__frame"><?php echo $adiva_t['img']; // phpcs:ignore -- escaped above / in adiva_home_image(). ?></span>
						<?php if ( $adiva_t['tag'] || $adiva_t['line'] ) : ?>
							<span class="tribe-sticker" aria-hidden="true">
								<?php if ( $adiva_t['tag'] ) : ?><span class="tribe-sticker__tag"><?php echo esc_html( $adiva_t['tag'] ); ?></span><?php endif; ?>
								<?php if ( $adiva_t['line'] ) : ?><span class="tribe-sticker__line"><?php echo esc_html( $adiva_t['line'] ); ?></span><?php endif; ?>
							</span>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
