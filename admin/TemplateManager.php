<?php
/**
 * Template Manager — CRUD, list, edit pages.
 *
 * @package DynamicThemeBuilder\Admin
 */

namespace DynamicThemeBuilder\Admin;

use DynamicThemeBuilder\Conditions\ConditionsManager;
use DynamicThemeBuilder\Includes\Helpers;
use DynamicThemeBuilder\Includes\PostTypes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TemplateManager
 *
 * Handles template listing, creation, editing meta boxes, and routing
 * between the template list and the conditions page.
 */
class TemplateManager {

	/**
	 * Conditions manager.
	 *
	 * @var ConditionsManager
	 */
	private ConditionsManager $conditions;

	/**
	 * Constructor.
	 *
	 * @param ConditionsManager $conditions The conditions manager instance.
	 */
	public function __construct( ConditionsManager $conditions ) {
		$this->conditions = $conditions;
	}

	/**
	 * Handle admin redirects and form submissions early on admin_init.
	 *
	 * @return void
	 */
	public function handle_admin_init(): void {
		// Handle "new template" form submission.
		if ( isset( $_POST['dtb_create_template'], $_POST['dtb_create_nonce'] ) ) {
			$this->handle_create_template();
		}

		// Handle missing template_id on conditions page.
		if ( isset( $_GET['page'] ) && 'dtb-conditions' === $_GET['page'] ) {
			$template_id = isset( $_GET['template_id'] ) ? absint( $_GET['template_id'] ) : 0;
			if ( ! $template_id ) {
				wp_safe_redirect( admin_url( 'admin.php?page=dtb-theme-builder' ) );
				exit;
			}
		}
	}

	/**
	 * Render the main Templates page (list or new form).
	 *
	 * @return void
	 */
	public function render_page(): void {
		// Load view.
		$templates = Helpers::get_templates();
		$types     = PostTypes::get_template_types();
		require_once DTB_PLUGIN_DIR . 'templates/admin/template-list.php';
	}

	/**
	 * Render the Conditions sub-page.
	 *
	 * @return void
	 */
	public function render_conditions_page(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$template_id = isset( $_GET['template_id'] ) ? absint( $_GET['template_id'] ) : 0;

		$template   = get_post( $template_id );
		$conditions = $this->conditions->get_template_conditions( $template_id );
		$all        = $this->conditions->get_all_registered();
		$types      = PostTypes::get_template_types();

		require_once DTB_PLUGIN_DIR . 'templates/admin/conditions.php';
	}

	/**
	 * Handle the POST request to create a new template.
	 *
	 * @return void
	 */
	private function handle_create_template(): void {
		if ( ! current_user_can( 'create_dtb_templates' ) ) {
			wp_die( esc_html__( 'You do not have permission to create templates.', 'dynamic-theme-builder' ) );
		}

		check_admin_referer( 'dtb_create_template', 'dtb_create_nonce' );

		$title = isset( $_POST['template_title'] )
			? sanitize_text_field( wp_unslash( $_POST['template_title'] ) )
			: __( 'New Template', 'dynamic-theme-builder' );

		$type = isset( $_POST['template_type'] )
			? Helpers::sanitize_template_type( sanitize_key( wp_unslash( $_POST['template_type'] ) ) )
			: 'single_post';

		$post_id = wp_insert_post(
			array(
				'post_title'  => $title,
				'post_type'   => 'dtb_template',
				'post_status' => 'publish',
				'meta_input'  => array(
					'_dtb_template_type'     => $type,
					'_dtb_template_priority' => 10,
				),
			)
		);

		if ( is_wp_error( $post_id ) ) {
			wp_die( esc_html( $post_id->get_error_message() ) );
		}

		// Redirect to Elementor editor.
		wp_safe_redirect( Helpers::get_elementor_edit_url( $post_id ) );
		exit;
	}

	/**
	 * Get all template data with parsed meta for the list view.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function get_templates_with_meta(): array {
		$templates = Helpers::get_templates();
		$types     = PostTypes::get_template_types();
		$result    = array();

		foreach ( $templates as $template ) {
			$type_slug   = get_post_meta( $template->ID, '_dtb_template_type', true );
			$conditions  = $this->conditions->get_template_conditions( $template->ID );
			$priority    = (int) get_post_meta( $template->ID, '_dtb_template_priority', true );

			$result[] = array(
				'id'             => $template->ID,
				'title'          => $template->post_title,
				'type_slug'      => $type_slug ?: 'single_post',
				'type_label'     => $types[ $type_slug ] ?? __( 'Unknown', 'dynamic-theme-builder' ),
				'priority'       => $priority ?: 10,
				'conditions'     => $conditions,
				'conditions_count' => count( $conditions ),
				'status'         => $template->post_status,
				'edit_url'       => get_edit_post_link( $template->ID ),
				'elementor_url'  => Helpers::get_elementor_edit_url( $template->ID ),
				'conditions_url' => admin_url( 'admin.php?page=dtb-conditions&template_id=' . $template->ID ),
				'date'           => get_the_date( 'Y-m-d', $template ),
			);
		}

		return $result;
	}
}
