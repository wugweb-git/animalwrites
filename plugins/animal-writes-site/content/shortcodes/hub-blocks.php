<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/hub-blocks.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_news_meta_row' ) ) {
function aw_news_meta_row( $id ) {
	$src  = function_exists( 'aw_source_row_html' ) ? aw_source_row_html( $id ) : '';
	$time = function_exists( 'aw_rel_time_html' ) ? '<span class="wp-block-post-date kit-meta-item kit-meta-item--time aw-card-time">' . aw_rel_time_html( $id ) . '</span>' : '';
	if ( '' === $src . $time ) {
		return '';
	}
	aw_use_component_style( 'aw-meta' ); // aw-card-meta
	return '<div class="aw-card-meta kit-meta-row">' . $src . $time . '</div>';
}
}

if ( ! function_exists( 'aw_legal_kind_tag' ) ) {
function aw_legal_kind_tag( $id ) {
	$t = aw_legal_kinds( $id );
	if ( ! $t ) {
		return '';
	}
	$t = $t[0];
	return '<span class="kit-tag' . ( 'template' === $t->slug ? ' kit-tag--accent' : '' ) . '">' . aw_type_icon( 'lib-' . $t->slug ) . esc_html( $t->name ) . '</span>';
}
}

if ( ! function_exists( 'aw_type_icon' ) ) {
function aw_type_icon( $slug ) {
	aw_use_component_style( 'aw-type-icons' );
	return kits_icon( 'type-' . $slug, 'kit-ico--type' ); // kit-ico--type keeps its 1em size, spacing and the text colour
}
}
