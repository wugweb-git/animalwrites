<?php
/**
 * Title: Take part cards
 * Slug: animal-writes/take-part-cards
 * Categories: animal-writes
 * Description: The three Take part cards (core Cover, kit-photo-card): Volunteer, Run an organisation? and Get updates, each with its own H2, one line and one Brand button. Three across from 768, one under the other on phones and in the sidebar. Used by the Take part band (Home, campaign pages) and by the sidebar.
 * Inserter: no
 * Keywords: volunteer, claim, updates, cards
 * Viewport Width: 1280
 *
 * @package animal-writes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"metadata":{"name":"Take part"},"className":"kit-actions aw-take-part","layout":{"type":"default"}} -->
<div class="wp-block-group kit-actions aw-take-part"><!-- wp:pattern {"slug":"animal-writes/take-part-covers"} /-->

<!-- wp:cover {"dimRatio":100,"overlayColor":"secondary","isUserOverlayColor":true,"contentPosition":"bottom left","isDark":true,"className":"kit-photo-card kit-action-card aw-take-part-card aw-take-part-card--news","layout":{"type":"default"}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left kit-photo-card kit-action-card aw-take-part-card aw-take-part-card--news"><span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading -->
<h2 class="wp-block-heading">Get updates</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>News, important developments and practical guides — no spam.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-brand"} -->
<div class="wp-block-button is-style-kits-brand"><a class="wp-block-button__link wp-element-button" href="#newsletter">Subscribe</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
</div>
<!-- /wp:group -->
