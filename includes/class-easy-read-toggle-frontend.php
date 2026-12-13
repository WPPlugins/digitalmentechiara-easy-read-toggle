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
		add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );
	}

	/**
	 * The Easy Read text is NOT printed in the page: it is fetched from this
	 * endpoint only when a reader turns the toggle on. That keeps it out of the
	 * HTML that search engines crawl, and the response itself is sent with
	 * X-Robots-Tag: noindex.
	 */
	public function register_rest_route() {
		register_rest_route(
			'easy-read-toggle/v1',
			'/content/(?P<id>\d+)',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'rest_get_content' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array(
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}

	public function rest_get_content( $request ) {
		$post_id = absint( $request['id'] );
		$post    = get_post( $post_id );

		$allowed = $post && self::should_render( $post_id ) && ! post_password_required( $post )
			&& ( 'publish' === $post->post_status || current_user_can( 'read_post', $post_id ) );

		if ( ! $allowed ) {
			$response = new WP_REST_Response( array( 'html' => '' ), 404 );
		} else {
			$easy_content = Easy_Read_Toggle_Metabox::get_content( $post_id );
			$response     = new WP_REST_Response( array( 'html' => wp_kses_post( self::hide_headings_from_toc( $easy_content ) ) ), 200 );
		}

		$response->header( 'X-Robots-Tag', 'noindex, nofollow' );

		return $response;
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

		$uid   = 'ert-' . $post_id;
		$nonce = is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '';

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
					data-endpoint="<?php echo esc_url( rest_url( 'easy-read-toggle/v1/content/' . $post_id ) ); ?>"
					data-nonce="<?php echo esc_attr( $nonce ); ?>"
					data-error-label="<?php echo esc_attr__( 'The Easy Read version could not be loaded. Please try again.', 'digitalmentechiara-easy-read-toggle' ); ?>"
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

			<div id="<?php echo esc_attr( $uid ); ?>-easy" class="easy-read-toggle__panel easy-read-toggle__panel--easy" hidden></div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * The Easy Read panel starts hidden, so its headings must not appear in a
	 * table of contents (Oxygen/Breakdance TOC, tocbot) next to the headings of
	 * the standard article. Tocbot skips headings with the "toc-ignore" class;
	 * the toggle script swaps the class between the two panels on every switch.
	 */
	public static function hide_headings_from_toc( $html ) {
		return preg_replace_callback(
			'/<(h[1-6])(\s[^>]*)?>/i',
			function ( $m ) {
				$attrs = isset( $m[2] ) ? $m[2] : '';
				if ( preg_match( '/\sclass\s*=\s*(["\'])(.*?)\1/i', $attrs, $c ) ) {
					$attrs = str_replace( $c[0], ' class=' . $c[1] . $c[2] . ' toc-ignore' . $c[1], $attrs );
				} else {
					$attrs .= ' class="toc-ignore"';
				}
				return '<' . $m[1] . $attrs . '>';
			},
			$html
		);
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
