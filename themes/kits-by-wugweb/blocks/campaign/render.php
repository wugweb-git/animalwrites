<?php
/**
 * Campaign section (animal-writes/campaign-*): the shared render for every Campaign block. It wraps the block's inner
 * blocks in the markup the campaign stylesheet already styles (aw-camp-slot, then aw-camp-section with its tone). The
 * block's className (aw-camp-open, aw-camp-closed, aw-camp-pre, aw-camp-if-*) stays on the section, where the
 * render_block filter in includes/campaign-tools.php reads it, so the open and closed states keep working.
 *
 * Needs only WordPress, so it runs without Kits Core.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aw_camp_slug = preg_replace( '#^animal-writes/campaign-#', '', (string) ( $block->name ?? '' ) );
$aw_camp_tone = $attributes['tone'] ?? 'white';
if ( ! in_array( $aw_camp_tone, array( 'white', 'grey', 'dark', 'tint', 'none' ), true ) ) {
	$aw_camp_tone = 'white';
}
$aw_camp_extra = trim( preg_replace( '/[^A-Za-z0-9_\- ]/', '', (string) ( $attributes['className'] ?? '' ) ) );
$aw_camp_id    = ! empty( $attributes['anchor'] ) ? ' id="' . esc_attr( $attributes['anchor'] ) . '"' : '';
$aw_camp_class = trim( 'aw-camp-section' . ( 'none' === $aw_camp_tone ? '' : ' aw-camp-' . $aw_camp_tone ) . ( '' !== $aw_camp_extra ? ' ' . $aw_camp_extra : '' ) );
?>
<div<?php echo $aw_camp_id; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_attr above ?> class="aw-camp-slot aw-camp-slot--<?php echo esc_attr( $aw_camp_slug ); ?>"><div class="<?php echo esc_attr( $aw_camp_class ); ?>" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- inner blocks, already rendered by WordPress ?></div></div>
