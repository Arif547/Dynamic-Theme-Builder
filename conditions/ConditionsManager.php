<?php
/**
 * Conditions Manager — register, resolve, and store display conditions.
 *
 * @package DynamicThemeBuilder\Conditions
 */

namespace DynamicThemeBuilder\Conditions;

use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ConditionsManager
 *
 * Central registry for all condition types.
 * Resolves the best matching template for a given request.
 */
class ConditionsManager {

	/**
	 * Registered condition objects, keyed by type ID.
	 *
	 * @var array<string, AbstractCondition>
	 */
	private array $conditions = array();

	/**
	 * Constructor — registers all built-in conditions.
	 */
	public function __construct() {
		$this->register_defaults();
	}

	/**
	 * Register the default built-in conditions.
	 *
	 * @return void
	 */
	private function register_defaults(): void {
		$this->register( new EntireSiteCondition() );
		$this->register( new AllPostsCondition() );
		$this->register( new AllPagesCondition() );
		$this->register( new SinglePostCondition() );
		$this->register( new SinglePageCondition() );
		$this->register( new CategoryCondition() );
		$this->register( new TagCondition() );
		$this->register( new AuthorCondition() );
		$this->register( new SearchCondition() );
		$this->register( new NotFoundCondition() );
		$this->register( new PostTypeCondition() );
	}

	/**
	 * Register a condition type.
	 *
	 * @param AbstractCondition $condition The condition instance to register.
	 * @return void
	 */
	public function register( AbstractCondition $condition ): void {
		$this->conditions[ $condition->get_type() ] = $condition;
	}

	/**
	 * Get all registered condition definitions.
	 *
	 * @return array<string, AbstractCondition>
	 */
	public function get_all_registered(): array {
		return $this->conditions;
	}

	/**
	 * Get the saved conditions for a given template post.
	 *
	 * @param int $template_id The template post ID.
	 * @return array<int, array<string, mixed>>
	 */
	public function get_template_conditions( int $template_id ): array {
		$raw = get_post_meta( $template_id, '_dtb_conditions', true );
		return is_array( $raw ) ? $raw : array();
	}

	/**
	 * Find the best matching template ID for the current request.
	 *
	 * Resolves against published dtb_template posts sorted by priority (desc).
	 * The first template whose include conditions match (and no exclude
	 * conditions match) is returned.
	 *
	 * @param string $template_type The template type slug to look for.
	 * @return int|null Matching template post ID or null if none found.
	 */
	public function resolve( string $template_type ): ?int {
		$cache_key = Helpers::cache_key( 'resolve', array( $template_type, $this->get_current_context() ) );
		$duration  = Helpers::get_cache_duration();

		if ( $duration > 0 ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached ) {
				return ( 0 === $cached ) ? null : (int) $cached;
			}
		}

		// Load all published templates of this type, ordered by priority desc.
		$templates = get_posts(
			array(
				'post_type'      => 'dtb_template',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'no_found_rows'  => true,
				'meta_query'     => array(
					array(
						'key'   => '_dtb_template_type',
						'value' => $template_type,
					),
				),
				'orderby'        => 'meta_value_num',
				'meta_key'       => '_dtb_template_priority',
				'order'          => 'DESC',
			)
		);

		$match = null;

		foreach ( $templates as $template ) {
			$conditions = $this->get_template_conditions( $template->ID );

			if ( empty( $conditions ) ) {
				continue;
			}

			$include_matches = false;
			$exclude_matches = false;

			foreach ( $conditions as $condition ) {
				$type     = $condition['type'] ?? '';
				$operator = $condition['operator'] ?? 'include';

				if ( ! isset( $this->conditions[ $type ] ) ) {
					continue;
				}

				$handler = $this->conditions[ $type ];
				$matches = $handler->check( $condition );

				if ( $matches && 'include' === $operator ) {
					$include_matches = true;
				}

				if ( $matches && 'exclude' === $operator ) {
					$exclude_matches = true;
					break; // Exclude always wins immediately.
				}
			}

			if ( $include_matches && ! $exclude_matches ) {
				$match = $template->ID;
				break;
			}
		}

		// Cache result (store 0 for null to distinguish from cache miss).
		if ( $duration > 0 ) {
			set_transient( $cache_key, $match ?? 0, $duration );
		}

		return $match;
	}

	/**
	 * Determine the template type for the current WordPress request.
	 *
	 * @return string Template type slug.
	 */
	public function get_current_template_type(): string {
		if ( is_singular( 'post' ) ) {
			return 'single_post';
		}

		if ( is_singular( 'page' ) ) {
			return 'single_page';
		}

		if ( is_category() ) {
			return 'category';
		}

		if ( is_tag() ) {
			return 'tag';
		}

		if ( is_author() ) {
			return 'author';
		}

		if ( is_search() ) {
			return 'search';
		}

		if ( is_404() ) {
			return 'error_404';
		}

		if ( is_archive() ) {
			return 'archive';
		}

		return '';
	}

	/**
	 * Build a simple context string for cache keying.
	 *
	 * @return string
	 */
	private function get_current_context(): string {
		$queried = get_queried_object_id();
		return implode(
			'|',
			array(
				is_singular() ? 'singular' : 'non-singular',
				is_archive() ? 'archive' : 'non-archive',
				is_search() ? 'search' : '',
				is_404() ? '404' : '',
				$queried,
			)
		);
	}
}
