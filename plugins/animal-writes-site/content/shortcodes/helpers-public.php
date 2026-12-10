<?php
/**
 * Helpers the shortcodes call, from themes/kits-by-wugweb/assets/site/content/helpers-public.php. Cut from the theme, not copied: one
 * definition. Loaded by includes/content-model.php on plugins_loaded, and by the theme's fallback when this plugin
 * is not active, so they exist wherever the shortcodes do.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_helpers_labels' ) ) {
function aw_helpers_labels( $saved, array $map ) {
	$out = array();
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) $saved ) ) ) as $v ) {
		if ( isset( $map[ $v ] ) ) {
			$out[] = $map[ $v ];
		}
	}
	return $out;
}
}

if ( ! function_exists( 'aw_helpers_people' ) ) {
function aw_helpers_people() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = array();
	if ( ! function_exists( 'aw_crm_on' ) || ! aw_crm_on() ) {
		return $cache;
	}
	$tag = FluentCrmApi( 'tags' )->getInstance()->where( 'slug', 'helper-approved' )->first();
	if ( ! $tag ) {
		return $cache;
	}
	foreach ( \FluentCrm\App\Models\Subscriber::filterByTags( array( (int) $tag->id ) )->limit( 500 )->get() as $c ) {
		$f = (array) $c->custom_fields();
		if ( '1' !== trim( (string) ( $f['vol_helper_public'] ?? '' ) ) || '1' !== trim( (string) ( $f['vol_verify_ok'] ?? '' ) ) ) {
			continue; // both ticks are needed; a later send with a box unticked sets it to 0 and takes the person off (forms-fluentforms.php)
		}
		$first = trim( (string) $c->first_name );
		if ( '' === $first ) {
			continue;
		}
		$place  = array_filter( array( trim( (string) ( $f['vol_district'] ?? '' ) ), trim( (string) ( $f['vol_state'] ?? '' ) ) ) );
		$offers = array_merge(
			aw_helpers_labels( $f['vol_help'] ?? '', AW_HELPERS_ROLES ),
			aw_helpers_labels( $f['vol_can_do'] ?? '', AW_HELPERS_CAN_DO )
		);
		$cache[] = array(
			'name'   => $first,
			'place'  => implode( ', ', $place ),
			'offers' => $offers,
		);
	}
	usort( $cache, fn( $a, $b ) => strcasecmp( $a['place'] . $a['name'], $b['place'] . $b['name'] ) );
	return $cache;
}
}

if ( ! function_exists( 'aw_helpers_html' ) ) {
function aw_helpers_html() {
	$people = aw_helpers_people();
	if ( ! $people ) {
		return '';
	}
	aw_use_component_style( 'aw-directory' ); // aw-org-links-group, aw-org-links
	$items = '';
	foreach ( array_slice( $people, 0, 60 ) as $p ) {
		$items .= '<li>' . esc_html( $p['name'] )
			. ( '' !== $p['place'] ? ', ' . esc_html( $p['place'] ) : '' )
			. ( $p['offers'] ? ' (' . esc_html( implode( '; ', $p['offers'] ) ) . ')' : '' ) . '</li>';
	}
	return '<div class="aw-org-links"><section class="aw-org-links-group aw-org-people"><h2>Helpers</h2><ul>' . $items . '</ul></section></div>';
}
}
