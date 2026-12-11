<?php
/**
 * Kits by Wugweb — theme setup.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Whether Kits Core is installed (on disk): the one check the stand-ins and inc/core.php share.
require_once get_template_directory() . '/inc/kits-core-present.php';

// A site's own templates, parts, patterns and files (assets/site/, never in the distributed theme): loaded first, where
// a child theme's functions.php would load, so the site's hooks come before the theme's own.
require_once get_template_directory() . '/inc/site-layer.php';

// The theme's code, by purpose (inc/), in the order it runs.
require_once get_template_directory() . '/inc/core.php'; // loads only without Kits Core installed (see the file).
require_once get_template_directory() . '/inc/store.php';
require_once get_template_directory() . '/inc/assets.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/campaign-blocks.php';
require_once get_template_directory() . '/inc/error-page-block.php';
require_once get_template_directory() . '/inc/component-styles.php';
