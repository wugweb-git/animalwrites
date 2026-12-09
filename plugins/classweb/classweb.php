<?php
/**
 * Plugin Name: Classweb
 * Description: The site's shared classifications (places, animals, sources, content types, media usage, linked campaigns) and the press post type. Registered here, not in the theme, so they stay when the theme changes. Slugs are unchanged.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Text Domain: classweb
 *
 * @package classweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CLASSWEB_VERSION', '1.0.0' );

require_once __DIR__ . '/includes/taxonomies.php';
require_once __DIR__ . '/includes/post-types.php';
require_once __DIR__ . '/includes/menu.php';
require_once __DIR__ . '/includes/robots.php';
