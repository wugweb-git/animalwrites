<?php
// Read-only (no database writes). Renders the native block markup the way the new functions do and writes
// home-after.html and side-after.html to AW_B for compare.php. Loads the filter file from the scratch directory.
$dir = rtrim( (string) getenv( 'AW_B' ), '/' );
require_once "$dir/native-blocks.php";
$n = function_exists( 'aw_listing_public_count' ) ? aw_listing_public_count() : 0;
$n = $n >= 100 ? number_format_i18n( round( $n / 100 ) * 100 ) . '+' : ( $n ? number_format_i18n( $n ) : '' );
$prefix = $n ? esc_html( $n ) . ' organisations · ' : '';
$home = trim( do_blocks( file_get_contents( "$dir/home-block.html" ) ) );
$home = preg_replace_callback( '/(<p class="aw-content-trust[^"]*">)/', static function ( $m ) use ( $prefix ) { return $m[1] . $prefix; }, $home, 1 );
$side = trim( do_blocks( file_get_contents( "$dir/side-block.html" ) ) );
$side = str_replace( 'href="/help/"', 'href="' . esc_url( home_url( '/help/' ) ) . '"', $side );
file_put_contents( "$dir/home-after.html", $home );
file_put_contents( "$dir/side-after.html", $side );
echo 'rendered: home ' . strlen( $home ) . ' bytes, side ' . strlen( $side ) . " bytes\n";
