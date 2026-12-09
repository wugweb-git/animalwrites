<?php
/**
 * Anchored patch for staging's content/bindings.php (site layer). Usage: php bindings-site-layer.php <live.php> <out.php>
 *
 * Kits Core's binding registry is gone on staging (9 Dec 2026), so this patch:
 *   1. replaces the one "add_action( 'init' ...)" block that registered animal-writes/field with a site-layer registration
 *      of BOTH "kits/post-field" and "animal-writes/field" (same values; the greyed contact buttons are not reproduced);
 *   2. defines the Kits helpers the file calls (only if they are missing): kits_post_field_sources, kits_post_field_post_id,
 *      kits_post_field_output, kits_date;
 *   3. adds a render_block rule: a block bound to an empty value is left out;
 *   4. adds the four press_* cases and their four type-map lines.
 * Every anchor must occur exactly once, or nothing is written and the script exits 1.
 */

if ( $argc < 3 ) {
	fwrite( STDERR, "usage: php bindings-site-layer.php <live.php> <out.php>\n" );
	exit( 2 );
}
$src = file_get_contents( $argv[1] );
if ( false === $src ) {
	fwrite( STDERR, "cannot read {$argv[1]}\n" );
	exit( 1 );
}

function anchor_once( $s, $needle, $label ) {
	$n = substr_count( $s, $needle );
	if ( 1 !== $n ) {
		fwrite( STDERR, "anchor '{$label}' found {$n} times (want 1)\n" );
		exit( 1 );
	}
	return strpos( $s, $needle );
}

// 1. The init block that registers animal-writes/field.
$init = "add_action(\n\t'init',\n\tfunction () {\n\t\tif ( ! function_exists( 'register_block_bindings_source' ) ) {";
$a    = anchor_once( $src, $init, 'init block' );
$b    = strpos( $src, "\n);\n", $a );
if ( false === $b ) {
	fwrite( STDERR, "init block end not found\n" );
	exit( 1 );
}
$block_end = $b + strlen( "\n);\n" );

$new_block = <<<'NEW'
/*
 * Site-layer sources (9 Dec 2026). Kits Core's binding registry is gone on staging, so the two names the templates use are
 * registered here: "kits/post-field" and "animal-writes/field" (the saved name). Same values and escaping as before.
 */
if ( ! function_exists( 'kits_post_field_sources' ) ) {
	function kits_post_field_sources() {
		return array( 'kits/post-field', 'animal-writes/field' );
	}
}
if ( ! function_exists( 'kits_post_field_post_id' ) ) {
	function kits_post_field_post_id( $instance = null ) {
		$ctx = is_object( $instance ) && isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;
		return $ctx ? $ctx : (int) get_the_ID();
	}
}
if ( ! function_exists( 'kits_date' ) ) {
	function kits_date( $datetime, $format = '', $cls = '' ) {
		$format = $format ? $format : get_option( 'date_format' );
		return date_i18n( $format, strtotime( $datetime ) );
	}
}
if ( ! function_exists( 'kits_post_field_output' ) ) {
	function kits_post_field_output( $key, $post_id ) {
		$value = aw_binding_value( (string) $key, (int) $post_id );
		if ( '' === (string) $value ) {
			return '';
		}
		if ( in_array( $key, array( 'source_url', 'phone_url', 'whatsapp_url', 'email_url', 'website', 'apply_url', 'file_url', 'press_url' ), true ) ) {
			return esc_url( $value );
		}
		if ( 'deadline' === $key ) {
			return wp_kses_post( $value );
		}
		return esc_html( $value );
	}
}
if ( ! function_exists( 'aw_register_post_field_sources' ) ) {
	function aw_register_post_field_sources() {
		if ( ! function_exists( 'register_block_bindings_source' ) || ! function_exists( 'get_all_registered_block_bindings_sources' ) ) {
			return;
		}
		$have = array_keys( get_all_registered_block_bindings_sources() );
		foreach ( kits_post_field_sources() as $name ) {
			if ( in_array( $name, $have, true ) ) {
				continue;
			}
			register_block_bindings_source(
				$name,
				array(
					'label'              => __( 'Animal Writes post field', 'kits-by-wugweb' ),
					'uses_context'       => array( 'postId' ),
					'get_value_callback' => fn( $args, $block ) => kits_post_field_output( (string) ( $args['key'] ?? '' ), kits_post_field_post_id( $block ) ),
				)
			);
		}
	}
}
if ( did_action( 'init' ) ) {
	aw_register_post_field_sources(); // loaded after init: register now
} else {
	add_action( 'init', 'aw_register_post_field_sources' );
}

/* A block bound to an empty value is left out (the rule Kits Core used to apply). */
add_filter(
	'render_block',
	function ( $content, $block, $instance = null ) {
		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		if ( ! is_array( $bindings ) || ! $bindings ) {
			return $content;
		}
		$post_id = kits_post_field_post_id( $instance );
		foreach ( $bindings as $binding ) {
			if ( ! in_array( $binding['source'] ?? '', kits_post_field_sources(), true ) ) {
				continue;
			}
			if ( '' === kits_post_field_output( (string) ( $binding['args']['key'] ?? '' ), $post_id ) ) {
				return '';
			}
		}
		return $content;
	},
	9,
	3
);
NEW;
$new_block .= "\n";

$out = substr( $src, 0, $a ) . $new_block . substr( $src, $block_end );

// 2. Press cases, before the file_url case.
$case_anchor = "\t\tcase 'file_url':";
$c           = anchor_once( $out, $case_anchor, "case 'file_url'" );
$cases       = <<<'CASES'
		case 'press_url': // The coverage's own address: the Read button goes here.
			return $m( 'aw_press_url' );
		case 'press_outlet': // Who published it: the publisher, else the account handle.
			return $m( 'aw_press_publisher' ) ? $m( 'aw_press_publisher' ) : $m( 'aw_press_account' );
		case 'press_meta': // Date and format, e.g. "12 Oct 2026, Podcast".
			$format = $m( 'aw_press_format' );
			$label  = defined( 'AW_PRESS_FORMATS' ) && isset( AW_PRESS_FORMATS[ $format ] ) ? AW_PRESS_FORMATS[ $format ] : '';
			$date   = function_exists( 'aw_format_date' ) ? aw_format_date( $m( 'aw_press_date' ) ) : $m( 'aw_press_date' );
			return trim( implode( ', ', array_filter( array( $date, $label ) ) ) );
		case 'press_read_label': // "Read the coverage at <outlet>".
			$outlet = $m( 'aw_press_publisher' ) ? $m( 'aw_press_publisher' ) : $m( 'aw_press_account' );
			return $outlet ? sprintf( /* translators: %s: outlet name. */ __( 'Read the coverage at %s', 'kits-by-wugweb' ), $outlet ) : __( 'Read the coverage', 'kits-by-wugweb' );

CASES;
$out = substr( $out, 0, $c ) . $cases . substr( $out, $c );

// 3. Type-map lines, after the file_url type line.
$type_line = "\t\t\t'file_url'          => 'url',\n";
$d         = anchor_once( $out, $type_line, "'file_url' type line" );
$types     = "\t\t\t'press_url'         => 'url',\n\t\t\t'press_outlet'      => 'text',\n\t\t\t'press_meta'        => 'text',\n\t\t\t'press_read_label'  => 'text',\n";
$out       = substr( $out, 0, $d + strlen( $type_line ) ) . $types . substr( $out, $d + strlen( $type_line ) );

if ( false === file_put_contents( $argv[2], $out ) ) {
	fwrite( STDERR, "cannot write {$argv[2]}\n" );
	exit( 1 );
}
echo "patched: " . strlen( $out ) . " bytes, press cases: " . substr_count( $out, "case 'press_url':" ) . ", type lines: " . substr_count( $out, "'press_url'         => 'url'," ) . " (want 1 and 1)\n";
