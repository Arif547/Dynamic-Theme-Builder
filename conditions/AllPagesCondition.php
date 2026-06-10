<?php
/**
 * Condition: All Pages.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AllPagesCondition
 *
 * Matches any singular page.
 */
class AllPagesCondition extends AbstractCondition {

	public function get_type(): string {
		return 'all_pages';
	}

	public function get_label(): string {
		return __( 'All Pages', 'dynamic-theme-builder' );
	}

	public function check( array $condition ): bool {
		return is_singular( 'page' );
	}
}
