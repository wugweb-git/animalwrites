<?php
/**
 * Noindex for tag archives beyond the first page, and for the sort parameter on tag archives.
 * The URLs stay reachable (follow); only indexing stops. Site layer: the taxonomies and post types come from SCF.
 *
 * @package kits-by-wugweb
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
