<?php
/**
 * Dynamic Tag: Post Excerpt.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostExcerptTag
 */
class PostExcerptTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-post-excerpt';
	}

	public function get_title(): string {
		return __( 'Post Excerpt', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	protected function register_controls(): void {
		$this->add_control(
			'length',
			array(
				'label'   => __( 'Word Length', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 55,
			)
		);
	}

	public function render(): void {
		$post   = $this->get_current_post();
		$length = absint( $this->get_settings( 'length' ) ?: 55 );

		if ( ! $post ) {
			return;
		}

		$excerpt = $post->post_excerpt ?: wp_trim_words( $post->post_content, $length, '&hellip;' );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_kses_post( $excerpt );
	}
}
