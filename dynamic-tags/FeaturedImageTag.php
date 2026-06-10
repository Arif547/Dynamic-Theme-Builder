<?php
/**
 * Dynamic Tag: Featured Image.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class FeaturedImageTag
 */
class FeaturedImageTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-featured-image';
	}

	public function get_title(): string {
		return __( 'Featured Image', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_IMAGE );
	}

	public function render(): void {
		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		$thumbnail_id = get_post_thumbnail_id( $post->ID );

		if ( ! $thumbnail_id ) {
			return;
		}

		$url = wp_get_attachment_image_url( $thumbnail_id, 'full' );

		// Image tags expect output as JSON containing id and url.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_json_encode( array( 'id' => $thumbnail_id, 'url' => $url ) );
	}
}
