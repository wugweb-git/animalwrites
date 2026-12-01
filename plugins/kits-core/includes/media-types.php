<?php
/**
 * Media type: the kind of file (image, vector, icon, video, audio, document, archive, other), from its extension.
 *
 * - Admin only: not public, no REST, no rewrite, no query var, no menu, nothing on the front end.
 * - Not the same as Media usage (kits_media_group): that says what a file is used for, this says what it is.
 * - A new upload gets its type once; the batch (wp kits media-type, or kits_media_type_backfill()) adds the type to files
 *   that have none and never changes one that is set. It is resumable: it only looks at files without a type.
 * - SCF's Local JSON (acf-json/taxonomy_kits_media_type.json) registers the taxonomy first; this code is the fallback.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KITS_MEDIA_TYPE = 'kits_media_type';

/**
 * Extension => type name. The term list the owner approved (1 Dec 2026), plus Other for anything not listed.
 *
 * @return array<string, string>
 */
function kits_media_type_map() {
	$map  = array();
	$sets = array(
		'Image'    => array( 'jpg', 'jpeg', 'png', 'gif', 'avif', 'webp', 'bmp', 'tif', 'tiff', 'heic' ),
		'Vector'   => array( 'svg' ),
		'Icon'     => array( 'ico' ),
		'Video'    => array( 'mp4', 'webm', 'mov', 'm4v', 'ogv', 'avi' ),
		'Audio'    => array( 'mp3', 'wav', 'ogg', 'm4a', 'flac' ),
		'Document' => array( 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'txt', 'csv', 'rtf' ),
		'Archive'  => array( 'zip', 'gz', 'tar', '7z', 'rar' ),
	);
	foreach ( $sets as $name => $exts ) {
		foreach ( $exts as $ext ) {
			$map[ $ext ] = $name;
		}
	}
	return $map;
}

/** The type names, in the order they are listed. */
function kits_media_type_names() {
	return array( 'Image', 'Vector', 'Icon', 'Video', 'Audio', 'Document', 'Archive', 'Other' );
}

/**
 * Type name for a file name. Pure: no WordPress calls.
 *
 * @param string $file File name or path.
 * @return string
 */
function kits_media_type_for( $file ) {
	$ext = strtolower( pathinfo( (string) $file, PATHINFO_EXTENSION ) );
	$map = kits_media_type_map();
	return isset( $map[ $ext ] ) ? $map[ $ext ] : 'Other';
}

/** Register the taxonomy for attachments when SCF has not. */
function kits_media_type_register() {
	if ( taxonomy_exists( KITS_MEDIA_TYPE ) ) {
		return; // SCF's Local JSON registered it first.
	}
	register_taxonomy(
		KITS_MEDIA_TYPE,
		'attachment',
		array(
			'labels'                => array(
				'name'          => 'Media types',
				'singular_name' => 'Media type',
				'menu_name'     => 'Media types',
			),
			'description'           => 'The kind of file, from its extension. Admin only.',
			'public'                => false,
			'show_ui'               => true,
			'show_in_menu'          => false,
			'show_admin_column'     => true,
			'show_in_rest'          => false,
			'hierarchical'          => false,
			'rewrite'               => false,
			'query_var'             => false,
			'show_in_nav_menus'     => false,
			'show_tagcloud'         => false,
			'capabilities'          => array(
				'manage_terms' => 'manage_options',
				'edit_terms'   => 'manage_options',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'upload_files',
			),
			'update_count_callback' => '_update_generic_term_count',
		)
	);
}
add_action( 'init', 'kits_media_type_register', 6 );

/** SCF's JSON cannot carry a callback: add the generic term count (counts files of any status) to the taxonomy SCF registers. */
add_filter(
	'acf/taxonomy/registration_args',
	function ( $args, $post ) {
		if ( is_array( $post ) && isset( $post['taxonomy'] ) && KITS_MEDIA_TYPE === $post['taxonomy'] ) {
			$args['update_count_callback'] = '_update_generic_term_count';
		}
		return $args;
	},
	10,
	2
);

/**
 * Give a file its type when it has none. Adds only.
 *
 * @param int $attachment_id Attachment ID.
 * @return bool True when a type was added.
 */
function kits_media_type_assign( $attachment_id ) {
	if ( ! taxonomy_exists( KITS_MEDIA_TYPE ) ) {
		return false;
	}
	$existing = wp_get_object_terms( $attachment_id, KITS_MEDIA_TYPE, array( 'fields' => 'ids' ) );
	if ( is_wp_error( $existing ) || ! empty( $existing ) ) {
		return false;
	}
	$name = kits_media_type_for( (string) get_attached_file( $attachment_id ) );
	$term = term_exists( $name, KITS_MEDIA_TYPE );
	if ( ! $term ) {
		$term = wp_insert_term( $name, KITS_MEDIA_TYPE );
	}
	if ( is_wp_error( $term ) ) {
		return false;
	}
	$term_id = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	return ! is_wp_error( wp_set_object_terms( $attachment_id, array( $term_id ), KITS_MEDIA_TYPE, false ) );
}
add_action( 'add_attachment', 'kits_media_type_assign', 25 );

/**
 * One batch for existing files: files without a type, in ID order, after $after_id. Adds only; run it again to continue.
 *
 * @param int $limit    Files per batch.
 * @param int $after_id Continue after this attachment ID.
 * @param bool $dry_run Count only.
 * @return array{done:int,last_id:int,left:int,by_type:array<string,int>}
 */
function kits_media_type_backfill( $limit = 200, $after_id = 0, $dry_run = false ) {
	global $wpdb;
	$out = array(
		'done'    => 0,
		'last_id' => (int) $after_id,
		'left'    => 0,
		'by_type' => array(),
	);
	if ( ! taxonomy_exists( KITS_MEDIA_TYPE ) ) {
		return $out;
	}
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT p.ID FROM {$wpdb->posts} p
			 WHERE p.post_type = 'attachment' AND p.ID > %d
			 AND NOT EXISTS ( SELECT 1 FROM {$wpdb->term_relationships} tr
			   JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = %s
			   WHERE tr.object_id = p.ID )
			 ORDER BY p.ID ASC LIMIT %d",
			(int) $after_id,
			KITS_MEDIA_TYPE,
			(int) $limit
		)
	);
	foreach ( $ids as $id ) {
		$id   = (int) $id;
		$name = kits_media_type_for( (string) get_attached_file( $id ) );
		if ( ! isset( $out['by_type'][ $name ] ) ) {
			$out['by_type'][ $name ] = 0;
		}
		++$out['by_type'][ $name ];
		if ( ! $dry_run ) {
			kits_media_type_assign( $id );
		}
		++$out['done'];
		$out['last_id'] = $id;
	}
	return $out;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Add the Media type to files that have none. Adds only; run again to continue.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Count by type, change nothing.
	 *
	 * [--batch=<n>]
	 * : Files per round. Default 200.
	 */
	WP_CLI::add_command(
		'kits media-type',
		function ( $args, $assoc ) {
			$dry   = isset( $assoc['dry-run'] );
			$batch = isset( $assoc['batch'] ) ? max( 1, (int) $assoc['batch'] ) : 200;
			$after = 0;
			$total = array();
			do {
				$r     = kits_media_type_backfill( $batch, $after, $dry );
				$after = $r['last_id'];
				foreach ( $r['by_type'] as $name => $n ) {
					$total[ $name ] = ( isset( $total[ $name ] ) ? $total[ $name ] : 0 ) + $n;
				}
			} while ( $r['done'] > 0 );
			ksort( $total );
			foreach ( $total as $name => $n ) {
				WP_CLI::log( sprintf( '%-10s %d', $name, $n ) );
			}
			WP_CLI::success( ( $dry ? 'Dry run: ' : 'Added: ' ) . array_sum( $total ) . ' files.' );
		}
	);
}
