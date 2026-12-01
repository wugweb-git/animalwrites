<?php
/**
 * Dry run: how many existing files would change Media usage group if the new rule were re-run. Changes nothing.
 * Run on staging: wp eval-file media-usage-dryrun.php /tmp/media-groups-new.php /tmp/media-groups-old.php
 * The arguments are two copies of plugins/kits-core/includes/media-groups.php (the new one, and the one before the change,
 * from git); each kits_media_group_for() is read from its file, renamed, and evaluated here. It counts (1) what the new
 * rule changes against the old rule on the same files, and (2) how far today's groups already differ from the old rule.
 *
 * @package animalwrites
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach ( array( 'new' => $args[0], 'old' => $args[1] ) as $which => $file ) {
	$src = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	preg_match( '/function kits_media_group_for\(.*?\n}\n/s', $src, $m );
	eval( str_replace( 'kits_media_group_for', 'kits_media_group_for_' . $which, $m[0] ) ); // phpcs:ignore Squiz.PHP.Eval.Discouraged
}

$tax   = taxonomy_exists( 'kits_media_group' ) ? 'kits_media_group' : 'aw_media_group';
$ids   = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => true ) ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions
$moves = array();
$delta = array();
$total = 0;
$none  = 0;
foreach ( $ids as $id ) {
	++$total;
	$post   = get_post( $id );
	$cur    = wp_get_object_terms( $id, $tax, array( 'fields' => 'names' ) );
	$cur    = $cur ? $cur[0] : '(none)';
	$parent = $post->post_parent ? (string) get_post_type( $post->post_parent ) : '';
	$pro    = $post->post_parent && 'post' === $parent && has_term( 'profile', 'post_tag', $post->post_parent );
	$new    = kits_media_group_for_new( $post->post_title, basename( (string) get_attached_file( $id ) ), $post->post_mime_type, $parent, (bool) $pro );
	$was = kits_media_group_for_old( $post->post_title, basename( (string) get_attached_file( $id ) ), $post->post_mime_type, $parent );
	if ( $was !== $new ) {
		$delta[ $was . ' -> ' . $new ] = ( $delta[ $was . ' -> ' . $new ] ?? 0 ) + 1;
	}
	if ( '(none)' === $cur ) {
		++$none;
		continue;
	}
	if ( $cur !== $new ) {
		$moves[ $cur . ' -> ' . $new ] = ( $moves[ $cur . ' -> ' . $new ] ?? 0 ) + 1;
	}
}
arsort( $delta );
echo "files: $total. The new rule differs from the old rule on " . array_sum( $delta ) . " files:\n";
foreach ( $delta as $k => $n ) {
	echo str_pad( (string) $n, 6, ' ', STR_PAD_LEFT ) . '  ' . $k . "\n";
}
arsort( $moves );
echo "(For reference: today's groups differ from the new rule on " . array_sum( $moves ) . " files; $none files have no group.)\n";
foreach ( array() as $k => $n ) {
	echo str_pad( (string) $n, 6, ' ', STR_PAD_LEFT ) . '  ' . $k . "\n";
}
