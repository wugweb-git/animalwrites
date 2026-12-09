<?php
/**
 * Noindex for tag archive pages beyond the first page, and for the sort parameter on tag archives.
 * The URLs stay reachable (follow); only the indexing is stopped.
 *
 * @package classweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_tag() && ( is_paged() || isset( $_GET['sort'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only, for robots.
			unset( $robots['index'] );
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	},
	20
);
