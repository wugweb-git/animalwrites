<?php
/**
 * Print SCF post type JSON (the acf-json/post_type_<key>.json shape) for post types as WordPress has them registered, so the
 * SCF definition equals what runs now (labels, visibility, URLs, permissions, REST, supports). Run on staging:
 *   wp eval-file tools/scf/export-post-type-json.php aw_news aw_legal > post-types.json
 * Arguments are post type keys. Taxonomies other than core's category and post_tag are left to the taxonomy files.
 *
 * @package animalwrites
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aw_out = array();
foreach ( $args as $aw_type ) {
	$p = get_post_type_object( $aw_type );
	if ( ! $p ) {
		fwrite( STDERR, "not registered: $aw_type\n" );
		continue;
	}
	// capability_type as WordPress holds it: derive singular/plural from the registered edit caps (edit_post / edit_posts).
	$one         = preg_replace( '/^edit_/', '', (string) $p->cap->edit_post );
	$many        = preg_replace( '/^edit_/', '', (string) $p->cap->edit_posts );
	$caps_custom = 'post' !== $one;
	$ct          = array( $one, $many );
	if ( 'edit_posts' !== (string) $p->cap->edit_posts && ! $caps_custom ) {
		fwrite( STDERR, "$aw_type: custom capabilities map, SCF cannot express it: keep it in code\n" );
	}
	$supports = array_keys( array_filter( (array) get_all_post_type_supports( $aw_type ) ) );
	$supports = array_values( array_intersect( array( 'title', 'author', 'editor', 'comments', 'trackbacks', 'revisions', 'page-attributes', 'custom-fields', 'post-formats', 'excerpt', 'thumbnail' ), $supports ) );
	$labels   = array();
	foreach ( (array) $p->labels as $k => $v ) {
		if ( is_string( $v ) && ! in_array( $k, array( 'taxonomy_name', 'menu_name_admin_bar' ), true ) ) {
			$labels[ $k ] = $v;
		}
	}
	$rw = $p->rewrite;
	if ( false === $rw || ! is_array( $rw ) ) {
		$rewrite = array( 'permalink_rewrite' => 'no_permalink', 'with_front' => '1', 'feeds' => '0', 'pages' => '1' );
	} else {
		$custom  = isset( $rw['slug'] ) && $rw['slug'] !== $aw_type;
		$rewrite = array(
			'permalink_rewrite' => $custom ? 'custom_permalink' : 'post_type_key',
			'with_front'        => ! empty( $rw['with_front'] ) ? '1' : '0',
			'feeds'             => ! empty( $rw['feeds'] ) ? '1' : '0',
			'pages'             => ! empty( $rw['pages'] ) ? '1' : '0',
		);
		if ( $custom ) {
			$rewrite['slug'] = $rw['slug'];
		}
	}
	$qv = $p->query_var;
	if ( false === $qv || '' === $qv ) {
		$query_var = 'none';
		$qv_name   = '';
	} elseif ( $qv === $aw_type || true === $qv ) {
		$query_var = 'post_type_key';
		$qv_name   = '';
	} else {
		$query_var = 'custom_query_var';
		$qv_name   = (string) $qv;
	}
	$menu   = $p->show_in_menu;
	$icon   = (string) $p->menu_icon;
	$def    = array(
		'key'                      => 'post_type_' . $aw_type,
		'title'                    => $p->label,
		'menu_order'               => 0,
		'active'                   => true,
		'post_type'                => $aw_type,
		'advanced_configuration'   => true,
		'import_date'              => gmdate( 'Y-m-d H:i:s' ),
		'labels'                   => $labels,
		'description'              => (string) $p->description,
		'public'                   => (bool) $p->public,
		'hierarchical'             => (bool) $p->hierarchical,
		'exclude_from_search'      => (bool) $p->exclude_from_search,
		'publicly_queryable'       => (bool) $p->publicly_queryable,
		'show_ui'                  => (bool) $p->show_ui,
		'show_in_menu'             => (bool) $menu,
		'admin_menu_parent'        => is_string( $menu ) ? $menu : '',
		'show_in_admin_bar'        => (bool) $p->show_in_admin_bar,
		'show_in_nav_menus'        => (bool) $p->show_in_nav_menus,
		'show_in_rest'             => (bool) $p->show_in_rest,
		'rest_base'                => (string) $p->rest_base,
		'rest_namespace'           => (string) ( $p->rest_namespace ?: 'wp/v2' ),
		'rest_controller_class'    => (string) ( $p->rest_controller_class ?: 'WP_REST_Posts_Controller' ),
		'menu_position'            => null === $p->menu_position ? '' : (int) $p->menu_position,
		'menu_icon'                => '' === $icon ? '' : ( 0 === strpos( $icon, 'dashicons-' ) ? array( 'type' => 'dashicons', 'value' => $icon ) : array( 'type' => 'url', 'value' => $icon ) ),
		'rename_capabilities'      => $caps_custom,
		'singular_capability_name' => $ct[0],
		'plural_capability_name'   => $ct[1],
		'supports'                 => $supports,
		'taxonomies'               => array_values( array_intersect( array( 'category', 'post_tag' ), get_object_taxonomies( $aw_type ) ) ),
		'has_archive'              => (bool) $p->has_archive,
		'has_archive_slug'         => is_string( $p->has_archive ) ? $p->has_archive : '',
		'rewrite'                  => $rewrite,
		'query_var'                => $query_var,
		'query_var_name'           => $qv_name,
		'can_export'               => (bool) $p->can_export,
		'delete_with_user'         => null === $p->delete_with_user ? '' : (bool) $p->delete_with_user,
		'register_meta_box_cb'     => '',
		'enter_title_here'         => '',
		'modified'                 => time(),
	);
	$aw_out[] = $def;
}
echo wp_json_encode( $aw_out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
