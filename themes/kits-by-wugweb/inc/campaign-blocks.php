<?php
/**
 * Campaign blocks: the sections of a campaign page as named, registered block types ("Campaign · Hero", "Campaign ·
 * Next steps" and so on), in the Campaign inserter category. Each is a dynamic block (blocks/campaign/<slug>/block.json,
 * rendered by blocks/campaign/render.php) with inner blocks, so no build step is needed. Each one shows in Site Editor
 * → Styles → Blocks, where its variations, states and breakpoints can be mapped.
 *
 * Needs only WordPress: no Kits Core function is called, so these register with or without Kits Core.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The campaign section slugs (blocks/campaign/<slug>/), in page order. */
function kits_campaign_block_slugs(): array {
	return array( 'hero', 'next-steps', 'context', 'why-it-matters', 'pain-scale', 'compare', 'how-to-help', 'people', 'news', 'library', 'faq', 'partners', 'share', 'story', 'home-hero', 'case-card' );
}

/**
 * The inserter category: "Campaign" (slug aw-campaign).
 *
 * @param array $categories Block categories.
 * @return array
 */
function kits_campaign_block_category( array $categories ): array {
	foreach ( $categories as $category ) {
		if ( 'aw-campaign' === ( $category['slug'] ?? '' ) ) {
			return $categories;
		}
	}
	array_unshift(
		$categories,
		array(
			'slug'  => 'aw-campaign',
			'title' => __( 'Campaign', 'kits-by-wugweb' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'kits_campaign_block_category' );

/** Registers the shared editor script and every Campaign block. */
function kits_campaign_blocks_register() {
	$dir    = get_template_directory() . '/blocks/campaign';
	$editor = 'kits-campaign-blocks-editor';
	$list   = array();
	$slugs  = kits_campaign_block_slugs();
	foreach ( $slugs as $slug ) {
		$list[] = array(
			'slug' => $slug,
			'name' => 'animal-writes/campaign-' . $slug,
		);
	}
	wp_register_script( $editor, get_template_directory_uri() . '/blocks/campaign/campaign-edit.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ), (string) filemtime( $dir . '/campaign-edit.js' ), true );
	wp_add_inline_script( $editor, 'window.awCampaignBlocks = ' . wp_json_encode( $list ) . ';', 'before' );
	foreach ( $slugs as $slug ) {
		if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'animal-writes/campaign-' . $slug ) && file_exists( $dir . '/' . $slug . '/block.json' ) ) {
			register_block_type_from_metadata( $dir . '/' . $slug );
		}
	}
}
add_action( 'init', 'kits_campaign_blocks_register' );
