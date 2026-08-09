<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Frontend rendering: builds the toggle + the two content panels, and hooks
 * into the_content so builders that route the main content through it
 * (Elementor's Theme/Post Content widget, Oxygen's Content element, classic
 * themes, etc.) get it automatically. Builders that render content another
 * way can place the [easy_read_toggle] shortcode or the Elementor widget instead.
 */
class Easy_Read_Toggle_Frontend {

	/**
	 * True while the shortcode is manually building content, so the
	 * the_content hook doesn't re-inject itself (Elementor/Oxygen and the
	 * shortcode fallback both call apply_filters( 'the_content' )).
	 */
	private static $suppress_auto_inject = false;

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'the_content', array( $this, 'maybe_inject' ), 20 );
	}

	public function enqueue_assets() {
		wp_register_style(
			'easy-read-toggle',
			EASY_READ_TOGGLE_URL . 'assets/css/easy-read-toggle.css',
			array(),
			EASY_READ_TOGGLE_VERSION
		);

		wp_register_script(
			'easy-read-toggle',
			EASY_READ_TOGGLE_URL . 'assets/js/easy-read-toggle.js',
			array(),
			EASY_READ_TOGGLE_VERSION,
			true
		);
	}

	/**
	 * 'off'     - wrong post type for this feature.
	 * 'pending' - no Easy Read text has been written yet.
	 * 'ready'   - has content: full toggle can render.
	 */
	public static function get_state( $post_id ) {
		if ( ! $post_id ) {
			return 'off';
		}

		$options = Easy_Read_Toggle_Settings::get_options();

		if ( ! in_array( get_post_type( $post_id ), $options['post_types'], true ) ) {
			return 'off';
		}

		$easy_content = Easy_Read_Toggle_Metabox::get_content( $post_id );

		return '' !== trim( wp_strip_all_tags( $easy_content ) ) ? 'ready' : 'pending';
	}

	public static function should_render( $post_id ) {
		return 'ready' === self::get_state( $post_id );
	}

	public function maybe_inject( $content ) {
		if ( self::$suppress_auto_inject ) {
			return $content;
		}

		$options = Easy_Read_Toggle_Settings::get_options();

		if ( empty( $options['auto_inject'] ) ) {
			return $content;
		}

		if ( ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$post_id = get_the_ID();
		$state   = self::get_state( $post_id );

		if ( 'ready' === $state ) {
			return self::render( $post_id, $content );
		}

		if ( 'pending' === $state ) {
			return self::render_pending( $content );
		}

		return $content;
	}

	/**
	 * Builds the full markup: accessible toggle + original panel + easy panel.
	 * $original_content is the already-filtered HTML for the standard article.
	 */
	public static function render( $post_id, $original_content ) {
		$options = Easy_Read_Toggle_Settings::get_options();

		wp_enqueue_style( 'easy-read-toggle' );
		wp_enqueue_script( 'easy-read-toggle' );

		$easy_content = Easy_Read_Toggle_Metabox::get_content( $post_id );
		$uid          = 'ert-' . $post_id;

		ob_start();
		?>
		<div class="easy-read-toggle" data-easy-read-toggle>
			<div class="easy-read-toggle__bar">
				<button type="button"
					class="easy-read-toggle__switch"
					role="switch"
					aria-checked="false"
					data-on-label="<?php echo esc_attr( $options['label_easy'] ); ?>"
					data-off-label="<?php echo esc_attr( $options['label_original'] ); ?>"
					data-target-original="#<?php echo esc_attr( $uid ); ?>-original"
					data-target-easy="#<?php echo esc_attr( $uid ); ?>-easy">
					<span class="easy-read-toggle__switch-track" aria-hidden="true">
						<span class="easy-read-toggle__switch-thumb"></span>
					</span>
					<span class="easy-read-toggle__switch-text"><?php echo esc_html( $options['label_original'] ); ?></span>
				</button>
			</div>

			<p class="screen-reader-text" role="status" data-easy-read-toggle-announce></p>

			<div id="<?php echo esc_attr( $uid ); ?>-original" class="easy-read-toggle__panel easy-read-toggle__panel--original">
				<?php echo $original_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already filtered post content. ?>
			</div>

			<div id="<?php echo esc_attr( $uid ); ?>-easy" class="easy-read-toggle__panel easy-read-toggle__panel--easy" hidden>
				<?php echo wp_kses_post( $easy_content ); ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Enabled but no Easy Read text yet: no toggle (nothing to switch to),
	 * just a small notice above the standard article, same position as the
	 * toggle bar would be.
	 */
	public static function render_pending( $original_content ) {
		wp_enqueue_style( 'easy-read-toggle' );

		$options = Easy_Read_Toggle_Settings::get_options();

		ob_start();
		?>
		<p class="easy-read-toggle__pending-notice">
			<?php echo esc_html( $options['label_pending'] ); ?>
		</p>
		<?php
		return ob_get_clean() . $original_content;
	}

	/**
	 * Runs $post_content through the normal the_content pipeline while
	 * suppressing our own hook, for callers (the shortcode) that need the
	 * fully filtered HTML without triggering a second injection.
	 */
	public static function filtered_content( $post ) {
		if ( ! $post ) {
			return '';
		}

		self::$suppress_auto_inject = true;
		$content                    = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- this is WP core's own hook, invoked directly (not a custom hook we're defining).
		self::$suppress_auto_inject = false;

		return $content;
	}
}
