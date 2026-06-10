<?php
/**
 * Condition: Specific Page.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SinglePageCondition
 *
 * Matches a specific page by ID.
 */
class SinglePageCondition extends AbstractCondition {

	public function get_type(): string {
		return 'single_page';
	}

	public function get_label(): string {
		return __( 'Specific Page', 'dynamic-theme-builder' );
	}

	public function requires_value(): bool {
		return true;
	}

	public function get_value_type(): string {
		return 'page';
	}

	public function check( array $condition ): bool {
		if ( ! is_singular( 'page' ) ) {
			return false;
		}

		$value = absint( $condition['value'] ?? 0 );

		if ( 0 === $value ) {
			return true;
		}

		return get_the_ID() === $value;
	}
}
