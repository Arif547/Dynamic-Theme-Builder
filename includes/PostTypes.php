<?php
/**
 * Custom Post Type: dtb_template.
 *
 * @package DynamicThemeBuilder\Includes
 */

namespace DynamicThemeBuilder\Includes;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostTypes
 *
 * Registers the dtb_template custom post type.
 */
class PostTypes {

	/**
	 * Register the custom post type.
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = array(
			'name'               => _x( 'Theme Templates', 'post type general name', 'dynamic-theme-builder' ),
			'singular_name'      => _x( 'Theme Template', 'post type singular name', 'dynamic-theme-builder' ),
			'menu_name'          => _x( 'Theme Templates', 'admin menu', 'dynamic-theme-builder' ),
			'name_admin_bar'     => _x( 'Theme Template', 'add new on admin bar', 'dynamic-theme-builder' ),
			'add_new'            => _x( 'Add New', 'template', 'dynamic-theme-builder' ),
			'add_new_item'       => __( 'Add New Template', 'dynamic-theme-builder' ),
			'new_item'           => __( 'New Template', 'dynamic-theme-builder' ),
			'edit_item'          => __( 'Edit Template', 'dynamic-theme-builder' ),
			'view_item'          => __( 'View Template', 'dynamic-theme-builder' ),
			'all_items'          => __( 'All Templates', 'dynamic-theme-builder' ),
			'search_items'       => __( 'Search Templates', 'dynamic-theme-builder' ),
			'parent_item_colon'  => __( 'Parent Templates:', 'dynamic-theme-builder' ),
			'not_found'          => __( 'No templates found.', 'dynamic-theme-builder' ),
			'not_found_in_trash' => __( 'No templates found in Trash.', 'dynamic-theme-builder' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => true,  // Required for Elementor editor preview.
			'show_ui'             => false, // We use our own admin UI.
			'show_in_menu'        => false,
			'query_var'           => true,
			'rewrite'             => array( 'slug' => 'dtb-template' ),
			'capability_type'     => array( 'dtb_template', 'dtb_templates' ),
			'map_meta_cap'        => true,
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => null,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'elementor' ),
			'show_in_rest'        => true,
			'rest_base'           => 'dtb-templates',
		);

		register_post_type( 'dtb_template', $args );
	}

	/**
	 * Get all supported template types.
	 *
	 * @return array<string, string>
	 */
	public static function get_template_types(): array {
		return array(
			'single_post'    => __( 'Single Post', 'dynamic-theme-builder' ),
			'single_page'    => __( 'Single Page', 'dynamic-theme-builder' ),
			'archive'        => __( 'Archive', 'dynamic-theme-builder' ),
			'category'       => __( 'Category Archive', 'dynamic-theme-builder' ),
			'tag'            => __( 'Tag Archive', 'dynamic-theme-builder' ),
			'search'         => __( 'Search Results', 'dynamic-theme-builder' ),
			'author'         => __( 'Author Archive', 'dynamic-theme-builder' ),
			'error_404'      => __( '404 Page', 'dynamic-theme-builder' ),
		);
	}
}
