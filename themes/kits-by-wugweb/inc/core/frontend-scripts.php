<?php
/**
 * Front-end scripts the theme prints: share and copy link (share.php). Each loads only where it is used, deferred in the footer,
 * enqueued by the code that prints its markup. window.kitShareCopy (share.js) stays the name other scripts call.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The front-end scripts: handle => file in assets/js/core/.
 *
 * @return array<string,string>
 */
function kits_core_frontend_scripts(): array {
	return array(
		'kits-core-share' => 'share.js',
	);
}

/**
 * Enqueues one of the front-end scripts (deferred, in the footer). Safe to call from a render path as often as the
 * markup is printed: WordPress prints a handle once.
 *
 * @param string $handle One of kits_core_frontend_scripts().
 */
function kits_core_use_script( string $handle ): void {
	$files = kits_core_frontend_scripts();
	if ( ! isset( $files[ $handle ] ) ) {
		return;
	}
	$path = get_theme_file_path( 'assets/js/core/' . $files[ $handle ] );
	if ( ! is_readable( $path ) ) {
		return;
	}
	wp_enqueue_script(
		$handle,
		get_theme_file_uri( 'assets/js/core/' . $files[ $handle ] ),
		array(),
		(string) filemtime( $path ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
