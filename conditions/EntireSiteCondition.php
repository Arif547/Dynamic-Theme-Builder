<?php
/**
 * Condition: Entire Site.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class EntireSiteCondition
 *
 * Matches every page on the site.
 */
class EntireSiteCondition extends AbstractCondition {

	public function get_type(): string {
		return 'entire_site';
	}

	public function get_label(): string {
		return __( 'Entire Site', 'dynamic-theme-builder' );
	}

	public function check( array $condition ): bool {
		return true;
	}
}
