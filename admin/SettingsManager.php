<?php
/**
 * Settings Manager.
 *
 * @package DynamicThemeBuilder\Admin
 */

namespace DynamicThemeBuilder\Admin;

use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SettingsManager
 *
 * Handles rendering and saving the plugin settings page.
 */
class SettingsManager {

	/**
	 * Settings option key.
	 *
	 * @var string
	 */
	private const OPTION_KEY = 'dtb_settings';

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'dynamic-theme-builder' ) );
		}

		// Handle form submission.
		if ( isset( $_POST['dtb_settings_nonce'] ) ) {
			$this->save_settings();
		}

		$settings = Helpers::get_settings();
		require_once DTB_PLUGIN_DIR . 'templates/admin/settings.php';
	}

	/**
	 * Save settings from POST data.
	 *
	 * @return void
	 */
	private function save_settings(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		check_admin_referer( 'dtb_save_settings', 'dtb_settings_nonce' );

		$new_settings = array(
			'enable_widgets'      => isset( $_POST['enable_widgets'] ),
			'enable_dynamic_tags' => isset( $_POST['enable_dynamic_tags'] ),
			'performance_mode'    => isset( $_POST['performance_mode'] ),
			'cache_duration'      => absint( $_POST['cache_duration'] ?? 3600 ),
			'debug_mode'          => isset( $_POST['debug_mode'] ),
		);

		update_option( self::OPTION_KEY, $new_settings );

		// Clear cache when settings change.
		Helpers::clear_cache();

		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved successfully.', 'dynamic-theme-builder' ) . '</p></div>';
			}
		);
	}

	/**
	 * Get all settings (used by AJAX).
	 *
	 * @return array<string, mixed>
	 */
	public function get_all(): array {
		return Helpers::get_settings();
	}
}
