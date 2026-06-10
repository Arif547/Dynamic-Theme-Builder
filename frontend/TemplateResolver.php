<?php
/**
 * Template Resolver — find the best matching DTB template.
 *
 * @package DynamicThemeBuilder\Frontend
 */

namespace DynamicThemeBuilder\Frontend;

use DynamicThemeBuilder\Conditions\ConditionsManager;
use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TemplateResolver
 *
 * Determines which DTB template (if any) should be rendered
 * for the current WordPress request.
 */
class TemplateResolver {

	/**
	 * Conditions manager.
	 *
	 * @var ConditionsManager
	 */
	private ConditionsManager $conditions;

	/**
	 * In-memory cache for this request.
	 *
	 * @var int|null|false
	 */
	private int|null|false $resolved = false;

	/**
	 * Constructor.
	 *
	 * @param ConditionsManager $conditions The conditions manager.
	 */
	public function __construct( ConditionsManager $conditions ) {
		$this->conditions = $conditions;
	}

	/**
	 * Resolve the active DTB template for the current request.
	 *
	 * Returns the template post ID, or null if none matches.
	 *
	 * @return int|null
	 */
	public function resolve(): ?int {
		// In-request cache.
		if ( false !== $this->resolved ) {
			return $this->resolved;
		}

		$type = $this->conditions->get_current_template_type();

		if ( empty( $type ) ) {
			$this->resolved = null;
			return null;
		}

		$template_id    = $this->conditions->resolve( $type );
		$this->resolved = $template_id;

		return $template_id;
	}

	/**
	 * Reset the in-request cache (useful for testing).
	 *
	 * @return void
	 */
	public function reset(): void {
		$this->resolved = false;
	}
}
