<?php
/**
 * Widgets Loader — register all DTB widgets with Elementor.
 *
 * @package DynamicThemeBuilder\Widgets
 */

namespace DynamicThemeBuilder\Widgets;

use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WidgetsLoader
 *
 * Registers all DTB Elementor widgets and the DTB widget category.
 */
class WidgetsLoader {

	/**
	 * List of widget class names to register.
	 *
	 * @var array<string>
	 */
	private array $widgets = array(
		PostTitle::class,
		PostFeaturedImage::class,
		PostExcerpt::class,
		PostContent::class,
		PostMeta::class,
		AuthorBox::class,
		RelatedPosts::class,
		PostComments::class,
		PostNavigation::class,
		ReadingTime::class,
		Breadcrumbs::class,
		ShareButtons::class,
	);

	/**
	 * Register the DTB panel category with Elementor.
	 *
	 * Hooked on `elementor/elements/categories_registered`.
	 * The Elements_Manager may or may not be passed depending on Elementor version,
	 * so we fall back to the Elementor singleton.
	 *
	 * @param \Elementor\Elements_Manager|null $elements_manager Elementor elements manager (optional).
	 * @return void
	 */
	public function register_category( $elements_manager = null ): void {
		// Fallback: get the manager from the Elementor singleton.
		if ( ! $elements_manager instanceof \Elementor\Elements_Manager ) {
			if ( ! isset( \Elementor\Plugin::$instance->elements_manager ) ) {
				return;
			}
			$elements_manager = \Elementor\Plugin::$instance->elements_manager;
		}

		$elements_manager->add_category(
			'dtb-dynamic',
			array(
				'title' => __( '⚡ DTB — Dynamic', 'dynamic-theme-builder' ),
				'icon'  => 'eicon-dynamic-value',
			)
		);
	}

	/**
	 * Register all widgets with the Elementor widgets manager.
	 *
	 * Compatible with both Elementor 3.5+ (`elementor/widgets/register`)
	 * and older versions (`elementor/widgets/widgets_registered`).
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor's widget manager.
	 * @return void
	 */
	public function register_widgets( \Elementor\Widgets_Manager $widgets_manager ): void {
		if ( ! Helpers::get_setting( 'enable_widgets', true ) ) {
			return;
		}

		foreach ( $this->widgets as $widget_class ) {
			// Support both Elementor 3.5+ register() and older register_widget_type().
			if ( method_exists( $widgets_manager, 'register' ) ) {
				$widgets_manager->register( new $widget_class() );
			} else {
				$widgets_manager->register_widget_type( new $widget_class() );
			}
		}
	}
}

