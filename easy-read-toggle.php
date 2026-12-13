<?php
/**
 * Plugin Name:       DigitalmenteChiara Easy Read Toggle
 * Description:        Adds an accessible toggle to your posts so readers can switch the standard article for an Easy-to-Read version. Works with Elementor, Oxygen, and any theme/builder that renders the_content or shortcodes.
 * Version:             2.4.0
 * Author:              Digitalmente Chiara
 * Author URI:          https://digitalmentechiara.com
 * Text Domain:         digitalmentechiara-easy-read-toggle
 * Requires at least:   5.8
 * Requires PHP:        7.4
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EASY_READ_TOGGLE_VERSION', '2.4.0' );
define( 'EASY_READ_TOGGLE_DONATE_URL', 'https://ko-fi.com/digitalmentechiara' );
define( 'EASY_READ_TOGGLE_FILE', __FILE__ );
define( 'EASY_READ_TOGGLE_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASY_READ_TOGGLE_URL', plugin_dir_url( __FILE__ ) );

require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-settings.php';
require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-metabox.php';
require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-frontend.php';
require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-shortcode.php';
require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-elementor.php';
require_once EASY_READ_TOGGLE_PATH . 'includes/class-easy-read-toggle-admin-list.php';

/**
 * Bootstraps every module. Kept as one entry point so activation/deactivation
 * only ever has to reference this file.
 */
final class Easy_Read_Toggle {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		new Easy_Read_Toggle_Settings();
		new Easy_Read_Toggle_Metabox();
		new Easy_Read_Toggle_Frontend();
		new Easy_Read_Toggle_Shortcode();
		new Easy_Read_Toggle_Elementor();
		new Easy_Read_Toggle_Admin_List();
	}
}

/**
 * Sends the admin straight to the settings/instructions page the first time
 * the plugin is activated (skipped on bulk activation, per WP convention -
 * a redirect with multiple plugins active at once is disorienting).
 */
function easy_read_toggle_activation_redirect() {
	if ( wp_doing_ajax() || isset( $_GET['activate-multi'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- just reading the standard bulk-activation URL flag, no state change.
		return;
	}

	set_transient( 'easy_read_toggle_activation_redirect', true, 30 );
}
register_activation_hook( EASY_READ_TOGGLE_FILE, 'easy_read_toggle_activation_redirect' );

function easy_read_toggle_maybe_redirect_after_activation() {
	if ( ! get_transient( 'easy_read_toggle_activation_redirect' ) ) {
		return;
	}

	delete_transient( 'easy_read_toggle_activation_redirect' );

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=easy-read-toggle-welcome' ) );
	exit;
}
add_action( 'admin_init', 'easy_read_toggle_maybe_redirect_after_activation' );

/**
 * Adds a discreet "support" link next to the plugin's row in Plugins > Installed Plugins.
 */
function easy_read_toggle_row_meta( $links, $file ) {
	if ( plugin_basename( EASY_READ_TOGGLE_FILE ) === $file ) {
		$links[] = '<a href="' . esc_url( EASY_READ_TOGGLE_DONATE_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Buy me a coffee', 'digitalmentechiara-easy-read-toggle' ) . '</a>';
	}
	return $links;
}
add_filter( 'plugin_row_meta', 'easy_read_toggle_row_meta', 10, 2 );

Easy_Read_Toggle::instance();
