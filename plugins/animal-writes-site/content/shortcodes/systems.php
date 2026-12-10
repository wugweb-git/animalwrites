<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/systems.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_text' ) ) {
function aw_text( $id, $words = 28 ) {
	return wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), $words );
}
}

if ( ! function_exists( 'aw_active_sort' ) ) {
function aw_active_sort( $type ) {
	$sorts = AW_LIST_SORTS[ $type ] ?? array();
	$s     = sanitize_key( wp_unslash( $_GET['sort'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	return isset( $sorts[ $s ] ) ? $s : (string) array_key_first( $sorts );
}
}
