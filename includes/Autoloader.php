<?php
/**
 * PSR-4 Autoloader for Dynamic Theme Builder.
 *
 * Maps the plugin's namespace structure to the filesystem without
 * requiring Composer to be run on the server.
 *
 * @package DynamicThemeBuilder
 */

namespace DynamicThemeBuilder;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Autoloader
 *
 * Registers a PSR-4 compliant autoloader for the plugin's namespaces.
 */
class Autoloader {

	/**
	 * Namespace-to-directory map.
	 *
	 * @var array<string, string>
	 */
	private static array $namespace_map = array();

	/**
	 * Register the autoloader and all namespace prefixes.
	 *
	 * @return void
	 */
	public static function register(): void {
		self::$namespace_map = array(
			// Root namespace classes (Plugin, ServiceContainer, Loader, Autoloader).
			'DynamicThemeBuilder\\'              => DTB_PLUGIN_DIR . 'includes' . DIRECTORY_SEPARATOR,
			// Includes sub-namespace (PostTypes, Capabilities, Helpers, i18n).
			'DynamicThemeBuilder\\Includes\\'    => DTB_PLUGIN_DIR . 'includes' . DIRECTORY_SEPARATOR,
			// Feature namespaces.
			'DynamicThemeBuilder\\Admin\\'       => DTB_PLUGIN_DIR . 'admin' . DIRECTORY_SEPARATOR,
			'DynamicThemeBuilder\\Frontend\\'    => DTB_PLUGIN_DIR . 'frontend' . DIRECTORY_SEPARATOR,
			'DynamicThemeBuilder\\Conditions\\'  => DTB_PLUGIN_DIR . 'conditions' . DIRECTORY_SEPARATOR,
			'DynamicThemeBuilder\\Widgets\\'     => DTB_PLUGIN_DIR . 'widgets' . DIRECTORY_SEPARATOR,
			'DynamicThemeBuilder\\DynamicTags\\' => DTB_PLUGIN_DIR . 'dynamic-tags' . DIRECTORY_SEPARATOR,
		);

		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	/**
	 * Load a class file based on its fully-qualified name.
	 *
	 * @param string $class The fully-qualified class name.
	 * @return void
	 */
	public static function load( string $class ): void {
		// Sort by longest prefix first for correct matching.
		$map = self::$namespace_map;
		uksort(
			$map,
			static function ( string $a, string $b ): int {
				return strlen( $b ) - strlen( $a );
			}
		);

		foreach ( $map as $prefix => $base_dir ) {
			$len = strlen( $prefix );

			// Check if the class uses this namespace prefix.
			if ( strncmp( $prefix, $class, $len ) !== 0 ) {
				continue;
			}

			// Get the relative class name after the prefix.
			$relative_class = substr( $class, $len );

			// Replace namespace separators with directory separators.
			$file = $base_dir . str_replace( '\\', DIRECTORY_SEPARATOR, $relative_class ) . '.php';

			if ( file_exists( $file ) ) {
				require_once $file;
				return;
			}
		}
	}
}

// Self-register immediately on inclusion.
Autoloader::register();
