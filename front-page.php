<?php
/**
 * Homepage: the brief's vertical rhythm of carousels and brand statements.
 *
 *  1. Announcement bar (header.php)
 *  2. Hero: copy + lifestyle photo
 *  3. Featured categories — four banners          (can be switched off)
 *  4. Best Sellers — grid with Add to bag         (can be switched off)
 *  5. Lifestyle banner — full width               (can be switched off)
 *  6. Spotted on the road / As seen on
 *  7. Shop New Arrivals — carousel
 *  8. Our promise to you — marquee
 *  9. Made for every chapter — bags carousel
 * 10. Explore the collections — banner rail       (can be switched off)
 * 11. Simply Stunning — clothing carousel
 * 12. Welcome to ADiva — brand story with photo
 * 13. Fair trade & ethically made
 * 14. Shop bags / clothing / jewelry tiles
 *
 * Images, links and switches: Appearance → Customize → ADiva Theme.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/home/hero' );
if ( adiva_home_section_on( 'reels' ) ) {
	get_template_part( 'template-parts/home/reels' );
}
if ( adiva_home_section_on( 'featured' ) ) {
	get_template_part( 'template-parts/home/featured-categories' );
}
if ( adiva_home_section_on( 'bestsellers' ) ) {
	get_template_part( 'template-parts/home/bestsellers' );
}
if ( adiva_home_section_on( 'lifestyle' ) ) {
	get_template_part( 'template-parts/home/lifestyle' );
}
get_template_part( 'template-parts/home/as-seen-on' );

$adiva_cat1 = (string) adiva_mod( 'adiva_carousel_1_cat' );
get_template_part(
	'template-parts/product/carousel',
	null,
	array(
		'id'       => 'new-arrivals',
		'eyebrow'  => __( 'Just landed', 'adiva' ),
		'title'    => adiva_mod( 'adiva_carousel_1_title' ),
		'link'     => adiva_category_url( $adiva_cat1 ),
		'products' => adiva_home_products( array( 'category' => $adiva_cat1, 'limit' => 12 ) ),
	)
);

get_template_part( 'template-parts/home/promise' );

$adiva_cat2 = (string) adiva_mod( 'adiva_carousel_2_cat' );
get_template_part(
	'template-parts/product/carousel',
	null,
	array(
		'id'       => 'every-chapter',
		'eyebrow'  => __( 'Handbags', 'adiva' ),
		'title'    => adiva_mod( 'adiva_carousel_2_title' ),
		'link'     => adiva_category_url( $adiva_cat2 ),
		'products' => adiva_home_products( array( 'category' => $adiva_cat2, 'limit' => 12, 'orderby' => 'popularity' ) ),
		'class'    => 'carousel-section--tinted',
	)
);

if ( adiva_home_section_on( 'collections' ) ) {
	get_template_part( 'template-parts/home/collections' );
}

$adiva_cat3 = (string) adiva_mod( 'adiva_carousel_3_cat' );
get_template_part(
	'template-parts/product/carousel',
	null,
	array(
		'id'       => 'simply-stunning',
		'eyebrow'  => __( 'Clothing', 'adiva' ),
		'title'    => adiva_mod( 'adiva_carousel_3_title' ),
		'link'     => adiva_category_url( $adiva_cat3 ),
		'products' => adiva_home_products( array( 'category' => $adiva_cat3, 'limit' => 12 ) ),
	)
);

get_template_part( 'template-parts/home/welcome' );
get_template_part( 'template-parts/home/fair-trade' );
get_template_part( 'template-parts/home/shop-cta' );

get_footer();
