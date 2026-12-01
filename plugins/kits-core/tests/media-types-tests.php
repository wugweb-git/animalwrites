<?php
// Media type: extension to type. Run from plugins/kits-core: php -r "define('ABSPATH', __DIR__.'/'); require 'tests/media-types-tests.php';"
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter() {}
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action() {}
}
require dirname( __DIR__ ) . '/includes/media-types.php';
$fail  = 0;
$cases = array(
	'a.JPG'  => 'Image', 'b.jpeg' => 'Image', 'c.avif' => 'Image', 'd.webp' => 'Image',
	'e.svg'  => 'Vector', 'f.ico' => 'Icon', 'g.mp4' => 'Video', 'h.mp3' => 'Audio',
	'i.pdf'  => 'Document', 'j.docx' => 'Document', 'k.zip' => 'Archive', 'l.xyz' => 'Other', 'noext' => 'Other',
);
foreach ( $cases as $file => $want ) {
	$got = kits_media_type_for( $file );
	if ( $got !== $want ) {
		echo "FAIL $file: $got, want $want\n";
		++$fail;
	} else {
		echo "ok   $file => $got\n";
	}
}
$names = kits_media_type_names();
foreach ( kits_media_type_map() as $ext => $name ) {
	if ( ! in_array( $name, $names, true ) ) {
		echo "FAIL $ext maps to unlisted $name\n";
		++$fail;
	}
}
echo $fail ? "FAILED\n" : "all passed\n";
