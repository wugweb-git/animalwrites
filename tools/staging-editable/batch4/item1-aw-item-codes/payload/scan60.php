<?php
// Read-only: render published pages/campaigns through the_content and the home blocks; collect PHP warnings and notices.
$seen = array();
set_error_handler( function ( $no, $str, $file, $line ) use ( &$seen ) {
	if ( ! ( error_reporting() & $no ) ) { return false; }
	$f = str_replace( '/home/u544169507/domains/staging.animalwrites.in/public_html/', '', $file );
	$k = $no . ' | ' . preg_replace( '/\d{3,}/', 'N', $str ) . ' | ' . $f . ':' . $line;
	$seen[ $k ] = ( $seen[ $k ] ?? 0 ) + 1;
	return true;
} );
$ids = get_posts( array( 'post_type' => array( 'page', 'aw_campaign', 'post' ), 'post_status' => 'publish', 'posts_per_page' => 60, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC' ) );
$n = 0;
foreach ( $ids as $id ) {
	$p = get_post( $id );
	$html = apply_filters( 'the_content', $p->post_content );
	$n++;
}
foreach ( array( 'aw_block_home_sc' ) as $fn ) { if ( function_exists( $fn ) ) { $fn(); } }
restore_error_handler();
echo "rendered $n items\n";
ksort( $seen );
foreach ( $seen as $k => $c ) { echo "$c x $k\n"; }
