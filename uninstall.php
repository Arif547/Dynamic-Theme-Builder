<?php
/**
 * Uninstall script for Dynamic Theme Builder.
 *
 * This file is called by WordPress when the plugin is uninstalled (deleted).
 * It removes all plugin data from the database.
 *
 * @package DynamicThemeBuilder
 */

// Prevent direct access.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

/**
 * Delete all dtb_template posts and their meta.
 */
$template_posts = get_posts(
	array(
		'post_type'      => 'dtb_template',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	)
);

if ( ! empty( $template_posts ) ) {
	foreach ( $template_posts as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}
}

/**
 * Delete all plugin options.
 */
delete_option( 'dtb_settings' );
delete_option( 'dtb_version' );

/**
 * Delete all transient caches set by the plugin.
 */
$wpdb->query(
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_dtb_%' OR option_name LIKE '_transient_timeout_dtb_%'"
);

/**
 * Clear user meta set by the plugin, if any.
 */
$wpdb->query(
	"DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'dtb_%'"
);
