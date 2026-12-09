<?php
/**
 * Native block rendering for the Home content block and the sidebar default card (batch 4, item 2).
 * Loaded by site.php. Four render filters. Each acts only on blocks that carry the marker classes below, so nothing else on the site changes:
 *  - core/button with class aw-native: its other classes move from the wrapper div onto the <a>, where the theme CSS expects them.
 *  - core/list-item with class aw-ico--<name>: the icon spans are added before the text, as the theme CSS expects.
 *  - core/image with class aw-unwrap: the <figure> is removed and the other classes go on the <img>.
 *  - core/group with metadata.ariaLabel: aria-label is set on the opening tag (core does not render this attribute).
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aw_native_classes' ) ) {
	/**
	 * The block's className attribute as a list of classes.
	 *
	 * @param array $block Parsed block.
	 * @return string[] The classes.
	 */
	function aw_native_classes( array $block ) {
		$raw = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		return array_values( array_filter( preg_split( '/\s+/', trim( $raw ) ) ) );
	}

	/**
	 * Core/button: class move from the wrapper div onto the anchor.
	 *
	 * @param string $html  Rendered block HTML.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	function aw_native_button( $html, $block ) {
		$cls = aw_native_classes( $block );
		if ( ! in_array( 'aw-native', $cls, true ) ) {
			return $html;
		}
		$move = array_values( array_diff( $cls, array( 'aw-native' ) ) );
		if ( ! preg_match( '/^(\s*)<div class="([^"]*)">/', $html, $w ) ) {
			return $html;
		}
		$wrap = array_values( array_diff( preg_split( '/\s+/', trim( $w[2] ) ), $cls ) );
		$html = $w[1] . '<div class="' . implode( ' ', $wrap ) . '">' . substr( $html, strlen( $w[0] ) );
		return preg_replace_callback(
			'/<a class="([^"]*)"/',
			static function ( $m ) use ( $move ) {
				return '<a class="' . implode( ' ', array_unique( array_merge( preg_split( '/\s+/', trim( $m[1] ) ), $move ) ) ) . '"';
			},
			$html,
			1
		);
	}
	add_filter( 'render_block_core/button', 'aw_native_button', 10, 2 );

	/**
	 * Core/list-item: icon spans before the text.
	 *
	 * @param string $html  Rendered block HTML.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	function aw_native_list_item( $html, $block ) {
		$cls  = aw_native_classes( $block );
		$icon = null;
		foreach ( $cls as $c ) {
			if ( preg_match( '/^aw-ico--([a-z0-9-]+)$/', $c, $m ) ) {
				$icon = $m[1];
			}
		}
		if ( null === $icon || ! preg_match( '/^(\s*)<li( class="[^"]*")?>/', $html, $l ) ) {
			return $html;
		}
		$rest = array_values(
			array_filter(
				$cls,
				static function ( $c ) {
					return 0 !== strpos( $c, 'aw-ico--' );
				}
			)
		);
		$open = $rest ? '<li class="' . implode( ' ', $rest ) . '">' : '<li>';
		return $l[1] . $open
		. '<span class="aw-content-ico" aria-hidden="true"><span class="kit-ico kit-ico--' . $icon . '"></span></span>'
		. substr( $html, strlen( $l[0] ) );
	}
	add_filter( 'render_block_core/list-item', 'aw_native_list_item', 10, 2 );

	/**
	 * Core/image: the figure goes, the classes go on the img.
	 *
	 * @param string $html  Rendered block HTML.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	function aw_native_image( $html, $block ) {
		$cls = aw_native_classes( $block );
		if ( ! in_array( 'aw-unwrap', $cls, true ) ) {
			return $html;
		}
		$move = array_values( array_diff( $cls, array( 'aw-unwrap' ) ) );
		if ( ! preg_match( '#<figure[^>]*>\s*(<img\b[^>]*>)\s*</figure>#s', $html, $f ) ) {
			return $html;
		}
		$img = $f[1];
		if ( $move ) {
			if ( preg_match( '/ class="([^"]*)"/', $img, $c ) ) {
				$img = str_replace( $c[0], ' class="' . implode( ' ', array_unique( array_merge( preg_split( '/\s+/', trim( $c[1] ) ), $move ) ) ) . '"', $img );
			} else {
				$img = preg_replace( '/^<img\b/', '<img class="' . implode( ' ', $move ) . '"', $img, 1 );
			}
		}
		return $img;
	}
	add_filter( 'render_block_core/image', 'aw_native_image', 10, 2 );

	/**
	 * Core/group: aria-label from the block's metadata.
	 *
	 * @param string $html  Rendered block HTML.
	 * @param array  $block Parsed block.
	 * @return string
	 */
	function aw_native_group( $html, $block ) {
		$label = isset( $block['attrs']['metadata']['ariaLabel'] ) ? trim( (string) $block['attrs']['metadata']['ariaLabel'] ) : '';
		if ( '' === $label ) {
			return $html;
		}
		return preg_replace_callback(
			'/^(\s*)(<[a-z]+)/',
			static function ( $m ) use ( $label ) {
				return $m[1] . $m[2] . ' aria-label="' . esc_attr( $label ) . '"';
			},
			$html,
			1
		);
	}
	add_filter( 'render_block_core/group', 'aw_native_group', 10, 2 );
}
