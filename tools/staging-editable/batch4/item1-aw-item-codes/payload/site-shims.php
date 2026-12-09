<?php
/**
 * The Animal Writes site layer without Kits Core: the few Kits Core names the site files call, as safe stand-ins.
 * Each is declared only when the name is free, so Kits Core (when active) keeps its own. Loaded by site.php before the
 * site's content files.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KITS_CAMPAIGN_LINK' ) ) {
	define( 'KITS_CAMPAIGN_LINK', 'kits_campaign_link' ); // the taxonomy that links content to a campaign
}
if ( ! defined( 'KITS_FOLLOW_EXTRA' ) ) {
	define( 'KITS_FOLLOW_EXTRA', array() );
}
if ( ! defined( 'KITS_SITE_FALLBACK' ) ) {
	define( 'KITS_SITE_FALLBACK', true ); // the site layer is loaded by the theme itself, without Kits Core
}

if ( ! function_exists( 'aw_use_component_style' ) ) {
	/** The site's stylesheets load on every page (inc/blocks.php), so there is nothing to flag. */
	function aw_use_component_style( $handle = '' ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		return null;
	}
}
if ( ! function_exists( 'aw_theme_file_uri' ) ) {
	function aw_theme_file_uri( $path = '' ) {
		return get_theme_file_uri( $path );
	}
}
if ( ! function_exists( 'aw_directory_url' ) ) {
	function aw_directory_url() {
		return home_url( '/directory/' );
	}
}
if ( ! function_exists( 'aw_report_url' ) ) {
	function aw_report_url() {
		return home_url( '/contact/' );
	}
}
if ( ! function_exists( 'kits_private_dir' ) ) {
	function kits_private_dir() {
		$u = wp_upload_dir();
		return trailingslashit( $u['basedir'] ) . 'kits-private';
	}
}
// aw_item_codes: its callers destructure two lists (states, districts), so the stand-in returns two empty lists.
// Staging batch 4, item 1. The generic empty-list stub no longer covers it (it returned array(), which broke systems.php:201).
if ( ! function_exists( 'aw_item_codes' ) ) {
	function aw_item_codes( ...$args ) {
		return array( array(), array() );
	}
}
foreach ( array( 'aw_open_opportunities_meta_query', 'aw_crm_tag_ids', 'aw_place_states', 'aw_datecards', 'aw_campaign_partners' ) as $kits_shim_fn ) {
	if ( ! function_exists( $kits_shim_fn ) ) {
		eval( 'function ' . $kits_shim_fn . '( ...$args ) { return array(); }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- one-line stand-ins that return an empty list
	}
}
foreach ( array( 'aw_place_state', 'aw_place_district', 'aw_place_by_slug', 'aw_campaign_link', 'aw_campaign_override_note', 'aw_campaign_band', 'aw_camp_dates_state', 'kits_taxonomy_current', 'kits_field', 'kits_item_image', 'kits_disclosure', 'aw_directory_filter', 'aw_is_directory_view', 'kits_post_field_output', 'kits_post_field_post_id', 'kits_post_field_sources' ) as $kits_shim_fn ) {
	if ( ! function_exists( $kits_shim_fn ) ) {
		eval( 'function ' . $kits_shim_fn . '( ...$args ) { return null; }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- one-line stand-ins that return nothing
	}
}
if ( ! function_exists( 'aw_issuer_short' ) ) {
	function aw_issuer_short( $name = '' ) {
		return (string) $name;
	}
}
unset( $kits_shim_fn );
