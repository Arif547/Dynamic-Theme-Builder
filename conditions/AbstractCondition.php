<?php
/**
 * Abstract Condition Base Class.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract Class AbstractCondition
 *
 * All display conditions must extend this class.
 */
abstract class AbstractCondition {

	/**
	 * Get the unique condition type ID.
	 *
	 * @return string
	 */
	abstract public function get_type(): string;

	/**
	 * Get the human-readable condition label.
	 *
	 * @return string
	 */
	abstract public function get_label(): string;

	/**
	 * Check whether this condition matches the current request.
	 *
	 * @param array<string, mixed> $condition The saved condition data array.
	 * @return bool True if the condition matches the current page.
	 */
	abstract public function check( array $condition ): bool;

	/**
	 * Whether this condition requires a specific sub-value (e.g., a post ID).
	 *
	 * @return bool
	 */
	public function requires_value(): bool {
		return false;
	}

	/**
	 * Get the value type needed for the condition selector UI.
	 * Possible values: 'post', 'page', 'term', 'author', 'none'.
	 *
	 * @return string
	 */
	public function get_value_type(): string {
		return 'none';
	}

	/**
	 * Get all available sub-condition options (for select dropdowns).
	 *
	 * @return array<string, string>
	 */
	public function get_sub_options(): array {
		return array();
	}
}
