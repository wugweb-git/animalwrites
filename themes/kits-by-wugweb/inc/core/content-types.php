<?php
/**
 * Content types: one table, one switch per type (Kits → Settings → Content types).
 *
 * The switch IS SCF's own "active" flag (owner, 1 Dec 2026). This page keeps no switch of its own: a row's On/Off is the
 * Activate / Deactivate state of that post type in SCF, and it is flipped through SCF's own function, so SCF writes the
 * database copy and the Local JSON file together.
 *
 * - SCF registers every active definition at init 5. An inactive one is not registered: no menu, no address, no REST route.
 *   The theme loads a type's patterns, blocks and templates when the type exists, so they follow the same flag.
 * - A definition that exists only as a JSON file has no database copy yet. SCF's own import (what its "Sync" does) makes the
 *   copy first, then the flag is flipped. The JSON keeps being written by SCF, so the page, SCF's list and the file agree.
 * - If the JSON folder cannot be written (live), the page says "sync needed" and does not pretend the file was saved.
 * - Types registered by code with no SCF definition show their state read only. Core types (pages, Resources) are always on.
 *   Claims, volunteers, reports and the calendar are system data and are not listed. Taxonomies are not content types.
 * - Items keep their data when a type is Off. Nothing is deleted. A switch changes the addresses: the rewrite rules are
 *   rebuilt once, on the next request.
 * - Without SCF the types register from code and the six presets follow the old option kits_presets_enabled, as before.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KITS_CONTENT_TYPES_FLUSH' ) ) {
	define( 'KITS_CONTENT_TYPES_FLUSH', 'kits_content_types_flush' );
}

/**
 * The site types that can be switched: post type key => label shown when the type is not registered.
 *
 * @return array<string, string>
 */
function kits_content_types_switchable() {
	return (array) apply_filters(
		'kits_content_types_switchable',
		array(
			'aw_news'              => 'News',
			'aw_legal'             => 'Library',
			'aw_campaign'          => 'Campaign Hub',
			'aw_opportunity'       => 'Opportunities',
			'aw_press'             => 'Press',
			'directoryweb_listing' => 'Directory listings',
			'aw_social'            => 'Social posts',
		)
	);
}

/**
 * The presets' post type keys: preset id => post type.
 *
 * @return array<string, string>
 */
function kits_content_types_preset_types() {
	$out = array();
	if ( function_exists( 'kits_presets' ) ) {
		foreach ( kits_presets() as $id => $preset ) {
			$out[ $id ] = (string) $preset['post_type'];
		}
	}
	return $out;
}

/**
 * SCF's own state for a post type definition: array( 'id' => int, 'active' => bool|null ), or null without SCF or a definition.
 * 'id' is 0 while the definition exists only as a Local JSON file.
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
 * Whether a type is Off: SCF has a definition for it and that definition is inactive. Core types and keys that are not
 * switchable are never off; a type with no SCF definition is not off here (code registers it).
 *
 * @param string $type Post type key.
 * @return bool
 */
function kits_content_type_is_off( $type ) {
	$type = (string) $type;
	if ( ! isset( kits_content_types_switchable()[ $type ] ) && ! in_array( $type, kits_content_types_preset_types(), true ) ) {
		return false;
	}
	$scf = kits_content_type_scf_state( $type );
	return null !== $scf && false === $scf['active'];
}

/** The six presets follow SCF's flag when SCF defines them; without a definition the old option decides, as before. */
add_filter(
	'kits_presets_enabled',
	function ( $ids ) {
		$ids = array_map( 'strval', (array) $ids );
		foreach ( kits_content_types_preset_types() as $id => $type ) {
			$scf = kits_content_type_scf_state( $type );
			if ( null === $scf || null === $scf['active'] ) {
				continue;
			}
			$ids = array_values( array_diff( $ids, array( (string) $id ) ) );
			if ( $scf['active'] ) {
				$ids[] = (string) $id;
			}
		}
		return array_values( array_unique( $ids ) );
	}
);

/** Rebuild the rewrite rules once after a switch was saved. */
function kits_content_types_flush_check() {
	if ( '1' === (string) get_option( KITS_CONTENT_TYPES_FLUSH, '' ) ) {
		delete_option( KITS_CONTENT_TYPES_FLUSH );
		flush_rewrite_rules( false ); // Soft: the rules option only, never .htaccess.
	}
}
add_action( 'wp_loaded', 'kits_content_types_flush_check' );

/**
 * The "active" value in a type's Local JSON file, or null when no file is found. Read only.
 *
 * @param string $type Post type key.
 * @return bool|null
 */
function kits_content_type_json_active( $type ) {
	if ( ! function_exists( 'acf_get_local_json_files' ) ) {
		return null;
	}
	$files = acf_get_local_json_files( 'acf-post-type' );
	$key   = 'post_type_' . $type;
	if ( empty( $files[ $key ] ) || ! is_readable( $files[ $key ] ) ) {
		return null;
	}
	$data = json_decode( (string) file_get_contents( $files[ $key ] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local JSON file.
	return is_array( $data ) && isset( $data['active'] ) ? (bool) $data['active'] : null;
}

/**
 * SCF stamps the path of the file it read into the JSON it writes ("local_file"). That is a machine path, not part of the
 * definition: take it out so the file can be committed.
 *
 * @param string $type Post type key.
 */
function kits_content_type_json_tidy( $type ) {
	if ( ! function_exists( 'acf_get_local_json_files' ) ) {
		return;
	}
	$files = acf_get_local_json_files( 'acf-post-type' );
	$key   = 'post_type_' . $type;
	if ( empty( $files[ $key ] ) || ! is_readable( $files[ $key ] ) || ! is_writable( $files[ $key ] ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable -- a local JSON file SCF just wrote.
		return;
	}
	$data = json_decode( (string) file_get_contents( $files[ $key ] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local JSON file.
	if ( is_array( $data ) && array_key_exists( 'local_file', $data ) ) {
		unset( $data['local_file'] );
		file_put_contents( $files[ $key ], wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- the same file SCF just wrote.
	}
}

/**
 * Switch one type On or Off by flipping SCF's own flag. SCF writes the database copy and the Local JSON together.
 *
 * @param string $type Post type key.
 * @param bool   $on   True for Active.
 * @return array{ok:bool,state:string,message:string} state: done | unchanged | sync-needed | error.
 */
function kits_content_type_set_active( $type, $on ) {
	$type = (string) $type;
	$on   = (bool) $on;
	$scf  = kits_content_type_scf_state( $type );
	if ( null === $scf ) {
		return array(
			'ok'      => false,
			'state'   => 'error',
			'message' => 'no SCF definition (state is read only)',
		);
	}
	if ( $scf['active'] === $on ) {
		return array(
			'ok'      => true,
			'state'   => 'unchanged',
			'message' => 'already ' . ( $on ? 'active' : 'inactive' ),
		);
	}
	$id = (int) $scf['id'];
	if ( $id < 1 ) { // Only a JSON file so far: SCF's own import makes the database copy, as its Sync does.
		$post = acf_get_internal_post_type( 'post_type_' . $type, 'acf-post-type' );
		if ( ! is_array( $post ) || ! function_exists( 'acf_import_internal_post_type' ) ) {
			return array(
				'ok'      => false,
				'state'   => 'error',
				'message' => 'SCF could not import the definition',
			);
		}
		$imported = acf_import_internal_post_type( $post, 'acf-post-type' );
		$id       = is_array( $imported ) ? (int) ( $imported['ID'] ?? 0 ) : 0;
		if ( $id < 1 ) {
			return array(
				'ok'      => false,
				'state'   => 'error',
				'message' => 'SCF could not import the definition',
			);
		}
	}
	if ( ! acf_update_internal_post_type_active_status( $id, $on, 'acf-post-type' ) ) {
		return array(
			'ok'      => false,
			'state'   => 'error',
			'message' => 'SCF refused the change',
		);
	}
	update_option( KITS_CONTENT_TYPES_FLUSH, '1', false );
	/**
	 * Fires when a content type was switched on or off here.
	 *
	 * @param string $type Post type key.
	 * @param bool   $on   True when it is now on.
	 */
	do_action( 'kits_content_type_switched', $type, $on );
	kits_content_type_json_tidy( $type );
	$json = kits_content_type_json_active( $type );
	if ( null !== $json && $json !== $on ) {
		return array(
			'ok'      => false,
			'state'   => 'sync-needed',
			'message' => 'saved in the database; the JSON file could not be written (folder not writable). Sync needed',
		);
	}
	return array(
		'ok'      => true,
		'state'   => 'done',
		'message' => $on ? 'now active' : 'now inactive',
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
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_type, COUNT(*) n FROM {$wpdb->posts} WHERE post_type IN ($in) AND post_status NOT IN ('trash','auto-draft') GROUP BY post_type", $types ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders only, one per type.
	foreach ( (array) $rows as $row ) {
		$out[ $row->post_type ] = (int) $row->n;
	}
	return $out;
}

/**
 * A type's addresses, read from what is registered: the archive and the single base. Read only.
 *
 * @param string $type Post type key.
 * @return string
 */
function kits_content_type_address( $type ) {
	$obj = get_post_type_object( (string) $type );
	if ( ! $obj ) {
		return '';
	}
	$parts   = array();
	$archive = $obj->has_archive ? get_post_type_archive_link( $type ) : '';
	if ( $archive ) {
		$parts[] = wp_make_link_relative( $archive );
	}
	if ( is_array( $obj->rewrite ) && ! empty( $obj->rewrite['slug'] ) ) {
		$parts[] = '/' . trim( (string) $obj->rewrite['slug'], '/' ) . '/{slug}/';
	}
	return implode( '  ', array_unique( $parts ) );
}

/**
 * The templates the theme library maps to a type, as saved in kits_page_defaults (single-{type}, archive-{type}). Read only.
 *
 * @param string $type Post type key.
 * @return string
 */
function kits_content_type_templates( $type ) {
	$defaults = get_option( 'kits_page_defaults', array() );
	$defaults = is_array( $defaults ) ? $defaults : array();
	$out      = array();
	foreach ( array( 'single', 'archive' ) as $kind ) {
		$key   = $kind . '-' . $type;
		$tpl   = isset( $defaults[ $key ]['template'] ) && is_string( $defaults[ $key ]['template'] ) ? $defaults[ $key ]['template'] : '';
		$out[] = $kind . ': ' . ( '' !== $tpl ? $tpl : 'theme default' );
	}
	return implode( ', ', $out );
}

/**
 * Compare what is registered with what the theme library expects, by key. Reports only; it creates, changes and deletes nothing.
 *
 * @return array<int, array<string, string>> Rows: type, status (match, differs, missing, code only), note.
 */
function kits_content_types_sync_report() {
	$expected = function_exists( 'aw_post_types' ) ? aw_post_types() : array();
	$rows     = array();
	foreach ( $expected as $type => $def ) {
		if ( 'post' === $type ) {
			continue; // Resources: WordPress's own type.
		}
		$plural = (string) $def[1];
		$slug   = (string) $def[2];
		if ( kits_content_type_is_off( $type ) ) {
			$rows[] = array(
				'type'   => $type,
				'status' => 'off',
				'note'   => 'inactive in SCF',
			);
			continue;
		}
		$obj = get_post_type_object( $type );
		if ( ! $obj ) {
			$rows[] = array(
				'type'   => $type,
				'status' => 'missing',
				'note'   => 'the theme expects it; nothing registers it (SCF off or no definition)',
			);
			continue;
		}
		$notes = array();
		if ( $plural !== (string) $obj->labels->name ) {
			$notes[] = 'label "' . $obj->labels->name . '", theme expects "' . $plural . '"';
		}
		$reg = is_array( $obj->rewrite ) && ! empty( $obj->rewrite['slug'] ) ? trim( (string) $obj->rewrite['slug'], '/' ) : '';
		if ( '' !== $reg && $reg !== $slug && 'directoryweb_listing' !== $type ) {
			$notes[] = 'address "' . $reg . '", theme expects "' . $slug . '"';
		}
		$scf    = kits_content_type_scf_state( $type );
		$rows[] = array(
			'type'   => $type,
			'status' => $notes ? 'differs' : 'match',
			'note'   => ( $notes ? implode( '; ', $notes ) : 'same label and address' ) . ( null === $scf ? ' (registered by code, no SCF definition)' : '' ),
		);
	}
	return $rows;
}

/**
 * The rows of the table: core, site types, presets. 'on' is SCF's flag where SCF defines the type; 'readonly' is set where
 * code alone defines it.
 *
 * @return array<int, array<string, mixed>>
 */
function kits_content_types_rows() {
	$switch  = kits_content_types_switchable();
	$keys    = array_merge( array( 'page', 'post' ), array_keys( $switch ) );
	$presets = function_exists( 'kits_presets' ) ? kits_presets() : array();
	foreach ( $presets as $preset ) {
		$keys[] = (string) $preset['post_type'];
	}
	$counts = kits_content_types_counts( $keys );
	$rows   = array();
	foreach ( array(
		'page' => 'Pages',
		'post' => 'Resources',
	) as $type => $label ) {
		$rows[] = array(
			'group' => 'Core',
			'type'  => $type,
			'label' => $label,
			'on'    => true,
			'fixed' => 'always on',
			'items' => $counts[ $type ],
			'where' => 'WordPress',
			'scf'   => null,
			'addr'  => kits_content_type_address( $type ),
			'tpl'   => kits_content_type_templates( $type ),
		);
	}
	$build = function ( $group, $type, $label ) use ( $counts ) {
		$obj = get_post_type_object( $type );
		$scf = kits_content_type_scf_state( $type );
		$on  = null !== $scf && null !== $scf['active'] ? (bool) $scf['active'] : (bool) $obj;
		return array(
			'group' => $group,
			'type'  => $type,
			'label' => $obj ? $obj->labels->name : $label,
			'on'    => $on,
			'fixed' => null === $scf ? ( $on ? 'on (set in code)' : 'off (set in code)' ) : '',
			'items' => $counts[ $type ],
			'where' => null !== $scf ? 'SCF' : 'Code',
			'scf'   => $scf,
			'addr'  => kits_content_type_address( $type ),
			'tpl'   => kits_content_type_templates( $type ),
		);
	};
	foreach ( $switch as $type => $label ) {
		$rows[] = $build( 'Site types', $type, $label );
	}
	foreach ( $presets as $preset ) {
		$rows[] = $build( 'Presets', (string) $preset['post_type'], (string) $preset['title'] );
	}
	return $rows;
}

/** Kits → Settings → Content types: one table, one save. */
function kits_content_types_form() {
	echo '<p>' . esc_html( 'On and Off are SCF\'s own Activate and Deactivate. Off removes the type\'s menu, its addresses and its REST route; its items and fields stay and come back when it is switched on again. Definitions, addresses and fields are edited in SCF.' ) . '</p>';
	if ( isset( $_GET['kits-types-saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a notice only.
		$notes = get_transient( 'kits_content_types_notes_' . get_current_user_id() );
		delete_transient( 'kits_content_types_notes_' . get_current_user_id() );
		$bad = false;
		foreach ( (array) $notes as $n ) {
			$bad = $bad || empty( $n['ok'] );
		}
		echo '<div class="notice ' . ( $bad ? 'notice-error' : 'notice-success' ) . ' inline"><p>' . esc_html( $notes ? 'Content types: ' : 'Content types saved.' ) . '</p>';
		if ( $notes ) {
			echo '<ul>';
			foreach ( (array) $notes as $n ) {
				echo '<li><code>' . esc_html( $n['type'] ) . '</code>: ' . esc_html( $n['message'] ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="kits_content_types_save">';
	wp_nonce_field( 'kits_content_types_save' );
	echo '<table class="widefat striped"><thead><tr><th>On</th><th>Label</th><th>Key</th><th>Items</th><th>Defined in</th><th>SCF</th><th>Addresses</th><th>Templates</th></tr></thead><tbody>';
	$group = '';
	foreach ( kits_content_types_rows() as $row ) {
		if ( $row['group'] !== $group ) {
			$group = $row['group'];
			echo '<tr><th colspan="8">' . esc_html( $group ) . '</th></tr>';
		}
		echo '<tr><td>';
		if ( '' !== $row['fixed'] ) {
			echo esc_html( $row['fixed'] );
		} else {
			printf( '<input type="checkbox" name="%1$s" value="1"%2$s aria-label="%3$s">', esc_attr( 'kits_content_types[' . $row['type'] . ']' ), checked( ! empty( $row['on'] ), true, false ), esc_attr( 'Switch ' . $row['label'] ) );
		}
		echo '</td><td>' . esc_html( $row['label'] ) . '</td><td><code>' . esc_html( $row['type'] ) . '</code></td><td>' . esc_html( number_format_i18n( $row['items'] ) ) . '</td><td>' . esc_html( $row['where'] ) . '</td><td>';
		$scf = $row['scf'];
		if ( null === $scf ) {
			echo '&mdash;';
		} else {
			$state = null === $scf['active'] ? 'no flag' : ( $scf['active'] ? 'active' : 'inactive' );
			$json  = kits_content_type_json_active( $row['type'] );
			$note  = '';
			if ( null !== $json && null !== $scf['active'] && $json !== $scf['active'] ) {
				$note = ' <em>' . esc_html( 'sync needed (JSON file differs)' ) . '</em>';
			}
			$link = $scf['id'] ? get_edit_post_link( $scf['id'] ) : admin_url( 'edit.php?post_type=acf-post-type' );
			echo '<a href="' . esc_url( (string) $link ) . '">' . esc_html( $state ) . '</a>' . wp_kses( $note, array( 'em' => array() ) );
		}
		echo '</td><td>' . esc_html( (string) ( $row['addr'] ?? '' ) ) . '</td><td>' . esc_html( (string) ( $row['tpl'] ?? '' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<h2>' . esc_html( 'What SCF and the theme library agree on' ) . '</h2><p>' . esc_html( 'Compared by key. This part only reports; it never changes or deletes a definition.' ) . '</p><table class="widefat striped"><thead><tr><th>Type</th><th>Status</th><th>Note</th></tr></thead><tbody>';
	foreach ( kits_content_types_sync_report() as $r ) {
		echo '<tr><td><code>' . esc_html( $r['type'] ) . '</code></td><td>' . esc_html( $r['status'] ) . '</td><td>' . esc_html( $r['note'] ) . '</td></tr>';
	}
	echo '</tbody></table>';
	submit_button( 'Save content types' );
	echo '</form>';
}

/** Save: flip SCF's flag for each row that changed; report each result. */
function kits_content_types_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'kits-by-wugweb' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'kits_content_types_save' );
	$posted = isset( $_POST['kits_content_types'] ) && is_array( $_POST['kits_content_types'] ) ? wp_unslash( $_POST['kits_content_types'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only known keys are read, as present or not.
	$notes  = array();
	foreach ( kits_content_types_rows() as $row ) {
		if ( '' !== $row['fixed'] ) {
			continue;
		}
		$want = ! empty( $posted[ $row['type'] ] );
		if ( $want === (bool) $row['on'] ) {
			continue;
		}
		$r       = kits_content_type_set_active( $row['type'], $want );
		$notes[] = array(
			'type'    => $row['type'],
			'ok'      => $r['ok'],
			'message' => $r['message'],
		);
	}
	set_transient( 'kits_content_types_notes_' . get_current_user_id(), $notes, 60 );
	wp_safe_redirect( admin_url( 'admin.php?page=kits-content-types&kits-types-saved=1' ) );
	exit;
}
add_action( 'admin_post_kits_content_types_save', 'kits_content_types_save' );

// Staging's theme build (1 Dec 2026): the Content types screen (presets.php, slug kits-content-types) shows this table instead of
// the presets-only list. The menu entry stays where presets.php puts it; only what the page renders changes.
add_action(
	'admin_menu',
	function () {
		global $admin_page_hooks;
		$parent = isset( $admin_page_hooks['kits'] ) ? 'kits' : 'options-general.php';
		$hook   = get_plugin_page_hookname( 'kits-content-types', $parent );
		remove_all_actions( $hook );
		add_action( $hook, 'kits_content_types_screen' );
	},
	21
);

/** The Content types screen: the one table. */
function kits_content_types_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( 'Sorry, you are not allowed to do this.' ) );
	}
	echo '<div class="wrap"><h1>Content types</h1>';
	kits_content_types_form();
	echo '</div>';
}
