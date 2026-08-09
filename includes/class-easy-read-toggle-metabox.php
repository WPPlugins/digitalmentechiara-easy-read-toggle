<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box below the content editor where editors write the Easy Read
 * version. Mounts a standalone block editor (the same Paragraph/Heading/
 * List/Quote blocks used for the normal post content) inside the meta box,
 * instead of the classic wp_editor()/TinyMCE - avoids a WP core crash where
 * TinyMCE's focus-restore logic throws when a second classic editor shares
 * the page with the block editor's main content area.
 */
class Easy_Read_Toggle_Metabox {

	const META_CONTENT = '_easy_read_toggle_content';
	const NONCE_ACTION  = 'easy_read_toggle_save_metabox';
	const NONCE_NAME    = 'easy_read_toggle_metabox_nonce';
	const EDITOR_ID     = 'easy_read_toggle_content';
	const CANVAS_ID     = 'easy-read-toggle-block-editor';

	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	public function enqueue_admin_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, $this->active_post_types(), true ) ) {
			return;
		}

		wp_enqueue_script(
			'easy-read-toggle-block-editor',
			EASY_READ_TOGGLE_URL . 'assets/js/easy-read-toggle-block-editor.js',
			array( 'wp-element', 'wp-block-editor', 'wp-blocks', 'wp-block-library', 'wp-components', 'wp-data' ),
			EASY_READ_TOGGLE_VERSION,
			true
		);

		wp_enqueue_style( 'wp-block-editor' );
		wp_enqueue_style( 'wp-block-library' );
		wp_enqueue_style( 'wp-components' );
		wp_enqueue_style( 'wp-format-library' );

		wp_enqueue_style(
			'easy-read-toggle-admin',
			EASY_READ_TOGGLE_URL . 'assets/css/easy-read-toggle-admin.css',
			array(),
			EASY_READ_TOGGLE_VERSION
		);

		wp_localize_script(
			'easy-read-toggle-block-editor',
			'easyReadToggleBlockEditor',
			array(
				'editorId' => self::EDITOR_ID,
				'canvasId' => self::CANVAS_ID,
			)
		);
	}

	private function active_post_types() {
		return Easy_Read_Toggle_Settings::get_options()['post_types'];
	}

	public function add_meta_box() {
		foreach ( $this->active_post_types() as $post_type ) {
			add_meta_box(
				'easy_read_toggle_metabox',
				__( 'Easy Read', 'digitalmentechiara-easy-read-toggle' ),
				array( $this, 'render' ),
				$post_type,
				'normal',
				'low'
			);
		}
	}

	public function render( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		$content = get_post_meta( $post->ID, self::META_CONTENT, true );
		?>
		<p class="description">
			<?php esc_html_e( 'Write the Easy-to-Read version of the article here.', 'digitalmentechiara-easy-read-toggle' ); ?>
		</p>
		<div id="<?php echo esc_attr( self::CANVAS_ID ); ?>" class="easy-read-toggle-block-editor"></div>
		<textarea
			name="<?php echo esc_attr( self::EDITOR_ID ); ?>"
			id="<?php echo esc_attr( self::EDITOR_ID ); ?>"
			style="display:none;"
		><?php echo esc_textarea( $content ); ?></textarea>
		<?php
	}

	public function save( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_NAME ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) );

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		$post_type_object = get_post_type_object( get_post_type( $post_id ) );
		if ( ! $post_type_object ) {
			return;
		}

		if ( ! current_user_can( $post_type_object->cap->edit_post, $post_id ) ) {
			return;
		}

		if ( isset( $_POST[ self::EDITOR_ID ] ) ) {
			$content = wp_kses_post( wp_unslash( $_POST[ self::EDITOR_ID ] ) );
			update_post_meta( $post_id, self::META_CONTENT, $content );
		}
	}

	public static function get_content( $post_id ) {
		return get_post_meta( $post_id, self::META_CONTENT, true );
	}
}
