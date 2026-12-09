<?php
/**
 * Home page. Its sections and their order live in the theme template (templates/front-page.html), each a pattern; the
 * front page's own content is not shown. Its FAQ box still holds the home page's questions (item-faq block, last).
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The FAQ section prints nothing when the home page has too few questions for an FAQ (front page only; the class itself).
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( ! is_front_page() || ! in_array( 'aw-ed-faq', preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) ), true ) || false !== strpos( $html, 'kit-faq' ) ) {
			return $html;
		}
		return '';
	},
	10,
	2
);

// Home sections named by their own H2 (aria-labelledby on the <section>): the core Group block has no such attribute.
// The class alone decides: a shortcode's H2 may only be printed after the blocks are rendered.
const AW_HOME_SECTION_HEADS = array(
	'aw-ed-help' => 'aw-help-h', // Need help now? (pattern help-now, the H2's anchor)
	'aw-ed-find' => 'aw-find-h', // Find help near you: the H2 is printed by [aw_find_help compact="1"] (sections.php)
);
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		$cls = preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) );
		foreach ( AW_HOME_SECTION_HEADS as $class => $h ) {
			if ( in_array( $class, $cls, true ) && ! preg_match( '/^\s*<section\b[^>]*aria-labelledby=/', $html ) ) {
				return (string) preg_replace( '/^(\s*<section\b)/', '$1 aria-labelledby="' . $h . '"', $html, 1 );
			}
		}
		return $html;
	},
	20,
	2
);

// Home: three inner <section>s repeat the name of the section that holds them (People: .kit-people-bento inside the
// "People who make a difference" section; Questions: .kit-faq inside the Questions section; Newsletter: .kit-nl-band-inner
// inside the .kit-nl-band section; each pair labelled by the same H2), so a screen reader announced each region twice
// (coordinator 649, 651; 8 and 9 Dec 2026). The outer section keeps its name; the inner one loses its label and is no
// longer a landmark. Home only: the FAQ, the bento and the newsletter band are the same markup elsewhere. Filters on the
// blocks and on the_content did not hold (9 Dec, read back live): Kits Core's section labelling re-adds a label at each
// nesting level, and the FAQ is appended after the generic render_block filters. So it is done once, on the finished page.
add_action(
	'template_redirect',
	function () {
		if ( ! is_front_page() || is_feed() ) {
			return;
		}
		ob_start(
			function ( $html ) {
				if ( false === strpos( $html, 'aria-labelledby' ) ) {
					return $html;
				}
				$out = preg_replace( '/(<section\b[^>]*\bclass="(?:[^"]*\s)?(?:kit-people-bento|kit-faq|kit-nl-band-inner)(?:\s[^"]*)?"[^>]*?)\s+aria-labelledby="[^"]*"/', '$1', $html );
				$out = preg_replace( '/(<section\b)\s+aria-labelledby="[^"]*"((?:\s[^>]*)?\bclass="(?:[^"]*\s)?(?:kit-people-bento|kit-faq|kit-nl-band-inner)(?:\s[^"]*)?")/', '$1$2', (string) $out ); // the label first, as Kits Core writes it
				return is_string( $out ) ? $out : $html;
			}
		);
	},
	0
);

/* ---------- Hero ---------- */

/** The campaign the home hero shows (the draft lab animal rules, 2026). */
const AW_HOME_CAMPAIGN = 13848;

/**
 * Whether the home hero is the campaign's: whenever it is published, open or closed (no automatic
 * switch when it closes). Its own state is read, never changed.
 */
if ( ! function_exists( 'aw_home_hero_is_campaign' ) ) {
function aw_home_hero_is_campaign() {
	static $on = null;
	if ( null === $on ) {
		$on = function_exists( 'aw_home_open_campaign' ) && aw_home_open_campaign() > 0; // a campaign Active with a live deadline (owner, 6 Dec 2026)
	}
	return $on;
}
}


/**
 * The artwork and colours the earlier home band used ([aw_campaign_band] in the front page's content, which is kept but
 * not shown): art, art_phone, theme. Empty when it is not there.
 *
 * @return array
 */
if ( ! function_exists( 'aw_home_band_atts' ) ) {
function aw_home_band_atts() {
	$content = (string) get_post_field( 'post_content', (int) get_option( 'page_on_front' ) );
	if ( ! preg_match( '/\[aw_campaign_band(\s[^\]]*)\]/', $content, $m ) ) {
		return array();
	}
	$a = shortcode_parse_atts( trim( $m[1] ) );
	return is_array( $a ) ? $a : array();
}
}


/**
 * The words of a campaign's Home hero. Campaign meta first, then the campaign's own title and excerpt; the lab rules
 * campaign (AW_HOME_CAMPAIGN) keeps the wording it has always had until its own meta is set (so it renders exactly as before).
 * Meta keys, on the campaign post, one set for the open state and one with _wait for the state after its close day:
 *   aw_campaign_hero_pill, _title, _line (the keyline in the wait state), _btn1, _btn1_anchor (e.g. #send), _btn2, _btn2_anchor,
 *   and aw_campaign_hero_steps_wait: JSON list of {date|current|word, html}, the wait timeline.
 * A campaign with no close date has no wait state and no date furniture at all (owner, 6 Dec 2026).
 *
 * @param int $id Campaign post ID.
 * @return array<string,mixed>
 */
if ( ! function_exists( 'aw_home_hero_words' ) ) {
function aw_home_hero_words( $id ) {
	$lab = array(
		'pill'         => 'Draft rules G.S.R. 864(E) · objections closed 5 Nov 2026',
		'title'        => 'Object to the draft lab animal rules',
		'line'         => 'Labs could approve most animal experiments themselves. Objections closed on 5 Nov; the final rules are not out yet.',
		'btn1'         => 'Send your objection',
		'btn1_anchor'  => '#send',
		'btn2'         => 'Read what the rules say',
		'btn2_anchor'  => '#rules',
		'pill_wait'    => 'Decision awaited · letters still going in',
		'title_wait'   => 'Labs could soon approve their own animal experiments.',
		'line_wait'    => 'Draft lab animal rules 2026, G.S.R. 864(E), often called the animal testing bill',
		'btn1_wait'    => 'See what happens next',
		'btn1_anchor_wait' => '',
		'steps_wait'   => array(
			array( 'date' => '2026-10-06', 'html' => 'Draft published in the Gazette' ),
			array( 'date' => '2026-11-05', 'html' => 'Objection window closed' ),
			array( 'current' => true, 'word' => 'Now', 'html' => 'The Centre considers the objections' ),
			array( 'word' => 'No date set', 'html' => 'Final rules in the Gazette' ),
		),
	);
	$base = ( (int) $id === AW_HOME_CAMPAIGN ) ? $lab : array(
		'pill' => '', 'title' => get_the_title( $id ), 'line' => has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : '',
		'btn1' => 'Take part', 'btn1_anchor' => '', 'btn2' => '', 'btn2_anchor' => '',
	);
	$out = $base;
	foreach ( array( 'pill', 'title', 'line', 'btn1', 'btn1_anchor', 'btn2', 'btn2_anchor' ) as $k ) {
		foreach ( array( '', '_wait' ) as $w ) {
			$m = trim( (string) get_post_meta( $id, 'aw_campaign_hero_' . $k . $w, true ) );
			if ( '' !== $m ) {
				$out[ $k . $w ] = $m;
			}
		}
	}
	$steps = json_decode( (string) get_post_meta( $id, 'aw_campaign_hero_steps_wait', true ), true );
	if ( is_array( $steps ) && $steps ) {
		$out['steps_wait'] = $steps;
	}
	// The wait state falls back to the open state, field by field.
	foreach ( array( 'pill', 'title', 'line', 'btn1', 'btn1_anchor', 'btn2', 'btn2_anchor' ) as $k ) {
		if ( ! isset( $out[ $k . '_wait' ] ) ) {
			$out[ $k . '_wait' ] = $out[ $k ];
		}
	}
	return $out;
}
}


/**
 * The Home default hero (S1, owner, 6 Dec 2026): pattern home-hero-default, with the live count of vets, shelters and rescue groups
 * and the states they are in, and the ribbon: the featured campaign (aw_home_campaigns, lg) in one line with its state dot. No
 * countdown, no timeline, no dates. The two tel: links are plain links, so the site-wide click handler (kits-core analytics.js)
 * fires call_click for them as it does for S2's cards. The Hero pattern (animal-writes/hero) is kept but is no longer the default.
 *
 * @return string
 */
if ( ! function_exists( 'aw_home_default_hero' ) ) {
function aw_home_default_hero() {
	aw_use_component_style( 'aw-home' );
	$total  = function_exists( 'aw_listing_public_count' ) ? (int) aw_listing_public_count() : 0;
	$states = 0;
	foreach ( function_exists( 'aw_place_states' ) ? (array) aw_place_states() : array() as $st ) {
		$states += ( function_exists( 'aw_state_count' ) ? aw_state_count( $st ) : aw_place_count( $st ) ) > 0 ? 1 : 0;
	}
	$html = do_blocks( '<!-- wp:pattern {"slug":"animal-writes/home-hero-default"} /-->' );
	$html = $total && $states ? str_replace( array( '{{count}}', '{{states}}' ), array( number_format_i18n( $total ), number_format_i18n( $states ) ), $html )
		: str_replace( '{{count}} vets, shelters and rescue groups across {{states}} states, and the law in plain words.', 'Helplines, vets and rescue groups near you, and the law in plain words.', $html );
	$c      = aw_home_campaigns()['lg'];
	$ribbon = '';
	if ( $c ) {
		$theme = preg_match( '/\baw-camp--([a-z0-9-]+)/', (string) get_post_field( 'post_content', $c ), $tm ) ? sanitize_html_class( $tm[1] ) : '';
		if ( '' !== $theme ) {
			wp_enqueue_style( 'aw-camp-tokens', kits_site_uri( 'campaign/css/aw-camp-tokens.css' ), array(), (string) filemtime( kits_site_path( 'campaign/css/aw-camp-tokens.css' ) ) );
		}
		$name   = trim( (string) get_post_meta( $c, 'aw_campaign_card_title', true ) );
		$name   = '' !== $name ? $name : get_the_title( $c );
		$line   = trim( (string) get_post_meta( $c, 'aw_campaign_ribbon', true ) );
		$ribbon = '<a class="aw-hero-ribbon' . ( '' !== $theme ? ' aw-camp aw-camp--' . $theme : '' ) . '" data-track="home_campaign_click" href="' . esc_url( get_permalink( $c ) ) . '"><span class="aw-hero-ribbon-dot" aria-hidden="true"></span><span class="aw-hero-ribbon-text"><strong>' . esc_html( $name ) . '</strong>' . ( '' !== $line ? ' — ' . esc_html( $line ) : '' ) . '</span><span class="aw-hero-ribbon-arrow" aria-hidden="true">→</span></a>';
	}
	return '' !== $ribbon ? str_replace( '{{ribbon}}', $ribbon, $html ) : preg_replace( '~<p class="aw-hero-ribbon-row">\{\{ribbon\}\}</p>~', '', $html );
}
}


/**
 * Home: hero block (animal-writes/home-hero). The campaign's hero: the campaign band's design, the page's H1, the countdown
 * and the buttons. The campaign is the block's "campaign" attribute (a campaign's slug), else the Home campaign
 * (AW_HOME_CAMPAIGN) while it is published, open or closed (no automatic switch when it closes). Its colours come from its
 * own aw-camp--{name} tokens. Date furniture (the countdown, the opened / last-day range, the wait timeline) only when the
 * campaign has a close date. If no campaign applies, the Hero pattern (animal-writes/hero). The page cache keeps the hero at
 * most until the next midnight in India, so the day count moves (aw_camp_cache_until, campaign-tools.php).
 *
 * @param array $a Block attributes: campaign (slug).
 * @return string
 */
if ( ! function_exists( 'aw_block_home_hero' ) ) {
function aw_block_home_hero( $a = array() ) {
	$slug = sanitize_title( (string) ( $a['campaign'] ?? '' ) );
	$pick = '' !== $slug ? get_page_by_path( $slug, OBJECT, 'aw_campaign' ) : null;
	if ( $pick && 'publish' === $pick->post_status ) {
		$id = (int) $pick->ID;
	} elseif ( aw_home_hero_is_campaign() ) {
		$id = aw_home_open_campaign();
	} else {
		return aw_home_default_hero();
	}
	$home  = AW_HOME_CAMPAIGN === $id;
	aw_use_component_style( 'aw-camp-band-aw' ); // the band's Animal Writes overrides
	$url   = (string) get_permalink( $id );
	$band  = $home ? aw_home_band_atts() : array();
	$theme = (string) ( $band['theme'] ?? '' );
	if ( '' === $theme && $home ) {
		$theme = 'lab-rules';
	}
	if ( '' === $theme && preg_match( '/\baw-camp--([a-z0-9-]+)/', (string) get_post_field( 'post_content', $id ), $tm ) ) {
		$theme = $tm[1]; // the campaign's own tokens, as the campaign card reads them
	}
	$theme = sanitize_html_class( $theme );
	if ( ! $home ) { // the Home campaign's tokens and band rules are inlined (campaign-tools.php); another campaign's are linked here
		$u = fn( $f ) => kits_site_uri( 'campaign/css/' . $f );
		$v = fn( $f ) => (string) filemtime( kits_site_path( 'campaign/css/' . $f ) );
		wp_enqueue_style( 'aw-camp-tokens', $u( 'aw-camp-tokens.css' ), array(), $v( 'aw-camp-tokens.css' ) );
		wp_enqueue_style( 'aw-camp-band', $u( 'aw-camp-band.css' ), array( 'aw-camp-tokens' ), $v( 'aw-camp-band.css' ) );
	}
	$day   = (string) get_post_meta( $id, 'aw_campaign_close', true );
	$day   = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $day ) ? $day : '';
	$open  = aw_camp_open_ts( $id );
	$w     = aw_home_hero_words( $id );
	aw_camp_cache_until( $id );

	// The band's own artwork only (no featured image: it is not drawn for the band). The phone picture only when it is an image with sizes.
	$art = (int) ( $band['art'] ?? 0 );
	$pic = '';
	if ( $art && wp_attachment_is_image( $art ) ) {
		$phone  = (int) ( $band['art_phone'] ?? 0 );
		$srcset = $phone && wp_attachment_is_image( $phone ) ? (string) wp_get_attachment_image_srcset( $phone, 'full' ) : '';
		$meta   = $srcset ? wp_get_attachment_metadata( $phone ) : array();
		$pic    = '<picture class="aw-camp-band-art">'
			. ( $srcset ? '<source media="(max-width: 767px)" srcset="' . esc_attr( $srcset ) . '" sizes="100vw" width="' . (int) ( $meta['width'] ?? 0 ) . '" height="' . (int) ( $meta['height'] ?? 0 ) . '">' : '' )
			. wp_get_attachment_image( $art, 'full', false, array( 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) )
			. '</picture>';
	}

	$data = ' data-campaign-slug="' . esc_attr( (string) get_post_field( 'post_name', $id ) ) . '" data-campaign-title="' . esc_attr( get_the_title( $id ) ) . '"'; // campaign_action promo_click (aw-analytics.js)
	$wait = $day && current_time( 'Y-m-d' ) > $day; // after the close day: the campaign page's wait wording (owner's yes, 13 Nov 2026)
	$s    = $wait ? '_wait' : '';
	$out  = '<section class="alignfull aw-camp aw-camp-band aw-ed-hero aw-ed-hero--campaign' . ( $wait ? ' aw-ed-hero--wait' : '' ) . ( $pic ? ' has-art' : '' ) . ( $theme ? ' aw-camp--' . $theme : '' ) . '" aria-labelledby="aw-hero-t"' . $data . '><div class="aw-camp-band-inner"><div class="aw-camp-band-text">';
	if ( $wait ) {
		// The wait (owner, 13 Nov 2026: the approved Lab page mockup): status chip, the title, the keyphrase line and where
		// things stand in dated steps, in place of the countdown and the opened / last day dates.
		$out .= '' !== $w['pill_wait'] ? '<p class="aw-camp-band-pill aw-ed-hero-chip">' . esc_html( $w['pill_wait'] ) . '</p>' : '';
		$out .= '<h1 id="aw-hero-t" class="aw-camp-band-title">' . esc_html( $w['title_wait'] ) . '</h1>';
		$out .= '' !== $w['line_wait'] ? '<p class="aw-ed-hero-keyline">' . esc_html( $w['line_wait'] ) . '</p>' : '';
		// The steps as milestones on the one timeline calendar (kits_timeline, kits-core): states from the dates.
		$steps = isset( $w['steps_wait'] ) ? $w['steps_wait'] : array();
		foreach ( $steps as $i => $st ) {
			$steps[ $i ]['html'] = wp_kses_post( (string) ( $st['html'] ?? '' ) );
		}
		$out  .= $steps && function_exists( 'kits_timeline' ) ? kits_timeline( $steps, array( 'class' => 'aw-ed-hero-steps' ) ) : '';
	} else {
		$out .= '' !== $w['pill'] ? '<p class="aw-camp-band-pill">' . esc_html( $w['pill'] ) . '</p>' : '';
		$out .= '<h1 id="aw-hero-t" class="aw-camp-band-title">' . esc_html( $w['title'] ) . '</h1>';
		$out .= '' !== $w['line'] ? '<p>' . esc_html( $w['line'] ) . '</p>' : '';
		$out .= $day ? do_shortcode( '[aw_countdown date="' . $day . '" label="Last day" past_label="Last day was"]' ) : ''; // $day is Y-m-d (checked above); no close date, no timer
		if ( $open && $day ) {
			$out .= '<p class="aw-camp-band-range kit-meta-row"><span class="kit-meta-item">Opened ' . kits_date( $open ) . '</span><span class="kit-meta-item">Last day ' . kits_date( $day ) . '</span></p>'; // kits_date() escapes
		}
	}
	$btn1 = '<a class="wp-element-button" data-track="home_campaign_click" href="' . esc_url( $url . $w[ 'btn1_anchor' . $s ] ) . '">' . esc_html( $w[ 'btn1' . $s ] ) . '</a>';
	$btn2 = '' !== $w[ 'btn2' . $s ] ? ' <a class="wp-element-button aw-camp-band-ghost" data-track="home_campaign_click" href="' . esc_url( $url . $w[ 'btn2_anchor' . $s ] ) . '">' . esc_html( $w[ 'btn2' . $s ] ) . '</a>' : '';
	$out .= '<p class="aw-camp-band-actions">' . $btn1 . $btn2 . '</p>';
	$out .= '<p class="aw-ed-hero-help">Need help for an animal now? <a href="#need-help">Find help near you</a></p>';
	// The artwork after the text, as in the band: placed first it moved down after the first paint (layout shift).
	return $out . '</div></div>' . $pic . '</section>';
}
}


add_filter(
	'aw_hub_blocks',
	function ( $blocks ) {
		$blocks['home-hero'] = array( 'Home: hero', 'aw_block_home_hero', array( 'campaign' => array( 'type' => 'string', 'default' => '' ) ) ); // campaign: a campaign's slug; empty = the Home campaign
		return $blocks;
	}
);

/**
 * Home: the lab rules campaign card (md), for a Home row when another campaign takes the hero. The campaign's own
 * colours (maroon, white type), its stamp-and-papers photograph, "Decision awaited", the short card title, the summary,
 * What happens next and Get the decision first (owner, 13 Nov 2026: every campaign in four sizes). Empty when the
 * campaign is not published.
 *
 * @return string
 */
if ( ! function_exists( 'aw_block_home_lab' ) ) {
function aw_block_home_lab() {
	$id = AW_HOME_CAMPAIGN;
	if ( 'publish' !== get_post_status( $id ) ) {
		return '';
	}
	aw_use_component_style( 'aw-camp-band-aw' ); // aw-lab-card
	$url   = (string) get_permalink( $id );
	$title = trim( (string) get_post_meta( $id, 'aw_campaign_card_title', true ) );
	$title = '' !== $title ? $title : get_the_title( $id );
	$img   = wp_get_attachment_image( 24153, 'large', false, array( 'class' => 'aw-content-bg', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ); // stamp and circled papers
	$out   = '<section class="aw-content aw-lab-card" aria-labelledby="aw-lab-t">' . $img . '<div class="aw-content-body">';
	$out  .= '<p class="aw-lab-card-chip">Decision awaited</p>';
	$out  .= '<h2 id="aw-lab-t">' . esc_html( $title ) . '</h2>';
	$out  .= has_excerpt( $id ) ? '<p class="aw-lab-card-line">' . esc_html( wp_strip_all_tags( get_the_excerpt( $id ) ) ) . '</p>' : '';
	$out  .= '<p class="aw-content-actions"><a class="kit-btn kit-btn--brand" href="' . esc_url( $url . '#context' ) . '">What happens next</a><a class="kit-btn kit-btn--secondary" href="' . esc_url( $url . '#newsletter' ) . '">Get the decision first</a></p>';
	return $out . '</div></section>';
}
}


add_filter(
	'aw_hub_blocks',
	function ( $blocks ) {
		$blocks['home-lab'] = array( 'Home: lab rules campaign card', 'aw_block_home_lab', array() );
		return $blocks;
	}
);

/* ---------- AW Content ---------- */

/** Photograph for the AW Content card: the community dogs letter drive (aw1-im3), not used elsewhere on Home. */
const AW_CONTENT_PHOTO = 19;

/**
 * The markup of a synced pattern (wp_block) with a stable slug, rendered. '' when the block is missing or not published:
 * the caller then prints its own markup. Dynamic parts are tokens in the block (for example {{IMG}}), filled by the caller.
 *
 * @param string $slug Stable block slug.
 * @return string
 */
function aw_block_template( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, 'wp_block' );
	return ( $post && 'publish' === $post->post_status ) ? trim( do_blocks( $post->post_content ) ) : '';
}

/**
 * Home: AW Content block (pattern animal-writes/aw-content). A dark card over a photograph that fades to ink behind the
 * text: H2, the four parts of the site (the one line, split at its dots), two buttons (no destination yet, #) and the
 * trust line, whose count is the live organisation count to the nearest hundred.
 *
 * @return string
 */
if ( ! function_exists( 'aw_block_home_content' ) ) {
function aw_block_home_content() {
	aw_use_component_style( 'aw-home' ); // The block can sit on any page.
	$n    = function_exists( 'aw_listing_public_count' ) ? aw_listing_public_count() : 0;
	$n    = $n >= 100 ? number_format_i18n( round( $n / 100 ) * 100 ) . '+' : ( $n ? number_format_i18n( $n ) : '' ); // 6,796 shows 6,800+
	$img  = wp_attachment_is_image( AW_CONTENT_PHOTO ) ? wp_get_attachment_image( AW_CONTENT_PHOTO, 'full', false, array( 'class' => 'aw-content-bg', 'alt' => '', 'sizes' => '1280px', 'loading' => 'lazy', 'decoding' => 'async' ) ) : ''; // a wide strip covering a tall card: always the full file
	$tpl = aw_block_template( 'aw-home-content' ); // native blocks (batch 4 item 2); the markup below is the fallback
	if ( '' !== $tpl ) {
		// The one dynamic slot: the listing count goes in front of the trust line.
		$prefix = $n ? esc_html( $n ) . ' organisations · ' : '';
		return preg_replace_callback( '/(<p class="aw-content-trust[^"]*">)/', static function ( $m ) use ( $prefix ) { return $m[1] . $prefix; }, $tpl, 1 );
	}
	$item = fn( $ico, $label ) => '<li><span class="aw-content-ico" aria-hidden="true"><span class="kit-ico kit-ico--' . $ico . '"></span></span>' . $label . '</li>';

	$out  = '<section class="aw-content kit-dark" aria-labelledby="aw-content-t">' . $img . '<div class="aw-content-body">';
	$out .= '<h2 id="aw-content-t">Animal welfare information and help across India</h2>';
	$out .= '<ul class="aw-content-list">' . $item( 'directory', 'Directory of organisations &amp; vets' ) . $item( 'knowledge', 'Practical guides' ) . $item( 'legal', 'Laws &amp; news' ) . $item( 'megaphone', 'Ways to act' ) . '</ul>';
	$out .= '<p class="aw-content-actions"><a class="kit-btn kit-btn--brand kit-btn--ico-map-pin" href="#">Find help near you</a><a class="kit-btn kit-btn--secondary" href="#">Claim or update your organisation</a></p>';
	$out .= '<p class="aw-content-trust">' . ( $n ? esc_html( $n ) . ' organisations · ' : '' ) . 'Free to search and claim · Source-linked</p>';
	return $out . '</div></section>';
}
}


add_filter(
	'aw_hub_blocks',
	function ( $blocks ) {
		$blocks['home-content'] = array( 'Home: AW Content', 'aw_block_home_content', array() );
		return $blocks;
	}
);

/* ---------- Supreme Court campaign card ---------- */

/** The Supreme Court stray dogs case campaign. */
const AW_HOME_SC_CAMPAIGN = 23225;

/**
 * Home: the Supreme Court campaign card (the campaign hero in small: cream, plum, the campaign's portrait photograph behind the text). The text is
 * the campaign hero's own: case number, title, summary, the countdown to its close date and its two buttons. Empty when
 * the campaign is not published.
 *
 * @return string
 */
if ( ! function_exists( 'aw_block_home_sc' ) ) {
function aw_block_home_sc() {
	$id = AW_HOME_SC_CAMPAIGN;
	if ( 'publish' !== get_post_status( $id ) ) {
		return '';
	}
	aw_use_component_style( 'aw-sc-card' ); // aw-sc
	$url = (string) get_permalink( $id );
	$day = (string) get_post_meta( $id, 'aw_campaign_close', true );
	$day = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $day ) ? $day : '';
	if ( function_exists( 'aw_camp_cache_until' ) ) {
		aw_camp_cache_until( $id ); // the day count moves at midnight in India
	}
	// The campaign's portrait photograph (the one its hero shows on phones): the card's background at every width.
	$img  = '<img class="aw-content-bg" src="' . esc_url( aw_theme_file_uri( 'assets/img/campaigns/supreme-court-stray-dog-phone.webp' ) ) . '" width="1122" height="1402" alt="' . esc_attr__( 'A tan street dog resting on a brick wall at sunrise, with the Supreme Court dome behind it', 'kits-by-wugweb' ) . '" loading="lazy" decoding="async">';
	$pre  = function_exists( 'aw_camp_shown_state' ) && 'pre' === aw_camp_shown_state( $id ); // Pre: no countdown to close, no action button (Content Standard E)
	$past = function_exists( 'aw_camp_close_ts' ) && aw_camp_close_ts( $id ) && time() >= aw_camp_close_ts( $id ); // past its last day: no countdown, no date in the heading
	$cd   = $day && ! $pre && ! $past ? do_shortcode( '[aw_countdown date="' . $day . '" label="Compliance reports due"]' ) : ''; // $day is Y-m-d (checked above)
	$cd   = preg_replace( '#\s*<span class="aw-cd-when">[^<]*</span>#', '', $cd ); // the day count only: the heading gives the date
	// Card text: campaign meta (fields on the campaign edit screen), with the owner's text as the fallback. No dates in the text;
	// the date and the countdown come from aw_campaign_close only (see $cd above).
	$sc_meta = static function ( $key, $default ) use ( $id ) {
		$v = trim( (string) get_post_meta( $id, $key, true ) );
		return '' !== $v ? $v : $default;
	};
	$sc_case   = $sc_meta( 'aw_campaign_sc_case', 'SMWP (C) 5/2025' );
	$sc_h_open = $sc_meta( 'aw_campaign_sc_heading_open', 'First reports are due' );
	$sc_h_past = $sc_meta( 'aw_campaign_sc_heading_past', 'Supreme Court stray dogs case: where it stands' );
	$sc_line   = $sc_meta( 'aw_campaign_sc_line', 'Every High Court must tell the Supreme Court what its state has done about stray dogs.' );
	$out  = '<section class="aw-content aw-sc" aria-labelledby="aw-sc-t">' . $img . '<div class="aw-content-body">';
	$out .= '<p class="aw-sc-status">' . esc_html( $sc_case ) . '</p>';
	$out .= '<h2 id="aw-sc-t">' . esc_html( $past ? $sc_h_past : $sc_h_open ) . '</h2>';
	$out .= '<p class="aw-sc-line">' . esc_html( $sc_line ) . '</p>';
	$out .= $cd ? '<div class="aw-sc-poster">' . $cd . '</div>' : '';
	$out .= $pre ? '' : '<p class="aw-content-actions"><a class="kit-btn kit-btn--brand" href="' . esc_url( $url . '#tracker' ) . '">Check your state</a></p>'; // one button (owner, 2 Nov 2026)
	return $out . '</div></section>';
}
}


add_filter(
	'aw_hub_blocks',
	function ( $blocks ) {
		$blocks['home-sc'] = array( 'Home: Supreme Court campaign', 'aw_block_home_sc', array() );
		return $blocks;
	}
);

/* ---------- Guides and From the Library ---------- */

/** Query Loop IDs of the home sections that pick their items (patterns learn.php and animal-law.php). */
const AW_HOME_GUIDES_QUERY  = 44;
const AW_HOME_LIBRARY_QUERY = 43;

/** Library types that can lead the home Library section: the law itself and what the courts ordered. */
const AW_HOME_LIBRARY_LEAD = array( 'act', 'rule', 'order', 'judgment' );

/**
 * Whether a guide is a state "report cruelty" guide: /resources/animal-cruelty-complaint-{state}/, {state} one of the
 * site's state slugs (places.php).
 *
 * @param int $id Post ID.
 * @return bool
 */
if ( ! function_exists( 'aw_home_is_state_guide' ) ) {
function aw_home_is_state_guide( $id ) {
	static $re = null;
	if ( null === $re ) {
		$slugs = array();
		foreach ( function_exists( 'aw_place_states' ) ? aw_place_states() : array() as $st ) { // a state's slug ("chandigarh-ut" too, as "chandigarh") and its name
			$slugs[] = preg_replace( '/-ut$/', '', (string) $st->slug );
			$slugs[] = sanitize_title( (string) $st->name );
		}
		$slugs = array_unique( array_filter( $slugs ) );
		$re    = $slugs ? '/^animal-cruelty-complaint-(' . implode( '|', array_map( fn( $s ) => preg_quote( (string) $s, '/' ), $slugs ) ) . ')$/' : '';
	}
	return $re && preg_match( $re, (string) get_post_field( 'post_name', $id ) );
}
}


/**
 * Guides on Home: the newest guides, as many as the Query Loop asks for (four: two rows of two from 1200; three show
 * below 1200), with at most one state "report cruelty" guide, so one kind does not fill the row. When the first
 * candidates do not give enough, more are read (up to 48 in all).
 *
 * @param array $q The Query Loop's query vars.
 * @return int[]
 */
if ( ! function_exists( 'aw_home_guide_ids' ) ) {
function aw_home_guide_ids( $q ) {
	$out   = array();
	$state = false;
	$want  = max( 1, (int) ( $q['posts_per_page'] ?? 3 ) );
	for ( $page = 1; $page <= 4 && count( $out ) < $want; $page++ ) {
		$ids = array_map( 'intval', get_posts( array_merge( $q, array( 'posts_per_page' => 12, 'paged' => 1, 'offset' => ( $page - 1 ) * 12, 'fields' => 'ids', 'no_found_rows' => true ) ) ) );
		if ( ! $ids ) {
			break;
		}
		_prime_post_caches( $ids, true, false );
		foreach ( $ids as $id ) {
			$is_state = aw_home_is_state_guide( $id );
			if ( $is_state && $state ) {
				continue;
			}
			$state = $state || $is_state;
			$out[] = $id;
			if ( $want === count( $out ) ) {
				break;
			}
		}
		if ( count( $ids ) < 12 ) {
			break;
		}
	}
	return $out;
}
}


/**
 * From the Library on Home: the newest Act, rule, order or judgment leads, then the newest other items (the list's
 * size less one), an official release after the rest (newest first otherwise).
 *
 * @param array $q The Query Loop's query vars.
 * @return int[]
 */
if ( ! function_exists( 'aw_home_library_ids' ) ) {
function aw_home_library_ids( $q ) {
	$ids = array_map( 'intval', get_posts( array_merge( $q, array( 'posts_per_page' => 20, 'paged' => 1, 'offset' => 0, 'fields' => 'ids', 'no_found_rows' => true ) ) ) );
	if ( ! $ids ) {
		return array();
	}
	_prime_post_caches( $ids, true, false );
	$kind = fn( $id ) => function_exists( 'aw_legal_kinds' ) ? wp_list_pluck( aw_legal_kinds( $id ), 'slug' ) : array();
	$lead = 0;
	foreach ( $ids as $id ) {
		if ( array_intersect( $kind( $id ), AW_HOME_LIBRARY_LEAD ) ) {
			$lead = $id;
			break;
		}
	}
	$lead = $lead ? $lead : $ids[0];
	$rest = array_slice( array_values( array_diff( $ids, array( $lead ) ) ), 0, max( 0, (int) ( $q['posts_per_page'] ?? 4 ) - 1 ) );
	// Official releases last; stable on every PHP version (usort is stable only from PHP 8): the list index breaks ties.
	$keyed = array();
	foreach ( $rest as $i => $id ) {
		$keyed[] = array( (int) in_array( 'official-release', $kind( $id ), true ), $i, $id );
	}
	sort( $keyed );
	return array_merge( array( $lead ), array_column( $keyed, 2 ) );
}
}


add_filter(
	'query_loop_block_query_vars',
	function ( $q, $block ) {
		$qid = (int) ( $block->context['queryId'] ?? 0 );
		if ( ! is_front_page() || ! in_array( $qid, array( AW_HOME_GUIDES_QUERY, AW_HOME_LIBRARY_QUERY ), true ) ) {
			return $q;
		}
		$ids = AW_HOME_GUIDES_QUERY === $qid ? aw_home_guide_ids( $q ) : aw_home_library_ids( $q );
		if ( $ids ) {
			$q['post__in']       = $ids;
			$q['orderby']        = 'post__in';
			$q['posts_per_page'] = count( $ids );
			$q['offset']         = 0;
		}
		return $q;
	},
	20,
	2
);

// Latest (pattern latest, S6): a thumbnail whose Media Library entry has no alt text takes the post's title (owner, 6 Dec 2026).
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance ) {
		if ( ! is_front_page() || ! in_array( (int) ( $instance->context['queryId'] ?? 0 ), array( 41, AW_HOME_GUIDES_QUERY, AW_HOME_LIBRARY_QUERY ), true ) ) {
			return $html;
		}
		$id = (int) ( $instance->context['postId'] ?? 0 );
		return $id ? (string) preg_replace( '/\balt=""/', 'alt="' . esc_attr( wp_strip_all_tags( get_the_title( $id ) ) ) . '"', (string) $html, 1 ) : $html;
	},
	10,
	3
);

// Block templates run shortcodes before patterns are expanded, so a Shortcode block inside a home pattern (Find help near
// you) would print as text. Run it when the block renders.
add_filter(
	'render_block_core/shortcode',
	function ( $html ) {
		return is_front_page() ? do_shortcode( shortcode_unautop( $html ) ) : $html;
	}
);

// Home: the story band is the Community dogs campaign's Home hero (owner, 13 Nov 2026), drawn as the campaign page's hero
// (campaign-record.css: ink on the campaign orange, the photo a perforated stamp). Its four photographs are replaced, on
// Home only, by the campaign's own photograph (its featured image, the campaign page's stamp), with its srcset and alt.
// The stored pattern is not changed; the Campaigns page keeps the four.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( ! is_front_page() || ! in_array( 'aw-ed-story-photos', preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
			return $html;
		}
		$camp = get_page_by_path( 'india-writes-for-its-community-dogs', OBJECT, 'aw_campaign' );
		$pic  = $camp ? (int) get_post_thumbnail_id( $camp ) : 0;
		if ( ! $pic || ! wp_attachment_is_image( $pic ) ) {
			return $html;
		}
		$img = wp_get_attachment_image( $pic, 'medium_large', false, array( 'sizes' => '(min-width: 1200px) 320px, (min-width: 768px) 280px, 1px', 'loading' => 'lazy', 'decoding' => 'async' ) );
		return '<div class="wp-block-group aw-ed-story-photos"><figure class="wp-block-image aw-ed-story-stamp">' . $img . '</figure></div>';
	},
	10,
	2
);

// The story band's timeline (aw-ed-story-dates): the one timeline calendar (owner, 13 Nov 2026). Each dated step
// (its first paragraph, <strong>1 Nov 2025</strong>) shows its calendar page in its state (kits_milestone_state,
// Asia/Kolkata, or the step's data-state); is-key stays from the pattern. The words of each step stay.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( ! function_exists( 'kits_datecard' ) || ! in_array( 'aw-ed-story-dates', preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
			return $html;
		}
		$today = kits_timeline_today();
		$html  = (string) preg_replace( '#class="wp-block-group aw-ed-story-dates\b#', 'class="wp-block-group aw-ed-story-dates kit-dateline', (string) $html, 1 ); // a timeline (kit-primitives.css)
		return (string) preg_replace_callback(
			'#<div class="wp-block-group((?: [^"]*)?)"([^>]*)>(\s*)<p(?: class="[^"]*")?>\s*<strong>(.*?)</strong>\s*</p>#s',
			function ( $m ) use ( $today ) {
				$ts = strtotime( trim( wp_strip_all_tags( $m[4] ) ) . ' 12:00' );
				if ( ! $ts ) {
					return $m[0];
				}
				$ms    = array_merge( aw_timeline_li_fields( 'class="' . trim( $m[1] ) . '"' . $m[2] ), array( 'date' => gmdate( 'Y-m-d', $ts ) ) );
				$state = kits_milestone_state( $ms, $today );
				$card  = kits_datecard( $ms, '', $state );
				return $card ? '<div class="wp-block-group' . $m[1] . '" data-state="' . esc_attr( $state ) . '"' . ( in_array( $state, array( 'present', 'ongoing' ), true ) ? ' aria-current="step"' : '' ) . (string) preg_replace( '#\s*\bdata-state="[^"]*"#', '', $m[2] ) . '>' . $m[3] . '<p class="aw-ed-story-when">' . $card . '</p>' : $m[0];
			},
			(string) $html
		);
	},
	20,
	2
);

// The story band's photograph (pattern aw1-story, a core Cover) is printed with one 1536px file and no srcset, so phones
// downloaded 376 KB where the 768px copy is 116 KB. Give its img the attachment's srcset (the browser picks the size; the
// band is full width, so the default 100vw applies). Front end only; the stored pattern is not changed.
add_filter(
	'render_block_core/cover',
	function ( $html, $block ) {
		$id = (int) ( $block['attrs']['id'] ?? 0 );
		if ( ! $id || ! in_array( 'aw-ed-story', preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ) ), true ) || false !== strpos( $html, ' srcset=' ) ) {
			return $html;
		}
		$srcset = (string) wp_get_attachment_image_srcset( $id, 'full' );
		if ( '' === $srcset ) {
			return $html;
		}
		return (string) preg_replace( '/<img\b(?=[^>]*\bwp-image-' . $id . '\b)/', '<img srcset="' . esc_attr( $srcset ) . '"', $html, 1 );
	},
	10,
	2
);
