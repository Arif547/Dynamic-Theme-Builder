<?php
/**
 * Dynamic Tag: Custom Field (Post Meta).
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CustomFieldTag
 *
 * Returns any WordPress custom field (post meta) by key.
 */
class CustomFieldTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-custom-field';
	}

	public function get_title(): string {
		return __( 'Custom Field', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array(
			self::CAT_TEXT,
			self::CAT_URL,
			self::CAT_NUMBER,
		);
	}

	protected function register_controls(): void {
		$this->add_control(
			'meta_key',
			array(
				'label'       => __( 'Meta Key', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => '_my_custom_field',
			)
		);

		$this->add_control(
			'fallback',
			array(
				'label'       => __( 'Fallback', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => __( 'Default value', 'dynamic-theme-builder' ),
			)
		);
	}

	public function render(): void {
		$post = $this->get_current_post();
		$key  = sanitize_key( $this->get_settings( 'meta_key' ) ?? '' );

		if ( ! $post || empty( $key ) ) {
			echo esc_html( $this->get_settings( 'fallback' ) ?? '' );
			return;
		}

		$value = get_post_meta( $post->ID, $key, true );

		if ( empty( $value ) ) {
			$value = $this->get_settings( 'fallback' ) ?? '';
		}

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_kses_post( (string) $value );
	}
}
