<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/sections.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_find_help_top_types' ) ) {
function aw_find_help_top_types( $n = 6 ) {
	$slugs = function_exists( 'aw_listing_type_slugs' ) ? array_values( array_filter( (array) aw_listing_type_slugs() ) ) : array();
	if ( ! $slugs ) {
		return array();
	}
	$out = get_transient( 'aw_find_help_types' );
	if ( is_array( $out ) ) {
		return array_slice( $out, 0, $n );
	}
	global $wpdb;
	$in   = implode( ',', array_fill( 0, count( $slugs ), '%s' ) );
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one grouped count, cached below
		$wpdb->prepare(
			"SELECT t.slug, t.name, COUNT(DISTINCT p.ID) AS n FROM {$wpdb->terms} t
			INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id AND tt.taxonomy = 'post_tag'
			INNER JOIN {$wpdb->term_relationships} tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
			INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id AND p.post_type = 'aw_listing' AND p.post_status = 'publish'
			WHERE t.slug IN ($in) GROUP BY t.term_id, t.slug, t.name ORDER BY n DESC, t.name ASC LIMIT 12", // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- $in is only %s placeholders
			$slugs
		)
	);
	$out = array();
	foreach ( (array) $rows as $r ) {
		$out[] = array( (string) $r->slug, html_entity_decode( (string) $r->name, ENT_QUOTES, 'UTF-8' ) );
	}
	set_transient( 'aw_find_help_types', $out, DAY_IN_SECONDS ); // a day at most, so a change to the type list shows too
	return array_slice( $out, 0, $n );
}
}
