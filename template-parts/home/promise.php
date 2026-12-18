<?php
/**
 * "Our promise to you" — a slim band of five pillars.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_pillars = array(
	array( 'hand', __( 'Hand made', 'adiva' ) ),
	array( 'leaf', __( 'Sustainably made', 'adiva' ) ),
	array( 'rabbit', __( 'Cruelty free', 'adiva' ) ),
	array( 'globe', __( 'Fair trade', 'adiva' ) ),
	array( 'award', __( 'Ethically made', 'adiva' ) ),
);
?>
<section class="promise" aria-labelledby="promise-title">
	<div class="container promise__inner">
		<h2 class="promise__title" id="promise-title"><?php esc_html_e( 'Our promise to you', 'adiva' ); ?></h2>
		<ul class="promise__list" role="list">
			<?php foreach ( $adiva_pillars as $adiva_pl ) : ?>
				<li class="promise__item">
					<span class="promise__icon" aria-hidden="true"><?php echo adiva_icon( $adiva_pl[0], 18 ); // phpcs:ignore ?></span>
					<span class="promise__label"><?php echo esc_html( $adiva_pl[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
