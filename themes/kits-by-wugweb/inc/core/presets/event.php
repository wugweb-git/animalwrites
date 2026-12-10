<?php
/**
 * Preset kits-event: start, end, place and an online address. Dates are shown as d-m-y H:i (kits_preset_date_format); templates
 * print them with kits_date() / kits_datecard(). Schema: Event.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'post_type'   => 'kits_event',
	'title'       => __( 'Events', 'kits-by-wugweb' ),
	'description' => __( 'Events: start, end, place and an online address.', 'kits-by-wugweb' ),
	'args'        => array(
		'labels'    => array(
			'name'                     => __( 'Events', 'kits-by-wugweb' ),
			'singular_name'            => __( 'Event', 'kits-by-wugweb' ),
			'add_new_item'             => __( 'Add event', 'kits-by-wugweb' ),
			'edit_item'                => __( 'Edit event', 'kits-by-wugweb' ),
			'view_item'                => __( 'View event', 'kits-by-wugweb' ),
			'search_items'             => __( 'Search events', 'kits-by-wugweb' ),
			'not_found'                => __( 'No events found.', 'kits-by-wugweb' ),
			'all_items'                => __( 'All events', 'kits-by-wugweb' ),
			'add_new'                  => __( 'Add event', 'kits-by-wugweb' ),
			'new_item'                 => __( 'New event', 'kits-by-wugweb' ),
			'view_items'               => __( 'View events', 'kits-by-wugweb' ),
			'not_found_in_trash'       => __( 'No events found in the Trash.', 'kits-by-wugweb' ),
			'archives'                 => __( 'Event archives', 'kits-by-wugweb' ),
			'attributes'               => __( 'Event attributes', 'kits-by-wugweb' ),
			'insert_into_item'         => __( 'Insert into event', 'kits-by-wugweb' ),
			'uploaded_to_this_item'    => __( 'Uploaded to this event', 'kits-by-wugweb' ),
			'filter_items_list'        => __( 'Filter events list', 'kits-by-wugweb' ),
			'items_list_navigation'    => __( 'Events list navigation', 'kits-by-wugweb' ),
			'items_list'               => __( 'Events list', 'kits-by-wugweb' ),
			'item_published'           => __( 'Event published.', 'kits-by-wugweb' ),
			'item_published_privately' => __( 'Event published privately.', 'kits-by-wugweb' ),
			'item_reverted_to_draft'   => __( 'Event reverted to draft.', 'kits-by-wugweb' ),
			'item_scheduled'           => __( 'Event scheduled.', 'kits-by-wugweb' ),
			'item_updated'             => __( 'Event updated.', 'kits-by-wugweb' ),
			'item_link'                => __( 'Event link', 'kits-by-wugweb' ),
			'item_link_description'    => __( 'A link to an event.', 'kits-by-wugweb' ),
		),
		'rewrite'   => array(
			'slug'       => 'events',
			'with_front' => false,
		),
		'menu_icon' => 'dashicons-calendar-alt',
	),
	'fields'      => array(
		'kits_event_start'      => array(
			'label'  => __( 'Start (DD-MM-YY, optional HH:MM)', 'kits-by-wugweb' ),
			'format' => 'datetime',
		),
		'kits_event_end'        => array(
			'label'  => __( 'End (DD-MM-YY, optional HH:MM)', 'kits-by-wugweb' ),
			'format' => 'datetime',
		),
		'kits_event_place'      => array(
			'label'  => __( 'Place', 'kits-by-wugweb' ),
			'format' => 'text',
		),
		'kits_event_online_url' => array(
			'label'  => __( 'Online address', 'kits-by-wugweb' ),
			'format' => 'url',
		),
	),
	'schema'      => array(
		'type'     => 'Event',
		'fields'   => array(
			'startDate' => 'kits_event_start',
			'endDate'   => 'kits_event_end',
			'location'  => 'kits_event_place',
			'url'       => 'kits_event_online_url',
		),
		'requires' => array( 'startDate' ),
	),
);
