<?php
/**
 * Condition: Author Archive.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AuthorCondition
 *
 * Matches author archive pages, optionally for a specific author.
 */
class AuthorCondition extends AbstractCondition {

	public function get_type(): string {
		return 'author';
	}

	public function get_label(): string {
		return __( 'Author Archive', 'dynamic-theme-builder' );
	}

	public function get_value_type(): string {
		return 'author';
	}

	public function check( array $condition ): bool {
		if ( ! is_author() ) {
			return false;
		}

		$value = absint( $condition['value'] ?? 0 );

		if ( 0 === $value ) {
			return true;
		}

		$queried = get_queried_object();

		return ( $queried instanceof \WP_User && (int) $queried->ID === $value );
	}
}
