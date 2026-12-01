<?php
/**
 * Place for content: kits_place, a hierarchical taxonomy (state > district) for news, legal, opportunities, press and
 * posts (owner, 28 Nov 2026), so a district page can show its listings, news and orders together.
 *
 * - The terms come from the same LGD file the Directory uses (aw_lgd()): one term per state and district, same names
 *   and URL names. Directory listings keep their place in item meta (aw_item_places()); this does not touch them.
 * - No public addresses. An editor ticks the place on the item; nothing is guessed from the text.
 * - Tools → Content places creates the terms on an administrator's click. It only adds; terms that exist are skipped.
 *
 * @package directoryweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KITS_PLACE' ) ) {
	define( 'KITS_PLACE', 'kits_place' );
}

add_action(
	'init',
	function () {
		if ( taxonomy_exists( KITS_PLACE ) ) {
			return; // SCF's Local JSON (init 5) registered it first.
		}
		register_taxonomy(
			KITS_PLACE,
			array( 'aw_news', 'aw_legal', 'aw_opportunity', 'aw_press', 'post' ),
			array(
				'labels'             => array(
					'name'          => 'Places',
					'singular_name' => 'Place',
					'menu_name'     => 'Places',
					'all_items'     => 'All places',
					'edit_item'     => 'Edit place',
					'add_new_item'  => 'Add place',
					'search_items'  => 'Search places',
					'not_found'     => 'No places',
				),
				'description'        => 'The state or district an item is about.',
				'hierarchical'       => true,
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
			)
		);
	},
	6
);

/**
 * Create the state and district terms from the LGD file.
 *
 * @param int $seconds Time budget.
 * @return array<string, int|bool> Counts and whether it finished.
 */
function directoryweb_content_places_fill( $seconds = 20 ) {
	$start = microtime( true );
	$res   = array(
		'states'    => 0,
		'districts' => 0,
		'failed'    => 0,
		'finished'  => true,
	);
	foreach ( aw_place_states() as $s ) {
		$t = get_term_by( 'slug', $s->slug, KITS_PLACE );
		if ( ! $t ) {
			$t = wp_insert_term( $s->name, KITS_PLACE, array( 'slug' => $s->slug ) );
			if ( is_wp_error( $t ) ) {
				$pid = (int) $t->get_error_data( 'term_exists' ); // a term with this name exists under another slug: use it
				if ( ! $pid ) {
					++$res['failed'];
					continue;
				}
			} else {
				++$res['states'];
				$pid = (int) $t['term_id'];
			}
		} else {
			$pid = (int) $t->term_id;
		}
		foreach ( aw_place_districts( $s->code ) as $d ) {
			if ( microtime( true ) - $start > $seconds ) {
				$res['finished'] = false;
				return $res;
			}
			if ( get_term_by( 'slug', $d->slug, KITS_PLACE ) ) {
				continue;
			}
			$r = wp_insert_term(
				$d->name,
				KITS_PLACE,
				array(
					'slug'   => $d->slug,
					'parent' => $pid,
				)
			);
			if ( is_wp_error( $r ) ) {
				++$res['failed'];
			} else {
				++$res['districts'];
			}
		}
	}
	return $res;
}

add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Content places', 'directoryweb' ), __( 'Content places', 'directoryweb' ), 'manage_options', 'directoryweb-content-places', 'directoryweb_content_places_screen' );
	}
);

add_filter(
	'kits_frame_extra_screens',
	function ( $screens ) {
		$screens['directoryweb-content-places'] = array( 'manage_options', 'kits-tools' );
		return $screens;
	}
);

/** The screen, in the Kits frame. */
function directoryweb_content_places_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do this.', 'directoryweb' ) );
	}
	kits_frame_screen( 'directoryweb-content-places', __( 'Content places', 'directoryweb' ), 'directoryweb_content_places_body' );
}

/** Counts, the last result, one button. */
function directoryweb_content_places_body(): void {
	$last = get_option( 'directoryweb_content_places_last', array() );
	if ( is_array( $last ) && $last ) {
		$msg = sprintf(
			/* translators: 1: number of states added, 2: number of districts added, 3: "Finished." or a request to click again. */
			__( 'Last run: %1$d states and %2$d districts added. %3$s', 'directoryweb' ),
			(int) ( $last['states'] ?? 0 ),
			(int) ( $last['districts'] ?? 0 ),
			! empty( $last['finished'] ) ? __( 'Finished.', 'directoryweb' ) : __( 'Time ran out: click again to carry on.', 'directoryweb' )
		);
		if ( ! empty( $last['failed'] ) ) {
			/* translators: %d: number of places that could not be created. */
			$msg .= ' ' . sprintf( __( '%d places could not be created.', 'directoryweb' ), (int) $last['failed'] );
		}
		printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html( $msg ) );
	}
	echo '<p>' . esc_html__( 'Add creates one term for each state and district in the Directory\'s LGD file. Terms that exist are left as they are. Items are not given places; an editor ticks them.', 'directoryweb' ) . '</p>';
	printf(
		'<table class="widefat striped"><tbody><tr><td>%1$s</td><td>%2$s</td></tr><tr><td>%3$s</td><td>%4$s</td></tr></tbody></table>',
		esc_html__( 'Places in the LGD file', 'directoryweb' ),
		esc_html( number_format_i18n( count( aw_lgd()['states'] ) + count( aw_lgd()['districts'] ) ) ),
		esc_html__( 'Place terms now', 'directoryweb' ),
		esc_html( number_format_i18n( (int) wp_count_terms( array( 'taxonomy' => KITS_PLACE, 'hide_empty' => false ) ) ) )
	);
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'directoryweb_content_places' );
	echo '<input type="hidden" name="action" value="directoryweb_content_places">';
	submit_button( __( 'Add places', 'directoryweb' ) );
	echo '</form>';
}

add_action(
	'admin_post_directoryweb_content_places',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do this.', 'directoryweb' ) );
		}
		check_admin_referer( 'directoryweb_content_places' );
		update_option( 'directoryweb_content_places_last', directoryweb_content_places_fill(), false );
		wp_safe_redirect( admin_url( 'tools.php?page=directoryweb-content-places' ) );
		exit;
	}
);
