<?php
/**
 * Title: Home hero (default)
 * Slug: animal-writes/home-hero-default
 * Categories: animal-writes, animal-writes-banners
 * Description: The Home default hero (S1): the street dog photograph on an ink overlay, the H1 Help for India\u2019s animals, in one place., the line with the live count of vets, shelters and rescue groups and states, a strip of two tel: links (Emergency 112, Animal helpline 1962, Mobile vet units) and the ribbon: the featured campaign in one line with its state dot. The words {{count}}, {{states}} and the ribbon are filled in by the Home hero block (animal-writes/home-hero); a campaign Active with a live deadline replaces the whole hero with its band. The Hero pattern (animal-writes/hero) is kept and is no longer the Home default.
 * Inserter: yes
 *
 * @package animal-writes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:cover {"url":"/wp-content/uploads/2026/10/aw-category-street-dog.jpg","id":8747,"alt":"A street dog lying on patterned paving","dimRatio":60,"overlayColor":"foreground","isUserOverlayColor":true,"focalPoint":{"x":0.35,"y":0.5},"minHeight":560,"contentPosition":"top left","isDark":true,"className":"kit-hero","metadata":{"name":"S1 Hero"},"align":"full","style":{"spacing":{"padding":{"right":"var(--wp--style--root--padding-right)","left":"var(--wp--style--root--padding-left)"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-top-left kit-hero" style="padding-right:var(--wp--style--root--padding-right);padding-left:var(--wp--style--root--padding-left);min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-foreground-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-8747" alt="A street dog lying on patterned paving" src="/wp-content/uploads/2026/10/aw-category-street-dog.jpg" style="object-position:35% 50%" data-object-fit="cover" data-object-position="35% 50%"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"className":"kit-hero-title"} -->
<h1 class="wp-block-heading kit-hero-title">Help for India’s animals, in one place.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">{{count}} vets, shelters and rescue groups across {{states}} states, and the law in plain words.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Helpline strip"},"className":"aw-hero-strip","layout":{"type":"default"}} -->
<div class="wp-block-group aw-hero-strip"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-kits-secondary"} -->
<div class="wp-block-button is-style-kits-secondary"><a class="wp-block-button__link wp-element-button" href="tel:112" aria-label="Call 112, emergency">Emergency · 112</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-kits-secondary"} -->
<div class="wp-block-button is-style-kits-secondary"><a class="wp-block-button__link wp-element-button" href="tel:1962" aria-label="Call 1962, animal helpline and mobile vet units">Animal helpline · 1962</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-kits-secondary"} -->
<div class="wp-block-button is-style-kits-secondary"><a class="wp-block-button__link wp-element-button" href="/resources/1962-helpline-mobile-veterinary-units/">Mobile vet units</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"aw-hero-ribbon-row"} -->
<p class="aw-hero-ribbon-row">{{ribbon}}</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
