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
// SCF's flag is the switch: stub its lookup.
$GLOBALS['t_scf'] = array();
function acf_get_internal_post_type( $key, $kind ) {
	$t = substr( $key, strlen( 'post_type_' ) );
	return isset( $GLOBALS['t_scf'][ $t ] ) ? $GLOBALS['t_scf'][ $t ] : false;
}
ct_check( false === kits_content_type_is_off( 'aw_news' ), 'no SCF definition: not off (code registers it)' );
$GLOBALS['t_scf'] = array(
	'aw_news'  => array( 'ID' => 0, 'active' => false ),
	'aw_legal' => array( 'ID' => 12, 'active' => true ),
);
ct_check( true === kits_content_type_is_off( 'aw_news' ) && false === kits_content_type_is_off( 'aw_legal' ), 'SCF inactive is off, active is on' );
$s = kits_content_type_scf_state( 'aw_news' );
ct_check( 0 === $s['id'] && false === $s['active'], 'a JSON-only definition has id 0' );
ct_check( false === kits_content_type_is_off( 'post' ) && false === kits_content_type_is_off( 'page' ), 'core types are never off' );
ct_check( false === kits_content_type_is_off( 'planweb_entry' ), 'a type that is not switchable is never off' );
$r = kits_content_type_set_active( 'aw_nothing', true );
ct_check( false === $r['ok'] && 'error' === $r['state'], 'no SCF definition: read only, no change' );
$r = kits_content_type_set_active( 'aw_legal', true );
ct_check( true === $r['ok'] && 'unchanged' === $r['state'], 'already active: unchanged, nothing written' );
echo $fail ? "FAILED\n" : "all passed\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- command line.
