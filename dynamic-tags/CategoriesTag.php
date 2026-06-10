<?php
/**
 * Dynamic Tag: Categories.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CategoriesTag
 */
class CategoriesTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-categories';
	}

	public function get_title(): string {
		return __( 'Post Categories', 'dynamic-theme-builder' );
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

		$cats      = get_the_category( $post->ID );
		$separator = $this->get_settings( 'separator' ) ?? ', ';
		$linked    = 'yes' === $this->get_settings( 'linked' );

		if ( empty( $cats ) ) {
			return;
		}

		$parts = array_map(
			static function ( $cat ) use ( $linked ): string {
				if ( $linked ) {
					return '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
				}
				return esc_html( $cat->name );
			},
			$cats
		);

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo implode( esc_html( $separator ), $parts );
	}
}
