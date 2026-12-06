<?php
/**
 * Title: Campaigns row
 * Slug: animal-writes/campaigns-row
 * Categories: animal-writes
 * Description: The Home campaigns section (S4): the title Campaigns with All campaigns at the right, then a 12-column row: one large card (the left 6 columns, across both rows: picture, H3, two lines, one button) and two medium cards (stacked in the right 6 columns: picture, H3, one line, one text link). Each card is the Current campaign block in a slot: featured (the Active campaign the editor features), next-1 and next-2 (the next two Active campaigns by recency); the words on the button and links are the campaign's hero words. Stacked until the row is 900px wide.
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
<!-- wp:group {"tagName":"section","metadata":{"name":"S4 Campaigns"},"align":"full","className":"is-style-kits-section kit-section aw-camps","layout":{"type":"constrained","contentSize":"1200px"}} -->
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
<div class="wp-block-group aw-camps-grid"><!-- wp:animal-writes/current-campaign {"campaign":"featured","size":"lg","level":3} /-->

<!-- wp:animal-writes/current-campaign {"campaign":"next-1","size":"md","level":3} /-->

<!-- wp:animal-writes/current-campaign {"campaign":"next-2","size":"md","level":3} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
