<?php
/**
 * Designed content pages: About, Contact, FAQ, Returns and policies.
 *
 * The text lives in the WordPress editor as plain headings, paragraphs and
 * lists; the templates in page-templates/ read it section by section and add
 * the layout, photography and background art. If a page is rebuilt with
 * columns, groups or a page builder, the templates print that content
 * untouched under the hero.
 *
 * @package adiva
 */

defined( 'ABSPATH' ) || exit;

/** Bump to make adiva_pages_install() look for missing pages again. */
const ADIVA_PAGES_VERSION = 1;

/* ------------------------------------------------------------------------
 * Content
 * --------------------------------------------------------------------- */

/**
 * Current page content split at each H2.
 *
 * @return array{title:string, lead:string, intro:string, sections:array<int, array{title:string, id:string, html:string}>, raw:string}
 */
function adiva_page_content(): array {
	ob_start();
	the_content();
	$html = trim( (string) ob_get_clean() );
	$page = array( 'title' => '', 'lead' => '', 'intro' => '', 'sections' => array(), 'raw' => '' );

	// Nested layout blocks can't be split safely: leave them alone.
	if ( preg_match( '#<(div|section|form|figure)\b#i', $html ) ) {
		$page['raw'] = $html;
		return $page;
	}

	$bits  = preg_split( '#<h2\b[^>]*>(.*?)</h2>#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$intro = trim( (string) array_shift( $bits ) );
	if ( '' === $intro && $bits ) {
		$page['title'] = trim( html_entity_decode( wp_strip_all_tags( array_shift( $bits ) ), ENT_QUOTES, 'UTF-8' ) );
		$intro         = trim( (string) array_shift( $bits ) );
	}
	if ( preg_match( '#^<p\b[^>]*>(.*?)</p>#is', $intro, $m ) ) {
		$page['lead'] = $m[1];
		$intro        = trim( substr( $intro, strlen( $m[0] ) ) );
	}
	$page['intro'] = $intro;

	$used  = array();
	$count = count( $bits );
	for ( $i = 0; $i < $count; $i += 2 ) {
		$title = trim( html_entity_decode( wp_strip_all_tags( $bits[ $i ] ), ENT_QUOTES, 'UTF-8' ) );
		$id    = sanitize_title( $title );
		$id    = $id && ! isset( $used[ $id ] ) ? $id : 'section-' . ( $i / 2 + 1 );

		$used[ $id ]        = true;
		$page['sections'][] = array( 'title' => $title, 'id' => $id, 'html' => trim( $bits[ $i + 1 ] ?? '' ) );
	}
	return $page;
}

/**
 * List items as [ bold part, rest ].
 *
 * @return array<int, array{0:string, 1:string}>
 */
function adiva_list_items( string $html ): array {
	preg_match_all( '#<li\b[^>]*>(.*?)</li>#is', $html, $m );
	$out = array();
	foreach ( $m[1] as $li ) {
		$out[] = preg_match( '#^\s*<(strong|b)\b[^>]*>(.*?)</\1>(.*)$#is', $li, $p )
			? array( trim( $p[2] ), trim( $p[3] ) )
			: array( trim( $li ), '' );
	}
	return $out;
}

/* ------------------------------------------------------------------------
 * Background art. Drawn inline or in CSS: always sharp, no extra requests.
 * --------------------------------------------------------------------- */

/**
 * Lotus mandala line drawing.
 */
function adiva_art_mandala(): string {
	$ring = static function ( int $n, float $cy, float $rx, float $ry, float $from = 0 ): string {
		$o = '';
		for ( $i = 0; $i < $n; $i++ ) {
			$o .= sprintf( '<ellipse cx="200" cy="%s" rx="%s" ry="%s" transform="rotate(%s 200 200)"/>', $cy, $rx, $ry, $from + $i * 360 / $n );
		}
		return $o;
	};
	$dots = '';
	for ( $i = 0; $i < 48; $i++ ) {
		$dots .= '<circle cx="200" cy="10" r="' . ( $i % 4 ? 1.3 : 2.6 ) . '" transform="rotate(' . $i * 7.5 . ' 200 200)"/>';
	}
	return '<svg class="fx-mandala" viewBox="0 0 400 400" focusable="false"><g fill="none" stroke="currentColor" stroke-width=".9">'
		. '<circle cx="200" cy="200" r="178"/><circle cx="200" cy="200" r="172" stroke-dasharray="3 5"/>'
		. $ring( 16, 74, 17, 46 ) . $ring( 16, 92, 11, 32, 11.25 ) . $ring( 8, 140, 17, 34 ) . $ring( 8, 152, 10, 24, 22.5 )
		. '<circle cx="200" cy="200" r="104"/><circle cx="200" cy="200" r="24"/><circle cx="200" cy="200" r="16" stroke-dasharray="2 3"/></g><g fill="currentColor">' . $dots . '</g></svg>';
}

/**
 * Gold embroidery threads: running stitches with a glint travelling along them.
 */
function adiva_art_threads(): string {
	$paths = array(
		'M-40 330 C 220 180, 380 470, 640 300 S 1080 90, 1480 260',
		'M-40 390 C 260 260, 420 510, 700 360 S 1120 170, 1480 330',
		'M-40 270 C 180 110, 420 400, 620 235 S 1040 20, 1480 180',
	);
	$o = '';
	foreach ( $paths as $i => $d ) {
		$o .= '<path class="fx-threads__stitch" d="' . $d . '"/><path class="fx-threads__glint" pathLength="100" style="--n:' . $i . '" d="' . $d . '"/>';
	}
	return '<svg class="fx-threads" viewBox="0 0 1440 560" preserveAspectRatio="xMidYMid slice" fill="none" focusable="false">' . $o . '</svg>';
}

/**
 * Background layer for a hero or band.
 *
 * @param string ...$fx Any of: aurora, dots, jali, spot, grain, threads, mandala.
 */
function adiva_backdrop( string ...$fx ): string {
	$o = '<div class="fx" aria-hidden="true">';
	foreach ( $fx as $f ) {
		if ( 'mandala' === $f ) {
			$o .= adiva_art_mandala();
		} elseif ( 'threads' === $f ) {
			$o .= adiva_art_threads();
		} else {
			$o .= '<span class="fx-' . esc_attr( $f ) . '">' . ( 'aurora' === $f ? '<i></i><i></i><i></i>' : '' ) . '</span>';
		}
	}
	return $o . '</div>';
}

/* ------------------------------------------------------------------------
 * Shared parts
 * --------------------------------------------------------------------- */

/**
 * Load the page styles. Call before get_header().
 */
function adiva_page_assets(): void {
	add_action(
		'wp_enqueue_scripts',
		static function (): void {
			wp_enqueue_style( 'adiva-pages', ADIVA_URI . '/assets/css/pages.css', array( 'adiva-main' ), ADIVA_VERSION );
		},
		20
	);
}

/**
 * Hero text: breadcrumb, headline, lead.
 *
 * @param array $page From adiva_page_content().
 */
function adiva_page_hero_text( array $page ): void {
	?>
	<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'adiva' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'adiva' ); ?></a>
		<span aria-hidden="true">/</span>
		<span aria-current="page"><?php the_title(); ?></span>
	</nav>
	<h1 class="phero__title">
	<?php
	if ( $page['title'] ) {
		echo esc_html( $page['title'] );
	} else {
		the_title();
	}
	?>
	</h1>
	<?php if ( $page['lead'] ) : ?>
		<p class="phero__lead"><?php echo wp_kses_post( $page['lead'] ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Photo in a jharokha (scalloped window) frame.
 *
 * Photos are cropped to portrait, so $sizes is the width of the uncropped
 * picture, not of the frame.
 */
function adiva_arch_photo( string $slot, string $sizes, bool $eager = false ): string {
	$attr = array( 'class' => 'arch__img' );
	if ( $eager ) {
		$attr += array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync' );
	}
	$img = adiva_home_image( $slot, $sizes, $attr );
	if ( ! $img ) {
		return '';
	}
	static $defs = false;
	$d   = 'M0,1 V.42 C0,.36 .03,.33 .07,.32 C.07,.24 .14,.19 .21,.19 C.23,.12 .31,.08 .38,.09 C.42,.05 .47,.03 .5,0 C.53,.03 .58,.05 .62,.09 C.69,.08 .77,.12 .79,.19 C.86,.19 .93,.24 .93,.32 C.97,.33 1,.36 1,.42 V1 Z';
	$svg = $defs ? '' : '<svg class="arch__defs" width="0" height="0" aria-hidden="true" focusable="false"><clipPath id="jharokha" clipPathUnits="objectBoundingBox"><path d="' . $d . '"/></clipPath></svg>';
	$defs = true;
	return '<figure class="arch arch--' . esc_attr( str_replace( '_', '-', $slot ) ) . '">' . $svg
		. '<svg class="arch__line" viewBox="0 0 1 1" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="' . $d . '" fill="none" stroke="currentColor" vector-effect="non-scaling-stroke"/></svg>'
		. '<span class="arch__frame">' . $img . '</span></figure>';
}

/**
 * Note for logged-in editors only.
 */
function adiva_editor_note( string $text ): void {
	if ( current_user_can( 'edit_pages' ) ) {
		echo '<p class="editor-note"><strong>' . esc_html__( 'Only your team can see this:', 'adiva' ) . '</strong> ' . esc_html( $text ) . '</p>';
	}
}

/**
 * Dark closing band.
 *
 * @param array<int, array{0:string, 1:string}> $links [ label, url ].
 */
function adiva_page_cta( string $title, string $text, array $links ): void {
	?>
	<section class="pcta">
		<?php echo adiva_backdrop( 'jali', 'spot', 'threads', 'grain' ); // phpcs:ignore -- fixed markup. ?>
		<div class="container pcta__inner" data-reveal>
			<h2 class="pcta__title"><?php echo esc_html( $title ); ?></h2>
			<p><?php echo esc_html( $text ); ?></p>
			<div class="pcta__links">
				<?php foreach ( $links as $i => $l ) : ?>
					<a class="button<?php echo $i ? ' button--on-dark' : ''; ?>" href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( $l[0] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Contact details that have been filled in under Customize → Contact details.
 *
 * @return array<int, array{icon:string,label:string,value:string,url:string}>
 */
function adiva_contact_details(): array {
	$email = (string) adiva_mod( 'adiva_contact_email' );
	$phone = (string) adiva_mod( 'adiva_contact_phone' );
	$wa    = (string) adiva_mod( 'adiva_social_whatsapp' );
	$rows  = array(
		array( 'icon' => 'mail', 'label' => __( 'Email', 'adiva' ), 'value' => $email, 'url' => 'mailto:' . $email ),
		array( 'icon' => 'phone', 'label' => __( 'Phone', 'adiva' ), 'value' => $phone, 'url' => 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ),
		array( 'icon' => 'chat', 'label' => __( 'WhatsApp', 'adiva' ), 'value' => $wa ? __( 'Chat with us', 'adiva' ) : '', 'url' => $wa ),
		array( 'icon' => 'clock', 'label' => __( 'Hours', 'adiva' ), 'value' => (string) adiva_mod( 'adiva_contact_hours' ), 'url' => '' ),
		array( 'icon' => 'pin', 'label' => __( 'Address', 'adiva' ), 'value' => (string) adiva_mod( 'adiva_contact_address' ), 'url' => '' ),
	);
	return array_values( array_filter( $rows, static fn( $r ) => '' !== trim( $r['value'] ) ) );
}

/**
 * Customizer: contact details.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function adiva_pages_customize( $wp_customize ): void {
	$wp_customize->add_section(
		'adiva_contact',
		array(
			'title'       => __( 'Contact details', 'adiva' ),
			'panel'       => 'adiva',
			'description' => __( 'Shown on the Contact page. Empty fields are hidden. WhatsApp and social links are under Brand & Social.', 'adiva' ),
		)
	);
	$fields = array(
		'adiva_contact_email'   => array( __( 'Email (also receives the form messages)', 'adiva' ), 'email', 'sanitize_email' ),
		'adiva_contact_phone'   => array( __( 'Phone', 'adiva' ), 'text', 'sanitize_text_field' ),
		'adiva_contact_hours'   => array( __( 'Opening hours', 'adiva' ), 'text', 'sanitize_text_field' ),
		'adiva_contact_address' => array( __( 'Address', 'adiva' ), 'textarea', 'sanitize_textarea_field' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => $f[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'adiva_contact', 'type' => $f[1] ) );
	}
}
add_action( 'customize_register', 'adiva_pages_customize', 20 );

/* ------------------------------------------------------------------------
 * Forms: contact, return request, privacy opt-out
 * --------------------------------------------------------------------- */

/**
 * Form definitions. Field: name => [ label, type, required, options/autocomplete ].
 */
function adiva_form_kinds(): array {
	$name  = array( __( 'Your name', 'adiva' ), 'text', true, 'name' );
	$email = array( __( 'Email', 'adiva' ), 'email', true, 'email' );
	return array(
		'contact' => array(
			'title'  => __( 'Contact message', 'adiva' ),
			'button' => __( 'Send message', 'adiva' ),
			'sent'   => __( 'Your message is with us, and we’ll reply by email.', 'adiva' ),
			'fields' => array(
				'name'    => $name,
				'email'   => $email,
				'topic'   => array( __( 'What’s it about?', 'adiva' ), 'choice', false, array( __( 'An order', 'adiva' ), __( 'A product', 'adiva' ), __( 'A gift', 'adiva' ), __( 'Something else', 'adiva' ) ) ),
				'order'   => array( __( 'Order number (if you have one)', 'adiva' ), 'text', false, 'off' ),
				'message' => array( __( 'Your message', 'adiva' ), 'textarea', true, 'off' ),
			),
		),
		'return'  => array(
			'title'  => __( 'Return request', 'adiva' ),
			'button' => __( 'Send request', 'adiva' ),
			'sent'   => __( 'We have your request and will email you the next steps. Please don’t post anything yet.', 'adiva' ),
			'fields' => array(
				'request' => array( __( 'I’d like', 'adiva' ), 'choice', true, array( __( 'A refund', 'adiva' ), __( 'An exchange', 'adiva' ) ) ),
				'name'    => $name,
				'email'   => array( __( 'Email used for the order', 'adiva' ), 'email', true, 'email' ),
				'order'   => array( __( 'Order number', 'adiva' ), 'text', true, 'off' ),
				'item'    => array( __( 'Which piece?', 'adiva' ), 'text', true, 'off' ),
				'reason'  => array( __( 'Reason', 'adiva' ), 'select', true, array( __( 'Changed my mind', 'adiva' ), __( 'Not as I expected', 'adiva' ), __( 'Wrong size', 'adiva' ), __( 'Arrived damaged', 'adiva' ), __( 'Wrong item sent', 'adiva' ), __( 'Something else', 'adiva' ) ) ),
				'message' => array( __( 'Anything else we should know?', 'adiva' ), 'textarea', false, 'off' ),
			),
		),
		'optout'  => array(
			'title'  => __( 'Privacy opt-out', 'adiva' ),
			'button' => __( 'Send my request', 'adiva' ),
			'sent'   => __( 'Your request has been recorded.', 'adiva' ),
			'fields' => array(
				'name'    => $name,
				'email'   => $email,
				'country' => array( __( 'Country or state', 'adiva' ), 'text', true, 'country-name' ),
			),
		),
	);
}

/**
 * Print a form.
 */
function adiva_form( string $kind ): void {
	$form = adiva_form_kinds()[ $kind ];
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$state = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : '';
	$error = array(
		'invalid' => __( 'Please check the required fields and your email address, then try again.', 'adiva' ),
		'busy'    => __( 'That’s a lot of messages in a short time. Please try again in an hour.', 'adiva' ),
		'error'   => __( 'Sorry, your message could not be sent. Please try again in a few minutes.', 'adiva' ),
	)[ $state ] ?? '';

	if ( '1' === $state ) {
		?>
		<div class="pform pform--sent" id="form" role="status">
			<span class="pform__seal"><?php echo adiva_icon( 'heart', 30 ); // phpcs:ignore ?></span>
			<h2><?php esc_html_e( 'Thank you.', 'adiva' ); ?></h2>
			<p><?php echo esc_html( $form['sent'] ); ?></p>
			<a class="button button--outline" href="<?php echo esc_url( adiva_shop_url() ); ?>"><?php esc_html_e( 'Back to the shop', 'adiva' ); ?></a>
		</div>
		<?php
		return;
	}
	?>
	<form class="pform" id="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="adiva_form">
		<input type="hidden" name="kind" value="<?php echo esc_attr( $kind ); ?>">
		<input class="hp-field" type="text" name="adiva_website" tabindex="-1" autocomplete="off" aria-hidden="true">
		<?php if ( $error ) : ?>
			<p class="pform__error" role="alert"><?php echo esc_html( $error ); ?></p>
		<?php endif; ?>
		<div class="pform__grid">
			<?php
			foreach ( $form['fields'] as $key => $f ) :
				list( $label, $type, $req, $opt ) = $f;
				$id = 'f-' . $key;
				if ( 'choice' === $type ) :
					?>
					<fieldset class="field field--wide field--choice">
						<legend><?php echo esc_html( $label ); ?></legend>
						<div class="field__chips">
							<?php foreach ( $opt as $i => $o ) : ?>
								<label class="chip"><input type="radio" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $o ); ?>"<?php echo 0 === $i ? ' checked' : ''; ?>><span><?php echo esc_html( $o ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
					<?php
					continue;
				endif;
				$wide = in_array( $type, array( 'textarea', 'select' ), true ) || ( 'contact' === $kind && 'order' === $key ) || 'country' === $key;
				?>
				<div class="field<?php echo $wide ? ' field--wide' : ''; ?>">
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<?php if ( 'textarea' === $type ) : ?>
						<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="4" maxlength="4000"<?php echo $req ? ' required' : ''; ?>></textarea>
					<?php elseif ( 'select' === $type ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>"<?php echo $req ? ' required' : ''; ?>>
							<option value=""><?php esc_html_e( 'Please choose', 'adiva' ); ?></option>
							<?php foreach ( $opt as $o ) : ?>
								<option><?php echo esc_html( $o ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $key ); ?>" autocomplete="<?php echo esc_attr( $opt ); ?>" maxlength="200"<?php echo $req ? ' required' : ''; ?>>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="pform__foot">
			<button class="button" type="submit"><?php echo esc_html( $form['button'] ); ?></button>
			<p>
				<?php esc_html_e( 'We only use these details to answer you.', 'adiva' ); ?>
				<a href="<?php echo esc_url( adiva_page_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'adiva' ); ?></a>
			</p>
		</div>
	</form>
	<?php
}

/**
 * Handle a form: save it under "Messages" in the dashboard, then email it.
 *
 * No nonce on purpose: visitors see cached pages whose nonces expire, and an
 * anonymous message form gives an attacker nothing to forge. Spam is limited
 * by a honeypot and a per-visitor hourly cap.
 */
function adiva_form_handle(): void {
	$back  = remove_query_arg( 'sent', wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
	$leave = static function ( string $state ) use ( $back ): void {
		wp_safe_redirect( add_query_arg( 'sent', $state, $back ) . '#form' );
		exit;
	};
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- see above.
	$kind = isset( $_POST['kind'] ) && is_string( $_POST['kind'] ) ? sanitize_key( wp_unslash( $_POST['kind'] ) ) : '';
	$form = adiva_form_kinds()[ $kind ] ?? null;
	if ( ! $form ) {
		$leave( 'error' );
	}
	if ( ! empty( $_POST['adiva_website'] ) ) {
		$leave( '1' ); // Bots get a polite nothing.
	}

	$lines = array();
	$data  = array();
	foreach ( $form['fields'] as $key => $f ) {
		$raw = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized next.
		if ( 'textarea' === $f[1] ) {
			$val = mb_substr( sanitize_textarea_field( $raw ), 0, 4000 );
		} elseif ( 'email' === $f[1] ) {
			$val = sanitize_email( $raw );
			$val = is_email( $val ) ? $val : '';
		} else {
			$val = mb_substr( sanitize_text_field( $raw ), 0, 200 );
		}
		if ( in_array( $f[1], array( 'choice', 'select' ), true ) && ! in_array( $val, $f[3], true ) ) {
			$val = '';
		}
		if ( $f[2] && '' === $val ) {
			$leave( 'invalid' );
		}
		$data[ $key ] = $val;
		if ( '' !== $val ) {
			$lines[] = $f[0] . ': ' . $val;
		}
	}
	// phpcs:enable

	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$who  = 'adiva_form_' . md5( wp_salt() . $ip );
	$hits = (int) get_transient( $who );
	if ( $hits >= 6 ) {
		$leave( 'busy' );
	}
	set_transient( $who, $hits + 1, HOUR_IN_SECONDS );

	$subject = $form['title'] . ': ' . $data['name'] . ( ! empty( $data['order'] ) ? ' (' . $data['order'] . ')' : '' );
	$body    = implode( "\n\n", $lines );
	$saved   = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'adiva_message',
				'post_status'  => 'private',
				'post_title'   => $subject,
				'post_content' => esc_html( $body ),
			)
		)
	);

	$to   = (string) adiva_mod( 'adiva_contact_email' );
	$sent = wp_mail(
		$to ? $to : (string) get_option( 'admin_email' ),
		'[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subject,
		$body,
		array( 'Reply-To: ' . $data['email'] )
	);
	$leave( $saved || $sent ? '1' : 'error' );
}
add_action( 'admin_post_nopriv_adiva_form', 'adiva_form_handle' );
add_action( 'admin_post_adiva_form', 'adiva_form_handle' );

/**
 * "Messages" in the dashboard: a copy of every form, in case an email is lost.
 */
function adiva_register_messages(): void {
	register_post_type(
		'adiva_message',
		array(
			'labels'          => array(
				'name'          => __( 'Messages', 'adiva' ),
				'singular_name' => __( 'Message', 'adiva' ),
				'edit_item'     => __( 'Message', 'adiva' ),
				'not_found'     => __( 'No messages yet.', 'adiva' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'page',
			'map_meta_cap'    => true,
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		)
	);
}
add_action( 'init', 'adiva_register_messages' );

/* ------------------------------------------------------------------------
 * Create missing pages once after a theme update
 * --------------------------------------------------------------------- */

/**
 * Create any starter page that doesn't exist. Existing pages are never
 * changed, except WordPress's own untouched "Privacy Policy" sample draft.
 *
 * @return int Pages created.
 */
function adiva_create_pages(): int {
	$n = 0;
	foreach ( adiva_starter_pages() as $slug => $page ) {
		$post = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page[0],
			'post_content' => adiva_html_to_blocks( $page[2] ),
		);
		$old  = get_page_by_path( $slug );
		if ( $old ) {
			if ( 'privacy-policy' !== $slug || 'draft' !== $old->post_status || $old->post_date !== $old->post_modified ) {
				continue;
			}
			$post['ID'] = $old->ID;
		}
		$id = $old ? wp_update_post( wp_slash( $post ) ) : wp_insert_post( wp_slash( $post ) );
		if ( ! $id ) {
			continue;
		}
		if ( $page[1] ) {
			update_post_meta( $id, '_wp_page_template', $page[1] );
		}
		if ( 'privacy-policy' === $slug && ! get_option( 'wp_page_for_privacy_policy' ) ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
		++$n;
	}
	return $n;
}

/**
 * Run adiva_create_pages() on an administrator's first dashboard visit after
 * the update.
 */
function adiva_pages_install(): void {
	if ( wp_doing_ajax() || ! current_user_can( 'edit_theme_options' ) || (int) get_option( 'adiva_pages_version' ) >= ADIVA_PAGES_VERSION ) {
		return;
	}
	update_option( 'adiva_pages_version', ADIVA_PAGES_VERSION );
	$n = adiva_create_pages();
	if ( ! $n ) {
		return;
	}
	add_action(
		'admin_notices',
		static function () use ( $n ): void {
			printf(
				'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
				/* translators: %d: number of pages */
				esc_html( sprintf( _n( 'ADiva created %d page. Please read the policy pages and adjust them to how you work.', 'ADiva created %d pages (About, Contact, FAQ, returns, policies). Please read the policy pages and adjust them to how you work.', $n, 'adiva' ), $n ) ),
				esc_url( admin_url( 'edit.php?post_type=page' ) ),
				esc_html__( 'See the pages', 'adiva' )
			);
		}
	);
}
add_action( 'admin_init', 'adiva_pages_install' );
