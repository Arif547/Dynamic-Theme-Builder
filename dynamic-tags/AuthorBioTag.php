<?php
/**
 * Dynamic Tag: Author Bio.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AuthorBioTag
 */
class AuthorBioTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-author-bio';
	}

	public function get_title(): string {
		return __( 'Author Bio', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	public function render(): void {
		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		$bio = get_the_author_meta( 'description', (int) $post->post_author );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_kses_post( $bio );
	}
}
