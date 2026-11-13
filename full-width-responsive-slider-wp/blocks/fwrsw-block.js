( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var be = wp.blockEditor;
	var c = wp.components;

	var icon = el(
		'svg',
		{ viewBox: '0 0 24 24', xmlns: 'http://www.w3.org/2000/svg' },
		el( 'path', { d: 'M3 6h18v12H3V6Zm2 2v8h14V8H5Zm2 9.5h10v1.5H7v-1.5Z' } ),
		el( 'path', { d: 'M5 14l3.5-3.5 2.5 2.5 2-2 3 3V16H5v-2Z' } )
	);

	function data() {
		return window.fwrswBlockData || { count: 0, thumbs: [] };
	}

	function badge( text, mod ) {
		return el( 'span', { className: 'fwrsw-bcard__badge' + ( mod ? ' is-' + mod : '' ) }, text );
	}

	function Card( props ) {
		var d = data();
		var blockProps = be.useBlockProps( { className: 'fwrsw-bcard-wrap' } );
		var empty = ! d.count;

		var badges = [
			badge(
				sprintf(
					/* translators: %d: number of images */
					wp.i18n._n( '%d image', '%d images', d.count, 'full-width-responsive-slider-wp' ),
					d.count
				)
			),
			badge( d.engine === 'modern' ? __( 'Modern engine', 'full-width-responsive-slider-wp' ) : __( 'Legacy engine', 'full-width-responsive-slider-wp' ), d.engine ),
			badge( d.effect === 'fade' ? __( 'Fade', 'full-width-responsive-slider-wp' ) : __( 'Slide', 'full-width-responsive-slider-wp' ) ),
			badge( sprintf( /* translators: %d: height in px */ __( '%dpx tall', 'full-width-responsive-slider-wp' ), d.height ) ),
			badge(
				d.autoplay
					? sprintf( /* translators: %s: seconds */ __( 'Autoplay %ss', 'full-width-responsive-slider-wp' ), ( d.interval / 1000 ).toString() )
					: __( 'Autoplay off', 'full-width-responsive-slider-wp' )
			),
		];

		return el(
			wp.element.Fragment,
			null,
			el(
				be.InspectorControls,
				null,
				el(
					c.PanelBody,
					{ title: __( 'Slider', 'full-width-responsive-slider-wp' ), initialOpen: true },
					el( c.ToggleControl, {
						label: __( 'Slider is below the fold', 'full-width-responsive-slider-wp' ),
						help: __( 'Turn on if this slider is not at the top of the page, so its first image loads lazily instead of with high priority.', 'full-width-responsive-slider-wp' ),
						checked: !! props.attributes.lazyFirst,
						onChange: function ( v ) { props.setAttributes( { lazyFirst: v } ); },
					} ),
					d.canManage && el(
						'p',
						null,
						el( c.ExternalLink, { href: d.manageUrl }, __( 'Manage images', 'full-width-responsive-slider-wp' ) ),
						' · ',
						el( c.ExternalLink, { href: d.settingsUrl }, __( 'Slider settings', 'full-width-responsive-slider-wp' ) )
					)
				)
			),
			el(
				'div',
				blockProps,
				el(
					'div',
					{ className: 'fwrsw-bcard' },
					el(
						'div',
						{ className: 'fwrsw-bcard__head' },
						el( 'span', { className: 'fwrsw-bcard__icon' }, icon ),
						el( 'strong', null, __( 'Full Width Slider', 'full-width-responsive-slider-wp' ) )
					),
					empty
						? el( 'p', { className: 'fwrsw-bcard__empty' }, __( 'No images yet. Add images and they will appear here.', 'full-width-responsive-slider-wp' ) )
						: el(
							'div',
							{ className: 'fwrsw-bcard__thumbs' },
							d.thumbs.map( function ( src, i ) {
								return el( 'img', { key: i, src: src, alt: '', loading: 'lazy' } );
							} ),
							d.count > d.thumbs.length && el( 'span', { className: 'fwrsw-bcard__more' }, '+' + ( d.count - d.thumbs.length ) )
						),
					el( 'div', { className: 'fwrsw-bcard__badges' }, badges ),
					el(
						'div',
						{ className: 'fwrsw-bcard__actions' },
						d.canManage && el( c.Button, { variant: 'secondary', href: d.manageUrl, target: '_blank' }, empty ? __( 'Add images', 'full-width-responsive-slider-wp' ) : __( 'Manage images', 'full-width-responsive-slider-wp' ) ),
						d.canManage && el( c.Button, { variant: 'tertiary', href: d.settingsUrl, target: '_blank' }, __( 'Settings', 'full-width-responsive-slider-wp' ) )
					),
					el( 'p', { className: 'fwrsw-bcard__note' }, __( 'The slider renders on the front end. Use Preview to see it live.', 'full-width-responsive-slider-wp' ) ),
					el(
						'p',
						{ className: 'fwrsw-bcard__pro' },
						__( 'Need a different slider on each page?', 'full-width-responsive-slider-wp' ),
						' ',
						el( 'a', { href: d.proUrl, target: '_blank', rel: 'noopener noreferrer' }, __( 'Pro adds unlimited sliders and CTA buttons →', 'full-width-responsive-slider-wp' ) )
					)
				)
			)
		);
	}

	wp.blocks.registerBlockType( 'fwrsw/full-width-slider', {
		apiVersion: 3,
		title: __( 'Full Width Slider', 'full-width-responsive-slider-wp' ),
		description: __( 'Responsive full-width hero / banner image slider.', 'full-width-responsive-slider-wp' ),
		category: 'media',
		icon: icon,
		keywords: [ 'slider', 'hero', 'banner', 'carousel', 'slideshow' ],
		attributes: {
			align: { type: 'string', default: 'full' },
			lazyFirst: { type: 'boolean', default: false },
		},
		supports: { align: [ 'wide', 'full' ], html: false },
		edit: Card,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
