/**
 * Editor side of pediment-website/visual. No build step: it uses the wp.* globals
 * that index.asset.php declares. The drawing itself is rendered by render.php.
 */
( function ( blocks, element, blockEditor, components, ServerSideRender ) {
	var el = element.createElement;
	var OPTIONS = [
		{ value: 'hero', label: 'One plugin, three client sites' },
		{ value: 'plugins', label: 'Many plugins become one' },
		{ value: 'editor', label: 'The editor with named styles' },
		{ value: 'ai', label: 'The server checks the AI' },
		{ value: 'layers', label: 'Client theme on the plugin' },
		{ value: 'logo', label: 'Logo' },
	];

	blocks.registerBlockType( 'pediment-website/visual', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: 'Visual' },
						el( components.SelectControl, {
							label: 'Show',
							value: props.attributes.visual,
							options: OPTIONS,
							onChange: function ( visual ) {
								props.setAttributes( { visual: visual } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'pediment-website/visual',
						attributes: props.attributes,
						skipBlockSupportAttributes: true,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
