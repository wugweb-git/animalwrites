<?php
/**
 * The shortcodes the Kits theme's site layer registered: [aw_countdown], the campaign shortcodes, [aw_search], the contact
 * form and the rest. The callbacks are in this file; the helpers they call are in content/shortcodes/*.php, cut from the
 * theme (one definition each). Registration waits for init and does nothing unless the helpers are loaded (aw_helpers_html
 * exists). Three tags (aw_rule_chip, aw_related, aw_section_head) depend on theme-only functions that are not moved (the
 * stop-list in docs/scf-content-model-plan-2026-12-11.md, 11h): each registers only when its theme function exists.
 * Loaded by includes/content-model.php, under the same gate as the other content files.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	static function () {
		if ( ! function_exists( 'aw_helpers_html' ) ) {
			return; // the site layer (the Kits theme) is not loaded: register nothing
		}
	// from includes/campaigns.php
	add_shortcode(
		'aw_countdown',
		function ( $atts ) {
			$a = shortcode_atts( array( 'date' => '', 'label' => '', 'past_label' => '' ), $atts );
			if ( '' === $a['date'] && function_exists( 'aw_camp_id' ) && aw_camp_id() ) { // no date: the campaign's own close date, the one source the sticky bar and home band also read
				$a['date'] = (string) get_post_meta( aw_camp_id(), 'aw_campaign_close', true );
			}
			$date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $a['date'] ) ? $a['date'] : '';
			if ( ! $date ) {
				return '';
			}
			aw_use_component_style( 'aw-countdown' ); // aw-countdown
			$ts   = strtotime( $date . ' 00:00:00 Asia/Kolkata' );
			$days = (int) ceil( ( $ts - time() ) / DAY_IN_SECONDS );
			$when = wp_date( AW_DATE_FORMAT, $ts, new DateTimeZone( 'Asia/Kolkata' ) );
			$lbl  = $a['label'] ? esc_html( $a['label'] ) . ': ' : '';
			if ( $days > 1 ) {
				$text = sprintf( '<span class="aw-cd-num">%d</span> <span class="aw-cd-unit">days to go</span>', $days );
			} elseif ( 1 === $days ) {
				$text = '<span class="aw-cd-num">1</span> <span class="aw-cd-unit">day to go</span>';
			} elseif ( 0 === $days ) {
				$text = '<span class="aw-cd-num">Today</span>';
			} elseif ( '' !== $a['past_label'] ) { // past date with its own wording, e.g. "Objections closed:" (no "Took place on")
				return '<p class="aw-countdown" data-date="' . esc_attr( $date ) . '"><span class="aw-cd-when">' . esc_html( $a['past_label'] ) . ' ' . esc_html( $when ) . '</span></p>';
			} else {
				$text = '<span class="aw-cd-unit">Took place on</span>';
			}
			return '<p class="aw-countdown" data-date="' . esc_attr( $date ) . '">' . $text . ' <span class="aw-cd-when">' . $lbl . esc_html( $when ) . '</span></p>';
		}
	);
	// from includes/campaign-record.php
	add_shortcode(
		'aw_campaign_metric',
		function ( $a ) {
			$a  = shortcode_atts( array( 'key' => '' ), $a );
			$id = aw_camp_id();
			$m  = $id ? ( aw_camp_metrics( $id )[ $a['key'] ] ?? null ) : null;
			if ( ! $m || empty( $m['verified'] ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $m['verified'] ) ) {
				return ''; // unverified: not shown
			}
			if ( ! empty( $m['threshold'] ) && (float) ( $m['count'] ?? 0 ) < (float) $m['threshold'] ) {
				return ''; // below its display threshold
			}
			$stale = ! empty( $m['stale_days'] ) && time() - strtotime( $m['verified'] . ' 00:00:00 Asia/Kolkata' ) > (int) $m['stale_days'] * DAY_IN_SECONDS;
			$src   = esc_html( (string) ( $m['source_label'] ?? '' ) );
			if ( '' !== $src && ! empty( $m['source_url'] ) ) {
				$src = '<a href="' . esc_url( $m['source_url'] ) . '">' . $src . '</a>';
			}
			$note = implode( ' · ', array_filter( array( esc_html( (string) ( $m['attribution'] ?? '' ) ), $src ) ) );
			return '<div class="aw-camp-metric' . ( $stale ? ' is-stale' : '' ) . '">'
				. '<span class="aw-camp-metric-value">' . esc_html( (string) $m['value'] ) . '</span>'
				. '<span class="aw-camp-metric-label">' . esc_html( (string) ( $m['label'] ?? '' ) ) . '</span>'
				. '<span class="aw-camp-metric-note">' . $note . ( '' !== $note ? ' · ' : '' ) . 'As of ' . aw_camp_record_date( (string) $m['verified'] ) . '</span>'
				. '</div>';
		}
	);
	// from includes/campaign-record.php
	add_shortcode(
		'aw_campaign_impact',
		function () {
			$id = aw_camp_id();
			if ( ! $id ) {
				return '';
			}
			$state = (string) get_post_meta( $id, 'aw_campaign_impact_state', true );
			if ( ! isset( AW_CAMP_IMPACT[ $state ] ) || 'na' === $state ) {
				return ''; // Not applicable: hidden
			}
			$ev   = (int) get_post_meta( $id, 'aw_campaign_impact_evidence', true );
			$link = $ev && 'publish' === get_post_status( $ev ) ? ' Evidence: <a href="' . esc_url( get_permalink( $ev ) ) . '">' . esc_html( get_the_title( $ev ) ) . '</a>' : '';
			// Plain text, like the hero's outcome line: no status pills on campaigns (owner, 2 Nov 2026)
			return '<p class="aw-camp-status aw-camp-impact is-' . esc_attr( $state ) . '"><strong>' . esc_html( AW_CAMP_IMPACT[ $state ] ) . '.</strong>' . $link . '</p>';
		}
	);
	// from includes/campaign-record.php
	add_shortcode(
		'aw_campaign_outcome',
		function () {
			$id = aw_camp_id();
			if ( ! $id || ! function_exists( 'aw_camp_outcome' ) || 'closed' !== aw_camp_window( $id ) ) {
				return '';
			}
			list( $key, $label, $asof ) = aw_camp_outcome( $id );
			// The same plain line as [aw_camp_status] in the hero: no status pills on campaigns (owner, 2 Nov 2026)
			return '<p class="aw-camp-status is-' . esc_attr( $key ) . '">Outcome: ' . esc_html( $label ) . ( $asof ? '. As of ' . aw_camp_record_date( $asof ) : '' ) . '</p>';
		}
	);
	// from includes/campaign-tools.php
	if ( function_exists( 'aw_camp_dialogs' ) ) { // stop-list: theme-only, registered only with the theme's campaign tools ) {
		add_shortcode(
			'aw_rule_chip',
			function ( $atts ) {
				static $n = 0;
				$a      = shortcode_atts( array( 'rule' => '', 'label' => '', 'allows' => '', 'doc' => '' ), $atts );
				$camp   = aw_camp_id();
				$doc    = $a['doc'] ? (int) $a['doc'] : ( $camp ? (int) get_post_meta( $camp, 'aw_campaign_doc', true ) : 0 );
				$anchor = preg_match( '/^[a-z0-9-]+$/', $a['rule'] ) ? ( 0 === strpos( $a['rule'], 'annexure' ) ? $a['rule'] : 'rule-' . $a['rule'] ) : '';
				$label  = $a['label'] ? $a['label'] : 'Rule ' . $a['rule'];
				$clause = $doc && $anchor ? aw_camp_clause( $doc, $anchor ) : '';
				if ( '' === $clause ) {
					return '<span class="kit-tag aw-rule-chip aw-rule-chip--plain">' . esc_html( $label ) . '</span>';
				}
				++$n;
				$dlg  = 'aw-rule-' . $n;
				$link = 'publish' === get_post_status( $doc ) ? get_permalink( $doc ) . '#' . $anchor : (string) get_post_meta( $doc, 'aw_source_url', true );
				$btn  = '<button type="button" class="kit-chip aw-rule-chip" aria-haspopup="dialog" aria-controls="' . esc_attr( $dlg ) . '" data-rule="' . esc_attr( $a['rule'] ) . '">' . esc_html( $label ) . '</button>';
				$out  = '<dialog class="aw-rule-chip-dialog" id="' . esc_attr( $dlg ) . '" aria-labelledby="' . esc_attr( $dlg ) . '-t">';
				$out .= '<p class="aw-rule-chip-head" id="' . esc_attr( $dlg ) . '-t"><strong>' . esc_html( $label ) . ': what it says</strong></p>';
				$out .= '<div class="aw-rule-chip-text">' . $clause . '</div>';
				if ( '' !== $a['allows'] ) {
					$out .= '<p class="aw-rule-chip-head"><strong>What it allows</strong></p><p>' . esc_html( $a['allows'] ) . '</p>';
				}
				$out .= '<p class="aw-rule-chip-src">' . esc_html( get_the_title( $doc ) ) . ( $link ? ' <a href="' . esc_url( $link ) . '" aria-label="' . esc_attr( 'Read the full text of ' . $label ) . '">Read the full text</a>' : '' ) . '</p>';
				$out .= '<button type="button" class="aw-rule-chip-close" data-close>Close</button></dialog>';
				// Printed at the end of the page (a dialog holds paragraphs, so it cannot sit inside one), inside a template: the
				// page's own tree stays small, and campaign.js puts the dialog in the page on the chip's first tap.
				aw_camp_dialogs( '<template id="' . esc_attr( $dlg ) . '-tpl">' . $out . '</template>' );
				return $btn;
			}
		);
	}
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_letter_tool',
		function ( $atts ) {
			$a  = shortcode_atts(
				array(
					'to'       => '',
					'subject'  => '',
					'ticked'   => '',
					'salute'   => 'Sir/Madam,',
					'intro'    => '',
					'closing'  => '',
					'sign'     => 'Yours faithfully,',
					'address'  => '',
					'source'   => '', // newsletter_optin's source (analytics); default campaign:<slug>
				),
				$atts
			);
			$id = aw_camp_id();
			if ( $id && ! aw_camp_is_open( $id ) ) {
				return '';
			}
			$to = sanitize_email( $a['to'] );
			if ( ! $to ) {
				return '';
			}
			$data = array(
				'to'          => $to,
				'subject'     => $a['subject'],
				'ticked'      => array_map( 'intval', array_filter( explode( ',', $a['ticked'] ) ) ),
				'address'     => $a['address'],
				'salute'      => $a['salute'],
				'intro'       => $a['intro'],
				'closing'     => $a['closing'],
				'sign'        => $a['sign'],
				'confirm'     => $id ? rest_url( 'aw/v1/campaign/' . $id . '/sent' ) : '',
				'letter'      => $id ? rest_url( 'aw/v1/campaign/' . $id . '/letter' ) : '', // anonymous statistics (campaign-letters.php)
				'optin'       => $id ? rest_url( 'aw/v1/campaign/' . $id . '/optin' ) : '', // the older sign-up, used when the Campaign form is not set up
				'ff'          => $id && function_exists( 'aw_cf_id' ) ? aw_cf_id() : 0, // the Fluent Forms Campaign form (campaign-form.php)
				'ajax'        => admin_url( 'admin-ajax.php' ),
				'campaign_id' => $id,
				'consent'     => defined( 'AW_CL_CONSENT' ) ? AW_CL_CONSENT : '',
				'source'      => $a['source'] ? $a['source'] : ( $id ? 'campaign:' . get_post_field( 'post_name', $id ) : '' ),
			);
			ob_start();
			?>
	<form class="aw-letter" data-letter="<?php echo esc_attr( wp_json_encode( $data ) ); ?>" novalidate>
	<?php if ( aw_camp_is_lab_page( $id ) ) : // the Lab rules page keeps its letter tool on one page, as on the morning of 2 Nov 2026 (owner) ?>
		<?php
		// Fields in the theme's form markup (kits-core forms.php kits_field()): kit-field, label, kit-field-control with the
		// field icon and the error line {id}-error. Each placeholder repeats its label in plain words (owner, 2 Nov 2026).
		?>
		<div class="aw-letter-inputs">
			<fieldset class="aw-letter-grounds-pick">
				<legend><span class="aw-letter-step">1</span>Choose your grounds <span class="aw-letter-picked" aria-live="polite"></span></legend>
				<div class="aw-letter-ground-list"></div>
			</fieldset>
			<div class="aw-letter-sign">
			<p class="aw-letter-head"><span class="aw-letter-step">2</span>Sign it</p>
			<div class="kit-field kit-field--text aw-letter-field"><label for="aw-letter-name">Your name <span aria-hidden="true">*</span></label>
				<div class="kit-field-control"><span class="kit-ico kit-ico--name kit-field-icon" aria-hidden="true"></span><input id="aw-letter-name" aria-describedby="aw-letter-name-error" data-msg-required="Add your name to send your objection." name="name" type="text" autocomplete="name" enterkeyhint="next" required maxlength="80" placeholder="Your name"></div>
				<span class="kit-field-message kit-field-error" id="aw-letter-name-error" aria-live="polite"></span></div>
			<div class="kit-field kit-field--text aw-letter-field"><label for="aw-letter-city">Your city <span aria-hidden="true">*</span></label>
				<div class="kit-field-control"><span class="kit-ico kit-ico--map-pin kit-field-icon" aria-hidden="true"></span><input id="aw-letter-city" aria-describedby="aw-letter-city-error" data-msg-required="Add your city to send your objection." name="city" type="text" autocomplete="address-level2" enterkeyhint="next" required maxlength="60" placeholder="Your city"></div>
				<span class="kit-field-message kit-field-error" id="aw-letter-city-error" aria-live="polite"></span></div>
			<div class="kit-field kit-field--email aw-letter-field aw-letter-email"><label for="aw-letter-email">Your email <span aria-hidden="true">*</span></label>
				<div class="kit-field-control"><span class="kit-ico kit-ico--mail kit-field-icon" aria-hidden="true"></span><input id="aw-letter-email" aria-describedby="aw-letter-email-error" data-msg-required="Add a working email to send your objection." name="email" type="email" inputmode="email" autocomplete="email" enterkeyhint="next" required maxlength="190" placeholder="Your email" data-msg-email="Add a working email to send your objection."></div>
				<span class="kit-field-message kit-field-error" id="aw-letter-email-error" aria-live="polite"></span></div>
			<div class="kit-field kit-field--textarea aw-letter-field"><label for="aw-letter-own">Add a line in your own words <span class="kit-optional aw-letter-hint">(optional, up to 300 characters)</span></label>
				<div class="kit-field-control"><span class="kit-ico kit-ico--file kit-field-icon" aria-hidden="true"></span><textarea id="aw-letter-own" name="own" maxlength="300" rows="3" placeholder="Add a line in your own words"></textarea></div></div>
			</div>
		</div>
		<div class="aw-letter-out">
			<p class="aw-letter-head"><span class="aw-letter-step">3</span>Check and send</p>
			<p class="aw-letter-meta"><span class="aw-letter-to"><?php echo kits_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?><?php echo esc_html( $to ); ?></span><span><strong>Subject:</strong> <?php echo esc_html( $a['subject'] ); ?></span></p>
			<div class="aw-letter-preview" aria-live="polite" tabindex="0" aria-label="Your letter"></div>
			<div class="kit-field kit-field--checkbox aw-letter-optin"><label class="kit-checkbox kit-check" for="aw-letter-optin"><input type="checkbox" id="aw-letter-optin" name="optin" value="1" checked> <span><?php echo esc_html( defined( 'AW_CL_OPTIN' ) ? AW_CL_OPTIN : '' ); ?></span></label></div>
			<div class="kit-field kit-field--tel aw-letter-field"><label for="aw-letter-wa">Mobile <span class="kit-optional aw-letter-hint">(optional)</span></label>
				<div class="kit-field-control"><span class="kit-ico kit-ico--phone kit-field-icon" aria-hidden="true"></span><input id="aw-letter-wa" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" enterkeyhint="done" maxlength="16" placeholder="10 digits"></div></div>
			<div class="kit-field kit-field--checkbox aw-letter-optin"><label class="kit-checkbox kit-check" for="aw-letter-wa-optin"><input type="checkbox" id="aw-letter-wa-optin" name="wa_optin" value="1" checked> <span>On WhatsApp</span></label></div>
			<p class="kit-form-status aw-letter-error" role="alert" hidden>Add your name, city and email first.</p>
			<?php echo function_exists( 'kits_altcha_widget' ) ? str_replace( '<div class="kit-captcha', '<div data-placed class="kit-captcha', kits_altcha_widget( 'invisible' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in kits_altcha_widget; the sign-up's bot check (campaign.js) ?>
			<div class="aw-letter-routes">
				<button type="button" class="wp-element-button kit-btn" data-route="gmail"><?php echo kits_icon( 'brand-gmail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Send with Gmail</button>
				<button type="button" class="wp-element-button kit-btn kit-btn--secondary aw-letter-alt" data-route="mailto"><?php echo kits_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Email app</button>
				<button type="button" class="wp-element-button kit-btn kit-btn--secondary aw-letter-alt" data-route="copy"><?php echo kits_icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Copy letter</button>
			</div>
			<p class="aw-letter-copied" role="status"></p>
			<div class="aw-letter-confirm" hidden>
				<p><strong>Did you send it?</strong> Check your sent folder. We count your objection once you say it went.</p>
				<button type="button" class="wp-element-button kit-btn" data-confirm="yes">Yes, I sent it</button>
				<button type="button" class="wp-element-button kit-btn kit-btn--secondary aw-letter-alt" data-confirm="no">Not yet</button>
			</div>
			<div class="kit-form-done aw-letter-thanks" hidden tabindex="-1">
				<p class="aw-letter-thanks-head"><?php echo kits_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?><strong>Thank you. Your objection is on its way to CCSEA.</strong></p>
				<p>Keep the sent email: it is your record. CCSEA may reply to the address you sent from.</p>
				<p class="aw-letter-ref" hidden>Your reference: <strong></strong></p>
			</div>
		</div>
	<?php else : ?>
	<div class="kit-steps aw-letter-steps" data-steps="3">
		<fieldset class="kit-step aw-letter-grounds-pick" data-step="1">
			<legend><span class="kit-step-count">Step 1 of 3</span><span class="aw-letter-step" aria-hidden="true">1</span><span class="kit-step-title">Choose your grounds</span> <span class="aw-letter-picked" aria-live="polite"></span></legend>
			<div class="aw-letter-ground-list"></div>
			<div class="kit-step-nav"><button type="button" class="kit-btn" data-step-next>Next</button></div>
		</fieldset>
		<fieldset class="kit-step aw-letter-sign" data-step="2">
			<legend class="aw-letter-head"><span class="kit-step-count">Step 2 of 3</span><span class="aw-letter-step" aria-hidden="true">2</span><span class="kit-step-title">Sign it</span></legend>
			<div class="aw-letter-sign-fields">
				<p class="aw-letter-field"><label for="aw-letter-name">Your name <span aria-hidden="true">*</span></label>
					<input id="aw-letter-name" aria-describedby="aw-letter-name-error" data-msg-required="Add your name to send your objection." name="name" type="text" autocomplete="name" enterkeyhint="next" required maxlength="80"><span class="kit-field-message kit-field-error" id="aw-letter-name-error" aria-live="polite"></span></p>
				<p class="aw-letter-field"><label for="aw-letter-city">Your city <span aria-hidden="true">*</span></label>
					<input id="aw-letter-city" aria-describedby="aw-letter-city-error" data-msg-required="Add your city to send your objection." name="city" type="text" autocomplete="address-level2" enterkeyhint="next" required maxlength="60"><span class="kit-field-message kit-field-error" id="aw-letter-city-error" aria-live="polite"></span></p>
				<p class="aw-letter-field aw-letter-email"><label for="aw-letter-email">Your email <span aria-hidden="true">*</span></label>
					<input id="aw-letter-email" aria-describedby="aw-letter-email-error" data-msg-required="Add a working email to send your objection." name="email" type="email" autocomplete="email" enterkeyhint="next" required maxlength="190"><span class="kit-field-message kit-field-error" id="aw-letter-email-error" aria-live="polite"></span></p>
				<p class="aw-letter-field"><label for="aw-letter-own">Add a line in your own words <span class="aw-letter-hint">(optional, up to 300 characters)</span></label>
					<textarea id="aw-letter-own" name="own" maxlength="300" rows="3"></textarea></p>
			</div>
			<div class="aw-letter-preview" tabindex="0" aria-label="Your letter"></div>
			<div class="kit-step-nav"><button type="button" class="kit-btn" data-step-next>Next</button><button type="button" class="kit-btn kit-btn--secondary" data-step-back>Back</button></div>
		</fieldset>
		<fieldset class="kit-step aw-letter-out" data-step="3">
			<legend class="aw-letter-head"><span class="kit-step-count">Step 3 of 3</span><span class="aw-letter-step" aria-hidden="true">3</span><span class="kit-step-title">Check and send</span></legend>
			<p class="aw-letter-meta"><span class="aw-letter-to"><?php echo kits_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?><?php echo esc_html( $to ); ?></span><span><strong>Subject:</strong> <?php echo esc_html( $a['subject'] ); ?></span></p>
			<p class="aw-letter-optin"><input type="checkbox" id="aw-letter-optin" name="optin" value="1" checked> <label for="aw-letter-optin"><?php echo esc_html( defined( 'AW_CL_OPTIN' ) ? AW_CL_OPTIN : '' ); ?></label></p>
			<p class="aw-letter-field"><label for="aw-letter-wa">Mobile <span class="aw-letter-hint">(optional)</span></label>
				<input id="aw-letter-wa" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" maxlength="16" placeholder="10 digits"></p>
			<p class="aw-letter-optin"><input type="checkbox" id="aw-letter-wa-optin" name="wa_optin" value="1" checked> <label for="aw-letter-wa-optin">On WhatsApp</label></p>
			<p class="aw-letter-error" role="alert" hidden>Add your name, city and email first.</p>
			<?php echo function_exists( 'kits_altcha_widget' ) ? str_replace( '<div class="kit-captcha', '<div data-placed class="kit-captcha', kits_altcha_widget( 'invisible' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in kits_altcha_widget; the sign-up's bot check (campaign.js) ?>
			<div class="aw-letter-routes">
				<button type="button" class="wp-element-button" data-route="gmail"><?php echo kits_icon( 'brand-gmail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Send with Gmail</button>
				<button type="button" class="wp-element-button aw-letter-alt" data-route="mailto"><?php echo kits_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Email app</button>
				<button type="button" class="wp-element-button aw-letter-alt" data-route="copy"><?php echo kits_icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?>Copy letter</button>
			</div>
			<p class="aw-letter-copied" role="status"></p>
			<div class="aw-letter-confirm" hidden>
				<p><strong>Did you send it?</strong> Check your sent folder. We count your objection once you say it went.</p>
				<button type="button" class="wp-element-button" data-confirm="yes">Yes, I sent it</button>
				<button type="button" class="wp-element-button aw-letter-alt" data-confirm="no">Not yet</button>
			</div>
			<div class="aw-letter-thanks" hidden tabindex="-1">
				<p class="aw-letter-thanks-head"><?php echo kits_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kits_icon() returns a trusted inline SVG icon.
	?><strong>Thank you. Your objection is on its way to CCSEA.</strong></p>
				<p>Keep the sent email: it is your record. CCSEA may reply to the address you sent from.</p>
				<p class="aw-letter-ref" hidden>Your reference: <strong></strong></p>
			</div>
			<div class="kit-step-nav"><button type="button" class="kit-btn kit-btn--secondary" data-step-back>Back</button></div>
		</fieldset>
	</div>
	<?php endif; ?>
	</form>
			<?php
			return (string) ob_get_clean();
		}
	);
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_campaign_count',
		function ( $atts ) {
			$id  = aw_camp_id();
			$min = $id ? (int) get_post_meta( $id, 'aw_campaign_metric_min', true ) : 0;
			$a   = shortcode_atts( array( 'min' => $min ? $min : 100, 'label' => 'objections sent' ), $atts );
			$n   = $id ? (int) get_post_meta( $id, 'aw_campaign_sent', true ) : 0;
			if ( $n < (int) $a['min'] ) {
				return '';
			}
			$at    = $id ? (int) get_post_meta( $id, 'aw_campaign_sent_at', true ) : 0; // the last "Yes, I sent it"
			$stale = $id ? (int) get_post_meta( $id, 'aw_campaign_metric_stale', true ) : 0;
			$asof  = $at && time() - $at > ( $stale ? $stale : 1 ) * DAY_IN_SECONDS ? ' <span class="aw-camp-count-asof">as of ' . kits_date( $at ) . '</span>' : '';
			return '<p class="aw-camp-count"><strong>' . esc_html( number_format_i18n( $n ) ) . '</strong> ' . esc_html( $a['label'] ) . $asof . '</p>';
		}
	);
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_campaign_partners',
		function ( $atts ) {
			$a   = shortcode_atts( array( 'title' => 'Partners' ), $atts );
			$id  = aw_camp_id();
			$ids = $id ? aw_campaign_partner_ids( $id ) : array();
			$out = '';
			foreach ( $ids as $pid ) {
				if ( 'aw_listing' !== get_post_type( $pid ) || 'publish' !== get_post_status( $pid ) ) {
					continue;
				}
				$logo = get_the_post_thumbnail( $pid, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
				$out .= '<li><a href="' . esc_url( get_permalink( $pid ) ) . '">' . ( $logo ? $logo : kits_icon( 'directory' ) ) . '<span>' . esc_html( get_the_title( $pid ) ) . '</span></a></li>';
			}
			return $out ? '<div class="aw-camp-partners"><h2>' . esc_html( $a['title'] ) . '</h2><ul>' . $out . '</ul></div>' : '';
		}
	);
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_camp_status',
		function () {
			$id = aw_camp_id();
			if ( ! $id ) {
				return '';
			}
			// No status pills on campaigns, ever (owner, 2 Nov 2026): no Upcoming, Open, Last day or Closed. A closed campaign
			// keeps its outcome line, as plain text.
			if ( 'closed' !== aw_camp_window( $id ) ) {
				return '';
			}
			list( , $label, $asof ) = aw_camp_outcome( $id );
			if ( '' === (string) $label ) {
				return '';
			}
			return '<p class="aw-camp-status">Outcome: ' . esc_html( $label ) . ( $asof ? '. As of ' . kits_date( $asof ) : '' ) . '</p>';
		}
	);
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_sticky_cta',
		function ( $atts ) {
			$a  = shortcode_atts( array( 'href' => '#send', 'label' => 'Send your objection', 'days' => '1', 'pre_href' => '#updates', 'pre_label' => '', 'after_label' => '' ), $atts );
			$id = aw_camp_id();
			if ( $id && '' !== $a['pre_label'] && 'pre' === aw_camp_shown_state( $id ) ) { // Pre: optional "get notified" bar, no day count (Content Standard E)
				return '<div class="aw-sticky-cta" data-target="' . esc_attr( $a['pre_href'] ) . '"><a class="wp-element-button" href="' . esc_attr( $a['pre_href'] ) . '">' . esc_html( $a['pre_label'] ) . '</a></div>';
			}
			if ( ! $id || ! aw_camp_is_open( $id ) ) {
				return '';
			}
			$d     = aw_camp_days_left( $id );
			$close = aw_camp_close_ts( $id );
			if ( '' !== $a['after_label'] && $close && time() >= $close ) { // after the close day: the owner's wording, e.g. "Closed 5 Nov · decision awaited"
				$note = $a['after_label'];
			} elseif ( $close && time() >= $close ) { // past its last day and no wording of its own: no day note (it used to say "Last day today" for ever)
				$note = '';
			} else {
				/* translators: %d: the number of days left before the campaign closes. */
				$note = $d ? sprintf( _n( '%d day to go', '%d days to go', $d, 'kits-by-wugweb' ), $d ) : __( 'Last day today', 'kits-by-wugweb' );
			}
			$days = '0' === (string) $a['days'] || '' === $note ? '' : '<span class="aw-sticky-cta-days">' . esc_html( $note ) . '</span>';
			return '<div class="aw-sticky-cta" data-target="' . esc_attr( $a['href'] ) . '"><a class="wp-element-button" href="' . esc_attr( $a['href'] ) . '">' . esc_html( $a['label'] ) . '</a>' . $days . '</div>';
		}
	);
	// from includes/campaign-tools.php
	add_shortcode(
		'aw_campaign_band',
		function ( $atts ) {
			$a    = shortcode_atts( array( 'campaign' => '', 'title' => '', 'text' => '', 'button' => 'Send your objection', 'link' => 'Read what the rules say', 'theme' => '', 'label' => '', 'art' => '', 'art_phone' => '' ), $atts );
			$post = $a['campaign'] ? get_page_by_path( sanitize_title( $a['campaign'] ), OBJECT, 'aw_campaign' ) : null;
			if ( ! $post || 'publish' !== $post->post_status ) {
				return '';
			}
			$url  = get_permalink( $post );
			$day  = (string) get_post_meta( $post->ID, 'aw_campaign_close', true );
			$data = ' data-campaign-slug="' . esc_attr( $post->post_name ) . '" data-campaign-title="' . esc_attr( get_the_title( $post ) ) . '"'; // campaign_action promo_click (aw-analytics.js)
			if ( 'pre' === aw_camp_shown_state( $post->ID ) ) { // not open yet: no band (optional in Pre; not set up)
				return '';
			}
			if ( ! aw_camp_is_open( $post->ID ) ) { // after closing: a quieter "Latest campaign" card in the same place
				$out  = '<section class="aw-camp aw-camp-band aw-camp-band--closed' . ( $a['theme'] ? ' aw-camp--' . sanitize_html_class( $a['theme'] ) : '' ) . '" aria-labelledby="aw-camp-band-t"' . $data . '>';
				$out .= '<p class="aw-camp-band-kicker">Latest campaign</p>';
				$out .= '<h2 id="aw-camp-band-t">' . esc_html( $a['title'] ? $a['title'] : get_the_title( $post ) ) . '</h2>';
				$out .= '<p>' . ( $day ? 'Objections closed on ' . kits_date( $day ) . '. ' : '' ) . 'See what happens next and read the rules.</p>';
				$out .= '<p class="aw-camp-band-actions"><a class="wp-element-button" data-track="home_campaign_click" href="' . esc_url( $url . '#next' ) . '">What happens next</a></p>';
				return $out . '</section>';
			}
			aw_use_component_style( 'aw-camp-band-aw' ); // the open band's focus colour
			aw_camp_cache_until( $post->ID );
			// The objection window as one mark per day: days gone dimmed, today raised, the days left bright.
			$open_ts  = aw_camp_open_ts( $post->ID );
			$close_ts = aw_camp_close_ts( $post->ID );
			$window   = do_shortcode( '[aw_countdown date="' . esc_attr( $day ) . '" label="Last day"]' );
			if ( $open_ts && $close_ts > $open_ts ) {
				$total   = (int) round( ( $close_ts - $open_ts ) / DAY_IN_SECONDS );
				$today   = (int) floor( ( time() - $open_ts ) / DAY_IN_SECONDS );
				$window .= '<ol class="aw-camp-band-days" style="--days:' . $total . '" aria-hidden="true">';
				for ( $i = 0; $i < $total; $i++ ) {
					$window .= '<li' . ( $i < $today ? ' class="is-past"' : ( $i === $today ? ' class="is-today"' : '' ) ) . '></li>';
				}
				$window .= '</ol><p class="aw-camp-band-range kit-meta-row"><span class="kit-meta-item">Opened ' . kits_date( $open_ts ) . '</span><span class="kit-meta-item">Last day ' . kits_date( $day ) . '</span></p>';
			}
			// The artwork is the band's background; the text sits on its plain left side (owner, 19 Oct 2026). Phones get
			// their own crop of it.
			$art   = (int) $a['art'];
			$pic   = '';
			if ( $art && wp_attachment_is_image( $art ) ) {
				$phone = (int) $a['art_phone'];
				$pic   = '<picture class="aw-camp-band-art">'
					. ( $phone ? '<source media="(max-width: 767px)" srcset="' . esc_attr( (string) wp_get_attachment_image_srcset( $phone, 'full' ) ) . '" sizes="100vw" width="' . (int) ( wp_get_attachment_metadata( $phone )['width'] ?? 0 ) . '" height="' . (int) ( wp_get_attachment_metadata( $phone )['height'] ?? 0 ) . '">' : '' ) // its own shape on phones
					. wp_get_attachment_image( $art, 'full', false, array( 'alt' => '', 'sizes' => '100vw', 'loading' => 'lazy', 'decoding' => 'async' ) )
					. '</picture>';
			}
			$out  = '<section class="aw-camp aw-camp-band' . ( $pic ? ' has-art' : '' ) . ( $a['theme'] ? ' aw-camp--' . sanitize_html_class( $a['theme'] ) : '' ) . '" aria-labelledby="aw-camp-band-t"' . $data . '><div class="aw-camp-band-inner"><div class="aw-camp-band-text">';
			$out .= $a['label'] ? '<p class="aw-camp-band-pill">' . esc_html( $a['label'] ) . '</p>' : '';
			$out .= '<h2 id="aw-camp-band-t" class="aw-camp-band-title">' . esc_html( $a['title'] ? $a['title'] : get_the_title( $post ) ) . '</h2>';
			$out .= $a['text'] ? '<p>' . esc_html( $a['text'] ) . '</p>' : '';
			$out .= $window;
			$out .= '<p class="aw-camp-band-actions"><a class="wp-element-button" data-track="home_campaign_click" href="' . esc_url( $url . '#send' ) . '">' . esc_html( $a['button'] ) . '</a> <a class="wp-element-button aw-camp-band-ghost" href="' . esc_url( $url . '#rules' ) . '" data-track="home_campaign_click">' . esc_html( $a['link'] ) . '</a></p>';
			// The artwork comes after the text: it is pinned to the band's bottom below 1200, so placed first it moved down while the
			// browser was still reading the text after the first paint (CLS 0.1 at 768, 24 Oct 2026). Same look: z-index orders them.
			$out .= '</div></div>' . $pic;
			return $out . '</section>';
		}
	);
	// from content/helpers-public.php
	add_shortcode(
		'aw_helpers',
		function () {
			return aw_helpers_html();
		}
	);
	// from content/sections.php
	if ( function_exists( 'aw_section_head_archive' ) ) { // stop-list: theme-only, registered only with the theme's section head ) {
		add_shortcode( 'aw_section_head', 'aw_section_head_archive' );
	}
	// from content/sections.php
	add_shortcode(
		'aw_find_help',
		function ( $atts ) {
			aw_use_component_style( 'aw-home' ); // aw-ed-search and the find-help bar, on any page that stores the shortcode.
			$atts   = shortcode_atts( array( 'compact' => false ), $atts );
			$total  = aw_listing_public_count();
			$opts   = '<option value="">All states and UTs</option>';
			$counts = array();
			foreach ( (array) aw_place_states() as $st ) {
				$n = aw_state_count( $st );
				if ( ! $n ) {
					continue; // states and UTs with no listings are left out, so the list and the count match (Phase 11 A2)
				}
				$counts[] = array( $st, $n );
				$opts    .= '<option value="' . esc_attr( $st->slug ) . '">' . esc_html( $st->name ) . '</option>';
			}
			$with = count( $counts );
			$dir  = aw_hub_url( 'aw_listing' );
			$form = '<form class="aw-ed-search" role="search" method="get" action="' . esc_url( $dir ) . '">'
				. '<input type="hidden" name="aw_filter" value="1">'
				. '<label class="screen-reader-text" for="aw-ed-q">Organisation name</label><span class="kit-ico kit-ico--search" aria-hidden="true"></span><input id="aw-ed-q" type="search" name="q" placeholder="Search by name">'
				. '<label class="screen-reader-text" for="aw-ed-state">State or union territory</label><select id="aw-ed-state" name="state">' . $opts . '</select>'
				. '<button type="submit" class="kit-btn">Search</button>';
			if ( wp_validate_boolean( $atts['compact'] ) ) {
				$pills = '';
				foreach ( aw_find_help_top_types( 6 ) as $t ) {
					$pills .= '<li><a class="kit-filter-pill" href="' . esc_url( add_query_arg( 'tag', $t[0], $dir ) ) . '">' . esc_html( $t[1] ) . '</a></li>';
				}
				$shared = aw_dir_search_controls(
					array(
						'prefix'      => 'aw-ed',
						'cls'         => 'aw-findhelp-',
						'show_labels' => false,
						'q_label'     => 'Organisation name',
						'placeholder' => 'Search by name',
						'state_label' => 'State or union territory',
					)
				);
				// One system with the Directory search (aw_dir_search_controls, aw-directory.css): the same field, select and
				// buttons. "Use my location" asks for the location here and opens the Directory's Near me with it (aw.js);
				// without JavaScript it is a link to Near me. Claim is the block's one accent (owner, 14 Nov 2026).
				return '<div class="kit-sec-head"><div><h2 class="wp-block-heading" id="aw-find-h">Find help near you</h2>'
					. '<p><strong>' . esc_html( number_format_i18n( $total ) ) . '</strong> vets, shelters and rescue groups in <strong>' . (int) $with . '</strong> states.</p></div></div>'
					. '<div class="aw-findhelp-bar"><form class="aw-ed-search aw-findhelp-form" role="search" method="get" action="' . esc_url( $dir ) . '">'
					. '<input type="hidden" name="aw_filter" value="1">'
					. $shared['q'] . $shared['state']
					. '<button type="submit" class="kit-btn kit-btn--ico-search aw-findhelp-go">Search</button>'
					. '<a class="kit-btn kit-btn--ghost kit-btn--ico-map-pin aw-findhelp-near" href="' . esc_url( $dir ) . '#near-me">Use my location</a>'
					. '</form><p class="aw-findhelp-status" role="status" aria-live="polite"></p></div>'
					. ( $pills ? '<div class="aw-findhelp-filters"><p class="aw-findhelp-label" id="aw-findhelp-filters-h">Quick filters</p><ul class="aw-findhelp-types" aria-labelledby="aw-findhelp-filters-h">' . $pills . '</ul></div>' : '' )
					. '<div class="aw-findhelp-actions"><a class="kit-btn kit-btn--brand aw-findhelp-claim" href="' . esc_url( home_url( '/claim/' ) ) . '">Claim or update your listing</a>'
					. '<a class="kit-btn kit-btn--secondary aw-findhelp-browse" href="' . esc_url( $dir ) . '#aw-browse-states-h">Browse all states</a></div>';
			}
			usort( $counts, fn( $a, $b ) => $b[1] <=> $a[1] );
			$top = '';
			foreach ( array_slice( $counts, 0, 12 ) as $c ) {
				$top .= '<li><a href="' . esc_url( aw_directory_url( $c[0]->slug ) ) . '"><span>' . esc_html( $c[0]->name ) . '</span>' . kits_count( $c[1] ) . '</a></li>';
			}
			if ( $top ) {
				aw_use_component_style( 'aw-single' ); // aw-browse-states
			}
			return '<p class="has-large-font-size"><strong>' . esc_html( number_format_i18n( $total ) ) . '</strong> organisations in <strong>' . (int) $with . '</strong> states and union territories</p>'
				. $form . '</form>'
				. ( $top ? '<nav class="aw-browse-states" aria-labelledby="aw-top-states-h"><h3 id="aw-top-states-h">States with the most organisations</h3><ul>' . $top . '</ul></nav>'
					. '<p class="kit-more"><a href="' . esc_url( $dir ) . '#aw-browse-states-h">All ' . (int) $with . ' states and union territories</a></p>' : '' );
		}
	);
	// from content/related.php
	if ( function_exists( 'aw_related_groups' ) ) { // stop-list: theme-only, registered only with the theme's related lists ) {
		add_shortcode(
			'aw_related',
			function () {
				$id = get_queried_object_id();
				if ( ! $id || ! is_singular( array_keys( AW_RELATED_COUNT ) ) || 'publish' !== get_post_status( $id ) ) {
					return '';
				}
				$html = '';
				foreach ( aw_related_groups( $id ) as $g ) {
					$html .= aw_related_group_html( $g[0], $g[1], $g[2] );
				}
				return $html;
			}
		);
	}
	// from content/pages.php
	add_shortcode(
		'aw_copy_needed',
		function ( $atts ) {
			if ( ! current_user_can( 'edit_pages' ) ) {
				return '';
			}
			$what = sanitize_text_field( $atts['what'] ?? 'text' );
			return '<p class="aw-copy-needed" style="border:2px dashed currentColor;padding:.75em 1em;opacity:.7">Copy needed: ' . esc_html( $what ) . ' (only editors see this)</p>';
		}
	);
	// from content/pages.php
	add_shortcode(
		'aw_categories_index',
		function () {
			$terms = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'orderby' => 'name' ) );
			if ( ! $terms || is_wp_error( $terms ) ) {
				return '';
			}
			aw_use_component_style( 'aw-hubs' ); // aw-categories-index
			$html = '<ul class="aw-categories-index">';
			foreach ( $terms as $t ) {
				$img  = function_exists( 'kits_category_image_id' ) ? kits_category_image_id( $t ) : 0;
				$html .= '<li><a href="' . esc_url( kits_term_url( $t ) ) . '">'
					. ( $img ? wp_get_attachment_image( $img, 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : '' )
					. '<span class="aw-categories-name">' . esc_html( $t->name ) . '</span>'
					. '<span class="aw-categories-n">' . (int) $t->count . '</span></a></li>';
			}
			return $html . '</ul>';
		}
	);
	// from content/pages.php
	add_shortcode( 'aw_contact_form', 'aw_contact_form' );
	// from content/pages.php
	add_shortcode(
		'aw_categories_list',
		function ( $a ) {
			$terms = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => true, 'orderby' => 'name' ) );
			if ( ! $terms || is_wp_error( $terms ) ) {
				return '';
			}
			if ( 'links' === ( $a['style'] ?? '' ) ) { // plain text links (footer)
				return '<ul class="kit-footer-inline">' . implode( '', array_map( fn( $t ) => '<li><a href="' . esc_url( kits_term_url( $t ) ) . '">' . esc_html( $t->name ) . '</a></li>', $terms ) ) . '</ul>';
			}
			return '<ul class="aw-footer-list">' . implode( '', array_map( fn( $t ) => '<li>' . kits_chip( $t->name, kits_term_url( $t ), 'on-ink' ) . '</li>', $terms ) ) . '</ul>';
		}
	);
	// from content/pages.php
	add_shortcode(
		'aw_search',
		function () {
			$q    = sanitize_text_field( wp_unslash( $_GET['q'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
			aw_use_component_style( 'aw-search' ); // the search form and results
			// The Kits search field (as on the 404 page): one rounded field and the search button.
			$html = '<form class="kit-error-search aw-search-form" role="search" method="get" action="' . esc_url( home_url( '/search/' ) ) . '">'
				. '<label class="screen-reader-text" for="aw-search-q">Search</label><input type="search" id="aw-search-q" name="q" value="' . esc_attr( $q ) . '" placeholder="Search" autocomplete="off">'
				. '<button type="submit" class="kit-btn"><span class="kit-ico kit-ico--search" aria-hidden="true"></span>Search</button></form>';
			if ( '' === $q ) {
				return $html;
			}
			$words  = array_values( array_filter( preg_split( '/\s+/u', $q ), fn( $w ) => mb_strlen( $w ) >= 3 ) );
			$groups = array( 'aw_news' => 'News', 'post' => 'Resources', 'aw_legal' => 'Library', 'aw_opportunity' => 'Opportunities', 'aw_campaign' => 'Campaigns', 'aw_listing' => 'Directory', 'page' => 'Pages' );
			$total  = 0;
			$out    = '';
			$shown  = 0;
			foreach ( $groups as $type => $label ) {
				$per = 'aw_listing' === $type ? 8 : 20;
				$res = new WP_Query( array( 's' => $q, 'post_type' => $type, 'post_status' => 'publish', 'posts_per_page' => $per, 'no_found_rows' => false ) );
				if ( ! $res->found_posts ) {
					continue;
				}
				$total += $res->found_posts;
				$out   .= '<section class="aw-search-group"><h2 class="kit-eyebrow aw-search-head">' . esc_html( $label ) . ' ' . kits_count( $res->found_posts ) . '</h2><ol class="aw-search-results">';
				foreach ( $res->posts as $p ) {
					$out .= '<li>' . ( 'aw_legal' === $p->post_type && function_exists( 'aw_legal_kind_tag' ) && ( $k = aw_legal_kind_tag( $p->ID ) ) ? '<p class="kit-tags">' . $k . '</p>' : '' ) . '<h3 class="aw-search-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . aw_search_mark( get_the_title( $p ), $words ) . '</a></h3>'
						. ( 'aw_listing' !== $p->post_type && function_exists( 'aw_text' ) ? '<p>' . aw_search_mark( aw_text( $p->ID, 26 ), $words ) . '</p>' : '' ) . '</li>';
				}
				$out .= '</ol>';
				if ( $res->found_posts > $per ) {
					$more = 'aw_listing' === $type ? add_query_arg( 'q', rawurlencode( $q ), home_url( '/directory/' ) ) : '';
					$out .= $more ? '<p class="aw-search-more"><a href="' . esc_url( $more ) . '">All ' . esc_html( number_format_i18n( $res->found_posts ) ) . ' in the Directory</a></p>' : '<p class="aw-search-more">Showing the first ' . (int) $per . '. Add a word to narrow the search.</p>';
				}
				$out .= '</section>';
			}
			$html .= '<p class="aw-search-count" role="status">' . esc_html( sprintf( /* translators: %s: number of results. */ _n( '%s result', '%s results', $total, 'kits-by-wugweb' ), number_format_i18n( $total ) ) ) . '</p>' . $out;
			if ( ! $total ) { // empty result: what to do next
				$html .= '<div class="kit-empty"><p>Nothing matched “' . esc_html( $q ) . '”. Try fewer or different words, or go to a section.</p><nav class="kit-error-links" aria-label="Sections"><ul><li><a href="/directory/">Directory</a></li><li><a href="/news/">News</a></li><li><a href="/resources/">Resources</a></li><li><a href="/library/">Library</a></li><li><a href="/opportunities/">Opportunities</a></li></ul></nav></div>';
			}
			return $html;
		}
	);
	// from content/pages.php
	add_shortcode(
		'aw_category_hub',
		function () {
			$term = get_queried_object();
			if ( ! $term || empty( $term->taxonomy ) || 'category' !== $term->taxonomy ) {
				return '';
			}
			$groups = array( 'post' => 'Resources', 'aw_news' => 'News', 'aw_legal' => 'Library', 'aw_campaign' => 'Campaigns' );
			$html   = '';
			$sort   = function_exists( 'aw_active_sort' ) ? aw_active_sort( 'term' ) : 'new'; // the toolbar's Sort: each group's first six in that order
			$by     = array( 'old' => array( 'date' => 'ASC' ), 'az' => array( 'title' => 'ASC' ), 'za' => array( 'title' => 'DESC' ) );
			foreach ( $groups as $type => $label ) {
				$pin   = 'post' === $type ? array_values( array_filter( array_map( 'intval', (array) get_term_meta( $term->term_id, 'aw_pinned', false ) ), fn( $p ) => 'publish' === get_post_status( $p ) && 'post' === get_post_type( $p ) ) ) : array(); // Resources pinned to the category (term meta aw_pinned), first and always shown (owner, 22 Oct 2026)
				$posts = get_posts( array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => 6 - count( $pin ), 'post__not_in' => $pin, 'orderby' => $by[ $sort ] ?? array( 'date' => 'DESC' ), 'tax_query' => array( array( 'taxonomy' => 'category', 'terms' => $term->term_id ) ) ) ); // phpcs:ignore
				$posts = array_merge( array_map( 'get_post', array_slice( $pin, 0, 6 ) ), count( $pin ) < 6 ? $posts : array() );
				if ( ! $posts ) {
					continue;
				}
				$all   = add_query_arg( array( 'category_name' => $term->slug ) + ( isset( $by[ $sort ] ) ? array( 'sort' => $sort ) : array() ), aw_hub_url( $type ) );
				$html .= '<section class="aw-hub-group"><h2>' . esc_html( $label ) . '</h2><ul' . ( 'aw_news' === $type ? ' class="aw-hub-news"' : '' ) . '>';
				foreach ( $posts as $p ) {
					$html .= '<li>' . ( 'aw_news' === $type ? aw_news_meta_row( $p->ID ) : '' ) . ( 'aw_legal' === $type && ( $k = aw_legal_kind_tag( $p->ID ) ) ? '<p class="kit-tags">' . $k . '</p>' : '' ) . '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>'; // news: the same source + date row as the News cards
				}
				$html .= '</ul><p><a href="' . esc_url( $all ) . '">All ' . esc_html( strtolower( $label ) ) . ' in this category</a></p></section>';
			}
			$types = function_exists( 'aw_category_help_types' ) ? aw_category_help_types( $term->term_id ) : array();
			$links = '';
			foreach ( $types as $tid ) {
				$t = get_term( $tid, 'post_tag' );
				if ( $t && ! is_wp_error( $t ) && $t->count ) {
					$links .= '<li><a href="' . esc_url( add_query_arg( 'tag', $t->slug, home_url( '/directory/' ) ) ) . '">' . esc_html( $t->name ) . '</a></li>';
				}
			}
			if ( $links ) {
				$html .= '<section class="aw-hub-group aw-hub-help"><h2>Find help</h2><ul>' . $links . '</ul></section>';
			}
			if ( '' !== $html ) {
				aw_use_component_style( 'aw-lists' ); // aw-hub-group, aw-hub-news, aw-card-meta
			}
			return '<div class="aw-hub">' . $html . '</div>';
		}
	);
	// from content/pages.php
	add_shortcode(
		'aw_elsewhere',
		function () {
			$links = aw_elsewhere_links();
			if ( ! $links ) {
				return '';
			}
			aw_use_component_style( 'aw-contact' ); // aw-elsewhere
			$html = '<section class="aw-elsewhere"><h2>Elsewhere</h2><ul>';
			foreach ( $links as $l ) {
				$icon  = aw_social_icon( $l['url'] );
				$html .= '<li><a class="kit-link-ext" href="' . esc_url( $l['url'] ) . '" target="_blank" rel="noopener noreferrer">' . ( $icon ? kits_icon( $icon ) : '' ) . esc_html( $l['label'] ) . '<span class="screen-reader-text"> (opens in a new tab)</span></a></li>';
			}
			return $html . '</ul></section>';
		}
	);
	},
	5
);
