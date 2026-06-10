<?php
/**
 * Internationalization (i18n).
 *
 * @package DynamicThemeBuilder\Includes
 */

namespace DynamicThemeBuilder\Includes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class i18n
 *
 * Loads the plugin's translation files.
 */
class i18n {

	/**
	 * Load the plugin text domain for translations.
	 *
	 * @return void
	 */
	public function load_plugin_textdomain(): void {
		load_plugin_textdomain(
			'dynamic-theme-builder',
			false,
			dirname( DTB_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
