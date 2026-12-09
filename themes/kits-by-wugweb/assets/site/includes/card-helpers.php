<?php
/**
 * Card helpers for the site layer, without Kits Core: the icon and badge markup (kits_icon, kits_badge), and the
 * source, place and publisher lookups the cards and chips read (aw_*), which pass on to the DirectoryWeb and SourceWeb plugins
 * when they are active. Every name here is declared only when Kits Core is not installed (DirectoryWeb and SourceWeb
 * need Kits Core and declare some of these names too; see inc/site-shims.php). Copied from the
 * Animal Writes staging theme (inc/core/primitives.php, includes/aw-names.php) on 9 Dec 2026: the code is the same, with doc comments
 * added and the duplicate stand-ins left to inc/site-shims.php.
 *
 * @package kits-by-wugweb
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- these names are the site's public helpers that existing callers use; renaming them would break those callers.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Kits Core declares kits_icon and kits_badge unconditionally, and the theme can load before Kits Core does (plugin
// activation loads the theme first), so these stand-ins are declared only when Kits Core is not installed. See
// inc/site-shims.php for the same rule.
$kits_card_core_installed = defined( 'KITS_CORE_LOADED' ) || ( defined( 'WP_PLUGIN_DIR' ) && is_readable( WP_PLUGIN_DIR . '/kits-core/kits-core.php' ) );

if ( ! $kits_card_core_installed && ! function_exists( 'kits_icon' ) ) {
	/**
	 * The icon span for a name (kit-ico--NAME), with an optional extra class.
	 *
	 * @param string $name     Icon name.
	 * @param string $modifier Extra class, optional.
	 * @return string
	 */
	function kits_icon( $name, $modifier = '' ) {
		return '<span class="kit-ico kit-ico--' . esc_attr( $name ) . ( '' !== $modifier ? ' ' . esc_attr( $modifier ) : '' ) . '" aria-hidden="true"></span>';
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'kits_badge' ) ) {
	/**
	 * A badge span (kit-badge--VARIANT) around escaped text.
	 *
	 * @param string $text    Badge text.
	 * @param string $variant Badge variant.
	 * @return string
	 */
	function kits_badge( $text, $variant ) {
		return '<span class="kit-badge kit-badge--' . esc_attr( $variant ) . '">' . esc_html( $text ) . '</span>';
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_favicon_url' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_favicon_url( ...$args ) {
		return function_exists( 'sourceweb_favicon_url' ) ? sourceweb_favicon_url( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_host' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_host( ...$args ) {
		return function_exists( 'sourceweb_host' ) ? sourceweb_host( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_item_place' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_item_place( ...$args ) {
		return function_exists( 'directoryweb_item_place' ) ? directoryweb_item_place( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_item_places' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_item_places( ...$args ) {
		return function_exists( 'directoryweb_item_places' ) ? directoryweb_item_places( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_published_ts' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_published_ts( ...$args ) {
		return function_exists( 'sourceweb_published_ts' ) ? sourceweb_published_ts( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_publisher_of' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_publisher_of( ...$args ) {
		return function_exists( 'sourceweb_publisher_of' ) ? sourceweb_publisher_of( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_publishers' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_publishers( ...$args ) {
		return function_exists( 'sourceweb_publishers' ) ? sourceweb_publishers( ...$args ) : null;
	}
}

if ( ! $kits_card_core_installed && ! function_exists( 'aw_sources_config' ) ) {
	/**
	 * Passes the call to the DirectoryWeb or SourceWeb plugin when it is active; null otherwise.
	 *
	 * @param mixed ...$args Arguments passed on unchanged.
	 * @return mixed
	 */
	function aw_sources_config( ...$args ) {
		return function_exists( 'sourceweb_sources_config' ) ? sourceweb_sources_config( ...$args ) : null;
	}
}
