<?php
/**
 * Title: Latest
 * Slug: animal-writes/latest
 * Categories: animal-writes
 * Description: The Home Latest section (S6), in place of the three separate News, Guides and Library grids: the title Latest, then three equal columns, each a heading, three small stacked cards (thumbnail, title, date; no excerpt) and a foot link: News (the 3 latest news items, All news), Guides (the 3 latest guides, All guides) and The law, in plain words (the 3 latest Library items, All law). Three columns from 1200px, two from 768px, one below, in that order. The thumbnail\'s alt text is the post title when the Media Library has none (home.php).
 * Inserter: yes
 * Keywords: latest, news, guides, law, home
 * Viewport Width: 1280
 *
 * @package animal-writes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"S6 Latest"},"align":"full","className":"is-style-kits-section kit-section aw-ed-latest","layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull is-style-kits-section kit-section aw-ed-latest"><!-- wp:group {"className":"kit-sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group kit-sec-head"><!-- wp:heading -->
<h2 class="wp-block-heading">Latest</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aw-latest-grid","layout":{"type":"default"}} -->
<div class="wp-block-group aw-latest-grid"><!-- wp:group {"metadata":{"name":"News"},"className":"aw-latest-col","layout":{"type":"default"}} -->
<div class="wp-block-group aw-latest-col"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">News</h3>
<!-- /wp:heading -->

<!-- wp:query {"queryId":41,"query":{"perPage":3,"pages":0,"offset":0,"postType":"aw_news","order":"desc","orderBy":"date","inherit":false},"className":"aw-hub-list","layout":{"type":"default"}} -->
<div class="wp-block-query aw-hub-list"><!-- wp:post-template {"className":"aw-latest-list","layout":{"type":"default"}} -->
<!-- wp:group {"tagName":"article","className":"kit-card kit-card--stacked-sm","layout":{"type":"default"}} -->
<article class="wp-block-group kit-card kit-card--stacked-sm"><!-- wp:post-featured-image {"isLink":true,"className":"kit-card-media"} /-->

<!-- wp:group {"className":"kit-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group kit-card-body"><!-- wp:animal-writes/read-meta /-->

<!-- wp:animal-writes/badges {"state":"stacked-sm"} /-->

<!-- wp:post-title {"level":4,"isLink":true,"className":"kit-card-title"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"aw-latest-foot"} -->
<p class="aw-latest-foot"><a href="/news/">All news</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Guides"},"className":"aw-latest-col","layout":{"type":"default"}} -->
<div class="wp-block-group aw-latest-col"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Guides</h3>
<!-- /wp:heading -->

<!-- wp:query {"queryId":44,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","taxQuery":{"post_tag":[1042]},"order":"desc","orderBy":"date","inherit":false},"className":"aw-hub-list","layout":{"type":"default"}} -->
<div class="wp-block-query aw-hub-list"><!-- wp:post-template {"className":"aw-latest-list","layout":{"type":"default"}} -->
<!-- wp:group {"tagName":"article","className":"kit-card kit-card--stacked-sm","layout":{"type":"default"}} -->
<article class="wp-block-group kit-card kit-card--stacked-sm"><!-- wp:post-featured-image {"isLink":true,"className":"kit-card-media"} /-->

<!-- wp:group {"className":"kit-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group kit-card-body"><!-- wp:animal-writes/read-meta /-->

<!-- wp:animal-writes/badges {"state":"stacked-sm"} /-->

<!-- wp:post-title {"level":4,"isLink":true,"className":"kit-card-title"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"aw-latest-foot"} -->
<p class="aw-latest-foot"><a href="/resources/?tag=guide">All guides</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"The law, in plain words"},"className":"aw-latest-col","layout":{"type":"default"}} -->
<div class="wp-block-group aw-latest-col"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The law, in plain words</h3>
<!-- /wp:heading -->

<!-- wp:query {"queryId":43,"query":{"perPage":3,"pages":0,"offset":0,"postType":"aw_legal","order":"desc","orderBy":"date","inherit":false},"className":"aw-hub-list","layout":{"type":"default"}} -->
<div class="wp-block-query aw-hub-list"><!-- wp:post-template {"className":"aw-latest-list","layout":{"type":"default"}} -->
<!-- wp:group {"tagName":"article","className":"kit-card kit-card--stacked-sm","layout":{"type":"default"}} -->
<article class="wp-block-group kit-card kit-card--stacked-sm"><!-- wp:post-featured-image {"isLink":true,"className":"kit-card-media"} /-->

<!-- wp:group {"className":"kit-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group kit-card-body"><!-- wp:animal-writes/read-meta /-->

<!-- wp:animal-writes/badges {"state":"stacked-sm"} /-->

<!-- wp:post-title {"level":4,"isLink":true,"className":"kit-card-title"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"aw-latest-foot"} -->
<p class="aw-latest-foot"><a href="/library/">All law</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
