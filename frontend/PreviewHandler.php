<?php
/**
 * Preview Handler — set up the correct WP context inside the Elementor editor.
 *
 * @package DynamicThemeBuilder\Frontend
 */

namespace DynamicThemeBuilder\Frontend;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PreviewHandler
 *
 * When a dtb_template is opened in the Elementor editor, this class
 * sets up the preview context so dynamic widgets display real data.
 *
 * It reads the `dtb_preview_id` query parameter and swaps the global
 * $post with the preview post so widgets like PostTitle, PostContent
 * etc. resolve against actual content.
 */
class PreviewHandler {

	/**
	 * The preview post object.
	 *
	 * @var \WP_Post|null
	 */
	private static ?\WP_Post $preview_post = null;

	/**
	 * Set up preview context.
	 *
	 * Called on `wp_loaded` to initialize preview data for Elementor.
	 *
	 * @return void
	 */
	public static function setup(): void {
		// Only run if we are in Elementor editor, preview, or an Elementor AJAX/REST request.
		$is_elementor_ajax   = ( defined( 'DOING_AJAX' ) && DOING_AJAX && isset( $_POST['action'] ) && strpos( $_POST['action'], 'elementor' ) !== false );
		$is_elementor_editor = isset( $_GET['elementor-preview'] ) || isset( $_GET['preview_id'] ) || isset( $_GET['post'] ) || ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], 'elementor' ) !== false );

		if ( ! $is_elementor_editor && ! $is_elementor_ajax ) {
			return;
		}

		$template_id = 0;
		if ( isset( $_GET['post'] ) ) {
			$template_id = absint( $_GET['post'] );
		} elseif ( isset( $_GET['preview_id'] ) ) {
			$template_id = absint( $_GET['preview_id'] );
		} elseif ( isset( $_POST['editor_post_id'] ) ) {
			$template_id = absint( $_POST['editor_post_id'] );
		} elseif ( isset( $_POST['post_id'] ) ) {
			$template_id = absint( $_POST['post_id'] );
		}

		$preview_id = 0;

		if ( $template_id ) {
			$page_settings = get_post_meta( $template_id, '_elementor_page_settings', true );
			if ( is_array( $page_settings ) ) {
				if ( ! empty( $page_settings['dtb_preview_custom_id'] ) ) {
					$preview_id = absint( $page_settings['dtb_preview_custom_id'] );
				} elseif ( ! empty( $page_settings['dtb_preview_post_id'] ) ) {
					$preview_id = absint( $page_settings['dtb_preview_post_id'] );
				}
			}
		}

		// Fallback to URL parameter.
		if ( ! $preview_id ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$preview_id = absint( $_GET['dtb_preview_id'] ?? 0 );
		}

		// Fallback to the most recent published post.
		if ( ! $preview_id ) {
			$recent = get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'no_found_rows'  => true,
				)
			);

			if ( ! empty( $recent ) ) {
				$preview_id = $recent[0]->ID;
			}
		}

		if ( $preview_id ) {
			$post = get_post( $preview_id );
			if ( $post ) {
				self::$preview_post = $post;
			}
		}
	}

	/**
	 * Get the current preview post.
	 *
	 * @return \WP_Post|null
	 */
	public static function get_preview_post(): ?\WP_Post {
		return self::$preview_post;
	}

	/**
	 * Get the preview post ID.
	 *
	 * @return int
	 */
	public static function get_preview_post_id(): int {
		return self::$preview_post ? self::$preview_post->ID : 0;
	}
}
