<?php
/**
 * Internationalisation and text-domain loader.
 *
 * @package Donatico
 */

declare(strict_types=1);

namespace Donatico;

/**
 * Loads the plugin's translation files so all strings are translatable.
 */
class I18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * Hooked to 'init' by the Loader.
	 *
	 * @return void
	 */
	public function loadPluginTextDomain(): void {
		load_plugin_textdomain(
			'donatico',
			false,
			dirname( DONATICO_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
