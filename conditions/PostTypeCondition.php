<?php
/**
 * Condition: Custom Post Type Singles.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostTypeCondition
 *
 * Matches singles of any registered public custom post type.
 */
class PostTypeCondition extends AbstractCondition {

	public function get_type(): string {
		return 'post_type';
	}

	public function get_label(): string {
		return __( 'Specific Post Type', 'dynamic-theme-builder' );
	}

	public function requires_value(): bool {
		return true;
	}

	public function get_value_type(): string {
		return 'post_type';
	}

	/**
	 * Get all public post types as options.
	 *
	 * @return array<string, string>
	 */
	public function get_sub_options(): array {
		$post_types = get_post_types(
			array(
				'public'   => true,
				'_builtin' => false,
			),
			'objects'
		);

		$options = array();
		foreach ( $post_types as $pt ) {
			$options[ $pt->name ] = $pt->labels->singular_name;
		}

		return $options;
	}

	public function check( array $condition ): bool {
		$sub_type = sanitize_key( $condition['sub_type'] ?? '' );

		if ( empty( $sub_type ) ) {
			// Any CPT single.
			return is_singular() && ! is_singular( array( 'post', 'page', 'attachment' ) );
		}

		return is_singular( $sub_type );
	}
}
