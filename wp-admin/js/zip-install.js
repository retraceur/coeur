/**
 * @file Functionality for the plugins and themes screen.
 *
 * @output wp-admin/js/zip-install.js
 */

/**
 * WP dependencies
 */
const { domReady } = wp;

domReady( () => {
	const zipUploaderScreen = document.body;
	const uploadViewToggler = document.querySelector( '.upload-view-toggle' );

	if ( uploadViewToggler ) {
		uploadViewToggler.addEventListener( 'click', ( e ) => {
			e.preventDefault();

			if ( zipUploaderScreen.classList.contains( 'show-upload-view' ) ) {
				zipUploaderScreen.classList.remove( 'show-upload-view' );
			} else {
				zipUploaderScreen.classList.add( 'show-upload-view' );
			}

			e.currentTarget.setAttribute( 'aria-expanded', zipUploaderScreen.classList.contains( 'show-upload-view' ) );
		} );
	}
} );
