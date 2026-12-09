<?php
/**
 * Anchored patch for staging's site layer. Usage:
 *   php bindings-site-layer.php <live bindings.php> <out bindings.php> <live site.php> <out site.php>
 *
 * Why it looks like this. On staging Kits Core is gone, so site.php's else-branch loads inc/site-shims.php first. That file
 * declares kits_post_field_output, kits_post_field_post_id and kits_post_field_sources as STUBS THAT RETURN NULL. Declared
 * stubs cannot be replaced, so this patch does not try: it renames every call to those names in bindings.php to aw_pf_*
 * (own helpers, defined here), and it adds 'bindings' to site.php's else-branch load list.
 *
 * Steps (every anchor must match exactly the stated number of times, or nothing is written and the script exits 1):
 *   1. rename the three Kits calls in bindings.php to aw_pf_output / aw_pf_post_id / aw_pf_sources (each at least once);
 *   2. replace the one init block that registers animal-writes/field with registration of BOTH sources, plus the aw_pf_*
 *      helpers, the kits_date fallback (only if missing), and a render_block rule that leaves out an empty bound block;
 *   3. add the four press_* cases and their type-map lines;
 *   4. site.php: add 'bindings' to the else-branch list, after 'news-article' (exactly once).
 */

if ( $argc < 5 ) {
	fwrite( STDERR, "usage: php bindings-site-layer.php <live bindings.php> <out bindings.php> <live site.php> <out site.php>\n" );
	exit( 2 );
}

$src  = file_get_contents( $argv[1] );
$site = file_get_contents( $argv[3] );
if ( false === $src || false === $site ) {
	fwrite( STDERR, "cannot read input\n" );
	exit( 1 );
}

function fail( $msg ) {
	fwrite( STDERR, $msg . "\n" );
	exit( 1 );
}

function anchor_once( $s, $needle, $label ) {
	$n = substr_count( $s, $needle );
	if ( 1 !== $n ) {
		fail( "anchor '{$label}' found {$n} times (want 1)" );
	}
	return strpos( $s, $needle );
}

// 1. Rename the Kits calls (the stubs in site-shims.php must not be used).
$renames = array(
	'kits_post_field_output('  => 'aw_pf_output(',
	'kits_post_field_post_id(' => 'aw_pf_post_id(',
	'kits_post_field_sources(' => 'aw_pf_sources(',
);
foreach ( $renames as $from => $to ) {
	if ( substr_count( $src, $from ) < 1 ) {
		fail( "rename '{$from}': not found" );
	}
	$src = str_replace( $from, $to, $src );
}

// 2. The init block that registers animal-writes/field (matched after the rename: its text is unchanged).
$init = "add_action(\n\t'init',\n\tfunction () {\n\t\tif ( ! function_exists( 'register_block_bindings_source' ) ) {";
$a    = anchor_once( $src, $init, 'init block' );
$b    = strpos( $src, "\n);\n", $a );
if ( false === $b ) {
	fail( 'init block end not found' );
}
$block_end = $b + strlen( "\n);\n" );

$new_block = <<<'NEW'
/*
 * Site-layer sources (9 Dec 2026). Kits Core's registry is gone on staging, so both names the templates use are registered
 * here: "kits/post-field" and "animal-writes/field" (the saved name). Helpers are aw_pf_* because inc/site-shims.php declares
 * the Kits names as null-returning stubs.
 */
if ( ! function_exists( 'aw_pf_sources' ) ) {
	function aw_pf_sources() {
		return array( 'kits/post-field', 'animal-writes/field' );
	}
}
if ( ! function_exists( 'aw_pf_post_id' ) ) {
	function aw_pf_post_id( $instance = null ) {
		$ctx = is_object( $instance ) && isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;
		return $ctx ? $ctx : (int) get_the_ID();
	}
}
if ( ! function_exists( 'aw_pf_output' ) ) {
	function aw_pf_output( $key, $post_id ) {
		$value = aw_binding_value( (string) $key, (int) $post_id );
		if ( '' === (string) $value ) {
			return '';
		}
		if ( in_array( $key, array( 'source_url', 'phone_url', 'whatsapp_url', 'email_url', 'website', 'apply_url', 'file_url', 'press_url', 'donate_url', 'volunteer_url', 'maps_url' ), true ) ) {
			return esc_url( $value );
		}
		if ( 'deadline' === $key ) {
			return wp_kses_post( $value );
		}
		return esc_html( $value );
	}
}
if ( ! function_exists( 'kits_date' ) ) {
	function kits_date( $datetime, $format = '', $cls = '' ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- Kits Core's signature
		$format = $format ? $format : get_option( 'date_format' );
		return date_i18n( $format, strtotime( $datetime ) );
	}
}
if ( ! function_exists( 'aw_pf_register' ) ) {
	function aw_pf_register() {
		if ( ! function_exists( 'register_block_bindings_source' ) || ! function_exists( 'get_all_registered_block_bindings_sources' ) ) {
			return;
		}
		$have = array_keys( get_all_registered_block_bindings_sources() );
		foreach ( aw_pf_sources() as $name ) {
			if ( in_array( $name, $have, true ) ) {
				continue;
			}
			register_block_bindings_source(
				$name,
				array(
					'label'              => __( 'Animal Writes field', 'kits-by-wugweb' ),
					'uses_context'       => array( 'postId' ),
					'get_value_callback' => fn( $args, $block ) => aw_pf_output( (string) ( $args['key'] ?? '' ), aw_pf_post_id( $block ) ),
				)
			);
		}
	}
}
if ( did_action( 'init' ) ) {
	aw_pf_register(); // loaded after init: register now
} else {
	add_action( 'init', 'aw_pf_register' );
}

/* A block bound to an empty value is left out (the rule Kits Core used to apply). */
add_filter(
	'render_block',
	function ( $content, $block, $instance = null ) {
		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		if ( ! is_array( $bindings ) || ! $bindings ) {
			return $content;
		}
		$post_id = aw_pf_post_id( $instance );
		foreach ( $bindings as $binding ) {
			if ( ! in_array( $binding['source'] ?? '', aw_pf_sources(), true ) ) {
				continue;
			}
			if ( '' === aw_pf_output( (string) ( $binding['args']['key'] ?? '' ), $post_id ) ) {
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

// 3. Press cases, before the file_url case.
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

// 4. Type-map lines, after the file_url type line.
$type_line = "\t\t\t'file_url'          => 'url',\n";
$d         = anchor_once( $out, $type_line, "'file_url' type line" );
$types     = "\t\t\t'press_url'         => 'url',\n\t\t\t'press_outlet'      => 'text',\n\t\t\t'press_meta'        => 'text',\n\t\t\t'press_read_label'  => 'text',\n";
$out       = substr( $out, 0, $d + strlen( $type_line ) ) . $types . substr( $out, $d + strlen( $type_line ) );

// 5. site.php: 'bindings' into the else-branch list, after 'news-article' (the else list has no 'bindings' yet).
$site_anchor = "'news-article', 'also-reported', 'display'";
$s           = anchor_once( $site, $site_anchor, "site.php else-branch list" );
$site_out    = substr( $site, 0, $s ) . "'news-article', 'bindings', 'also-reported', 'display'" . substr( $site, $s + strlen( $site_anchor ) );

if ( false === file_put_contents( $argv[2], $out ) ) {
	fail( "cannot write {$argv[2]}" );
}
if ( false === file_put_contents( $argv[4], $site_out ) ) {
	fail( "cannot write {$argv[4]}" );
}
echo 'patched bindings: ' . strlen( $out ) . ' bytes; press cases: ' . substr_count( $out, "case 'press_url':" ) . ', type lines: ' . substr_count( $out, "'press_url'         => 'url'," ) . " (want 1 and 1)\n";
echo "patched site.php: 'bindings' added to the else-branch list\n";
