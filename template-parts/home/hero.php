<?php
/**
 * Homepage hero: full-bleed photo slides with the copy laid over them.
 *
 * Computers and landscape tablets cross-fade through up to four slides
 * (Customize → ADiva Theme → Hero slides). Phones and portrait tablets show
 * slide 1 over the portrait image, unchanged.
 *
 * All text sets share one grid cell, so the block never changes height and
 * the buttons never move. Only slide 1's headline is the page's <h1>.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_slides   = adiva_home_hero_slides();
$adiva_multi    = count( $adiva_slides ) > 1;
$adiva_interval = (float) get_theme_mod( 'adiva_hero_interval', 6.5 );
?>
<section class="hero hero--bleed<?php echo $adiva_multi ? ' hero--slides' : ''; ?>" aria-labelledby="hero-title"<?php echo $adiva_multi ? ' data-hero-slides style="--hero-interval:' . esc_attr( (string) $adiva_interval ) . 's"' : ''; ?>>
	<div class="hero__bgs">
		<?php foreach ( $adiva_slides as $adiva_i => $adiva_s ) : ?>
			<?php echo adiva_home_hero_picture( $adiva_i, $adiva_s['key'] ); // phpcs:ignore -- escaped inside. ?>
		<?php endforeach; ?>
	</div>
	<div class="hero__inner container">
		<div class="hero__copy">
			<div class="hero__head hero__stack">
				<?php foreach ( $adiva_slides as $adiva_i => $adiva_s ) : ?>
					<div class="hero__set<?php echo 0 === $adiva_i ? ' is-active' : ''; ?>" data-hero-set<?php echo $adiva_i ? ' aria-hidden="true"' : ''; ?>>
						<p class="eyebrow"><?php echo esc_html( $adiva_s['eyebrow'] ); ?></p>
						<?php if ( 0 === $adiva_i ) : ?>
							<h1 class="hero__title" id="hero-title"><?php echo esc_html( $adiva_s['title'] ); ?></h1>
						<?php else : ?>
							<p class="hero__title"><?php echo esc_html( $adiva_s['title'] ); ?></p>
						<?php endif; ?>
						<?php echo adiva_flourish( 'hero__flourish' ); // phpcs:ignore ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="hero__foot">
				<div class="hero__stack">
					<?php foreach ( $adiva_slides as $adiva_i => $adiva_s ) : ?>
						<p class="hero__text hero__set<?php echo 0 === $adiva_i ? ' is-active' : ''; ?>" data-hero-set<?php echo $adiva_i ? ' aria-hidden="true"' : ''; ?>><?php echo esc_html( $adiva_s['text'] ); ?></p>
					<?php endforeach; ?>
				</div>
				<div class="hero__ctas">
					<a class="button" href="<?php echo esc_url( adiva_category_url( 'new' ) ); ?>"><?php esc_html_e( 'Shop new arrivals', 'adiva' ); ?></a>
					<a class="button button--outline" href="<?php echo esc_url( adiva_page_url( 'our-story' ) ); ?>"><?php esc_html_e( 'Our story', 'adiva' ); ?></a>
				</div>
				<ul class="hero__pillars">
					<li><?php echo adiva_icon( 'hand', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Handmade', 'adiva' ); ?></li>
					<li><?php echo adiva_icon( 'leaf', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Sustainable', 'adiva' ); ?></li>
					<li><?php echo adiva_icon( 'globe', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Fair trade', 'adiva' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
	<?php if ( $adiva_multi ) : ?>
		<div class="hero__controls container">
			<div class="hero__dots" role="group" aria-label="<?php esc_attr_e( 'Hero slides', 'adiva' ); ?>">
				<?php foreach ( $adiva_slides as $adiva_i => $adiva_s ) : ?>
					<button type="button" class="hero__dot<?php echo 0 === $adiva_i ? ' is-active' : ''; ?>" data-hero-dot aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Show slide %d', 'adiva' ), $adiva_i + 1 ) ); ?>"<?php echo 0 === $adiva_i ? ' aria-current="true"' : ''; ?>><span></span></button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="hero__pause" data-hero-pause aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slideshow', 'adiva' ); ?>">
				<svg class="hero__pause-icon" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><rect x="3" y="2" width="3.2" height="12" rx="1"/><rect x="9.8" y="2" width="3.2" height="12" rx="1"/></svg>
				<svg class="hero__play-icon" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><path d="M4 2.5v11a.8.8 0 0 0 1.2.7l9-5.5a.8.8 0 0 0 0-1.4l-9-5.5A.8.8 0 0 0 4 2.5z"/></svg>
			</button>
		</div>
	<?php endif; ?>
</section>
