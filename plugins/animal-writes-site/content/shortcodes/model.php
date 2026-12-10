<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/model.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_rel_ids' ) ) {
function aw_rel_ids( $post_id, $key ) {
	return array_values( array_filter( array_map( 'intval', (array) get_post_meta( $post_id, $key, false ) ) ) );
}
}

if ( ! function_exists( 'aw_campaign_partner_ids' ) ) {
function aw_campaign_partner_ids( $id ) {
	$csv = array_map( 'intval', explode( ',', (string) get_post_meta( $id, 'aw_campaign_partners', true ) ) );
	return array_values( array_unique( array_filter( array_merge( $csv, aw_rel_ids( $id, 'aw_participant' ) ) ) ) );
}
}

if ( ! function_exists( 'aw_category_help_types' ) ) {
function aw_category_help_types( $term_id ) {
	return array_map( 'intval', (array) get_term_meta( $term_id, 'aw_help_types', true ) );
}
}
