<?php
/**
 * Shortcode render check (local; not wired into smoke.sh). Renders every shortcode the animal-writes-site plugin registers,
 * in three post contexts (a campaign, a news item, a page), and prints "tag <TAB> context <TAB> bytes <TAB> md5".
 * Use it to prove a move changed nothing: write the output with the plugin inactive and active, against the tree before
 * the move, and compare. Set AW_RENDER_OUT to a directory to also keep each rendered fragment as a file.
 *
 *   wp eval-file tools/ci/aw-shortcode-render.php
 *
 * @package animal-writes-site
 */

// Renders every shortcode in a few post contexts; writes one file per case into $_ENV['AW_RENDER_OUT'] and prints a table.
$out = getenv('AW_RENDER_OUT'); if (!$out) { $out = sys_get_temp_dir().'/aw-render'; }
if (!is_dir($out)) mkdir($out, 0775, true);
$cases = [
 'aw_countdown' => ' date="2031-01-01" label="Closes" past_label="Closed"',
 'aw_campaign_metric' => ' key="signatures"', 'aw_campaign_impact' => '', 'aw_campaign_outcome' => '',
 'aw_rule_chip' => '', 'aw_letter_tool' => '', 'aw_campaign_count' => '', 'aw_campaign_partners' => '',
 'aw_camp_status' => '', 'aw_sticky_cta' => '', 'aw_campaign_band' => ' title="Test"',
 'aw_helpers' => '', 'aw_section_head' => '', 'aw_find_help' => '', 'aw_related' => '', 'aw_copy_needed' => '',
 'aw_categories_index' => '', 'aw_contact_form' => '', 'aw_categories_list' => '', 'aw_search' => '',
 'aw_category_hub' => '', 'aw_elsewhere' => '',
];
$ctx = [];
$ids = [
 'campaign' => get_posts(['post_type'=>'aw_campaign','numberposts'=>1,'post_status'=>'publish','fields'=>'ids']),
 'news' => get_posts(['post_type'=>'aw_news','numberposts'=>1,'post_status'=>'publish','fields'=>'ids']),
 'page' => get_posts(['post_type'=>'page','numberposts'=>1,'post_status'=>'publish','fields'=>'ids']),
];
foreach ($ids as $k=>$v) { $ctx[$k] = $v ? (int) $v[0] : 0; }
ksort($cases);
foreach ($cases as $tag=>$atts) {
  foreach ($ctx as $name=>$id) {
    $GLOBALS['post'] = $id ? get_post($id) : null;
    if ($GLOBALS['post']) setup_postdata($GLOBALS['post']);
    ob_start();
    $html = do_shortcode('['.$tag.$atts.']');
    $noise = ob_get_clean();
    $html = preg_replace('/\s+/', ' ', (string) $html);
    file_put_contents($out.'/'.$tag.'-'.$name.'.html', $html);
    echo $tag, "\t", $name, "\t", strlen($html), "\t", md5($html), "\n";
    wp_reset_postdata();
  }
}
