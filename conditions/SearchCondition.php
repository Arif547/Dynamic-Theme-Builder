<?php
/**
 * Condition: Search Results.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SearchCondition
 */
class SearchCondition extends AbstractCondition {

	public function get_type(): string {
		return 'search';
	}

	public function get_label(): string {
		return __( 'Search Results', 'dynamic-theme-builder' );
	}

	public function check( array $condition ): bool {
		return is_search();
	}
}
