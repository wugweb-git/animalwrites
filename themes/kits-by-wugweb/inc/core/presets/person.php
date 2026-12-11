<?php
/**
 * Preset kits-person: a team member or contributor: role, photo and public profile links. No private data (no phone,
 * email or address fields). Schema: Person (worksFor the site's Organization, added by the SEO plugin).
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'   => 'kits_person',
	'title'       => __( 'People', 'kits-by-wugweb' ),
	'description' => __( 'Team members and contributors: role, photo and public profile links. No private details.', 'kits-by-wugweb' ),
	'args'        => array(
		'labels'    => array(
			'name'                     => __( 'People', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Person', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add person', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit person', 'kits-by-wugweb' ),
			'view_item'                => __( 'View person', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search people', 'kits-by-wugweb' ),
			'not_found'                => __( 'No people found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All people', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add person', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New person', 'kits-by-wugweb' ),
			'view_items'               => __( 'View people', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No people found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Person archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Person attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into person', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this person', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter people list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'People list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'People list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Person published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Person published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Person reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Person scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Person updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Person link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to a person.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'people',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-groups',
	),
	'fields'      => array(
		'kits_person_role'  => array(
			'label'  => __( 'Role', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_person_photo' => array(
			'label'  => __( 'Photo', 'kits-by-wugweb' ),
			'format' => 'attachment',
		),
		'kits_person_links' => array(
			'label'  => __( 'Public profile links (one per line)', 'kits-by-wugweb' ),
			'format' => 'urls',
		),
	),
	'schema'      => array(
		'type'   => 'Person',
		'fields' => array(
			'jobTitle' => 'kits_person_role',
			'image'    => 'kits_person_photo',
		),
	),
);
