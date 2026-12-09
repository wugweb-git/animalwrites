<?php
/**
 * Campaign breadcrumbs on the site (staging): two fixes to RankWeb's trail, from the theme, with no plugin change.
 *
 * 1. The Campaign Hub crumb linked to the home page: the campaign type has no archive, so RankWeb's hub link falls back
 *    to home. On a campaign page the crumb after Home links to the campaigns page instead.
 * 2. The Home crumb showed a dot: RankWeb draws Home as an icon it does not have in its icon set (an unknown name draws
 *    a plain dot). The icon is hidden and the word "Home" shown, by one inline style on the page.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'rank_math/frontend/breadcrumb/items',
	function ( $crumbs ) {
		if ( is_admin() || ! is_array( $crumbs ) || count( $crumbs ) < 3 || ! is_singular( 'aw_campaign' ) ) {
			return $crumbs;
		}
		$hub = get_page_by_path( 'campaigns' );
		if ( $hub && 'publish' === $hub->post_status ) {
			$crumbs[1][1] = get_permalink( $hub );
		}
		return $crumbs;
	},
	30
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_register_style( 'aw-breadcrumb-fix', false, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- inline only
		wp_enqueue_style( 'aw-breadcrumb-fix' );
		wp_add_inline_style( 'aw-breadcrumb-fix', '.rankweb-crumbs-home svg{display:none}.rankweb-crumbs-home a::before{content:"Home"}' );
	}
);
