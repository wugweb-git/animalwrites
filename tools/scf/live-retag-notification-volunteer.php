<?php
/**
 * Live, separate step (owner, 1 Dec 2026): re-tag six items, then remove the Notification (1318) and Volunteer (1332)
 * terms. Run only after the owner has seen the list below, after merge, through tools/kits-ship.sh.
 *
 *   wp eval-file tools/scf/live-retag-notification-volunteer.php          (dry run: prints the plan)
 *   wp eval-file tools/scf/live-retag-notification-volunteer.php apply    (does it)
 *   wp eval-file tools/scf/live-retag-notification-volunteer.php undo     (puts the six items and the two terms back)
 *
 * Recorded 1 Dec 2026 from live (read only):
 *   item   type            title                                                      terms before
 *   24379  aw_legal        Central Government extends the term of the AWBI            Notification
 *   144    aw_legal        Renew AWBI recognition: final opportunity                  Notification
 *   145    aw_legal        AWBI warns against misuse of its name                      Notification
 *   167    aw_opportunity  Volunteer or intern with Blue Cross of India               Internship, Volunteer
 *   168    aw_opportunity  Honorary Animal Welfare Representative (AWBI)              Volunteer
 *   169    aw_opportunity  Volunteer orientation at Blue Cross of Hyderabad           Event, Volunteer
 * Parents: Legal = 1313, Opportunity = 1327. 24379, 144, 145 get Legal (they have no other type); 168 gets Opportunity;
 * 167 and 169 already have Internship / Event, so they only lose Volunteer. No other term is touched.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$mode  = isset( $args[0] ) ? $args[0] : 'dry';
$tax   = 'kits_content_type';
$plan  = array(
	24379 => array( 'before' => array( 1318 ), 'after' => array( 1313 ) ),
	144   => array( 'before' => array( 1318 ), 'after' => array( 1313 ) ),
	145   => array( 'before' => array( 1318 ), 'after' => array( 1313 ) ),
	167   => array( 'before' => array( 1329, 1332 ), 'after' => array( 1329 ) ),
	168   => array( 'before' => array( 1332 ), 'after' => array( 1327 ) ),
	169   => array( 'before' => array( 1333, 1332 ), 'after' => array( 1333 ) ),
);
$terms = array(
	1318 => array( 'name' => 'Notification', 'slug' => 'notification', 'parent' => 1313 ),
	1332 => array( 'name' => 'Volunteer', 'slug' => 'volunteer', 'parent' => 1327 ),
);
$map = array( 1318 => 1318, 1332 => 1332 );
if ( 'undo' === $mode ) {
	foreach ( $terms as $old => $t ) { // the terms come back first, with whatever ids they get
		$have = get_term_by( 'slug', $t['slug'], $tax );
		if ( ! $have ) {
			$made = wp_insert_term( $t['name'], $tax, array( 'slug' => $t['slug'], 'parent' => $t['parent'] ) );
			$have = is_wp_error( $made ) ? null : get_term( $made['term_id'], $tax );
		}
		$map[ $old ] = $have ? (int) $have->term_id : $old;
		echo 'term ' . $t['name'] . ' is ' . $map[ $old ] . "\n";
	}
}
foreach ( $plan as $id => $p ) {
	$have = wp_get_object_terms( $id, $tax, array( 'fields' => 'ids' ) );
	$to   = 'undo' === $mode ? array_map( fn( $x ) => isset( $map[ $x ] ) ? $map[ $x ] : $x, $p['before'] ) : $p['after'];
	echo "$id now " . implode( ',', $have ) . ' -> ' . implode( ',', $to ) . "\n";
	$expect = 'undo' === $mode ? $p['after'] : $p['before'];
	$same   = array_map( 'intval', 'undo' === $mode ? array_map( fn( $x ) => isset( $map[ $x ] ) ? $map[ $x ] : $x, $expect ) : $expect );
	$cur    = array_map( 'intval', $have );
	sort( $same );
	sort( $cur );
	if ( 'dry' !== $mode && $cur !== $same ) {
		echo "  SKIPPED $id: its terms changed since 1 Dec, not touched\n";
		continue;
	}
	if ( 'dry' !== $mode ) {
		wp_set_object_terms( $id, array_map( 'intval', $to ), $tax, false );
	}
}
if ( 'apply' === $mode ) {
	foreach ( array_keys( $terms ) as $t ) {
		global $wpdb;
		$left = get_term( $t, $tax );
		$used = $left && ! is_wp_error( $left ) ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = %d", $left->term_taxonomy_id ) ) : 1; // every status, not the published-only count
		if ( $left && ! is_wp_error( $left ) && 0 === $used ) {
			wp_delete_term( $t, $tax );
			echo "removed term $t\n";
		} else {
			echo "kept term $t (still in use)\n";
		}
	}
}
echo ( 'dry' === $mode ? 'Dry run only.' : 'Done.' ) . "\n";
