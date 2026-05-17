<?php
/**
 * Admin subsystem bootstrap.
 *
 * @package Donatico\Admin
 */

declare(strict_types=1);

namespace Donatico\Admin;

use Donatico\Database\DonationRepository;
use Donatico\Interfaces\HookableInterface;
use Donatico\Loader;

/**
 * Instantiates all admin-side components and wires their hooks
 * into the shared Loader instance.
 */
class Admin implements HookableInterface {

	/** @var Loader */
	private Loader $loader;

	/**
	 * @param Loader $loader Shared hook loader.
	 */
	public function __construct( Loader $loader ) {
		$this->loader = $loader;
	}

	/**
	 * Build all admin objects and register their hooks.
	 *
	 * @return void
	 */
	public function registerHooks(): void {
		$repository = new DonationRepository();
		$assets     = new Assets();
		$dashboard  = new Dashboard( $repository );
		$settings   = new Settings();
		$designer   = new FormDesigner();

		// DonationsList is NOT instantiated here — it extends WP_List_Table and
		// requires admin screens to be ready. Menu creates it lazily inside the
		// page callback closure (see Menu::registerMenus).
		$menu = new Menu( $dashboard, $repository, $settings, $designer );

		// Menu.
		$this->loader->addAction( 'admin_menu', $menu, 'registerMenus' );

		// Assets (only loads on plugin pages — Assets::enqueue checks the hook suffix).
		$this->loader->addAction( 'admin_enqueue_scripts', $assets, 'enqueue' );

		// Settings API.
		$this->loader->addAction( 'admin_init', $settings, 'registerSettings' );

		// AJAX — Form Designer live preview.
		$this->loader->addAction( 'wp_ajax_donatico_designer_preview', $designer, 'ajaxPreview' );

		// AJAX — Stripe connection test.
		$this->loader->addAction( 'wp_ajax_donatico_test_stripe_connection', $settings, 'ajaxTestConnection' );

		// Plugin action links (Settings shortcut on the Plugins page).
		$this->loader->addFilter(
			'plugin_action_links_' . DONATICO_PLUGIN_BASENAME,
			$this,
			'addPluginActionLinks'
		);
	}

	/**
	 * Prepend a Settings link to the plugin's action links on Plugins → Installed Plugins.
	 *
	 * @param array<int, string> $links
	 * @return array<int, string>
	 */
	public function addPluginActionLinks( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			\esc_url( \admin_url( 'admin.php?page=donatico-settings' ) ),
			\esc_html__( 'Settings', 'donatico' )
		);

		\array_unshift( $links, $settings_link );

		return $links;
	}
}
