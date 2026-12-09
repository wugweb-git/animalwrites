<?php
/**
 * The phone and Android app shell (9 Dec 2026; docs/style-token-audit-2026-12-09.md, Part 2 D rows 1, 11 and 16):
 * - the viewport meta with viewport-fit=cover, so env(safe-area-inset-*) in site.css takes effect in the app;
 * - a theme-color meta from the theme's own Ink colour (the palette's "secondary"), for the status bar;
 * - lang="hi" on runs of Devanagari in titles, headings and text, so screen readers read Hindi as Hindi and site.css
 *   can drop the negative letter-spacing for it.
 * No Kits Core calls; no settings; no database writes.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print the viewport meta with viewport-fit=cover in place of core's block-template one
 * (_block_template_viewport_meta_tag, added at wp_head priority 0 for block templates).
 */
function aw_mobile_viewport_meta() {
	remove_action( 'wp_head', '_block_template_viewport_meta_tag', 0 );
	echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />' . "\n";
}
add_action( 'wp_head', 'aw_mobile_viewport_meta', -1 );

/**
 * Print theme-color from the palette's Ink ("secondary"), the colour of the site header, so the status bar matches.
 */
function aw_mobile_theme_color() {
	$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );
	if ( ! is_array( $palette ) ) {
		return;
	}
	foreach ( $palette as $entry ) {
		if ( isset( $entry['slug'], $entry['color'] ) && 'secondary' === $entry['slug'] && preg_match( '/^#[0-9a-fA-F]{3,8}$/', (string) $entry['color'] ) ) {
			echo '<meta name="theme-color" content="' . esc_attr( $entry['color'] ) . '" />' . "\n";
			return;
		}
	}
}
add_action( 'wp_head', 'aw_mobile_theme_color', 1 );

/**
 * Wrap runs of Devanagari in the text of one block's HTML in <span lang="hi">. Only text between tags is touched,
 * never attributes. A block that already marks Hindi, or carries script, style or form fields, is left as it is.
 *
 * @param string $html Block HTML.
 * @return string
 */
function aw_mark_devanagari( $html ) {
	if ( ! is_string( $html ) || '' === $html || ! preg_match( '/\p{Devanagari}/u', $html ) ) {
		return $html;
	}
	if ( preg_match( '/\blang=["\']?hi|<(?:script|style|textarea|select|option|title)\b/i', $html ) ) {
		return $html;
	}
	$parts = preg_split( '/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	foreach ( $parts as $i => $part ) {
		if ( '' === $part || '<' === $part[0] || ! preg_match( '/\p{Devanagari}/u', $part ) ) {
			continue;
		}
		$marked = preg_replace( '/\p{Devanagari}(?:[\p{Devanagari}\p{Zs}\p{P}\p{N}]*\p{Devanagari})?/u', '<span lang="hi">$0</span>', $part );
		if ( is_string( $marked ) ) {
			$parts[ $i ] = $marked;
		}
	}
	return implode( '', $parts );
}

/**
 * Mark Hindi in the blocks that print titles and running text.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function aw_mark_devanagari_block( $content, $block ) {
	static $names = array( 'core/post-title', 'core/heading', 'core/paragraph', 'core/list-item', 'core/post-excerpt', 'core/query-title', 'core/quote', 'core/pullquote', 'core/table' );
	if ( is_admin() ) {
		return $content;
	}
	// A classic (freeform) post body has no block name; it is marked like a paragraph.
	if ( ! empty( $block['blockName'] ) && ! in_array( $block['blockName'], $names, true ) ) {
		return $content;
	}
	return aw_mark_devanagari( $content );
}
add_filter( 'render_block', 'aw_mark_devanagari_block', 20, 2 );
