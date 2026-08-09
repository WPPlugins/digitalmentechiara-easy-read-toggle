( function () {
	'use strict';

	if ( typeof window.easyReadToggleBlockEditor === 'undefined' || ! window.wp ) {
		return;
	}

	var config = window.easyReadToggleBlockEditor;

	function boot() {
		var textarea = document.getElementById( config.editorId );
		var target    = document.getElementById( config.canvasId );

		if ( ! textarea || ! target || ! wp.blockEditor || ! wp.blocks || ! wp.element || ! wp.components ) {
			return;
		}

		var el          = wp.element.createElement;
		var useState    = wp.element.useState;
		var useMemo     = wp.element.useMemo;
		var render      = wp.element.render;
		var blocks      = wp.blocks;
		var blockEditor = wp.blockEditor;
		var components  = wp.components;

		function parseInitialBlocks() {
			if ( ! textarea.value ) {
				return [ blocks.createBlock( 'core/paragraph' ) ];
			}

			var parsed = blocks.rawHandler( { HTML: textarea.value } );

			return parsed && parsed.length ? parsed : [ blocks.createBlock( 'core/paragraph' ) ];
		}

		function EasyReadEditor() {
			var initialBlocks   = useMemo( parseInitialBlocks, [] );
			var state           = useState( initialBlocks );
			var editorBlocks    = state[0];
			var setEditorBlocks = state[1];

			function handleChange( newBlocks ) {
				setEditorBlocks( newBlocks );
				textarea.value = blocks.serialize( newBlocks );
			}

			return el(
				components.SlotFillProvider,
				{},
				el(
					blockEditor.BlockEditorProvider,
					{
						value: editorBlocks,
						onInput: handleChange,
						onChange: handleChange,
						settings: { hasFixedToolbar: false },
					},
					el(
						blockEditor.BlockTools,
						{},
						el(
							'div',
							{ className: 'easy-read-toggle-block-canvas' },
							el( blockEditor.WritingFlow, {},
								el( blockEditor.ObserveTyping, {},
									el( blockEditor.BlockList, {} )
								)
							)
						)
					)
				),
				el( components.Popover.Slot, {} )
			);
		}

		render( el( EasyReadEditor ), target );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
