<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/hubs.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_hub_url' ) ) {
function aw_hub_url( $type ) {
	return isset( AW_HUBS[ $type ] ) ? home_url( '/' . AW_HUBS[ $type ][0] . '/' ) : home_url( '/' );
}
}
