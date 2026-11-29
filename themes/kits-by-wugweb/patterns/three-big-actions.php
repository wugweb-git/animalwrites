<?php
/**
 * Title: Three big actions
 * Slug: kits-by-wugweb/three-big-actions
 * Categories: kits-components
 * Block Types: core/group
 * Description: A dark band with a section head (kit-sec-head, as on every section) and three large, linked actions; the first is filled with the accent colour.
 * Keywords: actions, links, dark band
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","className":"kit-ed-help","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull kit-ed-help"><!-- wp:group {"className":"kit-sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group kit-sec-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"kit-ed-help-title"} -->
<h2 class="wp-block-heading kit-ed-help-title"><?php esc_html_e( '[Section heading]', 'kits-by-wugweb' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"kit-ed-acts","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-columns kit-ed-acts"><!-- wp:column {"className":"kit-ed-act is-style-kits-card"} -->
<div class="wp-block-column kit-ed-act is-style-kits-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><strong><?php esc_html_e( '[Action one]', 'kits-by-wugweb' ); ?></strong></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[One line about action one]', 'kits-by-wugweb' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-brand"} -->
<div class="wp-block-button is-style-kits-brand"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Learn more', 'kits-by-wugweb' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"kit-ed-act is-style-kits-card"} -->
<div class="wp-block-column kit-ed-act is-style-kits-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><strong><?php esc_html_e( '[Action two]', 'kits-by-wugweb' ); ?></strong></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[One line about action two]', 'kits-by-wugweb' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-ghost"} -->
<div class="wp-block-button is-style-kits-ghost"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Learn more', 'kits-by-wugweb' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"kit-ed-act is-style-kits-card"} -->
<div class="wp-block-column kit-ed-act is-style-kits-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><strong><?php esc_html_e( '[Action three]', 'kits-by-wugweb' ); ?></strong></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[One line about action three]', 'kits-by-wugweb' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-ghost"} -->
<div class="wp-block-button is-style-kits-ghost"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Learn more', 'kits-by-wugweb' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
