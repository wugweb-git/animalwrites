<?php
/**
 * Prod -> staging CONTENT sync for Animal Writes. Run through sync.sh, never by hand.
 *
 *   wp --path=STAGING eval-file sync.php plan  out=DIR [fix-manual-refs]
 *   wp --path=STAGING eval-file sync.php apply out=DIR expect=HASH [fix-manual-refs]
 *
 * Production is read through its own mysqli connection in a READ ONLY transaction (credentials from the
 * AW_SRC_DB_* environment that sync.sh fills from prod's wp-config.php). Nothing is ever written to production.
 * "plan" (the default) writes only report files into out=DIR. "apply" recomputes the plan, refuses unless its hash
 * equals expect=HASH (the plan that was reviewed and backed up), then writes to staging in one DB transaction and
 * copies missing upload files (never overwriting).
 *
 * Rules (owner brief, 9 Dec 2026): add prod items staging lacks; update an existing staging item only when prod
 * changed it and staging did not; both changed = conflict, reported, untouched; never delete; never touch staging-only
 * types, users, options, plugin tables, revisions or listings; swap URLs to staging; idempotent; map prod ID -> staging ID.
 *
 * @package AnimalWrites
 */

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.WP.AlternativeFunctions

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

/* ------------------------------------------------------------------ settings ------------------------------------------------------------------ */

// Last ID that is the same row on both sites (measured 9 Dec 2026: every ID <= 35053 has the same post_type and post_date
// on both, except listings migrated aw_listing -> directoryweb_listing; 35054 onwards prod and staging diverge).
const AWS_BOUNDARY = 35053;
// post_date_gmt of prod 35053, the last shared row: staging cannot have edited anything before this moment.
const AWS_CLONE_GMT = '2026-11-28 11:42:22';
// Synced by hand on 9 Dec 2026 (owner: treat as done). prod ID => staging ID.
const AWS_MANUAL_DONE = array(
	38079 => 38079, // aw_campaign animal-rights-india (created).
	31896 => 31896, // aw_campaign rabies-awareness-india (updated).
);
// Content types this sync may add or update. Everything else is reported and left alone.
const AWS_TYPES      = array( 'post', 'page', 'aw_news', 'aw_legal', 'aw_press', 'aw_campaign', 'wp_block' );
const AWS_STATUSES   = array( 'publish', 'private', 'draft', 'pending', 'future' );
const AWS_FROM_URLS  = array( 'https://www.animalwrites.in', 'http://www.animalwrites.in', 'https://animalwrites.in', 'http://animalwrites.in' );
const AWS_TO_URL     = 'https://staging.animalwrites.in';
// Meta keys whose value is a post ID (measured on prod post-clone items). Rewritten through the ID map.
const AWS_ID_META    = array( '_thumbnail_id', 'aw_source_image_att', 'aw_doc_preview', 'aw_cc0_prev', 'aw_merged_into', 'aw_press_logo', 'aw_campaign_share_image', 'aw_campaign_doc', 'aw_campaign_share_post', 'aw_campaign_share_story', 'rank_math_facebook_image_id', 'rank_math_twitter_image_id' );
// Never copied from prod.
const AWS_SKIP_META  = array( '_edit_lock', '_edit_last', '_aw_sync_prod_id', '_aw_sync_prod_modified_gmt', '_aw_imported_from_staging' );
// Block attribute keys that hold post IDs.
const AWS_BLOCK_KEYS = array( 'id', 'ref', 'mediaId', 'imageId', 'attachmentId', 'featuredImageId', 'mediaID' );

/* ------------------------------------------------------------------ helpers ------------------------------------------------------------------ */

$aws_mode = 'plan';
$aws_out  = '';
$aws_hash = '';
$aws_fix  = true; // Default on: the remapped IDs of the two hand-synced campaigns must resolve. Pass no-fix-manual-refs to skip.
foreach ( $args as $a ) {
	if ( 'plan' === $a || 'apply' === $a ) {
		$aws_mode = $a;
	} elseif ( 0 === strpos( $a, 'out=' ) ) {
		$aws_out = substr( $a, 4 );
	} elseif ( 0 === strpos( $a, 'expect=' ) ) {
		$aws_hash = substr( $a, 7 );
	} elseif ( 'fix-manual-refs' === $a ) {
		$aws_fix = true;
	} elseif ( 'no-fix-manual-refs' === $a ) {
		$aws_fix = false;
	} else {
		WP_CLI::error( "Unknown argument $a" );
	}
}
if ( '' === $aws_out || ! is_dir( $aws_out ) ) {
	WP_CLI::error( 'out=DIR must be an existing directory.' );
}
if ( 'apply' === $aws_mode && '' === $aws_hash ) {
	WP_CLI::error( 'apply needs expect=HASH from the reviewed plan.' );
}
if ( false === strpos( home_url(), 'staging.' ) ) {
	WP_CLI::error( 'This must run on STAGING (home is ' . home_url() . ').' );
}

$src = mysqli_init();
foreach ( array( 'AW_SRC_DB_HOST', 'AW_SRC_DB_NAME', 'AW_SRC_DB_USER', 'AW_SRC_DB_PASSWORD', 'AW_SRC_ROOT' ) as $e ) {
	if ( false === getenv( $e ) ) {
		WP_CLI::error( "Missing $e (run through sync.sh)." );
	}
}
if ( getenv( 'AW_SRC_DB_NAME' ) === DB_NAME ) {
	WP_CLI::error( 'Source and staging are the same database.' );
}
if ( ! $src->real_connect( getenv( 'AW_SRC_DB_HOST' ), getenv( 'AW_SRC_DB_USER' ), getenv( 'AW_SRC_DB_PASSWORD' ), getenv( 'AW_SRC_DB_NAME' ) ) ) {
	WP_CLI::error( 'Cannot connect to the production database.' );
}
$src->set_charset( 'utf8mb4' );
// Read-only session and one consistent snapshot: any write attempt on prod fails at the server.
$src->query( 'SET SESSION TRANSACTION READ ONLY' );
if ( ! $src->query( 'START TRANSACTION READ ONLY' ) ) {
	WP_CLI::error( 'Cannot open a read-only transaction on production.' );
}
$src_up = rtrim( getenv( 'AW_SRC_ROOT' ), '/' ) . '/wp-content/uploads';
$dst_up = wp_upload_dir( null, false )['basedir'];

/**
 * Rows from production (SELECT only).
 *
 * @param mysqli $db  Connection.
 * @param string $sql Query.
 * @return array
 */
function aws_q( $db, $sql ) {
	if ( ! preg_match( '/^\s*SELECT\s/i', $sql ) ) {
		WP_CLI::error( 'Only SELECT may run on production.' );
	}
	$r = $db->query( $sql );
	if ( ! $r ) {
		WP_CLI::error( 'Prod query failed: ' . $db->error );
	}
	return $r->fetch_all( MYSQLI_ASSOC );
}

/**
 * Throw (so the transaction rolls back) when a $wpdb write failed.
 *
 * @param int|false $r    Result of $wpdb->insert/update/delete.
 * @param string    $what What was written.
 * @throws Exception When $r is false.
 */
function aws_ok( $r, $what ) {
	if ( false === $r ) {
		throw new Exception( $what . ': ' . $GLOBALS['wpdb']->last_error );
	}
}

/**
 * Comma list of ints for IN ().
 *
 * @param array $ids IDs.
 * @return string
 */
function aws_in( $ids ) {
	$ids = array_map( 'intval', array_values( array_unique( $ids ) ) );
	return $ids ? implode( ',', $ids ) : '0';
}

/**
 * Swap prod URLs to staging in a string or nested array.
 *
 * @param mixed $v Value.
 * @return mixed
 */
function aws_swap( $v ) {
	if ( is_string( $v ) ) {
		foreach ( AWS_FROM_URLS as $f ) {
			$v = str_replace( array( $f, str_replace( '/', '\/', $f ) ), array( AWS_TO_URL, str_replace( '/', '\/', AWS_TO_URL ) ), $v );
		}
		return $v;
	}
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = aws_swap( $x );
		}
	}
	return $v;
}

/**
 * Swap URLs in a raw meta value, keeping serialized data valid.
 *
 * @param string $raw Raw meta_value.
 * @return string
 */
function aws_swap_raw( $raw ) {
	if ( is_serialized( $raw ) ) {
		$u = @unserialize( $raw, array( 'allowed_classes' => false ) ); // phpcs:ignore
		if ( false !== $u || 'b:0;' === $raw ) {
			return serialize( aws_swap( $u ) ); // phpcs:ignore
		}
		return $raw;
	}
	return aws_swap( $raw );
}

/**
 * Map one prod ID. IDs <= boundary are the same on both sites. Records stats.
 *
 * @param int   $id  Prod ID.
 * @param array $ctx Context: map, prod_new (prod IDs > boundary => type), stats (by ref), label.
 * @return int|null Staging ID (int), or null to keep the number as it is.
 */
function aws_map_id( $id, &$ctx ) {
	$id = (int) $id;
	if ( $id <= AWS_BOUNDARY || ! isset( $ctx['prod_new'][ $id ] ) ) {
		return null; // Shared ID, or not a prod post ID at all.
	}
	$ctx['refs'][ $id ] = true;
	if ( isset( $ctx['map'][ $id ] ) ) {
		$ctx['stats'][ $ctx['label'] ] = ( $ctx['stats'][ $ctx['label'] ] ?? 0 ) + 1;
		return $ctx['map'][ $id ];
	}
	$ctx['dangling'][ $id ] = $ctx['prod_new'][ $id ];
	return null;
}

/**
 * Rewrite post-ID references in post_content.
 *
 * @param string $s   Content.
 * @param array  $ctx Context (see aws_map_id).
 * @return string
 */
function aws_rewrite_content( $s, &$ctx ) {
	$one = function ( $label, $num ) use ( &$ctx ) {
		$ctx['label'] = $label;
		$m            = aws_map_id( $num, $ctx );
		return null === $m ? $num : ( is_int( $m ) ? (string) $m : $m );
	};
	// Block comment attributes.
	$s = preg_replace_callback(
		'/<!--\s+wp:([a-z0-9\/_-]+)\s+(\{.*?\})\s+(\/)?-->/s',
		function ( $b ) use ( $one ) {
			$name = $b[1];
			$json = preg_replace_callback(
				'/"(' . implode( '|', AWS_BLOCK_KEYS ) . ')":(\d+)/',
				function ( $m ) use ( $one, $name ) {
					return '"' . $m[1] . '":' . $one( "block $name.{$m[1]}", $m[2] );
				},
				$b[2]
			);
			$json = preg_replace_callback(
				'/"ids":\[([\d,\s]*)\]/',
				function ( $m ) use ( $one, $name ) {
					$ids = array_map( 'trim', explode( ',', $m[1] ) );
					foreach ( $ids as $i => $x ) {
						if ( '' !== $x ) {
							$ids[ $i ] = $one( "block $name.ids", $x );
						}
					}
					return '"ids":[' . implode( ',', $ids ) . ']';
				},
				$json
			);
			return str_replace( $b[2], $json, $b[0] );
		},
		$s
	);
	$s = preg_replace_callback( '/\bwp-image-(\d+)\b/', function ( $m ) use ( $one ) {
		return 'wp-image-' . $one( 'class wp-image-N', $m[1] );
	}, $s );
	$s = preg_replace_callback( '/\bdata-id="(\d+)"/', function ( $m ) use ( $one ) {
		return 'data-id="' . $one( 'attr data-id', $m[1] ) . '"';
	}, $s );
	$s = preg_replace_callback( '/([?&](?:#038;|amp;)?(?:attachment_id|p|page_id)=)(\d+)/', function ( $m ) use ( $one ) {
		return $m[1] . $one( 'link ?p=/attachment_id=', $m[2] );
	}, $s );
	$s = preg_replace_callback( '/(\[gallery[^\]]*\bids=")([\d,\s]+)(")/', function ( $m ) use ( $one ) {
		$ids = array_map( 'trim', explode( ',', $m[2] ) );
		foreach ( $ids as $i => $x ) {
			$ids[ $i ] = $one( 'shortcode gallery ids', $x );
		}
		return $m[1] . implode( ',', $ids ) . $m[3];
	}, $s );
	return $s;
}

/**
 * Rewrite a raw meta value if its key holds a post ID.
 *
 * @param string $key Meta key.
 * @param string $raw Raw value.
 * @param array  $ctx Context.
 * @return string
 */
function aws_rewrite_meta( $key, $raw, &$ctx ) {
	if ( in_array( $key, AWS_ID_META, true ) && preg_match( '/^\d+$/', (string) $raw ) ) {
		$ctx['label'] = "meta $key";
		$m            = aws_map_id( $raw, $ctx );
		return null === $m ? $raw : (string) $m;
	}
	if ( preg_match( '/^\d+$/', (string) $raw ) && (int) $raw > AWS_BOUNDARY && isset( $ctx['prod_new'][ (int) $raw ] ) ) {
		$ctx['unknown'][ $key ] = ( $ctx['unknown'][ $key ] ?? 0 ) + 1; // Looks like an ID in a key we do not know.
	}
	return $raw;
}

/* ------------------------------------------------------------------ read prod ------------------------------------------------------------------ */

global $wpdb;
$types_in  = "'" . implode( "','", AWS_TYPES ) . "'";
$status_in = "'" . implode( "','", AWS_STATUSES ) . "'";
$clone     = AWS_CLONE_GMT;
$b         = AWS_BOUNDARY;

$prod_new = array(); // prod ID > boundary => post_type, for reference detection.
foreach ( aws_q( $src, "SELECT ID, post_type FROM wp_posts WHERE ID > $b" ) as $r ) {
	$prod_new[ (int) $r['ID'] ] = $r['post_type'];
}
$prod_max = $prod_new ? max( array_keys( $prod_new ) ) : AWS_BOUNDARY;

// Everything prod added or changed since the clone, by type and status (for the "left alone" table).
$overview = aws_q( $src, "SELECT post_type, post_status, SUM(ID > $b) AS added, SUM(ID <= $b) AS changed FROM wp_posts WHERE ID > $b OR post_modified_gmt > '$clone' GROUP BY post_type, post_status ORDER BY post_type, post_status" );

// Candidates: new items in scope, and pre-clone items (incl. attachments) prod changed since the clone.
$cands = aws_q( $src, "SELECT * FROM wp_posts WHERE (post_type IN ($types_in) AND ID > $b AND post_status IN ($status_in)) OR (post_type IN ($types_in, 'attachment') AND ID <= $b AND post_modified_gmt > '$clone') ORDER BY ID" );

/**
 * True when synced content mentions this upload by path or by its size-variant stem (conservative: a stem can match a longer name).
 *
 * @param string $blob Concatenated content of synced items.
 * @param string $rel  _wp_attached_file (e.g. 2026/10/aw1-im5-scaled.jpeg).
 */
function aws_url_used( $blob, $rel ) {
	if ( false !== strpos( $blob, 'wp-content/uploads/' . $rel ) ) {
		return true;
	}
	$dir  = dirname( $rel );
	$stem = preg_replace( '/(-scaled)?(-\d+x\d+)?(\.[a-z0-9]+)$/i', '', basename( $rel ) );
	return '' !== $stem && false !== strpos( $blob, 'wp-content/uploads/' . $dir . '/' . $stem );
}

/* ------------------------------------------------------------------ read staging ------------------------------------------------------------------ */

$map      = array(); // prod ID > boundary => staging ID.
$marker_m = array(); // staging ID => prod post_modified_gmt recorded at the last sync.
foreach ( $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key IN ('_aw_sync_prod_id','_aw_sync_prod_modified_gmt')", ARRAY_A ) as $r ) {
	if ( '_aw_sync_prod_id' === $r['meta_key'] ) {
		$map[ (int) $r['meta_value'] ] = (int) $r['post_id'];
	} else {
		$marker_m[ (int) $r['post_id'] ] = $r['meta_value'];
	}
}
foreach ( AWS_MANUAL_DONE as $p => $s ) {
	if ( $p > AWS_BOUNDARY ) {
		$map[ $p ] = $s;
	}
}
// Blocks prod imported from staging on 3 Dec ("_aw_imported_from_staging" = "date:stagingID"): they are staging's own.
$from_staging = array();
foreach ( aws_q( $src, "SELECT post_id, meta_value FROM wp_postmeta WHERE meta_key = '_aw_imported_from_staging'" ) as $r ) {
	$sid = (int) substr( strrchr( $r['meta_value'], ':' ), 1 );
	$ok  = $sid && 'wp_block' === get_post_type( $sid );
	$from_staging[ (int) $r['post_id'] ] = $ok ? $sid : 0;
	if ( $ok && ! isset( $map[ (int) $r['post_id'] ] ) ) {
		$map[ (int) $r['post_id'] ] = $sid;
	}
}

/**
 * Staging row by ID.
 *
 * @param int $id ID.
 * @return array|null
 */
function aws_srow( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( "SELECT ID, post_type, post_status, post_name, post_modified_gmt FROM {$wpdb->posts} WHERE ID = %d", $id ), ARRAY_A );
}

/* ------------------------------------------------------------------ classify ------------------------------------------------------------------ */

$adds      = array(); // prod ID => prod row.
$updates   = array(); // prod ID => array( prod row, staging ID ).
$log       = array(); // rows: type, prod ID, staging ID, action, reason, title.
$counts    = array(); // type => action => n.
$note      = function ( $row, $action, $reason = '', $sid = '' ) use ( &$log, &$counts ) {
	$t = $row['post_type'];
	$counts[ $t ][ $action ] = ( $counts[ $t ][ $action ] ?? 0 ) + 1;
	$log[] = array( $t, (int) $row['ID'], $sid, $action, $reason, mb_substr( (string) $row['post_title'], 0, 70 ), $row['post_status'] );
};
$slug_taken = function ( $type, $slug ) use ( $wpdb ) {
	if ( '' === $slug ) {
		return 0;
	}
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name = %s AND post_status <> 'trash' LIMIT 1", $type, $slug ) );
};

/**
 * Decide update / conflict / nothing for a prod row and its staging counterpart.
 */
$decide = function ( $p, $sid ) use ( &$updates, $note, &$marker_m ) {
	$s = aws_srow( $sid );
	if ( ! $s ) {
		$note( $p, 'skip', 'deleted on staging (never re-added)', $sid );
		return;
	}
	if ( $s['post_type'] !== $p['post_type'] ) {
		$note( $p, 'skip', "RED FLAG: staging $sid is {$s['post_type']}", $sid );
		return;
	}
	if ( $p['post_modified_gmt'] === $s['post_modified_gmt'] || ( isset( $marker_m[ $sid ] ) && $marker_m[ $sid ] === $p['post_modified_gmt'] ) ) {
		$note( $p, 'unchanged', '', $sid );
		return;
	}
	$prod_changed = $p['post_modified_gmt'] > AWS_CLONE_GMT;
	if ( ! $prod_changed ) {
		$note( $p, 'unchanged', 'prod not changed since clone', $sid );
		return;
	}
	if ( 'trash' === $p['post_status'] ) {
		$note( $p, 'skip', 'trashed on prod; staging copy kept', $sid );
		return;
	}
	$staging_clean = $s['post_modified_gmt'] <= AWS_CLONE_GMT || ( isset( $marker_m[ $sid ] ) && $s['post_modified_gmt'] === $marker_m[ $sid ] );
	if ( ! $staging_clean ) {
		$note( $p, 'conflict', "both changed (prod {$p['post_modified_gmt']}, staging {$s['post_modified_gmt']})", $sid );
		return;
	}
	$updates[ (int) $p['ID'] ] = array( $p, $sid );
	$note( $p, 'update', "prod {$p['post_modified_gmt']}", $sid );
};

foreach ( $cands as $p ) {
	$id = (int) $p['ID'];
	if ( isset( AWS_MANUAL_DONE[ $id ] ) ) {
		$note( $p, 'done', 'synced by hand 9 Dec', AWS_MANUAL_DONE[ $id ] );
		continue;
	}
	if ( isset( $from_staging[ $id ] ) ) {
		$note( $p, 'skip', $from_staging[ $id ] ? "came from staging block {$from_staging[$id]}" : 'RED FLAG: came from staging but staging block is gone', $from_staging[ $id ] ?: '' );
		continue;
	}
	if ( $id <= AWS_BOUNDARY ) {
		$decide( $p, $id );
	} elseif ( isset( $map[ $id ] ) ) {
		$decide( $p, $map[ $id ] );
	} else {
		$dup = $slug_taken( $p['post_type'], $p['post_name'] );
		if ( $dup ) {
			$note( $p, 'conflict', "slug '{$p['post_name']}' already used on staging by $dup", $dup );
			continue;
		}
		$adds[ $id ] = $p;
		$note( $p, 'add' );
	}
}

/* ------------------------------------------------------------------ meta, refs and attachments ------------------------------------------------------------------ */

/**
 * Prod meta rows for IDs, grouped by post.
 *
 * @param mysqli $src DB.
 * @param array  $ids IDs.
 * @return array post ID => list of array( key, raw value ).
 */
function aws_meta( $src, $ids ) {
	$out = array();
	foreach ( array_chunk( $ids, 500 ) as $chunk ) {
		foreach ( aws_q( $src, 'SELECT post_id, meta_key, meta_value FROM wp_postmeta WHERE post_id IN (' . aws_in( $chunk ) . ') ORDER BY meta_id' ) as $r ) {
			if ( ! in_array( $r['meta_key'], AWS_SKIP_META, true ) ) {
				$out[ (int) $r['post_id'] ][] = array( $r['meta_key'], $r['meta_value'] );
			}
		}
	}
	return $out;
}

// Dry pass over items to find referenced prod IDs (with a placeholder map so we only collect).
$ctx = array( 'map' => array(), 'prod_new' => $prod_new, 'refs' => array(), 'dangling' => array(), 'stats' => array(), 'unknown' => array(), 'label' => '' );
$item_ids = array_merge( array_keys( $adds ), array_keys( $updates ) );
$meta     = aws_meta( $src, $item_ids );
$scan     = function ( $rows ) use ( &$ctx, &$meta ) {
	foreach ( $rows as $p ) {
		aws_rewrite_content( (string) $p['post_content'], $ctx );
		foreach ( $meta[ (int) $p['ID'] ] ?? array() as $m ) {
			aws_rewrite_meta( $m[0], $m[1], $ctx );
		}
	}
};
$scan( $adds );
$scan( array_column( $updates, 0 ) );
// The two hand-synced campaigns use prod IDs too: their attachments are needed either way.
$manual_rows = aws_q( $src, 'SELECT * FROM wp_posts WHERE ID IN (' . aws_in( array_keys( AWS_MANUAL_DONE ) ) . ')' );
$meta       += aws_meta( $src, array_keys( AWS_MANUAL_DONE ) );
$scan( $manual_rows );

// Attachments: referenced by synced items, or attached (post_parent) to an added item.
$want = array_keys( $ctx['refs'] );
$att_rows = array();
foreach ( array_chunk( $want, 500 ) as $chunk ) {
	foreach ( aws_q( $src, "SELECT * FROM wp_posts WHERE post_type = 'attachment' AND ID IN (" . aws_in( $chunk ) . ')' ) as $r ) {
		$att_rows[ (int) $r['ID'] ] = $r;
	}
}
if ( $adds ) {
	foreach ( aws_q( $src, "SELECT * FROM wp_posts WHERE post_type = 'attachment' AND ID > $b AND post_parent IN (" . aws_in( array_keys( $adds ) ) . ')' ) as $r ) {
		$att_rows[ (int) $r['ID'] ] = $r;
	}
}
ksort( $att_rows );
$att_meta  = aws_meta( $src, array_keys( $att_rows ) );
$meta     += $att_meta;
$files     = array(); // rel path => array( att prod ID, bytes, state ).
$att_adds  = array();
foreach ( $att_rows as $id => $p ) {
	if ( isset( $map[ $id ] ) ) {
		$decide( $p, $map[ $id ] );
		continue;
	}
	$rel = '';
	foreach ( $att_meta[ $id ] ?? array() as $m ) {
		if ( '_wp_attached_file' === $m[0] ) {
			$rel = $m[1];
		}
	}
	// Same file already registered on staging (e.g. uploaded there by hand): map to it instead of adding.
	$have = $rel ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT p.ID FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_wp_attached_file' AND m.meta_value = %s AND p.post_type = 'attachment' LIMIT 1", $rel ) ) : 0;
	if ( $have ) {
		$map[ $id ] = $have;
		$note( $p, 'skip', "file already an attachment on staging ($have); mapped", $have );
		continue;
	}
	$att_adds[ $id ] = $p;
	$note( $p, 'add', $rel );
	// Files: original, every size, and the pre-scaled original.
	$paths = $rel ? array( $rel ) : array();
	foreach ( $att_meta[ $id ] ?? array() as $m ) {
		if ( '_wp_attachment_metadata' === $m[0] ) {
			$md  = is_serialized( $m[1] ) ? @unserialize( $m[1], array( 'allowed_classes' => false ) ) : array(); // phpcs:ignore
			$dir = dirname( $rel );
			foreach ( (array) ( $md['sizes'] ?? array() ) as $sz ) {
				if ( ! empty( $sz['file'] ) ) {
					$paths[] = ( '.' === $dir ? '' : $dir . '/' ) . $sz['file'];
				}
				foreach ( (array) ( $sz['sources'] ?? array() ) as $src_sz ) {
					if ( ! empty( $src_sz['file'] ) ) {
						$paths[] = ( '.' === $dir ? '' : $dir . '/' ) . $src_sz['file'];
					}
				}
			}
			if ( ! empty( $md['original_image'] ) ) {
				$paths[] = ( '.' === $dir ? '' : $dir . '/' ) . $md['original_image'];
			}
		}
	}
	foreach ( array_unique( $paths ) as $rp ) {
		$from = "$src_up/$rp";
		$to   = "$dst_up/$rp";
		if ( ! file_exists( $from ) ) {
			$files[ $rp ] = array( $id, 0, 'missing on prod' );
		} elseif ( file_exists( $to ) ) {
			$files[ $rp ] = array( $id, filesize( $from ), filesize( $to ) === filesize( $from ) ? 'already on staging' : 'RED FLAG: different file on staging (kept)' );
		} else {
			$files[ $rp ] = array( $id, filesize( $from ), 'copy' );
		}
	}
}
$adds_all = $att_adds + $adds; // Attachments first.

// Final pass with the real (dry: placeholder) map, for the reference-rewrite numbers.
$final_map = $map;
foreach ( array_keys( $adds_all ) as $id ) {
	$final_map[ $id ] = 'NEW';
}
$ctx = array( 'map' => $final_map, 'prod_new' => $prod_new, 'refs' => array(), 'dangling' => array(), 'stats' => array(), 'unknown' => array(), 'label' => '' );
$dangling_by = array();
foreach ( array_merge( array_values( $adds_all ), array_column( $updates, 0 ) ) as $p ) {
	$before = $ctx['dangling'];
	$ctx['dangling'] = array();
	aws_rewrite_content( (string) $p['post_content'], $ctx );
	foreach ( $meta[ (int) $p['ID'] ] ?? array() as $m ) {
		aws_rewrite_meta( $m[0], $m[1], $ctx );
	}
	if ( (int) $p['post_parent'] > AWS_BOUNDARY ) {
		$ctx['label'] = 'post_parent';
		aws_map_id( $p['post_parent'], $ctx );
	}
	foreach ( $ctx['dangling'] as $did => $dt ) {
		$dangling_by[] = array( (int) $p['ID'], $p['post_type'], $did, $dt );
	}
	$ctx['dangling'] = $before + $ctx['dangling'];
}
$ref_stats = $ctx['stats'];
$unknown   = $ctx['unknown'];
// Hand-synced campaigns: staging copies hold prod IDs as they were (no remap was done on 9 Dec).
$manual_refs = array();
$manual_fix  = array(); // Staging IDs fix-manual-refs would rewrite (once: marked _aw_sync_refs_fixed afterwards).
foreach ( AWS_MANUAL_DONE as $sid ) {
	if ( get_post_meta( $sid, '_aw_sync_refs_fixed', true ) ) {
		$manual_refs[ $sid ] = 'fixed';
		continue;
	}
	if ( $aws_fix ) {
		$manual_fix[] = $sid;
	}
	$c = array( 'map' => $final_map, 'prod_new' => $prod_new, 'refs' => array(), 'dangling' => array(), 'stats' => array(), 'unknown' => array(), 'label' => '' );
	aws_rewrite_content( (string) get_post_field( 'post_content', $sid, 'raw' ), $c );
	foreach ( get_post_meta( $sid ) as $k => $vals ) {
		foreach ( $vals as $v ) {
			aws_rewrite_meta( $k, $v, $c );
		}
	}
	$manual_refs[ $sid ] = array( array_sum( $c['stats'] ), count( $c['dangling'] ), array_keys( $c['refs'] ) );
}

/* ------------------------------------------------------------------ terms ------------------------------------------------------------------ */

$term_rows = array(); // prod ID => list of term arrays.
$tx_ids    = array_keys( $adds_all + $updates );
foreach ( array_chunk( $tx_ids, 500 ) as $chunk ) {
	foreach ( aws_q( $src, 'SELECT tr.object_id, tt.taxonomy, t.slug, t.name, tt.description, tt.parent FROM wp_term_relationships tr JOIN wp_term_taxonomy tt ON tt.term_taxonomy_id = tr.term_taxonomy_id JOIN wp_terms t ON t.term_id = tt.term_id WHERE tr.object_id IN (' . aws_in( $chunk ) . ')' ) as $r ) {
		$term_rows[ (int) $r['object_id'] ][] = $r;
	}
}
$tax_skip  = array(); // taxonomy => items.
$term_new  = array(); // "tax:slug" => true.
foreach ( $term_rows as $oid => $ts ) {
	foreach ( $ts as $t ) {
		if ( ! taxonomy_exists( $t['taxonomy'] ) ) {
			$tax_skip[ $t['taxonomy'] ] = ( $tax_skip[ $t['taxonomy'] ] ?? 0 ) + 1;
		} elseif ( ! get_term_by( 'slug', $t['slug'], $t['taxonomy'] ) ) {
			$term_new[ $t['taxonomy'] . ':' . $t['slug'] ] = true;
		}
	}
}

/* ------------------------------------------------------------------ plan hash ------------------------------------------------------------------ */

$plan_core = array(
	'adds'    => array_map( function ( $p ) {
		return array( (int) $p['ID'], $p['post_modified_gmt'] );
	}, array_values( $adds_all ) ),
	'updates' => array_map( function ( $u ) {
		return array( (int) $u[0]['ID'], $u[1], $u[0]['post_modified_gmt'] );
	}, array_values( $updates ) ),
	'files'   => array_keys( array_filter( $files, function ( $f ) {
		return 'copy' === $f[2];
	} ) ),
	'terms'   => array_keys( $term_new ),
	'fix'     => $manual_fix,
);
$hash = substr( hash( 'sha256', wp_json_encode( $plan_core ) ), 0, 12 );
$update_sids = array_map( 'intval', array_column( $updates, 1 ) );
$update_sids = array_merge( $update_sids, $manual_fix );
file_put_contents( "$aws_out/touch-$hash.ids", implode( "\n", array_unique( $update_sids ) ) . "\n" );
file_put_contents( "$aws_out/plan-$hash.json", wp_json_encode( $plan_core ) );

/* ------------------------------------------------------------------ report ------------------------------------------------------------------ */

if ( 'plan' === $aws_mode ) {
	$copy_n = 0;
	$copy_b = 0;
	$fstate = array();
	foreach ( $files as $f ) {
		$fstate[ $f[2] ] = ( $fstate[ $f[2] ] ?? 0 ) + 1;
		if ( 'copy' === $f[2] ) {
			++$copy_n;
			$copy_b += $f[1];
		}
	}
	$o   = array();
	$o[] = '# Prod -> staging content sync: dry run';
	$o[] = '';
	$o[] = '- Run: ' . gmdate( 'Y-m-d H:i' ) . ' UTC, read-only on both databases. Plan hash: `' . $hash . '`' . ( $aws_fix ? ' (with fix-manual-refs)' : '' );
	$o[] = '- Clone boundary: IDs <= ' . AWS_BOUNDARY . ' are the same row on both sites; clone time ' . AWS_CLONE_GMT . ' GMT. Prod max ID ' . $prod_max . '.';
	$o[] = '';
	$o[] = '## Actions by type';
	$o[] = '';
	$acts = array( 'add', 'update', 'conflict', 'skip', 'unchanged', 'done' );
	$o[]  = '| type | ' . implode( ' | ', $acts ) . ' |';
	$o[]  = '|---|' . str_repeat( '---:|', count( $acts ) );
	ksort( $counts );
	foreach ( $counts as $t => $c ) {
		$o[] = "| $t | " . implode( ' | ', array_map( function ( $a ) use ( $c ) {
			return $c[ $a ] ?? 0;
		}, $acts ) ) . ' |';
	}
	$o[] = '';
	$o[] = '## ID remap and reference rewrites';
	$o[] = '';
	$o[] = '- New staging IDs for ' . count( $adds_all ) . ' added items (prod IDs are not kept: prod IDs after ' . AWS_BOUNDARY . ' collide with staging rows). Existing mapped prod IDs: ' . count( $map ) . '.';
	$o[] = '- References rewritten in added/updated items: ' . array_sum( $ref_stats );
	ksort( $ref_stats );
	foreach ( $ref_stats as $k => $n ) {
		$o[] = "  - $k: $n";
	}
	$o[] = '- Dangling references (prod ID after the clone that this sync does not bring over; left as is, would point at the wrong staging row): ' . count( $dangling_by );
	foreach ( array_slice( $dangling_by, 0, 40 ) as $d ) {
		$o[] = "  - prod {$d[1]} {$d[0]} -> prod {$d[3]} {$d[2]}";
	}
	if ( $unknown ) {
		$o[] = '- Meta keys not on the ID list whose value looks like a post-clone prod ID (NOT rewritten): ' . wp_json_encode( $unknown );
	}
	$o[] = '- Hand-synced campaigns (9 Dec) on staging still hold prod IDs: ';
	foreach ( $manual_refs as $sid => $mr ) {
		if ( 'fixed' === $mr ) {
			$o[] = "  - staging $sid: already rewritten by an earlier run";
			continue;
		}
		$o[] = "  - staging $sid: {$mr[0]} refs to post-clone prod IDs" . ( $mr[1] ? ", {$mr[1]} not resolvable" : '' ) . ( $mr[2] ? ' (' . implode( ', ', array_slice( $mr[2], 0, 15 ) ) . ')' : '' ) . ( $aws_fix ? ' -> rewritten by this plan' : ' -> left as is (pass fix-manual-refs to rewrite)' );
	}
	$o[] = '';
	$o[] = '## Files';
	$o[] = '';
	$o[] = "- To copy (missing on staging): $copy_n files, " . round( $copy_b / 1048576, 1 ) . ' MB. Never overwritten.';
	foreach ( $fstate as $k => $n ) {
		$o[] = "  - $k: $n";
	}
	foreach ( array_slice( array_filter( $files, function ( $f ) {
		return 'copy' !== $f[2] && 'already on staging' !== $f[2];
	} ), 0, 30, true ) as $rp => $f ) {
		$o[] = "  - $rp (prod attachment {$f[0]}): {$f[2]}";
	}
	$o[] = '';
	$o[] = '## Terms';
	$o[] = '';
	$o[] = '- Terms to create on staging (by slug): ' . count( $term_new ) . ( $term_new ? ' — ' . implode( ', ', array_slice( array_keys( $term_new ), 0, 40 ) ) : '' );
	$o[] = '- Taxonomies not registered on staging (terms skipped): ' . ( $tax_skip ? wp_json_encode( $tax_skip ) : 'none' );
	$o[] = '';
	$o[] = '## Left alone on purpose (prod rows added or changed since the clone)';
	$o[] = '';
	$o[] = '| type | status | added on prod | changed on prod |';
	$o[] = '|---|---|---:|---:|';
	foreach ( $overview as $r ) {
		if ( in_array( $r['post_type'], AWS_TYPES, true ) && in_array( $r['post_status'], AWS_STATUSES, true ) ) {
			continue;
		}
		if ( 'attachment' === $r['post_type'] ) {
			$r['post_status'] .= ' (only referenced ones are synced)';
		}
		$o[] = "| {$r['post_type']} | {$r['post_status']} | {$r['added']} | {$r['changed']} |";
	}
	$unused = count( array_filter( $prod_new, function ( $t ) {
		return 'attachment' === $t;
	} ) ) - count( $att_rows );
	$o[] = '';
	$o[] = "- Post-clone prod attachments not used by any synced item (not copied): $unused";

	// Audit: why each post-clone prod attachment is not copied (see the report).
	// Universe: prod attachments added after the boundary, plus older ones prod changed after the clone (candidates).
	$univ = array_keys( array_filter( $prod_new, function ( $t ) {
		return 'attachment' === $t;
	} ) );
	foreach ( $cands as $c ) {
		if ( 'attachment' === $c['post_type'] ) {
			$univ[] = (int) $c['ID'];
		}
	}
	$att_new_ids = array_values( array_diff( array_unique( $univ ), array_keys( $att_rows ) ) );
	$drop_rows = array();
	foreach ( array_chunk( $att_new_ids, 500 ) as $chunk ) {
		foreach ( aws_q( $src, "SELECT ID, post_parent FROM wp_posts WHERE post_type = 'attachment' AND ID IN (" . aws_in( $chunk ) . ')' ) as $r ) {
			$drop_rows[ (int) $r['ID'] ] = (int) $r['post_parent'];
		}
	}
	$drop_meta = $att_new_ids ? aws_meta( $src, $att_new_ids ) : array();
	$synced_blob = '';
	foreach ( $adds as $p ) {
		$synced_blob .= "\n" . $p['post_content'];
	}
	foreach ( $updates as $u ) {
		$synced_blob .= "\n" . $u[0]['post_content'];
	}
	$synced_prod_ids = array_merge( array_keys( $updates ), array_keys( $adds ) );
	$why = array( 'file already on staging' => array(), 'URL in synced content, no ID (BROKEN-IMAGE RISK)' => array(), 'parent synced, attachment not copied' => array(), 'not referenced by a synced item' => array() );
	foreach ( $drop_rows as $id => $parent ) {
		$rel = '';
		foreach ( $drop_meta[ $id ] ?? array() as $m ) {
			if ( '_wp_attached_file' === $m[0] ) {
				$rel = $m[1];
			}
		}
		$have = $rel ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT p.ID FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_wp_attached_file' AND m.meta_value = %s AND p.post_type = 'attachment' LIMIT 1", $rel ) ) : 0;
		if ( $have ) {
			$why['file already on staging'][] = $id;
		} elseif ( $rel && aws_url_used( $synced_blob, $rel ) ) {
			$why['URL in synced content, no ID (BROKEN-IMAGE RISK)'][] = $id;
		} elseif ( in_array( $parent, $synced_prod_ids, true ) ) {
			$why['parent synced, attachment not copied'][] = $id;
		} else {
			$why['not referenced by a synced item'][] = $id;
		}
	}
	$o[] = '';
	$o[] = '## Attachments: why the other post-clone prod attachments are not copied';
	$o[] = '';
	$o[] = 'Rule: an attachment is copied only when a synced item references its ID (content, block attributes, meta) or when it is attached to an added item. Matching to staging is by _wp_attached_file path, never by GUID (GUIDs carry the domain).';
	$o[] = '';
	$o[] = '| reason | count | first IDs |';
	$o[] = '|---|---:|---|';
	foreach ( $why as $k => $ids ) {
		$o[] = "| $k | " . count( $ids ) . ' | ' . implode( ', ', array_slice( $ids, 0, 20 ) ) . ' |';
	}
	$o[] = '';
	$o[] = 'Prod attachments added or changed after the clone (not counting those copied): ' . count( $att_new_ids ) . '; copied: ' . count( $att_adds ) . '. Universe size ' . count( array_unique( $univ ) ) . '.';
	$o[] = '';
	// wp_block copies: how the 33 were matched.
	$bl_n = 0; $bl_title = 0; $bl_content = 0;
	foreach ( $cands as $p ) {
		$pid = (int) $p['ID'];
		if ( 'wp_block' !== $p['post_type'] || empty( $from_staging[ $pid ] ) ) {
			continue;
		}
		$bl_n++;
		$sb = get_post( $from_staging[ $pid ] );
		if ( $sb && $sb->post_title === $p['post_title'] ) {
			$bl_title++;
		}
		if ( $sb && md5( (string) $sb->post_content ) === md5( aws_swap( (string) $p['post_content'] ) ) ) {
			$bl_content++;
		}
	}
	$o[] = "- wp_block 'copies' matched by prod meta _aw_imported_from_staging = 'date:stagingID' (then checked): $bl_n; same title on staging: $bl_title; same content after domain swap: $bl_content.";
	$o[] = '';
	$o[] = '## Conflicts, skips and red flags (every row)';
	$o[] = '';
	$o[] = '| type | prod ID | staging ID | action | status | reason | title |';
	$o[] = '|---|---:|---:|---|---|---|---|';
	foreach ( $log as $l ) {
		if ( in_array( $l[3], array( 'conflict', 'skip' ), true ) ) {
			$o[] = "| {$l[0]} | {$l[1]} | {$l[2]} | {$l[3]} | {$l[6]} | {$l[4]} | " . str_replace( '|', '/', $l[5] ) . ' |';
		}
	}
	$o[] = '';
	$o[] = '## Updates (every row)';
	$o[] = '';
	foreach ( $log as $l ) {
		if ( 'update' === $l[3] ) {
			$o[] = "- {$l[0]} {$l[1]} ({$l[6]}): {$l[5]} — {$l[4]}";
		}
	}
	$o[] = '';
	$o[] = '## Adds (non-attachment, every row)';
	$o[] = '';
	foreach ( $log as $l ) {
		if ( 'add' === $l[3] && 'attachment' !== $l[0] ) {
			$o[] = "- {$l[0]} {$l[1]} ({$l[6]}): " . str_replace( '|', '/', $l[5] );
		}
	}
	file_put_contents( "$aws_out/report-$hash.md", implode( "\n", $o ) . "\n" );
	$tsv = "type\tprod_id\tstaging_id\taction\treason\ttitle\tstatus\n";
	foreach ( $log as $l ) {
		$tsv .= implode( "\t", array_map( function ( $x ) {
			return str_replace( array( "\t", "\n" ), ' ', (string) $x );
		}, $l ) ) . "\n";
	}
	file_put_contents( "$aws_out/actions-$hash.tsv", $tsv );
	WP_CLI::log( "PLAN $hash adds=" . count( $adds_all ) . ' updates=' . count( $updates ) . " files=$copy_n terms=" . count( $term_new ) );
	WP_CLI::log( "Report: $aws_out/report-$hash.md" );
	$src->rollback();
	return;
}

/* ------------------------------------------------------------------ apply ------------------------------------------------------------------ */

if ( $hash !== $aws_hash ) {
	WP_CLI::error( "Plan changed since review: now $hash, reviewed $aws_hash. Re-run plan and backup." );
}
if ( ! file_exists( "$aws_out/backup-$hash.sql" ) || filesize( "$aws_out/backup-$hash.sql" ) < 1000 ) {
	WP_CLI::error( "No backup-$hash.sql in $aws_out (run sync.sh backup first)." );
}

$wpdb->query( 'START TRANSACTION' );
$done_map = array(); // prod => new staging ID, this run.
try {
	// 1. Insert new rows (parent fixed in step 2).
	$cols = array( 'post_author', 'post_date', 'post_date_gmt', 'post_content', 'post_title', 'post_excerpt', 'post_status', 'comment_status', 'ping_status', 'post_password', 'post_name', 'to_ping', 'pinged', 'post_modified', 'post_modified_gmt', 'post_content_filtered', 'menu_order', 'post_type', 'post_mime_type' );
	foreach ( $adds_all as $id => $p ) {
		$row = array();
		foreach ( $cols as $c ) {
			$row[ $c ] = $p[ $c ];
		}
		if ( ! get_userdata( (int) $p['post_author'] ) ) {
			$row['post_author'] = 1;
		}
		$row['post_parent']   = 0;
		$row['guid']          = aws_swap( $p['guid'] );
		$row['comment_count'] = 0;
		if ( 'attachment' === $p['post_type'] && $slug_taken( 'attachment', $p['post_name'] ) ) {
			$row['post_name'] = wp_unique_post_slug( $p['post_name'], 0, 'inherit', 'attachment', 0 );
		}
		if ( false === $wpdb->insert( $wpdb->posts, $row ) ) {
			throw new Exception( "insert $id: " . $wpdb->last_error );
		}
		$done_map[ $id ] = (int) $wpdb->insert_id;
		$map[ $id ]      = (int) $wpdb->insert_id;
	}
	// 2. Content, parent and meta, with the full map.
	$ctx = array( 'map' => $map, 'prod_new' => $prod_new, 'refs' => array(), 'dangling' => array(), 'stats' => array(), 'unknown' => array(), 'label' => '' );
	$write = function ( $p, $sid, $is_new ) use ( &$ctx, &$meta, $wpdb ) {
		$parent = (int) $p['post_parent'];
		if ( $parent > AWS_BOUNDARY ) {
			$ctx['label'] = 'post_parent';
			$m            = aws_map_id( $parent, $ctx );
			$parent       = null === $m ? 0 : $m;
		}
		$set = array(
			'post_content' => aws_swap( aws_rewrite_content( (string) $p['post_content'], $ctx ) ),
			'post_excerpt' => aws_swap( (string) $p['post_excerpt'] ),
			'post_parent'  => $parent,
		);
		if ( ! $is_new ) {
			foreach ( array( 'post_title', 'post_status', 'post_name', 'post_date', 'post_date_gmt', 'post_modified', 'post_modified_gmt', 'menu_order', 'comment_status', 'ping_status', 'post_password', 'post_mime_type' ) as $c ) {
				$set[ $c ] = $p[ $c ];
			}
			$set['post_excerpt'] = aws_swap( (string) $p['post_excerpt'] );
		}
		if ( false === $wpdb->update( $wpdb->posts, $set, array( 'ID' => $sid ) ) ) {
			throw new Exception( "update $sid: " . $wpdb->last_error );
		}
		// Meta: prod keys replace the same keys on staging when the values differ; staging-only keys stay.
		$by_key = array();
		foreach ( $meta[ (int) $p['ID'] ] ?? array() as $m ) {
			$by_key[ $m[0] ][] = aws_swap_raw( aws_rewrite_meta( $m[0], $m[1], $ctx ) );
		}
		foreach ( $by_key as $k => $vals ) {
			$cur = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s ORDER BY meta_id", $sid, $k ) );
			if ( $cur === $vals ) {
				continue;
			}
			aws_ok( $wpdb->delete( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => $k ) ), "meta delete $sid $k" );
			foreach ( $vals as $v ) {
				aws_ok( $wpdb->insert( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => $k, 'meta_value' => $v ) ), "meta insert $sid $k" );
			}
		}
		aws_ok( $wpdb->delete( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => '_aw_sync_prod_modified_gmt' ) ), "marker $sid" );
		aws_ok( $wpdb->insert( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => '_aw_sync_prod_modified_gmt', 'meta_value' => $p['post_modified_gmt'] ) ), "marker $sid" );
		if ( (int) $p['ID'] > AWS_BOUNDARY && ! $wpdb->get_var( $wpdb->prepare( "SELECT meta_id FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = '_aw_sync_prod_id'", $sid ) ) ) {
			aws_ok( $wpdb->insert( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => '_aw_sync_prod_id', 'meta_value' => (int) $p['ID'] ) ), "map marker $sid" );
		}
	};
	foreach ( $adds_all as $id => $p ) {
		$write( $p, $done_map[ $id ], true );
	}
	foreach ( $updates as $id => $u ) {
		$write( $u[0], (int) $u[1], false );
	}
	// Optional: rewrite prod IDs in the two hand-synced campaigns (content and ID meta only).
	if ( $manual_fix ) {
		foreach ( $manual_fix as $sid ) {
			$c = (string) $wpdb->get_var( $wpdb->prepare( "SELECT post_content FROM {$wpdb->posts} WHERE ID = %d", $sid ) );
			aws_ok( $wpdb->update( $wpdb->posts, array( 'post_content' => aws_rewrite_content( $c, $ctx ) ), array( 'ID' => $sid ) ), "fix content $sid" );
			foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d", $sid ), ARRAY_A ) as $m ) {
				$nv = aws_rewrite_meta( $m['meta_key'], $m['meta_value'], $ctx );
				if ( $nv !== $m['meta_value'] ) {
					aws_ok( $wpdb->update( $wpdb->postmeta, array( 'meta_value' => $nv ), array( 'meta_id' => $m['meta_id'] ) ), "fix meta $sid" );
				}
			}
			aws_ok( $wpdb->insert( $wpdb->postmeta, array( 'post_id' => $sid, 'meta_key' => '_aw_sync_refs_fixed', 'meta_value' => gmdate( 'Y-m-d H:i:s' ) ) ), "fix marker $sid" );
		}
	}
	// 3. Terms (create missing by slug; skip unregistered taxonomies).
	foreach ( $term_rows as $pid => $ts ) {
		$sid    = isset( $done_map[ $pid ] ) ? $done_map[ $pid ] : (int) ( $updates[ $pid ][1] ?? 0 );
		$by_tax = array();
		foreach ( $ts as $t ) {
			if ( ! taxonomy_exists( $t['taxonomy'] ) || ! $sid ) {
				continue;
			}
			$term = get_term_by( 'slug', $t['slug'], $t['taxonomy'] );
			if ( ! $term ) {
				$parent = 0;
				if ( (int) $t['parent'] ) {
					$pr = aws_q( $src, 'SELECT t.slug FROM wp_terms t WHERE t.term_id = ' . (int) $t['parent'] );
					$pt = $pr ? get_term_by( 'slug', $pr[0]['slug'], $t['taxonomy'] ) : null;
					$parent = $pt ? (int) $pt->term_id : 0;
				}
				$made = wp_insert_term( $t['name'], $t['taxonomy'], array( 'slug' => $t['slug'], 'description' => $t['description'], 'parent' => $parent ) );
				if ( is_wp_error( $made ) ) {
					throw new Exception( "term {$t['taxonomy']}:{$t['slug']}: " . $made->get_error_message() );
				}
			}
			$by_tax[ $t['taxonomy'] ][] = $t['slug'];
		}
		foreach ( $by_tax as $tax => $slugs ) {
			$r = wp_set_object_terms( $sid, $slugs, $tax, false );
			if ( is_wp_error( $r ) ) {
				throw new Exception( "terms $sid $tax: " . $r->get_error_message() );
			}
		}
	}
	$wpdb->query( 'COMMIT' );
} catch ( Exception $e ) {
	$wpdb->query( 'ROLLBACK' );
	WP_CLI::error( 'Rolled back, nothing written: ' . $e->getMessage() );
}
foreach ( array_merge( array_values( $done_map ), array_map( 'intval', array_column( $updates, 1 ) ) ) as $sid ) {
	clean_post_cache( $sid );
}
wp_cache_flush();

// 4. Files: copy only when missing; never overwrite.
$copied = 0;
foreach ( $files as $rp => $f ) {
	if ( 'copy' !== $f[2] || file_exists( "$dst_up/$rp" ) ) {
		continue;
	}
	wp_mkdir_p( dirname( "$dst_up/$rp" ) );
	if ( copy( "$src_up/$rp", "$dst_up/$rp" ) ) {
		touch( "$dst_up/$rp", filemtime( "$src_up/$rp" ) );
		++$copied;
		file_put_contents( "$aws_out/copied-$hash.txt", "$rp\n", FILE_APPEND );
	} else {
		WP_CLI::warning( "copy failed: $rp" );
	}
}
// Map file: every prod ID > boundary known on staging.
$all = array();
foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_aw_sync_prod_id'", ARRAY_A ) as $r ) {
	$all[ (int) $r['meta_value'] ] = (int) $r['post_id'];
}
ksort( $all );
file_put_contents( "$aws_out/map.json", wp_json_encode( $all, JSON_PRETTY_PRINT ) );
file_put_contents( "$aws_out/applied-$hash.json", wp_json_encode( array( 'new' => $done_map, 'updated' => array_column( $updates, 1 ) ) ) );
$src->rollback();
WP_CLI::success( 'Applied ' . $hash . ': added ' . count( $done_map ) . ', updated ' . count( $updates ) . ", files copied $copied. Map: $aws_out/map.json" );
