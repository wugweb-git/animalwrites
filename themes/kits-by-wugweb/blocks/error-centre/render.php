<?php
/**
 * Error page centre (animal-writes/error-centre): the code, heading, line, search box and section links. The markup and
 * classes match the Kits error page (kit-error-*), so the existing error page styles apply. It calls no Kits Core function.
 *
 * @package kits-by-wugweb
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kits_err_code    = preg_replace( '/[^0-9]/', '', (string) ( $attributes['code'] ?? '404' ) );
$kits_err_heading = (string) ( $attributes['heading'] ?? '' );
$kits_err_lead    = (string) ( $attributes['lead'] ?? '' );
$kits_err_search  = ! empty( $attributes['showSearch'] );
$kits_err_id      = 'kit-err-q-' . wp_unique_id();
$kits_err_links   = array(
	'/'         => 'Home',
	'/help/'    => 'Help near you',
	'/library/' => 'Library',
	'/contact/' => 'Contact us',
);
?>
<div class="wp-block-animal-writes-error-centre kit-error-centre"<?php echo ! empty( $attributes['anchor'] ) ? ' id="' . esc_attr( $attributes['anchor'] ) . '"' : ''; ?>>
	<p class="kit-error-code"><?php echo esc_html( $kits_err_code ); ?></p>
	<h1 class="wp-block-heading"><?php echo esc_html( $kits_err_heading ); ?></h1>
	<?php if ( '' !== $kits_err_lead ) : ?>
		<p class="kit-error-lead"><?php echo esc_html( $kits_err_lead ); ?></p>
	<?php endif; ?>
	<?php if ( $kits_err_search ) : ?>
		<form class="kit-error-search" action="<?php echo esc_url( home_url( '/search/' ) ); ?>" method="get" role="search">
			<label class="screen-reader-text" for="<?php echo esc_attr( $kits_err_id ); ?>">Search</label>
			<span class="kit-error-field"><input id="<?php echo esc_attr( $kits_err_id ); ?>" type="search" name="q" value="" placeholder="Search" autocomplete="off"></span>
			<button type="submit" class="kit-btn kit-btn--brand kit-btn--label">Search</button>
		</form>
	<?php endif; ?>
	<nav class="kit-error-links" aria-label="Sections">
		<ul>
			<?php foreach ( $kits_err_links as $kits_err_href => $kits_err_label ) : ?>
				<li><a href="<?php echo esc_url( home_url( $kits_err_href ) ); ?>"><?php echo esc_html( $kits_err_label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
