<?php
/**
 * Preset kits-portfolio: work a site shows (client, year, role, link). Schema: CreativeWork.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'   => 'kits_portfolio',
	'title'       => __( 'Portfolio', 'kits-by-wugweb' ),
	'description' => __( 'Work the site shows: client, year, role and a link.', 'kits-by-wugweb' ),
	'args'        => array(
		'labels'    => array(
			'name'                     => __( 'Portfolio', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Portfolio item', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add portfolio item', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit portfolio item', 'kits-by-wugweb' ),
			'view_item'                => __( 'View portfolio item', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search portfolio', 'kits-by-wugweb' ),
			'not_found'                => __( 'No portfolio items found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All portfolio items', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add portfolio item', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New portfolio item', 'kits-by-wugweb' ),
			'view_items'               => __( 'View portfolio items', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No portfolio items found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Portfolio item archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Portfolio item attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into portfolio item', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this portfolio item', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter portfolio items list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'Portfolio items list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'Portfolio items list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Portfolio item published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Portfolio item published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Portfolio item reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Portfolio item scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Portfolio item updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Portfolio item link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to a portfolio item.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'portfolio',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-portfolio',
	),
	'fields'      => array(
		'kits_portfolio_client' => array(
			'label'  => __( 'Client', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_portfolio_year'   => array(
			'label'  => __( 'Year', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_portfolio_role'   => array(
			'label'  => __( 'Role', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_portfolio_link'   => array(
			'label'  => __( 'Link', 'kits-by-wugweb' ),
			'format' => 'url',
		),
	),
	'schema'      => array(
		'type'   => 'CreativeWork',
		'fields' => array(
			'sourceOrganization' => 'kits_portfolio_client',
			'dateCreated'        => 'kits_portfolio_year',
			'url'                => 'kits_portfolio_link',
		),
	),
);
