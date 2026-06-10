<?php
/**
 * Global Helper Functions.
 *
 * @package DynamicThemeBuilder\Includes
 */

namespace DynamicThemeBuilder\Includes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Helpers
 *
 * Static utility methods used across the plugin.
 */
class Helpers {

	/**
	 * Get the plugin settings array.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_settings(): array {
		$defaults = array(
			'enable_widgets'      => true,
			'enable_dynamic_tags' => true,
			'performance_mode'    => false,
			'cache_duration'      => 3600,
			'debug_mode'          => false,
		);

		$saved = get_option( 'dtb_settings', array() );
		return wp_parse_args( $saved, $defaults );
	}

	/**
	 * Get a single setting value.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default Default value if not found.
	 * @return mixed
	 */
	public static function get_setting( string $key, mixed $default = null ): mixed {
		$settings = self::get_settings();
		return $settings[ $key ] ?? $default;
	}

	/**
	 * Check if debug mode is enabled.
	 *
	 * @return bool
	 */
	public static function is_debug(): bool {
		return (bool) self::get_setting( 'debug_mode', false );
	}

	/**
	 * Get the configured cache duration in seconds.
	 *
	 * @return int
	 */
	public static function get_cache_duration(): int {
		return (int) self::get_setting( 'cache_duration', 3600 );
	}

	/**
	 * Get all published dtb_template posts.
	 *
	 * @param array<string, mixed> $args Additional WP_Query arguments.
	 * @return \WP_Post[]
	 */
	public static function get_templates( array $args = array() ): array {
		$query_args = wp_parse_args(
			$args,
			array(
				'post_type'      => 'dtb_template',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);

		$query = new \WP_Query( $query_args );
		return $query->posts;
	}

	/**
	 * Get templates filtered by type.
	 *
	 * @param string $type Template type slug.
	 * @return \WP_Post[]
	 */
	public static function get_templates_by_type( string $type ): array {
		return self::get_templates(
			array(
				'meta_query' => array(
					array(
						'key'   => '_dtb_template_type',
						'value' => sanitize_key( $type ),
					),
				),
			)
		);
	}

	/**
	 * Get the Elementor edit URL for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function get_elementor_edit_url( int $post_id ): string {
		return add_query_arg(
			array(
				'post'   => $post_id,
				'action' => 'elementor',
			),
			admin_url( 'post.php' )
		);
	}

	/**
	 * Generate a cache key for the given arguments.
	 *
	 * @param string               $prefix Cache key prefix.
	 * @param array<string, mixed> $args   Arguments to include in key.
	 * @return string
	 */
	public static function cache_key( string $prefix, array $args = array() ): string {
		return 'dtb_' . $prefix . '_' . md5( serialize( $args ) );
	}

	/**
	 * Delete all plugin transients (clear cache).
	 *
	 * @return void
	 */
	public static function clear_cache(): void {
		global $wpdb;
		$wpdb->query(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_dtb_%' OR option_name LIKE '_transient_timeout_dtb_%'"
		);
	}

	/**
	 * Check if Elementor Pro is active.
	 *
	 * @return bool
	 */
	public static function is_elementor_pro_active(): bool {
		return defined( 'ELEMENTOR_PRO_VERSION' );
	}

	/**
	 * Sanitize a template type string.
	 *
	 * @param string $type Raw type string.
	 * @return string
	 */
	public static function sanitize_template_type( string $type ): string {
		$allowed = array_keys( \DynamicThemeBuilder\Includes\PostTypes::get_template_types() );
		return in_array( $type, $allowed, true ) ? $type : 'single_post';
	}

	/**
	 * Log a debug message if debug mode is on.
	 *
	 * @param string $message The message to log.
	 * @param mixed  $data    Optional data to include.
	 * @return void
	 */
	public static function log( string $message, mixed $data = null ): void {
		if ( ! self::is_debug() || ! defined( 'WP_DEBUG_LOG' ) || ! WP_DEBUG_LOG ) {
			return;
		}

		$log = '[DTB] ' . $message;
		if ( null !== $data ) {
			$log .= ' | ' . wp_json_encode( $data );
		}

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( $log );
	}
}
