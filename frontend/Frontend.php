<?php
/**
 * Frontend Hook Registrar.
 *
 * @package DynamicThemeBuilder\Frontend
 */

namespace DynamicThemeBuilder\Frontend;

use DynamicThemeBuilder\Conditions\ConditionsManager;
use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Frontend
 *
 * Wires the frontend template-override engine, body classes,
 * and asset loading. All heavy lifting is delegated to
 * TemplateResolver and TemplateRenderer.
 */
class Frontend {

	/**
	 * Conditions manager.
	 *
	 * @var ConditionsManager
	 */
	private ConditionsManager $conditions;

	/**
	 * Template resolver.
	 *
	 * @var TemplateResolver
	 */
	private TemplateResolver $resolver;

	/**
	 * Template renderer.
	 *
	 * @var TemplateRenderer
	 */
	private TemplateRenderer $renderer;

	/**
	 * Constructor.
	 *
	 * @param ConditionsManager $conditions The conditions manager.
	 */
	public function __construct( ConditionsManager $conditions ) {
		$this->conditions = $conditions;
		$this->resolver   = new TemplateResolver( $conditions );
		$this->renderer   = new TemplateRenderer();
	}

	/**
	 * Filter: template_include
	 *
	 * Intercepts WordPress's template loading and replaces the
	 * active template file with our DTB override when a matching
	 * template is found.
	 *
	 * @param string $template Path to the default template file.
	 * @return string Path to the DTB override template or the original.
	 */
	public function template_include( string $template ): string {
		// Do not override in admin or Elementor editor itself.
		if ( is_admin() ) {
			return $template;
		}

		// Resolve the DTB template for the current request.
		$template_id = $this->resolver->resolve();

		if ( ! $template_id ) {
			return $template;
		}

		Helpers::log( 'Resolved template ID: ' . $template_id . ' for URL: ' . esc_url( home_url( $_SERVER['REQUEST_URI'] ?? '' ) ) );

		// Store the resolved template ID for use by the renderer.
		$this->renderer->set_active_template( $template_id );

		// Pass via global so the shim PHP file can retrieve it without needing
		// a direct reference to this service object.
		$GLOBALS['dtb_active_template_id'] = $template_id; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

		// Return the DTB single.php shim.
		return DTB_PLUGIN_DIR . 'templates/frontend/single.php';
	}

	public function enqueue_assets(): void {
		$settings    = Helpers::get_settings();
		$template_id = $this->resolver->resolve();

		// In performance mode, skip unless a template is active.
		if ( $settings['performance_mode'] && ! $template_id ) {
			return;
		}

		wp_enqueue_style(
			'dtb-frontend',
			DTB_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			DTB_VERSION
		);

		// Enqueue Elementor's CSS file for the resolved template.
		if ( $template_id && class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
			$template_css = new \Elementor\Core\Files\CSS\Post( $template_id );
			$template_css->enqueue();

			// Also enqueue Elementor's CSS for the current queried post if it was built with Elementor.
			$current_post_id = get_the_ID();
			if ( $current_post_id && $current_post_id !== $template_id ) {
				if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( $current_post_id ) ) {
					$post_css = new \Elementor\Core\Files\CSS\Post( $current_post_id );
					$post_css->enqueue();
				}
			}
		}
	}

	/**
	 * Add DTB-specific body classes.
	 *
	 * @param string[] $classes Array of body class names.
	 * @param string[] $class   Array of additional classes from get_body_class().
	 * @return string[]
	 */
	public function body_class( array $classes, array $class ): array {
		$template_id = $this->resolver->resolve();

		if ( $template_id ) {
			$type       = get_post_meta( $template_id, '_dtb_template_type', true );
			$classes[]  = 'dtb-template-active';
			$classes[]  = 'dtb-template-' . sanitize_html_class( $type );
			$classes[]  = 'dtb-template-id-' . absint( $template_id );
		}

		return $classes;
	}

	/**
	 * Enqueue assets inside the Elementor editor preview iframe.
	 *
	 * @return void
	 */
	public function enqueue_editor_assets(): void {
		wp_enqueue_style(
			'dtb-frontend',
			DTB_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			DTB_VERSION
		);
	}

	/**
	 * Enqueue assets in the Elementor editor panel.
	 *
	 * @return void
	 */
	public function enqueue_editor_panel_assets(): void {
		wp_enqueue_script(
			'dtb-editor',
			DTB_PLUGIN_URL . 'assets/js/editor.js',
			array( 'elementor-editor' ),
			DTB_VERSION,
			true
		);

		wp_localize_script(
			'dtb-editor',
			'dtbEditor',
			array(
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
				'nonce'          => wp_create_nonce( 'dtb_admin_nonce' ),
				'previewPostId'  => get_the_ID(),
				'strings'        => array(
					'previewLabel' => __( 'Preview', 'dynamic-theme-builder' ),
				),
			)
		);
	}
}
