<?php
/**
 * Media group: a label for every attachment (favicon, logo, news image ...) as a core taxonomy.
 *
 * - The Media list gets a filterable "Media group" column and groups can be assigned through the REST API
 *   (/wp/v2/media-groups).
 * - The taxonomy is never public: no rewrite, no query var, not in menus.
 * - A new upload gets a group from its title, file name, type and parent, once; an existing assignment is never changed.
 * Moved from Animal Writes Core on 18 Nov 2026. The taxonomy name is KITS_MEDIA_GROUP when the site defines it (Tools →
 * Taxonomy rename), else aw_media_group, the name it has on the live site.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Name of the Media group taxonomy: KITS_MEDIA_GROUP when defined, else the active name (kits_media_group since the rename ran on live, 18 Nov 2026). */
function kits_media_group_taxonomy() {
	if ( defined( 'KITS_MEDIA_GROUP' ) ) {
		return (string) KITS_MEDIA_GROUP;
	}
	return function_exists( 'kits_taxonomy_current' ) ? (string) kits_taxonomy_current( 'kits_media_group' ) : 'kits_media_group';
}

/** Register the Media group taxonomy for attachments. */
function kits_media_group_register() {
	kits_taxonomy_drop_scf_copy( 'kits_media_group' );
	if ( taxonomy_exists( kits_media_group_taxonomy() ) ) {
		return; // SCF's Local JSON (acf-json/taxonomy_kits_media_group.json) registered it first.
	}
	register_taxonomy(
		kits_media_group_taxonomy(),
		'attachment',
		array(
			'labels'               => array(
				'name'          => 'Media usage', // owner, 1 Dec 2026: what a file is used for. The key kits_media_group and the REST base media-groups stay.
				'singular_name' => 'Media usage',
				'menu_name'     => 'Media usage',
			),
			'description'           => 'What a file is used for: a page, a resource, an opportunity, a profile, a share image, a document or a logo.',
			'public'                => false,
			'show_ui'               => true,
			'show_admin_column'     => true,
			'show_in_rest'          => true,
			'rest_base'             => 'media-groups',
			'hierarchical'          => false,
			'rewrite'               => false,
			'query_var'             => false,
			'show_in_nav_menus'     => false,
			'show_tagcloud'         => false,
			'update_count_callback' => '_update_generic_term_count',
		)
	);
}
add_action( 'init', 'kits_media_group_register' );

/** SCF's JSON cannot carry a callback: add the generic term count (counts files of any status) to the taxonomy SCF registers. */
add_filter(
	'acf/taxonomy/registration_args',
	function ( $args, $post ) {
		if ( is_array( $post ) && isset( $post['taxonomy'] ) && kits_media_group_taxonomy() === $post['taxonomy'] ) {
			$args['update_count_callback'] = '_update_generic_term_count';
		}
		return $args;
	},
	10,
	2
);

/**
 * Name of the group for a file, by the first matching rule. Pure: no WordPress calls.
 *
 * @param string $title       Attachment title.
 * @param string $file        File name (with or without a path).
 * @param string $mime        MIME type.
 * @param string $parent_type Post type of the parent, or an empty string.
 * @param bool   $is_profile  The parent is a Resource tagged profile (a person's page).
 * @return string
 */
function kits_media_group_for( $title, $file, $mime, $parent_type, $is_profile = false ) {
	$title = trim( (string) $title );
	$base  = pathinfo( basename( (string) $file ), PATHINFO_FILENAME );

	if ( 0 === stripos( $title, 'Favicon:' ) ) {
		return 'Favicon';
	}
	if ( 0 === stripos( $title, 'Email banner' ) ) {
		return 'Email banner';
	}
	if ( ' logo' === strtolower( substr( $title, -5 ) ) || 0 === stripos( $title, 'Logo:' ) ) {
		return 'Logo';
	}
	if ( '-source' === substr( $base, -7 ) ) {
		return 'News image';
	}
	if ( '-share' === substr( $base, -6 ) || 0 === stripos( $title, 'Share image' ) ) {
		return 'Share image'; // the picture a page shares (Rank Math / Open Graph), by its name
	}
	if ( 'aw_listing' === $parent_type ) {
		return 'Listing photo';
	}
	if ( 'aw_legal' === $parent_type ) {
		return 'Library document';
	}
	if ( 'aw_press' === $parent_type ) {
		return 'Press image';
	}
	if ( 'aw_opportunity' === $parent_type ) {
		return 'Opportunity image';
	}
	if ( preg_match( '/^Animal Writes campaign photo/i', $title ) || 0 === strpos( $base, 'aw1-im' ) ) {
		return 'Campaign photo';
	}
	if ( 0 === strpos( $base, 'photo-' ) || preg_match( '/^\d\d_/', $base ) ) {
		return 'Stock photo';
	}
	if ( 'application/pdf' === $mime ) {
		return 'Library document'; // the earlier Document group is merged into this one (owner, 1 Dec 2026)
	}
	if ( 'post' === $parent_type ) {
		return $is_profile ? 'Profile photo' : 'Resource image';
	}
	if ( 'page' === $parent_type ) {
		return 'Page image';
	}
	return 'Other';
}

/**
 * Give a new attachment its group, unless it already has one. Runs after the title auto-fill (priority 10).
 *
 * @param int $attachment_id Attachment ID.
 */
function kits_media_group_assign( $attachment_id ) {
	if ( wp_get_object_terms( $attachment_id, kits_media_group_taxonomy(), array( 'fields' => 'ids' ) ) ) {
		return;
	}
	$post   = get_post( $attachment_id );
	$file   = (string) get_attached_file( $attachment_id );
	$parent = ( $post && $post->post_parent ) ? (string) get_post_type( $post->post_parent ) : '';
	$is_pro = $post && $post->post_parent && 'post' === $parent && ( function_exists( 'kits_is_profile' ) ? kits_is_profile( $post->post_parent ) : has_term( 'profile', 'post_tag', $post->post_parent ) );
	$name   = kits_media_group_for( $post ? $post->post_title : '', basename( $file ), $post ? $post->post_mime_type : '', $parent, (bool) $is_pro );
	wp_set_object_terms( $attachment_id, $name, kits_media_group_taxonomy() );
}
add_action( 'add_attachment', 'kits_media_group_assign', 20 );
