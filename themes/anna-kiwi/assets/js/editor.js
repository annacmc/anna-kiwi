/**
 * Editor side of the theme's blocks.
 *
 * Every block is dynamic and has no settings of its own beyond what
 * block.json declares, so the editor shows the server render.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var ServerSideRender = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var names = [
		'anna-kiwi/appearance-toggle',
		'anna-kiwi/side-tabs',
		'anna-kiwi/collections',
		'anna-kiwi/botanical',
		'anna-kiwi/footer-menu',
	];

	names.forEach( function ( name ) {
		wp.blocks.registerBlockType( name, {
			edit: function ( props ) {
				return el(
					'div',
					useBlockProps(),
					el( ServerSideRender, { block: name, attributes: props.attributes } )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp );
