<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manual placement for builders that don't route the main content through
 * the_content (or when auto-injection is switched off in Settings). Drop
 * [easy_read_toggle] as an Elementor "Shortcode" widget, an Oxygen "Shortcode"
 * element, or in a template anywhere the article should appear.
 */
class Easy_Read_Toggle_Shortcode {

	public function __construct() {
		add_shortcode( 'easy_read_toggle', array( $this, 'render' ) );
	}

	public function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'id' => get_the_ID(),
			),
			$atts,
			'easy_read_toggle'
		);

		$post_id = absint( $atts['id'] );

		if ( ! $post_id ) {
			return '';
		}

		$post = get_post( $post_id );

		if ( ! $post ) {
			return '';
		}

		$content = Easy_Read_Toggle_Frontend::filtered_content( $post );
		$state   = Easy_Read_Toggle_Frontend::get_state( $post_id );

		if ( 'ready' === $state ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- render() escapes every dynamic value itself and only echoes $content, which is already-filtered post content (see filtered_content()).
			return Easy_Read_Toggle_Frontend::render( $post_id, $content );
		}

		if ( 'pending' === $state ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- render_pending() escapes the label itself and only appends $content, which is already-filtered post content (see filtered_content()).
			return Easy_Read_Toggle_Frontend::render_pending( $content );
		}

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $content is already-filtered post content, run through the standard the_content pipeline in filtered_content().
		return $content;
	}
}
