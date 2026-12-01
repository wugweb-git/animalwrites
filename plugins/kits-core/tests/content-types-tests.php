<?php
// Content types switch. Run from plugins/kits-core: php -r "define('ABSPATH', __DIR__.'/'); require 'tests/content-types-tests.php';"
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
$GLOBALS['t_opts'] = array();
if ( ! function_exists( 'add_action' ) ) {
	function add_action() {}
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter() {}
}
if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( $tag, $value ) {
		return $value;
	}
}
if ( ! function_exists( 'get_option' ) ) {
	function get_option( $k, $d = false ) {
		return array_key_exists( $k, $GLOBALS['t_opts'] ) ? $GLOBALS['t_opts'][ $k ] : $d;
	}
}
require dirname( __DIR__ ) . '/includes/content-types.php';
$fail = 0;
/** One check. */
function ct_check( $ok, $what ) {
	global $fail;
	$fail += $ok ? 0 : 1;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $what . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- command line.
}
ct_check( false === kits_content_type_is_off( 'aw_news' ), 'no entry: on' );
$GLOBALS['t_opts'][ KITS_CONTENT_TYPES_OPTION ] = array( 'aw_news' => '0', 'aw_legal' => '1' );
ct_check( true === kits_content_type_is_off( 'aw_news' ) && false === kits_content_type_is_off( 'aw_legal' ), 'saved 0 is off, 1 is on' );
ct_check( false === kits_content_type_is_off( 'post' ) && false === kits_content_type_is_off( 'page' ), 'core types are never off' );
ct_check( false === kits_content_type_is_off( 'planweb_entry' ), 'a type that is not switchable is never off' );
$c = kits_content_types_clean( array( 'aw_news' => '1', 'bogus' => '1', 'aw_press' => '' ) );
ct_check( '1' === $c['aw_news'] && '0' === $c['aw_press'] && ! isset( $c['bogus'] ), 'clean: known keys only, 1 or 0' );
ct_check( array_keys( $c ) === array_keys( kits_content_types_switchable() ), 'clean: every switchable key present' );
echo $fail ? "FAILED\n" : "all passed\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- command line.
