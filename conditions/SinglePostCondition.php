<?php
/**
 * Condition: Specific Post.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SinglePostCondition
 *
 * Matches a specific post by ID.
 */
class SinglePostCondition extends AbstractCondition {

	public function get_type(): string {
		return 'single_post';
	}

	public function get_label(): string {
		return __( 'Specific Post', 'dynamic-theme-builder' );
	}

	public function requires_value(): bool {
		return true;
	}

	public function get_value_type(): string {
		return 'post';
	}

	public function check( array $condition ): bool {
		if ( ! is_singular( 'post' ) ) {
			return false;
		}

		$value = absint( $condition['value'] ?? 0 );

		// If no specific value set, match all posts.
		if ( 0 === $value ) {
			return true;
		}

		return get_the_ID() === $value;
	}
}
