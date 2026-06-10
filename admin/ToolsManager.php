<?php
/**
 * Tools Manager — Import / Export.
 *
 * @package DynamicThemeBuilder\Admin
 */

namespace DynamicThemeBuilder\Admin;

use DynamicThemeBuilder\Includes\Helpers;
use DynamicThemeBuilder\Includes\PostTypes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ToolsManager
 *
 * Handles the Tools admin page including template import/export.
 */
class ToolsManager {

	/**
	 * Render the Tools page.
	 *
	 * @return void
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'edit_dtb_templates' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'dynamic-theme-builder' ) );
		}

		$message = '';

		// Handle import.
		if ( isset( $_POST['dtb_import_nonce'] ) ) {
			$message = $this->handle_import();
		}

		// Handle clear cache.
		if ( isset( $_POST['dtb_clear_cache_nonce'] ) ) {
			check_admin_referer( 'dtb_clear_cache', 'dtb_clear_cache_nonce' );
			Helpers::clear_cache();
			$message = array( 'type' => 'success', 'text' => __( 'Cache cleared successfully.', 'dynamic-theme-builder' ) );
		}

		require_once DTB_PLUGIN_DIR . 'templates/admin/tools.php';
	}

	/**
	 * Export a template as a JSON file. Called by AJAX.
	 *
	 * @param int $template_id Template post ID.
	 * @return array<string, mixed>|false Export data array or false on error.
	 */
	public function export_template( int $template_id ): array|false {
		$post = get_post( $template_id );

		if ( ! $post || 'dtb_template' !== $post->post_type ) {
			return false;
		}

		// Get Elementor data.
		$elementor_data = get_post_meta( $template_id, '_elementor_data', true );
		$page_settings  = get_post_meta( $template_id, '_elementor_page_settings', true );
		$template_type  = get_post_meta( $template_id, '_dtb_template_type', true );
		$priority       = get_post_meta( $template_id, '_dtb_template_priority', true );
		$conditions     = get_post_meta( $template_id, '_dtb_conditions', true );

		return array(
			'version'        => DTB_VERSION,
			'export_date'    => gmdate( 'Y-m-d H:i:s' ),
			'post_title'     => $post->post_title,
			'template_type'  => $template_type,
			'priority'       => $priority,
			'conditions'     => $conditions,
			'elementor_data' => $elementor_data,
			'page_settings'  => $page_settings,
		);
	}

	/**
	 * Handle template import from JSON file upload.
	 *
	 * @return array<string, string>
	 */
	private function handle_import(): array {
		if ( ! current_user_can( 'create_dtb_templates' ) ) {
			return array( 'type' => 'error', 'text' => __( 'Insufficient permissions.', 'dynamic-theme-builder' ) );
		}

		check_admin_referer( 'dtb_import_template', 'dtb_import_nonce' );

		if ( empty( $_FILES['import_file']['tmp_name'] ) ) {
			return array( 'type' => 'error', 'text' => __( 'No file uploaded.', 'dynamic-theme-builder' ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$file_contents = file_get_contents( $_FILES['import_file']['tmp_name'] );

		if ( false === $file_contents ) {
			return array( 'type' => 'error', 'text' => __( 'Could not read the uploaded file.', 'dynamic-theme-builder' ) );
		}

		$data = json_decode( $file_contents, true );

		if ( ! is_array( $data ) || empty( $data['elementor_data'] ) ) {
			return array( 'type' => 'error', 'text' => __( 'Invalid template file format.', 'dynamic-theme-builder' ) );
		}

		$post_id = wp_insert_post(
			array(
				'post_title'  => sanitize_text_field( $data['post_title'] ?? __( 'Imported Template', 'dynamic-theme-builder' ) ),
				'post_type'   => 'dtb_template',
				'post_status' => 'publish',
				'meta_input'  => array(
					'_dtb_template_type'     => Helpers::sanitize_template_type( $data['template_type'] ?? 'single_post' ),
					'_dtb_template_priority' => absint( $data['priority'] ?? 10 ),
					'_dtb_conditions'        => is_array( $data['conditions'] ) ? $data['conditions'] : array(),
					'_elementor_data'        => $data['elementor_data'],
					'_elementor_page_settings' => $data['page_settings'] ?? array(),
					'_elementor_edit_mode'   => 'builder',
				),
			)
		);

		if ( is_wp_error( $post_id ) ) {
			return array( 'type' => 'error', 'text' => $post_id->get_error_message() );
		}

		return array(
			'type' => 'success',
			'text' => sprintf(
				/* translators: %s: Template title */
				__( 'Template "%s" imported successfully.', 'dynamic-theme-builder' ),
				esc_html( get_the_title( $post_id ) )
			),
		);
	}
}
