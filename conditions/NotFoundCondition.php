<?php
/**
 * Condition: 404 Not Found.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class NotFoundCondition
 */
class NotFoundCondition extends AbstractCondition {

	public function get_type(): string {
		return 'not_found';
	}

	public function get_label(): string {
		return __( '404 Not Found', 'dynamic-theme-builder' );
	}

	public function check( array $condition ): bool {
		return is_404();
	}
}
