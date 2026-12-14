<?php
/**
 * Helpers that make adding products quick for the store team:
 * a "Start listing" panel on Appearance → ADiva Setup, a tips box on the
 * product editor that says what each field changes on the storefront, and
 * a one-click global "Size" attribute for clothing.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/**
 * Values for the global Size attribute. Clothing uses the letter sizes,
 * kaftans the paired ones, bags and jewelry "One size" (or no attribute).
 *
 * @return string[]
 */
function adiva_size_terms(): array {
	return (array) apply_filters( 'adiva_size_terms', array( 'XS', 'S', 'M', 'L', 'XL', 'S/M', 'L/XL', 'One size' ) );
}

/**
 * Create the global "Size" attribute and its values if missing.
 *
 * @return int Number of values created, or -1 when WooCommerce is missing.
 */
function adiva_ensure_size_attribute(): int {
	if ( ! function_exists( 'wc_create_attribute' ) ) {
		return -1;
	}
	if ( ! wc_attribute_taxonomy_id_by_name( 'size' ) ) {
		$id = wc_create_attribute( array( 'name' => __( 'Size', 'adiva' ), 'slug' => 'size', 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
	}
	// A new attribute's taxonomy is only registered on the next request.
	$taxonomy = wc_attribute_taxonomy_name( 'size' );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
	}
	$created = 0;
	foreach ( adiva_size_terms() as $order => $size ) {
		if ( term_exists( $size, $taxonomy ) ) {
			continue;
		}
		$term = wp_insert_term( $size, $taxonomy );
		if ( ! is_wp_error( $term ) ) {
			update_term_meta( $term['term_id'], 'order', $order );
			++$created;
		}
	}
	return $created;
}

/**
 * "Start listing" panel for Appearance → ADiva Setup.
 */
function adiva_listing_panel(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$counts = wp_count_posts( 'product' );
	$live   = (int) ( $counts->publish ?? 0 );
	$drafts = (int) ( $counts->draft ?? 0 ) + (int) ( $counts->pending ?? 0 );
	$links  = array(
		array( __( 'Add a product', 'adiva' ), admin_url( 'post-new.php?post_type=product' ), 'button-primary' ),
		array( __( 'Import products from CSV', 'adiva' ), admin_url( 'edit.php?post_type=product&page=product_importer' ), '' ),
		array( __( 'All products', 'adiva' ), admin_url( 'edit.php?post_type=product' ), '' ),
		array( __( 'Categories', 'adiva' ), admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ), '' ),
		array( __( 'Add a team member', 'adiva' ), admin_url( 'user-new.php' ), '' ),
	);
	?>
	<h2><?php esc_html_e( 'Start listing', 'adiva' ); ?></h2>
	<p>
		<?php
		/* translators: 1: published products, 2: drafts */
		printf( esc_html__( '%1$d published products, %2$d drafts or pending review.', 'adiva' ), (int) $live, (int) $drafts );
		if ( ! $live && adiva_using_demo() ) {
			echo ' ' . esc_html__( 'The storefront shows demo products until you publish your first one.', 'adiva' );
		}
		?>
	</p>
	<p>
		<?php foreach ( $links as $link ) : ?>
			<a class="button <?php echo esc_attr( $link[2] ); ?>" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a>
		<?php endforeach; ?>
	</p>
	<p class="description">
		<?php esc_html_e( 'Give teammates the Shop manager role: they can add and edit products and orders, but cannot change the theme, plugins or other users.', 'adiva' ); ?>
	</p>
	<?php
}

/**
 * Tips box on the product editor.
 */
function adiva_listing_tips_box(): void {
	$tips = array(
		__( '<strong>Product image</strong>: square 1:1, at least 1200 × 1200 px. Other shapes are cropped to a centred square.', 'adiva' ),
		__( '<strong>Gallery</strong>: the second image appears when shoppers hover a card.', 'adiva' ),
		__( '<strong>Short description</strong>: one or two sentences; shown in Quick View.', 'adiva' ),
		__( '<strong>Sale price</strong>: shows the old price struck through and a “% off” badge.', 'adiva' ),
		__( '<strong>Featured</strong> (star in the product list): shows a “Bestseller” badge. Products under 30 days old show “New”.', 'adiva' ),
		__( '<strong>Categories</strong>: tick the parent too (e.g. Handbags and Totes) so it appears in both menus.', 'adiva' ),
		__( '<strong>Sizes</strong>: choose “Variable product”, add the Size attribute, tick “Used for variations”, then create variations.', 'adiva' ),
		__( '<strong>Save draft</strong> to check it with Preview before publishing.', 'adiva' ),
	);
	echo '<ul style="margin:0;padding-left:1.1em;list-style:disc">';
	foreach ( $tips as $tip ) {
		echo '<li style="margin-bottom:.5em">' . wp_kses( $tip, array( 'strong' => array() ) ) . '</li>';
	}
	echo '</ul>';
}

/**
 * Register the tips box.
 */
function adiva_listing_meta_box(): void {
	add_meta_box( 'adiva-listing-tips', __( 'ADiva listing tips', 'adiva' ), 'adiva_listing_tips_box', 'product', 'side', 'low' );
}
add_action( 'add_meta_boxes_product', 'adiva_listing_meta_box' );
