<?php
/**
 * The error page centre block (animal-writes/error-centre, blocks/error-centre/): one block for the 400, 404 and 500
 * pages' centre content. Registered from its block.json; it needs only WordPress, so it runs without Kits Core.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Registers the error centre block. */
function kits_error_centre_register() {
	$dir = get_template_directory() . '/blocks/error-centre';
	if ( file_exists( $dir . '/block.json' ) && ! WP_Block_Type_Registry::get_instance()->is_registered( 'animal-writes/error-centre' ) ) {
		register_block_type_from_metadata( $dir );
	}
}
add_action( 'init', 'kits_error_centre_register' );
