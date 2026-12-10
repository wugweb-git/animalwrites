<?php
/**
 * Preset kits-testimonial: a quote with the person's name and role, shown only once their consent date is recorded.
 * The consent date is private: not in the REST API and never shown. Schema: Review, and only when the reviewed item
 * is named; otherwise no node.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'     => 'kits_testimonial',
	'title'         => __( 'Testimonials', 'kits-by-wugweb' ),
	'description'   => __( 'Quotes from people, each shown only after the date of their consent is filled in.', 'kits-by-wugweb' ),
	'args'          => array(
		'labels'    => array(
			'name'                     => __( 'Testimonials', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Testimonial', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add testimonial', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit testimonial', 'kits-by-wugweb' ),
			'view_item'                => __( 'View testimonial', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search testimonials', 'kits-by-wugweb' ),
			'not_found'                => __( 'No testimonials found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All testimonials', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add testimonial', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New testimonial', 'kits-by-wugweb' ),
			'view_items'               => __( 'View testimonials', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No testimonials found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Testimonial archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Testimonial attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into testimonial', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this testimonial', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter testimonials list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'Testimonials list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'Testimonials list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Testimonial published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Testimonial published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Testimonial reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Testimonial scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Testimonial updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Testimonial link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to a testimonial.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'testimonials',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-format-quote',
		'template'  => array(
			array( 'core/quote' ),
		),
	),
	'fields'        => array(
		'kits_testimonial_quote'   => array(
			'label'  => __( 'Quote', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
		'kits_testimonial_name'    => array(
			'label'  => __( 'Name', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_testimonial_role'    => array(
			'label'  => __( 'Role', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_testimonial_item'    => array(
			'label'  => __( 'What it is about (product, service or event; for search engines)', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_testimonial_consent' => array(
			'label'   => __( 'Consent date (DD-MM-YY)', 'kits-by-wugweb' ),
			'format'  => 'date',
			'private' => true,
		),
	),
	'consent_field' => 'kits_testimonial_consent',
	'schema'        => array(
		'type'     => 'Review',
		'fields'   => array(
			'reviewBody'   => 'kits_testimonial_quote',
			'author'       => 'kits_testimonial_name',
			'itemReviewed' => 'kits_testimonial_item',
		),
		'requires' => array( 'itemReviewed', 'reviewBody' ),
	),
);
