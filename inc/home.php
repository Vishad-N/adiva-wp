<?php
/**
 * Homepage images and sections, editable in Appearance → Customize →
 * ADiva Theme → Homepage images / Homepage sections.
 *
 * Every image slot ships with a WebP default in assets/images/home/. The
 * store team can replace any of them with a Media Library upload, change
 * where it links and its description, without touching code.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/**
 * Image slots: key => [ group, default file (no extension), extra widths,
 * width, height, default link (category slug or /path/), description ].
 *
 * @return array<string, array{group:string,file:string,widths:int[],w:int,h:int,link:string,label:string}>
 */
function adiva_home_slots(): array {
	$s = static fn( string $group, string $file, array $widths, int $w, int $h, string $link, string $label ) => compact( 'group', 'file', 'widths', 'w', 'h', 'link', 'label' );
	return array(
		'hero'           => $s( 'hero', 'hero-desktop', array( 1280 ), 2560, 1328, '', __( 'Woman in a champagne silk saree holding a black hand-embroidered ADiva envelope clutch', 'adiva' ) ),
		'hero_2'         => $s( 'hero', 'hero-slide-2', array( 1280 ), 2560, 1328, '', __( 'Woman in a white sundress holding a navy beaded ADiva pouch with a white anchor', 'adiva' ) ),
		'hero_3'         => $s( 'hero', 'hero-slide-3', array( 1280 ), 2560, 1328, '', __( 'Woman in an ivory slip dress holding a black beaded ADiva martini clutch', 'adiva' ) ),
		'hero_4'         => $s( 'hero', 'hero-slide-4', array( 1280 ), 2560, 1328, '', __( 'Woman in a gold embellished saree holding a round multicolour beaded ADiva bag', 'adiva' ) ),
		'footer_bg'      => $s( 'footer', 'footer-bg', array( 1200 ), 2400, 1268, '', '' ),
		'hero_mobile'    => $s( 'hero', 'hero-mobile', array( 480 ), 1080, 1848, '', '' ),
		'featured_1'     => $s( 'featured', 'banner-little-bags', array( 800 ), 2048, 1012, 'statement-clutches', __( 'Little Bags – Big Statement!', 'adiva' ) ),
		'featured_2'     => $s( 'featured', 'banner-envelope-clutches', array( 800 ), 2048, 1012, 'clutches', __( 'Envelope Clutches', 'adiva' ) ),
		'featured_3'     => $s( 'featured', 'banner-shoulder-bags', array( 800 ), 2048, 1012, 'shoulder-bags', __( 'Shoulder Bags', 'adiva' ) ),
		'featured_4'     => $s( 'featured', 'banner-tote-bags', array( 800 ), 2048, 1012, 'totes', __( 'Tote Bags', 'adiva' ) ),
		'lifestyle'      => $s( 'lifestyle', 'lifestyle-beaded-bags', array( 1200, 800 ), 2048, 1012, 'handbags', __( 'ADiva handcrafted beaded bags', 'adiva' ) ),
		'collection_1'   => $s( 'collections', 'banner-box-clutches', array( 800 ), 2048, 1012, 'box-clutches', __( 'Box Clutches', 'adiva' ) ),
		'collection_2'   => $s( 'collections', 'banner-crossbody-bags', array( 800 ), 2048, 1012, 'crossbody-bags', __( 'Crossbody Bags', 'adiva' ) ),
		'collection_3'   => $s( 'collections', 'banner-coin-bags', array( 800 ), 2048, 1012, 'beaded-coin-pouches', __( 'Coin Bags', 'adiva' ) ),
		'collection_4'   => $s( 'collections', 'banner-zipper-pouches', array( 800 ), 2048, 1012, 'pouches', __( 'Zipper Pouches', 'adiva' ) ),
		'collection_5'   => $s( 'collections', 'banner-macrame-bags', array( 800 ), 2048, 1012, 'macrame-bags', __( 'The Macramé Bags', 'adiva' ) ),
		'collection_6'   => $s( 'collections', 'banner-leather-bags', array( 800 ), 2048, 1012, 'leather-bags', __( 'Leather Bags', 'adiva' ) ),
		'collection_7'   => $s( 'collections', 'banner-art-of-detail', array( 800 ), 2048, 1012, 'beaded-collection', __( 'The Beaded Collection', 'adiva' ) ),
		'collection_8'   => $s( 'collections', 'banner-crafted-by-hands', array( 800 ), 2048, 1012, 'handbags', __( 'ADiva handmade bags', 'adiva' ) ),
		'welcome'        => $s( 'story', 'welcome-bags', array( 700 ), 1328, 1012, '', __( 'Handmade ADiva bags arranged on white plinths', 'adiva' ) ),
		'fairtrade'      => $s( 'story', 'fairtrade-ladybug', array( 500 ), 1012, 1012, '', __( 'Close-up of a red and black hand-beaded ladybug coin purse', 'adiva' ) ),
		'tile_bags'      => $s( 'tiles', 'tile-bags', array( 500 ), 810, 1012, '', __( 'Woman carrying a floral ADiva tote bag', 'adiva' ) ),
		'tile_clothing'  => $s( 'tiles', 'tile-clothing', array( 500 ), 640, 1012, '', __( 'Model in a red dress holding a beaded ADiva bag', 'adiva' ) ),
		'tile_jewelry'   => $s( 'tiles', 'tile-jewelry', array( 400 ), 483, 604, '', __( 'Colourful hand-beaded tassel earrings on a linen stand', 'adiva' ) ),
		'tribe_1'        => $s( 'tribe', 'tribe-1', array( 440 ), 890, 498, 'totes', __( 'Smiling woman by the sea carrying a floral embroidered ADiva tote', 'adiva' ) ),
		'tribe_2'        => $s( 'tribe', 'tribe-2', array( 440 ), 890, 498, 'handbags', __( 'Woman in a sun hat with a round embroidered ADiva straw bag', 'adiva' ) ),
		'tribe_3'        => $s( 'tribe', 'tribe-3', array( 440 ), 890, 498, 'totes', __( 'Laughing woman in a pink dress with an embroidered ADiva canvas tote', 'adiva' ) ),
		'tribe_4'        => $s( 'tribe', 'tribe-4', array( 440 ), 890, 498, 'shoulder-bags', __( 'Woman at a café table with a tasselled embroidered ADiva shoulder bag', 'adiva' ) ),
		'tribe_5'        => $s( 'tribe', 'tribe-5', array( 440 ), 890, 498, 'shoulder-bags', __( 'Woman at sunset on the beach with a maroon embroidered ADiva bag', 'adiva' ) ),
		'tribe_6'        => $s( 'tribe', 'tribe-6', array( 440 ), 890, 498, 'handbags', __( 'Woman in a market lane with a navy embroidered ADiva tote', 'adiva' ) ),
	);
}

/**
 * Category slugs used by the homepage banners, so the setup tool can
 * create the ones the menu doesn't already create.
 *
 * @return array<string, string> slug => name
 */
function adiva_home_category_slugs(): array {
	$out = array();
	foreach ( adiva_home_slots() as $slot ) {
		$link = $slot['link'];
		if ( $link && '/' !== $link[0] && false === strpos( $link, '://' ) && $slot['label'] ) {
			$out[ $link ] = $slot['label'];
		}
	}
	return $out;
}

/**
 * Link for a slot: Customizer value, else its default category.
 */
function adiva_home_link( string $key ): string {
	$slots = adiva_home_slots();
	$link  = trim( (string) get_theme_mod( 'adiva_img_' . $key . '_link', '' ) );
	if ( '' === $link ) {
		$link = $slots[ $key ]['link'] ?? '';
	}
	if ( '' === $link ) {
		return '';
	}
	if ( '/' === $link[0] ) {
		return home_url( $link );
	}
	if ( false !== strpos( $link, '://' ) ) {
		return $link;
	}
	return adiva_category_url( $link );
}

/**
 * Description (alt text) for a slot.
 */
function adiva_home_label( string $key ): string {
	$label = trim( (string) get_theme_mod( 'adiva_img_' . $key . '_label', '' ) );
	return '' !== $label ? $label : ( adiva_home_slots()[ $key ]['label'] ?? '' );
}

/**
 * Responsive <img> for a slot: the Customizer upload when set, otherwise
 * the bundled WebP with its smaller widths in srcset. Returns '' when the
 * slot has neither.
 *
 * @param string $key   Slot key.
 * @param string $sizes sizes attribute.
 * @param array  $attr  Extra attributes (class, loading, fetchpriority…).
 */
function adiva_home_image( string $key, string $sizes = '100vw', array $attr = array() ): string {
	$slot = adiva_home_slots()[ $key ] ?? null;
	if ( ! $slot ) {
		return '';
	}
	$attr = wp_parse_args(
		$attr,
		array( 'alt' => adiva_home_label( $key ), 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => $sizes )
	);
	if ( 'eager' === $attr['loading'] ) {
		unset( $attr['loading'] );
	}

	$upload = (string) get_theme_mod( 'adiva_img_' . $key, '' );
	if ( $upload ) {
		$id = attachment_url_to_postid( $upload );
		if ( $id ) {
			return wp_get_attachment_image( $id, 'full', false, $attr );
		}
		$src = $upload;
		$w   = $slot['w'];
		$h   = $slot['h'];
		$set = '';
	} elseif ( $slot['file'] ) {
		$src = adiva_asset( 'images/home/' . $slot['file'] . '.webp' );
		$w   = $slot['w'];
		$h   = $slot['h'];
		$set = array( $src . ' ' . $w . 'w' );
		foreach ( $slot['widths'] as $sw ) {
			$set[] = adiva_asset( 'images/home/' . $slot['file'] . '-' . $sw . '.webp' ) . ' ' . $sw . 'w';
		}
		$set = implode( ', ', $set );
	} else {
		return '';
	}

	$html = '<img src="' . esc_url( $src ) . '"';
	if ( $set ) {
		$html .= ' srcset="' . esc_attr( $set ) . '"';
	} else {
		unset( $attr['sizes'] );
	}
	$html .= ' width="' . (int) $w . '" height="' . (int) $h . '"';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $value ) . '"';
	}
	return $html . '>';
}

/**
 * src/srcset/size of a slot, from the Customizer upload or the bundled
 * WebP files. Used for <picture> sources.
 *
 * @return array{src:string,srcset:string,w:int,h:int}|null
 */
function adiva_home_image_source( string $key ): ?array {
	$slot = adiva_home_slots()[ $key ] ?? null;
	if ( ! $slot ) {
		return null;
	}
	$upload = (string) get_theme_mod( 'adiva_img_' . $key, '' );
	if ( $upload ) {
		$id = attachment_url_to_postid( $upload );
		if ( $id ) {
			$meta = wp_get_attachment_image_src( $id, 'full' );
			if ( $meta ) {
				return array(
					'src'    => $meta[0],
					'srcset' => (string) wp_get_attachment_image_srcset( $id, 'full' ) ?: $meta[0],
					'w'      => (int) $meta[1],
					'h'      => (int) $meta[2],
				);
			}
		}
		return array( 'src' => $upload, 'srcset' => $upload, 'w' => $slot['w'], 'h' => $slot['h'] );
	}
	if ( ! $slot['file'] ) {
		return null;
	}
	$src = adiva_asset( 'images/home/' . $slot['file'] . '.webp' );
	$set = array( $src . ' ' . $slot['w'] . 'w' );
	foreach ( $slot['widths'] as $sw ) {
		$set[] = adiva_asset( 'images/home/' . $slot['file'] . '-' . $sw . '.webp' ) . ' ' . $sw . 'w';
	}
	return array( 'src' => $src, 'srcset' => implode( ', ', $set ), 'w' => $slot['w'], 'h' => $slot['h'] );
}

/**
 * Default sticker copy for the #ADivaTribe photos: [ hashtag, slogan ].
 * Editable per photo under Customize → Homepage images → #ADivaTribe.
 *
 * @return array<int, string[]>
 */
function adiva_home_tribe_tag_defaults(): array {
	return array(
		1 => array( '#vibe', __( 'Coastline calling', 'adiva' ) ),
		2 => array( '#slowliving', __( 'Doorways & daydreams', 'adiva' ) ),
		3 => array( '#bloommode', __( 'Main character energy', 'adiva' ) ),
		4 => array( '#cafehours', __( 'Sip, stitch, repeat', 'adiva' ) ),
		5 => array( '#goldenhour', __( 'Chasing sunsets', 'adiva' ) ),
		6 => array( '#bazaarlove', __( 'Carry the colour', 'adiva' ) ),
	);
}

/**
 * Sticker copy for one #ADivaTribe photo.
 *
 * @return array{tag:string,line:string}
 */
function adiva_home_tribe_tag( int $n ): array {
	$d = adiva_home_tribe_tag_defaults()[ $n ] ?? array( '', '' );
	return array(
		'tag'  => trim( (string) get_theme_mod( 'adiva_tribe_' . $n . '_tag', $d[0] ) ),
		'line' => trim( (string) get_theme_mod( 'adiva_tribe_' . $n . '_line', $d[1] ) ),
	);
}

/**
 * Default copy for hero slides 2–4: [ small label, headline, text ].
 *
 * @return array<int, string[]>
 */
function adiva_home_hero_slide_defaults(): array {
	return array(
		2 => array( __( 'New arrivals', 'adiva' ), __( 'Made slowly. Worn beautifully.', 'adiva' ), __( 'Discover the latest handcrafted bags and clutches from our artisans in India.', 'adiva' ) ),
		3 => array( __( 'The Fall Edit', 'adiva' ), __( 'Timeless pieces for the free-spirited.', 'adiva' ), __( 'Sustainable, fair trade, and crafted by hand — designed for every journey.', 'adiva' ) ),
		4 => array( __( 'Handmade in India', 'adiva' ), __( 'Every stitch tells a story.', 'adiva' ), __( 'Fair wages, safe workshops, and generations of craft in every piece.', 'adiva' ) ),
	);
}

/**
 * Hero slides: image slot + copy. Slide 1 uses the original hero text
 * settings; slides 2–4 have their own (Customize → ADiva Theme → Hero slides).
 * A slide with an empty title is skipped.
 *
 * @return array<int, array{key:string,eyebrow:string,title:string,text:string}>
 */
function adiva_home_hero_slides(): array {
	$defaults = adiva_home_hero_slide_defaults();
	$slides = array(
		array(
			'key'     => 'hero',
			'eyebrow' => (string) adiva_mod( 'adiva_hero_eyebrow' ),
			'title'   => (string) adiva_mod( 'adiva_hero_title' ),
			'text'    => (string) adiva_mod( 'adiva_hero_text' ),
		),
	);
	foreach ( $defaults as $n => $d ) {
		$mod   = static fn( string $f, string $def ): string => trim( (string) get_theme_mod( 'adiva_hero_' . $n . '_' . $f, $def ) );
		$title = $mod( 'title', $d[1] );
		if ( '' === $title ) {
			continue;
		}
		$slides[] = array(
			'key'     => 'hero_' . $n,
			'eyebrow' => $mod( 'eyebrow', $d[0] ),
			'title'   => $title,
			'text'    => $mod( 'text', $d[2] ),
		);
	}
	return get_theme_mod( 'adiva_hero_rotate', true ) ? $slides : array_slice( $slides, 0, 1 );
}

/**
 * Background picture for one hero slide. The first slide also carries the
 * portrait phone image; the others are hidden on phones and lazy-loaded.
 */
function adiva_home_hero_picture( int $index, string $key ): string {
	$first = 0 === $index;
	$html  = '<picture class="hero__bg' . ( $first ? ' is-active' : '' ) . '" data-hero-bg>';
	if ( $first ) {
		$s = adiva_home_image_source( 'hero_mobile' );
		if ( $s ) {
			$html .= '<source media="(max-width: 599px), (max-width: 1099px) and (orientation: portrait)" srcset="' . esc_attr( $s['srcset'] ) . '" sizes="100vw" width="' . (int) $s['w'] . '" height="' . (int) $s['h'] . '">';
		}
	}
	$attr  = $first
		? array( 'class' => 'hero__img', 'loading' => 'eager', 'fetchpriority' => 'high' )
		: array( 'class' => 'hero__img', 'loading' => 'lazy', 'fetchpriority' => 'low' );
	$html .= adiva_home_image( $key, '100vw', $attr );
	return $html . '</picture>';
}

/**
 * Products for a homepage row, skipping any an earlier row already showed,
 * so Best Sellers, New Arrivals and the category rows don't repeat each
 * other. If the catalogue is too small to fill a row with fresh products,
 * the row is topped up with repeats rather than left short.
 *
 * @param array $args adiva_get_products() arguments.
 */
function adiva_home_products( array $args ): array {
	static $shown = array();
	$limit = (int) ( $args['limit'] ?? 12 );
	$items = adiva_get_products( array_merge( $args, array( 'exclude' => array_keys( $shown ) ) ) );
	$min   = min( $limit, 4 );
	if ( count( $items ) < $min ) {
		$have = array_column( $items, 'id' );
		foreach ( adiva_get_products( $args ) as $p ) {
			if ( count( $items ) >= $min ) {
				break;
			}
			if ( ! in_array( $p['id'], $have, true ) ) {
				$items[] = $p;
			}
		}
	}
	foreach ( $items as $p ) {
		$shown[ (int) $p['id'] ] = true;
	}
	return $items;
}

/**
 * Is a homepage section switched on? (Customizer → Homepage sections.)
 */
function adiva_home_section_on( string $id ): bool {
	return (bool) get_theme_mod( 'adiva_show_' . $id, true );
}

/**
 * Section headings, editable in the Customizer.
 */
function adiva_home_heading( string $id ): string {
	$defaults = array(
		'featured'    => __( 'Featured categories', 'adiva' ),
		'bestsellers' => __( 'Best Sellers', 'adiva' ),
		'collections' => __( 'Explore the collections', 'adiva' ),
	);
	$value = trim( (string) get_theme_mod( 'adiva_heading_' . $id, '' ) );
	return '' !== $value ? $value : ( $defaults[ $id ] ?? '' );
}

/**
 * Customizer: one section for images, one for section switches.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function adiva_home_customize_register( $wp_customize ): void {
	$wp_customize->add_section(
		'adiva_home_images',
		array(
			'title'       => __( 'Homepage images', 'adiva' ),
			'panel'       => 'adiva',
			'description' => __( 'Replace any homepage picture. Banners look best at 2048 × 1012 px (about 2:1). The hero rotates through four wide images (about 2560 × 1330 px) on computers and landscape tablets; phones and portrait tablets show the single portrait image (about 1080 × 1920 px). Keep the model on the right of the wide images, where there is no text. Leave an image empty to use the built-in one. Link: a category slug (e.g. totes), a path (/about-us/) or a full URL.', 'adiva' ),
		)
	);
	$groups = array(
		'hero'        => __( 'Hero', 'adiva' ),
		'featured'    => __( 'Featured categories', 'adiva' ),
		'lifestyle'   => __( 'Lifestyle banner', 'adiva' ),
		'collections' => __( 'Collections rail', 'adiva' ),
		'story'       => __( 'Welcome / Fair trade', 'adiva' ),
		'tiles'       => __( 'Shop by category tiles', 'adiva' ),
		'tribe'       => __( '#ADivaTribe photos', 'adiva' ),
		'footer'      => __( 'Footer background', 'adiva' ),
	);
	$count = array();
	foreach ( adiva_home_slots() as $key => $slot ) {
		$count[ $slot['group'] ] = ( $count[ $slot['group'] ] ?? 0 ) + 1;
		/* translators: 1: group name, 2: number */
		$name = sprintf( __( '%1$s · image %2$d', 'adiva' ), $groups[ $slot['group'] ], $count[ $slot['group'] ] );
		$hero = array(
			'hero'        => __( 'Hero · slide 1 (wide)', 'adiva' ),
			'hero_2'      => __( 'Hero · slide 2 (wide)', 'adiva' ),
			'hero_3'      => __( 'Hero · slide 3 (wide)', 'adiva' ),
			'hero_4'      => __( 'Hero · slide 4 (wide)', 'adiva' ),
			'hero_mobile' => __( 'Hero · phone and portrait tablet', 'adiva' ),
		);
		$name = $hero[ $key ] ?? $name;

		$wp_customize->add_setting( 'adiva_img_' . $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'adiva_img_' . $key,
				array( 'label' => $name, 'section' => 'adiva_home_images' )
			)
		);
		if ( '' === $slot['label'] ) {
			continue;
		}
		$wp_customize->add_setting( 'adiva_img_' . $key . '_label', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			'adiva_img_' . $key . '_label',
			array(
				'label'       => __( 'Description (for search engines and screen readers)', 'adiva' ),
				'description' => $slot['label'] ? sprintf( /* translators: %s: default text */ __( 'Default: %s', 'adiva' ), $slot['label'] ) : '',
				'section'     => 'adiva_home_images',
				'type'        => 'text',
			)
		);
		if ( in_array( $slot['group'], array( 'featured', 'lifestyle', 'collections', 'tribe' ), true ) ) {
			$wp_customize->add_setting( 'adiva_img_' . $key . '_link', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
			$wp_customize->add_control(
				'adiva_img_' . $key . '_link',
				array(
					'label'       => __( 'Link', 'adiva' ),
					/* translators: %s: default link */
					'description' => sprintf( __( 'Default: %s', 'adiva' ), $slot['link'] ),
					'section'     => 'adiva_home_images',
					'type'        => 'text',
				)
			);
		}
		if ( 'tribe' === $slot['group'] ) {
			$n = (int) substr( $key, 6 );
			$d = adiva_home_tribe_tag_defaults()[ $n ] ?? array( '', '' );
			foreach ( array( 'tag' => __( 'Sticker hashtag', 'adiva' ), 'line' => __( 'Sticker slogan', 'adiva' ) ) as $f => $lbl ) {
				$wp_customize->add_setting( 'adiva_tribe_' . $n . '_' . $f, array( 'default' => 'tag' === $f ? $d[0] : $d[1], 'sanitize_callback' => 'sanitize_text_field' ) );
				$wp_customize->add_control(
					'adiva_tribe_' . $n . '_' . $f,
					array(
						'label'       => $lbl,
						'description' => __( 'Leave both empty to hide the sticker.', 'adiva' ),
						'section'     => 'adiva_home_images',
						'type'        => 'text',
					)
				);
			}
		}
	}

	$wp_customize->add_section(
		'adiva_home_hero_slides',
		array(
			'title'       => __( 'Hero slides', 'adiva' ),
			'panel'       => 'adiva',
			'description' => __( 'On computers and landscape tablets the hero rotates through up to four slides. Slide 1 uses the hero text under Homepage. Empty a slide title to drop that slide. Images: Homepage images → Hero.', 'adiva' ),
		)
	);
	$wp_customize->add_setting( 'adiva_hero_rotate', array( 'default' => true, 'sanitize_callback' => 'adiva_sanitize_checkbox' ) );
	$wp_customize->add_control( 'adiva_hero_rotate', array( 'label' => __( 'Rotate hero slides', 'adiva' ), 'section' => 'adiva_home_hero_slides', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'adiva_hero_interval', array( 'default' => 6.5, 'sanitize_callback' => static fn( $v ) => max( 4, min( 12, (float) $v ) ) ) );
	$wp_customize->add_control(
		'adiva_hero_interval',
		array( 'label' => __( 'Seconds per slide (4–12)', 'adiva' ), 'section' => 'adiva_home_hero_slides', 'type' => 'number', 'input_attrs' => array( 'min' => 4, 'max' => 12, 'step' => 0.5 ) )
	);
	foreach ( adiva_home_hero_slide_defaults() as $n => $d ) {
		$fields = array(
			'eyebrow' => array( __( 'small label', 'adiva' ), 'text', $d[0] ),
			'title'   => array( __( 'headline', 'adiva' ), 'text', $d[1] ),
			'text'    => array( __( 'text', 'adiva' ), 'textarea', $d[2] ),
		);
		foreach ( $fields as $f => $c ) {
			$wp_customize->add_setting( 'adiva_hero_' . $n . '_' . $f, array( 'default' => $c[2], 'sanitize_callback' => 'sanitize_text_field' ) );
			$wp_customize->add_control(
				'adiva_hero_' . $n . '_' . $f,
				/* translators: 1: slide number, 2: field name */
				array( 'label' => sprintf( __( 'Slide %1$d · %2$s', 'adiva' ), $n, $c[0] ), 'section' => 'adiva_home_hero_slides', 'type' => $c[1] )
			);
		}
	}

	$wp_customize->add_section( 'adiva_home_sections', array( 'title' => __( 'Homepage sections', 'adiva' ), 'panel' => 'adiva' ) );
	$toggles = array(
		'reels'       => __( 'Show Instagram reels', 'adiva' ),
		'featured'    => __( 'Show Featured categories', 'adiva' ),
		'bestsellers' => __( 'Show Best Sellers grid', 'adiva' ),
		'lifestyle'   => __( 'Show Lifestyle banner', 'adiva' ),
		'collections' => __( 'Show Collections rail', 'adiva' ),
	);
	foreach ( $toggles as $id => $label ) {
		$wp_customize->add_setting( 'adiva_show_' . $id, array( 'default' => true, 'sanitize_callback' => 'adiva_sanitize_checkbox' ) );
		$wp_customize->add_control( 'adiva_show_' . $id, array( 'label' => $label, 'section' => 'adiva_home_sections', 'type' => 'checkbox' ) );
		if ( 'lifestyle' !== $id && 'reels' !== $id ) {
			$wp_customize->add_setting( 'adiva_heading_' . $id, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
			$wp_customize->add_control(
				'adiva_heading_' . $id,
				array(
					'label'       => __( 'Heading', 'adiva' ),
					/* translators: %s: default heading */
					'description' => sprintf( __( 'Default: %s', 'adiva' ), adiva_home_heading( $id ) ),
					'section'     => 'adiva_home_sections',
					'type'        => 'text',
				)
			);
		}
	}
	$wp_customize->add_setting( 'adiva_bestsellers_cat', array( 'default' => '', 'sanitize_callback' => 'sanitize_title' ) );
	$wp_customize->add_control(
		'adiva_bestsellers_cat',
		array(
			'label'       => __( 'Best Sellers: category slug', 'adiva' ),
			'description' => __( 'Empty = your best-selling products overall.', 'adiva' ),
			'section'     => 'adiva_home_sections',
			'type'        => 'text',
		)
	);
	$wp_customize->add_setting( 'adiva_payment_methods', array( 'default' => 'Visa, Mastercard, Amex, PayPal, Apple Pay, UPI', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'adiva_payment_methods',
		array(
			'label'       => __( 'Footer payment methods', 'adiva' ),
			'description' => __( 'Comma separated. List only methods your checkout really accepts (e.g. Visa, Mastercard, RuPay, UPI, Amex).', 'adiva' ),
			'section'     => 'adiva_home_sections',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'adiva_home_customize_register', 20 );
