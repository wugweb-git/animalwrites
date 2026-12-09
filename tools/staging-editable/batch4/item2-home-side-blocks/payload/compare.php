<?php
// Read-only. Compares the before and after renders of the Home block and the sidebar card (AW_B directory):
// visible text, link hrefs, and the key classes. Prints COMPARE_OK only when text and hrefs are identical and every
// class the old markup used is still present. Tag changes and new core classes are printed as information.
function aw_cmp_doc( $html ) {
	$d    = new DOMDocument();
	$prev = libxml_use_internal_errors( true );
	$d->loadHTML( '<?xml encoding="UTF-8"><div>' . $html . '</div>' );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );
	return $d->getElementsByTagName( 'div' )->item( 0 );
}
function aw_cmp_text( $root ) {
	// Whitespace is removed: the block markup has line breaks between elements that the old markup did not.
	return preg_replace( '/\s+/u', '', $root->textContent );
}
function aw_cmp_hrefs( $root ) {
	$out = array();
	foreach ( $root->getElementsByTagName( 'a' ) as $a ) {
		$out[] = $a->getAttribute( 'href' );
	}
	return $out;
}
function aw_cmp_classes( $root ) {
	$out = array();
	foreach ( $root->getElementsByTagName( '*' ) as $el ) {
		foreach ( preg_split( '/\s+/', trim( $el->getAttribute( 'class' ) ) ) as $tok ) {
			if ( '' !== $tok && ! isset( $out[ $tok ] ) ) {
				$out[ $tok ] = $el->tagName;
			}
		}
	}
	return $out;
}
$dir  = rtrim( (string) getenv( 'AW_B' ), '/' );
$ok   = true;
$info = array();
foreach ( array( 'home' => 'Home', 'side' => 'sidebar' ) as $k => $label ) {
	$b = aw_cmp_doc( file_get_contents( "$dir/$k-before.html" ) );
	$a = aw_cmp_doc( file_get_contents( "$dir/$k-after.html" ) );
	$t_ok = aw_cmp_text( $b ) === aw_cmp_text( $a );
	$h_ok = aw_cmp_hrefs( $b ) === aw_cmp_hrefs( $a );
	$cb   = aw_cmp_classes( $b );
	$ca   = aw_cmp_classes( $a );
	// WordPress' own attachment classes (attachment-*, size-*) are not theme classes; they are reported, not checked.
	$gone    = array_values( array_diff( array_keys( $cb ), array_keys( $ca ) ) );
	$missing = array_values( array_filter( $gone, static function ( $t ) { return ! preg_match( '/^(attachment-|size-)/', $t ); } ) );
	$dropped = array_values( array_diff( $gone, $missing ) );
	$moved   = array();
	foreach ( $cb as $tok => $tag ) {
		if ( isset( $ca[ $tok ] ) && $ca[ $tok ] !== $tag ) {
			$moved[] = "$tok ($tag->" . $ca[ $tok ] . ')';
		}
	}
	$added = array_values( array_diff( array_keys( $ca ), array_keys( $cb ) ) );
	echo "$label: text " . ( $t_ok ? 'identical' : 'DIFFERS' ) . ', hrefs ' . ( $h_ok ? 'identical' : 'DIFFER' )
		. ', old theme classes missing: ' . ( $missing ? implode( ' ', $missing ) : 'none' ) . "\n";
	if ( ! $t_ok ) {
		echo "  text before: " . substr( aw_cmp_text( $b ), 0, 300 ) . "\n  text after:  " . substr( aw_cmp_text( $a ), 0, 300 ) . "\n";
	}
	if ( $dropped ) {
		echo "  WordPress attachment classes not on the native img (not theme classes): " . implode( ' ', $dropped ) . "\n";
	}
	if ( $moved ) {
		echo "  tag changed for: " . implode( ', ', $moved ) . "\n";
	}
	echo "  classes added by core or the filter: " . ( $added ? implode( ' ', $added ) : 'none' ) . "\n";
	$ok = $ok && $t_ok && $h_ok && ! $missing;
}
echo $ok ? "COMPARE_OK\n" : "COMPARE_FAIL\n";
