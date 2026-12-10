<?php
/**
 * Whether Kits Core is installed, for the theme's stand-ins. Kits Core declares its functions unconditionally when it
 * loads, and the theme can load before it (plugin activation loads the active theme first, then includes the plugin),
 * so the check is on disk, not on whether Kits Core has loaded yet. When its plugin file is there, the theme declares
 * none of the names Kits Core declares. Used by inc/core.php, inc/site-shims.php and assets/site/includes/card-helpers.php.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_kits_core_installed' ) ) {
	/**
	 * Whether Kits Core is installed (loaded, or its plugin file is in the plugins folder).
	 *
	 * @return bool
	 */
	function aw_kits_core_installed() {
		return defined( 'KITS_CORE_LOADED' ) || ( defined( 'WP_PLUGIN_DIR' ) && is_readable( WP_PLUGIN_DIR . '/kits-core/kits-core.php' ) );
	}
}
