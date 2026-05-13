<?php
/**
 * Plugin Name:       WP Preloader
 * Plugin URI:        https://wordpress.org/plugins/wp-preloader/
 * Description:       A simple, responsive and highly customizable WordPress preloader plugin. CSS spinners, custom logo/text, progress bar, gradient backgrounds, exit animations, and more.
 * Version:           2.1.0
 * Author:            mamunitiw
 * Author URI:        https://profiles.wordpress.org/mamunitiw/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       wp-preloader
 *
 * @package WP_Preloader
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define constants.
define( 'WPP_VERSION', '2.1.0' );
define( 'WPP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WPP_PLUGIN_FILE', __FILE__ );

// Load includes.
require_once WPP_PLUGIN_DIR . 'includes/settings.php';

register_activation_hook( __FILE__, 'wpp_activate' );

/**
 * Set default options on plugin activation.
 *
 * @return void
 */
function wpp_activate() {
	if ( ! get_option( 'wpp_settings' ) ) {
		add_option( 'wpp_settings', wpp_get_defaults() );
	}
}

/**
 * All default settings in one place.
 *
 * @return array Default plugin settings.
 */
function wpp_get_defaults() {
	return array(
		// General.
		'enable'            => '1',
		'disable_logged_in' => '1',
		'disable_mobile'    => '0',
		'excluded_pages'    => '',
		'excluded_ids'      => array(),

		// Spinner.
		'spinner_type'      => 'circle',
		'spinner_color'     => '#ffffff',

		// Background.
		'bg_type'           => 'color',       // color | gradient.
		'bg_color'          => '#1a1a2e',
		'bg_color2'         => '#16213e',     // Gradient second color.
		'bg_gradient_dir'   => '135',         // Gradient direction in degrees.
		'bg_opacity'        => '100',

		// Custom image.
		'custom_image_url'  => '',
		'image_width'       => '80',

		// Logo & Text.
		'show_logo'         => '0',
		'logo_url'          => '',
		'logo_width'        => '120',
		'show_text'         => '0',
		'loading_text'      => 'Loading...',
		'text_color'        => '#ffffff',
		'text_size'         => '16',

		// Progress Bar.
		'show_progress'     => '0',
		'progress_color'    => '#6366f1',
		'progress_height'   => '3',          // px.
		'progress_position' => 'top',        // top | bottom.

		// Timing.
		'min_display_time'  => '500',
		'fade_duration'     => '600',

		// Exit animation.
		'exit_animation'    => 'fade',        // fade | slide-up | zoom-out.

		// Show once per session.
		'once_per_session'  => '0',
	);
}

add_action( 'plugins_loaded', 'wpp_load_textdomain' );

/**
 * Load plugin text domain for translations.
 *
 * @return void
 */
function wpp_load_textdomain() {
	load_plugin_textdomain( 'wp-preloader', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'wp_enqueue_scripts', 'wpp_enqueue_scripts' );

/**
 * Enqueue frontend stylesheet and script, passing settings to JS.
 *
 * @return void
 */
function wpp_enqueue_scripts() {
	if ( ! wpp_should_show() ) {
		return;
	}

	$opts = wpp_get_settings();

	wp_enqueue_style(
		'wpp-preloader',
		WPP_PLUGIN_URL . 'assets/css/preloader.css',
		array(),
		WPP_VERSION
	);

	wp_enqueue_script(
		'wpp-preloader',
		WPP_PLUGIN_URL . 'assets/js/preloader.js',
		array(),
		WPP_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// Build background value.
	if ( 'gradient' === $opts['bg_type'] ) {
		$bg_value = 'linear-gradient(' . intval( $opts['bg_gradient_dir'] ) . 'deg,' . sanitize_hex_color( $opts['bg_color'] ) . ',' . sanitize_hex_color( $opts['bg_color2'] ) . ')';
	} else {
		$bg_value = sanitize_hex_color( $opts['bg_color'] );
	}

	wp_localize_script(
		'wpp-preloader',
		'wppSettings',
		array(
			// Core.
			'minTime'          => intval( $opts['min_display_time'] ),
			'fadeDuration'     => intval( $opts['fade_duration'] ),
			'disableMobile'    => ! empty( $opts['disable_mobile'] ) ? 'yes' : 'no',
			'exitAnimation'    => sanitize_key( $opts['exit_animation'] ),
			'oncePerSession'   => ! empty( $opts['once_per_session'] ) ? 'yes' : 'no',
			// Background.
			'bgValue'          => $bg_value,
			'bgOpacity'        => intval( $opts['bg_opacity'] ),
			// Spinner.
			'spinnerColor'     => sanitize_hex_color( $opts['spinner_color'] ),
			'spinnerType'      => sanitize_key( $opts['spinner_type'] ),
			// Image.
			'imageUrl'         => esc_url( $opts['custom_image_url'] ),
			'imageWidth'       => intval( $opts['image_width'] ),
			// Text.
			'textColor'        => sanitize_hex_color( $opts['text_color'] ),
			'textSize'         => intval( $opts['text_size'] ),
			// Progress bar.
			'showProgress'     => ! empty( $opts['show_progress'] ) ? 'yes' : 'no',
			'progressColor'    => sanitize_hex_color( $opts['progress_color'] ),
			'progressHeight'   => intval( $opts['progress_height'] ),
			'progressPosition' => sanitize_key( $opts['progress_position'] ),
		)
	);
}

add_action( 'wp_body_open', 'wpp_inject_preloader', 1 );
add_action( 'wp_footer', 'wpp_inject_preloader_footer', 1 );

/**
 * Get or set the "preloader injected" flag using a static variable.
 *
 * @param bool $set Pass true to set the flag.
 * @return bool Current value of the flag.
 */
function wpp_injected_flag( $set = false ) {
	static $injected = false;
	if ( $set ) {
		$injected = true;
	}
	return $injected;
}

/**
 * Output preloader HTML via wp_body_open; mark as injected.
 *
 * @return void
 */
function wpp_inject_preloader() {
	wpp_injected_flag( true );
	wpp_render_preloader();
}

/**
 * Footer fallback: output preloader HTML only if wp_body_open did not fire.
 *
 * @return void
 */
function wpp_inject_preloader_footer() {
	if ( wpp_injected_flag() ) {
		return;
	}
	wpp_render_preloader();
}

/**
 * Determine whether the preloader should be shown on the current page.
 *
 * Uses pre-resolved excluded_ids (stored at settings-save time) with a
 * runtime fallback for installations that have not yet re-saved settings.
 *
 * @return bool True if the preloader should be shown.
 */
function wpp_should_show() {
	$opts = wpp_get_settings();

	if ( empty( $opts['enable'] ) ) {
		return false;
	}
	if ( ! empty( $opts['disable_logged_in'] ) && is_user_logged_in() ) {
		return false;
	}

	// Use pre-resolved IDs; fall back to runtime resolution for legacy installs.
	if ( ! empty( $opts['excluded_ids'] ) ) {
		$excluded_ids = (array) $opts['excluded_ids'];
	} elseif ( ! empty( $opts['excluded_pages'] ) ) {
		$excluded_ids = wpp_get_excluded_ids( $opts['excluded_pages'] );
	} else {
		$excluded_ids = array();
	}

	if ( ! empty( $excluded_ids ) && is_singular( $excluded_ids ) ) {
		return false;
	}

	return true;
}

/**
 * Render the preloader HTML.
 *
 * @return void
 */
function wpp_render_preloader() {
	if ( ! wpp_should_show() ) {
		return;
	}

	$opts = wpp_get_settings();

	$spinner_type = sanitize_key( $opts['spinner_type'] );
	$has_image    = ! empty( $opts['custom_image_url'] );
	$exit_anim    = sanitize_key( $opts['exit_animation'] );

	echo '<div id="wpp-preloader" role="status" aria-label="' . esc_attr__( 'Loading', 'wp-preloader' ) . '" class="wpp-exit-' . esc_attr( $exit_anim ) . '">';

	// Progress bar.
	if ( ! empty( $opts['show_progress'] ) ) {
		$pos = 'bottom' === $opts['progress_position'] ? 'wpp-progress-bottom' : 'wpp-progress-top';
		echo '<div id="wpp-progress-bar" class="' . esc_attr( $pos ) . '"><div id="wpp-progress-fill"></div></div>';
	}

	echo '<div id="wpp-preloader-inner">';

	// Logo.
	if ( ! empty( $opts['show_logo'] ) && ! empty( $opts['logo_url'] ) ) {
		echo '<div id="wpp-logo"><img src="' . esc_url( $opts['logo_url'] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" style="width:' . intval( $opts['logo_width'] ) . 'px;height:auto" /></div>';
	}

	// Spinner or custom image.
	if ( $has_image ) {
		echo '<img src="' . esc_url( $opts['custom_image_url'] ) . '" alt="' . esc_attr__( 'Loading', 'wp-preloader' ) . '" id="wpp-custom-image" />';
	} else {
		echo '<div class="wpp-spinner wpp-spinner--' . esc_attr( $spinner_type ) . '">';
		switch ( $spinner_type ) {
			case 'dots':
				echo '<span></span><span></span><span></span>';
				break;
			case 'bars':
				echo '<span></span><span></span><span></span><span></span>';
				break;
			case 'pulse':
				echo '<span></span><span></span>';
				break;
			case 'bounce':
				echo '<span></span>';
				break;
			case 'spiral':
				echo '<span></span>';
				break;
			case 'flip':
				echo '<span></span>';
				break;
			case 'clock':
				echo '<span></span><span></span>';
				break;
			case 'heartbeat':
				echo '<span></span>';
				break;
			case 'ring':
			case 'circle':
			default:
				echo '<span></span>';
				break;
		}
		echo '</div>';
	}

	// Loading text.
	if ( ! empty( $opts['show_text'] ) && ! empty( $opts['loading_text'] ) ) {
		echo '<div id="wpp-loading-text">' . esc_html( $opts['loading_text'] ) . '</div>';
	}

	echo '</div>'; // #wpp-preloader-inner.
	echo '</div>'; // #wpp-preloader.
}

/**
 * Helper: get settings with defaults merged.
 *
 * @return array Plugin settings with defaults applied.
 */
function wpp_get_settings() {
	$saved = get_option( 'wpp_settings', array() );
	return wp_parse_args( $saved, wpp_get_defaults() );
}

/**
 * Convert a comma-separated string of page slugs and IDs to an array of post IDs.
 *
 * Called at settings-save time by wpp_sanitize_settings(). Also used at runtime
 * as a fallback for installations that have not yet re-saved since v2.1.1.
 *
 * @param string $excluded_pages Comma-separated page slugs and/or numeric IDs.
 * @return int[] Array of resolved post IDs.
 */
function wpp_get_excluded_ids( $excluded_pages ) {
	if ( empty( $excluded_pages ) ) {
		return array();
	}
	$items = array_map( 'trim', explode( ',', $excluded_pages ) );
	$ids   = array();
	foreach ( $items as $item ) {
		if ( is_numeric( $item ) ) {
			$ids[] = intval( $item );
		} else {
			$page = get_page_by_path( $item );
			if ( $page ) {
				$ids[] = $page->ID;
			}
		}
	}
	return $ids;
}
