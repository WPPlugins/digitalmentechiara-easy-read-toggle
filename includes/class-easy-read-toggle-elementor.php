<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers a plain Elementor widget so editors can drag "DigitalmenteChiara Easy Read Toggle"
 * into a layout instead of relying on auto-injection. It just renders the
 * same shortcode output, so behaviour stays identical everywhere. Oxygen and
 * other builders can already place the [easy_read_toggle] shortcode directly
 * (via their Shortcode/Code element), so they don't need a dedicated widget.
 */
class Easy_Read_Toggle_Elementor {

	public function __construct() {
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
	}

	public function register_widget( $widgets_manager ) {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}

		require_once EASY_READ_TOGGLE_PATH . 'includes/elementor/class-widget-easy-read-toggle.php';
		$widgets_manager->register( new \Easy_Read_Toggle_Elementor_Widget() );
	}
}
