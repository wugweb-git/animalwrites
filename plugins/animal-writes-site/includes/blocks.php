<?php
/**
 * The site's own blocks (plugins/animal-writes-site/blocks/): the sponsored Resource and banner. Loaded on
 * plugins_loaded under the same gate as the content model (aw_site_content_model_enabled()).
 *
 * @package animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The block files, in load order.
 *
 * @return string[]
 */
function aw_site_block_files() {
	return array( 'sponsored-blocks' );
}

add_action(
	'plugins_loaded',
	static function () {
		if ( ! aw_site_content_model_enabled() ) {
			return;
		}
		foreach ( aw_site_block_files() as $aw_site_file ) {
			require_once AW_SITE_DIR . '/blocks/' . $aw_site_file . '.php';
		}
	},
	1
);
