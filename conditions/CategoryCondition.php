<?php
/**
 * Condition: Category Archive.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class CategoryCondition
 *
 * Matches category archive pages, optionally for a specific category.
 */
class CategoryCondition extends AbstractCondition {

	public function get_type(): string {
		return 'category';
	}

	public function get_label(): string {
		return __( 'Category Archive', 'dynamic-theme-builder' );
	}

	public function requires_value(): bool {
		return false;
	}

	public function get_value_type(): string {
		return 'term';
	}

	public function check( array $condition ): bool {
		if ( ! is_category() ) {
			return false;
		}

		$value = absint( $condition['value'] ?? 0 );

		if ( 0 === $value ) {
			return true; // All categories.
		}

		$queried = get_queried_object();

		return ( $queried instanceof \WP_Term && (int) $queried->term_id === $value );
	}
}
