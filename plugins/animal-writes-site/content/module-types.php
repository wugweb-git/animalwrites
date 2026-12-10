<?php
/**
 * The content types the theme used to register itself: the press coverage type, the social posts type (off unless the
 * Social posts module is on, as before) and the volunteer messages type. The code is moved unchanged; the theme keeps the
 * rest of each module (screens, fields, helpers). Loaded by includes/content-model.php, under the same gate as the other
 * content files.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( post_type_exists( 'aw_press' ) || ( function_exists( 'kits_content_type_is_off' ) && kits_content_type_is_off( 'aw_press' ) ) ) {
			return; // SCF's Local JSON (post_type_aw_press.json) registered it first, or the type is switched off.
		}
		register_post_type(
			'aw_press',
			array(
				'labels'       => array( 'name' => 'Press coverage', 'singular_name' => 'Press item', 'all_items' => 'All coverage', 'add_new' => 'Add coverage', 'add_new_item' => 'Add coverage', 'edit_item' => 'Edit press item', 'menu_name' => 'Press coverage' ),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => true, // its own menu, after Campaigns (admin-ia.php menu order)
				'menu_icon'    => 'dashicons-megaphone',
				'supports'     => array( 'title', 'thumbnail' ),
				'taxonomies'   => array( 'post_tag' ), // campaign tags (campaign-*): which campaign the coverage is about; the Media & PR Campaign filter
			)
		);
	}
);

add_action(
	'init',
	function () {
		if ( ! function_exists( 'aw_social_on' ) || ! aw_social_on() ) {
			return;
		}
		register_post_type(
			AW_SOCIAL_TYPE,
			array(
				'labels'              => array(
					'name'               => 'Social posts',
					'singular_name'      => 'Social post',
					'menu_name'          => 'Social posts',
					'all_items'          => 'Social posts',
					'add_new'            => 'Add social post',
					'add_new_item'       => 'Add social post',
					'edit_item'          => 'Edit social post',
					'new_item'           => 'New social post',
					'search_items'       => 'Search social posts',
					'not_found'          => 'No social posts found.',
					'not_found_in_trash' => 'No social posts in Trash.',
				),
				'description'         => 'Other people\'s public posts about a campaign or an item. Shown only inside linked pages.',
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => 'edit.php?post_type=aw_news', // under News, no new top-level menu
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => false, // classic edit screen; no public REST listing
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'supports'            => array( 'title' ),
			)
		);
		if ( defined( 'KITS_CAMPAIGN_LINK' ) ) {
			register_taxonomy_for_object_type( KITS_CAMPAIGN_LINK, AW_SOCIAL_TYPE ); // the same campaign links campaign items use
		}
	},
	11 // after the campaign link taxonomy (5) and the content types (10)
);

add_action(
	'init',
	function () {
		register_post_type(
			'aw_message',
			array(
				'labels'          => array( 'name' => 'Messages', 'singular_name' => 'Message', 'menu_name' => 'Messages' ),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => array( 'aw_volunteer', 'aw_volunteers' ), // administrators only
				'map_meta_cap'    => true,
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			)
		);
	}
);
