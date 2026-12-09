<?php
// Renders the two functions as now on staging (after the swap, with the theme and filter loaded) into AW_B.
$dir = rtrim( (string) getenv( 'AW_B' ), '/' );
file_put_contents( "$dir/home-after.html", aw_block_home_content() );
file_put_contents( "$dir/side-after.html", aw_side_default_card() );
echo "rendered\n";
