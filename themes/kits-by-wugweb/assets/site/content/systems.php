<?php
/**
 * Shared list helpers and the list filters. The trust panel ([aw_trust]) was in no page or template and was removed
 * (25 Oct 2026): an item's source and dates are in its Sources block and meta row (item-head.php).
 *
 *   Lists         the hub Pages' Query Loops (hubs.php, hub-blocks.php); the filters below drive them.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Shared helpers ---------- */

/**
 * Icon span: Kits Core's kits_icon().
 *
 * @param string $name  Icon name (see aw.css 4.7), or type-{slug} for a listing or Library type (aw-type-icons.css).
 * @param string $class Optional extra classes, e.g. 'kit-ico--type' (aw_type_icon()).
 * @return string
 */
if ( ! function_exists( 'aw_i' ) ) {
function aw_i( $name, $class = '' ) {
	return kits_icon( $name, $class ); // Remove with aw_date(): the last callers (faq-data.php, DirectoryWeb listing files) switch to kits_icon() once their open PRs merge.
}
}


/**
 * The one date component (owner, 14 Oct 2026): the calendar icon directly before the date, nothing between them.
 * Every visible date on the site goes through here (core post-date blocks get the same icon from CSS).
 *
 * @param string     $when Any date strtotime() reads (Y-m-d, a full timestamp string) or a Unix time.
 * @param string     $fmt  Display format.
 * @return string
 */
/*
 * One date format sitewide, Indian day-month-year (owner, 16 Oct 2026): "8 Oct 2026". WordPress's own date format
 * (core Post Date blocks, date_i18n( get_option( 'date_format' ) )) follows it too (the filter is in the theme's site layer now).
 */
if ( ! defined( 'AW_DATE_FORMAT' ) ) {
	define( 'AW_DATE_FORMAT', 'j M Y' );
}
// The pre_option_date_format filter that forces this format moved to the theme's site layer (assets/site/site.php, 19 Nov 2026).

if ( ! function_exists( 'aw_date' ) ) {
function aw_date( $when, $fmt = AW_DATE_FORMAT ) {
	return kits_date( $when, $fmt, 'aw-date' ); // Remove with aw_i(): last callers as above. The aw-date class is used by the site's CSS (aw.css, aw-meta.css).
}
}


/**
 * Date of the original publication when known, else the post date.
 *
 * @param int    $id     Post ID.
 * @param string $format Date format.
 * @return string
 */
if ( ! function_exists( 'aw_src_date' ) ) {
function aw_src_date( $id, $format = 'j M Y' ) {
	$d = (string) get_post_meta( $id, 'aw_source_date', true );
	return $d ? wp_date( $format, strtotime( $d . ' 12:00:00' ) ) : get_the_date( $format, $id );
}
}


/**
 * First term name of a taxonomy.
 *
 * @param int    $id  Post ID.
 * @param string $tax Taxonomy.
 * @return WP_Term|null
 */
if ( ! function_exists( 'aw_first_term' ) ) {
function aw_first_term( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}
}


/**
 * Plain-text excerpt.
 *
 * @param int $id    Post ID.
 * @param int $words Word limit.
 * @return string
 */
if ( ! function_exists( 'aw_text' ) ) {
function aw_text( $id, $words = 28 ) {
	return wp_trim_words( wp_strip_all_tags( get_the_excerpt( $id ) ), $words );
}
}


/**
 * List filters: post type => list of [query parameter, source, label]. The source is a taxonomy, "place" (the state,
 * from the LGD codes; places.php) or "publisher" (the news publisher's site). One type per section is the main filter;
 * Category is the shared one; issuer, publisher name on cards and organisation are labels, not filters (8 Oct 2026).
 * Several filters can apply at once; every filtered list is canonical to the plain list (indexing.php).
 */
const AW_LIST_FILTERS = array(
	'aw_legal'       => array( array( 'tag', 'post_tag', 'Document type' ), array( 'category_name', 'category', 'Category' ), array( 'state', 'place', 'State' ) ),
	'aw_news'        => array( array( 'publisher', 'publisher', 'Publisher' ), array( 'category_name', 'category', 'Category' ), array( 'state', 'place', 'Location' ) ),
	'post'           => array( array( 'tag', 'resource-kind', 'Type' ), array( 'category_name', 'category', 'Category' ) ), // resource-kind: the Resource type, plus "Sponsored" (a label) when an item has it
	'aw_opportunity' => array( array( 'tag', 'post_tag', 'Type' ), array( 'category_name', 'category', 'Category' ), array( 'state', 'place', 'Location' ) ),
	'aw_campaign'    => array( array( 'category_name', 'category', 'Category' ) ),
	'aw_press'       => array( array( 'format', 'press-format', 'Format' ), array( 'campaign', KITS_CAMPAIGN_LINK, 'Campaign' ) ), // Articles · Videos · Social posts; Campaign: the item's campaign link (owner, 17 and 20 Oct 2026)
);
/** Issuer values that are courts (shown darker on Library cards). */
const AW_COURT_ISSUERS = array( 'supreme-court', 'high-court', 'national-green-tribunal' );
/** Sort orders per list: key => label; the first is the default. Every list: Newest · Oldest · A–Z · Z–A ("term": category and tag pages). */
const AW_LIST_SORTS = array(
	'aw_news'        => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'aw_legal'       => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'post'           => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'aw_opportunity' => array( 'closing' => 'Closing soon', 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'aw_campaign'    => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'aw_press'       => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
	'term'           => array( 'new' => 'Newest first', 'old' => 'Oldest first', 'az' => 'A–Z', 'za' => 'Z–A' ),
);

/** Active filters on this request: param => list of value slugs (tag=a,b or tag[]=a&tag[]=b; WordPress's own query vars tag and category_name). */
if ( ! function_exists( 'aw_active_filters' ) ) {
function aw_active_filters( $type ) {
	$out = array();
	foreach ( AW_LIST_FILTERS[ $type ] ?? array() as $f ) {
		$raw = wp_unslash( $_GET[ $f[0] ] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- every value is run through sanitize_title() on the next line
		$v   = array_values( array_unique( array_filter( array_map( 'sanitize_title', is_array( $raw ) ? $raw : explode( ',', (string) $raw ) ) ) ) );
		if ( $v ) {
			$out[ $f[0] ] = $v;
		}
	}
	return $out;
}
}


/** The sort order on this request (a key of AW_LIST_SORTS), the list's default when none or unknown. */
if ( ! function_exists( 'aw_active_sort' ) ) {
function aw_active_sort( $type ) {
	$sorts = AW_LIST_SORTS[ $type ] ?? array();
	$s     = sanitize_key( wp_unslash( $_GET['sort'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	return isset( $sorts[ $s ] ) ? $s : (string) array_key_first( $sorts );
}
}


/** URL parameters for a set of filters (lists joined with commas). */
if ( ! function_exists( 'aw_filter_args' ) ) {
function aw_filter_args( $active ) {
	return array_map( fn( $v ) => implode( ',', (array) $v ), $active );
}
}


/** Publisher key of a news item: its site (no www.), as a URL value. Stored as aw_publisher when the source is saved. */
if ( ! function_exists( 'aw_publisher_key' ) ) {
function aw_publisher_key( $id ) {
	$host = function_exists( 'aw_host' ) ? aw_host( (string) get_post_meta( $id, 'aw_source_url', true ) ) : '';
	return sanitize_title( $host );
}
}


/** Query clauses for active filters: [tax_query, meta_query, post__in or null]. */
if ( ! function_exists( 'aw_filter_clauses' ) ) {
function aw_filter_clauses( $type, $active ) {
	$tq = array( 'relation' => 'AND' );
	$mq = array();
	$in = null;
	foreach ( AW_LIST_FILTERS[ $type ] ?? array() as $f ) {
		$v = (array) ( $active[ $f[0] ] ?? array() ); // several values of one filter: any of them
		if ( ! $v ) {
			continue;
		}
		if ( 'place' === $f[1] ) {
			$any = array( 'relation' => 'OR' );
			foreach ( $v as $slug ) {
				$p     = aw_place_by_slug( $slug );
				$any[] = $p ? aw_place_meta_clause( $p ) : array( 'key' => 'aw_state_code', 'value' => '-1' );
			}
			$mq[] = $any;
		} elseif ( 'publisher' === $f[1] ) {
			$mq[] = array( 'key' => 'aw_publisher', 'value' => $v, 'compare' => 'IN' );
		} elseif ( 'press-format' === $f[1] ) {
			$mq[] = array( 'key' => 'aw_press_group', 'value' => $v, 'compare' => 'IN' );
		} elseif ( 'resource-kind' === $f[1] ) { // Resource types, or Sponsored (a label, not a type): any of them
			$cats    = array_values( array_diff( $v, array( 'sponsored' ) ) );
			$sponsor = array( 'key' => 'aw_sponsored', 'value' => '1' );
			$by_type = array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $cats );
			if ( count( $cats ) === count( $v ) ) {
				$tq[] = $by_type;
			} elseif ( ! $cats ) {
				$mq[] = $sponsor;
			} else {
				$q  = array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' );
				$in = array_values( array_unique( array_merge( get_posts( $q + array( 'tax_query' => array( $by_type ) ) ), get_posts( $q + array( 'meta_query' => array( $sponsor ) ) ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
				$in = $in ? $in : array( 0 );
			}
		} else {
			$tq[] = array( 'taxonomy' => $f[1], 'field' => 'slug', 'terms' => $v, 'include_children' => true );
		}
	}
	return array( count( $tq ) > 1 ? $tq : array(), $mq, $in );
}
}


/**
 * Values of one filter among some items, with how many items have each: slug => [name, count].
 *
 * @param int[]  $ids    Post IDs.
 * @param string $source Taxonomy, "place" or "publisher".
 * @return array
 */
if ( ! function_exists( 'aw_filter_values' ) ) {
function aw_filter_values( $ids, $source ) {
	$seen = array();
	$name = array();
	if ( ! $ids ) {
		return array();
	}
	if ( in_array( $source, array( 'place', 'publisher', 'press-format', 'resource-kind' ), true ) ) {
		update_meta_cache( 'post', $ids ); // one query for all the items' meta, not one per item (audit 1, 19 Oct 2026)
	}
	if ( 'place' === $source ) {
		foreach ( $ids as $id ) {
			foreach ( aw_item_codes( $id )[0] as $c ) {
				$s = aw_place_state( $c );
				if ( $s ) {
					$seen[ $s->slug ][ $id ] = 1;
					$name[ $s->slug ]        = $s->name;
				}
			}
		}
	} elseif ( 'publisher' === $source ) {
		$pubs = function_exists( 'aw_publishers' ) ? aw_publishers() : array();
		foreach ( $ids as $id ) {
			$k = (string) get_post_meta( $id, 'aw_publisher', true );
			if ( '' !== $k ) {
				$host            = aw_host( (string) get_post_meta( $id, 'aw_source_url', true ) );
				$seen[ $k ][ $id ] = 1;
				$name[ $k ]      = $name[ $k ] ?? ( ! empty( $pubs[ $host ]['name'] ) ? $pubs[ $host ]['name'] : ( function_exists( 'aw_publisher_of' ) ? aw_publisher_of( $id )[0] : $host ) );
			}
		}
	} elseif ( 'press-format' === $source ) {
		foreach ( $ids as $id ) {
			$k = (string) get_post_meta( $id, 'aw_press_group', true );
			if ( isset( AW_PRESS_GROUPS[ $k ] ) ) {
				$seen[ $k ][ $id ] = 1;
				$name[ $k ]        = AW_PRESS_GROUPS[ $k ];
			}
		}
	} else {
		if ( 'resource-kind' === $source ) { // "Sponsored" only when an item is sponsored
			foreach ( $ids as $id ) {
				if ( get_post_meta( $id, 'aw_sponsored', true ) ) {
					$seen['sponsored'][ $id ] = 1;
					$name['sponsored']        = 'Sponsored';
				}
			}
			$source = 'post_tag';
		}
		foreach ( wp_get_object_terms( $ids, $source, array( 'fields' => 'all_with_object_id' ) ) as $t ) {
			$seen[ $t->slug ][ $t->object_id ] = 1;
			$name[ $t->slug ]                  = $t->name;
		}
	}
	$out = array();
	foreach ( $seen as $slug => $set ) {
		$out[ $slug ] = array( $name[ $slug ], count( $set ) );
	}
	uasort( $out, fn( $a, $b ) => strcasecmp( $a[0], $b[0] ) );
	return $out;
}
}


/**
 * Published items of a type matching a set of filters (IDs), for the filter counts. Cached in a transient per type and
 * filter set (audit item 3, owner 25 Oct 2026): the plain list and one-value filters only, and never an empty result,
 * so crawlers walking filter combinations or made-up values cannot fill wp_options. A save, trash, delete or status
 * change of an item of the type starts a new generation.
 *
 * @param string $type   Post type.
 * @param array  $active Filters: param => value slugs.
 * @return int[]
 */
if ( ! function_exists( 'aw_filter_ids' ) ) {
function aw_filter_ids( $type, $active ) {
	$cache = count( $active, COUNT_RECURSIVE ) - count( $active ) <= 1;
	if ( $cache ) {
		ksort( $active );
		$key = 'aw_lf_' . md5( $type . '|' . (int) get_option( 'aw_lf_gen_' . $type, 0 ) . '|' . wp_json_encode( $active ) );
		$ids = get_transient( $key );
		if ( is_array( $ids ) ) {
			return $ids;
		}
	}
	list( $tq, $mq, $in ) = aw_filter_clauses( $type, $active );
	$ids = array_map( 'intval', get_posts( array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'tax_query' => $tq, 'meta_query' => $mq ) + ( null === $in ? array() : array( 'post__in' => $in ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $cache && ( $ids || ! $active ) ) { // an empty result (an unknown value in the address) is not kept
		set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	}
	return $ids;
}
}


/**
 * Starts a new filter-ID generation for a post's type (old transients are never read again and expire). Once when the
 * first change of a request happens and once more at its end, so a list built while the item's terms were still being
 * set is not kept.
 */
if ( ! function_exists( 'aw_filter_ids_flush' ) ) {
function aw_filter_ids_flush( $post_id ) {
	static $done = array();
	$type = get_post_type( $post_id );
	if ( ! $type || ! isset( AW_LIST_FILTERS[ $type ] ) || isset( $done[ $type ] ) ) {
		return;
	}
	$done[ $type ] = true;
	$bump          = fn() => update_option( 'aw_lf_gen_' . $type, (int) get_option( 'aw_lf_gen_' . $type, 0 ) + 1, true );
	$bump();
	add_action( 'shutdown', $bump );
}
}

foreach ( array( 'save_post', 'wp_after_insert_post', 'trashed_post', 'untrashed_post', 'delete_post', 'set_object_terms' ) as $aw_hook ) {
	add_action( $aw_hook, 'aw_filter_ids_flush' ); // set_object_terms: the post ID is the first argument too
}
add_action( 'transition_post_status', fn( $new, $old, $post ) => $new !== $old ? aw_filter_ids_flush( $post->ID ) : null, 10, 3 );
foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $aw_hook ) {
	add_action(
		$aw_hook,
		function ( $mid, $id, $key ) {
			if ( in_array( $key, array( 'aw_publisher', 'aw_press_group', 'aw_sponsored', 'aw_state_code', 'aw_district_code' ), true ) ) {
				aw_filter_ids_flush( $id );
			}
		},
		10,
		3
	);
}

/**
 * The filter bar for a list: one dropdown per filter (several choices; counts respect the other active filters; values
 * with no items hidden; a filter with one value hidden), Sort on the right, and the active filters as removable chips.
 */
if ( ! function_exists( 'aw_list_filters' ) ) {
function aw_list_filters( $type ) {
	static $shown = array();
	if ( isset( $shown[ $type ] ) ) {
		return ''; // already in the section band
	}
	$shown[ $type ] = true;
	$active = aw_active_filters( $type );
	$sort   = aw_active_sort( $type );
	$sorts  = AW_LIST_SORTS[ $type ] ?? array();
	$keep   = $sort !== array_key_first( $sorts ) ? array( 'sort' => $sort ) : array();
	$all    = aw_hub_url( $type );
	$groups = '';
	$chips  = array();
	foreach ( AW_LIST_FILTERS[ $type ] ?? array() as $f ) {
		list( $param, $source, $label ) = $f;
		$mine   = $active[ $param ] ?? array();
		$others = array_diff_key( $active, array( $param => '' ) );
		// Items matching the other filters: the counts for this filter.
		$ids     = aw_filter_ids( $type, $others );
		$options = array();
		$allow   = in_array( $source, array( 'post_tag', 'resource-kind' ), true ) ? array_merge( aw_section_tags( $type ), array( 'sponsored' ) ) : ( 'category' === $source ? aw_section_categories( $type ) : null ); // only this section's lists (Sourcing)
		foreach ( aw_filter_values( $ids, $source ) as $slug => $v ) {
			if ( null !== $allow && ! in_array( (string) $slug, $allow, true ) ) {
				continue;
			}
			$on        = in_array( (string) $slug, $mine, true );
			$options[] = array( $v[0], (string) $slug, $on, $v[1], in_array( $source, array( 'post_tag', 'resource-kind' ), true ) && 'sponsored' !== $slug && function_exists( 'aw_tag_icon' ) ? aw_tag_icon( (string) $slug ) : '' ); // tags carry their icon
			if ( $on ) {
				$rest    = array_values( array_diff( $mine, array( (string) $slug ) ) );
				$without = $rest ? array_merge( $active, array( $param => $rest ) ) : $others;
				$chips[] = array( $label . ': ' . $v[0], add_query_arg( aw_filter_args( $without ) + $keep, $all ) );
			}
		}
		foreach ( $mine as $slug ) { // a chosen value the other filters leave with no items stays visible and removable
			if ( ! in_array( $slug, array_column( $options, 1 ), true ) ) {
				$term      = 'place' === $source || 'publisher' === $source || 'press-format' === $source ? null : get_term_by( 'slug', $slug, 'resource-kind' === $source ? 'post_tag' : $source );
				$name      = $term && ! is_wp_error( $term ) ? $term->name : ucwords( str_replace( '-', ' ', $slug ) );
				$options[] = array( $name, $slug, true, 0, '' );
				$rest      = array_values( array_diff( $mine, array( $slug ) ) );
				$chips[]   = array( $label . ': ' . $name, add_query_arg( aw_filter_args( $rest ? array_merge( $active, array( $param => $rest ) ) : $others ) + $keep, $all ) );
			}
		}
		$groups .= kits_filter_dropdown( $label, $param, $options ); // every hub the same (owner, 14 Oct 2026): one button per filter, Sort beside them; a "Filters" sheet on phones
	}
	$groups .= aw_sort_group( $type ); // phones: Sort is the first choice in the Filters sheet; from 768 the toolbar's segment (aw_sort_segment) is the control
	unset( $keep['sort'] ); // the Sort choice carries it
	// No chips (owner, 21 Oct 2026): each filter's button already shows what is chosen and changes it; one "Clear all" link remains.
	$bar = function_exists( 'kits_filter_bar' ) ? kits_filter_bar( $groups, array(), $all, '', $keep ) : '';
	return $bar . ( $chips && '' !== $bar ? '<a class="kit-filter-clear" href="' . esc_url( $all ) . '">Clear all</a>' : '' );
}
}


/** The sorts a list offers: key => label, none when it has one order or fewer than 2 items. */
if ( ! function_exists( 'aw_list_sorts' ) ) {
function aw_list_sorts( $type ) {
	$sorts = AW_LIST_SORTS[ $type ] ?? array();
	return count( $sorts ) < 2 || ( 'term' !== $type && (int) ( wp_count_posts( $type )->publish ?? 0 ) < 2 ) ? array() : $sorts;
}
}


/** Sort as a group of the Filters sheet (radio choices; the default sends nothing). Shown on phones only (aw.css). */
if ( ! function_exists( 'aw_sort_group' ) ) {
function aw_sort_group( $type ) {
	// the sort of a category or tag page keeps to its address (aw_head_below)
	$sorts = aw_list_sorts( $type );
	if ( ! $sorts || ! function_exists( 'kits_dd_open' ) ) {
		return '';
	}
	$cur  = aw_active_sort( $type );
	$id   = 'kit-dd-sort-' . wp_unique_id();
	$html = kits_dd_open( $id, 'kit-dd--sheet-only aw-dd-sort' ) . '<button type="button" class="kit-dd-btn" aria-controls="' . esc_attr( $id ) . '" aria-expanded="false" data-wp-bind--aria-expanded="callbacks.isOpen" data-wp-on--click="actions.toggle"><span class="kit-dd-label">Sort by</span> <span class="kit-dd-current">' . esc_html( preg_replace( '/ first$/', '', $sorts[ $cur ] ) ) . '</span><span class="kit-ico kit-ico--chevron-down" aria-hidden="true"></span></button>'
		. '<fieldset class="kit-dd-panel" id="' . esc_attr( $id ) . '" data-wp-bind--hidden="!callbacks.isOpen"><legend class="screen-reader-text">Sort by</legend><ul class="kit-dd-list">';
	foreach ( $sorts as $k => $l ) {
		$html .= '<li><label class="kit-dd-opt"><input type="radio" class="kit-dd-check" name="sort" value="' . esc_attr( array_key_first( $sorts ) === $k ? '' : $k ) . '"' . checked( $k, $cur, false ) . '><span class="kit-dd-text">' . esc_html( preg_replace( '/ first$/', '', $l ) ) . '</span></label></li>';
	}
	return kits_dd_render( $html . '</ul></fieldset></div>' );
}
}


/**
 * A list's sort as a segmented control for the toolbar: its section's orders (AW_LIST_SORTS), the filters kept.
 * Empty when the list has one order or fewer than 2 items (nothing to order).
 */
if ( ! function_exists( 'aw_sort_segment' ) ) {
function aw_sort_segment( $type, $base = '' ) {
	$sorts = aw_list_sorts( $type );
	if ( ! $sorts ) {
		return '';
	}
	$active = aw_active_filters( $type );
	$cur    = aw_active_sort( $type );
	$html   = '';
	foreach ( $sorts as $k => $l ) {
		$url   = add_query_arg( aw_filter_args( $active ) + ( array_key_first( $sorts ) === $k ? array() : array( 'sort' => $k ) ), '' !== $base ? $base : aw_hub_url( $type ) );
		$html .= '<a href="' . esc_url( $url ) . '"' . ( $k === $cur ? ' aria-current="true"' : '' ) . '>' . esc_html( preg_replace( '/ first$/', '', $l ) ) . '</a>';
	}
	aw_use_component_style( 'aw-hubs' ); // aw-sort-seg in the toolbar
	return '<nav class="kit-segment aw-sort-seg" aria-label="Sort">' . $html . '</nav>';
}
}


/** Keep the publisher key current when a news item's source changes. */
if ( ! function_exists( 'aw_publisher_sync' ) ) {
function aw_publisher_sync( $mid, $id, $key ) {
	if ( 'aw_source_url' === $key && 'aw_news' === get_post_type( $id ) ) {
		$k = aw_publisher_key( $id );
		'' === $k ? delete_post_meta( $id, 'aw_publisher' ) : update_post_meta( $id, 'aw_publisher', $k );
	}
}
}

add_action( 'updated_post_meta', 'aw_publisher_sync', 10, 3 );
add_action( 'added_post_meta', 'aw_publisher_sync', 10, 3 );
// The one-time fill of every news item's publisher key ran and was removed (audit item 16, flag confirmed on live 25 Oct 2026; see git history).

/*
 * Query blocks filtered by a taxonomy that has no public pages (e.g. the Library's "kind": act, rule, template).
 * WordPress drops such filters ("taxQuery" needs a viewable taxonomy), so the home page's "Laws and rules" and
 * "Letters and templates" columns showed the same items. Apply those filters here.
 */
add_filter(
	'query_loop_block_query_vars',
	function ( $vars, $block ) {
		$in = (array) ( $block->context['query']['taxQuery'] ?? array() );
		$in = array_diff_key( $in, array( 'include' => 1, 'exclude' => 1 ) ) ? $in : (array) ( $in['include'] ?? array() );
		foreach ( $in as $tax => $terms ) {
			$tax = function_exists( 'kits_taxonomy_current' ) ? kits_taxonomy_current( $tax ) : $tax; // blocks saved before the rename name aw_campaign_link (taxonomy-rename.php)
			if ( taxonomy_exists( $tax ) && ! is_taxonomy_viewable( $tax ) && $terms ) {
				$vars['tax_query']   = (array) ( $vars['tax_query'] ?? array() );
				$vars['tax_query'][] = array( 'taxonomy' => $tax, 'terms' => array_filter( array_map( 'intval', (array) $terms ) ), 'include_children' => false );
			}
		}
		return $vars;
	},
	10,
	2
);

/*
 * Same for a post type with no public pages (Media & PR, aw_press): WordPress keeps "postType" only when the type is
 * viewable and otherwise lists posts, so a Query Loop of press items showed Resources guides. Keep the type asked for.
 */
add_filter(
	'query_loop_block_query_vars',
	function ( $vars, $block ) {
		$type = (string) ( $block->context['query']['postType'] ?? '' );
		if ( $type && post_type_exists( $type ) && ! is_post_type_viewable( $type ) ) {
			$vars['post_type'] = $type;
		}
		return $vars;
	},
	10,
	2
);
