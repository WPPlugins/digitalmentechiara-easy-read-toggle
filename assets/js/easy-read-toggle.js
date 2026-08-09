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

		function setState( showEasy ) {
			button.setAttribute( 'aria-checked', showEasy ? 'true' : 'false' );

			originalPanel.hidden = showEasy;
			easyPanel.hidden     = ! showEasy;

			if ( textEl ) {
				textEl.textContent = showEasy ? button.dataset.onLabel : button.dataset.offLabel;
			}

			if ( announce ) {
				announce.textContent = showEasy ? button.dataset.onLabel : button.dataset.offLabel;
			}
		}

		button.addEventListener( 'click', function () {
			var showEasy = button.getAttribute( 'aria-checked' ) !== 'true';
			setState( showEasy );
		} );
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
