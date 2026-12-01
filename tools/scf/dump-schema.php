<?php
/**
 * Dump every taxonomy and post type (properties, object types, REST schema keys, term counts, our rewrite rules) as
 * sorted JSON, so a before/after diff is clean. Run on staging: wp eval-file tools/scf/dump-schema.php > before.json
 *
 * @package animalwrites
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sort keys recursively so a diff shows only real changes.
 *
 * @param mixed $v Value.
 * @return mixed
 */
function aw_dump_sort( $v ) {
	if ( is_object( $v ) ) {
		$v = get_object_vars( $v );
	}
	if ( is_array( $v ) ) {
		$v = array_map( 'aw_dump_sort', $v );
		if ( array_keys( $v ) !== range( 0, count( $v ) - 1 ) ) {
			ksort( $v );
		}
	}
	return $v;
}

$out = array( 'taxonomies' => array(), 'post_types' => array(), 'rewrite' => array() );
foreach ( get_taxonomies( array(), 'objects' ) as $name => $t ) {
	$row                       = aw_dump_sort( $t );
	$row['object_type']        = array_values( (array) $t->object_type );
	sort( $row['object_type'] );
	$count                     = wp_count_terms( array( 'taxonomy' => $name, 'hide_empty' => false ) );
	$row['_term_count']        = is_wp_error( $count ) ? -1 : (int) $count;
	$out['taxonomies'][ $name ] = $row;
}
foreach ( get_post_types( array(), 'objects' ) as $name => $p ) {
	$row                       = aw_dump_sort( $p );
	$row['_taxonomies']        = get_object_taxonomies( $name );
	sort( $row['_taxonomies'] );
	$out['post_types'][ $name ] = $row;
}
$slugs = '#(resources|directory|news|library|campaigns|opportunities|media-groups|planweb|kits_)#';
foreach ( (array) get_option( 'rewrite_rules' ) as $re => $target ) {
	if ( preg_match( $slugs, $re ) ) {
		$out['rewrite'][ $re ] = $target;
	}
}
ksort( $out['rewrite'] );
ksort( $out['taxonomies'] );
ksort( $out['post_types'] );
// Field groups with their status (SCF's own posts: publish, draft, trash) and where each one comes from (db, json or both).
$out['field_groups'] = array();
foreach ( get_posts( array( 'post_type' => 'acf-field-group', 'post_status' => array( 'publish', 'draft', 'acf-disabled', 'trash' ), 'numberposts' => -1, 'suppress_filters' => true ) ) as $g ) { // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions
	$out['field_groups'][] = array( 'key' => $g->post_excerpt, 'title' => $g->post_title, 'status' => $g->post_status, 'id' => $g->ID );
}
usort( $out['field_groups'], fn( $x, $y ) => strcmp( $x['key'] . $x['id'], $y['key'] . $y['id'] ) );
if ( function_exists( 'acf_get_local_json_files' ) ) {
	$out['local_json_files'] = array_values( array_map( 'basename', (array) acf_get_local_json_files( 'acf-field-group' ) ) );
	$out['local_json_files'] = array_merge( $out['local_json_files'], array_values( array_map( 'basename', (array) acf_get_local_json_files( 'acf-taxonomy' ) ) ) );
	sort( $out['local_json_files'] );
}
$server = rest_get_server();
$out['rest_routes'] = array_values( array_filter( array_keys( $server->get_routes() ), fn( $r ) => preg_match( '#^/wp/v2/(media-groups|kits_|planweb)#', $r ) ) );
sort( $out['rest_routes'] );
echo wp_json_encode( $out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
