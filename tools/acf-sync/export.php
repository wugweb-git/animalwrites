<?php
/**
 * READ-ONLY export of the SCF definitions on this site, as JSON files (the acf-json style), for the repo.
 * Run with: wp eval-file export.php, with ACF_OUT set to an existing directory OUTSIDE the web root.
 * Writes only into ACF_OUT. Reads SCF definitions; changes nothing.
 *
 * @package kits-by-wugweb
 */

$out = (string) getenv( 'ACF_OUT' );
if ( '' === $out || ! is_dir( $out ) ) {
	echo "ERROR: ACF_OUT missing or not a directory\n";
	return;
}
if ( 0 === strpos( realpath( $out ) ?: $out, ABSPATH ) ) {
	echo "ERROR: ACF_OUT is inside the WordPress root; choose a folder outside the web root\n";
	return;
}
if ( ! function_exists( 'acf_get_field_groups' ) ) {
	echo "ERROR: SCF (ACF) is not loaded\n";
	return;
}

$written = 0;
foreach ( acf_get_field_groups() as $g ) {
	$g['fields'] = acf_get_fields( $g ) ?: array();
	file_put_contents( $out . '/group_' . $g['key'] . '.json', wp_json_encode( $g, JSON_PRETTY_PRINT ) );
	$written++;
}
foreach ( array( 'acf-post-type' => 'post_type', 'acf-taxonomy' => 'taxonomy' ) as $type => $name_key ) {
	foreach ( (array) acf_get_internal_post_type_posts( $type ) as $d ) {
		if ( empty( $d[ $name_key ] ) ) {
			continue;
		}
		file_put_contents( $out . '/' . $type . '-' . $d[ $name_key ] . '.json', wp_json_encode( $d, JSON_PRETTY_PRINT ) );
		$written++;
	}
}
echo "exported {$written} SCF definitions to {$out}\n";
