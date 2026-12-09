<?php
/**
 * Plugin and non-core table inventory, classification and dry-run plan (prod -> staging). PLAN ONLY: no writes.
 * Run through sync.sh tables (which sets the AW_SRC_* environment). Writes tables-report.md and tables-plan.tsv into out=DIR.
 *
 * Classes: a = data to sync (row rules below), b = cache, derived, log or empty (skip),
 *          c = schema or migration differs / staging-only copy (RED FLAG, skip),
 *          d = would send, schedule or publish outside (RED FLAG, skip, staging must stay silent).
 *
 * Row rules for class a (owner brief, 9 Dec 2026):
 *   add    prod row missing on staging and created after the clone (date columns, see spec); missing but older = skip.
 *   update prod row changed after the clone AND staging's updated column is not after the clone.
 *   remap  prod row created after the clone but its ID is taken on staging by a different row (ID collision): needs a new ID.
 *   conflict  rows differ and the rule above does not allow an update (both sides changed, or no change marker).
 *   skip   everything else (unchanged, staging edited and prod not, staging-only rows are kept).
 * Rows are never deleted.
 *
 * @package AnimalWrites
 */

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

const AWT_CLONE = '2026-11-28 11:42:22';
const AWT_BOUNDARY = 35053;

$awt_out = '';
foreach ( $args as $a ) {
	if ( 0 === strpos( $a, 'out=' ) ) {
		$awt_out = substr( $a, 4 );
	} else {
		WP_CLI::error( "Unknown argument $a" );
	}
}
if ( '' === $awt_out || ! is_dir( $awt_out ) ) {
	WP_CLI::error( 'out=DIR must be an existing directory.' );
}
if ( false === strpos( home_url(), 'staging.' ) ) {
	WP_CLI::error( 'Run on STAGING.' );
}

$src = mysqli_init();
$GLOBALS['awt_src'] = $src; // eval-file runs in a function scope: helpers reach prod through $GLOBALS.
if ( ! $src->real_connect( getenv( 'AW_SRC_DB_HOST' ), getenv( 'AW_SRC_DB_USER' ), getenv( 'AW_SRC_DB_PASSWORD' ), getenv( 'AW_SRC_DB_NAME' ) ) ) {
	WP_CLI::error( 'Cannot connect to production.' );
}
$src->set_charset( 'utf8mb4' );
$src->query( 'SET SESSION TRANSACTION READ ONLY' );
$src->query( 'START TRANSACTION READ ONLY' );

/**
 * Read-only query on prod.
 *
 * @param string $sql SELECT or SHOW.
 * @return array
 */
function awt_p( $sql ) {
	$src = $GLOBALS['awt_src'];
	if ( ! preg_match( '/^\s*(SELECT|SHOW)\s/i', $sql ) ) {
		WP_CLI::error( 'Only SELECT/SHOW on production.' );
	}
	$r = $src->query( $sql );
	if ( ! $r ) {
		WP_CLI::error( 'Prod query failed: ' . $src->error . ' :: ' . $sql );
	}
	return $r->fetch_all( MYSQLI_ASSOC );
}

/**
 * Read-only query on staging.
 *
 * @param string $sql SELECT.
 * @return array
 */
function awt_s( $sql ) {
	$wpdb = $GLOBALS['wpdb'];
	return $wpdb->get_results( $sql, ARRAY_A );
}

$core = array( 'commentmeta', 'comments', 'links', 'options', 'postmeta', 'posts', 'term_relationships', 'term_taxonomy', 'termmeta', 'terms', 'usermeta', 'users' );

// ----------------------------------------------------------------- classification
// name (without wp_) => array( class, group, sync spec or null, flag ).
$M = array();
$add = function ( $names, $cls, $group, $spec = null, $flag = '' ) use ( &$M ) {
	foreach ( (array) $names as $n ) {
		$M[ $n ] = array( $cls, $group, $spec, $flag );
	}
};
// Animal Writes own tables (kits/aw_*).
$add( 'aw_subscribers', 'a', 'kits/aw_*', array( 'pk' => 'id', 'c' => 'created_at', 'u' => 'updated_at' ), 'personal' );
$add( 'aw_volunteers', 'a', 'kits/aw_*', array( 'pk' => 'id', 'c' => 'created_at', 'u' => 'updated_at' ), 'personal' );
$add( 'aw_form_raw', 'a', 'kits/aw_*', array( 'pk' => 'id', 'c' => 'received_at' ), 'personal' );
$add( 'aw_camp_letters', 'a', 'kits/aw_*', array( 'pk' => 'id', 'c' => 'sent_on', 'date' => true, 'postfk' => 'campaign_id' ), 'personal' );
$add( 'aw_links', 'b', 'kits/aw_*', null, 'empty on both' );
$add( 'aw_link_keywords', 'b', 'kits/aw_*', null, 'empty on both' );
$add( 'aw_silos', 'b', 'kits/aw_*', null, 'empty on both' );
$add( 'aw_silo_items', 'b', 'kits/aw_*', null, 'empty on both' );
$add( 'aw_link_audit', 'b', 'kits/aw_* (link audit)', null, 'derived: re-checked by the site' );
// SourceWeb / InsightWeb (prod keeps aw_si_* and aw_enrich; staging also holds renamed copies).
$add( 'aw_enrich', 'a', 'sourceweb (enrich queue)', array( 'pk' => 'id', 'c' => 'created', 'u' => 'decided_at', 'postfk' => 'listing_id' ) );
$add( 'aw_si_keywords', 'a', 'insightweb (keywords)', array( 'pk' => 'id' ) );
$add( 'aw_si_links', 'a', 'insightweb (links)', array( 'pk' => 'id', 'c' => 'first_seen', 'date' => true, 'u' => 'last_seen' ) );
$add( 'aw_si_kw_map', 'b', 'insightweb (derived)', null, 'derived from keywords and pages' );
$add( 'aw_si_kw_pages', 'b', 'insightweb (derived)', null, 'derived from keyword pages' );
$add( 'aw_si_obs', 'b', 'insightweb (fetched)', null, 'time series from API pulls' );
$add( 'aw_si_visits', 'b', 'insightweb (fetched)', null, 'time series from analytics pulls' );
$add( 'aw_si_scores', 'b', 'insightweb (derived)', null, 'derived score' );
$add( 'aw_si_rising', 'b', 'insightweb (derived)', null, 'derived trend' );
// Forms (FluentForms).
$add( 'fluentform_forms', 'a', 'forms (FluentForms)', array( 'pk' => 'id', 'c' => 'created_at', 'u' => 'updated_at' ) );
$add( 'fluentform_form_meta', 'a', 'forms (FluentForms)', array( 'pk' => 'id', 'follows' => array( 'fluentform_forms', 'form_id' ) ) );
$add( 'fluentform_submissions', 'a', 'forms (FluentForms)', array( 'pk' => 'id', 'c' => 'created_at', 'u' => 'updated_at' ), 'personal' );
$add( 'fluentform_entry_details', 'a', 'forms (FluentForms)', array( 'pk' => 'id', 'follows' => array( 'fluentform_submissions', 'submission_id' ) ), 'personal' );
$add( 'fluentform_submission_meta', 'a', 'forms (FluentForms)', array( 'pk' => 'id', 'follows' => array( 'fluentform_submissions', 'response_id' ) ), 'personal' );
$add( 'fluentform_logs', 'b', 'forms (FluentForms)', null, 'log' );
$add( 'fluentform_form_analytics', 'b', 'forms (FluentForms)', null, 'analytics, empty' );
$add( 'ff_scheduled_actions', 'd', 'forms (FluentForms)', null, 'scheduled form actions (notifications, feeds)' );
// FluentCRM.
$add( 'fc_subscribers', 'a', 'FluentCRM', array( 'pk' => 'id', 'c' => 'created_at', 'u' => 'updated_at' ), 'personal; FluentCRM sending must be off on staging first' );
$add( 'fc_subscriber_meta', 'a', 'FluentCRM', array( 'pk' => 'id', 'follows' => array( 'fc_subscribers', 'subscriber_id' ) ), 'personal' );
$add( 'fc_subscriber_pivot', 'a', 'FluentCRM', array( 'pk' => 'id', 'follows' => array( 'fc_subscribers', 'subscriber_id' ) ), 'personal' );
$add( 'fc_subscriber_notes', 'a', 'FluentCRM', array( 'pk' => 'id', 'follows' => array( 'fc_subscribers', 'subscriber_id' ) ), 'personal' );
$add( 'fc_tags', 'a', 'FluentCRM', array( 'pk' => 'id' ) );
$add( 'fc_lists', 'a', 'FluentCRM', array( 'pk' => 'id' ) );
$add( 'fc_meta', 'a', 'FluentCRM', array( 'pk' => 'id' ) );
$add( 'fc_term_relations', 'a', 'FluentCRM', array( 'pk' => 'id' ) );
$add( 'fc_terms', 'b', 'FluentCRM', null, 'empty' );
$add( 'fc_url_stores', 'a', 'FluentCRM', array( 'pk' => 'id' ) );
$add( 'fc_campaigns', 'd', 'FluentCRM', null, 'campaigns send email' );
$add( 'fc_campaign_emails', 'd', 'FluentCRM', null, 'outgoing email queue and history' );
$add( 'fc_campaign_url_metrics', 'd', 'FluentCRM', null, 'click tracking from sent mail' );
$add( array( 'fc_funnels', 'fc_funnel_sequences', 'fc_funnel_subscribers', 'fc_funnel_metrics' ), 'd', 'FluentCRM', null, 'automated email funnels' );
// MailWeb and mail logs.
$add( 'mailweb_queue', 'd', 'mailweb', null, 'outgoing mail queue' );
$add( 'pc_mailweb_queue', 'd', 'staging: pc_* copy', null, 'outgoing mail queue copy' );
$add( array( 'fsmpt_email_logs', 'wpmailsmtp_debug_events', 'wpmailsmtp_tasks_meta' ), 'b', 'mail logs', null, 'mail log, empty or old' );
// Rank Math and RankWeb.
$add( 'rank_math_redirections', 'a', 'rankweb / Rank Math', array( 'pk' => 'id', 'c' => 'created', 'u' => 'updated' ) );
$add( array( 'rank_math_404_logs', 'rank_math_analytics_gsc', 'rank_math_analytics_inspections', 'rank_math_analytics_objects', 'rank_math_internal_links', 'rank_math_internal_meta', 'rank_math_redirections_cache' ), 'b', 'rankweb / Rank Math', null, 'log or fetched from Google / derived' );
$add( array( 'rankweb_404_log', 'rankweb_link_audit', 'rankweb_link_keywords', 'rankweb_links', 'rankweb_redirects', 'rankweb_silo_items', 'rankweb_silos' ), 'c', 'rankweb (staging only)', null, 'staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows' );
// Staging-only migrated copies of the SourceWeb/InsightWeb tables (prod keeps aw_si_* and aw_enrich).
$add( array( 'insightweb_keywords', 'insightweb_kw_map', 'insightweb_kw_pages', 'insightweb_links', 'insightweb_obs', 'insightweb_rec_attempts', 'insightweb_rec_history', 'insightweb_rec_issues', 'insightweb_rec_links', 'insightweb_rec_observations', 'insightweb_rising', 'insightweb_scores', 'insightweb_visits' ), 'c', 'insightweb (staging only)', null, 'staging-only renamed copy of aw_si_*' );
$add( array( 'prodsync_keywords', 'prodsync_kw_map', 'prodsync_kw_pages', 'prodsync_links', 'prodsync_obs', 'prodsync_rising', 'prodsync_scores', 'prodsync_visits' ), 'c', 'prodsync (staging only)', null, 'staging-only renamed copy of aw_si_* (a third name)' );
$add( array( 'sourceweb_enrich', 'sourceweb_keywords', 'sourceweb_kw_map' ), 'c', 'sourceweb (staging only)', null, 'staging-only renamed copy of aw_enrich' );
$add( array( 'pc_aw_camp_letters', 'pc_aw_form_raw' ), 'c', 'staging only: pc_*', null, 'staging-only copies of aw_* tables' );
$add( array( 'pc_commentmeta', 'pc_comments', 'pc_links', 'pc_options', 'pc_postmeta', 'pc_posts', 'pc_term_relationships', 'pc_term_taxonomy', 'pc_termmeta', 'pc_terms', 'pc_usermeta', 'pc_users' ), 'c', 'staging: pc_* (copy of core tables)', null, 'a second set of WordPress core tables; unknown purpose' );
$add( array( 'desktop_mode_file_placements', 'desktop_mode_file_tombstones', 'desktop_mode_folder_shares', 'desktop_mode_folders', 'desktop_mode_share_user_decisions', 'desktop_mode_stored_files' ), 'c', 'desktop mode (staging only)', null, 'staging-only plugin tables' );
// Outbound scheduling and vendors.
$add( array( 'actionscheduler_actions', 'actionscheduler_claims', 'actionscheduler_groups' ), 'd', 'Action Scheduler', null, 'scheduled jobs would run on staging' );
$add( 'actionscheduler_logs', 'b', 'Action Scheduler', null, 'log' );
$add( array( 'bit_social_schedules', 'bit_social_accounts', 'bit_social_custom_apps' ), 'd', 'Bit Social (staging only)', null, 'publishes to social networks; holds account tokens' );
$add( 'bit_social_logs', 'b', 'Bit Social (staging only)', null, 'log' );
$add( array( 'hostinger_reach_carts', 'hostinger_reach_contact_lists', 'hostinger_reach_forms' ), 'd', 'Hostinger Reach (staging only)', null, 'email marketing contacts and forms' );
$add( 'presence', 'b', 'live presence', null, 'session presence' );
$add( 'openstation_presence', 'b', 'live presence', null, 'session presence' );
$add( 'jetpack_sync_queue', 'b', 'Jetpack', null, 'sync queue, prod only' );
// Caches, logs and derived data.
$add( array( 'cwvpb_critical_urls' ), 'b', 'CWV (cwvpb)', null, 'cache, regenerated' );
$add( array( 'litespeed_crawler', 'litespeed_crawler_blacklist', 'litespeed_url', 'litespeed_url_file' ), 'b', 'LiteSpeed', null, 'cache and crawl state' );
$add( array( 'wpil_ai_batch_log', 'wpil_ai_completed_batch_log', 'wpil_ai_embedding_calculation_data', 'wpil_ai_embedding_calculation_data_v2', 'wpil_ai_embedding_data', 'wpil_ai_embedding_phrase_calculation_data', 'wpil_ai_embedding_phrase_data', 'wpil_ai_error_log', 'wpil_ai_keyword_data', 'wpil_ai_linking', 'wpil_ai_post_data', 'wpil_ai_processed_sentences', 'wpil_ai_product_data', 'wpil_ai_suggested_anchors', 'wpil_ai_system_error_log', 'wpil_ai_token_use_data', 'wpil_broken_links', 'wpil_ignore_links', 'wpil_link_mapping', 'wpil_relation_mapping', 'wpil_sitemaps', 'wpil_snoozed_links', 'wpil_telemetry_log', 'wpil_tracked_link_ids' ), 'b', 'Link Whisper (wpil)', null, 'AI and link cache, mostly empty' );
$add( array( 'wpil_click_data', 'wpil_report_links', 'wpil_target_keyword_data' ), 'b', 'Link Whisper (wpil)', null, 'click log and derived keyword and link reports' );
$add( array( 'simple_history', 'simple_history_contexts' ), 'b', 'Simple History', null, 'activity log' );
$add( 'aica_internal_links', 'b', 'AI content (aica)', null, 'derived internal link suggestions' );
$add( array( 'aica_costs', 'aica_log', 'aica_seen_articles' ), 'b', 'AI content (aica)', null, 'log or empty' );
$add( array( 'accessibility_checker', 'av_petitioner_submissions', 'fwcsm_uploads', 'ilj_linkindex', 'wpdm_social_shares', 'wpdm_visitors' ), 'b', 'misc plugins', null, 'empty or cache' );
$add( 'automatorwp_actions', 'b', 'misc plugins', null, 'empty' );
$add( array( 'automatorwp_actions_meta', 'automatorwp_automations', 'automatorwp_automations_meta', 'automatorwp_logs', 'automatorwp_logs_meta', 'automatorwp_triggers', 'automatorwp_triggers_meta' ), 'd', 'AutomatorWP', null, 'automations can act on events; all empty today' );
$add( array( 'wpbdp_form_fields', 'wpbdp_listings', 'wpbdp_logs', 'wpbdp_payments', 'wpbdp_plans' ), 'b', 'directoryweb (legacy wpbdp)', null, 'legacy directory plugin; config only' );
$add( 'desktop_mode_file_placements', 'c', 'desktop mode (staging only)', null, 'staging-only plugin tables' );

// Cover every table name seen on either side; anything else is unclassified and reported as RED FLAG.
$prefix = 'wp_';
$tables_p = array_map( function ( $r ) {
	return array_values( $r )[0];
}, awt_p( 'SHOW TABLES' ) );
$tables_s = array_map( function ( $r ) {
	return array_values( $r )[0];
}, awt_s( 'SHOW TABLES' ) );
$all = array_unique( array_merge( $tables_p, $tables_s ) );
$prod_has = array_flip( $tables_p );
$stg_has  = array_flip( $tables_s );

// ----------------------------------------------------------------- schema
/**
 * Columns of a table on one side.
 *
 * @param string $side 'p' or 's'.
 * @param string $t    Table.
 * @return array|null Column names in order, or null if absent.
 */
function awt_cols( $side, $t ) {
	$t = str_replace( '`', '', $t );
	if ( 'p' === $side ) {
		$rows = awt_p( "SELECT COLUMN_NAME c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='" . $GLOBALS['awt_src']->real_escape_string( $t ) . "' ORDER BY ORDINAL_POSITION" );
	} else {
		$rows = awt_s( "SELECT COLUMN_NAME c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='" . esc_sql( $t ) . "' ORDER BY ORDINAL_POSITION" );
	}
	return $rows ? array_column( $rows, 'c' ) : null;
}

/**
 * Row count.
 *
 * @param string $side p or s.
 * @param string $t    Table.
 * @return int
 */
function awt_count( $side, $t ) {
	if ( 'p' === $side ) {
		$r = awt_p( "SELECT COUNT(*) n FROM `$t`" );
		return (int) $r[0]['n'];
	}
	return (int) $GLOBALS['wpdb']->get_var( "SELECT COUNT(*) FROM `$t`" );
}

// ----------------------------------------------------------------- row comparison
/**
 * Is a value after the clone? Date strings compare by day when spec['date'] is set.
 *
 * @param mixed $v    Value.
 * @param bool  $date Day granularity.
 * @return bool
 */
function awt_after( $v, $date ) {
	if ( null === $v || '' === $v || 0 === strpos( (string) $v, '0000-00-00' ) ) {
		return false;
	}
	return $date ? substr( (string) $v, 0, 10 ) > substr( AWT_CLONE, 0, 10 ) : (string) $v > AWT_CLONE;
}

/**
 * Hash map of rows: pk => [h, c, u, f] (f = FK value for dependents or post FK).
 *
 * @param string $side p/s.
 * @param string $t    Table.
 * @param array  $cols Columns.
 * @param array  $spec Spec.
 * @return array
 */
function awt_rows( $side, $t, $cols, $spec ) {
	$q = function ( $x ) {
		return '`' . $x . '`';
	};
	// Staging's copy has live's domain swapped for its own in every table (staging refresh), so both sides are
	// hashed with the same domain swap: a row differs only when its content differs.
	$norm = function ( $x ) use ( $q ) {
		$e = $q( $x );
		foreach ( array( 'https://www.animalwrites.in', 'https://animalwrites.in', 'http://animalwrites.in' ) as $from ) {
			$e = "REPLACE($e, '$from', 'https://staging.animalwrites.in')";
		}
		return $e;
	};
	$hash = 'MD5(CONCAT_WS(CHAR(31), ' . implode( ', ', array_map( $norm, $cols ) ) . '))';
	$c    = isset( $spec['c'] ) && $spec['c'] ? $q( $spec['c'] ) : 'NULL';
	$u    = isset( $spec['u'] ) && $spec['u'] ? $q( $spec['u'] ) : 'NULL';
	$fk   = isset( $spec['follows'] ) ? $q( $spec['follows'][1] ) : ( isset( $spec['postfk'] ) ? $q( $spec['postfk'] ) : 'NULL' );
	$sql  = 'SELECT ' . $q( $spec['pk'] ) . " AS k, $hash AS h, $c AS c, $u AS u, $fk AS f FROM " . $q( $t );
	$out  = array();
	if ( 'p' === $side ) {
		foreach ( awt_p( $sql ) as $r ) {
			$out[ $r['k'] ] = $r;
		}
	} else {
		foreach ( $GLOBALS['wpdb']->get_results( $sql, ARRAY_A ) as $r ) {
			$out[ $r['k'] ] = $r;
		}
	}
	return $out;
}

$plan    = array(); // rows for TSV and report.
$adds    = array(); // table => array of add PKs (for dependents).
$flags   = array(); // red flags (text).
$personal = array();
$unclass = array();

// Parents before dependents, so a dependent row can follow its parent's adds.
$all = array_values( $all );
usort( $all, function ( $x, $y ) use ( $M, $prefix ) {
	$dx = isset( $M[ substr( $x, strlen( $prefix ) ) ][2]['follows'] ) ? 1 : 0;
	$dy = isset( $M[ substr( $y, strlen( $prefix ) ) ][2]['follows'] ) ? 1 : 0;
	return $dx <=> $dy;
} );
foreach ( $all as $full ) {
	$t = substr( $full, strlen( $prefix ) );
	if ( 0 !== strpos( $full, $prefix ) ) {
		continue;
	}
	if ( in_array( $t, $core, true ) ) {
		continue;
	}
	if ( ! isset( $M[ $t ] ) ) {
		$unclass[] = $t;
		$flags[]   = "UNCLASSIFIED table $t (prod " . ( isset( $prod_has[ $full ] ) ? 'yes' : 'no' ) . ', staging ' . ( isset( $stg_has[ $full ] ) ? 'yes' : 'no' ) . '): classify before any sync';
		continue;
	}
	list( $cls, $group, $spec, $flag ) = $M[ $t ];
	$np = isset( $prod_has[ $full ] ) ? awt_count( 'p', $full ) : null;
	$ns = isset( $stg_has[ $full ] ) ? awt_count( 's', $full ) : null;
	$schema = 'same';
	$cp = isset( $prod_has[ $full ] ) ? awt_cols( 'p', $full ) : null;
	$cs = isset( $stg_has[ $full ] ) ? awt_cols( 's', $full ) : null;
	if ( null === $cp || null === $cs ) {
		$schema = null === $cp ? 'only on staging' : 'only on prod';
	} elseif ( $cp !== $cs ) {
		$schema = 'DIFFERS';
		$flags[] = "$full: columns differ (prod " . count( $cp ) . ', staging ' . count( $cs ) . ')';
	}
	$row = array( 'table' => $full, 'class' => $cls, 'group' => $group, 'prod' => $np, 'staging' => $ns, 'schema' => $schema, 'add' => 0, 'update' => 0, 'conflict' => 0, 'nodate' => 0, 'remap' => 0, 'skip' => 0, 'staging_only' => 0, 'unchanged' => 0, 'postfk' => 0, 'note' => $flag );
	if ( 'd' === $cls ) {
		$flags[] = "$full ($group): " . $flag . ' - OUTBOUND, staging must stay silent; not synced';
	}
	if ( 'c' === $cls ) {
		$flags[] = "$full ($group): " . $flag . ' - not synced';
	}
	if ( 'a' === $cls && null !== $spec ) {
		if ( 'same' !== $schema || null === $np || null === $ns ) {
			$flags[] = "$full: " . ( $schema ) . ' schema or missing side; no rows planned';
			$plan[] = $row;
			continue;
		}
		if ( 'personal' === $flag || false !== strpos( $flag, 'personal' ) ) {
			$personal[] = array( $full, $np, $ns );
		}
		$cols = $cp;
		$need = array( $spec['pk'] );
		foreach ( array( 'c', 'u' ) as $kk ) {
			if ( ! empty( $spec[ $kk ] ) ) {
				$need[] = $spec[ $kk ];
			}
		}
		if ( isset( $spec['follows'] ) ) {
			$need[] = $spec['follows'][1];
		}
		if ( ! empty( $spec['postfk'] ) ) {
			$need[] = $spec['postfk'];
		}
		$missing = array_diff( $need, $cp );
		if ( $missing ) {
			$flags[] = "$full: key column(s) not found (" . implode( ', ', $missing ) . '); no rows planned, check the spec';
			$plan[]  = $row;
			continue;
		}
		$P    = awt_rows( 'p', $full, $cols, $spec );
		$S    = awt_rows( 's', $full, $cols, $spec );
		$dep  = isset( $spec['follows'] ) ? $spec['follows'] : null;
		$pa   = $dep && isset( $adds[ 'wp_' . $dep[0] ] ) ? $adds[ 'wp_' . $dep[0] ] : array();
		$adds[ $full ] = array();
		$dates = ! empty( $spec['date'] );
		foreach ( $P as $k => $p ) {
			if ( ! isset( $S[ $k ] ) ) {
				if ( $dep ) {
					if ( isset( $pa[ (string) $p['f'] ] ) ) {
						$row['add']++;
						$adds[ $full ][ (string) $k ] = true;
						if ( $spec['postfk'] ?? null ) {
							// n/a for dependents
						}
					} else {
						$row['skip']++;
					}
				} elseif ( isset( $spec['c'] ) ) {
					if ( awt_after( $p['c'], $dates ) ) {
						$row['add']++;
						$adds[ $full ][ (string) $k ] = true;
					} else {
						$row['skip']++;
					}
				} else {
					$row['nodate']++; // Missing, no date column: owner decides.
				}
				continue;
			}
			$s = $S[ $k ];
			if ( $p['h'] === $s['h'] ) {
				$row['unchanged']++;
				continue;
			}
			if ( isset( $spec['c'] ) && awt_after( $p['c'], $dates ) && (string) $s['c'] !== (string) $p['c'] ) {
				$row['remap']++; // Prod row is new, staging's row with this ID is another one.
				continue;
			}
			if ( ! empty( $spec['u'] ) || isset( $spec['u'] ) ) {
				if ( ! awt_after( $p['u'], $dates ) ) {
					$row['skip']++; // Prod unchanged since clone: staging's edit stays.
					continue;
				}
				if ( awt_after( $s['u'], $dates ) ) {
					$row['conflict']++;
					continue;
				}
				$row['update']++;
				continue;
			}
			$row['conflict']++; // Differs and no change marker.
		}
		$row['staging_only'] = count( array_diff_key( $S, $P ) );
		if ( ! empty( $spec['postfk'] ) ) {
			foreach ( $P as $k => $p ) {
				if ( (int) $p['f'] > AWT_BOUNDARY && ( ! isset( $S[ $k ] ) || $p['h'] !== $S[ $k ]['h'] ) ) {
					$row['postfk']++;
				}
			}
			if ( $row['postfk'] ) {
				$flags[] = "$full: {$row['postfk']} rows point at a post ID created after the clone ({$spec['postfk']}): remap through the post ID map before apply";
			}
		}
	} elseif ( 'a' === $cls ) {
		$row['note'] .= ' (no sync spec)';
	}
	if ( 'a' === $cls && isset( $row['staging_only'] ) && $row['staging_only'] > 0 ) {
		// Staging-only rows are kept, never removed.
	}
	$plan[] = $row;
}

// ----------------------------------------------------------------- options
$never_exact = array( 'siteurl', 'home', 'active_plugins', 'cron', 'rewrite_rules', 'wp_user_roles', 'blog_public', 'admin_email', 'upload_path', 'upload_url_path', 'db_version', 'initial_db_version' );
$never_re    = '/(^_transient|^_site_transient|staging|guard|updraft|mailweb|smtp|mail_|_mail|cron|rewrite|user_roles|session|^fs_|^wpfc_cron|lock$)/i';
$secret_re   = '/(^|_)(api|keys?|tokens?|secrets?|password|passwd|pass|licen[cs]e|auth|oauth|smtp|dsn|client_id|webhooks?|private|salt|credentials?|connect|cloud)(_|$)/i';
// Operational state written by jobs, not settings: skipped for options (listed, not synced).
$state_re    = '/(_at$|_last|_log|_queue|ledger|usage|watchdog|heartbeat|backup|_runs?_|worker|cache|dispatch|error_count|_count$|_ov_|_quota|srv_|checklist|dismissed|summary|_built|hub_|press_logos|sitemap|crawl|clarity|psi|relay|seed|migrated|installed|seeded|_db$|_ai_|credits|notice|timestamp|rejected|pending|_gen|_dates?$|_hashes|_pushed|_phase|_v1_|_done|_rules?$|_on$|_show$|_icons?$|_ids?$|_sources?$|_runs$|_checks?$|_enabled$|_version$|_updated$|_request|_routes|_imports?|_fill|_store|_tool_|_intros|_counts?$|_kw|_db_|_rec_|_visitor|_backfill|_inspect|_geo_|_gdelt|_social|_press$|_publishers|_issuers|_status|_health|_result|_results|_failed|_attempts|_data$|_migrate|_joined|_renam|_taxonomy|_children|_seeds?$|_setting_|_dispatch_)/i';
$plugin_re   = '/^(aw_|kits_|rankweb|insightweb|sourceweb|directoryweb|planweb|fluentform|fc_|rank_math|wpil|litespeed|cwvpb|aica|simple_history|wpbdp|aw-)/i';

$op = awt_p( "SELECT option_name n, MD5(option_value) h FROM wp_options WHERE option_name NOT LIKE '\\_transient%' AND option_name NOT LIKE '\\_site\\_transient%'" );
$os = awt_s( "SELECT option_name n, MD5(option_value) h FROM {$GLOBALS['wpdb']->options} WHERE option_name NOT LIKE '\\_transient%' AND option_name NOT LIKE '\\_site\\_transient%'" );
$OP = array_column( $op, 'h', 'n' );
$OS = array_column( $os, 'h', 'n' );
$opt = array( 'same' => 0, 'only_prod' => array(), 'only_staging' => array(), 'differs' => array(), 'never' => 0, 'secret_prod_only' => array(), 'secret_differs' => array(), 'secret_staging_only' => array() );
$opt['state'] = array();
foreach ( array_unique( array_merge( array_keys( $OP ), array_keys( $OS ) ) ) as $n ) {
	$secret = preg_match( $secret_re, $n );
	$never  = in_array( $n, $never_exact, true ) || preg_match( $never_re, $n );
	$proposed = preg_match( $plugin_re, $n );
	if ( ! $secret && ! $never && $proposed && preg_match( $state_re, $n ) ) {
		$opt['state'][] = $n;
		continue;
	}
	if ( ! isset( $OS[ $n ] ) ) {
		if ( $secret ) {
			$opt['secret_prod_only'][] = $n;
		} elseif ( $never ) {
			$opt['never']++;
		} elseif ( $proposed ) {
			$opt['only_prod'][] = $n;
		}
		continue;
	}
	if ( ! isset( $OP[ $n ] ) ) {
		if ( $secret ) {
			$opt['secret_staging_only'][] = $n;
		} elseif ( ! $never && $proposed ) {
			$opt['only_staging'][] = $n;
		}
		continue;
	}
	if ( $OP[ $n ] === $OS[ $n ] ) {
		$opt['same']++;
		continue;
	}
	if ( $secret ) {
		$opt['secret_differs'][] = $n;
	} elseif ( $never ) {
		$opt['never']++;
	} elseif ( $proposed ) {
		$opt['differs'][] = $n;
	}
}
$flags[] = 'Options: ' . count( $opt['secret_prod_only'] ) . ' secret-looking keys only on prod, ' . count( $opt['secret_differs'] ) . ' differ, ' . count( $opt['secret_staging_only'] ) . ' only on staging: never synced, names listed separately (values never printed).';

// ----------------------------------------------------------------- write
$tsv = "table\tclass\tgroup\tprod_rows\tstaging_rows\tschema\tadd\tupdate\tconflict\tremap\tskip\tunchanged\tstaging_only\tpost_fk_remap\tnodate_missing\tnote\n";
foreach ( $plan as $r ) {
	$tsv .= implode( "\t", array( $r['table'], $r['class'], $r['group'], $r['prod'], $r['staging'], $r['schema'], $r['add'], $r['update'], $r['conflict'], $r['remap'], $r['skip'], $r['unchanged'], $r['staging_only'], $r['postfk'], $r['nodate'], $r['note'] ) ) . "\n";
}
file_put_contents( "$awt_out/tables-plan.tsv", $tsv );

$md   = array();
$md[] = '## Tables: classes, counts and red flags';
$md[] = '';
$md[] = 'Counts for class a only. conflict = both sides changed, or no change marker and the rows differ. "missing, no date" = prod row absent on staging in a table with no created date: never added automatically, owner decides. Class b, c and d are not synced.';
$md[] = '';
$md[] = '| table | class | group | prod rows | staging rows | schema | add | update | conflict | remap | skip | unchanged | staging only | post-FK remap | missing, no date | note |';
$md[] = '|---|---|---|---:|---:|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---|';
foreach ( $plan as $r ) {
	$md[] = sprintf( '| %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s |', $r['table'], $r['class'], $r['group'], $r['prod'] ?? '-', $r['staging'] ?? '-', $r['schema'], $r['class'] === 'a' ? $r['add'] : '', $r['class'] === 'a' ? $r['update'] : '', $r['class'] === 'a' ? $r['conflict'] : '', $r['class'] === 'a' ? $r['remap'] : '', $r['class'] === 'a' ? $r['skip'] : '', $r['class'] === 'a' ? $r['unchanged'] : '', $r['class'] === 'a' ? $r['staging_only'] : '', $r['class'] === 'a' ? $r['postfk'] : '', $r['class'] === 'a' ? $r['nodate'] : '', str_replace( '|', '/', $r['note'] ) );
}
$md[] = '';
$md[] = '## Red flags (tables)';
$md[] = '';
foreach ( $flags as $f ) {
	$md[] = "- $f";
}
$md[] = '';
$md[] = '## Personal data counts (prod / staging rows)';
$md[] = '';
foreach ( $personal as $p ) {
	$md[] = "- {$p[0]}: prod {$p[1]}, staging {$p[2]}";
}
$md[] = '';
$md[] = '## Options (wp_options, non-transient; names only, values never printed)';
$md[] = '';
$md[] = '- Identical on both: ' . $opt['same'] . '. Never synced by rule (siteurl, home, cron, rewrite, roles, mail and guard settings, transients, sessions, and similar): ' . $opt['never'] . '.';
$md[] = '- Proposed for sync, only on prod (add): ' . count( $opt['only_prod'] ) . ' — ' . implode( ', ', $opt['only_prod'] );
$md[] = '- Proposed for sync, only on staging (kept): ' . count( $opt['only_staging'] ) . ' — ' . implode( ', ', $opt['only_staging'] );
$md[] = '- Config candidates, differs (conflict: options have no change marker): ' . count( $opt['differs'] ) . ' — ' . implode( ', ', $opt['differs'] );
$md[] = '- Operational state (logs, queues, watchdogs, caches, counters, sync markers): NOT synced, listed for the owner: ' . count( $opt['state'] ) . ' names, ' . implode( ', ', array_slice( $opt['state'], 0, 60 ) ) . ( count( $opt['state'] ) > 60 ? ', ...' : '' );
$md[] = '';
$md[] = '## Secret-looking option names (NEVER synced; for the owner; values redacted)';
$md[] = '';
$md[] = '- Only on prod: ' . implode( ', ', $opt['secret_prod_only'] ?: array( 'none' ) );
$md[] = '- Differ between sites: ' . implode( ', ', $opt['secret_differs'] ?: array( 'none' ) );
$md[] = '- Only on staging: ' . implode( ', ', $opt['secret_staging_only'] ?: array( 'none' ) );
file_put_contents( "$awt_out/tables-report.md", implode( "\n", $md ) . "\n" );
WP_CLI::log( 'Tables: ' . count( $plan ) . ' planned, unclassified ' . count( $unclass ) . '. Report: ' . "$awt_out/tables-report.md" );
$GLOBALS['awt_src']->rollback();
