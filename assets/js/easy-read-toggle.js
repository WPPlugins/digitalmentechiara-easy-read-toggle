( function () {
	'use strict';

	function initToggle( root ) {
		var button = root.querySelector( '.easy-read-toggle__switch' );
		if ( ! button ) {
			return;
		}

		var originalPanel = root.querySelector( button.dataset.targetOriginal );
		var easyPanel      = root.querySelector( button.dataset.targetEasy );
		var announce       = root.querySelector( '[data-easy-read-toggle-announce]' );
		var textEl         = button.querySelector( '.easy-read-toggle__switch-text' );

		if ( ! originalPanel || ! easyPanel ) {
			return;
		}

		var loaded  = false;
		var loading = false;

		// Headings of the hidden panel must not show up in a table of contents
		// (Oxygen/Breakdance TOC uses tocbot, which skips ".toc-ignore").
		function syncHeadings( showEasy, refreshToc ) {
			[ [ originalPanel, showEasy ], [ easyPanel, ! showEasy ] ].forEach( function ( pair ) {
				pair[ 0 ].querySelectorAll( 'h1, h2, h3, h4, h5, h6' ).forEach( function ( heading ) {
					heading.classList.toggle( 'toc-ignore', pair[ 1 ] );
				} );
			} );

			if ( refreshToc && window.tocbot && typeof window.tocbot.refresh === 'function' ) {
				window.tocbot.refresh();
			}
		}

		function say( message ) {
			if ( announce ) {
				announce.textContent = message;
			}
		}

		function setState( showEasy ) {
			button.setAttribute( 'aria-checked', showEasy ? 'true' : 'false' );

			originalPanel.hidden = showEasy;
			easyPanel.hidden     = ! showEasy;

			syncHeadings( showEasy, true );

			if ( textEl ) {
				textEl.textContent = showEasy ? button.dataset.onLabel : button.dataset.offLabel;
			}

			say( showEasy ? button.dataset.onLabel : button.dataset.offLabel );
		}

		// The Easy Read text is not in the page HTML (so it is not indexed):
		// it is fetched the first time the toggle is turned on.
		function loadEasy() {
			var headers = { Accept: 'application/json' };
			if ( button.dataset.nonce ) {
				headers[ 'X-WP-Nonce' ] = button.dataset.nonce;
			}

			return window.fetch( button.dataset.endpoint, { credentials: 'same-origin', headers: headers } )
				.then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'http ' + response.status );
					}
					return response.json();
				} )
				.then( function ( data ) {
					if ( ! data || ! data.html ) {
						throw new Error( 'empty' );
					}
					easyPanel.innerHTML = data.html;
					loaded = true;
				} );
		}

		button.addEventListener( 'click', function () {
			var showEasy = button.getAttribute( 'aria-checked' ) !== 'true';

			if ( ! showEasy || loaded ) {
				setState( showEasy );
				return;
			}

			if ( loading ) {
				return;
			}

			loading = true;
			button.setAttribute( 'aria-busy', 'true' );

			loadEasy()
				.then( function () {
					setState( true );
				} )
				.catch( function () {
					say( button.dataset.errorLabel );
				} )
				.then( function () {
					loading = false;
					button.removeAttribute( 'aria-busy' );
				} );
		} );

		syncHeadings( false, false );
	}

	function init() {
		var roots = document.querySelectorAll( '[data-easy-read-toggle]' );
		roots.forEach( initToggle );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
