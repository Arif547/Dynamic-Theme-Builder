<?php
/**
 * Dynamic Tag: Post Content.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostContentTag
 */
class PostContentTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-post-content';
	}

	public function get_title(): string {
		return __( 'Post Content', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	public function render(): void {
		$post    = $this->get_current_post();
		$content = $post ? apply_filters( 'the_content', $post->post_content ) : '';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $content;
	}
}
