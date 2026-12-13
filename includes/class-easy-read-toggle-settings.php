<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Options page: which post types get the feature, auto-injection on/off,
 * and the two labels shown on the toggle.
 */
class Easy_Read_Toggle_Settings {

	const OPTION_KEY = 'easy_read_toggle_options';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_menu', array( $this, 'add_welcome_page' ) );
		add_action( 'admin_menu', array( $this, 'hide_welcome_page_from_menu' ), 999 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public static function get_options() {
		$defaults = array(
			'post_types'     => array( 'post' ),
			'auto_inject'    => 1,
			'label_original' => __( 'Easy Read off', 'digitalmentechiara-easy-read-toggle' ),
			'label_easy'     => __( 'Easy Read on', 'digitalmentechiara-easy-read-toggle' ),
			'label_pending'  => __( 'An Easy Read version of this article is coming soon.', 'digitalmentechiara-easy-read-toggle' ),
		);

		$saved = get_option( self::OPTION_KEY, array() );

		return wp_parse_args( $saved, $defaults );
	}

	public function add_settings_page() {
		add_options_page(
			__( 'DigitalmenteChiara Easy Read Toggle', 'digitalmentechiara-easy-read-toggle' ),
			__( 'DigitalmenteChiara Easy Read Toggle', 'digitalmentechiara-easy-read-toggle' ),
			'manage_options',
			'easy-read-toggle',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * First-run welcome screen: registered under Settings so WordPress allows
	 * access to it, then removed from the menu (see hide_welcome_page_from_menu)
	 * so it only opens right after activation.
	 */
	public function add_welcome_page() {
		add_submenu_page(
			'options-general.php',
			__( 'Welcome to DigitalmenteChiara Easy Read Toggle', 'digitalmentechiara-easy-read-toggle' ),
			__( 'Easy Read Toggle welcome', 'digitalmentechiara-easy-read-toggle' ),
			'manage_options',
			'easy-read-toggle-welcome',
			array( $this, 'render_welcome_page' )
		);
	}

	public function hide_welcome_page_from_menu() {
		remove_submenu_page( 'options-general.php', 'easy-read-toggle-welcome' );
	}

	public function render_welcome_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings_url = admin_url( 'options-general.php?page=easy-read-toggle' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalmenteChiara Easy Read Toggle is installed', 'digitalmentechiara-easy-read-toggle' ); ?></h1>

			<div class="card" style="max-width:800px;margin:16px 0;padding:1px 20px 20px;">
				<h2><?php esc_html_e( 'Where to find it', 'digitalmentechiara-easy-read-toggle' ); ?></h2>
				<ol style="list-style:decimal;margin-left:1.5em;font-size:1.05em;line-height:1.7;">
					<li><?php echo wp_kses( __( '<strong>Settings:</strong> in the WordPress menu go to <strong>Settings → DigitalmenteChiara Easy Read Toggle</strong>. There you choose which post types get the feature and the labels of the toggle.', 'digitalmentechiara-easy-read-toggle' ), array( 'strong' => array() ) ); ?></li>
					<li><?php echo wp_kses( __( '<strong>Writing the Easy Read version:</strong> open any post of an active post type. Below the normal editor you will find the <strong>Easy Read</strong> box: write the Easy-to-Read text there, then update the post.', 'digitalmentechiara-easy-read-toggle' ), array( 'strong' => array() ) ); ?></li>
					<li><?php echo wp_kses( __( '<strong>On the site:</strong> readers see an accessible toggle below the article to switch between the standard text and the Easy Read version. If your builder does not show it, place the <code>[easy_read_toggle]</code> shortcode where you want it.', 'digitalmentechiara-easy-read-toggle' ), array( 'strong' => array(), 'code' => array() ) ); ?></li>
					<li><?php esc_html_e( 'In the posts list, the "Easy Read" column shows which articles are ready.', 'digitalmentechiara-easy-read-toggle' ); ?></li>
				</ol>
				<p>
					<a class="button button-primary button-hero" href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Go to the settings', 'digitalmentechiara-easy-read-toggle' ); ?></a>
				</p>
			</div>
		</div>
		<?php
	}

	public function register_settings() {
		register_setting( 'easy_read_toggle_settings_group', self::OPTION_KEY, array( $this, 'sanitize' ) );
	}

	public function sanitize( $input ) {
		$output = array();

		$output['post_types'] = array();
		if ( ! empty( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
			foreach ( $input['post_types'] as $post_type ) {
				if ( post_type_exists( $post_type ) ) {
					$output['post_types'][] = sanitize_key( $post_type );
				}
			}
		}

		$output['auto_inject']    = empty( $input['auto_inject'] ) ? 0 : 1;
		$output['label_original'] = isset( $input['label_original'] ) ? sanitize_text_field( $input['label_original'] ) : '';
		$output['label_easy']     = isset( $input['label_easy'] ) ? sanitize_text_field( $input['label_easy'] ) : '';
		$output['label_pending']  = isset( $input['label_pending'] ) ? sanitize_text_field( $input['label_pending'] ) : '';

		return $output;
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$options    = self::get_options();
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DigitalmenteChiara Easy Read Toggle', 'digitalmentechiara-easy-read-toggle' ); ?></h1>

			<div class="card" style="max-width:800px;margin:16px 0;padding:1px 20px 20px;">
				<h2><?php esc_html_e( 'How it works', 'digitalmentechiara-easy-read-toggle' ); ?></h2>
				<ol style="list-style:decimal;margin-left:1.5em;">
					<li><?php esc_html_e( 'You are on the right page: Settings → DigitalmenteChiara Easy Read Toggle. Come back here any time to change post types or labels.', 'digitalmentechiara-easy-read-toggle' ); ?></li>
					<li><?php echo wp_kses( __( 'Edit an article of an active post type: below the normal content editor you\'ll find an <strong>Easy Read</strong> box. Write the Easy-to-Read version there (same formatting tools as the main editor: headings, lists, quotes, etc.), then save/update the post.', 'digitalmentechiara-easy-read-toggle' ), array( 'strong' => array() ) ); ?></li>
					<li><?php esc_html_e( 'On the frontend, an accessible toggle appears below the article letting readers switch between the standard text and the Easy Read version. If no Easy Read text has been written yet, a "coming soon" notice is shown instead.', 'digitalmentechiara-easy-read-toggle' ); ?></li>
					<li><?php echo wp_kses( __( 'The toggle is added automatically wherever your theme/builder renders the normal post content. If your builder (e.g. Oxygen) doesn\'t route through it, place the <code>[easy_read_toggle]</code> shortcode, or the "DigitalmenteChiara Easy Read Toggle" Elementor widget, where the article should appear.', 'digitalmentechiara-easy-read-toggle' ), array( 'code' => array() ) ); ?></li>
					<li><?php esc_html_e( 'In the posts list, an "Easy Read" column shows the status of each article: ready, pending, or not applicable.', 'digitalmentechiara-easy-read-toggle' ); ?></li>
				</ol>
			</div>

			<div class="card" style="max-width:800px;margin:16px 0;padding:4px 20px 20px;border-left:4px solid #2271b1;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
				<div style="flex:1 1 320px;">
					<h2 style="font-size:1.4em;"><span aria-hidden="true">&#9749;</span> <?php esc_html_e( 'Support this plugin', 'digitalmentechiara-easy-read-toggle' ); ?></h2>
					<p style="font-size:1.05em;margin:0;"><?php esc_html_e( 'This plugin is free, but you can support my work with a coffee.', 'digitalmentechiara-easy-read-toggle' ); ?></p>
				</div>
				<p style="margin:0;">
					<a class="button button-primary button-hero" href="<?php echo esc_url( EASY_READ_TOGGLE_DONATE_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Buy me a coffee on Ko-fi', 'digitalmentechiara-easy-read-toggle' ); ?></a>
				</p>
			</div>

			<form method="post" action="options.php">
				<?php settings_fields( 'easy_read_toggle_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Active post types', 'digitalmentechiara-easy-read-toggle' ); ?></th>
						<td>
							<?php foreach ( $post_types as $post_type ) : ?>
								<label style="display:block;margin-bottom:4px;">
									<input type="checkbox"
										name="<?php echo esc_attr( self::OPTION_KEY ); ?>[post_types][]"
										value="<?php echo esc_attr( $post_type->name ); ?>"
										<?php checked( in_array( $post_type->name, $options['post_types'], true ) ); ?> />
									<?php echo esc_html( $post_type->labels->name ); ?>
								</label>
							<?php endforeach; ?>
							<p class="description"><?php esc_html_e( 'Post types where the toggle and the "Easy Read" meta box should appear.', 'digitalmentechiara-easy-read-toggle' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Automatic insertion', 'digitalmentechiara-easy-read-toggle' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[auto_inject]" value="1" <?php checked( ! empty( $options['auto_inject'] ) ); ?> />
								<?php esc_html_e( 'Automatically add the toggle below the content (via the_content).', 'digitalmentechiara-easy-read-toggle' ); ?>
							</label>
							<p class="description">
								<?php esc_html_e( 'Turn this off if you prefer to place the [easy_read_toggle] shortcode or the Elementor widget manually in your layout.', 'digitalmentechiara-easy-read-toggle' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="easy_read_toggle_label_original"><?php esc_html_e( 'Label: toggle off', 'digitalmentechiara-easy-read-toggle' ); ?></label></th>
						<td>
							<input type="text" id="easy_read_toggle_label_original" class="regular-text"
								name="<?php echo esc_attr( self::OPTION_KEY ); ?>[label_original]"
								value="<?php echo esc_attr( $options['label_original'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Text shown next to the toggle when it is off (standard article visible).', 'digitalmentechiara-easy-read-toggle' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="easy_read_toggle_label_easy"><?php esc_html_e( 'Label: toggle on', 'digitalmentechiara-easy-read-toggle' ); ?></label></th>
						<td>
							<input type="text" id="easy_read_toggle_label_easy" class="regular-text"
								name="<?php echo esc_attr( self::OPTION_KEY ); ?>[label_easy]"
								value="<?php echo esc_attr( $options['label_easy'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Text shown next to the toggle when it is on (Easy Read version visible).', 'digitalmentechiara-easy-read-toggle' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="easy_read_toggle_label_pending"><?php esc_html_e( 'Label: version coming soon', 'digitalmentechiara-easy-read-toggle' ); ?></label></th>
						<td>
							<input type="text" id="easy_read_toggle_label_pending" class="regular-text"
								name="<?php echo esc_attr( self::OPTION_KEY ); ?>[label_pending]"
								value="<?php echo esc_attr( $options['label_pending'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Shown instead of the toggle when Easy Read is enabled for a post but no text has been written yet.', 'digitalmentechiara-easy-read-toggle' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
