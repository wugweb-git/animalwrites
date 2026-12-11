<?php
/**
 * Contact page "Elsewhere" links without Kits Core (staging, 11 Dec 2026).
 *
 * The same shortcode, option and screen as content/pages.php, which loads only with Kits Core (its admin menu calls
 * Kits Core's menu helpers). Loaded by site.php in the branch without Kits Core. Option `aw_elsewhere` is unchanged.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_social_icon' ) ) {
	/**
	 * The icon for a social platform, from a link or a bare host: instagram, facebook, x-brand, linkedin or youtube; '' otherwise.
	 *
	 * @param string $host_or_url Link or host.
	 * @return string
	 */
	function aw_social_icon( $host_or_url ) {
		$v    = (string) $host_or_url;
		$host = (string) wp_parse_url( false === strpos( $v, '//' ) ? 'https://' . $v : $v, PHP_URL_HOST );
		foreach ( array(
			'instagram' => 'instagram\.com',
			'facebook'  => 'facebook\.com',
			'x-brand'   => '(?:x|twitter)\.com',
			'linkedin'  => 'linkedin\.com',
			'youtube'   => '(?:youtube\.com|youtu\.be)',
		) as $icon => $re ) {
			if ( preg_match( '/(^|\.)' . $re . '$/i', $host ) ) {
				return $icon;
			}
		}
		return '';
	}
}

if ( ! function_exists( 'aw_elsewhere_links' ) ) {
	/**
	 * Saved Contact links: list of [label, url]. Hidden while empty.
	 *
	 * @return array
	 */
	function aw_elsewhere_links() {
		return array_values( array_filter( (array) get_option( 'aw_elsewhere', array() ), fn( $r ) => ! empty( $r['label'] ) && ! empty( $r['url'] ) ) );
	}
}

if ( ! shortcode_exists( 'aw_elsewhere' ) ) {
	add_shortcode(
		'aw_elsewhere',
		function () {
			$links = aw_elsewhere_links();
			if ( ! $links ) {
				return '';
			}
			if ( function_exists( 'aw_use_component_style' ) ) {
				aw_use_component_style( 'aw-contact' ); // The aw-elsewhere style.
			}
			$html = '<section class="aw-elsewhere"><h2>Elsewhere</h2><ul>';
			foreach ( $links as $l ) {
				$icon  = aw_social_icon( $l['url'] );
				$html .= '<li><a class="kit-link-ext" href="' . esc_url( $l['url'] ) . '" target="_blank" rel="noopener noreferrer">' . ( $icon && function_exists( 'kits_icon' ) ? kits_icon( $icon ) : '' ) . esc_html( $l['label'] ) . '<span class="screen-reader-text"> (opens in a new tab)</span></a></li>';
			}
			return $html . '</ul></section>';
		}
	);
}

// The screen: Settings > Contact links (WordPress's own menu; no Kits Core).
add_action(
	'admin_menu',
	function () {
		add_options_page( 'Contact links', 'Contact links', 'manage_options', 'kits-elsewhere', 'aw_elsewhere_screen_plain' );
	}
);

/** Contact links screen without Kits Core. Same option and fields as content/pages.php. */
function aw_elsewhere_screen_plain() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['aw_elsewhere'] ) && check_admin_referer( 'aw_elsewhere' ) ) {
		$rows = array();
		foreach ( (array) wp_unslash( $_POST['aw_elsewhere'] ) as $r ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is sanitized below
			$row = array(
				'label' => sanitize_text_field( $r['label'] ?? '' ),
				'url'   => esc_url_raw( $r['url'] ?? '' ),
			);
			if ( $row['label'] && $row['url'] ) {
				$rows[] = $row;
			}
		}
		update_option( 'aw_elsewhere', $rows, false );
		wp_admin_notice( 'Saved.', array( 'type' => 'success' ) );
	}
	$rows = array_merge( aw_elsewhere_links(), array_fill( 0, 4, array() ) );
	echo '<div class="wrap"><h1>Contact links</h1>';
	echo '<p>Shown under "Elsewhere" on the <a href="' . esc_url( home_url( '/contact/' ) ) . '" target="_blank">Contact</a> page; the section stays hidden while this list is empty. Use the platform name as the label (for example Instagram).</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'options-general.php?page=kits-elsewhere' ) ) . '">';
	wp_nonce_field( 'aw_elsewhere' );
	echo '<table class="widefat striped"><thead><tr><th scope="col">Label</th><th scope="col">Link</th></tr></thead><tbody>';
	foreach ( $rows as $i => $r ) {
		$n = (int) $i + 1;
		echo '<tr><td><label class="screen-reader-text" for="aw-elsewhere-label-' . esc_attr( (string) $n ) . '">Label, row ' . esc_html( (string) $n ) . '</label><input type="text" id="aw-elsewhere-label-' . esc_attr( (string) $n ) . '" name="aw_elsewhere[' . (int) $i . '][label]" value="' . esc_attr( (string) ( $r['label'] ?? '' ) ) . '"></td>';
		echo '<td><label class="screen-reader-text" for="aw-elsewhere-url-' . esc_attr( (string) $n ) . '">Link, row ' . esc_html( (string) $n ) . '</label><input type="url" class="large-text" id="aw-elsewhere-url-' . esc_attr( (string) $n ) . '" name="aw_elsewhere[' . (int) $i . '][url]" value="' . esc_attr( (string) ( $r['url'] ?? '' ) ) . '"></td></tr>';
	}
	echo '</tbody></table>';
	submit_button();
	echo '</form></div>';
}
