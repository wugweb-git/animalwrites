<?php
/**
 * Title: Volunteer banner
 * Slug: animal-writes/volunteer-banner
 * Categories: animal-writes, system, animal-writes-banners
 * Description: "Help animals near you": photo, one line and a button to the Volunteer page (the form lives there, 12 Oct 2026). Use once per page (Home, About, Campaigns, Opportunities, Contact).
 * Keywords: volunteer, banner, sign up
 * Inserter: yes
 * Viewport Width: 1280
 *
 * @package animal-writes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","className":"aw-vol-banner","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide aw-vol-banner"><!-- wp:image {"id":14273,"width":"800px","height":"600px","sizeSlug":"full","linkDestination":"none","className":"aw-vol-banner-photo"} -->
<figure class="wp-block-image size-full is-resized aw-vol-banner-photo"><img src="/wp-content/uploads/2026/10/street-dog-road-kasaragod-unsplash.avif" alt="A street dog crossing a road in Kasaragod, Kerala" class="wp-image-14273" width="800" height="600" loading="lazy"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"aw-vol-banner-body","layout":{"type":"default"}} -->
<div class="wp-block-group aw-vol-banner-body"><!-- wp:heading {"className":"aw-vol-banner-title"} -->
<h2 class="wp-block-heading aw-vol-banner-title">Help animals near you</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Join volunteers across India who rescue, feed and speak up for animals. Pick what you can do; we'll connect you.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/volunteer/">Register as a volunteer</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
