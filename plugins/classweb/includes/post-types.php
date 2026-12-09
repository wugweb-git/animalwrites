<?php
/**
 * The press post type ("Press coverage"): public, with its own address under /press/ and no archive of its own.
 * The hub at /press-coverage/ is the list. Registered at init priority 4, so the theme copy skips it (post_type_exists guard).
 *
 * @package classweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( post_type_exists( 'aw_press' ) ) {
			return;
		}
		register_post_type(
			'aw_press',
			array(
				'labels'             => array(
					'name'          => 'Press coverage',
					'singular_name' => 'Press item',
					'all_items'     => 'All coverage',
					'add_new'       => 'Add coverage',
					'add_new_item'  => 'Add coverage',
					'edit_item'     => 'Edit press item',
					'menu_name'     => 'Press coverage',
				),
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true, // Its own menu, after Campaigns (as today).
				'menu_icon'          => 'dashicons-megaphone',
				'supports'           => array( 'title', 'thumbnail' ),
				'taxonomies'         => array( 'post_tag' ), // Campaign tags (campaign-*): which campaign the coverage is about.
				'rewrite'            => array(
					'slug'       => 'press',
					'with_front' => true,
				),
				'has_archive'        => false, // /press-coverage/ is the list.
			)
		);
	},
	4
);
