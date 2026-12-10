<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/pages.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_contact_form' ) ) {
function aw_contact_form() {
	return aw_ff_form( 'contact' );
}
}

if ( ! function_exists( 'aw_search_mark' ) ) {
function aw_search_mark( $text, $words ) {
	$html = esc_html( $text );
	if ( $words ) {
		$html = preg_replace( '/(' . implode( '|', array_map( fn( $w ) => preg_quote( esc_html( $w ), '/' ), $words ) ) . ')/iu', '<mark>$1</mark>', $html );
	}
	return $html;
}
}

if ( ! function_exists( 'aw_social_icon' ) ) {
function aw_social_icon( $host_or_url ) {
	$v    = (string) $host_or_url;
	$host = (string) wp_parse_url( false === strpos( $v, '//' ) ? 'https://' . $v : $v, PHP_URL_HOST );
	foreach ( array( 'instagram' => 'instagram\.com', 'facebook' => 'facebook\.com', 'x-brand' => '(?:x|twitter)\.com', 'linkedin' => 'linkedin\.com', 'youtube' => '(?:youtube\.com|youtu\.be)' ) as $icon => $re ) {
		if ( preg_match( '/(^|\.)' . $re . '$/i', $host ) ) {
			return $icon;
		}
	}
	return '';
}
}

if ( ! function_exists( 'aw_elsewhere_links' ) ) {
function aw_elsewhere_links() {
	return array_values( array_filter( (array) get_option( 'aw_elsewhere', array() ), fn( $r ) => ! empty( $r['label'] ) && ! empty( $r['url'] ) ) );
}
}
