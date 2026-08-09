<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Easy_Read_Toggle_Elementor_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'easy_read_toggle';
	}

	public function get_title() {
		return __( 'DigitalmenteChiara Easy Read Toggle', 'digitalmentechiara-easy-read-toggle' );
	}

	public function get_icon() {
		return 'eicon-toggle';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function render() {
		$post_id = get_the_ID();

		if ( ! $post_id ) {
			return;
		}

		echo do_shortcode( '[easy_read_toggle id="' . absint( $post_id ) . '"]' );
	}
}
