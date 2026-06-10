<?php
/**
 * Dynamic Tag: Post Title.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostTitleTag
 */
class PostTitleTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-post-title';
	}

	public function get_title(): string {
		return __( 'Post Title', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	protected function register_controls(): void {
		$this->add_control(
			'fallback',
			array(
				'label' => __( 'Fallback', 'dynamic-theme-builder' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
	}

	public function render(): void {
		$post  = $this->get_current_post();
		$title = $post ? get_the_title( $post->ID ) : $this->get_settings( 'fallback' );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_kses_post( $title );
	}
}
