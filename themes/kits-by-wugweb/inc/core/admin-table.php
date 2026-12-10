<?php
/**
 * The kits_simple_table() helper: the plugin's plain admin tables as a core list table (admin UI is
 * core WordPress only). The class loads only when a screen draws one.
 *
 * @package kits-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kits_simple_table' ) ) {
	/**
	 * Print a read-only core list table.
	 *
	 * @param string $plural Table name (CSS class; prefix of its sort and header ids).
	 * @param array  $cols   Column => label ('cb' => '<input type="checkbox">' for a checkbox column).
	 * @param array  $rows   Rows of escaped HTML cells, column => HTML (_sort: column => raw value; _after: a row printed under it).
	 * @param array  $opts   per_page, total (rows are already that page), primary, fixed, empty, foot, sortable, caption.
	 */
	function kits_simple_table( $plural, array $cols, array $rows, array $opts = array() ) {
		if ( ! class_exists( 'WP_List_Table' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
		}
		if ( ! class_exists( 'Kits_Simple_Table' ) ) {
			require_once __DIR__ . '/class-kits-simple-table.php';
		}
		$t = new Kits_Simple_Table( $plural, $cols, $rows, $opts );
		$t->prepare_items();
		$t->display();
	}
}
