<?php
/**
 * Dynamic Tag: Author Name.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AuthorNameTag
 */
class AuthorNameTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-author-name';
	}

	public function get_title(): string {
		return __( 'Author Name', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	public function render(): void {
		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		echo esc_html( get_the_author_meta( 'display_name', (int) $post->post_author ) );
	}
}
