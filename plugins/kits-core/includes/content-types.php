<?php
/**
 * Content types: one switch per type, one table (Kits → Settings → Content types).
 *
 * SCF owns every definition (labels, addresses, taxonomies, fields, REST). This file does one job: turn a content type
 * On or Off. It never edits a definition and keeps no second copy of it.
 *
 * - Off acts around SCF, not inside it: SCF registers each active definition at init 5 and has no skip hook, so a type
 *   that is Off is unregistered at init 6 (unregister_post_type()), and the code that registers a type itself checks
 *   kits_content_type_is_off() first. Off: no menu, no address, no REST route; the items stay in the database.
 * - The JSON files stay the only source of a definition. SCF's own "active" flag is shown next to the switch, so a
 *   difference is visible; it is not flipped from here (that needs a database copy of the type, which shadows the JSON).
 * - Core types (pages, Resources) are always on. The presets keep their own list (kits_presets_enabled) and are switched
 *   from the same table; claims, volunteers, reports and the calendar are system data and are not listed.
 * - A switch changes the addresses: the rewrite rules are rebuilt once, on the next request.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KITS_CONTENT_TYPES_OPTION = 'kits_content_types_enabled';
const KITS_CONTENT_TYPES_FLUSH  = 'kits_content_types_flush';

/**
 * The site types that can be switched: post type key => label shown when the type is not registered.
 *
 * @return array<string, string>
 */
function kits_content_types_switchable() {
	return (array) apply_filters(
		'kits_content_types_switchable',
		array(
			'aw_news'        => 'News',
			'aw_legal'       => 'Library',
			'aw_campaign'    => 'Campaign Hub',
			'aw_opportunity' => 'Opportunities',
			'aw_press'       => 'Press',
			'aw_listing'     => 'Directory listings',
		)
	);
}

/**
 * The saved switches: type key => '1' (on) or '0' (off). A type with no entry is on.
 *
 * @return array<string, string>
 */
function kits_content_types_map() {
	$map = get_option( KITS_CONTENT_TYPES_OPTION, array() );
	return is_array( $map ) ? array_map( 'strval', $map ) : array();
}

/**
 * Whether a type is switched Off. Core types and keys that are not switchable are never off.
 *
 * @param string $type Post type key.
 * @return bool
 */
function kits_content_type_is_off( $type ) {
	$type = (string) $type;
	if ( ! isset( kits_content_types_switchable()[ $type ] ) ) {
		return false;
	}
	$map = kits_content_types_map();
	return isset( $map[ $type ] ) && '0' === $map[ $type ];
}

/** Off acts around SCF: drop what SCF registered at init 5 for a type that is Off. */
function kits_content_types_apply_off() {
	foreach ( array_keys( kits_content_types_switchable() ) as $type ) {
		if ( kits_content_type_is_off( $type ) && post_type_exists( $type ) ) {
			unregister_post_type( $type );
		}
	}
}
add_action( 'init', 'kits_content_types_apply_off', 6 );

/** Rebuild the rewrite rules once after a switch was saved. */
function kits_content_types_flush_check() {
	if ( '1' === (string) get_option( KITS_CONTENT_TYPES_FLUSH, '' ) ) {
		delete_option( KITS_CONTENT_TYPES_FLUSH );
		flush_rewrite_rules( false ); // Soft: the rules option only, never .htaccess.
	}
}
add_action( 'wp_loaded', 'kits_content_types_flush_check' );

/**
 * The saved value: known switchable keys only, '1' or '0'.
 *
 * @param mixed $input Submitted value.
 * @return array<string, string>
 */
function kits_content_types_clean( $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = array();
	foreach ( array_keys( kits_content_types_switchable() ) as $type ) {
		$out[ $type ] = ! empty( $input[ $type ] ) ? '1' : '0';
	}
	return $out;
}

/**
 * SCF's own state for a post type definition: array( 'id' => int, 'active' => bool|null ), or null without SCF or a definition.
 *
 * @param string $type Post type key.
 * @return array|null
 */
function kits_content_type_scf_state( $type ) {
	if ( ! function_exists( 'acf_get_internal_post_type' ) ) {
		return null;
	}
	$post = acf_get_internal_post_type( 'post_type_' . $type, 'acf-post-type' );
	if ( ! is_array( $post ) ) {
		return null;
	}
	return array(
		'id'     => (int) ( $post['ID'] ?? 0 ),
		'active' => isset( $post['active'] ) ? (bool) $post['active'] : null,
	);
}

/**
 * Items per type, any status but trash and auto-draft, in one query.
 *
 * @param string[] $types Post type keys.
 * @return array<string, int>
 */
function kits_content_types_counts( array $types ) {
	global $wpdb;
	$out = array_fill_keys( $types, 0 );
	if ( ! $types ) {
		return $out;
	}
	$in   = implode( ',', array_fill( 0, count( $types ), '%s' ) );
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_type, COUNT(*) n FROM {$wpdb->posts} WHERE post_type IN ($in) AND post_status NOT IN ('trash','auto-draft') GROUP BY post_type", $types ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- placeholders only.
	foreach ( (array) $rows as $row ) {
		$out[ $row->post_type ] = (int) $row->n;
	}
	return $out;
}

/**
 * The rows of the table: core, site types, presets.
 *
 * @return array<int, array<string, mixed>>
 */
function kits_content_types_rows() {
	$switch = kits_content_types_switchable();
	$keys   = array_merge( array( 'page', 'post' ), array_keys( $switch ) );
	$stored = function_exists( 'kits_presets_stored' ) ? kits_presets_stored() : array();
	$presets = function_exists( 'kits_presets' ) ? kits_presets() : array();
	foreach ( $presets as $preset ) {
		$keys[] = (string) $preset['post_type'];
	}
	$counts = kits_content_types_counts( $keys );
	$rows   = array();
	foreach ( array( 'page' => 'Pages', 'post' => 'Resources' ) as $type => $label ) {
		$rows[] = array(
			'group' => 'Core',
			'type'  => $type,
			'label' => $label,
			'on'    => true,
			'fixed' => 'always on',
			'items' => $counts[ $type ],
			'where' => 'WordPress',
			'scf'   => null,
		);
	}
	foreach ( $switch as $type => $label ) {
		$obj    = get_post_type_object( $type );
		$scf    = kits_content_type_scf_state( $type );
		$rows[] = array(
			'group' => 'Site types',
			'type'  => $type,
			'label' => $obj ? $obj->labels->name : $label,
			'on'    => ! kits_content_type_is_off( $type ),
			'fixed' => '',
			'items' => $counts[ $type ],
			'where' => null !== $scf ? 'SCF' : 'Code',
			'scf'   => $scf,
		);
	}
	foreach ( $presets as $id => $preset ) {
		$type   = (string) $preset['post_type'];
		$scf    = kits_content_type_scf_state( $type );
		$rows[] = array(
			'group'  => 'Presets',
			'type'   => $type,
			'label'  => (string) $preset['title'],
			'on'     => function_exists( 'kits_preset_enabled' ) ? kits_preset_enabled( $id ) : false,
			'fixed'  => '',
			'items'  => $counts[ $type ],
			'where'  => null !== $scf ? 'SCF' : 'Code',
			'scf'    => $scf,
			'preset' => $id,
			'stored' => in_array( $id, $stored, true ),
		);
	}
	return $rows;
}

/** Kits → Settings → Content types: one table, one save. */
function kits_content_types_form() {
	echo '<p>' . esc_html( 'Switch a content type on to use it, off to hide it. Off removes its menu, its addresses and its REST route; its items and fields stay and come back when it is switched on again. Definitions, addresses and fields are edited in SCF.' ) . '</p>';
	if ( isset( $_GET['kits-types-saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a notice only.
		echo '<div class="notice notice-success inline"><p>' . esc_html( 'Content types saved.' ) . '</p></div>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="kits_content_types_save">';
	wp_nonce_field( 'kits_content_types_save' );
	echo '<table class="widefat striped"><thead><tr><th>On</th><th>Label</th><th>Key</th><th>Items</th><th>Defined in</th><th>SCF</th></tr></thead><tbody>';
	$group = '';
	foreach ( kits_content_types_rows() as $row ) {
		if ( $row['group'] !== $group ) {
			$group = $row['group'];
			echo '<tr><th colspan="6">' . esc_html( $group ) . '</th></tr>';
		}
		$name = isset( $row['preset'] ) ? 'kits_presets_enabled[]' : 'kits_content_types[' . $row['type'] . ']';
		$val  = isset( $row['preset'] ) ? $row['preset'] : '1';
		echo '<tr><td>';
		if ( '' !== $row['fixed'] ) {
			echo esc_html( $row['fixed'] );
		} else {
			printf( '<input type="checkbox" name="%1$s" value="%2$s"%3$s aria-label="%4$s">', esc_attr( $name ), esc_attr( $val ), checked( ! empty( $row['on'] ), true, false ), esc_attr( 'Switch ' . $row['label'] ) );
		}
		echo '</td><td>' . esc_html( $row['label'] ) . '</td><td><code>' . esc_html( $row['type'] ) . '</code></td><td>' . esc_html( number_format_i18n( $row['items'] ) ) . '</td><td>' . esc_html( $row['where'] ) . '</td><td>';
		$scf = $row['scf'];
		if ( null === $scf ) {
			echo '&mdash;';
		} else {
			$state = null === $scf['active'] ? 'no flag' : ( $scf['active'] ? 'active' : 'inactive' );
			$note  = '';
			if ( null !== $scf['active'] && $scf['active'] !== (bool) $row['on'] ) {
				$note = ' <em>' . esc_html( 'differs from the switch' ) . '</em>';
			}
			$link = $scf['id'] ? get_edit_post_link( $scf['id'] ) : admin_url( 'edit.php?post_type=acf-post-type' );
			echo '<a href="' . esc_url( (string) $link ) . '">' . esc_html( $state ) . '</a>' . wp_kses( $note, array( 'em' => array() ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	submit_button( 'Save content types' );
	echo '</form>';
}

/** Save the switches: site types into the map, presets into their own list; fire one action per change. */
function kits_content_types_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'kits-core' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'kits_content_types_save' );
	$before = kits_content_types_map();
	$posted = isset( $_POST['kits_content_types'] ) && is_array( $_POST['kits_content_types'] ) ? wp_unslash( $_POST['kits_content_types'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- kits_content_types_clean() keeps known keys and 1/0 only.
	$after  = kits_content_types_clean( $posted );
	update_option( KITS_CONTENT_TYPES_OPTION, $after, false );
	if ( function_exists( 'kits_presets_clean' ) ) {
		$ids = isset( $_POST['kits_presets_enabled'] ) && is_array( $_POST['kits_presets_enabled'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['kits_presets_enabled'] ) ) : array();
		update_option( KITS_PRESETS_OPTION, kits_presets_clean( $ids ) );
	}
	foreach ( $after as $type => $state ) {
		$was = isset( $before[ $type ] ) ? $before[ $type ] : '1';
		if ( $was !== $state ) {
			update_option( KITS_CONTENT_TYPES_FLUSH, '1', false );
			/**
			 * Fires when a content type was switched on or off here.
			 *
			 * @param string $type Post type key.
			 * @param bool   $on   True when it is now on.
			 */
			do_action( 'kits_content_type_switched', $type, '1' === $state );
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=kits-settings&kits_section=content-types&kits-types-saved=1' ) );
	exit;
}
add_action( 'admin_post_kits_content_types_save', 'kits_content_types_save' );

// The section renders the one table (it replaced the presets-only list).
add_filter(
	'kits_settings_sections',
	function ( $sections ) {
		$sections                  = (array) $sections;
		$sections['content-types'] = array(
			'title'  => 'Content types',
			'render' => 'kits_content_types_form',
			'cap'    => 'manage_options',
			'order'  => 25,
		);
		return $sections;
	},
	20
);
