<?php
/**
 * STAGING ONLY. SCF consolidation for our own types, plus kits_media_type as an SCF taxonomy. Run through scf-apply.sh.
 *
 *   1. Campaign: 7 groups become one tabbed group (group_aw_campaign). Each field keeps its key.
 *   2. Library: 2 groups become one tabbed group (group_aw_legal). Each field keeps its key.
 *   3. Press coverage (group_aw_press) and Linked campaigns (group_kits_campaign): their Local JSON files in acf-json/ are
 *      imported into the database with the same keys, then the JSON files are moved out (the "PHP" registration).
 *   5. kits_media_type: prod's definition (SCF_PROD_TAX) created on staging; prod's terms (SCF_TERMS) copied.
 *
 * Trashed source groups are trashed, never deleted. Env:
 *   SCF_MODE   dry (default: plan and read-only samples) | apply | rollback | verify
 *   SCF_OUT    backup folder, outside the web root (required for apply and rollback)
 *   SCF_PROD_TAX  path to prod's acf-taxonomy-kits_media_type.json (apply)
 *   SCF_TERMS  path to prod's kits_media_type terms JSON: [{name, slug, description}] (apply)
 * Output ends with RESULT:OK or RESULT:FAIL. Nothing is written in dry or verify mode.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 1 );
}

$mode   = getenv( 'SCF_MODE' ) ? getenv( 'SCF_MODE' ) : 'dry';
$out    = (string) getenv( 'SCF_OUT' );
$json   = get_stylesheet_directory() . '/acf-json';
$writes = in_array( $mode, array( 'apply', 'rollback' ), true );

function say( $m ) {
	echo $m . "\n";
}
function fail_now( $m ) {
	say( 'FAIL: ' . $m );
	say( 'RESULT:FAIL' );
	exit( 1 );
}

if ( ! in_array( $mode, array( 'dry', 'apply', 'rollback', 'verify' ), true ) ) {
	fail_now( 'unknown SCF_MODE ' . $mode );
}
if ( false === strpos( home_url(), 'staging.animalwrites.in' ) ) {
	fail_now( 'not staging (' . home_url() . '). Stop.' );
}
if ( ! function_exists( 'acf_get_field_group' ) ) {
	fail_now( 'ACF/SCF is not active' );
}
if ( $writes || 'verify' === $mode ) {
	if ( '' === $out || false !== strpos( $out, '/public_html' ) ) {
		fail_now( 'SCF_OUT must be a backup folder outside the web root' );
	}
}

// Fixed plan. Keys are the live DB/JSON keys on staging (inventory 9 Dec 2026).
$merges = array(
	'campaign' => array(
		'target' => 'group_aw_campaign',
		'title'  => 'Campaign',
		'parts'  => array(
			'group_aw_campaign'          => 'Details',
			'group_aw_campaign_dates'    => 'Dates and state',
			'group_aw_campaign_document' => 'Document',
			'group_aw_campaign_orgs'     => 'Organisations',
			'group_aw_campaign_outcome'  => 'Outcome',
			'group_aw_campaign_share'    => 'Letters and share',
			'group_aw_campaign_social'   => 'Social search terms',
		),
	),
	'library'  => array(
		'target' => 'group_aw_legal',
		'title'  => 'Library',
		'parts'  => array(
			'group_aw_legal'          => 'Source',
			'group_aw_legal_document' => 'Document',
		),
	),
);
$imports = array( 'group_aw_press', 'group_kits_campaign' ); // Local JSON in acf-json/, moved into the DB
$samples = array( 'aw_campaign', 'aw_legal', 'aw_press' );

/** Values of every field on each of 3 sample posts of a type, raw (format false). */
function sample_values( $pt ) {
	$ids = get_posts( array( 'post_type' => $pt, 'post_status' => array( 'publish', 'draft', 'private', 'pending' ), 'numberposts' => 3, 'orderby' => 'ID', 'order' => 'DESC', 'fields' => 'ids', 'no_found_rows' => true ) );
	$res = array();
	foreach ( $ids as $id ) {
		$vals = array();
		foreach ( (array) acf_get_field_groups( array( 'post_type' => $pt ) ) as $g ) {
			foreach ( (array) acf_get_fields( $g ) as $f ) {
				if ( 'tab' === ( $f['type'] ?? '' ) ) {
					continue;
				}
				$vals[ $f['name'] ] = get_field( $f['name'], $id, false );
			}
		}
		ksort( $vals );
		$res[ (string) $id ] = $vals;
	}
	return array( 'ids' => $ids, 'values' => $res );
}

/** Field names each target group must hold after the apply (names from the groups as they are now). */
function expected_names( $merges, $imports ) {
	$exp = array();
	foreach ( $merges as $m ) {
		$names = array();
		foreach ( array_keys( $m['parts'] ) as $k ) {
			$g = acf_get_field_group( $k );
			foreach ( (array) ( $g ? acf_get_fields( $g ) : array() ) as $f ) {
				if ( 'tab' !== ( $f['type'] ?? '' ) ) {
					$names[] = $f['name'];
				}
			}
		}
		$exp[ $m['target'] ] = array_values( array_unique( $names ) );
	}
	foreach ( $imports as $k ) {
		$path = $GLOBALS['json'] . '/' . $k . '.json';
		$d    = is_file( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null;
		$exp[ $k ] = $d ? array_values( array_filter( array_map( fn( $f ) => $f['name'] ?? '', (array) ( $d['fields'] ?? array() ) ) ) ) : array();
	}
	return $exp;
}

/** Create the tab and move the parts' fields into the target group. */
function merge_group( $m, $json ) {
	$target = acf_get_field_group( $m['target'] );
	if ( ! $target ) {
		return "missing target {$m['target']}";
	}
	$order = 0;
	foreach ( $m['parts'] as $src_key => $label ) {
		$tab_key = 'field_tab_' . $src_key;
		acf_update_field(
			array(
				'key'        => $tab_key,
				'label'      => $label,
				'name'       => '',
				'type'       => 'tab',
				'parent'     => $m['target'],
				'placement'  => 'top',
				'endpoint'   => 0,
				'menu_order' => $order++,
			)
		);
		if ( $src_key === $m['target'] ) {
			$fields = acf_get_fields( $target );
		} else {
			$src = acf_get_field_group( $src_key );
			if ( ! $src ) {
				continue; // already merged on an earlier run
			}
			$fields = acf_get_fields( $src );
		}
		foreach ( (array) $fields as $f ) {
			if ( 'tab' === ( $f['type'] ?? '' ) ) {
				continue;
			}
			$f['parent']     = $m['target'];
			$f['menu_order'] = $order++;
			acf_update_field( $f );
		}
		if ( $src_key !== $m['target'] && ( $src = acf_get_field_group( $src_key ) ) ) {
			wp_trash_post( (int) $src['ID'] ); // trashed, never deleted
		}
	}
	$target['title'] = $m['title'];
	acf_update_field_group( $target );
	return null;
}

// ---------- dry, apply, verify: plan and read-only samples ----------
$before = array();
foreach ( $samples as $pt ) {
	$before[ $pt ] = sample_values( $pt );
	say( sprintf( 'SAMPLES %s: posts %s, fields captured %d each', $pt, implode( ',', $before[ $pt ]['ids'] ), count( reset( $before[ $pt ]['values'] ) ?: array() ) ) );
}
$expected = expected_names( $merges, $imports );

if ( 'dry' === $mode || 'verify' === $mode ) {
	foreach ( $merges as $m ) {
		say( sprintf( 'PLAN merge %s -> %s "%s" (%d parts)', implode( ' + ', array_keys( $m['parts'] ) ), $m['target'], $m['title'], count( $m['parts'] ) ) );
	}
	foreach ( $imports as $k ) {
		say( sprintf( 'PLAN import %s (%d fields) from acf-json/%s.json, then move the JSON out', $k, count( $expected[ $k ] ), $k ) );
	}
	say( 'PLAN taxonomy kits_media_type from ' . ( getenv( 'SCF_PROD_TAX' ) ?: '(SCF_PROD_TAX not set)' ) . ', terms from ' . ( getenv( 'SCF_TERMS' ) ?: '(SCF_TERMS not set)' ) );
	say( 'PLAN backup: acf-field-group, acf-field, acf-taxonomy rows and acf-json files to ' . $out );
	say( 'DRY: nothing written.' );
	say( 'RESULT:' . ( 'dry' === $mode ? 'DRY' : 'OK' ) );
	exit( 0 );
}

// ---------- rollback ----------
if ( 'rollback' === $mode ) {
	$rows = json_decode( (string) file_get_contents( $out . '/acf-rows.json' ), true );
	if ( ! is_array( $rows ) ) {
		fail_now( 'no backup rows in ' . $out );
	}
	global $wpdb;
	$types = "'acf-field-group','acf-field','acf-taxonomy'";
	$keep  = array_map( fn( $r ) => (int) $r['ID'], $rows );
	$now   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ($types)" );
	foreach ( array_diff( array_map( 'intval', $now ), $keep ) as $id ) {
		$wpdb->delete( $wpdb->posts, array( 'ID' => $id ) );
	}
	foreach ( $rows as $r ) {
		$wpdb->replace( $wpdb->posts, $r );
	}
	say( 'rows restored: ' . count( $rows ) . ', created rows removed: ' . count( array_diff( array_map( 'intval', $now ), $keep ) ) );
	$files = json_decode( (string) file_get_contents( $out . '/acf-json-files.json' ), true );
	foreach ( glob( $json . '/*.json' ) ?: array() as $f ) {
		if ( ! in_array( basename( $f ), (array) $files['before'], true ) ) {
			unlink( $f );
		}
	}
	foreach ( (array) $files['before'] as $name ) {
		copy( $out . '/acf-json/' . $name, $json . '/' . $name );
	}
	foreach ( glob( $out . '/moved/*.json' ) ?: array() as $f ) {
		copy( $f, $json . '/' . basename( $f ) );
	}
	$terms = json_decode( (string) file_get_contents( $out . '/terms-created.json' ), true );
	foreach ( (array) $terms as $t ) {
		wp_delete_term( (int) $t['term_id'], 'kits_media_type' );
	}
	say( 'terms removed: ' . count( (array) $terms ) );
	say( 'RESULT:OK' );
	exit( 0 );
}

// ---------- apply ----------
if ( ! is_dir( $out ) && ! mkdir( $out, 0700, true ) ) {
	fail_now( 'cannot create ' . $out );
}
global $wpdb;
$types = "'acf-field-group','acf-field','acf-taxonomy'";
$rows  = $wpdb->get_results( "SELECT * FROM {$wpdb->posts} WHERE post_type IN ($types)", ARRAY_A );
file_put_contents( $out . '/acf-rows.json', json_encode( $rows ) );
file_put_contents( $out . '/samples-before.json', json_encode( $before ) );
file_put_contents( $out . '/expected.json', json_encode( $expected ) );
$files_before = array_map( 'basename', glob( $json . '/*.json' ) ?: array() );
mkdir( $out . '/acf-json', 0700, true );
mkdir( $out . '/moved', 0700, true );
foreach ( glob( $json . '/*.json' ) ?: array() as $f ) {
	copy( $f, $out . '/acf-json/' . basename( $f ) );
}
file_put_contents( $out . '/acf-json-files.json', json_encode( array( 'before' => $files_before ) ) );
say( 'BACKUP rows ' . count( $rows ) . ', acf-json files ' . count( $files_before ) . ' -> ' . $out );

foreach ( $merges as $m ) {
	$err = merge_group( $m, $json );
	if ( $err ) {
		fail_now( $err );
	}
	say( 'MERGED ' . $m['target'] );
}
foreach ( $imports as $k ) {
	$path = $json . '/' . $k . '.json';
	$d    = is_file( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null;
	if ( ! $d ) {
		fail_now( 'no Local JSON for ' . $k );
	}
	unset( $d['local'], $d['local_file'], $d['ID'] );
	if ( ! acf_get_field_group( $k ) ) {
		acf_import_field_group( $d );
	}
	rename( $path, $out . '/moved/' . $k . '.json' );
	say( 'IMPORTED ' . $k . ' and moved its JSON out' );
}

// kits_media_type: prod's definition, then prod's terms.
$tax_file = (string) getenv( 'SCF_PROD_TAX' );
$tax      = is_file( $tax_file ) ? json_decode( (string) file_get_contents( $tax_file ), true ) : null;
if ( ! $tax || empty( $tax['taxonomy'] ) ) {
	fail_now( 'SCF_PROD_TAX missing or not a taxonomy definition' );
}
$live = null;
foreach ( (array) acf_get_internal_post_type_posts( 'acf-taxonomy' ) as $p ) {
	if ( ( $p['taxonomy'] ?? '' ) === $tax['taxonomy'] ) {
		$live = $p;
	}
}
if ( ! $live ) {
	unset( $tax['ID'] );
	acf_update_internal_post_type( $tax, 'acf-taxonomy' );
	say( 'CREATED taxonomy ' . $tax['taxonomy'] );
}
if ( ! taxonomy_exists( $tax['taxonomy'] ) ) { // registered for this process so terms can be inserted
	register_taxonomy( $tax['taxonomy'], array( 'attachment' ), array( 'label' => 'Media types', 'hierarchical' => false, 'public' => false, 'show_ui' => true, 'show_in_rest' => false, 'rewrite' => false, 'query_var' => false ) );
}
$terms_in  = is_file( (string) getenv( 'SCF_TERMS' ) ) ? json_decode( (string) file_get_contents( getenv( 'SCF_TERMS' ) ), true ) : array();
$created   = array();
foreach ( (array) $terms_in as $t ) {
	if ( term_exists( $t['slug'], $tax['taxonomy'] ) ) {
		continue;
	}
	$r = wp_insert_term( $t['name'], $tax['taxonomy'], array( 'slug' => $t['slug'], 'description' => $t['description'] ?? '' ) );
	if ( is_wp_error( $r ) ) {
		fail_now( 'term ' . $t['slug'] . ': ' . $r->get_error_message() );
	}
	$created[] = array( 'term_id' => $r['term_id'], 'slug' => $t['slug'] );
}
file_put_contents( $out . '/terms-created.json', json_encode( $created ) );
say( 'TERMS created ' . count( $created ) . ' of ' . count( (array) $terms_in ) );

// ---------- checks ----------
$pass = true;
foreach ( $expected as $target => $names ) {
	$g      = acf_get_field_group( $target );
	$have   = $g ? array_map( fn( $f ) => $f['name'], array_filter( (array) acf_get_fields( $g ), fn( $f ) => 'tab' !== ( $f['type'] ?? '' ) ) ) : array();
	$miss   = array_diff( $names, $have );
	if ( $miss ) {
		$pass = false;
		say( "CHECK {$target}: missing " . implode( ',', $miss ) );
	} else {
		say( "CHECK {$target}: " . count( $names ) . ' fields present' );
	}
}
foreach ( $merges as $m ) {
	foreach ( array_keys( $m['parts'] ) as $src ) {
		if ( $src !== $m['target'] && acf_get_field_group( $src ) && get_post_status( acf_get_field_group( $src )['ID'] ) !== 'trash' ) {
			$pass = false;
			say( "CHECK {$src}: still live after merge" );
		}
	}
}
$after_all = array();
foreach ( $samples as $pt ) {
	$after              = sample_values( $pt );
	$after_all[ $pt ]   = $after;
	if ( $after['ids'] !== $before[ $pt ]['ids'] ) {
		$pass = false;
		say( "CHECK {$pt}: sample posts changed" );
		continue;
	}
	foreach ( $before[ $pt ]['values'] as $id => $vals ) {
		$diff = array();
		foreach ( $vals as $name => $v ) {
			if ( ( $after['values'][ $id ][ $name ] ?? null ) !== $v ) {
				$diff[] = $name;
			}
		}
		if ( $diff ) {
			$pass = false;
			say( "CHECK {$pt} post {$id}: changed " . implode( ',', $diff ) );
		} else {
			say( "CHECK {$pt} post {$id}: " . count( $vals ) . ' values intact' );
		}
	}
}
file_put_contents( $out . '/samples-after.json', json_encode( $after_all ) );
say( 'RESULT:' . ( $pass ? 'OK' : 'FAIL' ) );
exit( $pass ? 0 : 1 );
