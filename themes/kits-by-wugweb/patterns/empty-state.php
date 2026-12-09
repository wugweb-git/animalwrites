<?php
/**
 * Title: Empty state: no results
 * Slug: kits-by-wugweb/empty-state
 * Categories: aw-sections
 * Block Types: core/query-no-results, core/group
 * Keywords: empty, no results, nothing found
 * Viewport Width: 800
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"480px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Nothing here yet', 'kits-by-wugweb' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"text-muted"} -->
<p class="has-text-align-center has-text-muted-color has-text-color"><?php esc_html_e( 'Try another search or browse the latest updates.', 'kits-by-wugweb' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search"} /--></div>
<!-- /wp:group -->
