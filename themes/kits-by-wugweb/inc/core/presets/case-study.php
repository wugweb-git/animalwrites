<?php
/**
 * Preset kits-case-study: problem, approach, outcome and the figures. Schema: Article.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'   => 'kits_case_study',
	'title'       => __( 'Case studies', 'kits-by-wugweb' ),
	'description' => __( 'Case studies: the problem, the approach, the outcome and the figures.', 'kits-by-wugweb' ),
	'args'        => array(
		'labels'    => array(
			'name'                     => __( 'Case studies', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Case study', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add case study', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit case study', 'kits-by-wugweb' ),
			'view_item'                => __( 'View case study', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search case studies', 'kits-by-wugweb' ),
			'not_found'                => __( 'No case studies found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All case studies', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add case study', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New case study', 'kits-by-wugweb' ),
			'view_items'               => __( 'View case studies', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No case studies found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Case study archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Case study attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into case study', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this case study', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter case studies list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'Case studies list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'Case studies list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Case study published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Case study published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Case study reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Case study scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Case study updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Case study link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to a case study.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'case-studies',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-analytics',
	),
	'fields'      => array(
		'kits_case_study_problem'  => array(
			'label'  => __( 'Problem', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
		'kits_case_study_approach' => array(
			'label'  => __( 'Approach', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
		'kits_case_study_outcome'  => array(
			'label'  => __( 'Outcome', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
		'kits_case_study_figures'  => array(
			'label'  => __( 'Figures', 'kits-by-wugweb' ),
			'format' => 'textarea',
		),
	),
	'schema'      => array(
		'type'   => 'Article',
		'fields' => array(
			'abstract' => 'kits_case_study_outcome',
		),
	),
);
