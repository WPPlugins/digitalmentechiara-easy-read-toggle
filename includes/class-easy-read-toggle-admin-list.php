<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds an "Easy Read" status column to the post list table for every active
 * post type, so editors can see at a glance which articles already have an
 * Easy Read version, which are pending, and which don't have it enabled.
 */
class Easy_Read_Toggle_Admin_List {

	const COLUMN_KEY = 'easy_read_toggle_status';

	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_hooks' ) );
	}

	public function register_hooks() {
		foreach ( Easy_Read_Toggle_Settings::get_options()['post_types'] as $post_type ) {
			add_filter( "manage_{$post_type}_posts_columns", array( $this, 'add_column' ) );
			add_action( "manage_{$post_type}_posts_custom_column", array( $this, 'render_column' ), 10, 2 );
		}
	}

	public function add_column( $columns ) {
		$columns[ self::COLUMN_KEY ] = __( 'Easy Read', 'digitalmentechiara-easy-read-toggle' );
		return $columns;
	}

	public function render_column( $column, $post_id ) {
		if ( self::COLUMN_KEY !== $column ) {
			return;
		}

		$state = Easy_Read_Toggle_Frontend::get_state( $post_id );

		switch ( $state ) {
			case 'ready':
				echo '<span style="color:#1a7a3c;">&#10003; ' . esc_html__( 'Ready', 'digitalmentechiara-easy-read-toggle' ) . '</span>';
				break;

			case 'pending':
				echo '<span style="color:#b45309;">&#8987; ' . esc_html__( 'Pending', 'digitalmentechiara-easy-read-toggle' ) . '</span>';
				break;

			default:
				echo '<span style="color:#767676;">&#8212;</span>';
		}
	}
}
