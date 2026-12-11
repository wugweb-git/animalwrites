<?php
/**
 * Stand-ins for the Kits Core names the site's content files call, for the no-Kits-Core path. Copied from the
 * staging theme's inc/site-shims.php; the content files were written against it.
 *
 * @package kits-by-wugweb
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- these names are the site's existing public helpers (callers use them); renaming would break them.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Kits Core declares most of the names below, unconditionally, when it loads. A stand-in with the same name makes that
 * load fatal ("Cannot redeclare"). The theme can load before Kits Core does (WP-CLI and the plugin activation check load
 * the active theme first, then include the plugin), so a check on load state cannot prevent it. What can be checked
 * is whether Kits Core is installed at all: when its plugin file is in the plugins folder, no stand-in for a name Kits
 * Core declares is declared, whether Kits Core is active, inactive or not yet loaded. Without Kits Core installed (the
 * staging site) the stand-ins are declared. No eval: each stand-in is a plain function.
 */
$kits_shim_core_installed = aw_kits_core_installed(); // inc/kits-core-present.php: on disk, so it holds while the theme loads before the plugin.

if ( ! $kits_shim_core_installed ) {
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
	// Returns an empty list.
	if ( ! function_exists( 'aw_item_codes' ) ) {
		/**
		 * Stand-in for Kits Core's aw_item_codes(): returns an empty list without Kits Core.
		 *
		 * @return array
		 */
		function aw_item_codes() {
			return array();
		}
	}
	if ( ! function_exists( 'aw_open_opportunities_meta_query' ) ) {
		/**
		 * Stand-in for Kits Core's aw_open_opportunities_meta_query(): returns an empty list without Kits Core.
		 *
		 * @return array
		 */
		function aw_open_opportunities_meta_query() {
			return array();
		}
	}
	if ( ! function_exists( 'aw_crm_tag_ids' ) ) {
		/**
		 * Stand-in for Kits Core's aw_crm_tag_ids(): returns an empty list without Kits Core.
		 *
		 * @return array
		 */
		function aw_crm_tag_ids() {
			return array();
		}
	}
	if ( ! function_exists( 'aw_place_states' ) ) {
		/**
		 * Stand-in for Kits Core's aw_place_states(): returns an empty list without Kits Core.
		 *
		 * @return array
		 */
		function aw_place_states() {
			return array();
		}
	}
	// Returns nothing.
	if ( ! function_exists( 'aw_place_state' ) ) {
		/**
		 * Stand-in for Kits Core's aw_place_state(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function aw_place_state() {
			return null;
		}
	}
	if ( ! function_exists( 'aw_place_district' ) ) {
		/**
		 * Stand-in for Kits Core's aw_place_district(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function aw_place_district() {
			return null;
		}
	}
	if ( ! function_exists( 'aw_place_by_slug' ) ) {
		/**
		 * Stand-in for Kits Core's aw_place_by_slug(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function aw_place_by_slug() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_taxonomy_current' ) ) {
		/**
		 * Stand-in for Kits Core's kits_taxonomy_current(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_taxonomy_current() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_field' ) ) {
		/**
		 * Stand-in for Kits Core's kits_field(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_field() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_item_image' ) ) {
		/**
		 * Stand-in for Kits Core's kits_item_image(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_item_image() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_disclosure' ) ) {
		/**
		 * Stand-in for Kits Core's kits_disclosure(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_disclosure() {
			return null;
		}
	}
	if ( ! function_exists( 'aw_directory_filter' ) ) {
		/**
		 * Stand-in for Kits Core's aw_directory_filter(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function aw_directory_filter() {
			return null;
		}
	}
	if ( ! function_exists( 'aw_is_directory_view' ) ) {
		/**
		 * Stand-in for Kits Core's aw_is_directory_view(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function aw_is_directory_view() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_post_field_output' ) ) {
		/**
		 * Stand-in for Kits Core's kits_post_field_output(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_post_field_output() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_post_field_post_id' ) ) {
		/**
		 * Stand-in for Kits Core's kits_post_field_post_id(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_post_field_post_id() {
			return null;
		}
	}
	if ( ! function_exists( 'kits_post_field_sources' ) ) {
		/**
		 * Stand-in for Kits Core's kits_post_field_sources(): returns nothing without Kits Core.
		 *
		 * @return null
		 */
		function kits_post_field_sources() {
			return null;
		}
	}
}

// Names Kits Core does not declare (checked against plugins/kits-core): no collision possible, so each is defined here whenever it is free.
if ( ! function_exists( 'aw_datecards' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_datecards(), so nothing else provides it. Returns an empty list without Kits Core.
	 *
	 * @return array
	 */
	function aw_datecards() {
		return array();
	}
}
if ( ! function_exists( 'aw_campaign_partners' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_campaign_partners(), so nothing else provides it. Returns an empty list without Kits Core.
	 *
	 * @return array
	 */
	function aw_campaign_partners() {
		return array();
	}
}
if ( ! function_exists( 'aw_campaign_link' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_campaign_link(), so nothing else provides it. Returns nothing without Kits Core.
	 *
	 * @return null
	 */
	function aw_campaign_link() {
		return null;
	}
}
if ( ! function_exists( 'aw_campaign_override_note' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_campaign_override_note(), so nothing else provides it. Returns nothing without Kits Core.
	 *
	 * @return null
	 */
	function aw_campaign_override_note() {
		return null;
	}
}
if ( ! function_exists( 'aw_campaign_band' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_campaign_band(), so nothing else provides it. Returns nothing without Kits Core.
	 *
	 * @return null
	 */
	function aw_campaign_band() {
		return null;
	}
}
if ( ! function_exists( 'aw_camp_dates_state' ) ) {
	/**
	 * Defined here only: Kits Core does not declare aw_camp_dates_state(), so nothing else provides it. Returns nothing without Kits Core.
	 *
	 * @return null
	 */
	function aw_camp_dates_state() {
		return null;
	}
}
