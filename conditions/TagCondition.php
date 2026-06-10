<?php
/**
 * Condition: Tag Archive.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TagCondition
 *
 * Matches tag archive pages, optionally for a specific tag.
 */
class TagCondition extends AbstractCondition {

	public function get_type(): string {
		return 'tag';
	}

	public function get_label(): string {
		return __( 'Tag Archive', 'dynamic-theme-builder' );
	}

	public function get_value_type(): string {
		return 'term';
	}

	public function check( array $condition ): bool {
		if ( ! is_tag() ) {
			return false;
		}

		$value = absint( $condition['value'] ?? 0 );

		if ( 0 === $value ) {
			return true;
		}

		$queried = get_queried_object();

		return ( $queried instanceof \WP_Term && (int) $queried->term_id === $value );
	}
}
