<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/includes/campaign-record.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_camp_record_date' ) ) {
function aw_camp_record_date( $day ) {
	if ( function_exists( 'kits_date' ) ) {
		return kits_date( $day );
	}
	$ts = strtotime( $day . ' 12:00:00 Asia/Kolkata' );
	return $ts ? '<span class="kit-date aw-date"><span class="kit-ico kit-ico--calendar" aria-hidden="true"></span><time datetime="' . esc_attr( $day ) . '">' . esc_html( wp_date( 'j M Y', $ts ) ) . '</time></span>' : '';
}
}

if ( ! function_exists( 'aw_camp_metrics' ) ) {
function aw_camp_metrics( $id ) {
	$list = json_decode( (string) get_post_meta( $id, 'aw_campaign_metrics', true ), true );
	$out  = array();
	foreach ( is_array( $list ) ? $list : array() as $m ) {
		if ( is_array( $m ) && ! empty( $m['key'] ) ) {
			$out[ (string) $m['key'] ] = $m;
		}
	}
	return $out;
}
}
