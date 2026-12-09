<?php
/**
 * Campaign templates for the aw_campaign post type, registered as block templates (template type, not a taxonomy).
 *
 * - Campaign · Type 1 (protest and advocacy: lab rules, Supreme Court): the existing file templates/campaign-page.html,
 *   full width, the page's own H1. Its label comes from assets/site/theme.json (customTemplates), not from this file.
 * - Campaign · Type 2 (seasonal and awareness: Diwali, rabies): campaign/templates/type-2.html, a standard landing
 *   page in the theme's constrained width, the post title as its H1, the site's header, newsletter and footer parts.
 *
 * Both are restricted to aw_campaign. The titles start with "Campaign · " so the Site Editor lists them together.
 * Needs no Kits Core: the site folder's templates use core blocks and the theme's parts only.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Campaign · Type 2 on init (block templates must be registered there).
 */
function kits_site_register_campaign_templates() {
	if ( ! kits_site_on() || ! function_exists( 'register_block_template' ) ) {
		return;
	}
	$file = __DIR__ . '/templates/type-2.html';
	if ( ! is_readable( $file ) ) {
		return;
	}
	register_block_template(
		'kits-by-wugweb//campaign-type-2',
		array(
			'title'       => __( 'Campaign · Type 2', 'kits-by-wugweb' ),
			'description' => __( 'Standard landing page for seasonal and awareness campaigns (Diwali, rabies). Header, the page title and content, newsletter and footer.', 'kits-by-wugweb' ),
			'post_types'  => array( 'aw_campaign' ),
			'content'     => (string) file_get_contents( $file ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a template file in the theme, read at init
		)
	);
}
add_action( 'init', 'kits_site_register_campaign_templates', 10 );
