/*
 * Editor for the Campaign blocks (animal-writes/campaign-*). Plain JavaScript with no build step: each block is a
 * container of inner blocks, with a Background setting (white, grey, dark, tint or none) in the inspector. The list of
 * blocks comes from the server (window.awCampaignBlocks, set in inc/campaign-blocks.php).
 */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.blockEditor ) {
		return;
	}
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var tones = [
		{ label: __( 'White', 'kits-by-wugweb' ), value: 'white' },
		{ label: __( 'Grey', 'kits-by-wugweb' ), value: 'grey' },
		{ label: __( 'Dark', 'kits-by-wugweb' ), value: 'dark' },
		{ label: __( 'Tint', 'kits-by-wugweb' ), value: 'tint' },
		{ label: __( 'None', 'kits-by-wugweb' ), value: 'none' }
	];

	( window.awCampaignBlocks || [] ).forEach( function ( block ) {
		wp.blocks.registerBlockType( block.name, {
			edit: function ( props ) {
				var tone = props.attributes.tone || 'white';
				var blockProps = useBlockProps( { className: 'aw-camp-slot aw-camp-slot--' + block.slug } );
				return el(
					Fragment,
					null,
					el(
						InspectorControls,
						null,
						el(
							PanelBody,
							{ title: __( 'Section', 'kits-by-wugweb' ), initialOpen: true },
							el( SelectControl, {
								label: __( 'Background', 'kits-by-wugweb' ),
								value: tone,
								options: tones,
								onChange: function ( value ) {
									props.setAttributes( { tone: value } );
								}
							} )
						)
					),
					el(
						'div',
						blockProps,
						el(
							'div',
							{ className: 'aw-camp-section aw-camp-' + tone },
							el( InnerBlocks, null )
						)
					)
				);
			},
			save: function () {
				return el( InnerBlocks.Content, null ); // the inner content is stored in the post; render.php prints it
			}
		} );
	} );
} )( window.wp );
