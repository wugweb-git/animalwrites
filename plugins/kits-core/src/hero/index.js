/**
 * Kits Hero (kits/hero): a container whose look is block supports (blocks/hero/block.json), plus two optional layers
 * for a photo hero: a picture picked from the Media Library (its alt text is copied from the library when picked) and an overlay
 * (a theme colour at an opacity) that keeps the heading readable. With neither set the saved markup is exactly the
 * old one, so heroes already in content stay valid. Built by wp-scripts to build/hero/.
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	useSettings,
} from '@wordpress/block-editor';
import {
	PanelBody,
	Button,
	FocalPointPicker,
	RangeControl,
	ColorPalette,
	TextareaControl,
	Notice,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const TEMPLATE = [
	[
		'core/heading',
		{ level: 1, placeholder: __( 'Page heading', 'kits-core' ) },
	],
	[
		'core/paragraph',
		{
			fontSize: 'large',
			placeholder: __(
				'One line that says what the page is for.',
				'kits-core'
			),
		},
	],
	[ 'core/buttons' ],
];

/** The picture and overlay layers, the same markup in the editor and on the page. */
function Layers( { attributes } ) {
	const {
		mediaId,
		mediaUrl,
		mediaAlt,
		focalPoint,
		overlayColor,
		overlayOpacity,
	} = attributes;
	const layers = [];
	if ( mediaUrl ) {
		const pos = focalPoint
			? `${ Math.round( focalPoint.x * 100 ) }% ${ Math.round(
					focalPoint.y * 100
			  ) }%`
			: undefined;
		layers.push(
			<img
				key="media"
				className={ `kit-hero__media${
					mediaId ? ` wp-image-${ mediaId }` : ''
				}` }
				src={ mediaUrl }
				alt={ mediaAlt || '' }
				fetchPriority="high"
				decoding="async"
				style={ pos ? { objectPosition: pos } : undefined }
			/>
		);
	}
	if ( overlayOpacity > 0 ) {
		layers.push(
			<span
				key="overlay"
				className="kit-hero__overlay"
				aria-hidden="true"
				style={ {
					backgroundColor: overlayColor
						? `var(--wp--preset--color--${ overlayColor })`
						: undefined,
					opacity: overlayOpacity / 100,
				} }
			/>
		);
	}
	return layers;
}

function withLayerClasses( props, attributes ) {
	const classes = [ props.className ];
	if ( attributes.mediaUrl ) {
		classes.push( 'has-hero-media' );
	}
	if ( attributes.overlayOpacity > 0 ) {
		classes.push( 'has-hero-overlay' );
	}
	return { ...props, className: classes.filter( Boolean ).join( ' ' ) };
}

registerBlockType( 'kits/hero', {
	edit: function Edit( { attributes, setAttributes } ) {
		const { mediaId, mediaUrl, mediaAlt, focalPoint, overlayColor } =
			attributes;
		const [ palette ] = useSettings( 'color.palette.theme' );
		const { children, ...rest } = useInnerBlocksProps(
			withLayerClasses( useBlockProps(), attributes ),
			{ template: TEMPLATE }
		);
		return (
			<>
				<InspectorControls>
					<PanelBody
						title={ __( 'Picture', 'kits-core' ) }
						initialOpen={ !! mediaUrl }
					>
						<MediaUploadCheck>
							<MediaUpload
								allowedTypes={ [ 'image' ] }
								value={ mediaId }
								onSelect={ ( media ) =>
									setAttributes( {
										mediaId: media.id,
										mediaUrl:
											media.sizes?.full?.url || media.url,
										mediaAlt: media.alt || '',
										focalPoint: undefined,
									} )
								}
								render={ ( { open } ) => (
									<Button
										variant="secondary"
										onClick={ open }
									>
										{ mediaUrl
											? __( 'Replace picture', 'kits-core' )
											: __(
													'Choose from Media Library',
													'kits-core'
											  ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ mediaUrl && (
							<>
								<Button
									variant="link"
									isDestructive
									onClick={ () =>
										setAttributes( {
											mediaId: undefined,
											mediaUrl: undefined,
											mediaAlt: undefined,
											focalPoint: undefined,
										} )
									}
								>
									{ __( 'Remove picture', 'kits-core' ) }
								</Button>
								{ ! mediaAlt && (
									<Notice status="warning" isDismissible={ false }>
										{ __(
											'This picture has no alt text. Add it in the Media Library, or here; an empty alt marks it as decorative.',
											'kits-core'
										) }
									</Notice>
								) }
								<TextareaControl
									label={ __( 'Alt text', 'kits-core' ) }
									help={ __(
										'Copied from the Media Library when you pick the picture; later changes there are not picked up. Leave empty only for a purely decorative picture.',
										'kits-core'
									) }
									value={ mediaAlt || '' }
									onChange={ ( v ) =>
										setAttributes( { mediaAlt: v } )
									}
								/>
								<FocalPointPicker
									url={ mediaUrl }
									value={ focalPoint }
									onChange={ ( v ) =>
										setAttributes( { focalPoint: v } )
									}
								/>
							</>
						) }
					</PanelBody>
					<PanelBody
						title={ __( 'Overlay', 'kits-core' ) }
						initialOpen={ false }
					>
						<ColorPalette
							colors={ palette || [] }
							value={
								palette?.find( ( c ) => c.slug === overlayColor )
									?.color
							}
							onChange={ ( color ) =>
								setAttributes( {
									overlayColor: palette?.find(
										( c ) => c.color === color
									)?.slug,
									overlayOpacity:
										color && ! attributes.overlayOpacity
											? 50
											: attributes.overlayOpacity,
								} )
							}
							clearable
							disableCustomColors
						/>
						<RangeControl
							label={ __( 'Opacity', 'kits-core' ) }
							value={ attributes.overlayOpacity }
							onChange={ ( v ) =>
								setAttributes( { overlayOpacity: v ?? 0 } )
							}
							min={ 0 }
							max={ 100 }
						/>
					</PanelBody>
				</InspectorControls>
				<section { ...rest }>
					<Layers attributes={ attributes } />
					{ children }
				</section>
			</>
		);
	},
	save: ( { attributes } ) => {
		const { children, ...rest } = useInnerBlocksProps.save(
			withLayerClasses( useBlockProps.save(), attributes )
		);
		return (
			<section { ...rest }>
				<Layers attributes={ attributes } />
				{ children }
			</section>
		);
	},
} );
