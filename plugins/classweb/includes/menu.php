<?php
/**
 * The Classifications admin menu: one item, one submenu per shared taxonomy (core's own term screens).
 * The theme copy returns early when this file's function exists, so the menu is built once.
 *
 * @package classweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin menu slugs of the shared taxonomies, in menu order.
 *
 * @return string[]
 */
function classweb_menu_taxonomies(): array {
	return array_merge( array_keys( classweb_taxonomies() ), array( 'kits_campaign_link' ) );
}

add_action(
	'admin_menu',
	function () {
		$first = '';
		foreach ( classweb_menu_taxonomies() as $name ) {
			$tax = get_taxonomy( $name );
			if ( ! $tax ) {
				continue;
			}
			$slug = 'edit-tags.php?taxonomy=' . $name;
			if ( '' === $first ) {
				$first = $slug;
				add_menu_page( 'Classifications', 'Classifications', $tax->cap->manage_terms, $slug, '', 'dashicons-tag', 58 );
			}
			add_submenu_page( $first, $tax->labels->name, $tax->labels->name, $tax->cap->manage_terms, $slug );
		}
	},
	20
);
