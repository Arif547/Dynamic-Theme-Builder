<?php
/**
 * Plugin Name:       Dynamic Theme Builder for Elementor Free
 * Plugin URI:        https://example.com/dynamic-theme-builder
 * Description:       A complete Theme Builder system for Elementor Free. Build dynamic templates for posts, pages, archives, and more — just like Elementor Pro Theme Builder.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Dynamic Theme Builder
 * Author URI:        https://example.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dynamic-theme-builder
 * Domain Path:       /languages
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants.
define( 'DTB_VERSION', '1.0.0' );
define( 'DTB_PLUGIN_FILE', __FILE__ );
define( 'DTB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DTB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DTB_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'DTB_MINIMUM_ELEMENTOR_VERSION', '3.0.0' );
define( 'DTB_MINIMUM_PHP_VERSION', '8.0' );

/**
 * Loads the plugin autoloader.
 */
require_once DTB_PLUGIN_DIR . 'includes/Autoloader.php';

/**
 * Main plugin bootstrap function.
 * Fires on `plugins_loaded` to ensure WordPress and Elementor are ready.
 */
function dtb_bootstrap(): void {
	// Check PHP version.
	if ( version_compare( PHP_VERSION, DTB_MINIMUM_PHP_VERSION, '<' ) ) {
		add_action( 'admin_notices', 'dtb_notice_php_version' );
		return;
	}

	// Check if Elementor is installed and activated.
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'dtb_notice_elementor_missing' );
		return;
	}

	// Check Elementor version.
	if ( ! version_compare( ELEMENTOR_VERSION, DTB_MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
		add_action( 'admin_notices', 'dtb_notice_elementor_version' );
		return;
	}

	// Initialize the plugin.
	\DynamicThemeBuilder\Plugin::instance();
}
// Priority 20 ensures DTB boots after Elementor (which uses priority 11).
add_action( 'plugins_loaded', 'dtb_bootstrap', 20 );

/**
 * Admin notice: Elementor is not installed or activated.
 */
function dtb_notice_elementor_missing(): void {
	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor link */
		esc_html__( '"%1$s" requires %2$s to be installed and activated.', 'dynamic-theme-builder' ),
		'<strong>' . esc_html__( 'Dynamic Theme Builder for Elementor Free', 'dynamic-theme-builder' ) . '</strong>',
		'<a href="' . esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) ) . '">' . esc_html__( 'Elementor Free', 'dynamic-theme-builder' ) . '</a>'
	);
	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}

/**
 * Admin notice: Elementor version is outdated.
 */
function dtb_notice_elementor_version(): void {
	$message = sprintf(
		/* translators: 1: Plugin name, 2: Minimum Elementor version */
		esc_html__( '"%1$s" requires Elementor version %2$s or greater.', 'dynamic-theme-builder' ),
		'<strong>' . esc_html__( 'Dynamic Theme Builder for Elementor Free', 'dynamic-theme-builder' ) . '</strong>',
		DTB_MINIMUM_ELEMENTOR_VERSION
	);
	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}

/**
 * Admin notice: PHP version is below requirement.
 */
function dtb_notice_php_version(): void {
	$message = sprintf(
		/* translators: 1: Plugin name, 2: Minimum PHP version */
		esc_html__( '"%1$s" requires PHP version %2$s or greater.', 'dynamic-theme-builder' ),
		'<strong>' . esc_html__( 'Dynamic Theme Builder for Elementor Free', 'dynamic-theme-builder' ) . '</strong>',
		DTB_MINIMUM_PHP_VERSION
	);
	printf( '<div class="notice notice-error"><p>%s</p></div>', wp_kses_post( $message ) );
}

/**
 * Runs on plugin activation.
 */
function dtb_activate(): void {
	require_once DTB_PLUGIN_DIR . 'includes/Autoloader.php';
	require_once DTB_PLUGIN_DIR . 'includes/PostTypes.php';
	$post_types = new \DynamicThemeBuilder\Includes\PostTypes();
	$post_types->register();
	flush_rewrite_rules();

	// Set default options.
	if ( ! get_option( 'dtb_settings' ) ) {
		update_option(
			'dtb_settings',
			array(
				'enable_widgets'      => true,
				'enable_dynamic_tags' => true,
				'performance_mode'    => false,
				'cache_duration'      => 3600,
				'debug_mode'          => false,
			)
		);
	}
}
register_activation_hook( __FILE__, 'dtb_activate' );

/**
 * Runs on plugin deactivation.
 */
function dtb_deactivate(): void {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'dtb_deactivate' );
