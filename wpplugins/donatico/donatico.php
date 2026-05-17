<?php
/**
 * Plugin Name:       Donatico
 * Plugin URI:        https://wordpress.org/plugins/donatico/
 * Description:       Accept donations via Stripe. Clean, lightweight, and built for non-profits, content creators, podcasters, and churches.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            mamunitiw
 * Author URI:        https://profiles.wordpress.org/mamunitiw/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       donatico
 * Domain Path:       /languages
 *
 * @package Donatico
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants.
define( 'DONATICO_VERSION', '1.0.0' );
define( 'DONATICO_PLUGIN_FILE', __FILE__ );
define( 'DONATICO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DONATICO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DONATICO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Require Composer autoloader.
if ( ! file_exists( DONATICO_PLUGIN_DIR . 'vendor/autoload.php' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' .
				esc_html__( 'Donatico: Composer dependencies are missing. Please run composer install.', 'donatico' ) .
				'</p></div>';
		}
	);
	return;
}

require_once DONATICO_PLUGIN_DIR . 'vendor/autoload.php';

// Activation and deactivation hooks.
register_activation_hook( __FILE__, array( 'Donatico\\Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Donatico\\Deactivator', 'deactivate' ) );

// Boot the plugin.
add_action(
	'plugins_loaded',
	function () {
		Donatico\Plugin::getInstance()->run();
	}
);
