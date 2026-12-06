<?php
/**
 * The item page (owner, 20 Oct 2026): one structure for News, Library (sourced and our own documents), Resources
 * (research and guides) and Opportunities, from one template (single.html); Directory listings use rows 1–4.
 *
 *   1 Breadcrumb   rankweb/breadcrumbs        Home › Section › primary category (the BreadcrumbList is the same trail)
 *   2 Title        core/post-title (H1)
 *   3 Meta row     animal-writes/item-meta    one date, Sponsored, type, place, deadline, status, categories
 *   4 Image        core/post-featured-image
 *   5 Content      core/post-excerpt (summary) + core/post-content (document, findings, guide, description) + Apply;
 *                  FAQ moved last. Ads (Advanced Ads, nothing when it is off): "Content" placements after paragraphs
 *                  3 and 9 (article-incontent-1/2) and the "After Content" placement at its end (article-end)
 *   6 Sources      animal-writes/item-sources publisher / issuer / study / "By Animal Writes", the original, notes,
 *                  Editorial policy and Report a mistake
 *   7 Tags         animal-writes/item-tags    labels that are not the type (no categories)
 *   8 Share        animal-writes/item-share   share.php's one-row bar
 *   9 (ad)         none of its own: the end ad is in row 5
 *  10 More         animal-writes/item-more    at most 2 groups of 3 cards (4:3 picture, type, date, title, one line)
 *
 * Rows print nothing when they have nothing. The blocks are registered with the others (hub-blocks.php), so the Site
 * Editor shows and arranges them. docs/item-template.md describes each one.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Item types that use the one item template. */
const AW_ITEM_TYPES = array( 'aw_news', 'aw_legal', 'post', 'aw_opportunity' );

/**
 * An item's primary category: the one chosen in Rank Math, else its first category.
 *
 * @param int $id Post ID.
 * @return WP_Term|null
 */
if ( ! function_exists( 'aw_primary_category' ) ) {
function aw_primary_category( $id ) {
	$pid = (int) get_post_meta( $id, 'rank_math_primary_category', true );
	$t   = $pid ? get_term( $pid, 'category' ) : null;
	if ( $t instanceof WP_Term && has_term( $t->term_id, 'category', $id ) ) {
		return $t;
	}
	return aw_first_term( $id, 'category' );
}
}


/** Whether $id is the page's own item (not a card in a list). */
if ( ! function_exists( 'aw_item_here' ) ) {
function aw_item_here( $id = 0 ) {
	$q = get_queried_object_id();
	return $q && is_singular( array_merge( AW_ITEM_TYPES, array( 'aw_listing' ) ) ) && ( ! $id || (int) $id === $q );
}
}

/**
 * A campaign page, for the Sources block only (owner, 6 Dec 2026: reuse the site's Sources block on campaigns instead
 * of a hand-written heading and list). Campaigns are deliberately NOT in AW_ITEM_TYPES: nothing else in item-head.php
 * changes for them, only section 6 and the "Sources" lift in the_content below.
 */
if ( ! function_exists( 'aw_camp_sources_here' ) ) {
function aw_camp_sources_here( $id = 0 ) {
	$q = get_queried_object_id();
	return $q && is_singular( 'aw_campaign' ) && ( ! $id || (int) $id === $q );
}
}


/** In the block editor (a preview): blocks say what they are instead of showing nothing. */
if ( ! function_exists( 'aw_item_editor_preview' ) ) {
function aw_item_editor_preview( $label ) {
	return defined( 'REST_REQUEST' ) && REST_REQUEST ? '<p class="aw-block-preview">' . esc_html( $label ) . '</p>' : '';
}
}


/**
 * What an item is: news | library | own-document | research | guide | profile | opportunity | listing.
 *
 * @param int $id Post ID.
 * @return string
 */
if ( ! function_exists( 'aw_item_kind' ) ) {
function aw_item_kind( $id ) {
	switch ( get_post_type( $id ) ) {
		case 'aw_campaign': // the Sources block only (aw_camp_sources_here); campaigns use no other item-head section
			return 'campaign';
		case 'aw_news':
			return 'news';
		case 'aw_legal': // a document we wrote (templates) has no original to link to
			return has_term( 'template', 'post_tag', $id ) || '' === (string) get_post_meta( $id, 'aw_source_url', true ) ? 'own-document' : 'library';
		case 'post':
			if ( has_term( 'profile', 'post_tag', $id ) ) { // a person's profile (includes/profile.php)
				return 'profile';
			}
			return has_term( 'research', 'post_tag', $id ) ? 'research' : 'guide';
		case 'aw_opportunity':
			return 'opportunity';
		case 'aw_listing':
			return 'listing';
	}
	return '';
}
}


/** The tags that say what an item is (Library type, Resource type, Opportunity type, organisation type). */
if ( ! function_exists( 'aw_item_type_terms' ) ) {
function aw_item_type_terms( $id ) {
	switch ( get_post_type( $id ) ) {
		case 'aw_legal':
			return function_exists( 'aw_legal_kinds' ) ? aw_legal_kinds( $id ) : array();
		case 'aw_listing':
			return function_exists( 'aw_listing_types' ) ? aw_listing_types( $id ) : array();
		case 'post':
		case 'aw_opportunity':
			return function_exists( 'aw_item_tags' ) ? aw_item_tags( $id ) : array();
	}
	return array();
}
}


/** One chip for a term: its icon (if it has one), then its name, linked to its page. */
if ( ! function_exists( 'aw_item_chip' ) ) {
function aw_item_chip( $t ) {
	$icon = 'post_tag' === $t->taxonomy && function_exists( 'aw_tag_icon' ) ? aw_tag_icon( $t->slug ) : '';
	return '<a class="kit-chip" href="' . esc_url( kits_term_url( $t ) ) . '" rel="tag">' . $icon . esc_html( $t->name ) . '</a>';
}
}


/** The item's date: the original's for sourced items, the day posted for opportunities, else the post date (0 for none). */
if ( ! function_exists( 'aw_item_date_ts' ) ) {
function aw_item_date_ts( $id ) {
	if ( 'aw_opportunity' === get_post_type( $id ) ) {
		return (int) get_post_time( 'U', true, $id );
	}
	$d = (string) get_post_meta( $id, 'aw_source_date', true );
	if ( $d && $d > '1900' ) {
		return (int) strtotime( $d . ' 12:00:00' );
	}
	return $d ? 0 : (int) get_post_time( 'U', true, $id ); // 0001-01-01: a template with no date of its own
}
}


/** "Dated" date of a Library item, shown after its publication date in the meta row (Y-m-d; empty for none). */
add_action(
	'init',
	fn() => register_post_meta( 'aw_legal', 'aw_legal_dated', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'description' => 'Dated (the document\'s own date, when it differs from the publication date): Y-m-d', 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => fn( $allowed, $key, $post_id ) => current_user_can( 'edit_post', $post_id ) ) )
);

/* ---------- 3. Meta row ---------- */

if ( ! function_exists( 'aw_block_item_meta' ) ) {
function aw_block_item_meta( $a, $id ) {
	if ( ! aw_item_here( $id ) ) {
		return aw_item_editor_preview( 'Meta row: date, type, place, deadline, status, categories' );
	}
	$kind = aw_item_kind( $id );
	$row  = '';
	if ( 'listing' !== $kind ) {
		$ts = aw_item_date_ts( $id );
		if ( $ts ) {
			$row .= '<span class="aw-item-date">' . kits_date( $ts ) . '</span>';
		}
		// A Library item whose own date differs from its publication date (the Gazette's) keeps the publication date
		// first and adds "Dated {date}" (owner, 24 Oct 2026: the draft lab animal rules, dated 30 Sep, published 6 Oct).
		$dated = 'aw_legal' === get_post_type( $id ) ? (string) get_post_meta( $id, 'aw_legal_dated', true ) : '';
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $dated ) ) {
			/* translators: %s: date. */
			$row .= '<span class="aw-item-dated">' . sprintf( esc_html__( 'Dated %s', 'kits-by-wugweb' ), esc_html( wp_date( 'j M Y', strtotime( $dated . ' 12:00:00' ) ) ) ) . '</span>';
		}
		// One date (owner, 20 Oct 2026): News, Library and research the original's publication date, Opportunities the
		// day posted (their deadline follows), guides the day published. Never "Updated"; dateModified stays in the schema.
		if ( get_post_meta( $id, 'aw_sponsored', true ) ) {
			$row .= '<span class="kit-tag aw-item-sponsored">' . esc_html( (string) aw_binding_value( 'sponsored_label', $id ) ) . '</span>';
		}
	}
	$types = aw_item_type_terms( $id );
	if ( 'profile' === $kind ) { // the Profile chip beside the date (owner, 28 Nov 2026); the tag is the marker, so the type list leaves it out
		$pt    = get_term_by( 'slug', 'profile', 'post_tag' );
		$types = $pt ? array( $pt ) : array();
	}
	foreach ( 'listing' === $kind ? array_slice( $types, 0, 3 ) : $types as $t ) { // a listing: at most 3 types, primary first
		$row .= aw_item_chip( $t );
	}
	if ( in_array( $kind, array( 'opportunity', 'listing' ), true ) && function_exists( 'aw_item_places' ) ) {
		foreach ( aw_item_places( $id ) as $p ) {
			$st    = 'district' === $p->kind && function_exists( 'aw_place_state' ) ? aw_place_state( $p->state ) : null;
			$label = $st ? $p->name . ', ' . $st->name : $p->name;
			$row  .= '<a class="aw-item-place" href="' . esc_url( aw_directory_url( $p->slug ) ) . '"><span class="kit-ico kit-ico--map-pin" aria-hidden="true"></span>' . esc_html( $label ) . '</a>';
		}
	}
	if ( 'opportunity' === $kind ) {
		$d    = (string) aw_binding_value( 'deadline', $id ); // "Apply by {date}", or a Closed tag and the date it closed
		$row .= '' !== $d ? '<span class="aw-item-deadline">' . wp_kses_post( $d ) . '</span>' : '';
	}
	if ( 'listing' === $kind ) {
		$bl = (string) aw_binding_value( 'blacklisted_label', $id );
		if ( '' !== $bl ) {
			$row .= '<span class="kit-tag kit-tag--danger">' . esc_html( $bl ) . '</span>';
		}
		$row .= function_exists( 'aw_gov_verified_line' ) ? aw_gov_verified_line( $id ) : ''; // Verified on {date}: registration from government documents
		if ( get_post_meta( $id, 'aw_verified', true ) ) { // Claimed; one status: Needs re-check instead of Claimed while it is due
			$on   = (string) get_post_meta( $id, 'aw_verified_on', true );
			aw_use_component_style( 'aw-single' ); // aw-item-verified
			$row .= get_post_meta( $id, 'aw_needs_reverify', true )
				? '<span class="kit-tag kit-tag--warning">' . esc_html__( 'Needs re-check', 'kits-by-wugweb' ) . '</span>'
				/* translators: %s: date. */
				: '<span class="kit-tag kit-tag--success aw-item-verified"><span class="kit-ico kit-ico--check" aria-hidden="true"></span>' . ( $on ? sprintf( esc_html__( 'Claimed on %s', 'kits-by-wugweb' ), esc_html( wp_date( 'j M Y', strtotime( $on . ' 12:00:00' ) ) ) ) : esc_html__( 'Claimed', 'kits-by-wugweb' ) ) . '</span>';
		}
	} else {
		$cats = get_the_terms( $id, 'category' );
		foreach ( ( $cats && ! is_wp_error( $cats ) ) ? $cats : array() as $t ) {
			$row .= aw_item_chip( $t );
		}
	}
	return '' !== $row ? '<div class="aw-item-meta">' . $row . '</div>' : '';
}
}


/* ---------- 5. Content: summary, body, FAQ last, Ad 1 ---------- */

/** Whether the item shows its summary (guides and opportunities are their own text). */
if ( ! function_exists( 'aw_item_shows_summary' ) ) {
function aw_item_shows_summary( $id ) {
	return in_array( aw_item_kind( $id ), array( 'news', 'library', 'own-document', 'research', 'profile' ), true ) && '' !== trim( (string) get_post_field( 'post_excerpt', $id ) );
}
}


// Guides and opportunities: no summary above the text (their excerpt is for search results and cards).
add_filter(
	'render_block_core/post-excerpt',
	function ( $html, $block, $instance ) {
		$pid = (int) ( $instance->context['postId'] ?? 0 );
		if ( isset( $instance->context['queryId'] ) || ! aw_item_here( $pid ) || 'aw_listing' === get_post_type( $pid ) ) {
			return $html; // a listing's bio is below row 4, unchanged
		}
		return aw_item_shows_summary( $pid ) ? $html : '';
	},
	5,
	3
);

/** Request state: the guide's reference list (moved to Sources) and where Ad 1 went ('' | inline | after). */
if ( ! function_exists( 'aw_item_state' ) ) {
function aw_item_state( $key, $value = null ) {
	static $s = array( 'refs' => '', 'in_content' => 0 );
	if ( null !== $value ) {
		$s[ $key ] = $value;
	}
	return $s[ $key ];
}
}


/**
 * A campaign's "Sources" heading and the list after it, taken out of the blocks wherever they sit (a campaign nests its
 * sections inside groups) and kept for the Sources block (aw_item_state 'refs'). A group that loses children gets its
 * inner content rebuilt: opening markup, one null per child block, closing markup.
 *
 * @param array $blocks Parsed blocks.
 * @param bool  $found  Set to true once the list has been lifted.
 * @return array
 */
if ( ! function_exists( 'aw_camp_lift_sources' ) ) {
function aw_camp_lift_sources( array $blocks, &$found ) {
	foreach ( $blocks as $i => $b ) {
		if ( 'core/heading' === ( $b['blockName'] ?? '' ) && preg_match( '/^\s*(sources|references|sources and further reading)\s*$/i', wp_strip_all_tags( $b['innerHTML'] ) ) ) {
			$n = $i + 1;
			while ( isset( $blocks[ $n ] ) && 'core/list' === $blocks[ $n ]['blockName'] ) {
				++$n;
			}
			if ( $n > $i + 1 ) {
				aw_item_state( 'refs', serialize_blocks( array_slice( $blocks, $i + 1, $n - $i - 1 ) ) );
				array_splice( $blocks, $i, $n - $i );
				$found = true;
				return $blocks;
			}
		}
		if ( ! empty( $b['innerBlocks'] ) ) {
			$inner = aw_camp_lift_sources( $b['innerBlocks'], $found );
			if ( $found ) {
				$ic                          = $b['innerContent'];
				$blocks[ $i ]['innerBlocks']  = $inner;
				$blocks[ $i ]['innerContent'] = array_merge( array( reset( $ic ) ), array_fill( 0, count( $inner ), null ), array( end( $ic ) ) );
				return $blocks;
			}
		}
	}
	return $blocks;
}
}

// Only the item's own Content block is rearranged (not the_content run by search descriptions, feeds or excerpts).
add_filter(
	'pre_render_block',
	function ( $pre, $parsed, $parent ) {
		if ( 'core/post-content' === ( $parsed['blockName'] ?? '' ) && ( aw_item_here() || aw_camp_sources_here() ) ) {
			aw_item_state( 'in_content', 1 );
		}
		return $pre;
	},
	10,
	3
);

/**
 * The item's text, rearranged before it is rendered: FAQ blocks last; a guide's "Sources" list moved to the Sources
 * block; Ad 1's place marked at the first block boundary after about 150 words (summary included), before the next H2
 * where the text has headings, never before the first paragraph, never inside a block and never after the FAQ starts.
 */
add_filter(
	'the_content',
	function ( $content ) {
		$id = (int) get_the_ID();
		if ( ! aw_item_state( 'in_content' ) || ( ! aw_item_here( $id ) && ! aw_camp_sources_here( $id ) ) || 'aw_listing' === get_post_type( $id ) ) {
			return $content;
		}
		aw_item_state( 'in_content', 0 );
		if ( ! aw_item_here( $id ) && false === strpos( (string) $content, 'wp:animal-writes/item-sources' ) ) { // a campaign without the Sources block is left exactly as written
			return $content;
		}
		$blocks = array_values( array_filter( parse_blocks( (string) $content ), fn( $b ) => $b['blockName'] || '' !== trim( (string) $b['innerHTML'] ) ) );
		$faq    = array();
		$body   = array();
		foreach ( $blocks as $b ) {
			if ( 'rank-math/faq-block' === $b['blockName'] ) {
				$prev = end( $body );
				if ( $prev && 'core/heading' === $prev['blockName'] ) { // the FAQ's own heading moves with it
					$faq[] = array_pop( $body );
				}
				$faq[] = $b;
			} else {
				$body[] = $b;
			}
		}
		if ( 'campaign' === aw_item_kind( $id ) ) { // a campaign's Sources heading and list sit inside its section groups: lift them from wherever they are
			$found = false;
			$body  = aw_camp_lift_sources( $body, $found );
		} elseif ( 'guide' === aw_item_kind( $id ) ) {
			foreach ( $body as $i => $b ) {
				if ( 'core/heading' === $b['blockName'] && preg_match( '/^\s*(sources|references|sources and further reading)\s*$/i', wp_strip_all_tags( $b['innerHTML'] ) ) ) {
					$n = $i + 1;
					while ( isset( $body[ $n ] ) && ( 'core/list' === $body[ $n ]['blockName'] || ( 'core/paragraph' === $body[ $n ]['blockName'] && false === strpos( $body[ $n ]['innerHTML'], 'aw-guide-disclaimer' ) ) ) ) {
						++$n;
					}
					aw_item_state( 'refs', serialize_blocks( array_slice( $body, $i + 1, $n - $i - 1 ) ) );
					array_splice( $body, $i, $n - $i );
					break;
				}
			}
		}
		return serialize_blocks( array_merge( $body, $faq ) );
	},
	8
);

// An item with no text of its own prints no empty content box.
add_filter(
	'render_block_core/post-content',
	function ( $html, $block, $instance ) {
		if ( ! aw_item_here( (int) ( $instance->context['postId'] ?? 0 ) ) || is_singular( 'aw_listing' ) ) {
			return $html;
		}
		return '' === trim( wp_strip_all_tags( $html ) ) && ! preg_match( '#<(img|iframe|object|form|video|table|aside)\b#i', $html ) ? '' : $html;
	},
	40,
	3
);

/* ---------- 6. Sources ---------- */

/**
 * Gives every row of a lifted Sources list its source mark: the host's favicon through aw_favicon_url(), or the first
 * letter of the link text where the host has none. Same markup and classes as also-reported.php, so the existing CSS styles it.
 *
 * @param string $html Rendered list HTML.
 * @return string
 */
if ( ! function_exists( 'aw_sources_add_icons' ) ) {
function aw_sources_add_icons( $html ) {
	if ( '' === trim( $html ) || false === strpos( $html, '<li' ) || ! class_exists( 'DOMDocument' ) ) {
		return $html;
	}
	$prev = libxml_use_internal_errors( true );
	$doc  = new DOMDocument();
	$doc->loadHTML( '<?xml encoding="utf-8" ?><div id="aw-src-root">' . $html . '</div>', LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	$root = $doc->getElementById( 'aw-src-root' );
	if ( ! $root ) {
		return $html;
	}
	foreach ( iterator_to_array( $root->getElementsByTagName( 'li' ) ) as $li ) {
		$a = null;
		foreach ( $li->getElementsByTagName( 'a' ) as $cand ) {
			if ( '' !== $cand->getAttribute( 'href' ) ) {
				$a = $cand;
				break;
			}
		}
		$icon = '';
		$host = '';
		$name = trim( $a ? $a->textContent : $li->textContent );
		if ( $a ) {
			$url  = $a->getAttribute( 'href' );
			$url  = 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ? home_url( $url ) : $url;
			$host = function_exists( 'aw_host' ) ? aw_host( $url ) : (string) wp_parse_url( $url, PHP_URL_HOST );
			if ( $host && function_exists( 'aw_host' ) && aw_host( home_url() ) === $host ) {
				$icon = (string) get_site_icon_url( 64 ); // our own page: the site's mark
			} elseif ( $host ) { // the publisher icon, else the one SourceWeb fetched for the host (both kept in the media library)
				$icon = function_exists( 'aw_src_icon_url' ) ? aw_src_icon_url( $host ) : ( function_exists( 'aw_favicon_url' ) ? aw_favicon_url( $host ) : '' );
			}
		}
		if ( $host && preg_match( '#^https?://#i', $name ) ) { // a bare address as the link text: the host's first letter, not the "h" of https
			$name = preg_replace( '#^www\.#', '', $host );
		}
		$mark = $doc->createDocumentFragment();
		$mark->appendXML( $icon
			? '<img class="kit-src-icon aw-src-icon" src="' . esc_url( $icon ) . '" alt="" aria-hidden="true" width="16" height="16" loading="lazy" decoding="async"/>'
			: '<span class="kit-src-icon kit-src-icon--letter aw-src-icon aw-src-icon--letter" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( '' !== $name ? $name : $host, 0, 1 ) ) ) . '</span>' );
		$li->insertBefore( $mark, $li->firstChild );
	}
	$out = '';
	foreach ( $root->childNodes as $n ) {
		$out .= $doc->saveHTML( $n );
	}
	return $out;
}
}

if ( ! function_exists( 'aw_block_item_sources' ) ) {
function aw_block_item_sources( $a, $id ) {
	if ( ! aw_item_here( $id ) && ! aw_camp_sources_here( $id ) ) {
		return aw_item_editor_preview( 'Sources: publisher, issuer or study, the original, notes, Editorial policy, Report a mistake' );
	}
	aw_use_component_style( 'aw-single' ); // aw-sources
	$kind   = aw_item_kind( $id );
	$links  = '<p class="aw-sources-links"><a href="' . esc_url( home_url( '/editorial-policy/' ) ) . '">' . esc_html__( 'Editorial policy', 'kits-by-wugweb' ) . '</a><a href="' . esc_url( aw_report_url( $id ) ) . '">' . esc_html__( 'Report a mistake', 'kits-by-wugweb' ) . '</a></p>';
	$hid    = 'aw-sources-' . $id;
	if ( 'listing' === $kind ) { // the listing's data sources with their "as on" dates, and when it was last updated
		$list = function_exists( 'aw_listing_sources_html' ) ? aw_listing_sources_html( $id ) : '';
		$last = function_exists( 'aw_listing_last_updated' ) ? aw_listing_last_updated( $id ) : '';
		return '<section class="aw-sources" aria-labelledby="' . esc_attr( $hid ) . '"><h2 class="aw-sources-head' . ( 'profile' === $kind ? '' : ' has-x-large-font-size' ) . '" id="' . esc_attr( $hid ) . '">' . esc_html__( 'Sources', 'kits-by-wugweb' ) . '</h2>'
			. ( '' !== $list ? '<div class="aw-sources-list">' . $list . '</div>' : '' )
			. ( '' !== $last ? '<p class="aw-sources-updated">' . esc_html__( 'Last updated:', 'kits-by-wugweb' ) . ' ' . kits_date( $last ) . '</p>' : '' )
			. $links . '</section>';
	}
	$url    = (string) get_post_meta( $id, 'aw_source_url', true );
	$credit = '';
	$note   = '';
	$read   = $url ? '<a class="aw-sources-read" href="' . esc_url( $url ) . '" target="_blank" rel="noopener nofollow">' . esc_html__( 'Read the original', 'kits-by-wugweb' ) . ' <span aria-hidden="true">↗</span><span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'kits-by-wugweb' ) . '</span></a>' : '';
	$logo   = get_site_icon_url( 64 );
	$ours   = '<span class="aw-sources-by">' . ( $logo ? '<img class="aw-sources-logo" src="' . esc_url( $logo ) . '" alt="" width="20" height="20" loading="lazy">' : '' );
	$sumnote = '<span>' . esc_html__( 'Summary written by Animal Writes. Read the original before relying on it.', 'kits-by-wugweb' ) . '</span>';
	$plist = '';
	switch ( $kind ) {
		case 'news':
		case 'library':
			$credit = do_shortcode( '[aw_source_row link="1"]' ); // the publisher chip (+ "also reported by" logos, same-story.php)
			$iss    = 'library' === $kind && function_exists( 'aw_item_issuer' ) ? aw_item_issuer( $id ) : null;
			if ( $iss && function_exists( 'aw_publisher_of' ) && aw_publisher_of( $id )[0] !== $iss->name ) {
				/* translators: %s: body that issued the document. */
				$note .= '<span>' . esc_html( sprintf( __( 'Issued by %s.', 'kits-by-wugweb' ), $iss->name ) ) . '</span>';
			}
			$note .= $sumnote;
			break;
		case 'own-document':
			$credit = $ours . esc_html__( 'Created by Animal Writes', 'kits-by-wugweb' ) . '</span>';
			$read   = '';
			break;
		case 'research': // "Study: <study title> by <authors> in <journal> · Read the original ↗" (owner, 20 Oct 2026)
			$journal = (string) ( get_post_meta( $id, 'aw_journal', true ) ?: get_post_meta( $id, 'aw_source_name', true ) );
			$authors = function_exists( 'aw_research_authors_text' ) ? aw_research_authors_text( $id ) : '';
			$paper   = function_exists( 'aw_research_study_title' ) ? aw_research_study_title( $id ) : '';
			$study   = '' !== $paper ? '<cite class="aw-sources-study-title">' . esc_html( $paper ) . '</cite>' : '';
			if ( '' !== $authors ) {
				/* translators: %s: authors. */
				$study .= ( '' !== $study ? ' ' : '' ) . sprintf( esc_html__( 'by %s', 'kits-by-wugweb' ), esc_html( $authors ) );
			}
			if ( '' !== $journal ) {
				/* translators: %s: journal. */
				$study .= ( '' !== $study ? ' ' : '' ) . sprintf( esc_html__( 'in %s', 'kits-by-wugweb' ), '<cite>' . esc_html( $journal ) . '</cite>' );
			}
			$study  = '' !== $study ? esc_html__( 'Study:', 'kits-by-wugweb' ) . ' ' . $study : '';
			$credit = '' !== $study . $read ? '<span class="aw-sources-study">' . $study . ( '' !== $study && '' !== $read ? ' <span aria-hidden="true">·</span> ' : '' ) . $read . '</span>' : '';
			$read   = ''; // in the study line
			$note   = $sumnote;
			break;
		case 'guide':
			$by = (string) get_post_meta( $id, 'aw_source_name', true );
			if ( $url && '' !== $by ) { // a Resource taken from another body (WHO fact sheet): their credit and link, not ours
				/* translators: %s: organisation that published the original. */
				$credit = '<span class="aw-sources-study">' . sprintf( esc_html__( 'Source: %s', 'kits-by-wugweb' ), esc_html( $by ) ) . ' <span aria-hidden="true">·</span> ' . $read . '</span>';
				$read   = '';
				$note   = $sumnote;
				break;
			}
			$credit = $ours . esc_html__( 'By Animal Writes', 'kits-by-wugweb' ) . '</span>';
			$read   = '';
			break;
		case 'profile': // who checked it, then the sources with each outlet's mark; no "By Animal Writes" (owner, 28 Nov 2026)
			$credit = '';
			$note   = function_exists( 'kits_profile_approval_line' ) ? kits_profile_approval_line( $id ) : '';
			$plist  = function_exists( 'kits_profile_sources_html' ) ? kits_profile_sources_html( $id ) : '';
			$links  = str_replace( esc_html__( 'Report a mistake', 'kits-by-wugweb' ), esc_html__( 'Suggest an update', 'kits-by-wugweb' ), $links );
			$read   = '';
			break;
		case 'opportunity':
			$credit = function_exists( 'aw_block_posted_by' ) ? str_replace( array( '<p class="aw-posted-by kit-meta-item">', '</p>' ), array( '<span class="aw-posted-by">', '</span>' ), aw_block_posted_by( array(), $id ) ) : '';
			$apply  = (string) get_post_meta( $id, 'aw_apply_url', true );
			$read   = $url && untrailingslashit( $url ) !== untrailingslashit( $apply ) ? $read : '';
			break;
	}
	$refs = in_array( $kind, array( 'guide', 'campaign' ), true ) ? (string) aw_item_state( 'refs' ) : $plist;
	$out  = '<section class="aw-sources' . ( 'profile' === $kind ? ' aw-sources--profile' : '' ) . '" aria-labelledby="' . esc_attr( $hid ) . '"><h2 class="aw-sources-head has-x-large-font-size" id="' . esc_attr( $hid ) . '">' . esc_html__( 'Sources', 'kits-by-wugweb' ) . '</h2>';
	$out .= '' !== $credit ? '<div class="aw-sources-credit">' . $credit . '</div>' : '';
	$out .= '' !== $read . $note ? '<p class="aw-sources-note">' . $read . $note . '</p>' : '';
	$out .= '' !== $refs ? '<div class="aw-sources-refs">' . ( in_array( $kind, array( 'guide', 'campaign' ), true ) ? aw_sources_add_icons( do_blocks( $refs ) ) : do_blocks( $refs ) ) . '</div>' : '';
	$out .= $links;
	return $out . '</section>';
}
}


/* ---------- 7. Tags ---------- */

if ( ! function_exists( 'aw_block_item_tags' ) ) {
function aw_block_item_tags( $a, $id ) {
	if ( ! aw_item_here( $id ) ) {
		return aw_item_editor_preview( 'Tags: labels other than the type (no categories)' );
	}
	aw_use_component_style( 'aw-single' ); // aw-item-tags
	$tags = get_the_terms( $id, 'post_tag' );
	$type = wp_list_pluck( aw_item_type_terms( $id ), 'term_id' );
	$out  = '';
	foreach ( ( $tags && ! is_wp_error( $tags ) ) ? $tags : array() as $t ) {
		$out .= in_array( $t->term_id, $type, true ) ? '' : aw_item_chip( $t );
	}
	return '' !== $out ? '<div class="kit-tags aw-item-tags">' . $out . '</div>' : '';
}
}


/* ---------- 8. Share ---------- */

if ( ! function_exists( 'aw_block_item_share' ) ) {
function aw_block_item_share( $a, $id ) {
	if ( ! aw_item_here( $id ) ) {
		return aw_item_editor_preview( 'Share: X, Facebook, LinkedIn, WhatsApp, Email, Copy link' );
	}
	aw_use_component_style( 'aw-single' ); // aw-item-share
	$bar = function_exists( 'kits_post_share_html' ) ? kits_post_share_html( $id ) : '';
	return '' !== $bar ? '<div class="kit-share-inline aw-item-share">' . $bar . '</div>' : '';
}
}


/* ---------- 10. More ---------- */

/**
 * Guides linked by hand to a Resource or a News item (aw_rel_guide): published ones, at most three.
 *
 * @param int $id Item.
 * @return int[]
 */
if ( ! function_exists( 'aw_item_guides' ) ) {
function aw_item_guides( $id ) {
	return array_slice( array_values( array_filter( aw_related_set( $id, 'aw_rel_guide' ), fn( $g ) => 'publish' === get_post_status( $g ) ) ), 0, 3 );
}
}


/**
 * At most two groups of three: [heading, IDs] (owner, 20 Oct 2026). Cached for 12 hours, like the related lists.
 *
 * @param int $id Item.
 * @return array
 */
if ( ! function_exists( 'aw_item_more_groups' ) ) {
function aw_item_more_groups( $id ) {
	$key    = 'aw_more_' . (int) $id;
	$groups = get_transient( $key );
	if ( is_array( $groups ) ) {
		return $groups;
	}
	$cat = aw_primary_category( $id );
	$in  = $cat ? array( 'category__in' => array( (int) $cat->term_id ) ) : array();
	/* translators: %s: category. */
	$more   = $cat ? sprintf( __( 'More in %s', 'kits-by-wugweb' ), $cat->name ) : '';
	$groups = array();
	switch ( get_post_type( $id ) ) {
		case 'aw_news':
			$groups[] = array( $more ?: __( 'More news', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_news', 3, array(), $in ) );
			$groups[] = array( __( 'From the Library', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_legal', 3, aw_related_set( $id, 'aw_rel_legal' ) ) );
			$groups[] = array( __( 'Guides on this', 'kits-by-wugweb' ), aw_item_guides( $id ) ); // only guides linked by hand (aw_rel_guide)
			break;
		case 'aw_legal':
			$groups[] = array( $more ?: __( 'More from the Library', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_legal', 3, array(), $in ) );
			$groups[] = array( __( 'News about this', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_news', 3, aw_related_back( $id, 'aw_rel_legal', 'aw_news' ) ) );
			$named    = function_exists( 'aw_law_guides_naming' ) ? aw_law_guides_naming( $id ) : array(); // an Act or Rule: guides that name it, after the hand-linked ones (law-links.php)
			$groups[] = array( __( 'Guides on this', 'kits-by-wugweb' ), array_slice( array_values( array_unique( array_merge( aw_related_back( $id, 'aw_rel_resource', 'post' ), $named ) ) ), 0, 3 ) ); // guides linked by hand (e.g. the World Animal Day notice → its guide, 22 Oct 2026)
			break;
		case 'post':
			$t        = aw_item_type_terms( $id );
			$plural   = $t ? ( 'research' === $t[0]->slug ? __( 'More research', 'kits-by-wugweb' ) : sprintf( /* translators: %s: Resource type. */ __( 'More %s', 'kits-by-wugweb' ), mb_strtolower( $t[0]->name ) . 's' ) ) : __( 'More resources', 'kits-by-wugweb' );
			$groups[] = array( $plural, aw_related_pick( $id, 'post', 3, array(), $t ? array( 'tag__in' => array( (int) $t[0]->term_id ) ) : array() ) );
			$named    = function_exists( 'aw_law_named_in' ) ? aw_law_named_in( $id ) : array(); // the Acts and Rules the guide names, after the hand-linked ones (law-links.php)
			$groups[] = array( __( 'From the Library', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_legal', 3, array_merge( aw_related_set( $id, 'aw_rel_resource' ), $named ) ) );
			$groups[] = array( __( 'Guides on this', 'kits-by-wugweb' ), aw_item_guides( $id ) ); // only guides linked by hand (aw_rel_guide)
			break;
		case 'aw_opportunity':
			$open     = function_exists( 'aw_open_opportunities_meta_query' ) ? array( 'meta_query' => aw_open_opportunities_meta_query() ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
			$groups[] = array( __( 'More opportunities', 'kits-by-wugweb' ), aw_related_pick( $id, 'aw_opportunity', 3, array(), $open ) );
			break;
		case 'aw_listing': // its district first, filled from the state up to 6 (same type in the nearest districts first)
			$p = function_exists( 'aw_item_place' ) ? aw_item_place( $id ) : null;
			if ( $p ) {
				$local = aw_related_pick( $id, 'aw_listing', 6, array(), array( 'orderby' => 'title', 'order' => 'ASC', 'posts_per_page' => 300 ), true );
				$fill  = 'district' === $p->kind && count( $local ) < 6 ? aw_related_state_fill( $id, $p, 6 - count( $local ), $local ) : array();
				/* translators: %s: district or state. */
				$groups[] = array( sprintf( __( 'More organisations in %s', 'kits-by-wugweb' ), $p->name ), array_merge( $local, $fill ) );
			}
			break;
	}
	$groups = array_slice( array_values( array_filter( $groups, fn( $g ) => ! empty( $g[1] ) ) ), 0, in_array( get_post_type( $id ), array( 'aw_legal', 'post', 'aw_news' ), true ) ? 3 : 2 ); // Library items, Resources and News: a third group only for hand-linked guides
	set_transient( $key, $groups, 12 * HOUR_IN_SECONDS );
	return $groups;
}
}

add_action( 'save_post', fn( $id ) => delete_transient( 'aw_more_' . (int) $id ) );

/**
 * A card's 4:3 picture through core's Post Featured Image block, so it gets the cards' own handling (the item's
 * picture, else its primary category's fallback; never an unrelated stock photo).
 */
if ( ! function_exists( 'aw_item_card_media' ) ) {
function aw_item_card_media( $pid ) {
	aw_use_component_style( 'aw-lists' ); // kit-story-media
	$b = new WP_Block(
		array( 'blockName' => 'core/post-featured-image', 'attrs' => array( 'scale' => 'cover', 'sizeSlug' => 'medium_large', 'className' => 'kit-card-media kit-story-media kit-minicard-media aw-more-media' . ( 'aw_opportunity' === get_post_type( $pid ) ? ' kit-minicard-media--logo aw-more-media--logo' : '' ) ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ),
		array( 'postId' => (int) $pid, 'postType' => get_post_type( $pid ) )
	);
	return (string) $b->render();
}
}


/** A small card: 4:3 picture, type and date, title, one line (no category chips). */
if ( ! function_exists( 'aw_item_more_card' ) ) {
function aw_item_more_card( $pid ) {
	aw_use_component_style( 'aw-single' ); // aw-more-card
	$type = aw_item_type_terms( $pid );
	$name = $type ? $type[0]->name : ( 'aw_news' === get_post_type( $pid ) ? __( 'News', 'kits-by-wugweb' ) : '' );
	if ( 'aw_listing' === get_post_type( $pid ) ) { // an organisation: its logo whole in the 4:3 box (or its initials), type and place
		$logo  = get_the_post_thumbnail( $pid, 'medium', array( 'alt' => '', 'loading' => 'lazy' ) );
		$words = array_values( array_filter( preg_split( '/\s+/', preg_replace( '/[^\p{L}\s]/u', '', get_the_title( $pid ) ) ) ) );
		$mark  = $logo ? $logo : '<span class="kit-minicard-initials aw-more-initials" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $words[0] ?? '', 0, 1 ) . mb_substr( $words[1] ?? '', 0, 1 ) ) ) . '</span>';
		$place = function_exists( 'aw_item_place' ) ? aw_item_place( $pid ) : null;
		$line  = wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $pid ) ), 30, '…' );
		return '<li><article class="kit-card kit-card--stacked-md kit-minicard aw-more-card aw-more-card--org aw-card-profile"><div class="kit-card-media kit-minicard-media kit-minicard-logo aw-more-media aw-more-logo">' . $mark . '</div><div class="kit-card-body kit-minicard-body aw-more-body"><p class="kit-card-metarow kit-card-meta kit-minicard-meta aw-more-meta kit-meta-row">' . ( '' !== $name ? '<span class="aw-more-type">' . esc_html( $name ) . '</span>' : '' ) . ( $place ? '<span class="kit-meta-item">' . kits_icon( 'map-pin' ) . esc_html( $place->name ) . '</span>' : '' ) . '</p>'
			. '<h3 class="kit-card-title kit-minicard-title aw-more-title"><a href="' . esc_url( get_permalink( $pid ) ) . '">' . esc_html( get_the_title( $pid ) ) . '</a></h3>'
			. ( '' !== $line ? '<p class="kit-card-sum kit-minicard-line aw-more-line">' . esc_html( $line ) . '</p>' : '' ) . '</div></article></li>';
	}
	$ts   = aw_item_date_ts( $pid );
	$line = wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $pid ) ), 30, '…' );
	return '<li><article class="kit-card kit-card--stacked-md kit-minicard aw-more-card">' . aw_item_card_media( $pid ) . '<div class="kit-card-body kit-minicard-body aw-more-body"><p class="kit-card-metarow kit-card-meta kit-minicard-meta aw-more-meta kit-meta-row">' . ( $ts ? kits_date( $ts ) : '' ) . ( '' !== $name ? '<span class="aw-more-type">' . esc_html( $name ) . '</span>' : '' ) . '</p>' // the date always first in a meta row (owner)
		. '<h3 class="kit-card-title kit-minicard-title aw-more-title"><a href="' . esc_url( get_permalink( $pid ) ) . '">' . esc_html( get_the_title( $pid ) ) . '</a></h3>'
		. ( '' !== $line ? '<p class="kit-card-sum kit-minicard-line aw-more-line">' . esc_html( $line ) . '</p>' : '' ) . '</div></article></li>';
}
}


if ( ! function_exists( 'aw_block_item_more' ) ) {
function aw_block_item_more( $a, $id ) {
	if ( ! aw_item_here( $id ) || 'publish' !== get_post_status( $id ) ) {
		return aw_item_editor_preview( 'More: up to two groups of three items (Library, Resources and News: a third, "Guides on this", for hand-linked guides; listings: one group of up to six organisations)' );
	}
	aw_use_component_style( 'aw-single' ); // aw-more
	$out = '';
	foreach ( aw_item_more_groups( $id ) as $n => $g ) {
		$hid  = 'aw-more-' . $n;
		$out .= '<section class="aw-more-group" aria-labelledby="' . $hid . '"><h2 class="aw-more-head has-x-large-font-size" id="' . $hid . '">' . esc_html( $g[0] ) . '</h2><ul class="kit-minicard-list aw-more-list">' . implode( '', array_map( 'aw_item_more_card', $g[1] ) ) . '</ul></section>';
	}
	return '' !== $out ? '<div class="aw-more">' . $out . '</div>' : '';
}
}


/* ---------- Library: contents list ---------- */

/**
 * Library document text with 5 or more headings: a collapsible contents list before it (owner, 20 Oct 2026). Headings
 * without an id get one, so the list can link to them.
 */
add_filter(
	'render_block_core/post-content',
	function ( $html ) {
		static $done = false;
		if ( $done || ! is_singular( 'aw_legal' ) || get_the_ID() !== get_queried_object_id() ) {
			return $html;
		}
		$done = true;
		$p    = new WP_HTML_Tag_Processor( $html );
		$list = array();
		$used = array();
		while ( $p->next_tag() ) {
			if ( ! in_array( $p->get_tag(), array( 'H2', 'H3' ), true ) ) {
				continue;
			}
			$level = $p->get_tag();
			$id    = (string) $p->get_attribute( 'id' );
			$p->set_bookmark( 'h' );
			$text = '';
			while ( $p->next_token() ) {
				if ( '#tag' === $p->get_token_type() && $level === $p->get_tag() && $p->is_tag_closer() ) {
					break;
				}
				if ( '#text' === $p->get_token_type() ) {
					$text .= $p->get_modifiable_text();
				}
			}
			$text = trim( wp_strip_all_tags( $text ) );
			if ( '' === $text ) {
				continue;
			}
			if ( '' === $id ) {
				$id = sanitize_title( $text );
				$id = isset( $used[ $id ] ) ? $id . '-' . ( ++$used[ $id ] ) : $id;
				$p->seek( 'h' );
				$p->set_attribute( 'id', $id );
			}
			$used[ $id ] = $used[ $id ] ?? 1;
			$list[]      = array( $level, $id, $text );
		}
		if ( count( $list ) < 5 ) {
			return $html;
		}
		$items = '';
		foreach ( $list as list( $level, $id, $text ) ) {
			$items .= '<li' . ( 'H3' === $level ? ' class="is-sub"' : '' ) . '><a href="#' . esc_attr( $id ) . '">' . esc_html( $text ) . '</a></li>';
		}
		return '<details class="kit-toc aw-doc-toc"><summary>' . esc_html__( 'Contents', 'kits-by-wugweb' ) . '</summary><ol>' . $items . '</ol></details>' . $p->get_updated_html();
	},
	5
);

