<?php
/**
 * Admin Menu and Page Router.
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
 * Class Admin
 *
 * Manages the admin menu, page routing, asset enqueueing, and action links.
 */
class Admin {

	/**
	 * Conditions manager.
	 *
	 * @var ConditionsManager
	 */
	private ConditionsManager $conditions;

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
	 * Tools manager.
	 *
	 * @var ToolsManager
	 */
	private ToolsManager $tools_manager;

	/**
	 * Ajax handler.
	 *
	 * @var Ajax
	 */
	private Ajax $ajax;

	/**
	 * Constructor.
	 *
	 * @param ConditionsManager $conditions The conditions manager.
	 */
	public function __construct( ConditionsManager $conditions ) {
		$this->conditions       = $conditions;
		$this->template_manager = new TemplateManager( $conditions );
		$this->settings_manager = new SettingsManager();
		$this->tools_manager    = new ToolsManager();
		$this->ajax             = new Ajax( $this->template_manager, $this->settings_manager );
	}

	/**
	 * Register all admin menu pages.
	 *
	 * @return void
	 */
	public function add_menu_pages(): void {
		// Top-level menu item.
		add_menu_page(
			__( 'Theme Builder', 'dynamic-theme-builder' ),
			__( 'Theme Builder', 'dynamic-theme-builder' ),
			'edit_dtb_templates',
			'dtb-theme-builder',
			array( $this->template_manager, 'render_page' ),
			'dashicons-layout',
			58
		);

		// Templates sub-menu (same as top).
		add_submenu_page(
			'dtb-theme-builder',
			__( 'Templates', 'dynamic-theme-builder' ),
			__( 'Templates', 'dynamic-theme-builder' ),
			'edit_dtb_templates',
			'dtb-theme-builder',
			array( $this->template_manager, 'render_page' )
		);

		// Conditions sub-menu.
		add_submenu_page(
			'dtb-theme-builder',
			__( 'Conditions', 'dynamic-theme-builder' ),
			__( 'Conditions', 'dynamic-theme-builder' ),
			'edit_dtb_templates',
			'dtb-conditions',
			array( $this->template_manager, 'render_conditions_page' )
		);

		// Settings sub-menu.
		add_submenu_page(
			'dtb-theme-builder',
			__( 'Settings', 'dynamic-theme-builder' ),
			__( 'Settings', 'dynamic-theme-builder' ),
			'manage_options',
			'dtb-settings',
			array( $this->settings_manager, 'render_page' )
		);

		// Tools sub-menu.
		add_submenu_page(
			'dtb-theme-builder',
			__( 'Tools', 'dynamic-theme-builder' ),
			__( 'Tools', 'dynamic-theme-builder' ),
			'edit_dtb_templates',
			'dtb-tools',
			array( $this->tools_manager, 'render_page' )
		);
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook_suffix The current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		// Only enqueue on our own pages.
		$our_pages = array(
			'toplevel_page_dtb-theme-builder',
			'theme-builder_page_dtb-conditions',
			'theme-builder_page_dtb-settings',
			'theme-builder_page_dtb-tools',
		);

		if ( ! in_array( $hook_suffix, $our_pages, true ) ) {
			return;
		}

		wp_enqueue_style(
			'dtb-admin',
			DTB_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			DTB_VERSION
		);

		wp_enqueue_script(
			'dtb-admin',
			DTB_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'wp-util' ),
			DTB_VERSION,
			true
		);

		wp_localize_script(
			'dtb-admin',
			'dtbAdmin',
			array(
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
				'nonce'          => wp_create_nonce( 'dtb_admin_nonce' ),
				'templateTypes'  => PostTypes::get_template_types(),
				'strings'        => array(
					'confirmDelete'    => __( 'Are you sure you want to delete this template? This cannot be undone.', 'dynamic-theme-builder' ),
					'saving'           => __( 'Saving...', 'dynamic-theme-builder' ),
					'saved'            => __( 'Saved!', 'dynamic-theme-builder' ),
					'error'            => __( 'An error occurred. Please try again.', 'dynamic-theme-builder' ),
					'duplicating'      => __( 'Duplicating...', 'dynamic-theme-builder' ),
					'duplicated'       => __( 'Template duplicated!', 'dynamic-theme-builder' ),
				),
			)
		);
	}

	/**
	 * Add action links on the plugin list page.
	 *
	 * @param array<string, string> $links Existing action links.
	 * @return array<string, string>
	 */
	public function plugin_action_links( array $links ): array {
		$custom_links = array(
			'theme_builder' => '<a href="' . esc_url( admin_url( 'admin.php?page=dtb-theme-builder' ) ) . '">' . esc_html__( 'Theme Builder', 'dynamic-theme-builder' ) . '</a>',
			'settings'      => '<a href="' . esc_url( admin_url( 'admin.php?page=dtb-settings' ) ) . '">' . esc_html__( 'Settings', 'dynamic-theme-builder' ) . '</a>',
		);

		return array_merge( $custom_links, $links );
	}

	/**
	 * Add "Edit with Elementor" row action on template posts.
	 *
	 * @param array<string, string> $actions Current row actions.
	 * @param \WP_Post              $post    The post object.
	 * @return array<string, string>
	 */
	public function add_elementor_edit_link( array $actions, \WP_Post $post ): array {
		if ( 'dtb_template' !== $post->post_type ) {
			return $actions;
		}

		$actions['elementor'] = '<a href="' . esc_url( Helpers::get_elementor_edit_url( $post->ID ) ) . '">' . esc_html__( 'Edit with Elementor', 'dynamic-theme-builder' ) . '</a>';

		return $actions;
	}

	/**
	 * Handle admin init actions (like form submissions or early redirects).
	 *
	 * @return void
	 */
	public function handle_admin_init(): void {
		$this->template_manager->handle_admin_init();
	}

	/**
	 * Proxy AJAX handlers to the Ajax class.
	 */
	public function handle_save_conditions_ajax(): void {
		$this->ajax->save_conditions();
	}

	public function handle_duplicate_ajax(): void {
		$this->ajax->duplicate_template();
	}

	public function handle_delete_ajax(): void {
		$this->ajax->delete_template();
	}

	public function handle_export_ajax(): void {
		$this->ajax->export_template();
	}

	public function handle_import_ajax(): void {
		$this->ajax->import_template();
	}

	public function handle_search_posts_ajax(): void {
		$this->ajax->search_posts();
	}
}
