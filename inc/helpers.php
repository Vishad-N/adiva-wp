<?php
/**
 * Small, dependency-free template helpers: icons, ratings, prices, headings.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icon. Icons inherit currentColor and are hidden from assistive
 * tech — every icon-only control must carry its own aria-label.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function adiva_icon( string $name, int $size = 22 ): string {
	static $paths = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.6-4 4.5-6 8-6s6.4 2 8 6"/>',
		'heart'    => '<path d="M12 20s-7.5-4.6-9.2-9.3C1.7 7.6 3.6 4.5 6.9 4.5c2 0 3.5 1.1 4.3 2.6.8-1.5 2.3-2.6 4.3-2.6 3.3 0 5.2 3.1 4.1 6.2C19.5 15.4 12 20 12 20Z"/>',
		'bag'      => '<path d="M5 8h14l-1.2 12.2a1 1 0 0 1-1 .8H7.2a1 1 0 0 1-1-.8L5 8Z"/><path d="M9 10V6.5a3 3 0 0 1 6 0V10"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/>',
		'phone'    => '<path d="M5 4h4l1.5 5-2.2 1.6a12 12 0 0 0 5.1 5.1L15 13.5l5 1.5v4a1.5 1.5 0 0 1-1.6 1.5C10.5 20 4 13.5 3.5 5.6A1.5 1.5 0 0 1 5 4Z"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'pin'      => '<path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.800 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'chat'     => '<path d="M12 4c5 0 9 3.300 9 7.500S17 19 12 19c-1.100 0-2.200-.2-3.200-.5L4 20.500l1.300-3.600C3.900 15.500 3 13.600 3 11.500 3 7.300 7 4 12 4Z"/><path d="M8.500 11.500h.01M12 11.500h.01M15.500 11.500h.01"/>',
		'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'left'     => '<path d="m15 5-7 7 7 7"/>',
		'right'    => '<path d="m9 5 7 7-7 7"/>',
		'down'     => '<path d="m5 9 7 7 7-7"/>',
		'plus'     => '<path d="M12 5v14M5 12h14"/>',
		'minus'    => '<path d="M5 12h14"/>',
		'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'truck'    => '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'lock'     => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'return'   => '<path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/>',
		'award'    => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>',
		'hand'     => '<path d="M7 11V5.5a1.5 1.5 0 0 1 3 0V11M10 10V4a1.5 1.5 0 0 1 3 0v6M13 10V5a1.5 1.5 0 0 1 3 0v7"/><path d="M16 9.5a1.5 1.5 0 0 1 3 0V14a7 7 0 0 1-7 7h-.5a6 6 0 0 1-5-2.7L4 14.5a1.6 1.6 0 0 1 2.6-1.8L7 13.5"/>',
		'leaf'     => '<path d="M5 19c0-8 5-14 15-15-1 10-7 15-15 15Z"/><path d="M5 19 13 11"/>',
		'rabbit'   => '<path d="M9 9C8 5 8.5 2 10 2s2 4 1.5 7M13 9c.5-4 1.5-7 3-6.5S17 6 15 9.5"/><path d="M6 15a6 5.5 0 0 1 12 0c0 3-2.5 5-6 5s-6-2-6-5Z"/><circle cx="10" cy="14" r=".6" fill="currentColor"/><circle cx="14" cy="14" r=".6" fill="currentColor"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9S14.5 18.3 12 21c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/>',
		'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9Z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>',
		'facebook' => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5a.5.5 0 0 1 .5-.5Z"/>',
		'pinterest' => '<circle cx="12" cy="12" r="9"/><path d="M11 8.5c3-1 5.5.8 5 3.6-.4 2.4-2.7 3.4-4 2.4M11.5 11 9 21"/>',
		'youtube'  => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3Z"/>',
		'tiktok'   => '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.6 2.2 4.4 5 4.6"/>',
		'x'        => '<path d="M4 4h4.5L20 20h-4.5Z"/><path d="M20 4l-6.4 7M10.4 13 4 20"/>',
		'whatsapp' => '<path d="M4 20l1.3-3.9A8 8 0 1 1 8 19Z"/><path d="M9.3 8.2c-.4 2.9 3 6.6 6.4 6.3l.7-1.4-1.9-1-1 .9c-1-.3-2.2-1.5-2.5-2.5l.9-1-1-1.9Z"/>',
		'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10.5V17M8 7.2v.01M12 17v-6.5M12 13.5a2.6 2.6 0 0 1 5 0V17"/>',
		'arrow'    => '<path d="M4 12h15M13 6l6 6-6 6"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon icon-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$size,
		$paths[ $name ]
	);
}

/**
 * Star rating with an accessible label, e.g. "★★★★★ 4.9 · 289 votes".
 * Nothing is printed when a product has no reviews — ratings are never invented.
 */
function adiva_rating( float $rating, int $count = 0, bool $show_count = true ): string {
	if ( $rating <= 0 ) {
		return '';
	}
	$pct   = max( 0, min( 100, ( $rating / 5 ) * 100 ) );
	$label = $count
		/* translators: 1: average rating, 2: number of votes */
		? sprintf( __( 'Rated %1$s out of 5 from %2$d votes', 'adiva' ), number_format_i18n( $rating, 1 ), $count )
		/* translators: %s: average rating */
		: sprintf( __( 'Rated %s out of 5', 'adiva' ), number_format_i18n( $rating, 1 ) );

	$out  = '<div class="rating" role="img" aria-label="' . esc_attr( $label ) . '">';
	$out .= '<span class="rating__stars" style="--pct:' . esc_attr( (string) round( $pct, 1 ) ) . '%" aria-hidden="true"></span>';
	$out .= '<span class="rating__value" aria-hidden="true">' . esc_html( number_format_i18n( $rating, 1 ) );
	if ( $show_count && $count ) {
		/* translators: %d: number of votes */
		$out .= ' <span class="rating__count">· ' . esc_html( sprintf( _n( '%d vote', '%d votes', $count, 'adiva' ), $count ) ) . '</span>';
	}
	$out .= '</span></div>';
	return $out;
}

/**
 * Format a plain number as a price. Uses WooCommerce when present so the
 * store currency settings are respected.
 */
function adiva_format_price( float $amount ): string {
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'currency' => adiva_client_currency() ) ) ), ENT_QUOTES, 'UTF-8' );
	}
	$symbol = get_theme_mod( 'adiva_demo_currency', '$' );
	return $symbol . number_format( $amount, ( floor( $amount ) == $amount ) ? 0 : 2 );
}

/**
 * A whole-number price in the visitor's currency, for labels such as "Under ₹500".
 */
function adiva_format_price_whole( float $amount ): string {
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0, 'currency' => adiva_client_currency() ) ) ), ENT_QUOTES, 'UTF-8' );
	}
	return get_theme_mod( 'adiva_demo_currency', '$' ) . number_format( $amount );
}

/**
 * The store's own (default) currency, as set in WooCommerce → Settings → General.
 */
function adiva_base_currency(): string {
	return function_exists( 'get_woocommerce_currency' ) ? (string) get_option( 'woocommerce_currency', 'INR' ) : '';
}

/**
 * The currency this visitor is shopping in. With WooCommerce Multilingual
 * & Multicurrency it is the visitor's selected/geolocated currency;
 * otherwise the store currency. Other switchers can use `adiva_client_currency`.
 */
function adiva_client_currency(): string {
	$currency = (string) apply_filters( 'wcml_price_currency', null );
	if ( '' === $currency && function_exists( 'get_woocommerce_currency' ) ) {
		$currency = get_woocommerce_currency();
	}
	return (string) apply_filters( 'adiva_client_currency', $currency );
}

/**
 * Convert an amount from the store currency into the visitor's currency,
 * using the multi-currency plugin's exchange rate. Unchanged when the
 * visitor is on the store currency or no switcher is active.
 */
function adiva_convert_price( float $amount ): float {
	$client = adiva_client_currency();
	if ( ! $amount || '' === $client || adiva_base_currency() === $client ) {
		return $amount;
	}
	if ( has_filter( 'wcml_raw_price_amount' ) ) {
		$amount = (float) apply_filters( 'wcml_raw_price_amount', $amount, $client );
	}
	return (float) apply_filters( 'adiva_convert_price', $amount, $client );
}

/**
 * Price filter ranges for the shop page, in the store currency.
 *
 * Returns [ label, min, max ] rows; 0 means "no limit". The three steps
 * suit the currency (₹500 / ₹1,000 / ₹2,000 for rupees, 50 / 100 / 150
 * otherwise) and can be changed with the `adiva_price_steps` filter.
 *
 * @return array<int, array{0:string,1:float,2:float}>
 */
function adiva_price_ranges(): array {
	$steps = adiva_price_steps();
	if ( ! $steps ) {
		return array();
	}

	$f      = 'adiva_format_price_whole';
	/* translators: %s: price */
	$ranges = array( array( sprintf( __( 'Under %s', 'adiva' ), $f( $steps[0] ) ), 0.0, $steps[0] ) );
	for ( $i = 1, $n = count( $steps ); $i < $n; $i++ ) {
		/* translators: 1: lower price, 2: upper price */
		$ranges[] = array( sprintf( __( '%1$s – %2$s', 'adiva' ), $f( $steps[ $i - 1 ] ), $f( $steps[ $i ] ) ), $steps[ $i - 1 ], $steps[ $i ] );
	}
	$last = end( $steps );
	/* translators: %s: price */
	$ranges[] = array( sprintf( __( '%s & above', 'adiva' ), $f( $last ) ), $last, 0.0 );
	return $ranges;
}

/**
 * Price steps in the store currency, lowest first, used by the shop price
 * filter and the "Gifts under …" menu links. Change with `adiva_price_steps`.
 *
 * @return float[]
 */
function adiva_price_steps(): array {
	$currency = adiva_client_currency();
	$defaults = array(
		'INR' => array( 500, 1000, 2000 ),
		'USD' => array( 10, 25, 50 ),
		'AED' => array( 25, 50, 100 ),
		'EUR' => array( 10, 25, 50 ),
		'GBP' => array( 10, 25, 50 ),
		'JPY' => array( 5000, 10000, 20000 ),
	);
	if ( isset( $defaults[ $currency ] ) ) {
		$steps = $defaults[ $currency ];
	} else {
		// Another currency: convert the store currency's steps and round them.
		$steps = array_map( static fn( $v ) => adiva_nice_amount( adiva_convert_price( (float) $v ) ), $defaults[ adiva_base_currency() ] ?? array( 50, 100, 150 ) );
	}
	$steps = apply_filters( 'adiva_price_steps', $steps, $currency );
	$steps = array_values( array_unique( array_filter( array_map( 'floatval', (array) $steps ), static fn( $v ) => $v > 0 ) ) );
	sort( $steps );
	return $steps;
}

/**
 * Round to a tidy label value: 1, 2, 2.5 or 5 times a power of ten.
 */
function adiva_nice_amount( float $v ): float {
	if ( $v <= 0 ) {
		return 0.0;
	}
	$mag  = 10 ** floor( log10( $v ) );
	$best = $mag;
	foreach ( array( 1, 2, 2.5, 5, 10 ) as $m ) {
		if ( abs( $m * $mag - $v ) < abs( $best - $v ) ) {
			$best = $m * $mag;
		}
	}
	return (float) $best;
}

/**
 * "Gifts under …" menu links: one per price step, each opening the shop
 * filtered to that maximum price, labelled in the store currency.
 *
 * @return array<int, array{label:string,url:string}>
 */
function adiva_gift_price_links(): array {
	$out = array();
	foreach ( adiva_price_steps() as $step ) {
		$out[] = array(
			/* translators: %s: price in the store currency */
			'label' => sprintf( __( 'Gifts Under %s', 'adiva' ), adiva_format_price_whole( $step ) ),
			'url'   => add_query_arg( 'max_price', (string) (int) $step, adiva_shop_url() ),
		);
	}
	return $out;
}

/**
 * Free-shipping minimum in the visitor's currency. WooCommerce's own Free
 * shipping method (lowest enabled minimum across zones) wins; the
 * Customizer number (in the store currency) is the fallback. With
 * WooCommerce Multilingual & Multicurrency, a minimum typed for the
 * visitor's currency in the method settings is used as is; otherwise the
 * store-currency minimum is converted and rounded up. 0 = don't advertise.
 */
function adiva_free_shipping_amount(): float {
	static $amount = null;
	if ( null !== $amount ) {
		return $amount;
	}
	$amount = 0.0;
	$client = adiva_client_currency();
	$base   = adiva_base_currency();
	$own    = false; // True when the amount is already in the visitor's currency.
	if ( class_exists( 'WC_Shipping_Zones' ) && class_exists( 'WC_Shipping_Zone' ) ) {
		$zones   = WC_Shipping_Zones::get_zones();
		$zones[] = array( 'shipping_methods' => ( new WC_Shipping_Zone( 0 ) )->get_shipping_methods() );
		foreach ( $zones as $zone ) {
			foreach ( (array) ( $zone['shipping_methods'] ?? array() ) as $method ) {
				if ( ! is_object( $method ) || 'free_shipping' !== $method->id || 'yes' !== $method->enabled ) {
					continue;
				}
				// Raw saved settings: the store-currency minimum plus any per-currency ones.
				$s = (array) get_option( 'woocommerce_free_shipping_' . (int) $method->instance_id . '_settings', array() );
				if ( ! in_array( $s['requires'] ?? '', array( 'min_amount', 'either' ), true ) ) {
					continue;
				}
				$min      = (float) ( $s['min_amount'] ?? 0 );
				$is_own   = false;
				$per_curr = 'min_amount_' . $client;
				if ( $client !== $base && ! empty( $s[ $per_curr ] ) && (float) $s[ $per_curr ] > 0 ) {
					$min    = (float) $s[ $per_curr ];
					$is_own = true;
				} elseif ( $min > 0 ) {
					$min = adiva_convert_price( $min );
				}
				if ( $min > 0 && ( ! $amount || $min < $amount ) ) {
					$amount = $min;
					$own    = $is_own;
				}
			}
		}
	}
	if ( ! $amount ) {
		$amount = adiva_convert_price( (float) adiva_mod( 'adiva_free_shipping' ) );
	}
	if ( ! $amount && ! function_exists( 'WC' ) ) {
		$amount = 75.0; // Demo preview without WooCommerce.
	}
	// A converted amount is shown as a whole number, so round it up rather
	// than promise free shipping slightly below the real threshold.
	if ( ! $own && $client !== $base ) {
		$amount = ceil( $amount );
	}
	return $amount;
}

/**
 * Replace {free_shipping} in Customizer text with the amount in the store
 * currency. A line that needs the amount is dropped when there is none.
 */
function adiva_fill_prices( string $text ): string {
	if ( false === strpos( $text, '{free_shipping}' ) ) {
		return $text;
	}
	$amount = adiva_free_shipping_amount();
	return $amount ? str_replace( '{free_shipping}', adiva_format_price_whole( $amount ), $text ) : '';
}

/**
 * Alt text for a Media Library image, falling back to the given text
 * (usually the product name) when none has been written.
 */
function adiva_image_alt( int $image_id, string $fallback ): string {
	$alt = $image_id ? trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) : '';
	return '' !== $alt ? $alt : $fallback;
}

/**
 * Sale-aware price markup for a normalised product (see inc/products.php).
 */
function adiva_price_markup( array $p ): string {
	if ( ! empty( $p['price_html'] ) ) {
		return '<div class="price">' . wp_kses_post( $p['price_html'] ) . '</div>';
	}
	$out = '<div class="price">';
	if ( ! empty( $p['on_sale'] ) && ! empty( $p['regular_price'] ) ) {
		$out .= '<span class="price__sale"><span class="screen-reader-text">' . esc_html__( 'Sale price', 'adiva' ) . '</span>' . esc_html( adiva_format_price( (float) $p['price'] ) ) . '</span>';
		$out .= '<del class="price__regular"><span class="screen-reader-text">' . esc_html__( 'Regular price', 'adiva' ) . '</span>' . esc_html( adiva_format_price( (float) $p['regular_price'] ) ) . '</del>';
	} else {
		$out .= '<span class="price__current">' . esc_html( adiva_format_price( (float) $p['price'] ) ) . '</span>';
	}
	return $out . '</div>';
}

/**
 * Percentage saved, for sale badges. Returns 0 when not on sale.
 */
function adiva_discount_pct( array $p ): int {
	if ( empty( $p['on_sale'] ) || empty( $p['regular_price'] ) || (float) $p['regular_price'] <= 0 ) {
		return 0;
	}
	return (int) round( ( 1 - ( (float) $p['price'] / (float) $p['regular_price'] ) ) * 100 );
}

/**
 * Gold flourish divider echoing the line under the ADiva wordmark.
 */
function adiva_flourish( string $class = '' ): string {
	return '<span class="flourish ' . esc_attr( $class ) . '" aria-hidden="true"><svg viewBox="0 0 240 14" preserveAspectRatio="none"><path d="M0 7 H96 Q104 3 108 7" fill="none" stroke="currentColor" stroke-width="1"/><path d="M240 7 H144 Q136 11 132 7" fill="none" stroke="currentColor" stroke-width="1"/><path d="M120 1 126 7 120 13 114 7Z" fill="currentColor"/><circle cx="108.5" cy="7" r="1.6" fill="currentColor"/><circle cx="131.5" cy="7" r="1.6" fill="currentColor"/></svg></span>';
}

/**
 * Section heading block used across the homepage and product page.
 *
 * @param string $title    Heading text.
 * @param string $eyebrow  Optional small label above.
 * @param string $link     Optional "View all" URL.
 * @param string $id       Heading id, for aria-labelledby.
 */
function adiva_section_heading( string $title, string $eyebrow = '', string $link = '', string $id = '' ): void {
	?>
	<div class="section-head">
		<div class="section-head__text">
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h2 class="section-title"<?php echo $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?>><?php echo esc_html( $title ); ?></h2>
			<?php echo adiva_flourish( 'section-head__flourish' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
		</div>
		<?php if ( $link ) : ?>
			<a class="link-arrow" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'View all', 'adiva' ); ?> <?php echo adiva_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * URL for a product category slug, with a safe fallback when the term
 * doesn't exist yet (fresh install before the setup tool has run).
 */
function adiva_category_url( string $slug ): string {
	if ( '' === $slug ) {
		return adiva_shop_url();
	}
	if ( taxonomy_exists( 'product_cat' ) ) {
		$link = get_term_link( $slug, 'product_cat' );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
		return adiva_shop_url(); // Category not created yet: better than a 404.
	}
	return home_url( '/product-category/' . rawurlencode( $slug ) . '/' );
}

/**
 * Shop page URL with a fallback.
 */
function adiva_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Link to a page by slug, falling back to a pretty URL.
 */
function adiva_page_url( string $slug ): string {
	$page = function_exists( 'get_page_by_path' ) ? get_page_by_path( $slug ) : null;
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Asset URL helper.
 */
function adiva_asset( string $path ): string {
	return ADIVA_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Payment-method mark for the footer, drawn inline (no image requests).
 * Known names get their brand mark; anything else shows as text.
 */
function adiva_payment_logo( string $name ): string {
	$key   = strtolower( preg_replace( '/[^a-z]/i', '', $name ) );
	$key   = 'americanexpress' === $key ? 'amex' : $key;
	$apple = '<path fill="#000" d="M9.9 9.5c0-1.6 1.3-2.4 1.4-2.5-.8-1.1-2-1.3-2.4-1.3-1-.1-2 .6-2.5.6s-1.3-.6-2.1-.6C3.2 5.7 2.2 6.4 1.6 7.4c-1.1 2-.3 4.9.8 6.5.5.8 1.2 1.7 2 1.6.8 0 1.1-.5 2.1-.5s1.3.5 2.1.5c.9 0 1.5-.8 2-1.6.6-.9.9-1.8.9-1.8s-1.6-.7-1.6-2.6ZM8.3 4.7c.4-.5.7-1.2.7-2-.6 0-1.4.4-1.9 1-.4.5-.8 1.2-.7 1.9.7.1 1.4-.4 1.9-.9Z"/>';
	$logos = array(
		'visa'       => '<svg viewBox="0 0 48 16"><text x="24" y="13.5" text-anchor="middle" font-family="Arial Black,Arial,Helvetica,sans-serif" font-weight="900" font-style="italic" font-size="15" letter-spacing=".4" fill="#1A1F71">VISA</text></svg>',
		'mastercard' => '<svg viewBox="0 0 48 30"><circle cx="18" cy="15" r="11" fill="#EB001B"/><circle cx="30" cy="15" r="11" fill="#F79E1B"/><path fill="#FF5F00" d="M24 5.8a11 11 0 0 1 0 18.4 11 11 0 0 1 0-18.4Z"/></svg>',
		'amex'       => '<svg viewBox="0 0 48 30"><rect width="48" height="30" rx="4" fill="#2E77BC"/><text x="24" y="19.5" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="800" font-size="11" letter-spacing=".6" fill="#fff">AMEX</text></svg>',
		'paypal'     => '<svg viewBox="0 0 60 16"><text x="30" y="13" text-anchor="middle" font-family="Verdana,Arial,Helvetica,sans-serif" font-weight="700" font-style="italic" font-size="14"><tspan fill="#003087">Pay</tspan><tspan fill="#009CDE">Pal</tspan></text></svg>',
		'applepay'   => '<svg viewBox="0 0 44 18"><g transform="translate(1 0)">' . $apple . '</g><text x="15" y="14.5" font-family="-apple-system,Segoe UI,Arial,Helvetica,sans-serif" font-weight="600" font-size="14" fill="#000">Pay</text></svg>',
		'upi'        => '<svg viewBox="0 0 48 18"><text x="2" y="14.5" font-family="Arial,Helvetica,sans-serif" font-weight="900" font-style="italic" font-size="15" fill="#5F6368">UPI</text><path fill="#F37021" d="M34 2l6 7-6 7Z"/><path fill="#00A651" d="M39 2l6 7-6 7Z"/></svg>',
	);
	if ( ! isset( $logos[ $key ] ) ) {
		return '<span class="payments__text">' . esc_html( $name ) . '</span>';
	}
	return str_replace( '<svg ', '<svg role="img" aria-label="' . esc_attr( $name ) . '" focusable="false" ', $logos[ $key ] );
}
