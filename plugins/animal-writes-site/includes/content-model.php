<?php
/**
 * The site's content model code (plugins/animal-writes-site/content/): the content types, their meta, and the tags.
 *
 * Loaded on plugins_loaded, under the same gate the theme used for these files (aw_site_content_model_enabled(), i.e.
 * Kits Core loaded). Load time is kept free of theme and Kits Core calls: those run later, at hook time.
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The content files, in the order the theme loaded them. Only these three moved to the plugin.
 *
 * @return string[]
 */
function aw_site_content_files() {
	return array( 'shortcodes/campaign-record', 'shortcodes/campaign-tools', 'shortcodes/helpers-public', 'shortcodes/hub-blocks', 'shortcodes/hubs', 'shortcodes/model', 'shortcodes/pages', 'shortcodes/sections', 'shortcodes/systems', 'content-types', 'tags', 'meta', 'module-types', 'type-args', 'shortcodes' );
}

add_action(
	'plugins_loaded',
	static function () {
		if ( ! aw_site_content_model_enabled() ) {
			return;
		}
		foreach ( aw_site_content_files() as $aw_site_file ) {
			require_once AW_SITE_DIR . '/content/' . $aw_site_file . '.php';
		}
	},
	1
);
