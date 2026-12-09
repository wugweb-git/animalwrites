<?php
/**
 * Import the staging wp_blocks listed in manifest.json into this site.
 *
 * Run through WP-CLI from the WordPress root, through apply-blocks-import.sh:
 *   IMPORT_MODE=dry-run wp eval-file import-blocks.php
 *   IMPORT_MODE=apply IMPORT_BACKUP=/path/outside/webroot/backup.json wp eval-file import-blocks.php
 *   IMPORT_MODE=rollback IMPORT_BACKUP=/path/outside/webroot/backup.json wp eval-file import-blocks.php
 *
 * Uses WordPress core only. Does not depend on Kits Core, the theme, or any registry.
 * Never deletes. A block that is created and then rolled back is set to draft.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run through WP-CLI.\n" );
}

$mode   = getenv( 'IMPORT_MODE' ) ? getenv( 'IMPORT_MODE' ) : 'dry-run';
$backup = (string) getenv( 'IMPORT_BACKUP' );
$kit    = __DIR__ . '/blocks';
$manifest_file = __DIR__ . '/manifest.json';
$staging_host = 'https://staging.animalwrites.in';

if ( ! in_array( $mode, array( 'dry-run', 'apply', 'rollback' ), true ) ) {
	WP_CLI::error( 'mode must be dry-run, apply or rollback' );
}

/**
 * Find the local attachment for an uploads path. Matches on directory and file stem with any
 * extension, so a staging size variant (name-768x432.webp) resolves to the original (name.jpg).
 * Resolves by file, not by guid or ID. Fails if zero or several match.
 *
 * @return int|WP_Error Local attachment ID.
 */
function aw_import_attachment_for( $rel ) {
	global $wpdb;
	$dir  = dirname( $rel );
	$stem = preg_replace( '/-\d+x\d+$/', '', pathinfo( $rel, PATHINFO_FILENAME ) );
	$like = $wpdb->esc_like( $dir . '/' . $stem ) . '.%';
	$rows = $wpdb->get_results( $wpdb->prepare(
		"SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s",
		$like
	) );
	$rows = array_values( array_filter( (array) $rows, static function ( $r ) use ( $dir, $stem ) {
		return dirname( $r->meta_value ) === $dir && pathinfo( $r->meta_value, PATHINFO_FILENAME ) === $stem;
	} ) );
	if ( 1 !== count( $rows ) ) {
		return new WP_Error( 'attachment', "attachment for {$rel}: " . count( $rows ) . ' matches' );
	}
	$up = wp_upload_dir();
	if ( ! file_exists( trailingslashit( $up['basedir'] ) . $rows[0]->meta_value ) ) {
		return new WP_Error( 'file', "file missing on this site: {$rows[0]->meta_value}" );
	}
	return (int) $rows[0]->post_id;
}

/**
 * Rewrite one block's markup: staging host to this site, staging attachment IDs to local ones.
 * Returns the rewritten markup, or WP_Error if any image cannot be resolved.
 */
function aw_import_rewrite( $markup, $staging_host ) {
	$errors = array();
	$out    = preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) use ( $staging_host, &$errors ) {
			$tag = $m[0];
			if ( ! preg_match( '/src="' . preg_quote( $staging_host, '/' ) . '\/wp-content\/uploads\/([^"]+)"/', $tag, $s ) ) {
				return $tag;
			}
			$rel = $s[1];
			$id  = preg_match( '/wp-image-(\d+)/', $tag, $i ) ? $i[1] : null;
			$local = aw_import_attachment_for( $rel );
			if ( is_wp_error( $local ) ) {
				$errors[] = $local->get_error_message();
				return $tag;
			}
			$url = wp_get_attachment_url( $local );
			$tag = preg_replace( '/src="[^"]*"/', 'src="' . esc_url( $url ) . '"', $tag, 1 );
			if ( $id ) {
				$tag = str_replace( 'wp-image-' . $id, 'wp-image-' . $local, $tag );
			}
			return $tag;
		},
		$markup
	);
	$out = str_replace( $staging_host, untrailingslashit( home_url() ), $out );
	return empty( $errors ) ? $out : new WP_Error( 'images', implode( '; ', $errors ) );
}

function aw_import_admin_id() {
	$ids = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	return $ids ? (int) $ids[0] : 1;
}

$items = json_decode( (string) file_get_contents( $manifest_file ), true );
if ( ! is_array( $items ) ) {
	WP_CLI::error( 'manifest.json unreadable' );
}

if ( 'rollback' === $mode ) {
	$log = json_decode( (string) file_get_contents( $backup ), true );
	if ( ! is_array( $log ) ) {
		WP_CLI::error( 'backup unreadable: ' . $backup );
	}
	foreach ( $log as $row ) {
		if ( ! empty( $row['created'] ) ) {
			wp_update_post( array( 'ID' => (int) $row['id'], 'post_status' => 'draft' ) );
			WP_CLI::log( "draft (was created by import): {$row['slug']}" );
		} else {
			wp_update_post( array( 'ID' => (int) $row['id'], 'post_content' => wp_slash( $row['content'] ) ) );
			WP_CLI::log( "restored: {$row['slug']}" );
		}
	}
	WP_CLI::success( 'rollback done' );
}

$report = array();
$backup_rows = array();
$failed = false;

foreach ( $items as $item ) {
	$slug = $item['slug'];
	if ( empty( $item['ship'] ) ) {
		$report[] = array( $slug, 'skip', $item['reason'] ?? 'not shipped' );
		continue;
	}
	$markup = (string) file_get_contents( $kit . '/' . $item['file'] );
	$new    = aw_import_rewrite( $markup, $staging_host );
	if ( is_wp_error( $new ) ) {
		$report[] = array( $slug, 'FAIL', $new->get_error_message() );
		$failed   = true;
		continue;
	}
	$existing = get_page_by_path( $slug, OBJECT, 'wp_block' );
	if ( $existing && 'publish' !== $existing->post_status ) {
		$report[] = array( $slug, 'FAIL', 'exists with status ' . $existing->post_status );
		$failed   = true;
		continue;
	}
	if ( $existing ) {
		if ( ! empty( $item['prod_md5'] ) && md5( $existing->post_content ) !== $item['prod_md5'] ) {
			$report[] = array( $slug, 'FAIL', 'live content changed since the audit; re-audit before import' );
			$failed   = true;
			continue;
		}
		if ( md5( $existing->post_content ) === md5( $new ) ) {
			$report[] = array( $slug, 'same', 'identical after rewrite' );
			continue;
		}
		$report[] = array( $slug, 'update', 'id ' . $existing->ID . ', ' . strlen( $existing->post_content ) . ' -> ' . strlen( $new ) . ' bytes' );
		if ( 'apply' === $mode ) {
			$backup_rows[] = array( 'id' => $existing->ID, 'slug' => $slug, 'content' => $existing->post_content, 'created' => false );
			wp_update_post( array( 'ID' => $existing->ID, 'post_content' => wp_slash( $new ) ) );
		}
		continue;
	}
	$report[] = array( $slug, 'create', strlen( $new ) . ' bytes, status publish' );
	if ( 'apply' === $mode ) {
		$id = wp_insert_post( array(
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $item['title'],
			'post_content' => wp_slash( $new ),
			'post_author'  => aw_import_admin_id(),
		), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( "create failed for {$slug}: " . $id->get_error_message() );
		}
		$backup_rows[] = array( 'id' => (int) $id, 'slug' => $slug, 'content' => '', 'created' => true );
	}
}

WP_CLI\Utils\format_items( 'table', $report, array( 'slug', 'action', 'detail' ) );

if ( 'apply' === $mode ) {
	if ( $failed ) {
		WP_CLI::error( 'stopped: one or more blocks failed the checks; nothing was changed for them' );
	}
	if ( '' === $backup ) {
		WP_CLI::error( 'apply needs --backup=<file outside the web root>' );
	}
	if ( false === file_put_contents( $backup, wp_json_encode( $backup_rows, JSON_PRETTY_PRINT ) ) ) {
		WP_CLI::error( 'cannot write backup: ' . $backup );
	}
	wp_cache_flush();
	WP_CLI::success( 'applied. Rollback file: ' . $backup );
} else {
	WP_CLI::success( $failed ? 'dry run found failures; fix before apply' : 'dry run ok. Nothing changed.' );
}
