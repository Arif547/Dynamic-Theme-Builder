<?php
/**
 * Admin AJAX Handlers.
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
 * Class Ajax
 *
 * Handles all wp_ajax_ requests for the Theme Builder admin.
 */
class Ajax {

	/**
	 * Template manager.
	 *
	 * @var TemplateManager
	 */
	private TemplateManager $template_manager;

	/**
	 * Settings manager.
	 *
	 * @var SettingsManager
	 */
	private SettingsManager $settings_manager;

	/**
	 * Constructor.
	 *
	 * @param TemplateManager $template_manager Template manager.
	 * @param SettingsManager $settings_manager Settings manager.
	 */
	public function __construct( TemplateManager $template_manager, SettingsManager $settings_manager ) {
		$this->template_manager = $template_manager;
		$this->settings_manager = $settings_manager;
	}

	/**
	 * Verify nonce and capability, then return or die.
	 *
	 * @param string $cap Required capability.
	 * @return void
	 */
	private function verify( string $cap = 'edit_dtb_templates' ): void {
		if ( ! check_ajax_referer( 'dtb_admin_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'dynamic-theme-builder' ) ), 403 );
		}

		if ( ! current_user_can( $cap ) ) {
			wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'dynamic-theme-builder' ) ), 403 );
		}
	}

	/**
	 * Save display conditions for a template.
	 *
	 * @return void
	 */
	public function save_conditions(): void {
		$this->verify();

		$template_id = absint( $_POST['template_id'] ?? 0 );

		if ( ! $template_id || 'dtb_template' !== get_post_type( $template_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid template.', 'dynamic-theme-builder' ) ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw_conditions = $_POST['conditions'] ?? array();

		if ( ! is_array( $raw_conditions ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid conditions data.', 'dynamic-theme-builder' ) ) );
		}

		// Sanitize each condition.
		$conditions = array_map(
			function ( array $condition ): array {
				return array(
					'type'      => sanitize_key( $condition['type'] ?? '' ),
					'operator'  => in_array( $condition['operator'] ?? 'include', array( 'include', 'exclude' ), true ) ? $condition['operator'] : 'include',
					'sub_type'  => sanitize_key( $condition['sub_type'] ?? '' ),
					'value'     => absint( $condition['value'] ?? 0 ),
				);
			},
			$raw_conditions
		);

		// Save priority.
		$priority = absint( $_POST['priority'] ?? 10 );
		update_post_meta( $template_id, '_dtb_template_priority', $priority );
		update_post_meta( $template_id, '_dtb_conditions', $conditions );

		// Clear resolver cache.
		Helpers::clear_cache();

		wp_send_json_success( array( 'message' => __( 'Conditions saved.', 'dynamic-theme-builder' ) ) );
	}

	/**
	 * Duplicate a template post.
	 *
	 * @return void
	 */
	public function duplicate_template(): void {
		$this->verify( 'create_dtb_templates' );

		$template_id = absint( $_POST['template_id'] ?? 0 );
		$original    = get_post( $template_id );

		if ( ! $original || 'dtb_template' !== $original->post_type ) {
			wp_send_json_error( array( 'message' => __( 'Template not found.', 'dynamic-theme-builder' ) ) );
		}

		// Create duplicate post.
		$new_id = wp_insert_post(
			array(
				'post_title'   => $original->post_title . ' ' . __( '(Copy)', 'dynamic-theme-builder' ),
				'post_type'    => 'dtb_template',
				'post_status'  => 'publish',
				'post_author'  => get_current_user_id(),
				'post_content' => $original->post_content,
			)
		);

		if ( is_wp_error( $new_id ) ) {
			wp_send_json_error( array( 'message' => $new_id->get_error_message() ) );
		}

		// Copy all meta.
		$meta_keys = array(
			'_dtb_template_type',
			'_dtb_template_priority',
			'_dtb_conditions',
			'_elementor_data',
			'_elementor_page_settings',
			'_elementor_edit_mode',
			'_elementor_css',
		);

		foreach ( $meta_keys as $key ) {
			$value = get_post_meta( $template_id, $key, true );
			if ( '' !== $value ) {
				update_post_meta( $new_id, $key, $value );
			}
		}

		wp_send_json_success(
			array(
				'message'     => __( 'Template duplicated successfully.', 'dynamic-theme-builder' ),
				'redirect_url' => admin_url( 'admin.php?page=dtb-theme-builder' ),
			)
		);
	}

	/**
	 * Delete a template post.
	 *
	 * @return void
	 */
	public function delete_template(): void {
		$this->verify( 'delete_dtb_templates' );

		$template_id = absint( $_POST['template_id'] ?? 0 );

		if ( ! $template_id || 'dtb_template' !== get_post_type( $template_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Template not found.', 'dynamic-theme-builder' ) ) );
		}

		$deleted = wp_delete_post( $template_id, true );

		if ( ! $deleted ) {
			wp_send_json_error( array( 'message' => __( 'Could not delete template.', 'dynamic-theme-builder' ) ) );
		}

		Helpers::clear_cache();
		wp_send_json_success( array( 'message' => __( 'Template deleted.', 'dynamic-theme-builder' ) ) );
	}

	/**
	 * Export a template as JSON.
	 *
	 * @return void
	 */
	public function export_template(): void {
		$this->verify();

		$template_id = absint( $_GET['template_id'] ?? ( $_POST['template_id'] ?? 0 ) );

		$tools  = new ToolsManager();
		$export = $tools->export_template( $template_id );

		if ( false === $export ) {
			wp_send_json_error( array( 'message' => __( 'Export failed.', 'dynamic-theme-builder' ) ) );
		}

		$filename = 'dtb-template-' . $template_id . '-' . gmdate( 'Y-m-d' ) . '.json';
		header( 'Content-Description: File Transfer' );
		header( 'Content-Disposition: attachment; filename=' . $filename );
		header( 'Content-Type: application/json; charset=utf-8' );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_json_encode( $export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
		exit;
	}

	/**
	 * Import a template from JSON file (multipart).
	 *
	 * @return void
	 */
	public function import_template(): void {
		$this->verify( 'create_dtb_templates' );

		if ( empty( $_FILES['file']['tmp_name'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No file provided.', 'dynamic-theme-builder' ) ) );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$file_contents = file_get_contents( $_FILES['file']['tmp_name'] );
		$data          = json_decode( $file_contents, true );

		if ( ! is_array( $data ) || empty( $data['elementor_data'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid template file.', 'dynamic-theme-builder' ) ) );
		}

		$post_id = wp_insert_post(
			array(
				'post_title'  => sanitize_text_field( $data['post_title'] ?? 'Imported Template' ),
				'post_type'   => 'dtb_template',
				'post_status' => 'publish',
				'meta_input'  => array(
					'_dtb_template_type'       => Helpers::sanitize_template_type( $data['template_type'] ?? 'single_post' ),
					'_dtb_template_priority'   => absint( $data['priority'] ?? 10 ),
					'_dtb_conditions'          => is_array( $data['conditions'] ) ? $data['conditions'] : array(),
					'_elementor_data'          => $data['elementor_data'],
					'_elementor_page_settings' => $data['page_settings'] ?? array(),
					'_elementor_edit_mode'     => 'builder',
				),
			)
		);

		if ( is_wp_error( $post_id ) ) {
			wp_send_json_error( array( 'message' => $post_id->get_error_message() ) );
		}

		wp_send_json_success(
			array(
				'message'      => __( 'Template imported successfully.', 'dynamic-theme-builder' ),
				'template_id'  => $post_id,
				'elementor_url' => Helpers::get_elementor_edit_url( $post_id ),
			)
		);
	}

	/**
	 * Search posts/pages for condition value selectors.
	 *
	 * @return void
	 */
	public function search_posts(): void {
		$this->verify();

		$search    = sanitize_text_field( wp_unslash( $_POST['search'] ?? '' ) );
		$post_type = sanitize_key( wp_unslash( $_POST['post_type'] ?? 'post' ) );

		$posts = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				's'              => $search,
				'posts_per_page' => 20,
				'no_found_rows'  => true,
			)
		);

		$results = array_map(
			static function ( \WP_Post $p ): array {
				return array(
					'id'   => $p->ID,
					'text' => $p->post_title,
				);
			},
			$posts
		);

		wp_send_json_success( array( 'results' => $results ) );
	}
}
