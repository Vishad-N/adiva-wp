<?php
/**
 * Starter page content for the setup tool (and the local preview).
 *
 * Content is plain headings, paragraphs and lists, so the store team can edit
 * it like any WordPress page. The page templates add the design around it:
 *
 *   first H2 + paragraph   → page hero
 *   list before the 2nd H2 → highlight cards ("<strong>figure</strong> label")
 *   each later H2          → a section
 *
 * All copy is original ADiva brand voice. Policy pages are starting points to
 * review, not legal advice.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages the setup tool can create: slug => [title, template, html].
 *
 * @return array<string, array{0: string, 1: string, 2: string}>
 */
function adiva_starter_pages(): array {
	$story  = 'page-templates/template-story.php';
	$policy = 'page-templates/template-policy.php';

	$h  = static fn( string $t ) => '<h2>' . esc_html( $t ) . '</h2>';
	$h3 = static fn( string $t ) => '<h3>' . esc_html( $t ) . '</h3>';
	$p  = static fn( string $t ) => '<p>' . esc_html( $t ) . '</p>';
	$q  = static fn( string $t ) => '<blockquote><p>' . esc_html( $t ) . '</p></blockquote>';
	$ul = static function ( array $items, string $tag = 'ul' ): string {
		$out = '';
		foreach ( $items as $i ) {
			$out .= '<li>' . ( is_array( $i ) ? '<strong>' . esc_html( $i[0] ) . '</strong> ' . esc_html( $i[1] ) : esc_html( $i ) ) . '</li>';
		}
		return "<$tag>$out</$tag>";
	};
	$link = static fn( string $before, string $slug, string $text, string $after = '' ) => '<p>' . esc_html( $before ) . ' <a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $text ) . '</a>' . esc_html( $after ) . '</p>';

	$ship_min  = adiva_free_shipping_amount();
	$ship_free = $ship_min
		/* translators: %s: amount in the store currency */
		? sprintf( __( 'Standard shipping is free on orders over %s. Below that, the exact cost is shown at checkout before you pay.', 'adiva' ), adiva_format_price_whole( $ship_min ) )
		: __( 'The exact shipping cost is shown at checkout before you pay.', 'adiva' );

	return array(
		'about-us'             => array(
			__( 'About Us', 'adiva' ),
			$story,
			$h( __( 'Made slowly, for the woman who wanders.', 'adiva' ) )
			. $p( __( 'ADiva marries India’s living craft traditions with easy Western silhouettes, so every piece feels made for the life you actually live.', 'adiva' ) )
			. $h( __( 'Made with love in India', 'adiva' ) )
			. $p( __( 'Every ADiva bag, dress and accessory begins in a small workshop in India, in the hands of artisans whose skills have been passed down through families for generations.', 'adiva' ) )
			. $p( __( 'Zardozi, hand-block printing, mirror work and beading: techniques no machine can imitate.', 'adiva' ) )
			. $h( __( 'Our artisans, our heart', 'adiva' ) )
			. $p( __( 'We build long-term relationships rather than one-off orders. That means steady work, fair pay, safe and comfortable workshops, and the dignity of being credited for the craft.', 'adiva' ) )
			. $p( __( 'When you choose ADiva, you help keep these traditions alive.', 'adiva' ) )
			. $q( __( 'Our inspiration is the global nomad: comfortable, confident, and drawn to things with a soul.', 'adiva' ) )
			. $h( __( 'What we believe', 'adiva' ) )
			. $ul(
				array(
					array( __( 'Handmade', 'adiva' ), __( 'No two pieces are ever exactly alike.', 'adiva' ) ),
					array( __( 'Sustainably made', 'adiva' ), __( 'Small batches, very little waste.', 'adiva' ) ),
					array( __( 'Cruelty free', 'adiva' ), __( 'Beauty that harms no one.', 'adiva' ) ),
					array( __( 'Fair trade', 'adiva' ), __( 'Artisans are partners, not suppliers.', 'adiva' ) ),
					array( __( 'Ethically made', 'adiva' ), __( 'Safe workshops and fair wages.', 'adiva' ) ),
				)
			)
			. $h( __( 'ADiva today', 'adiva' ) )
			. $p( __( 'From a single embroidered tote to a growing collection of bags, clothing and accessories, every piece still carries the touch of the hands that made it.', 'adiva' ) ),
		),
		'our-story'            => array(
			__( 'Our Story', 'adiva' ),
			$story,
			$h( __( 'Slow fashion, long before it had a name.', 'adiva' ) )
			. $p( __( 'ADiva was born from a love of the bazaars, workshops and colour of India, and a wish to carry that beauty into everyday life without losing the hand that made it.', 'adiva' ) )
			. $h( __( 'The wanderer', 'adiva' ) )
			. $p( __( 'She is curious, unhurried and confident. She chooses pieces that feel good, travel well and tell a story. Everything we make is designed with her in mind.', 'adiva' ) )
			. $h( __( 'The craft', 'adiva' ) )
			. $p( __( 'Each design starts as a sketch and passes through many skilled hands before it reaches yours. Because it is made by hand, no two pieces are ever exactly the same, and that is the point.', 'adiva' ) ),
		),
		'behind-the-product'   => array(
			__( 'Behind the Product', 'adiva' ),
			$story,
			$h( __( 'How a handmade ADiva bag comes to life', 'adiva' ) )
			. $p( __( 'A single embroidered bag can take days of patient work. Here is the journey, step by step.', 'adiva' ) )
			. $h( __( 'Six steps, many hands', 'adiva' ) )
			. $ul(
				array(
					array( __( 'Sketch', 'adiva' ), __( 'Our designers draw every motif by hand, balancing tradition with a modern eye.', 'adiva' ) ),
					array( __( 'Transfer', 'adiva' ), __( 'The design is pricked onto tracing paper and passed to the fabric with fine chalk dust.', 'adiva' ) ),
					array( __( 'Hand stamp', 'adiva' ), __( 'Hand-carved wooden blocks press colour and outline onto the cloth, one impression at a time.', 'adiva' ) ),
					array( __( 'Embroidery', 'adiva' ), __( 'Artisans fill the outlines with thread-work on a wooden frame. It is the slowest step, and the most loving.', 'adiva' ) ),
					array( __( 'Beads & zardozi', 'adiva' ), __( 'Beads, sequins and metallic threads are couched on by hand for that signature shimmer.', 'adiva' ) ),
					array( __( 'Hand-sewn', 'adiva' ), __( 'Panels are lined, stitched and finished, then checked piece by piece before they travel to you.', 'adiva' ) ),
				),
				'ol'
			)
			. $q( __( 'A machine makes a thousand identical bags. An artisan makes one that is yours alone.', 'adiva' ) ),
		),
		'sustainability'       => array(
			__( 'Sustainability', 'adiva' ),
			$story,
			$h( __( 'Made by hand. Made to matter.', 'adiva' ) )
			. $p( __( 'Handmade is, by nature, a gentler way to make things. We work every day to make it gentler still.', 'adiva' ) )
			. $h( __( 'People', 'adiva' ) )
			. $p( __( 'Behind every piece is an artisan in India. Fair wages, safe workshops and long-term partnerships are non-negotiable for us.', 'adiva' ) )
			. $h( __( 'Planet', 'adiva' ) )
			. $p( __( 'Small-batch production means very little waste. Where we can, we choose organic and recycled fibres and low-impact dyes, and we reuse off-cuts in smaller pieces.', 'adiva' ) )
			. $h( __( 'Made to last', 'adiva' ) )
			. $p( __( 'The most sustainable piece is the one you keep for years. We design for longevity, not trends, and keep our supply chain short by working closely with workshops we know.', 'adiva' ) ),
		),
		'contact-us'           => array(
			__( 'Contact Us', 'adiva' ),
			'page-templates/template-contact.php',
			$h( __( 'We’d love to hear from you.', 'adiva' ) )
			. $p( __( 'A question about an order, a gift you’re planning, or just a hello. Write to us and a real person will reply within one business day.', 'adiva' ) ),
		),
		'faq'                  => array(
			__( 'FAQ', 'adiva' ),
			'page-templates/template-faq.php',
			$h( __( 'Good questions, honest answers.', 'adiva' ) )
			. $p( __( 'Everything you might want to know before, during and after your order.', 'adiva' ) )
			. $h( __( 'Our pieces', 'adiva' ) )
			. $h3( __( 'Are your products really handmade?', 'adiva' ) )
			. $p( __( 'Yes. Every ADiva piece is made by hand in India, so small variations in stitch, bead and colour are part of its charm.', 'adiva' ) )
			. $h3( __( 'Will my piece look exactly like the photo?', 'adiva' ) )
			. $p( __( 'Very close, but never identical. Handwork means each piece has its own character, and screens can shift colours slightly.', 'adiva' ) )
			. $h3( __( 'How do I care for a beaded or embroidered bag?', 'adiva' ) )
			. $p( __( 'Keep it dry, wipe it gently with a soft cloth, and store it flat in a dust bag away from direct sunlight. Avoid perfume and rough surfaces near the beadwork.', 'adiva' ) )
			. $h( __( 'Orders & shipping', 'adiva' ) )
			. $h3( __( 'How long does shipping take?', 'adiva' ) )
			. $p( __( 'Orders are dispatched within 1–2 business days and usually arrive in 5–12 business days, depending on destination.', 'adiva' ) )
			. $h3( __( 'How much does shipping cost?', 'adiva' ) )
			. $p( $ship_free )
			. $h3( __( 'Can I change or cancel my order?', 'adiva' ) )
			. $link( __( 'If it hasn’t been dispatched yet, we’ll do our best.', 'adiva' ), 'contact-us', __( 'Contact us', 'adiva' ), __( ' as soon as possible with your order number.', 'adiva' ) )
			. $h( __( 'Returns & exchanges', 'adiva' ) )
			. $h3( __( 'Can I return an item?', 'adiva' ) )
			. $link( __( 'Unused items with original tags attached can be returned within 30 days of delivery. Final-sale items cannot be returned. Read the full', 'adiva' ), 'return-policy', __( 'Return Policy', 'adiva' ), '.' )
			. $h3( __( 'How do I start a return or exchange?', 'adiva' ) )
			. $link( __( 'Fill in our short', 'adiva' ), 'start-a-return', __( 'return form', 'adiva' ), __( ' and we’ll email you the next steps.', 'adiva' ) )
			. $h3( __( 'What if my piece arrives damaged?', 'adiva' ) )
			. $p( __( 'We’re sorry, and we’ll put it right. Send us your order number and a few photos as soon as you can.', 'adiva' ) )
			. $h( __( 'Payment', 'adiva' ) )
			. $h3( __( 'Is checkout secure?', 'adiva' ) )
			. $p( __( 'Yes. Payments are handled over an encrypted connection by our payment providers, and we never store your full card details.', 'adiva' ) )
			. $h3( __( 'Which payment methods do you accept?', 'adiva' ) )
			. $p( __( 'The methods available for your country and currency are shown at checkout.', 'adiva' ) ),
		),
		'start-a-return'       => array(
			__( 'Start a Return or Exchange', 'adiva' ),
			'page-templates/template-return.php',
			$h( __( 'Not quite right? Let’s fix it.', 'adiva' ) )
			. $p( __( 'Tell us about your order and we’ll guide you through the return or exchange. It takes about two minutes.', 'adiva' ) )
			. $ul(
				array(
					array( __( 'Tell us', 'adiva' ), __( 'Fill in the form with your order number and the piece you’d like to send back.', 'adiva' ) ),
					array( __( 'Wait for our email', 'adiva' ), __( 'We’ll check your request and reply with the return address and next steps.', 'adiva' ) ),
					array( __( 'Send it back', 'adiva' ), __( 'Pack it unused, tags attached. Once it’s checked, we’ll arrange your refund or exchange.', 'adiva' ) ),
				),
				'ol'
			),
		),
		'return-policy'        => array(
			__( 'Return Policy', 'adiva' ),
			$policy,
			$h( __( 'Love it, or send it back.', 'adiva' ) )
			. $p( __( 'We want you to adore your ADiva piece. If it isn’t the one, here’s how returns and exchanges work.', 'adiva' ) )
			. $ul(
				array(
					array( __( '30 days', 'adiva' ), __( 'to request a return after delivery', 'adiva' ) ),
					array( __( 'Unused', 'adiva' ), __( 'with original tags still attached', 'adiva' ) ),
					array( __( 'Online', 'adiva' ), __( 'request a return in about two minutes', 'adiva' ) ),
				)
			)
			. $h( __( 'What can be returned', 'adiva' ) )
			. $p( __( 'We accept returns within 30 days of delivery. The piece must be unused, in its original condition, with all original tags attached.', 'adiva' ) )
			. $h( __( 'What can’t be returned', 'adiva' ) )
			. $ul( array( __( 'Items marked as final sale', 'adiva' ), __( 'Items that have been worn, washed or altered', 'adiva' ), __( 'Items without their original tags', 'adiva' ) ) )
			. $h( __( 'How to start', 'adiva' ) )
			. $link( __( 'Send us a request through our', 'adiva' ), 'start-a-return', __( 'return and exchange form', 'adiva' ), __( '. Please wait for our reply before posting anything, so your parcel goes to the right address.', 'adiva' ) )
			. $h( __( 'Refunds', 'adiva' ) )
			. $p( __( 'Once your return reaches us and has been checked, we’ll email you and refund your original payment method. A small processing fee may apply to non-defective returns. Your bank may need a few more days to show the money in your account.', 'adiva' ) )
			. $h( __( 'Exchanges', 'adiva' ) )
			. $p( __( 'Choose “Exchange” in the form and tell us what you’d like instead. As our pieces are made in small batches, we’ll confirm availability before you send anything back.', 'adiva' ) )
			. $h( __( 'Damaged or incorrect items', 'adiva' ) )
			. $p( __( 'If something arrives damaged or isn’t what you ordered, contact us with your order number and photos. We’ll make it right, and no processing fee applies.', 'adiva' ) ),
		),
		'shipping-info'        => array(
			__( 'Shipping Info', 'adiva' ),
			$policy,
			$h( __( 'From our hands to yours.', 'adiva' ) )
			. $p( __( 'Every order is checked by hand, wrapped with care, and sent on its way as quickly as we can.', 'adiva' ) )
			. $ul(
				array_merge(
					array(
						array( __( '1–2 days', 'adiva' ), __( 'to check, wrap and dispatch', 'adiva' ) ),
						array( __( '5–12 days', 'adiva' ), __( 'typical delivery, in business days', 'adiva' ) ),
					),
					$ship_min ? array( array( __( 'Free', 'adiva' ), /* translators: %s: amount */ sprintf( __( 'standard shipping over %s', 'adiva' ), adiva_format_price_whole( $ship_min ) ) ) ) : array()
				)
			)
			. $h( __( 'Dispatch', 'adiva' ) )
			. $p( __( 'Orders are dispatched within 1–2 business days. Orders placed on weekends or public holidays are prepared on the next business day.', 'adiva' ) )
			. $h( __( 'Delivery times', 'adiva' ) )
			. $p( __( 'Standard delivery usually takes 5–12 business days, depending on destination. Customs checks and busy seasons can add a little time.', 'adiva' ) )
			. $h( __( 'Shipping costs', 'adiva' ) )
			. $p( $ship_free )
			. $h( __( 'Customs & duties', 'adiva' ) )
			. $p( __( 'International orders may be subject to import duties or taxes set by the destination country. Unless checkout says otherwise, these are paid by the recipient.', 'adiva' ) )
			. $h( __( 'Tracking your order', 'adiva' ) )
			. $p( __( 'When tracking is available for your order, we’ll email you the details once it has been dispatched.', 'adiva' ) )
			. $h( __( 'Late or missing parcels', 'adiva' ) )
			. $link( __( 'If your order hasn’t arrived in the time above, please', 'adiva' ), 'contact-us', __( 'contact us', 'adiva' ), __( ' with your order number and we’ll look into it with the courier.', 'adiva' ) ),
		),
		'privacy-policy'       => array(
			__( 'Privacy Policy', 'adiva' ),
			$policy,
			$h( __( 'Your details, treated with care.', 'adiva' ) )
			. $p( __( 'What we collect when you visit or shop with ADiva, why we collect it, and the choices you have.', 'adiva' ) )
			. $h( __( 'What we collect', 'adiva' ) )
			. $ul(
				array(
					array( __( 'Order details:', 'adiva' ), __( 'your name, email, phone number, billing and shipping address, and what you bought.', 'adiva' ) ),
					array( __( 'Account details:', 'adiva' ), __( 'your login email and saved addresses, if you create an account.', 'adiva' ) ),
					array( __( 'Messages:', 'adiva' ), __( 'anything you send us through our contact, return or newsletter forms.', 'adiva' ) ),
					array( __( 'Browsing details:', 'adiva' ), __( 'basic technical information such as your browser type, IP address and the pages you view.', 'adiva' ) ),
				)
			)
			. $h( __( 'How we use it', 'adiva' ) )
			. $p( __( 'We use your details to process and deliver orders, answer your questions, handle returns, prevent fraud, meet legal obligations, and send our newsletter if you signed up for it.', 'adiva' ) )
			. $h( __( 'Who we share it with', 'adiva' ) )
			. $p( __( 'We share only what is needed with the companies that help us run the store, such as payment providers, couriers and website hosting. Payment providers handle your card details directly; we never store your full card number.', 'adiva' ) )
			. $h( __( 'Cookies', 'adiva' ) )
			. $p( __( 'Cookies keep items in your bag, remember that you’re signed in, and help us understand how the store is used. You can block or delete them in your browser settings, though parts of the store may stop working.', 'adiva' ) )
			. $h( __( 'How long we keep it', 'adiva' ) )
			. $p( __( 'We keep order records for as long as tax and accounting rules require, and other details only for as long as we need them for the reasons above.', 'adiva' ) )
			. $h( __( 'Your choices and rights', 'adiva' ) )
			. $p( __( 'Depending on where you live, you may have the right to see, correct, delete or receive a copy of your personal information, or to object to how it is used. You can unsubscribe from our emails at any time.', 'adiva' ) )
			. $link( __( 'To ask us not to sell or share your personal information, use our', 'adiva' ), 'data-privacy-opt-out', __( 'opt-out form', 'adiva' ), '.' )
			. $h( __( 'Contact us', 'adiva' ) )
			. $link( __( 'For any question about your privacy, please', 'adiva' ), 'contact-us', __( 'write to us', 'adiva' ), '.' ),
		),
		'terms-and-conditions' => array(
			__( 'Terms & Conditions', 'adiva' ),
			$policy,
			$h( __( 'The fine print, kept simple.', 'adiva' ) )
			. $p( __( 'These terms apply when you browse or buy from ADiva online.', 'adiva' ) )
			. $h( __( 'Our products', 'adiva' ) )
			. $p( __( 'Every piece is made by hand, so small differences in stitch, colour and size are normal and are not faults. We show each piece as accurately as we can.', 'adiva' ) )
			. $h( __( 'Prices and payment', 'adiva' ) )
			. $p( __( 'Prices are shown in the currency selected on the store. The full cost, including shipping, is shown at checkout before you pay. If we find a pricing mistake after you order, we’ll contact you before going any further.', 'adiva' ) )
			. $h( __( 'Orders', 'adiva' ) )
			. $p( __( 'Your order is accepted once we confirm it by email. If a piece turns out to be unavailable, we’ll tell you and refund what you paid for it.', 'adiva' ) )
			. $h( __( 'Shipping and returns', 'adiva' ) )
			. $link( __( 'Delivery times and costs are in our', 'adiva' ), 'shipping-info', __( 'Shipping Info', 'adiva' ), '.' )
			. $link( __( 'Returns, refunds and exchanges are covered by our', 'adiva' ), 'return-policy', __( 'Return Policy', 'adiva' ), '.' )
			. $h( __( 'Our designs and content', 'adiva' ) )
			. $p( __( 'The designs, photographs and words on this site belong to ADiva or are used with permission. Please ask before using them.', 'adiva' ) )
			. $h( __( 'Questions', 'adiva' ) )
			. $link( __( 'If anything here is unclear, please', 'adiva' ), 'contact-us', __( 'write to us', 'adiva' ), '.' ),
		),
		'data-privacy-opt-out' => array(
			__( 'Do Not Sell or Share My Personal Information', 'adiva' ),
			$policy,
			$h( __( 'Your information, your choice.', 'adiva' ) )
			. $p( __( 'Some privacy laws give you the right to tell a business not to sell or share your personal information. You can make that request here, wherever you live.', 'adiva' ) )
			. $h( __( 'What this covers', 'adiva' ) )
			. $p( __( 'In some places, “selling” or “sharing” includes letting advertising or analytics partners use your information, for example to show you relevant ads. This request asks us to stop that for the email address you give us.', 'adiva' ) )
			. $h( __( 'What happens next', 'adiva' ) )
			. $p( __( 'We’ll record your request and may email you to confirm it’s really you. Making a request never affects your orders, your prices or the service you receive.', 'adiva' ) ),
		),
		'gift-guide'           => array( __( 'Gift Guide', 'adiva' ), '', '<p class="lead">' . esc_html__( 'Handmade gifts for the women who shine brightest, wrapped with care and made by artisan hands.', 'adiva' ) . '</p>' ),
		'wishlist'             => array( __( 'Wishlist', 'adiva' ), 'page-templates/template-wishlist.php', '' ),
	);
}

/**
 * Turn starter HTML into block-editor markup, so each heading, paragraph and
 * list is its own editable block.
 */
function adiva_html_to_blocks( string $html ): string {
	return trim(
		(string) preg_replace_callback(
			'#<(h2|h3|p|ul|ol|blockquote)\b([^>]*)>(.*?)</\1>#s',
			static function ( array $m ): string {
				list( , $tag, $attr, $in ) = $m;
				switch ( $tag ) {
					case 'h2':
						return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$in</h2>\n<!-- /wp:heading -->\n\n";
					case 'h3':
						return "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">$in</h3>\n<!-- /wp:heading -->\n\n";
					case 'ul':
					case 'ol':
						$in = preg_replace( '#<li>(.*?)</li>#s', "<!-- wp:list-item -->\n<li>$1</li>\n<!-- /wp:list-item -->", $in );
						return '<!-- wp:list' . ( 'ol' === $tag ? ' {"ordered":true}' : '' ) . " -->\n<$tag class=\"wp-block-list\">$in</$tag>\n<!-- /wp:list -->\n\n";
					case 'blockquote':
						return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n$in\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n";
				}
				$json = str_contains( $attr, 'lead' ) ? ' {"className":"lead"}' : '';
				return "<!-- wp:paragraph$json -->\n<p$attr>$in</p>\n<!-- /wp:paragraph -->\n\n";
			},
			$html
		)
	);
}
