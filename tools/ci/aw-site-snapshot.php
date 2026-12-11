<?php
/**
 * Prints what animal-writes-site registers: post types, taxonomies, rewrite rules, the sponsored blocks, the meta keys of
 * the content types and the SCF field groups. tools/ci/smoke.sh runs it with the plugin active and inactive (inactive is
 * the theme's fallback path) and fails when the two outputs differ.
 *
 *     wp eval-file tools/ci/aw-site-snapshot.php
 *
 * @package animal-writes-site
 */

/**
 * The rewrite slug of a post type or taxonomy, as a string.
 *
 * @param mixed $rewrite The rewrite argument from the registered object.
 * @return string
 */
function aw_ci_snapshot_slug( $rewrite ) {
	return is_array( $rewrite ) ? (string) ( $rewrite['slug'] ?? '' ) : var_export( $rewrite, true );
}

$types = get_post_types( array(), 'objects' );
ksort( $types );
foreach ( $types as $name => $object ) {
	echo 'type ', $name, ' rewrite=', aw_ci_snapshot_slug( $object->rewrite ), ' archive=', var_export( $object->has_archive, true ), ' public=', var_export( $object->public, true ), "\n";
}

$taxonomies = get_taxonomies( array(), 'objects' );
ksort( $taxonomies );
foreach ( $taxonomies as $name => $object ) {
	echo 'tax ', $name, ' types=', implode( ',', (array) $object->object_type ), ' rewrite=', aw_ci_snapshot_slug( $object->rewrite ), "\n";
}

flush_rewrite_rules();
$rules = (array) get_option( 'rewrite_rules' );
echo 'rewrite rules ', count( $rules ), ' ', md5( serialize( $rules ) ), "\n";

foreach ( array( 'animal-writes/sponsored-item', 'animal-writes/sponsored-banner' ) as $block ) {
	echo 'block ', $block, ' ', WP_Block_Type_Registry::get_instance()->is_registered( $block ) ? 'yes' : 'no', "\n";
}

foreach ( array( 'aw_news', 'aw_campaign', 'aw_legal', 'aw_opportunity' ) as $type ) {
	echo 'meta ', $type, ' ', count( get_registered_meta_keys( 'post', $type ) ), "\n";
}

if ( function_exists( 'acf_get_field_groups' ) ) {
	$keys = array_map(
		static function ( $group ) {
			return (string) $group['key'];
		},
		acf_get_field_groups()
	);
	sort( $keys );
	echo 'scf groups ', count( $keys ), "\n";
	foreach ( $keys as $key ) {
		echo 'group ', $key, "\n";
	}
} else {
	echo "scf groups none\n";
}
