<?php
/**
 * Homepage Instagram reels: the five links, plus the Customizer fields.
 *
 * With no cover image a card shows Instagram's own embed. With a cover (and
 * optionally a short clip) uploaded, the card is served from this site and
 * the clip plays on hover.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default reels, most viewed first: [ Instagram id, caption ].
 */
function adiva_reel_defaults(): array {
	return array(
		1 => array( 'DfRTZswx_l8', __( 'The women who weave our dreams', 'adiva' ) ),
		2 => array( 'DfXCWcszaPU', __( 'Export quality, now in India', 'adiva' ) ),
		3 => array( 'DhSsyTWyyDZ', __( 'From our factory to the world', 'adiva' ) ),
		4 => array( 'Dg2FfNlxpqs', __( 'Another dispatch, packed with love', 'adiva' ) ),
		5 => array( 'Df7Ompqx3FH', __( 'Packing day, with little helpers', 'adiva' ) ),
	);
}

/**
 * Reels to show. A slot whose link is emptied is skipped.
 */
function adiva_reels(): array {
	$out = array();
	foreach ( adiva_reel_defaults() as $i => $d ) {
		$url = (string) get_theme_mod( "adiva_reel_{$i}_url", 'https://www.instagram.com/reel/' . $d[0] . '/' );
		if ( ! preg_match( '#instagram\.com/(?:[\w.]+/)?(?:reels?|p)/([\w-]+)#', $url, $m ) ) {
			continue;
		}
		$out[] = array(
			'id'    => $m[1],
			'url'   => 'https://www.instagram.com/reel/' . $m[1] . '/',
			'title' => (string) get_theme_mod( "adiva_reel_{$i}_title", $d[1] ),
			'cover' => (string) get_theme_mod( "adiva_reel_{$i}_cover", '' ),
			'clip'  => (string) get_theme_mod( "adiva_reel_{$i}_clip", '' ),
		);
	}
	return $out;
}

/**
 * Customizer: ADiva Theme → Instagram reels.
 */
function adiva_reels_customize( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'adiva_reels',
		array(
			'title'       => __( 'Instagram reels', 'adiva' ),
			'panel'       => 'adiva',
			'description' => __( 'Homepage reel cards. Add a cover image (portrait, 9:16) and an optional short MP4 clip to play on hover. Without a cover, Instagram’s own preview is shown.', 'adiva' ),
		)
	);
	foreach ( adiva_reel_defaults() as $i => $d ) {
		$fields = array(
			/* translators: %d: reel number */
			'url'   => array( __( 'Reel %d: Instagram link', 'adiva' ), 'https://www.instagram.com/reel/' . $d[0] . '/', 'esc_url_raw' ),
			/* translators: %d: reel number */
			'title' => array( __( 'Reel %d: caption', 'adiva' ), $d[1], 'sanitize_text_field' ),
			/* translators: %d: reel number */
			'cover' => array( __( 'Reel %d: cover image', 'adiva' ), '', 'esc_url_raw' ),
			/* translators: %d: reel number */
			'clip'  => array( __( 'Reel %d: hover clip (MP4 link from the Media Library)', 'adiva' ), '', 'esc_url_raw' ),
		);
		foreach ( $fields as $key => $f ) {
			$id = "adiva_reel_{$i}_{$key}";
			$wp_customize->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $f[2] ) );
			$args = array( 'label' => sprintf( $f[0], $i ), 'section' => 'adiva_reels' );
			if ( 'cover' === $key ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $args ) );
			} else {
				$wp_customize->add_control( $id, $args + array( 'type' => 'title' === $key ? 'text' : 'url' ) );
			}
		}
	}
}
add_action( 'customize_register', 'adiva_reels_customize', 20 );
