<?php
/**
 * Title: Campaigns row
 * Slug: animal-writes/campaigns-row
 * Categories: animal-writes
 * Description: The Home campaigns section (S4): the title Campaigns with All campaigns at the right, then a 12-column row: one large card (6 columns: picture, state chip, H3, two lines, the button and one text link) and two medium cards (3 columns each: picture, H3, one line, one text link). Each card is the Current campaign block with a campaign set; the words on the buttons and links are the campaign's hero words. Stacked under 768px.
 * Inserter: yes
 * Keywords: campaigns, cards, row, home
 * Viewport Width: 1280
 *
 * @package animal-writes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Campaigns"},"align":"full","className":"is-style-kits-section kit-section aw-camps","layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull is-style-kits-section kit-section aw-camps"><!-- wp:group {"className":"kit-sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group kit-sec-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Campaigns</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-ghost kit-btn--sm"} -->
<div class="wp-block-button is-style-kits-ghost kit-btn--sm"><a class="wp-block-button__link wp-element-button" href="/campaigns/">All campaigns</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aw-camps-grid","layout":{"type":"default"}} -->
<div class="wp-block-group aw-camps-grid"><!-- wp:animal-writes/current-campaign {"campaign":"animal-rights-india","size":"lg","level":3} /-->

<!-- wp:animal-writes/current-campaign {"campaign":"supreme-court-stray-dogs","size":"md","level":3} /-->

<!-- wp:animal-writes/current-campaign {"campaign":"rabies-awareness-india","size":"md","level":3} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
