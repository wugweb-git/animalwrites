<?php
/**
 * Footer, site layer: (1) the footer's block CSS, now that the footer is inline in parts/footer.html
 * (block styles load only when the kits/footer block renders, so the footer's own stylesheet is loaded here);
 * (2) the copyright year: the typed year becomes the current one.
 * Staging batch 2. Included from site.php. Remove the require line in site.php to roll back.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'blocks/footer/style.css';
		$abs = get_theme_file_path( $rel );
		if ( ! file_exists( $abs ) ) {
			return;
		}
		wp_enqueue_style( 'kits-footer-inline', get_theme_file_uri( $rel ), array(), (string) filemtime( $abs ) );
	}
);

add_filter(
	'render_block',
	static function ( $html ) {
		if ( false === strpos( $html, '© 2026 Animal Writes' ) ) {
			return $html;
		}
		return str_replace( '© 2026 Animal Writes', '© ' . wp_date( 'Y' ) . ' Animal Writes', $html );
	}
);
