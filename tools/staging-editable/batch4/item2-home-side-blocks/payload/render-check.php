<?php
// Renders the two functions as now on staging and compares them with the captured before-renders.
// Writes scratch files only (into the directory in AW_B). Prints RENDER_OK only when both are byte-identical.
$dir  = rtrim( (string) getenv( 'AW_B' ), '/' );
$home = aw_block_home_content();
$side = aw_side_default_card();
file_put_contents( "$dir/home-after.html", $home );
file_put_contents( "$dir/side-after.html", $side );
$before_h = file_get_contents( "$dir/home-before.html" );
$before_s = file_get_contents( "$dir/side-before.html" );
$ok_h = ( $home === $before_h );
$ok_s = ( $side === $before_s );
echo 'home: ' . strlen( $home ) . ' bytes, before ' . strlen( $before_h ) . ', identical ' . ( $ok_h ? 'yes' : 'NO' ) . "\n";
echo 'side: ' . strlen( $side ) . ' bytes, before ' . strlen( $before_s ) . ', identical ' . ( $ok_s ? 'yes' : 'NO' ) . "\n";
echo ( $ok_h && $ok_s ) ? "RENDER_OK\n" : "RENDER_DIFF\n";
