<?php
/**
 * Plugin Name: Animal Writes site
 * Description: The Animal Writes site's own code: its SCF field groups and content types (Local JSON in acf-json/). Loads without Kits Core and does nothing while SCF is off.
 * Version: 0.1.0
 * Requires at least: 7.1
 * Requires PHP: 8.0
 * Author: Wugweb
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: animal-writes-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AW_SITE_DIR', __DIR__ );

require_once __DIR__ . '/includes/scf-json.php';
require_once __DIR__ . '/includes/content-model.php';
require_once __DIR__ . '/includes/blocks.php';
