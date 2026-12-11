<?php
/**
 * Preset kits-infographic: a picture with a long text alternative (WCAG 1.1.1), its source and a link to the data.
 * Schema: ImageObject (caption, isBasedOn the data source).
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'   => 'kits_infographic',
	'title'       => __( 'Infographics', 'kits-by-wugweb' ),
	'description' => __( 'Infographics, each with a long text description for people who cannot see the picture, its source and a link to the data.', 'kits-by-wugweb' ),
	'args'        => array(
		'labels'    => array(
			'name'                     => __( 'Infographics', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Infographic', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add infographic', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit infographic', 'kits-by-wugweb' ),
			'view_item'                => __( 'View infographic', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search infographics', 'kits-by-wugweb' ),
			'not_found'                => __( 'No infographics found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All infographics', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add infographic', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New infographic', 'kits-by-wugweb' ),
			'view_items'               => __( 'View infographics', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No infographics found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Infographic archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Infographic attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into infographic', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this infographic', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter infographics list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'Infographics list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'Infographics list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Infographic published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Infographic published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Infographic reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Infographic scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Infographic updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Infographic link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to an infographic.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'infographics',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-chart-pie', // The picture and its long description are fields (one place each), not blocks.
	),
	'fields'      => array(
		'kits_infographic_image'       => array(
			'label'  => __( 'Picture', 'kits-by-wugweb' ),
			'format' => 'attachment',
		),
		'kits_infographic_description' => array(
			'label'  => __( 'Long description (text alternative)', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
		'kits_infographic_source'      => array(
			'label'  => __( 'Source', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_infographic_data_url'    => array(
			'label'  => __( 'Data link', 'kits-by-wugweb' ),
			'format' => 'url',
		),
	),
	'schema'      => array(
		'type'   => 'ImageObject',
		'fields' => array(
			'contentUrl' => 'kits_infographic_image',
			'caption'    => 'kits_infographic_description',
			'isBasedOn'  => 'kits_infographic_data_url',
		),
	),
);
