<?php
/**
 * Shared taxonomies. Same slugs and arguments as the theme copy they replace, so terms and relationships are untouched.
 * Registered at init priority 4, before the theme (5 and later), which skips a taxonomy that already exists.
 *
 * @package classweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The four taxonomies on posts and pages: name => label (plural), singular, hierarchical, default post types.
 *
 * @return array<string, array>
 */
function classweb_taxonomies(): array {
	return array(
		'kits_place'        => array( 'Places', 'Place', true, array( 'post', 'page' ) ),
		'kits_animal'       => array( 'Animals', 'Animal', false, array( 'post', 'page' ) ),
		'kits_source'       => array( 'Sources', 'Source', false, array( 'post', 'page' ) ),
		'kits_content_type' => array( 'Content types', 'Content type', true, array( 'post', 'page' ) ),
	);
}

/**
 * Post types the campaign link is on.
 *
 * @return string[]
 */
function classweb_campaign_link_types(): array {
	return array( 'aw_news', 'aw_legal', 'post', 'aw_press', 'aw_opportunity', 'aw_campaign' );
}

/**
 * Name of the media-usage taxonomy. Keeps the rename helper of the older mu-plugin when it is present.
 *
 * @return string
 */
function classweb_media_group_taxonomy(): string {
	if ( defined( 'KITS_MEDIA_GROUP' ) ) {
		return (string) KITS_MEDIA_GROUP;
	}
	return function_exists( 'kits_taxonomy_current' ) ? (string) kits_taxonomy_current( 'kits_media_group' ) : 'kits_media_group';
}

add_action(
	'init',
	function () {
		foreach ( classweb_taxonomies() as $name => $def ) {
			if ( taxonomy_exists( $name ) ) {
				continue;
			}
			/**
			 * Filters the post types a shared taxonomy is on (same filter as the theme copy).
			 *
			 * @param string[] $types    Post type names.
			 * @param string   $taxonomy The taxonomy name.
			 */
			$types = array_values( array_filter( (array) apply_filters( 'kits_taxonomy_object_types', $def[3], $name ), 'is_string' ) );
			register_taxonomy(
				$name,
				$types,
				array(
					'labels'            => array(
						'name'          => $def[0],
						'singular_name' => $def[1],
						'search_items'  => 'Search ' . strtolower( $def[0] ),
						'all_items'     => 'All ' . strtolower( $def[0] ),
						'edit_item'     => 'Edit ' . strtolower( $def[1] ),
						'add_new_item'  => 'Add ' . strtolower( $def[1] ),
						'not_found'     => 'None found.',
					),
					'hierarchical'      => (bool) $def[2],
					'public'            => false,
					'show_ui'           => true,
					'show_in_menu'      => false, // Listed once, under Classifications (menu.php).
					'show_in_rest'      => true,
					'show_admin_column' => true,
					'rewrite'           => false,
					'query_var'         => false,
				)
			);
		}

		if ( ! taxonomy_exists( 'kits_campaign_link' ) ) {
			register_taxonomy(
				'kits_campaign_link',
				classweb_campaign_link_types(),
				array(
					'labels'             => array(
						'name'          => 'Linked campaigns',
						'singular_name' => 'Linked campaign',
						'menu_name'     => 'Linked campaigns',
						'all_items'     => 'All linked campaigns',
						'edit_item'     => 'Edit linked campaign',
						'add_new_item'  => 'Add linked campaign',
						'search_items'  => 'Search linked campaigns',
						'not_found'     => 'No linked campaigns',
					),
					'description'        => 'Which campaign an item belongs to. Not a tag: no public page.',
					'public'             => false,
					'publicly_queryable' => false,
					'show_ui'            => true,
					'show_in_menu'       => true,
					'show_admin_column'  => true,
					'show_in_rest'       => true,
					'show_in_nav_menus'  => false,
					'show_tagcloud'      => false,
					'hierarchical'       => false,
					'rewrite'            => false,
					'query_var'          => false,
				)
			);
		}

		$media = classweb_media_group_taxonomy();
		if ( ! taxonomy_exists( $media ) ) {
			register_taxonomy(
				$media,
				'attachment',
				array(
					'labels'                => array(
						'name'          => 'Media usage',
						'singular_name' => 'Media usage',
					),
					'public'                => false,
					'show_ui'               => true,
					'show_admin_column'     => true,
					'show_in_rest'          => true,
					'rest_base'             => 'media-groups',
					'hierarchical'          => false,
					'rewrite'               => false,
					'query_var'             => false,
					'show_in_nav_menus'     => false,
					'show_tagcloud'         => false,
					'update_count_callback' => '_update_generic_term_count',
				)
			);
		}
	},
	4
);

/**
 * The content types every site has beside the ones it adds (Profile and Page). Same option and version as the theme copy,
 * so whichever runs first seeds the terms and the other skips.
 *
 * @return array<string, string> Slug => name.
 */
function classweb_content_type_seed_terms(): array {
	return array_filter(
		(array) apply_filters(
			'kits_content_type_seed_terms',
			array(
				'profile' => 'Profile',
				'page'    => 'Page',
			)
		),
		'is_string'
	);
}

add_action(
	'init',
	function () {
		if ( ! taxonomy_exists( 'kits_content_type' ) ) {
			return;
		}
		$seed    = classweb_content_type_seed_terms();
		$version = md5( wp_json_encode( $seed ) );
		if ( get_option( 'kits_content_type_seeded' ) === $version ) {
			return;
		}
		foreach ( $seed as $slug => $name ) {
			if ( ! term_exists( $slug, 'kits_content_type' ) ) {
				wp_insert_term( $name, 'kits_content_type', array( 'slug' => $slug ) );
			}
		}
		update_option( 'kits_content_type_seeded', $version, false );
	},
	20
);
