<?php
/**
 * Best Sellers grid with an Add to Bag button on every card.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

$adiva_cat   = (string) get_theme_mod( 'adiva_bestsellers_cat', '' );
$adiva_items = adiva_home_products( array( 'category' => $adiva_cat, 'limit' => 8, 'orderby' => 'popularity' ) );
if ( ! $adiva_items ) {
	return;
}
?>
<section class="section bestsellers" aria-labelledby="bestsellers-title">
	<div class="container">
		<?php adiva_section_heading( adiva_home_heading( 'bestsellers' ), '', adiva_category_url( $adiva_cat ? $adiva_cat : 'best-sellers' ), 'bestsellers-title' ); ?>
		<ul class="product-grid product-grid--home" role="list">
			<?php foreach ( $adiva_items as $adiva_p ) : ?>
				<li class="product-grid__item">
					<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $adiva_p, 'add' => true ) ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
