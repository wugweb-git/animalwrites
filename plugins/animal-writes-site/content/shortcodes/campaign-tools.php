<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/includes/campaign-tools.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_camp_is_lab_page' ) ) {
function aw_camp_is_lab_page( $id ) {
	return $id && 'lab-animals-rules-2026' === get_post_field( 'post_name', $id );
}
}

if ( ! function_exists( 'aw_camp_id' ) ) {
function aw_camp_id( $id = 0 ) {
	$id = $id ? (int) $id : (int) get_the_ID();
	return $id && 'aw_campaign' === get_post_type( $id ) ? $id : 0;
}
}

if ( ! function_exists( 'aw_camp_close_ts' ) ) {
function aw_camp_close_ts( $id ) {
	$day = (string) get_post_meta( $id, 'aw_campaign_close', true );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $day ) ? strtotime( $day . ' 00:00:00 Asia/Kolkata' ) + DAY_IN_SECONDS : 0;
}
}

if ( ! function_exists( 'aw_camp_open_ts' ) ) {
function aw_camp_open_ts( $id ) {
	$day = (string) get_post_meta( $id, 'aw_campaign_open', true );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $day ) ? strtotime( $day . ' 00:00:00 Asia/Kolkata' ) : 0;
}
}

if ( ! function_exists( 'aw_camp_state' ) ) {
function aw_camp_state( $id ) {
	$over = (string) get_post_meta( $id, 'aw_campaign_state_override', true );
	if ( in_array( $over, array( 'pre', 'active', 'post' ), true ) && '' !== trim( (string) get_post_meta( $id, 'aw_campaign_override_note', true ) ) ) {
		return $over;
	}
	$open = aw_camp_open_ts( $id );
	return $open && time() < $open ? 'pre' : 'active'; // the close date never closes it (owner, 2 Nov 2026)
}
}

if ( ! function_exists( 'aw_camp_is_open' ) ) {
function aw_camp_is_open( $id ) {
	return (bool) apply_filters( 'aw_camp_is_open', 'active' === aw_camp_state( $id ), $id );
}
}

if ( ! function_exists( 'aw_camp_shown_state' ) ) {
function aw_camp_shown_state( $id ) {
	if ( aw_camp_is_open( $id ) ) {
		return 'active';
	}
	return 'pre' === aw_camp_state( $id ) ? 'pre' : 'post';
}
}

if ( ! function_exists( 'aw_camp_window' ) ) {
function aw_camp_window( $id ) {
	$state = aw_camp_shown_state( $id );
	if ( 'active' !== $state ) {
		return 'pre' === $state ? 'upcoming' : 'closed';
	}
	$day = (string) get_post_meta( $id, 'aw_campaign_close', true );
	return $day && wp_date( 'Y-m-d', null, new DateTimeZone( 'Asia/Kolkata' ) ) === $day ? 'last-day' : 'open';
}
}

if ( ! function_exists( 'aw_camp_outcome' ) ) {
function aw_camp_outcome( $id ) {
	$labels = array( 'pending' => 'Pending', 'achieved' => 'Achieved', 'partial' => 'Partially achieved', 'not' => 'Not achieved', 'inconclusive' => 'Inconclusive' );
	$key    = (string) get_post_meta( $id, 'aw_campaign_outcome', true );
	$key    = isset( $labels[ $key ] ) ? $key : 'pending';
	$asof   = (string) get_post_meta( $id, 'aw_campaign_outcome_asof', true );
	if ( ! $asof && aw_camp_close_ts( $id ) ) {
		$asof = wp_date( 'Y-m-d', aw_camp_close_ts( $id ), new DateTimeZone( 'Asia/Kolkata' ) );
	}
	return array( $key, $labels[ $key ], $asof );
}
}

if ( ! function_exists( 'aw_camp_days_left' ) ) {
function aw_camp_days_left( $id ) {
	$ts = aw_camp_close_ts( $id );
	return $ts ? max( 0, (int) ceil( ( $ts - DAY_IN_SECONDS - time() ) / DAY_IN_SECONDS ) ) : 0;
}
}

if ( ! function_exists( 'aw_camp_cache_until' ) ) {
function aw_camp_cache_until( $id ) {
	$ts = aw_camp_open_ts( $id ) > time() ? aw_camp_open_ts( $id ) : aw_camp_close_ts( $id );
	if ( $ts && time() < $ts ) {
		$midnight = ( new DateTimeImmutable( 'tomorrow', new DateTimeZone( 'Asia/Kolkata' ) ) )->getTimestamp();
		do_action( 'litespeed_control_set_ttl', max( 60, min( $ts, $midnight ) - time() ) );
	}
}
}
