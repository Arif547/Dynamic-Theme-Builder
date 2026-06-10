<?php
/**
 * Condition: All Posts.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AllPostsCondition
 *
 * Matches any singular post of post type "post".
 */
class AllPostsCondition extends AbstractCondition {

	public function get_type(): string {
		return 'all_posts';
	}

	public function get_label(): string {
		return __( 'All Posts', 'dynamic-theme-builder' );
	}

	public function check( array $condition ): bool {
		return is_singular( 'post' );
	}
}
