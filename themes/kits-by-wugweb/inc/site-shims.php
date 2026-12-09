<?php
/**
 * Stand-ins for the Kits Core names the site's content files call, for the no-Kits-Core path. Copied from the
 * staging theme's inc/site-shims.php; the content files were written against it.
 *
 * @package kits-by-wugweb
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- these names are the site's existing public helpers (callers use them); renaming would break them.
/**
 * The Animal Writes site layer without Kits Core: the few Kits Core names the site files call, as safe stand-ins.
 * Each is declared only when the name is free, so Kits Core (when active) keeps its own. Loaded by site.php before the
 * site's content files.
 *
 * @package kits-by-wugweb
 */
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- these names are the site's public helpers that existing callers use; renaming them would break those callers.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KITS_CAMPAIGN_LINK' ) ) {
	define( 'KITS_CAMPAIGN_LINK', 'kits_campaign_link' ); // The taxonomy that links content to a campaign.
}
if ( ! defined( 'KITS_FOLLOW_EXTRA' ) ) {
	define( 'KITS_FOLLOW_EXTRA', array() );
}
if ( ! defined( 'KITS_SITE_FALLBACK' ) ) {
	define( 'KITS_SITE_FALLBACK', true ); // The site layer is loaded by the theme itself, without Kits Core.
}

if ( ! function_exists( 'aw_use_component_style' ) ) {
	/**
	 * The site stylesheets load on every page (inc/blocks.php), so there is nothing to flag.
	 *
	 * @param string $handle Style handle (unused).
	 * @return null
	 */
	function aw_use_component_style( $handle = '' ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		return null;
	}
}
if ( ! function_exists( 'aw_theme_file_uri' ) ) {
	/**
	 * The URL of a file in the theme.
	 *
	 * @param string $path Path inside the theme.
	 * @return string
	 */
	function aw_theme_file_uri( $path = '' ) {
		return get_theme_file_uri( $path );
	}
}
if ( ! function_exists( 'aw_directory_url' ) ) {
	/**
	 * The Directory page address.
	 *
	 * @return string
	 */
	function aw_directory_url() {
		return home_url( '/directory/' );
	}
}
if ( ! function_exists( 'aw_report_url' ) ) {
	/**
	 * The report page address.
	 *
	 * @return string
	 */
	function aw_report_url() {
		return home_url( '/contact/' );
	}
}
if ( ! function_exists( 'kits_private_dir' ) ) {
	/**
	 * The private uploads folder.
	 *
	 * @return string
	 */
	function kits_private_dir() {
		$u = wp_upload_dir();
		return trailingslashit( $u['basedir'] ) . 'kits-private';
	}
}
foreach ( array( 'aw_item_codes', 'aw_open_opportunities_meta_query', 'aw_crm_tag_ids', 'aw_place_states', 'aw_datecards', 'aw_campaign_partners' ) as $kits_shim_fn ) {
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
	/**
	 * The short name of an issuer (no shortening without Kits Core).
	 *
	 * @param string $name Issuer name.
	 * @return string
	 */
	function aw_issuer_short( $name = '' ) {
		return (string) $name;
	}
}
unset( $kits_shim_fn );
