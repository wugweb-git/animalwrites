<?php
/**
 * Content type and Source: two taxonomies for News, Legal, Opportunities, Press and posts (owner, 28 Nov 2026).
 *
 * - kits_content_type (hierarchical): what kind of item it is. News, Press, Legal (act, rule, order, circular, notification,
 *   judgment, advisory, official release), Guidance (guide, template, faq, research), Opportunity (job, internship, fellowship,
 *   grant, volunteer), Event. Until now the specific kinds were loose tags in the same list as the Directory types.
 * - kits_source (flat): the publisher or organisation an item came from, one term each, with its website as term meta
 *   (kits_source_site). Until now it was free text on each item (aw_source_name), spelled differently from item to item.
 * - Neither has public addresses. aw_source_url stays on each item: it is the link to the specific article.
 * - Tools → Content taxonomies fills them from what the items already hold, on an administrator's click. It only adds:
 *   an item that already has a term in the taxonomy is skipped, and no tag or meta value is changed or removed.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KITS_CONTENT_TYPE       = 'kits_content_type';
const KITS_SOURCE             = 'kits_source';
const KITS_CONTENT_TAX_TYPES  = array( 'aw_news', 'aw_legal', 'aw_opportunity', 'aw_press', 'post' );

add_action(
	'init',
	function () {
		$common = array(
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'show_in_nav_menus'  => false,
			'show_tagcloud'      => false,
			'rewrite'            => false,
			'query_var'          => false,
		);
		register_taxonomy(
			KITS_CONTENT_TYPE,
			KITS_CONTENT_TAX_TYPES,
			array_merge(
				$common,
				array(
					'labels'       => array(
						'name'          => 'Content types',
						'singular_name' => 'Content type',
						'menu_name'     => 'Content types',
						'all_items'     => 'All content types',
						'edit_item'     => 'Edit content type',
						'add_new_item'  => 'Add content type',
						'search_items'  => 'Search content types',
						'not_found'     => 'No content types',
					),
					'description'  => 'What kind of item it is: news, press, legal order, guide, job. Not a tag.',
					'hierarchical' => true,
				)
			)
		);
		register_taxonomy(
			KITS_SOURCE,
			KITS_CONTENT_TAX_TYPES,
			array_merge(
				$common,
				array(
					'labels'       => array(
						'name'          => 'Sources',
						'singular_name' => 'Source',
						'menu_name'     => 'Sources',
						'all_items'     => 'All sources',
						'edit_item'     => 'Edit source',
						'add_new_item'  => 'Add source',
						'search_items'  => 'Search sources',
						'not_found'     => 'No sources',
					),
					'description'  => 'The publisher or organisation an item came from.',
					'hierarchical' => false,
				)
			)
		);
		register_term_meta(
			KITS_SOURCE,
			'kits_source_site',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	},
	5
);

/**
 * Content type tree: parent name => child slug => child name.
 *
 * @return array<string, array<string, string>>
 */
function kits_content_type_tree() {
	return array(
		'News'        => array(),
		'Press'       => array(),
		'Legal'       => array(
			'act'              => 'Act',
			'rule'             => 'Rule',
			'order'            => 'Order',
			'circular'         => 'Circular',
			'notification'     => 'Notification',
			'judgment'         => 'Judgment',
			'advisory'         => 'Advisory',
			'official-release' => 'Official release',
		),
		'Guidance'    => array(
			'guide'    => 'Guide',
			'template' => 'Template',
			'faq'      => 'FAQ',
			'research' => 'Research',
		),
		'Opportunity' => array(
			'job'        => 'Job',
			'internship' => 'Internship',
			'fellowship' => 'Fellowship',
			'grant'      => 'Grant',
			'volunteer'  => 'Volunteer',
		),
		'Event'       => array(),
	);
}

/** Post type => the content type an item gets when no specific tag applies. */
function kits_content_type_defaults() {
	return array(
		'aw_news'        => 'News',
		'aw_press'       => 'Press',
		'aw_legal'       => 'Legal',
		'aw_opportunity' => 'Opportunity',
	);
}

/**
 * Make sure the content type terms exist; returns name or slug => term_id.
 *
 * @return array<string, int>
 */
function kits_content_type_ensure() {
	$ids = array();
	foreach ( kits_content_type_tree() as $parent => $children ) {
		$p = term_exists( $parent, KITS_CONTENT_TYPE );
		if ( ! $p ) {
			$p = wp_insert_term( $parent, KITS_CONTENT_TYPE );
		}
		if ( is_wp_error( $p ) ) {
			continue;
		}
		$pid            = (int) ( is_array( $p ) ? $p['term_id'] : $p );
		$ids[ $parent ] = $pid;
		foreach ( $children as $slug => $name ) {
			$c = get_term_by( 'slug', $slug, KITS_CONTENT_TYPE );
			if ( ! $c ) {
				$c = wp_insert_term(
					$name,
					KITS_CONTENT_TYPE,
					array(
						'slug'   => $slug,
						'parent' => $pid,
					)
				);
				if ( is_wp_error( $c ) ) {
					continue;
				}
				$ids[ $slug ] = (int) $c['term_id'];
			} else {
				$ids[ $slug ] = (int) $c->term_id;
			}
		}
	}
	return $ids;
}

/**
 * Fill both taxonomies from what the items hold. Adds only; skips an item that already has a term; stops after $seconds
 * and says so, so a second click carries on.
 *
 * @param int $seconds Time budget.
 * @return array<string, int|bool> Counts and whether it finished.
 */
function kits_content_taxonomies_fill( $seconds = 20 ) {
	$start = microtime( true );
	$ids   = kits_content_type_ensure();
	$defs  = kits_content_type_defaults();
	$kinds = array();
	foreach ( kits_content_type_tree() as $children ) {
		$kinds = array_merge( $kinds, array_keys( $children ) );
	}
	$res  = array(
		'content_type' => 0,
		'source'       => 0,
		'new_sources'  => 0,
		'finished'     => true,
	);
	$page = 1;
	do {
		$q = new WP_Query(
			array(
				'post_type'              => KITS_CONTENT_TAX_TYPES,
				'post_status'            => 'any',
				'posts_per_page'         => 100,
				'paged'                  => $page,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'no_found_rows'          => false,
				'update_post_term_cache' => false,
			)
		);
		foreach ( $q->posts as $pid ) {
			if ( microtime( true ) - $start > $seconds ) {
				$res['finished'] = false;
				return $res;
			}
			$type = get_post_type( $pid );
			if ( ! has_term( '', KITS_CONTENT_TYPE, $pid ) ) {
				$slugs = wp_get_post_terms( $pid, 'post_tag', array( 'fields' => 'slugs' ) );
				$hit   = is_wp_error( $slugs ) ? array() : array_values( array_intersect( $kinds, $slugs ) );
				$set   = array();
				foreach ( $hit as $slug ) {
					if ( isset( $ids[ $slug ] ) ) {
						$set[] = $ids[ $slug ];
					}
				}
				if ( ! $set && isset( $defs[ $type ], $ids[ $defs[ $type ] ] ) ) {
					$set[] = $ids[ $defs[ $type ] ];
				}
				if ( $set ) {
					wp_set_object_terms( $pid, $set, KITS_CONTENT_TYPE );
					++$res['content_type'];
				}
			}
			if ( ! has_term( '', KITS_SOURCE, $pid ) ) {
				$name = trim( (string) get_post_meta( $pid, 'aw_source_name', true ) );
				if ( '' !== $name ) {
					$t = term_exists( $name, KITS_SOURCE );
					if ( ! $t ) {
						$t = wp_insert_term( $name, KITS_SOURCE );
						if ( ! is_wp_error( $t ) ) {
							++$res['new_sources'];
							$host = wp_parse_url( (string) get_post_meta( $pid, 'aw_source_url', true ), PHP_URL_HOST );
							if ( $host ) {
								update_term_meta( (int) $t['term_id'], 'kits_source_site', sanitize_text_field( preg_replace( '/^www\./', '', $host ) ) );
							}
						}
					}
					if ( ! is_wp_error( $t ) ) {
						wp_set_object_terms( $pid, (int) ( is_array( $t ) ? $t['term_id'] : $t ), KITS_SOURCE );
						++$res['source'];
					}
				}
			}
		}
		++$page;
	} while ( $page <= $q->max_num_pages );
	return $res;
}

/** Counts for the screen: items still without a content type or a source name that has no term. */
function kits_content_taxonomies_counts() {
	$out = array();
	foreach ( KITS_CONTENT_TAX_TYPES as $pt ) {
		$c = wp_count_posts( $pt );
		if ( $c ) {
			$out[ $pt ] = (int) array_sum( array_map( 'intval', (array) $c ) );
		}
	}
	return array(
		'Items on these post types' => array_sum( $out ),
		'Content types now'         => (int) wp_count_terms( array( 'taxonomy' => KITS_CONTENT_TYPE, 'hide_empty' => false ) ),
		'Sources now'               => (int) wp_count_terms( array( 'taxonomy' => KITS_SOURCE, 'hide_empty' => false ) ),
	);
}

add_action(
	'admin_menu',
	function () {
		add_management_page( 'Content taxonomies', 'Content taxonomies', 'manage_options', 'kits-content-taxonomies', 'kits_content_taxonomies_screen' );
	}
);

add_filter(
	'kits_frame_extra_screens',
	function ( $screens ) {
		$screens['kits-content-taxonomies'] = array( 'manage_options', 'kits-tools' );
		return $screens;
	}
);

/** The screen, in the Kits frame. */
function kits_content_taxonomies_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( 'Sorry, you are not allowed to do this.' ) );
	}
	kits_frame_screen( 'kits-content-taxonomies', 'Content taxonomies', 'kits_content_taxonomies_body' );
}

/** What the screen prints: counts, the last result, and one button. */
function kits_content_taxonomies_body(): void {
	$last = get_option( 'kits_content_taxonomies_last', array() );
	if ( is_array( $last ) && $last ) {
		printf(
			'<div class="notice notice-success"><p>%s</p></div>',
			esc_html(
				sprintf(
					'Last run: %d items got a content type, %d got a source, %d new sources. %s',
					(int) ( $last['content_type'] ?? 0 ),
					(int) ( $last['source'] ?? 0 ),
					(int) ( $last['new_sources'] ?? 0 ),
					! empty( $last['finished'] ) ? 'Finished.' : 'Time ran out: click again to carry on.'
				)
			)
		);
	}
	echo '<p>' . esc_html( 'Fill adds a content type (from the item\'s kind tag, else its post type) and a source (from its source name) to every item that has none. Tags and source names are not changed or removed.' ) . '</p>';
	echo '<table class="widefat striped"><tbody>';
	foreach ( kits_content_taxonomies_counts() as $label => $n ) {
		printf( '<tr><td>%s</td><td>%s</td></tr>', esc_html( $label ), esc_html( number_format_i18n( $n ) ) );
	}
	echo '</tbody></table>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'kits_content_taxonomies' );
	echo '<input type="hidden" name="action" value="kits_content_taxonomies">';
	submit_button( 'Fill now' );
	echo '</form>';
}

add_action(
	'admin_post_kits_content_taxonomies',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html( 'Sorry, you are not allowed to do this.' ) );
		}
		check_admin_referer( 'kits_content_taxonomies' );
		update_option( 'kits_content_taxonomies_last', kits_content_taxonomies_fill(), false );
		wp_safe_redirect( admin_url( 'tools.php?page=kits-content-taxonomies' ) );
		exit;
	}
);
