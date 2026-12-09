<?php
/**
 * READ-ONLY report, for the SCF plan. Runs SELECT only; changes nothing.
 *
 * 1. For each SCF directoryweb_* field and its aw_* twin: row counts on this site, rows that need copying into the aw_
 *    key before the directoryweb_ definition is retired (copy, never delete), and conflicts (both set and different).
 *    The third column says whether the DirectoryWeb plugin reads that aw_ key. true = plugin owns it (owner rule: the
 *    plugin wins). false = no plugin reader, so the owner decides.
 * 2. Taxonomy v2 #7 (empty content types) and #8 (staging test terms): term counts and post counts, by name.
 *
 * Run: wp eval-file duplicates-report.php
 *
 * @package kits-by-wugweb
 */

global $wpdb;

$pairs = array(
	array( 'directoryweb_address', 'aw_address', true ),
	array( 'directoryweb_adopt_url', 'aw_adopt_url', true ),
	array( 'directoryweb_aliases', 'aw_aliases', true ),
	array( 'directoryweb_animals', 'aw_animals', true ),
	array( 'directoryweb_area', 'aw_area', true ),
	array( 'directoryweb_areas_served', 'aw_areas_served', true ),
	array( 'directoryweb_detail_sources', 'aw_detail_sources', true ),
	array( 'directoryweb_email', 'aw_email', true ),
	array( 'directoryweb_facebook', 'aw_facebook', true ),
	array( 'directoryweb_founded', 'aw_founded', true ),
	array( 'directoryweb_g_category', 'aw_g_category', true ),
	array( 'directoryweb_g_profile', 'aw_g_profile', true ),
	array( 'directoryweb_g_rating', 'aw_g_rating', true ),
	array( 'directoryweb_g_reviews', 'aw_g_reviews', true ),
	array( 'directoryweb_gallery', 'aw_gallery', true ),
	array( 'directoryweb_head', 'aw_head', true ),
	array( 'directoryweb_ig_followers', 'aw_ig_followers', true ),
	array( 'directoryweb_ig_posts', 'aw_ig_posts', true ),
	array( 'directoryweb_instagram', 'aw_instagram', true ),
	array( 'directoryweb_languages', 'aw_languages', true ),
	array( 'directoryweb_last_post', 'aw_last_post', true ),
	array( 'directoryweb_lat', 'aw_lat', true ),
	array( 'directoryweb_linkedin', 'aw_linkedin', true ),
	array( 'directoryweb_lng', 'aw_lng', true ),
	array( 'directoryweb_maps_url', 'aw_maps_url', true ),
	array( 'directoryweb_needs_reverify', 'aw_needs_reverify', true ),
	array( 'directoryweb_ngobase_url', 'aw_ngobase_url', true ),
	array( 'directoryweb_opening_hours', 'aw_opening_hours', true ),
	array( 'directoryweb_phones', 'aw_phones', true ),
	array( 'directoryweb_place_id', 'aw_place_id', true ),
	array( 'directoryweb_reg_date', 'aw_reg_date', true ),
	array( 'directoryweb_reg_type', 'aw_reg_type', true ),
	array( 'directoryweb_rel_nofollow', 'aw_rel_nofollow', true ),
	array( 'directoryweb_services', 'aw_services', true ),
	array( 'directoryweb_services_on', 'aw_services_on', true ),
	array( 'directoryweb_services_source', 'aw_services_source', true ),
	array( 'directoryweb_source_date', 'aw_source_date', true ),
	array( 'directoryweb_source_name', 'aw_source_name', true ),
	array( 'directoryweb_source_url', 'aw_source_url', true ),
	array( 'directoryweb_upi', 'aw_upi', false ),
	array( 'directoryweb_verified', 'aw_verified', true ),
	array( 'directoryweb_verified_on', 'aw_verified_on', true ),
	array( 'directoryweb_website', 'aw_website', true ),
	array( 'directoryweb_wikidata', 'aw_wikidata', false ),
	array( 'directoryweb_x', 'aw_x', true ),
	array( 'directoryweb_youtube', 'aw_youtube', true ),
);

$t = $wpdb->postmeta;
echo "pair\tdirectoryweb rows\tnon-empty\taw rows\tnon-empty\tneeds copy\tboth set and different\tplugin owns\n";
foreach ( $pairs as $pair ) {
	list( $d, $a, $owned ) = $pair;
	$dn   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE meta_key=%s", $d ) );
	$dv   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE meta_key=%s AND meta_value<>''", $d ) );
	$an   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE meta_key=%s", $a ) );
	$av   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE meta_key=%s AND meta_value<>''", $a ) );
	$copy = (int) $wpdb->get_var( $wpdb->prepare(
		"SELECT COUNT(*) FROM $t d LEFT JOIN $t a ON a.post_id=d.post_id AND a.meta_key=%s WHERE d.meta_key=%s AND d.meta_value<>'' AND (a.meta_value IS NULL OR a.meta_value='')",
		$a,
		$d
	) );
	$diff = (int) $wpdb->get_var( $wpdb->prepare(
		"SELECT COUNT(*) FROM $t d JOIN $t a ON a.post_id=d.post_id AND a.meta_key=%s WHERE d.meta_key=%s AND d.meta_value<>'' AND a.meta_value<>'' AND d.meta_value<>a.meta_value",
		$a,
		$d
	) );
	echo "$d -> $a\t$dn\t$dv\t$an\t$av\t$copy\t$diff\t" . ( $owned ? 'yes' : 'no' ) . "\n";
}

// Taxonomy v2 #7 (empty content types) and #8 (staging test terms).
$checks = array(
	'kits_content_type' => array( 'Fellowship', 'Grant', 'Opportunity', 'Guidance', 'Event', 'Order', 'Internship', 'Profile', 'FAQ' ),
	'kits_media_group'  => array( 'Form', 'Page', 'Survey', 'Timeline' ),
);
foreach ( $checks as $tax => $names ) {
	echo "\n== $tax\n";
	if ( ! taxonomy_exists( $tax ) ) {
		echo "taxonomy not registered\n";
		continue;
	}
	foreach ( $names as $n ) {
		$term = get_term_by( 'name', $n, $tax );
		if ( ! $term ) {
			echo "$n: no term\n";
			continue;
		}
		echo "$n: term {$term->term_id}, slug {$term->slug}, count {$term->count}\n";
	}
	$all = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
	echo 'total terms in ' . $tax . ': ' . count( (array) $all ) . "\n";
}
echo "\nkits_media_type registered: " . ( taxonomy_exists( 'kits_media_type' ) ? 'yes' : 'no' ) . "\n";
