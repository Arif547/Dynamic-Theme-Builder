<?php
/**
 * Dynamic Tag: ACF Field.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AcfFieldTag
 *
 * Returns an ACF (Advanced Custom Fields) field value.
 * Gracefully degrades when ACF is not active — outputs nothing.
 */
class AcfFieldTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-acf-field';
	}

	public function get_title(): string {
		return __( 'ACF Field', 'dynamic-theme-builder' );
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
			'field_key',
			array(
				'label'       => __( 'ACF Field Key or Name', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'my_field',
			)
		);

		$this->add_control(
			'fallback',
			array(
				'label' => __( 'Fallback', 'dynamic-theme-builder' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
	}

	public function render(): void {
		// Graceful degradation — do nothing if ACF is not available.
		if ( ! function_exists( 'get_field' ) ) {
			echo esc_html( $this->get_settings( 'fallback' ) ?? '' );
			return;
		}

		$post      = $this->get_current_post();
		$field_key = sanitize_text_field( $this->get_settings( 'field_key' ) ?? '' );

		if ( ! $post || empty( $field_key ) ) {
			echo esc_html( $this->get_settings( 'fallback' ) ?? '' );
			return;
		}

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- ACF function.
		$value = get_field( $field_key, $post->ID );

		if ( empty( $value ) ) {
			$value = $this->get_settings( 'fallback' ) ?? '';
		}

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_kses_post( (string) $value );
	}
}
