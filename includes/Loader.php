<?php
/**
 * Hook Loader / Registration Manager.
 *
 * @package DynamicThemeBuilder
 */

namespace DynamicThemeBuilder;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Loader
 *
 * Collects all action and filter hooks and registers them with WordPress in bulk.
 * This provides a single, auditable place where all hooks live.
 */
class Loader {

	/**
	 * Registered action hooks.
	 *
	 * @var array<int, array{hook: string, component: object, callback: string, priority: int, args: int}>
	 */
	private array $actions = array();

	/**
	 * Registered filter hooks.
	 *
	 * @var array<int, array{hook: string, component: object, callback: string, priority: int, args: int}>
	 */
	private array $filters = array();

	/**
	 * Queue an action hook.
	 *
	 * @param string $hook      The WordPress action hook name.
	 * @param object $component The object containing the callback method.
	 * @param string $callback  The method name on the component.
	 * @param int    $priority  Hook priority. Default 10.
	 * @param int    $args      Number of accepted arguments. Default 1.
	 * @return void
	 */
	public function add_action(
		string $hook,
		object $component,
		string $callback,
		int $priority = 10,
		int $args = 1
	): void {
		$this->actions[] = compact( 'hook', 'component', 'callback', 'priority', 'args' );
	}

	/**
	 * Queue a filter hook.
	 *
	 * @param string $hook      The WordPress filter hook name.
	 * @param object $component The object containing the callback method.
	 * @param string $callback  The method name on the component.
	 * @param int    $priority  Hook priority. Default 10.
	 * @param int    $args      Number of accepted arguments. Default 1.
	 * @return void
	 */
	public function add_filter(
		string $hook,
		object $component,
		string $callback,
		int $priority = 10,
		int $args = 1
	): void {
		$this->filters[] = compact( 'hook', 'component', 'callback', 'priority', 'args' );
	}

	/**
	 * Register all collected hooks with WordPress.
	 *
	 * @return void
	 */
	public function run(): void {
		foreach ( $this->actions as $hook ) {
			add_action(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['args']
			);
		}

		foreach ( $this->filters as $hook ) {
			add_filter(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['args']
			);
		}
	}
}
