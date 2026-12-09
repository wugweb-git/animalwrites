<?php
// Read-only (no database writes). Renders the stored block markup (home-block.html, side-block.html) with do_blocks,
// fills the tokens the way the PHP does, and compares with the captured before-renders.
$dir = rtrim( (string) getenv( 'AW_B' ), '/' );
$home_rt = trim( do_blocks( file_get_contents( "$dir/home-block.html" ) ) );
$side_rt = trim( do_blocks( file_get_contents( "$dir/side-block.html" ) ) );
$n    = function_exists( 'aw_listing_public_count' ) ? aw_listing_public_count() : 0;
$n    = $n >= 100 ? number_format_i18n( round( $n / 100 ) * 100 ) . '+' : ( $n ? number_format_i18n( $n ) : '' );
$img  = wp_attachment_is_image( AW_CONTENT_PHOTO ) ? wp_get_attachment_image( AW_CONTENT_PHOTO, 'full', false, array( 'class' => 'aw-content-bg', 'alt' => '', 'sizes' => '1280px', 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
$simg = wp_get_attachment_image( 8747, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
$surl = esc_url( home_url( '/help/' ) );
$home_out = strtr( $home_rt, array( '{{IMG}}' => $img, '{{TRUST_PREFIX}}' => ( $n ? esc_html( $n ) . ' organisations · ' : '' ) ) );
$side_out = strtr( $side_rt, array( '{{IMG}}' => $simg, '{{HELP_URL}}' => $surl ) );
$ok_h = ( $home_out === file_get_contents( "$dir/home-before.html" ) );
$ok_s = ( $side_out === file_get_contents( "$dir/side-before.html" ) );
echo 'block home identical: ' . ( $ok_h ? 'yes' : 'NO' ) . ' (' . strlen( $home_out ) . " bytes)\n";
echo 'block side identical: ' . ( $ok_s ? 'yes' : 'NO' ) . ' (' . strlen( $side_out ) . " bytes)\n";
echo ( $ok_h && $ok_s ) ? "ROUNDTRIP_OK\n" : "ROUNDTRIP_DIFF\n";
