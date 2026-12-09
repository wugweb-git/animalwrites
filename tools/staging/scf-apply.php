<?php
/**
 * STAGING ONLY. SCF consolidation for our own types, plus kits_media_type as an SCF taxonomy. Run through scf-apply.sh.
 *
 *   1. Campaign: 7 groups become one tabbed group (group_aw_campaign). Each field keeps its key.
 *   2. Library: 2 groups become one tabbed group (group_aw_legal). Each field keeps its key.
 *   3. Press coverage (group_aw_press) and Linked campaigns (group_kits_campaign): their Local JSON files in acf-json/ are
 *      imported into the database with the same keys, then the JSON files are moved out (the "PHP" registration).
 *   4. Plugin-owned items (plugin gets the first vote): the planweb_entry post type and the planweb_type, planweb_channel,
 *      planweb_owner taxonomies are set to acf-disabled when PlanWeb is on (planweb_on()). Every other plugin-owned row is
 *      FLAGGED and left alone (see $flags). Nothing is deleted and no meta is touched.
 *   5. kits_media_type: prod's definition (SCF_PROD_TAX) created on staging; prod's terms (SCF_TERMS) copied. No plugin in
 *      this repo registers it, so it stays.
 *
 * Trashed source groups are trashed, never deleted. Env:
 *   SCF_SKIP   comma list of retire-row names to leave alone (for example taxonomy_planweb_owner)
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
if ( $writes || 'verify' === $mode ) {
	if ( '' === $out || false !== strpos( $out, '/public_html' ) ) {
		fail_now( 'SCF_OUT must be a backup folder outside the web root' );
	}
}

// ---------- rollback ----------
if ( 'rollback' === $mode ) {
	$rows = json_decode( (string) file_get_contents( $out . '/acf-rows.json' ), true );
	if ( ! is_array( $rows ) ) {
		fail_now( 'no backup rows in ' . $out );
	}
	global $wpdb;
	$types = "'acf-field-group','acf-field','acf-post-type','acf-taxonomy'";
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
	// The import originals, copied before any import. Not the moved/ copies: ACF re-saved them during the import.
	foreach ( array( 'group_aw_press', 'group_kits_campaign' ) as $k ) {
		if ( is_file( $out . '/import-originals/' . $k . '.json' ) ) {
			copy( $out . '/import-originals/' . $k . '.json', $json . '/' . $k . '.json' );
			say( 'restored import original ' . $k . '.json' );
		}
	}
	$terms = is_file( $out . '/terms-created.json' ) ? json_decode( (string) file_get_contents( $out . '/terms-created.json' ), true ) : array();
	foreach ( (array) $terms as $t ) {
		wp_delete_term( (int) $t['term_id'], 'kits_media_type' );
	}
	say( 'terms removed: ' . count( (array) $terms ) );
	say( 'RESULT:OK' );
	exit( 0 );
}

/** The published DB group with this key, read from the DB. acf_get_field_group() by key can return the Local JSON copy (ID 0). */
function group_db( $key ) {
	global $wpdb;
	$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'acf-field-group' AND post_name = %s AND post_status = 'publish' LIMIT 1", $key ) );
	return $id ? acf_get_field_group( $id ) : false;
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
// Home card: a tab with four optional text fields added to the merged Campaign group. New keys; no data is written.
$home_card = array(
	'aw_campaign_sc_case'         => 'Case',
	'aw_campaign_sc_heading_open' => 'Heading while open',
	'aw_campaign_sc_heading_past' => 'Heading after close',
	'aw_campaign_sc_line'         => 'Line',
);
$imports = array( 'group_aw_press', 'group_kits_campaign' ); // Local JSON in acf-json/, moved into the DB
$samples = array( 'aw_campaign', 'aw_legal', 'aw_press' );
// SCF_SKIP=<comma list of retire-row names> leaves those rows as they are at run time (for example taxonomy_planweb_owner).
$skip = array_values( array_filter( array_map( 'trim', explode( ',', (string) getenv( 'SCF_SKIP' ) ) ) ) );

// Item 4: plugin-owned rows. Each one's proof is the plugin's own registration in this repo.
$retire = array(
	array( 'kind' => 'acf-post-type', 'post_name' => 'post_type_planweb_entry', 'type' => 'planweb_entry', 'guard' => 'planweb_on', 'proof' => 'plugins/planweb/includes/store.php:30 register_post_type(PLANWEB_TYPE); gated by planweb_on() at store.php:27-29', 'plugin_args' => array( 'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true, 'show_ui' => false, 'show_in_nav_menus' => false, 'show_in_rest' => true, 'rest_base' => 'planweb-entries', 'rewrite' => false, 'query_var' => false, 'has_archive' => false, 'can_export' => true, 'delete_with_user' => false, 'capability_type' => array( 'planweb_entry', 'planweb_entries' ), 'map_meta_cap' => true, 'supports' => array( 'title', 'editor', 'revisions', 'custom-fields' ) ) ),
	array( 'kind' => 'acf-taxonomy', 'post_name' => 'taxonomy_planweb_type', 'type' => 'planweb_type', 'guard' => 'planweb_on', 'proof' => 'plugins/planweb/includes/store.php:55 register_taxonomy over PLANWEB_TAXONOMIES (store.php:19)', 'plugin_args' => array( 'object_type' => array( 'planweb_entry' ), 'public' => false, 'publicly_queryable' => false, 'show_ui' => false, 'show_in_rest' => true, 'hierarchical' => false, 'rewrite' => false, 'query_var' => false, 'capabilities' => array( 'manage_terms' => 'manage_options', 'edit_terms' => 'manage_options', 'delete_terms' => 'manage_options', 'assign_terms' => 'edit_planweb_entries' ) ) ),
	array( 'kind' => 'acf-taxonomy', 'post_name' => 'taxonomy_planweb_channel', 'type' => 'planweb_channel', 'guard' => 'planweb_on', 'proof' => 'plugins/planweb/includes/store.php:55 register_taxonomy over PLANWEB_TAXONOMIES (store.php:20)', 'plugin_args' => array( 'object_type' => array( 'planweb_entry' ), 'public' => false, 'publicly_queryable' => false, 'show_ui' => false, 'show_in_rest' => true, 'hierarchical' => false, 'rewrite' => false, 'query_var' => false, 'capabilities' => array( 'manage_terms' => 'manage_options', 'edit_terms' => 'manage_options', 'delete_terms' => 'manage_options', 'assign_terms' => 'edit_planweb_entries' ) ) ),
	array( 'kind' => 'acf-taxonomy', 'post_name' => 'taxonomy_planweb_owner', 'type' => 'planweb_owner', 'guard' => 'planweb_on', 'proof' => 'plugins/planweb/includes/store.php:55 register_taxonomy over PLANWEB_TAXONOMIES (store.php:21)', 'plugin_args' => array( 'object_type' => array( 'planweb_entry' ), 'public' => false, 'publicly_queryable' => false, 'show_ui' => false, 'show_in_rest' => true, 'hierarchical' => false, 'rewrite' => false, 'query_var' => false, 'capabilities' => array( 'manage_terms' => 'manage_options', 'edit_terms' => 'manage_options', 'delete_terms' => 'manage_options', 'assign_terms' => 'edit_planweb_entries' ) ) ),
);
// Plugin-owned rows that stay SCF rows, with the reason. Not retired by this script.
$flags = array(
	'group_directoryweb_listing* (8 groups)' => "not retired in this run. Already shadowed: ACF loads them from plugins/directoryweb/acf-json (local=json, local_file set), so the DB rows are inert and disabling them changes nothing the editor sees.",
	'taxonomy_kits_campaign_link (row 35494)' => "not retired. SCF's object_type includes aw_social; the Kits Core mu-plugin's KITS_CAMPAIGN_LINK_TYPES (campaign-links.php: line 23 in the repo copy; line 4 in the staging copy) does not. Retiring the SCF row would detach social posts from their campaign links.",
	'post_type_directoryweb_listing (row 35508)' => "not retired. SCF's definition is the one in effect (has_archive is false live). The plugin sets has_archive 'directory' (plugins/directoryweb/includes/core/bootstrap.php:36), so retiring SCF's copy would make /directory/ the post-type archive and shadow the Directory page. Listings also get kits_animal through SCF's definition. Plugin territory: the owner decides.",
	'taxonomy_kits_place (row 35498)' => 'no hit in DirectoryWeb 1.7.0 (peer, staging read). Registered in the repo by plugins/directoryweb/includes/content-places.php:25 (1.2.0 only). Kept as a FLAG.',
	'taxonomy_kits_media_group, _content_type, _source, _animal' => 'Kits Core is a must-use plugin on staging (mu-plugins/animalwrites-kits-core/, peer staging read). Its includes/campaign-links.php registers kits_campaign_link. The repo copy registers these at plugins/kits-core/includes/content-taxonomies.php:43,64,85, media-groups.php:29, campaign-links.php:28. Kept as FLAGs.',
	'group_aw_listing_registrations_in, group_aw_listing_removed_in' => 'not in the DirectoryWeb JSON list (directoryweb.php:120, 1.2.0); no plugin registration found. Kept as a FLAG.',
);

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
function expected_names( $merges, $imports, $json ) {
	$exp = array();
	foreach ( $merges as $m ) {
		$names = array();
		foreach ( array_keys( $m['parts'] ) as $k ) {
			$g = group_db( $k );
			foreach ( (array) ( $g ? acf_get_fields( $g ) : array() ) as $f ) {
				if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
					$names[] = $f['name'];
				}
			}
		}
		$exp[ $m['target'] ] = array_values( array_unique( $names ) );
	}
	foreach ( $imports as $k ) {
		$path = $json . '/' . $k . '.json';
		$d    = is_file( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null;
		$exp[ $k ] = array();
		foreach ( (array) ( $d['fields'] ?? array() ) as $f ) {
			if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
				$exp[ $k ][] = $f['name'];
			}
		}
	}
	return $exp;
}

/** Add the Home card tab and its four optional text fields to the target group. Skips any field that already exists. */
function add_home_card( $target, $home_card ) {
	$g = group_db( $target );
	if ( ! $g || empty( $g['ID'] ) ) {
		fail_now( "{$target} has no DB row, so the Home card cannot be parented to it" );
	}
	$pid     = (int) $g['ID'];
	$tab_key = 'field_tab_aw_campaign_home_card';
	$order   = 1000; // the Home card tab comes last
	// Existence is checked by row, not by key: a row with the same key under another parent (an orphan) must stop the run.
	$rows_for = function ( $key ) {
		global $wpdb;
		return array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_name = %s", $key ) ) );
	};
	$parent_of = function ( $id ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_parent FROM {$wpdb->posts} WHERE ID = %d", $id ) );
	};
	foreach ( array_merge( array( $tab_key ), array_map( fn( $n ) => 'field_' . $n, array_keys( $home_card ) ) ) as $k ) {
		foreach ( $rows_for( $k ) as $rid ) {
			if ( $parent_of( $rid ) !== $pid ) {
				fail_now( "key {$k} already has row ID {$rid} under parent " . $parent_of( $rid ) . " (not {$pid}); not touched. Resolve by hand." );
			}
		}
	}
	if ( ! $rows_for( $tab_key ) ) {
		acf_update_field( array( 'key' => $tab_key, 'label' => 'Home card', 'name' => '', 'type' => 'tab', 'parent' => $pid, 'placement' => 'top', 'endpoint' => 0, 'menu_order' => $order++ ) );
	}
	foreach ( $home_card as $name => $label ) {
		$key = 'field_' . $name;
		if ( $rows_for( $key ) ) {
			continue; // already under pid (checked above)
		}
		acf_update_field( array( 'key' => $key, 'label' => $label, 'name' => $name, 'type' => 'text', 'instructions' => 'Optional. Leave empty and the theme shows its current text.', 'required' => 0, 'default_value' => '', 'parent' => $pid, 'menu_order' => $order++ ) );
	}
}

/** True when ACF loads $key from a DirectoryWeb acf-json folder (the plugin's, not the theme's). */
/** The DirectoryWeb acf-json file for $key that ACF loads (the plugin's folder only), or '' if none. */
function json_group_path( $key ) {
	foreach ( (array) acf_get_setting( 'load_json' ) as $dir ) {
		$f = trailingslashit( $dir ) . $key . '.json';
		if ( false !== strpos( (string) $dir, 'directoryweb' ) && is_file( $f ) ) {
			return $f;
		}
	}
	return '';
}

function json_group_loaded( $key ) {
	return '' !== json_group_path( $key );
}

/** Normalise one definition value so SCF's and the plugin's spellings compare as equal (false == no_permalink == none). */
function def_norm( $k, $v ) {
	if ( 'rewrite' === $k ) {
		return ( is_array( $v ) && ( $v['permalink_rewrite'] ?? '' ) === 'no_permalink' ) ? false : $v;
	}
	if ( 'query_var' === $k ) {
		return ( 'none' === $v || false === $v ) ? false : $v;
	}
	if ( 'object_type' === $k || 'supports' === $k ) {
		$v = (array) $v;
		sort( $v );
		return $v;
	}
	if ( is_array( $v ) ) {
		ksort( $v );
	}
	return $v;
}

/** The plugin's registered args against SCF's definition: one string per difference. Empty = match. */
function def_diff( $scf, $plugin ) {
	$out = array();
	foreach ( $plugin as $k => $pv ) {
		if ( ! array_key_exists( $k, (array) $scf ) ) {
			$out[] = "{$k}: not in SCF (plugin sets " . json_encode( $pv ) . ')';
			continue;
		}
		$a = def_norm( $k, $scf[ $k ] );
		$b = def_norm( $k, $pv );
		if ( $a !== $b ) {
			$out[] = "{$k}: SCF " . json_encode( $a ) . ' vs plugin ' . json_encode( $b );
		}
	}
	return $out;
}

/** DB field names of a group against the field names in the plugin's JSON file. Empty = match. */
function group_field_diff( $key, $json_path ) {
	$g   = group_db( $key );
	$db  = array();
	foreach ( (array) ( $g ? acf_get_fields( $g ) : array() ) as $f ) {
		if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
			$db[] = $f['name'];
		}
	}
	$d   = is_file( $json_path ) ? json_decode( (string) file_get_contents( $json_path ), true ) : null;
	$js  = array();
	foreach ( (array) ( $d['fields'] ?? array() ) as $f ) {
		if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
			$js[] = $f['name'];
		}
	}
	$out = array();
	foreach ( array_diff( $db, $js ) as $n ) {
		$out[] = "field {$n}: in SCF, not in the plugin JSON";
	}
	foreach ( array_diff( $js, $db ) as $n ) {
		$out[] = "field {$n}: in the plugin JSON, not in SCF";
	}
	return $out;
}

/** Read-only: the final field list each target group will have, from the DB and from its JSON. */
function final_plan( $merges, $json, $home_card ) {
	foreach ( $merges as $m ) {
		$final = array();
		foreach ( array_keys( $m['parts'] ) as $src ) {
			$g  = group_db( $src );
			$db = array();
			foreach ( (array) ( $g ? acf_get_fields( $g ) : array() ) as $f ) {
				if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
					$db[] = $f['name'];
				}
			}
			$jf = $json . '/' . $src . '.json';
			$js = array();
			if ( is_file( $jf ) ) {
				$d = json_decode( (string) file_get_contents( $jf ), true );
				foreach ( (array) ( $d['fields'] ?? array() ) as $f ) {
					if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
						$js[] = $f['name'];
					}
				}
			}
			say( "SOURCE {$src}: DB " . count( $db ) . ' [' . implode( ',', $db ) . '] JSON ' . count( $js ) . ' [' . implode( ',', $js ) . ']' );
			$final = array_merge( $final, $db );
		}
		if ( 'group_aw_campaign' === $m['target'] ) {
			$final = array_merge( $final, array_keys( $home_card ) );
		}
		$final = array_values( array_unique( $final ) );
		say( "FINAL {$m['target']} (" . count( $final ) . '): ' . implode( ', ', $final ) );
	}
}

/** The retire candidates with their live row, guard and object count. Counts come before any change. */
function retire_candidates( $retire ) {
	global $wpdb;
	$res = array();
	foreach ( $retire as $r ) {
		$row = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name = %s", $r['kind'], $r['post_name'] ) );
		switch ( $r['guard'] ) {
			case 'planweb_on':
				$on = function_exists( 'planweb_on' ) && planweb_on();
				break;
			case 'json_loaded':
				$on = json_group_loaded( $r['post_name'] );
				break;
			case 'kits_campaign_link_const':
				$on = defined( 'KITS_CAMPAIGN_LINK' ) && 'kits_campaign_link' === KITS_CAMPAIGN_LINK;
				break;
			default:
				$on = false;
		}
		$diff = array();
		if ( 'acf-field-group' === $r['kind'] ) {
			$jp   = json_group_path( $r['post_name'] );
			$diff = '' === $jp ? array( 'no plugin JSON loaded for this key' ) : group_field_diff( $r['post_name'], $jp );
			$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_parent = %d", $row ) );
		} else {
			$def = $row ? (array) acf_get_internal_post_type( $row, $r['kind'] ) : array();
			$diff = $row ? def_diff( $def, $r['plugin_args'] ) : array( 'row missing' );
			if ( 'acf-post-type' === $r['kind'] ) {
				$count = array_sum( array_map( 'intval', (array) wp_count_posts( $r['type'] ) ) );
			} else {
				$c     = wp_count_terms( array( 'taxonomy' => $r['type'], 'hide_empty' => false ) );
				$count = is_wp_error( $c ) ? 0 : (int) $c;
			}
		}
		$res[] = array( 'row' => $row, 'on' => $on, 'diff' => $diff, 'count' => $count, 'post_name' => $r['post_name'], 'proof' => $r['proof'] );
	}
	return $res;
}

/** Create the tab and move the parts' fields into the target group. */
/**
 * One ACF field array from a raw acf-field row, the way acf_get_raw_field() builds it (no ACF cache).
 * post_content holds the serialized settings; key = post_name, label = post_title, name = post_excerpt.
 * Throws if the settings do not unserialize to an array.
 */
function field_from_row( array $row ) {
	$c = (string) ( $row['post_content'] ?? '' );
	$d = 'b:0;' === $c ? false : @unserialize( $c );
	if ( false === $d && 'b:0;' !== $c ) {
		throw new RuntimeException( "field ID {$row['ID']} ({$row['post_name']}): settings do not unserialize" );
	}
	$f                = is_array( $d ) ? $d : array();
	$f['ID']          = (int) $row['ID'];
	$f['key']         = (string) $row['post_name'];
	$f['label']       = (string) $row['post_title'];
	$f['name']        = (string) $row['post_excerpt'];
	$f['parent']      = (int) $row['post_parent'];
	$f['menu_order']  = (int) $row['menu_order'];
	return $f;
}

/**
 * The fields under $parent_id, recursively, from raw rows. $rows_under( $parent_id ) returns the acf-field rows (ARRAY_A)
 * whose post_parent is that ID, in order. Throws if a row's parent or name is not what it should be.
 */
function field_tree( $parent_id, $rows_under ) {
	$out = array();
	foreach ( (array) call_user_func( $rows_under, (int) $parent_id ) as $row ) {
		$f = field_from_row( $row );
		if ( (int) $f['parent'] !== (int) $parent_id ) {
			throw new RuntimeException( "field ID {$f['ID']} ({$f['key']}) has parent {$f['parent']}, expected {$parent_id}" );
		}
		if ( 'tab' !== ( $f['type'] ?? '' ) && '' === $f['name'] ) {
			throw new RuntimeException( "field ID {$f['ID']} ({$f['key']}) has no name" );
		}
		$kids = field_tree( $f['ID'], $rows_under );
		if ( $kids ) {
			$f['sub_fields'] = $kids;
		}
		$out[] = $f;
	}
	return $out;
}

/** The acf-field rows (publish) under one parent, from the DB. */
function field_rows_under( $parent_id ) {
	global $wpdb;
	return (array) $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_name, post_title, post_excerpt, post_parent, menu_order, post_content FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_parent = %d AND post_status = 'publish' ORDER BY menu_order, ID", (int) $parent_id ), ARRAY_A );
}

/** One raw acf-field row by ID, or null. */
function field_row_by_id( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( "SELECT ID, post_name, post_title, post_excerpt, post_parent, menu_order, post_content FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND ID = %d", (int) $id ), ARRAY_A );
}

/** Forget any cached copy of a field after its row changed (WP post cache and the ACF field store). */
function forget_field_cache( $id, $key ) {
	clean_post_cache( (int) $id );
	if ( function_exists( 'acf_get_store' ) ) {
		$st = acf_get_store( 'fields' );
		if ( $st && method_exists( $st, 'remove' ) ) {
			$st->remove( (string) $key );
			$st->remove( (int) $id );
		}
	}
}

/** Every *.json in $dir, grouped by its 'key' field (not its file name). */
function json_files_by_key( $dir ) {
	$map = array();
	foreach ( glob( rtrim( $dir, '/' ) . '/*.json' ) ?: array() as $f ) {
		$d   = json_decode( (string) file_get_contents( $f ), true );
		$k   = is_array( $d ) && isset( $d['key'] ) ? (string) $d['key'] : '?' . basename( $f );
		$map[ $k ][] = $f;
	}
	return $map;
}

/** Read-only: acf-field rows whose parent is missing or not a group/field, and keys held by more than one row. Not touched. */
function orphan_report() {
	global $wpdb;
	$orph = $wpdb->get_results( "SELECT f.ID, f.post_name, f.post_excerpt, f.post_parent FROM {$wpdb->posts} f LEFT JOIN {$wpdb->posts} p ON p.ID = f.post_parent WHERE f.post_type = 'acf-field' AND (p.ID IS NULL OR p.post_type NOT IN ('acf-field-group', 'acf-field'))", ARRAY_A );
	say( 'ORPHAN acf-field rows (listed, not touched): ' . count( $orph ) );
	foreach ( $orph as $o ) {
		say( "ORPHAN ID {$o['ID']} key {$o['post_name']} name {$o['post_excerpt']} parent {$o['post_parent']}" );
	}
	$dups = $wpdb->get_results( "SELECT post_name, COUNT(*) AS n, GROUP_CONCAT(ID) AS ids FROM {$wpdb->posts} WHERE post_type = 'acf-field' GROUP BY post_name HAVING n > 1", ARRAY_A );
	foreach ( $dups as $d ) {
		say( "DUPLICATE key {$d['post_name']}: IDs {$d['ids']} (listed, not touched)" );
	}
}

function merge_group( $m, $json, $out ) {
	global $wpdb;
	$target = group_db( $m['target'] );
	if ( ! $target || empty( $target['ID'] ) ) {
		return "target {$m['target']} has no DB row (ID 0): refusing to parent fields to a key";
	}
	$pid   = (int) $target['ID'];
	$order = 0;
	foreach ( $m['parts'] as $src_key => $label ) {
		$tab_key = 'field_tab_' . $src_key;
		$tabs    = (array) $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_parent FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_name = %s", $tab_key ), ARRAY_A );
		foreach ( $tabs as $t ) {
			if ( (int) $t['post_parent'] !== $pid ) {
				return "tab key {$tab_key} already has row ID {$t['ID']} under parent {$t['post_parent']}; not touched";
			}
		}
		if ( ! $tabs ) {
			acf_update_field( array( 'key' => $tab_key, 'label' => $label, 'name' => '', 'type' => 'tab', 'parent' => $pid, 'placement' => 'top', 'endpoint' => 0, 'menu_order' => $order++ ) );
		}
		$src = $src_key === $m['target'] ? $target : group_db( $src_key );
		if ( ! $src ) {
			continue; // already merged on an earlier run
		}
		// By post ID, never by key: duplicate rows can share a key (see orphan_report()).
		$fids = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'acf-field' AND post_parent = %d ORDER BY menu_order, ID", (int) $src['ID'] ) ) );
		foreach ( $fids as $fid ) {
			$raw = field_row_by_id( $fid ); // raw row, not ACF's cache
			if ( ! $raw ) {
				return "field ID {$fid} under {$src_key} could not be read";
			}
			try {
				$f = field_from_row( $raw );
			} catch ( RuntimeException $e ) {
				return $e->getMessage();
			}
			if ( 'tab' === ( $f['type'] ?? '' ) || '' === ( $f['name'] ?? '' ) ) {
				continue;
			}
			$old = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_parent FROM {$wpdb->posts} WHERE ID = %d", $fid ) );
			$wpdb->update( $wpdb->posts, array( 'post_parent' => $pid, 'menu_order' => $order++ ), array( 'ID' => $fid ) );
			forget_field_cache( $fid, $f['key'] );
			$rb = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_parent FROM {$wpdb->posts} WHERE ID = %d", $fid ) );
			say( "FIELD {$src_key} > {$f['name']} (ID {$fid}, {$f['key']}): old parent {$old}, passed {$pid}, read back {$rb}" );
			if ( $rb !== $pid ) {
				return "field ID {$fid} ({$f['key']}) has parent {$rb} in the DB after the update, expected {$pid}";
			}
		}
		if ( $src_key !== $m['target'] ) {
			wp_trash_post( (int) $src['ID'] );           // trashed, never deleted
		}
	}
	$target          = group_db( $m['target'] );
	$target['title'] = $m['title'];
	acf_update_field_group( $target );
	if ( function_exists( 'acf_write_json_field_group' ) ) {
		$g = group_db( $m['target'] );
		if ( empty( $g['ID'] ) ) {
			return "no DB row for {$m['target']} before the JSON write";
		}
		try {
			$g['fields'] = field_tree( (int) $g['ID'], 'field_rows_under' ); // raw rows only, after the moves
		} catch ( RuntimeException $e ) {
			return 'JSON build for ' . $m['target'] . ': ' . $e->getMessage();
		}
		acf_write_json_field_group( $g ); // JSON is the source of truth (owner)
		if ( rtrim( (string) acf_get_setting( 'save_json' ), '/' ) !== rtrim( $json, '/' ) ) {
			return "save_json is not {$json}: refusing to write the target JSON elsewhere";
		}
		$tf = json_files_by_key( $json )[ $m['target'] ] ?? array();
		foreach ( $tf as $wf ) {
			$wd = json_decode( (string) file_get_contents( $wf ), true );
			say( "JSON WRITE {$m['target']}: {$wf}, fields " . count( (array) ( $wd['fields'] ?? array() ) ) );
		}
		if ( count( $tf ) !== 1 ) {
			return "expected one JSON file for {$m['target']} after the write, found " . count( $tf );
		}
	}
	// Source JSON (found by key): backed up to moved/, then removed, so ACF does not load the old groups.
	$srcs = array_diff( array_keys( $m['parts'] ), array( $m['target'] ) );
	foreach ( json_files_by_key( $json ) as $key => $paths ) {
		if ( in_array( $key, $srcs, true ) ) {
			foreach ( $paths as $jf ) {
				copy( $jf, $out . '/moved/' . basename( $jf ) );
				unlink( $jf );
				say( "JSON REMOVED source {$key}: " . basename( $jf ) . ' (backup in moved/)' );
			}
		}
	}
	return null;
}

// The apply, dry and verify paths need ACF (rollback above does not).
if ( ! function_exists( 'acf_get_field_group' ) ) {
	fail_now( 'ACF/SCF is not active' );
}

// ---------- dry, apply, verify: plan and read-only samples ----------
$before = array();
foreach ( $samples as $pt ) {
	$before[ $pt ] = sample_values( $pt );
	say( sprintf( 'SAMPLES %s: posts %s, fields captured %d each', $pt, implode( ',', $before[ $pt ]['ids'] ), count( reset( $before[ $pt ]['values'] ) ?: array() ) ) );
}
if ( 'verify' === $mode ) {
	// Reference from the apply run (the apply's backup). The imports' JSON is moved out by then, so it cannot be re-read.
	$before   = json_decode( (string) @file_get_contents( $out . '/samples-before.json' ), true );
	$expected = json_decode( (string) @file_get_contents( $out . '/expected.json' ), true );
	if ( ! is_array( $before ) || ! is_array( $expected ) ) {
		fail_now( 'verify needs samples-before.json and expected.json in ' . $out );
	}
	$retired = json_decode( (string) @file_get_contents( $out . '/retired.json' ), true ) ?: array();
	say( 'VERIFY against the backup in ' . $out );
} else {
$expected = expected_names( $merges, $imports, $json );
$expected['group_aw_campaign'] = array_merge( $expected['group_aw_campaign'], array_keys( $home_card ) );
// Refuse to go on unless each import reads its real field list (press 11, linked campaigns 1).
foreach ( array( 'group_aw_press' => 11, 'group_kits_campaign' => 1 ) as $gk => $want ) {
	$got = count( $expected[ $gk ] ?? array() );
	if ( $got !== $want ) {
		fail_now( "{$gk} reads {$got} fields from its JSON, expected {$want}. Refusing to continue." );
	}
	say( "IMPORT CHECK {$gk}: {$got} fields" );
}
}

orphan_report();
if ( 'dry' === $mode ) {
	foreach ( $merges as $m ) {
		say( sprintf( 'PLAN merge %s -> %s "%s" (%d parts)', implode( ' + ', array_keys( $m['parts'] ) ), $m['target'], $m['title'], count( $m['parts'] ) ) );
	}
	foreach ( $imports as $k ) {
		say( sprintf( 'PLAN import %s (%d fields) from acf-json/%s.json, then move the JSON out', $k, count( $expected[ $k ] ), $k ) );
	}
	say( 'PLAN taxonomy kits_media_type from ' . ( getenv( 'SCF_PROD_TAX' ) ?: '(SCF_PROD_TAX not set)' ) . ', terms from ' . ( getenv( 'SCF_TERMS' ) ?: '(SCF_TERMS not set)' ) );
	say( 'PLAN backup: acf-field-group, acf-field, acf-taxonomy rows and acf-json files to ' . $out );
	final_plan( $merges, $json, $home_card );
	foreach ( retire_candidates( $retire ) as $c ) {
		say( sprintf( 'RETIRE PLAN %s: row %s, guard %s, objects %d, proof %s', $c['post_name'], $c['row'] ? 'found' : 'MISSING', $c['on'] ? 'on' : 'off', $c['count'], $c['proof'] ) );
		say( "COMPARE {$c['post_name']}" . ( in_array( $c['post_name'], $skip, true ) ? ' (SCF_SKIP)' : '' ) . ': ' . ( $c['diff'] ? 'DIFFERS (not retired): ' . implode( '; ', $c['diff'] ) : 'args match the plugin registration' ) );
	}
	foreach ( $flags as $what => $why ) {
		say( "FLAG (not retired) {$what}: {$why}" );
	}
	say( 'PLAN item 5 kits_media_type: no plugin in this repo registers it (no register_taxonomy hit in plugins/ or themes/, none in git history). Kept.' );
	say( 'PLAN home card: tab + ' . count( $home_card ) . ' optional text fields in group_aw_campaign (' . implode( ', ', array_keys( $home_card ) ) . '). New keys, no data.' );
	say( 'DRY: nothing written.' );
	say( 'RESULT:' . ( 'dry' === $mode ? 'DRY' : 'OK' ) );
	exit( 0 );
}

// ---------- apply ----------
if ( 'verify' !== $mode ) {
if ( ! is_dir( $out ) && ! mkdir( $out, 0700, true ) ) {
	fail_now( 'cannot create ' . $out );
}
global $wpdb;
$types = "'acf-field-group','acf-field','acf-post-type','acf-taxonomy'";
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
mkdir( $out . '/import-originals', 0700, true );
foreach ( $imports as $k ) {
	if ( ! is_file( $json . '/' . $k . '.json' ) ) {
		fail_now( 'no Local JSON to back up for ' . $k );
	}
	copy( $json . '/' . $k . '.json', $out . '/import-originals/' . $k . '.json' );
	say( 'BACKUP import original ' . $k . '.json sha1 ' . sha1_file( $out . '/import-originals/' . $k . '.json' ) );
}

add_home_card( 'group_aw_campaign', $home_card ); // before the merges, so the target JSON written by each merge holds it
say( 'HOME CARD tab and ' . count( $home_card ) . ' fields added to group_aw_campaign' );
foreach ( $merges as $m ) {
	$err = merge_group( $m, $json, $out );
	if ( $err ) {
		fail_now( $err );
	}
	say( 'MERGED ' . $m['target'] );
}
foreach ( $merges as $m ) {
	$tf    = json_files_by_key( $json )[ $m['target'] ] ?? array();
	$named = 0;
	foreach ( $tf as $wf ) {
		$wd = json_decode( (string) file_get_contents( $wf ), true );
		$named = 0;
		foreach ( (array) ( $wd['fields'] ?? array() ) as $f ) {
			if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
				$named++;
			}
		}
	}
	$want = count( $expected[ $m['target'] ] );
	if ( 1 !== count( $tf ) || $named !== $want ) {
		fail_now( "{$m['target']} JSON holds {$named} named fields in " . count( $tf ) . " file(s), expected {$want}" );
	}
	say( "JSON COUNT {$m['target']}: {$named} named fields, expected {$want}" );
}
foreach ( $imports as $k ) {
	$path = $json . '/' . $k . '.json';
	$d    = is_file( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null;
	if ( ! $d ) {
		fail_now( 'no Local JSON for ' . $k );
	}
	unset( $d['local'], $d['local_file'], $d['ID'] );
	if ( ! group_db( $k ) ) {
		acf_import_field_group( $d );
	}
	rename( $path, $out . '/moved/' . $k . '.json' );
	say( 'IMPORTED ' . $k . ' and moved its JSON out' );
}

// Item 4: retire the SCF copy of plugin-owned rows (acf-disabled) where the plugin is on. Counts are taken first.
$retired = array();
foreach ( retire_candidates( $retire ) as $c ) {
	if ( ! $c['row'] ) {
		say( "RETIRE none: {$c['post_name']} is not in the DB" );
		continue;
	}
	if ( in_array( $c['post_name'], $skip, true ) ) {
		say( "SKIPPED {$c['post_name']} (SCF_SKIP)" );
		continue;
	}
	if ( ! $c['on'] ) {
		say( "FLAG {$c['post_name']}: plugin is off here, not retired" );
		continue;
	}
	if ( $c['diff'] ) {
		say( "NOT RETIRED {$c['post_name']}: args differ: " . implode( '; ', $c['diff'] ) );
		continue;
	}
	$wpdb->update( $wpdb->posts, array( 'post_status' => 'acf-disabled' ), array( 'ID' => $c['row'] ) );
	clean_post_cache( $c['row'] );
	$retired[ (string) $c['row'] ] = $c['post_name'];
	say( "RETIRED {$c['post_name']} -> acf-disabled (objects: {$c['count']}; plugin: {$c['proof']})" );
}
file_put_contents( $out . '/retired.json', json_encode( $retired ) );
foreach ( $flags as $what => $why ) {
	say( "FLAG (not retired) {$what}: {$why}" );
}

// kits_media_type: prod's definition, then prod's terms.
$tax_file = (string) getenv( 'SCF_PROD_TAX' );
$tax      = is_file( $tax_file ) ? json_decode( (string) file_get_contents( $tax_file ), true ) : null;
if ( '' !== $tax_file && ( ! is_array( $tax ) || empty( $tax['taxonomy'] ) ) ) {
	fail_now( 'SCF_PROD_TAX is set but is not a taxonomy definition: ' . $tax_file );
}
$item5 = is_array( $tax ) && ! empty( $tax['taxonomy'] );
if ( ! $item5 ) {
	say( 'ITEM 5 skipped: SCF_PROD_TAX not set (optional; kits_media_type is not created on staging)' );
}
if ( $item5 ) {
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
}

if ( 'apply' === $mode ) {
	say( 'APPLY: writes done. Verification runs in its own process (SCF_MODE=verify).' );
	say( 'RESULT:OK' );
	exit( 0 );
}
}

// ---------- checks (verify runs them in its own process) ----------
$pass = true;
foreach ( $expected as $target => $names ) {
	$g      = group_db( $target );
	$have   = $g ? array_map( fn( $f ) => $f['name'], array_filter( (array) acf_get_fields( $g ), fn( $f ) => 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) ) : array();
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
		if ( $src !== $m['target'] && group_db( $src ) ) {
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
foreach ( $retired as $rid => $rname ) {
	if ( 'acf-disabled' === get_post_status( (int) $rid ) ) {
		say( "CHECK {$rname}: acf-disabled" );
	} else {
		$pass = false;
		say( "CHECK {$rname}: not acf-disabled" );
	}
	if ( 0 === strpos( $rname, 'group_' ) ) {
		$rg = acf_get_field_group( $rname );
		if ( $rg && 'json' === ( $rg['local'] ?? '' ) ) {
			say( "CHECK {$rname}: still resolves from the plugin JSON" );
		} else {
			$pass = false;
			say( "CHECK {$rname}: does NOT resolve from the plugin JSON (fields would be hidden)" );
		}
	}
}
foreach ( $merges as $m ) {
	$map = json_files_by_key( $json );
	$tf  = $map[ $m['target'] ] ?? array();
	if ( 1 !== count( $tf ) ) {
		$pass = false;
		say( "CHECK {$m['target']} JSON: " . count( $tf ) . ' files with this key (want 1)' );
		continue;
	}
	$d  = json_decode( (string) file_get_contents( $tf[0] ), true );
	$jn = array();
	foreach ( (array) ( $d['fields'] ?? array() ) as $f ) {
		if ( 'tab' !== ( $f['type'] ?? '' ) && '' !== ( $f['name'] ?? '' ) ) {
			$jn[] = $f['name'];
		}
	}
	$jmiss = array_diff( $expected[ $m['target'] ], $jn );
	if ( $jmiss ) {
		$pass = false;
		say( "CHECK {$m['target']} JSON: missing " . implode( ',', $jmiss ) );
	} else {
		say( "CHECK {$m['target']} JSON: " . count( $jn ) . ' fields in ' . basename( $tf[0] ) );
	}
	foreach ( array_diff( array_keys( $m['parts'] ), array( $m['target'] ) ) as $src ) {
		if ( ! empty( $map[ $src ] ) ) {
			$pass = false;
			say( "CHECK {$src} JSON: source file still present (" . basename( $map[ $src ][0] ) . ')' );
		}
	}
}
file_put_contents( $out . '/samples-after.json', json_encode( $after_all ) );
say( 'RESULT:' . ( $pass ? 'OK' : 'FAIL' ) );
exit( $pass ? 0 : 1 );
