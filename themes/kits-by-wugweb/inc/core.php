<?php
/**
 * The code that was Kits Core's theme-side part until 29 Nov 2026 (inc/core/): Theme Options and Page Options, site parts,
 * button hover, fonts, primitives, share, speed (performance, joined stylesheets), front-end scripts, media groups, image
 * notes, slugs, Scripts & Pixels and the plain admin table. Loaded in the order Kits Core loaded them.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Kits Core provides these functions when it is installed (live). Load them here only when it is not. The check is the
// one inc/site-shims.php uses (on disk, so it holds while the theme loads before the plugin); do not add another.
if ( defined( 'KITS_CORE_LOADED' ) || ( defined( 'WP_PLUGIN_DIR' ) && is_readable( WP_PLUGIN_DIR . '/kits-core/kits-core.php' ) ) ) {
	return;
}

foreach ( array(
	'admin-table',
	'primitives',
	'share',
	'frontend-scripts',
	'image-context',
	'media-groups',
	'slugs',
	'performance',
	'joined-css',
	'page-options',
	'theme-options',
	'header-footer-scripts',
	'button-hover',
	'site-parts',
	'fonts',
	'taxonomies',
	'presets',
	'content-types',
	'presets-scf',
) as $kits_core_part ) {
	require_once get_template_directory() . '/inc/core/' . $kits_core_part . '.php';
}
unset( $kits_core_part );
