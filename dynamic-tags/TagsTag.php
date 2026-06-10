<?php
/**
 * Dynamic Tag: Tags (Post Tags).
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TagsTag
 */
class TagsTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-tags';
	}

	public function get_title(): string {
		return __( 'Post Tags', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	protected function register_controls(): void {
		$this->add_control(
			'separator',
			array(
				'label'   => __( 'Separator', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => ', ',
			)
		);

		$this->add_control(
			'linked',
			array(
				'label'        => __( 'With Links', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
	}

	public function render(): void {
		$post = $this->get_current_post();

		if ( ! $post ) {
			return;
		}

		$tags      = get_the_tags( $post->ID );
		$separator = $this->get_settings( 'separator' ) ?? ', ';
		$linked    = 'yes' === $this->get_settings( 'linked' );

		if ( ! $tags || is_wp_error( $tags ) ) {
			return;
		}

		$parts = array_map(
			static function ( $tag ) use ( $linked ): string {
				if ( $linked ) {
					return '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a>';
				}
				return esc_html( $tag->name );
			},
			$tags
		);

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo implode( esc_html( $separator ), $parts );
	}
}
