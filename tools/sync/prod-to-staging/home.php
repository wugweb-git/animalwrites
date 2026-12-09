<?php
/**
 * Home-only sync (page 57) prod -> staging. Run through home.sh, never directly.
 *
 *   wp eval-file home.php out=DIR                  # plan (read-only on both sites), writes home-HASH.json + home-HASH.md
 *   wp eval-file home.php out=DIR expect=HASH      # apply: refuses unless the fresh plan hash is HASH and backup-home-HASH.sql exists
 *
 * What is copied from prod: post_content (domain swapped to staging), post_title, post_name, post_excerpt,
 * post_modified(_gmt); meta rank_math_title, rank_math_focus_keyword, _aw_focus_history.
 * What stays staging's: the advads/gblock ad slots (prod's ad blocks are replaced in order by staging's own blocks),
 * every other meta key, post_status, post_author, comments, revisions.
 *
 * @package AnimalWritesSync
 */

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.WP.AlternativeFunctions

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

const HOME_ID       = 57;
const HOME_FROM_URL = 'https://animalwrites.in';
const HOME_TO_URL   = 'https://staging.animalwrites.in';
const HOME_META     = array( 'rank_math_title', 'rank_math_focus_keyword', '_aw_focus_history' );

$args = $GLOBALS['argv'] ?? array();
$opt  = array();
foreach ( $args as $a ) {
	if ( false !== strpos( $a, '=' ) ) {
		list( $k, $v ) = explode( '=', $a, 2 );
		$opt[ $k ]     = $v;
	}
}
$out    = $opt['out'] ?? '';
$expect = $opt['expect'] ?? '';
if ( '' === $out || ! is_dir( $out ) ) {
	WP_CLI::error( 'out=DIR is required.' );
}
if ( false === strpos( home_url(), 'staging.' ) ) {
	WP_CLI::error( 'This must run on STAGING (home is ' . home_url() . ').' );
}

/* ---------------------------------------------- prod (read-only connection) ---------------------------------------------- */

$src = mysqli_init();
foreach ( array( 'AW_SRC_DB_HOST', 'AW_SRC_DB_NAME', 'AW_SRC_DB_USER', 'AW_SRC_DB_PASSWORD' ) as $e ) {
	if ( false === getenv( $e ) ) {
		WP_CLI::error( "Missing $e (run through home.sh)." );
	}
}
if ( ! $src->real_connect( getenv( 'AW_SRC_DB_HOST' ), getenv( 'AW_SRC_DB_USER' ), getenv( 'AW_SRC_DB_PASSWORD' ), getenv( 'AW_SRC_DB_NAME' ) ) ) {
	WP_CLI::error( 'Cannot connect to the production database.' );
}
$src->set_charset( 'utf8mb4' );
$src->query( 'SET SESSION TRANSACTION READ ONLY' );
$src->query( 'START TRANSACTION READ ONLY' );

function home_pq( mysqli $db, string $sql ): array {
	if ( ! preg_match( '/^\s*SELECT\s/i', $sql ) ) {
		WP_CLI::error( 'Only SELECT may run on production.' );
	}
	$r = $db->query( $sql );
	if ( ! $r ) {
		WP_CLI::error( 'Prod query failed: ' . $db->error );
	}
	return $r->fetch_all( MYSQLI_ASSOC );
}

function home_swap( string $s ): string {
	return str_replace( array( HOME_FROM_URL, str_replace( '/', '\/', HOME_FROM_URL ) ), array( HOME_TO_URL, str_replace( '/', '\/', HOME_TO_URL ) ), $s );
}

// Ad blocks: prod's advads/gblock comments are replaced in order by staging's own (so staging's ad placement is kept).
function home_ad_blocks( string $content ): array {
	preg_match_all( '/<!-- wp:advads\/gblock[^>]*?\/-->/', $content, $m );
	return $m[0];
}

function home_replace_ads( string $content, array $staging_ads ): string {
	$i = 0;
	return preg_replace_callback(
		'/<!-- wp:advads\/gblock[^>]*?\/-->/',
		function () use ( &$i, $staging_ads ) {
			if ( ! isset( $staging_ads[ $i ] ) ) {
				WP_CLI::error( 'Prod has more ad slots than staging; stop.' );
			}
			return $staging_ads[ $i++ ];
		},
		$content
	);
}

$p_post = home_pq( $src, 'SELECT * FROM wp_posts WHERE ID=' . HOME_ID . ' AND post_type=\'page\'' );
if ( count( $p_post ) !== 1 ) {
	WP_CLI::error( 'Prod page 57 not found.' );
}
$p_post = $p_post[0];
$p_meta = array();
foreach ( home_pq( $src, 'SELECT meta_key, meta_value FROM wp_postmeta WHERE post_id=' . HOME_ID . " AND meta_key IN ('" . implode( "','", HOME_META ) . "')" ) as $r ) {
	$p_meta[ $r['meta_key'] ] = $r['meta_value'];
}

/* ---------------------------------------------- staging ---------------------------------------------- */

global $wpdb;
$s_post = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->posts} WHERE ID=%d AND post_type='page'", HOME_ID ), ARRAY_A );
if ( ! $s_post ) {
	WP_CLI::error( 'Staging page 57 not found.' );
}
$s_meta = array();
foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id=%d", HOME_ID ), ARRAY_A ) as $r ) {
	$s_meta[ $r['meta_key'] ] = $r['meta_value'];
}

$new_content = home_swap( $p_post['post_content'] );
$new_content = home_replace_ads( $new_content, home_ad_blocks( $s_post['post_content'] ) );

$set = array(
	'post_content'      => $new_content,
	'post_title'        => $p_post['post_title'],
	'post_name'         => $p_post['post_name'],
	'post_excerpt'      => $p_post['post_excerpt'],
	'post_modified'     => $p_post['post_modified'],
	'post_modified_gmt' => $p_post['post_modified_gmt'],
);
$meta_set = array();
foreach ( HOME_META as $k ) {
	if ( isset( $p_meta[ $k ] ) ) {
		$meta_set[ $k ] = home_swap( $p_meta[ $k ] );
	}
}

$changes = array();
foreach ( $set as $k => $v ) {
	if ( (string) $s_post[ $k ] !== (string) $v ) {
		$changes[ "post.$k" ] = array( 'from' => mb_substr( (string) $s_post[ $k ], 0, 120 ), 'to' => mb_substr( (string) $v, 0, 120 ) );
	}
}
foreach ( $meta_set as $k => $v ) {
	$cur = $s_meta[ $k ] ?? null;
	if ( (string) $cur !== (string) $v ) {
		$changes[ "meta.$k" ] = array( 'from' => $cur, 'to' => $v );
	}
}

$ad_s = home_ad_blocks( $s_post['post_content'] );
$ad_p = home_ad_blocks( $p_post['post_content'] );
$plan = array(
	'page'        => HOME_ID,
	'prod_ads'    => count( $ad_p ),
	'staging_ads' => count( $ad_s ),
	'set'         => $set,
	'meta'        => $meta_set,
	'changes'     => $changes,
);
$hash = substr( sha1( serialize( $plan ) ), 0, 12 );

// Output as plan and report (no writes yet).
file_put_contents( "$out/home-$hash.json", json_encode( $plan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
$md  = "# Home (page 57) plan $hash\n\n";
$md .= "Prod ad slots: {$plan['prod_ads']}; staging ad slots kept: {$plan['staging_ads']}.\n\n";
$md .= "| field | staging now (first 120 chars) | after apply (first 120 chars) |\n|---|---|---|\n";
foreach ( $changes as $f => $c ) {
	$md .= '| ' . $f . ' | ' . str_replace( "\n", ' ', (string) $c['from'] ) . ' | ' . str_replace( "\n", ' ', (string) $c['to'] ) . " |\n";
}
file_put_contents( "$out/home-$hash.md", $md );
echo "HOME PLAN $hash changes=" . count( $changes ) . " prod_ads={$plan['prod_ads']} staging_ads={$plan['staging_ads']}\n";

if ( '' === $expect ) {
	$src->query( 'ROLLBACK' );
	$src->close();
	return;
}

/* ---------------------------------------------- apply ---------------------------------------------- */

if ( $expect !== $hash ) {
	WP_CLI::error( "Plan hash is $hash, not $expect. Re-plan and review first." );
}
if ( $plan['prod_ads'] !== $plan['staging_ads'] ) {
	WP_CLI::error( 'Ad slot count differs; apply refused.' );
}
if ( ! file_exists( "$out/backup-home-$hash.sql" ) || filesize( "$out/backup-home-$hash.sql" ) < 300 ) {
	WP_CLI::error( "backup-home-$hash.sql missing or too small: run home.sh backup first." );
}
$src->query( 'ROLLBACK' );
$src->close();

$wpdb->query( 'START TRANSACTION' );
try {
	$ok = $wpdb->update( $wpdb->posts, $set, array( 'ID' => HOME_ID ) );
	if ( false === $ok ) {
		throw new Exception( $wpdb->last_error );
	}
	foreach ( $meta_set as $k => $v ) {
		$n = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value=%s WHERE post_id=%d AND meta_key=%s", $v, HOME_ID, $k ) );
		if ( 0 === $n && ! isset( $s_meta[ $k ] ) ) {
			$wpdb->insert( $wpdb->postmeta, array( 'post_id' => HOME_ID, 'meta_key' => $k, 'meta_value' => $v ) );
		} elseif ( false === $n ) {
			throw new Exception( $wpdb->last_error );
		}
	}
	$wpdb->query( 'COMMIT' );
} catch ( Exception $e ) {
	$wpdb->query( 'ROLLBACK' );
	WP_CLI::error( 'Apply failed, rolled back: ' . $e->getMessage() );
}
clean_post_cache( HOME_ID );
echo "HOME APPLIED $hash\n";
