<?php
/**
 * SCF Local JSON for the Animal Writes site: the field groups and post types in ../acf-json/.
 *
 * SCF reads the folder through acf/settings/load_json. Edits made on SCF's screens are saved back to the same folder,
 * for the keys below (the same keys the theme's scf.php used to save, so a save lands where it did before). Without
 * SCF these filters are never called and nothing happens.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keys whose saves go to this plugin's acf-json/ folder: the field groups and the post type definitions of the site.
 *
 * @return string[]
 */
function aw_site_scf_keys() {
	return array(
		'group_aw_opportunity',
		'group_aw_news',
		'group_aw_legal',
		'group_aw_legal_document',
		'group_aw_campaign',
		'group_aw_campaign_dates',
		'group_aw_campaign_document',
		'group_aw_campaign_orgs',
		'group_aw_campaign_outcome',
		'group_aw_campaign_share',
		'group_aw_resource',
		'group_aw_profile',
		'group_aw_social',
		'group_aw_campaign_social',
		'group_aw_press',
		'group_kits_campaign',
		'post_type_aw_press',
		'post_type_aw_social',
		'post_type_aw_news',
		'post_type_aw_legal',
		'post_type_aw_campaign',
		'post_type_aw_opportunity',
	);
}

/**
 * Whether the site's content model is on. One place to change: today's gate, the same one the theme uses for its
 * content layer (site.php loads the content files only when Kits Core is loaded). Staging keeps it off until the
 * owner decides whether staging gets these types; then this function is the only change.
 *
 * @return bool
 */
function aw_site_content_model_enabled() {
	return defined( 'KITS_CORE_LOADED' );
}

add_filter(
	'acf/settings/load_json',
	static function ( $paths ) {
		$paths = (array) $paths;
		if ( aw_site_content_model_enabled() ) {
			$paths[] = AW_SITE_DIR . '/acf-json';
		}
		return $paths;
	}
);

foreach ( aw_site_scf_keys() as $aw_site_scf_key ) {
	add_filter(
		'acf/settings/save_json/key=' . $aw_site_scf_key,
		static function ( $path ) {
			return aw_site_content_model_enabled() ? AW_SITE_DIR . '/acf-json' : $path;
		}
	);
}
unset( $aw_site_scf_key );
