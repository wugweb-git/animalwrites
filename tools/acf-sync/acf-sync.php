<?php
/**
 * SCF sync: compares the SCF JSON in the repo (source of truth) with the live site, and imports it when asked.
 *
 * Run with: wp eval-file acf-sync.php, with environment variables:
 *   ACF_SRC           directory holding group_*.json, acf-post-type-*.json, acf-taxonomy-*.json (the exported state)
 *   ACF_MODE          dry (default: report only) | apply (write; nothing is deleted)
 *   ACF_LOCATION_MAP  post type renames for location rules on this site, e.g. "directoryweb_listing=aw_listing"
 *
 * Deletion: this script never deletes a field, group, post type, taxonomy, term or post. A field group whose live
 * version has fields the JSON does not list is refused in apply mode and reported, so nothing live is removed.
 *
 * @package kits-by-wugweb
 */

$src  = (string) getenv( 'ACF_SRC' );
$mode = 'apply' === getenv( 'ACF_MODE' ) ? 'apply' : 'dry';

if ( '' === $src || ! is_dir( $src ) ) {
	echo "ERROR: ACF_SRC missing or not a directory\n";
	return;
}
if ( ! function_exists( 'acf_get_field_groups' ) ) {
	echo "ERROR: SCF (ACF) is not loaded\n";
	return;
}

$map = array();
foreach ( explode( ',', (string) getenv( 'ACF_LOCATION_MAP' ) ) as $pair ) {
	if ( false !== strpos( $pair, '=' ) ) {
		list( $from, $to ) = explode( '=', $pair, 2 );
		$map[ trim( $from ) ] = trim( $to );
	}
}

/** Rename post types in group location rules for this site (e.g. the listing type name on prod). */
function acf_sync_map_location( $location, $map ) {
	foreach ( (array) $location as $i => $group ) {
		foreach ( (array) $group as $j => $rule ) {
			if ( isset( $rule['param'], $rule['value'] ) && 'post_type' === $rule['param'] && isset( $map[ $rule['value'] ] ) ) {
				$location[ $i ][ $j ]['value'] = $map[ $rule['value'] ];
			}
		}
	}
	return $location;
}

$log      = array();
$refused  = 0;
$applied  = 0;

// 1. Field groups.
foreach ( glob( $src . '/group_*.json' ) as $file ) {
	$g = json_decode( (string) file_get_contents( $file ), true );
	if ( ! is_array( $g ) || empty( $g['key'] ) ) {
		$log[] = 'SKIP (bad json): ' . basename( $file );
		continue;
	}
	$g['location'] = acf_sync_map_location( $g['location'] ?? array(), $map );
	$fields        = $g['fields'] ?? array();
	unset( $g['fields'] );
	$want_names = array_map( fn( $f ) => $f['name'] ?? '', $fields );

	$live = acf_get_field_group( $g['key'] );
	if ( ! $live ) {
		$log[] = sprintf( 'CREATE group "%s" (%s), %d fields', $g['title'], $g['key'], count( $fields ) );
		if ( 'apply' === $mode ) {
			$g['fields'] = $fields;
			acf_import_field_group( $g );
			$applied++;
		}
		continue;
	}
	$live_names = array_map( fn( $f ) => $f['name'], acf_get_fields( $live ) ?: array() );
	$missing    = array_values( array_diff( $want_names, $live_names ) );
	$prod_only  = array_values( array_diff( $live_names, $want_names ) );
	$log[]      = sprintf( 'GROUP "%s": add %d field(s) [%s]; prod-only kept %d [%s]', $g['title'], count( $missing ), implode( ', ', $missing ), count( $prod_only ), implode( ', ', $prod_only ) );
	if ( $prod_only ) {
		$refused++;
		$log[] = '  REFUSED in apply: the live group has fields the JSON does not list (would be removed by a sync).';
		continue;
	}
	if ( 'apply' === $mode && $missing ) {
		$g['fields'] = $fields;
		acf_import_field_group( $g );
		$applied++;
	}
}

// 2. Post types and taxonomies (SCF internal definitions). Keys and names kept; no change to existing meta.
$internal = array(
	'acf-post-type' => 'post_type',
	'acf-taxonomy'  => 'taxonomy',
);
foreach ( $internal as $type => $name_key ) {
	$live_by_name = array();
	foreach ( (array) acf_get_internal_post_type_posts( $type ) as $p ) {
		$live_by_name[ $p['post_type'] ?? $p['taxonomy'] ?? '' ] = $p;
	}
	foreach ( glob( $src . '/' . $type . '-*.json' ) as $file ) {
		$d = json_decode( (string) file_get_contents( $file ), true );
		if ( ! is_array( $d ) || empty( $d[ $name_key ] ) ) {
			$log[] = 'SKIP (bad json): ' . basename( $file );
			continue;
		}
		$n    = $d[ $name_key ];
		$live = $live_by_name[ $n ] ?? null;
		if ( ! $live ) {
			$log[] = sprintf( 'CREATE %s "%s"', $type, $n );
			if ( 'apply' === $mode ) {
				acf_update_internal_post_type( $d, $type );
				$applied++;
			}
			continue;
		}
		$diffs = array();
		foreach ( array( 'public', 'publicly_queryable', 'show_ui', 'show_in_rest', 'has_archive', 'rewrite' ) as $k ) {
			if ( array_key_exists( $k, $d ) && ( $d[ $k ] !== ( $live[ $k ] ?? null ) ) ) {
				$diffs[] = $k;
			}
		}
		$log[] = sprintf( '%s "%s": %s', $type, $n, $diffs ? 'differs in ' . implode( ', ', $diffs ) : 'same' );
		if ( 'apply' === $mode && $diffs ) {
			$d['ID'] = $live['ID'];
			acf_update_internal_post_type( $d, $type );
			$applied++;
		}
	}
}

// 3. Registered in code (not SCF): report only, so the owner sees what the import does not own.
foreach ( glob( $src . '/acf-post-type-*.json' ) as $file ) {
	$d = json_decode( (string) file_get_contents( $file ), true );
	if ( ! empty( $d['post_type'] ) && post_type_exists( $d['post_type'] ) && ! empty( $d['post_type'] ) ) {
		$log[] = sprintf( 'live post type "%s" exists (SCF or code)', $d['post_type'] );
	}
}

echo strtoupper( $mode ) . " report\n";
echo implode( "\n", $log ) . "\n";
echo "changes applied: {$applied}; groups refused (prod-only fields): {$refused}\n";
