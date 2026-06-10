<?php
/**
 * Template Renderer — render an Elementor template and inject context.
 *
 * @package DynamicThemeBuilder\Frontend
 */

namespace DynamicThemeBuilder\Frontend;

use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TemplateRenderer
 *
 * Renders a DTB template post using Elementor's frontend renderer.
 * Maintains the active template ID so the frontend shim can call render().
 */
class TemplateRenderer {

	/**
	 * The active template post ID.
	 *
	 * @var int
	 */
	private int $active_template_id = 0;

	/**
	 * Set the template ID to be rendered.
	 *
	 * @param int $template_id The template post ID.
	 * @return void
	 */
	public function set_active_template( int $template_id ): void {
		$this->active_template_id = $template_id;
	}

	/**
	 * Get the active template ID.
	 *
	 * @return int
	 */
	public function get_active_template_id(): int {
		return $this->active_template_id;
	}

	/**
	 * Render the active DTB template.
	 *
	 * Outputs the full HTML for the current page using Elementor's
	 * frontend rendering pipeline.
	 *
	 * @return void
	 */
	public function render(): void {
		if ( ! $this->active_template_id ) {
			return;
		}

		$template_id = $this->active_template_id;

		// Use Elementor's frontend renderer.
		if ( class_exists( '\Elementor\Plugin' ) ) {
			$content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true );

			if ( ! empty( $content ) ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo $content;
				return;
			}
		}

		// Fallback: post content.
		$post = get_post( $template_id );
		if ( $post ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo apply_filters( 'the_content', $post->post_content );
		}
	}

	/**
	 * Get rendered output as a string.
	 *
	 * @return string
	 */
	public function get_rendered(): string {
		ob_start();
		$this->render();
		return ob_get_clean() ?: '';
	}
}
