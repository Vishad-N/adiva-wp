<?php
/**
 * Instagram reels, directly under the hero.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_reels = adiva_reels();
if ( ! $adiva_reels ) {
	return;
}
$adiva_profile = (string) adiva_mod( 'adiva_social_instagram' ) ?: 'https://www.instagram.com/adiva_bags_accessory/';
?>
<section class="section reels" aria-labelledby="reels-title">
	<div class="container">
		<div class="reels__head" data-reveal>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'On Instagram', 'adiva' ); ?></p>
				<h2 class="section-title" id="reels-title"><?php esc_html_e( 'Watch us make it', 'adiva' ); ?></h2>
			</div>
			<a class="reels__follow" href="<?php echo esc_url( $adiva_profile ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'Follow ADiva', 'adiva' ); ?> <?php echo adiva_icon( 'arrow', 18 ); // phpcs:ignore ?>
			</a>
		</div>
		<ul class="reels__rail" role="list">
			<?php foreach ( $adiva_reels as $adiva_i => $adiva_r ) : ?>
				<li class="reel" data-reveal style="--i:<?php echo (int) $adiva_i; ?>">
					<figure class="reel__card">
						<?php if ( $adiva_r['cover'] ) : ?>
							<a class="reel__media" href="<?php echo esc_url( $adiva_r['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: caption */ __( 'Watch on Instagram: %s', 'adiva' ), $adiva_r['title'] ) ); ?>">
								<img src="<?php echo esc_url( $adiva_r['cover'] ); ?>" alt="" loading="lazy" decoding="async">
								<?php if ( $adiva_r['clip'] ) : ?>
									<video src="<?php echo esc_url( $adiva_r['clip'] ); ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
								<?php endif; ?>
								<span class="reel__play" aria-hidden="true"></span>
							</a>
						<?php else : ?>
							<div class="reel__media reel__media--embed">
								<iframe src="<?php echo esc_url( $adiva_r['url'] . 'embed/' ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s: caption */ __( 'Instagram reel: %s', 'adiva' ), $adiva_r['title'] ) ); ?>" loading="lazy" scrolling="no" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
							</div>
						<?php endif; ?>
						<figcaption class="reel__caption">
							<span><?php echo esc_html( $adiva_r['title'] ); ?></span>
							<a href="<?php echo esc_url( $adiva_r['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Watch reel', 'adiva' ); ?><span class="screen-reader-text">: <?php echo esc_html( $adiva_r['title'] ); ?></span></a>
						</figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
