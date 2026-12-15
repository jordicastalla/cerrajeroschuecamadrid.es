/* Solo editor: vista previa de los bloques dinámicos del tema (no se carga en el frontend). */
( function ( blocks, el, SSR ) {
	[ 'ccm/page-h1', 'ccm/header-nav', 'ccm/breadcrumbs' ].forEach( function ( name ) {
		blocks.registerBlockType( name, {
			edit: function () {
				return el.createElement( 'div', { className: 'ccm-ssr' }, el.createElement( SSR, { block: name } ) );
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender );
