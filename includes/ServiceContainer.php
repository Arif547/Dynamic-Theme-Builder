<?php
/**
 * Lightweight Service Container (Dependency Injection).
 *
 * @package DynamicThemeBuilder
 */

namespace DynamicThemeBuilder;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ServiceContainer
 *
 * A minimal PSR-11-inspired service container for the plugin.
 */
class ServiceContainer {

	/**
	 * Registered service factories.
	 *
	 * @var array<string, callable>
	 */
	private array $bindings = array();

	/**
	 * Resolved singleton instances.
	 *
	 * @var array<string, object>
	 */
	private array $instances = array();

	/**
	 * Bind a factory callable to an identifier.
	 *
	 * @param string   $id      The service identifier.
	 * @param callable $factory A callable that returns the service instance.
	 * @return void
	 */
	public function bind( string $id, callable $factory ): void {
		$this->bindings[ $id ] = $factory;
	}

	/**
	 * Bind a singleton — the factory is called only once.
	 *
	 * @param string   $id      The service identifier.
	 * @param callable $factory A callable that returns the service instance.
	 * @return void
	 */
	public function singleton( string $id, callable $factory ): void {
		$this->bindings[ $id ] = function () use ( $id, $factory ): object {
			if ( ! isset( $this->instances[ $id ] ) ) {
				$this->instances[ $id ] = $factory( $this );
			}
			return $this->instances[ $id ];
		};
	}

	/**
	 * Resolve a service by identifier.
	 *
	 * @param string $id The service identifier.
	 * @return object
	 * @throws \RuntimeException If the service is not registered.
	 */
	public function make( string $id ): object {
		if ( isset( $this->instances[ $id ] ) ) {
			return $this->instances[ $id ];
		}

		if ( ! isset( $this->bindings[ $id ] ) ) {
			throw new \RuntimeException( "Service not found in container: {$id}" );
		}

		return ( $this->bindings[ $id ] )( $this );
	}

	/**
	 * Check whether a service is registered.
	 *
	 * @param string $id The service identifier.
	 * @return bool
	 */
	public function has( string $id ): bool {
		return isset( $this->bindings[ $id ] ) || isset( $this->instances[ $id ] );
	}
}
