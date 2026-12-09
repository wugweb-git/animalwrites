<?php
/**
 * Content type and Source: two taxonomies for News, Legal, Opportunities, Press and posts (owner, 28 Nov 2026).
 *
 * - kits_content_type (hierarchical): what kind of item it is. News, Press, Legal (act, rule, order, circular,
 *   judgment, advisory, official release), Guidance (guide, template, faq, research), Opportunity (job, internship, fellowship,
 *   grant), Event, Page, Profile, Form, Survey, Timeline. Until now the specific kinds were loose tags in the same list as the Directory types.
 * - kits_source (flat): the publisher or organisation an item came from, one term each, with its website as term meta
 *   (kits_source_site). Until now it was free text on each item (aw_source_name), spelled differently from item to item.
 * - kits_animal (flat): which animals an item is about, one list for Directory listings and content (owner, 28 Nov 2026:
 *   one vocabulary, no separate species taxonomy). Listings are filled from their comma-separated aw_animals text.
 * - None has public addresses. aw_source_url stays on each item: it is the link to the specific article.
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
const KITS_ANIMAL             = 'kits_animal';
const KITS_CONTENT_TAX_TYPES  = array( 'aw_news', 'aw_legal', 'aw_opportunity', 'aw_press', 'post' );

/**
 * Register a taxonomy only when it does not exist yet: SCF's Local JSON (acf-json/taxonomy_*.json, init 5) registers
 * it first when SCF is active; with SCF off this code registers it, so nothing breaks.
 *
 * @param string          $tax   Taxonomy key.
 * @param string|string[] $types Post types.
 * @param array           $args  register_taxonomy() arguments.
 */
function kits_register_taxonomy_once( $tax, $types, $args ) {
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, $types, $args );
	}
}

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
		kits_register_taxonomy_once(
			KITS_CONTENT_TYPE,
			array_merge( KITS_CONTENT_TAX_TYPES, array( 'page' ) ), // pages too (owner, 1 Dec 2026)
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
					'description'  => 'What kind of item it is: news, press, legal order, guide, job, page, form, survey. Not a tag.',
					'hierarchical' => true,
				)
			)
		);
		kits_register_taxonomy_once(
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
		kits_register_taxonomy_once(
			KITS_ANIMAL,
			array_merge( array( 'aw_listing' ), KITS_CONTENT_TAX_TYPES ),
			array_merge(
				$common,
				array(
					'labels'       => array(
						'name'          => 'Animals',
						'singular_name' => 'Animal',
						'menu_name'     => 'Animals',
						'all_items'     => 'All animals',
						'edit_item'     => 'Edit animal',
						'add_new_item'  => 'Add animal',
						'search_items'  => 'Search animals',
						'not_found'     => 'No animals',
					),
					'description'  => 'Which animals an item is about. One list for the Directory and content.',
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
	6
);

/**
 * Content type tree: parent name => child slug => child name.
 *
 * What a content type is (owner, 1 Dec 2026): a published item with its own page, a card block and a page pattern; it
 * may take input (forms, surveys). A modal, popup, drawer or banner is a block, not a type. A layout (mosaic, grid,
 * masonry, ajax library) is a pattern and is not a taxonomy. A term is added only when its card and pattern exist;
 * Survey and Timeline stay empty until then. No Gallery (a gallery is a pattern) and no Media file (a media file has
 * no page of its own, so `attachment` is not attached to this taxonomy).
 * Profile: a Resource tagged "profile" (kits_is_profile() reads this term), so it is a term here and not data only.
 * Removed 1 Dec 2026: Notification (under Legal) and Volunteer (under Opportunity). Template stays under Guidance.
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
		),
		'Event'       => array(),
		'Page'        => array(),
		'Profile'     => array(),
		'Form'        => array(),
		'Survey'      => array(),
		'Timeline'    => array(),
	);
}

/**
 * Animal terms: slug => array( name, words that mean it in aw_animals text ).
 *
 * @return array<string, array{0: string, 1: string[]}>
 */
function kits_animal_terms() {
	return array(
		'dogs'      => array( 'Dogs', array( 'dog', 'dogs', 'puppy', 'puppies', 'canine', 'stray dogs' ) ),
		'cats'      => array( 'Cats', array( 'cat', 'cats', 'kitten', 'kittens', 'feline' ) ),
		'cattle'    => array( 'Cattle', array( 'cattle', 'cow', 'cows', 'bull', 'bulls', 'bullock', 'buffalo', 'buffaloes', 'calf', 'calves', 'gau' ) ),
		'birds'     => array( 'Birds', array( 'bird', 'birds', 'pigeon', 'pigeons', 'parrot', 'parrots', 'kite', 'kites', 'poultry' ) ),
		'horses'    => array( 'Horses and donkeys', array( 'horse', 'horses', 'donkey', 'donkeys', 'equine', 'equines', 'pony', 'ponies', 'mule', 'mules' ) ),
		'goats'     => array( 'Goats and sheep', array( 'goat', 'goats', 'sheep' ) ),
		'pigs'      => array( 'Pigs', array( 'pig', 'pigs' ) ),
		'monkeys'   => array( 'Monkeys', array( 'monkey', 'monkeys', 'langur', 'langurs', 'macaque', 'macaques', 'primate', 'primates' ) ),
		'elephants' => array( 'Elephants', array( 'elephant', 'elephants' ) ),
		'camels'    => array( 'Camels', array( 'camel', 'camels' ) ),
		'reptiles'  => array( 'Reptiles', array( 'snake', 'snakes', 'reptile', 'reptiles', 'turtle', 'turtles', 'tortoise', 'tortoises' ) ),
		'wildlife'  => array( 'Wildlife', array( 'wildlife', 'wild animals', 'wild', 'leopard', 'leopards', 'tiger', 'tigers', 'deer' ) ),
		'all'       => array( 'All animals', array( 'all animals', 'all species', 'any animal' ) ),
		'other'     => array( 'Other animals', array( 'other animals', 'exotic', 'rabbit', 'rabbits' ) ),
	);
}

/** Animal terms an aw_animals text names: list of slugs. */
function kits_animal_from_text( $text ) {
	$text = strtolower( (string) $text );
	$out  = array();
	foreach ( kits_animal_terms() as $slug => $def ) {
		foreach ( $def[1] as $w ) {
			if ( preg_match( '/(^|[^a-z])' . preg_quote( $w, '/' ) . '([^a-z]|$)/', $text ) ) {
				$out[] = $slug;
				break;
			}
		}
	}
	return $out;
}

/** Post type => the content type an item gets when no specific tag applies. */
function kits_content_type_defaults() {
	return array(
		'aw_news'        => 'News',
		'aw_press'       => 'Press',
		'aw_legal'       => 'Legal',
		'aw_opportunity' => 'Opportunity',
		'page'           => 'Page',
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
 * Fill the taxonomies from what the items hold. Adds only; skips an item that already has a term. It works through
 * items in ID order and saves where it stopped, so after the time budget a second click carries on from there
 * instead of starting again; when it reaches the end the position is cleared.
 *
 * @param int $seconds Time budget.
 * @return array<string, int|bool> Counts and whether it finished.
 */
function kits_content_taxonomies_fill( $seconds = 20 ) {
	global $wpdb;
	$start = microtime( true );
	$ids   = kits_content_type_ensure();
	if ( isset( $ids['Event'] ) ) {
		$ids['event'] = $ids['Event']; // the tag "event" means the Event content type (it has no child terms)
	}
	$defs  = kits_content_type_defaults();
	$kinds = array( 'event' );
	foreach ( kits_content_type_tree() as $children ) {
		$kinds = array_merge( $kinds, array_keys( $children ) );
	}
	$res  = array(
		'content_type'  => 0,
		'source'        => 0,
		'new_sources'   => 0,
		'animal'        => 0,
		'animal_failed' => 0,
		'finished'      => true,
	);
	$aids = array();
	foreach ( kits_animal_terms() as $slug => $def ) {
		$t = get_term_by( 'slug', $slug, KITS_ANIMAL );
		if ( ! $t ) {
			$t = wp_insert_term( $def[0], KITS_ANIMAL, array( 'slug' => $slug ) );
			if ( is_wp_error( $t ) ) {
				$existing      = (int) $t->get_error_data( 'term_exists' ); // a term with this name exists under another slug: use it
				$aids[ $slug ] = $existing;
				if ( ! $existing ) {
					++$res['animal_failed'];
				}
			} else {
				$aids[ $slug ] = (int) $t['term_id'];
			}
		} else {
			$aids[ $slug ] = (int) $t->term_id;
		}
	}
	$cursor = (int) get_option( 'kits_content_taxonomies_cursor', 0 );
	$where  = function ( $sql ) use ( &$cursor, $wpdb ) {
		return $sql . $wpdb->prepare( " AND {$wpdb->posts}.ID > %d", $cursor );
	};
	add_filter( 'posts_where', $where );
	while ( true ) {
		$q = new WP_Query(
			array(
				'post_type'              => array_merge( array( 'aw_listing' ), KITS_CONTENT_TAX_TYPES ),
				'post_status'            => 'any',
				'posts_per_page'         => 100,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'suppress_filters'       => false,
			)
		);
		if ( ! $q->posts ) {
			break;
		}
		foreach ( $q->posts as $pid ) {
			if ( microtime( true ) - $start > $seconds ) {
				remove_filter( 'posts_where', $where );
				update_option( 'kits_content_taxonomies_cursor', $cursor, false );
				$res['finished'] = false;
				return $res;
			}
			$cursor = (int) $pid;
			$type   = get_post_type( $pid );
			if ( 'aw_listing' === $type ) {
				if ( ! has_term( '', KITS_ANIMAL, $pid ) ) {
					$set = array();
					foreach ( kits_animal_from_text( get_post_meta( $pid, 'aw_animals', true ) ) as $slug ) {
						if ( ! empty( $aids[ $slug ] ) ) {
							$set[] = $aids[ $slug ];
						}
					}
					if ( $set ) {
						wp_set_object_terms( $pid, $set, KITS_ANIMAL );
						++$res['animal'];
					}
				}
				continue;
			}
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
	}
	remove_filter( 'posts_where', $where );
	delete_option( 'kits_content_taxonomies_cursor' );
	return $res;
}

/** Counts for the screen: items Fill reads (published, draft, pending, scheduled, private) and the terms that exist now. */
function kits_content_taxonomies_counts() {
	$out = array();
	foreach ( array_merge( array( 'aw_listing' ), KITS_CONTENT_TAX_TYPES ) as $pt ) {
		$c = (array) wp_count_posts( $pt );
		foreach ( array( 'publish', 'draft', 'pending', 'future', 'private' ) as $st ) {
			$out[ $pt ] = ( $out[ $pt ] ?? 0 ) + (int) ( $c[ $st ] ?? 0 );
		}
	}
	return array(
		'Items Fill reads (listings and content)' => array_sum( $out ),
		'Content types now'         => (int) wp_count_terms( array( 'taxonomy' => KITS_CONTENT_TYPE, 'hide_empty' => false ) ),
		'Sources now'               => (int) wp_count_terms( array( 'taxonomy' => KITS_SOURCE, 'hide_empty' => false ) ),
		'Animals now'               => (int) wp_count_terms( array( 'taxonomy' => KITS_ANIMAL, 'hide_empty' => false ) ),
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
					'Last run: %d items got a content type, %d got a source, %d new sources, %d listings got animals. %s',
					(int) ( $last['content_type'] ?? 0 ),
					(int) ( $last['source'] ?? 0 ),
					(int) ( $last['new_sources'] ?? 0 ),
					(int) ( $last['animal'] ?? 0 ),
					! empty( $last['finished'] ) ? 'Finished.' : 'Time ran out: click again to carry on from where it stopped.'
				) . ( ! empty( $last['animal_failed'] ) ? sprintf( ' %d animal terms could not be created.', (int) $last['animal_failed'] ) : '' )
			)
		);
	}
	echo '<p>' . esc_html( 'Fill adds a content type (from the item\'s kind tag, else its post type) and a source (from its source name) to every news, legal, opportunity, press and post item that has none, and animals (from the Animals helped text) to every listing that has none. Tags and source names are not changed or removed.' ) . '</p>';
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
