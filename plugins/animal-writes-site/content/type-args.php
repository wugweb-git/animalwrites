<?php
/**
 * The has_archive filter for the hub types: a hub is a Page, so the types in the theme's AW_HUBS map (except press, whose
 * archive stays) register with no archive; singles keep their rewrite slug. Moved from the theme's content/hubs.php
 * unchanged. AW_HUBS is the theme's site map and is read at hook time, when the theme has loaded; if it is missing the
 * filter does nothing.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'register_post_type_args',
	function ( $args, $type ) {
		if ( defined( 'AW_HUBS' ) && isset( AW_HUBS[ $type ] ) && 'aw_press' !== $type ) {
			$args['has_archive'] = false; // the hub is a Page; singles keep their rewrite slug
		}
		return $args;
	},
	20,
	2
);
