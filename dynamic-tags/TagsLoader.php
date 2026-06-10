<?php
/**
 * Dynamic Tags Loader.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\Includes\Helpers;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class TagsLoader
 *
 * Registers all DTB dynamic tags and their group with Elementor.
 */
class TagsLoader {

	/**
	 * All tag class names to register.
	 *
	 * @var array<string>
	 */
	private array $tags = array(
		PostTitleTag::class,
		PostContentTag::class,
		PostExcerptTag::class,
		FeaturedImageTag::class,
		AuthorNameTag::class,
		AuthorBioTag::class,
		PublishDateTag::class,
		ModifiedDateTag::class,
		CategoriesTag::class,
		TagsTag::class,
		SiteTitleTag::class,
		SiteTaglineTag::class,
		SiteLogoTag::class,
		CustomFieldTag::class,
		AcfFieldTag::class,
	);

	/**
	 * Register tags and groups with Elementor's dynamic tags manager.
	 *
	 * Supports Elementor 3.5+ (register) and older (register_tag).
	 *
	 * @param \Elementor\Core\DynamicTags\Manager $dynamic_tags_manager The Elementor tags manager.
	 * @return void
	 */
	public function register_tags( \Elementor\Core\DynamicTags\Manager $dynamic_tags_manager ): void {
		if ( ! Helpers::get_setting( 'enable_dynamic_tags', true ) ) {
			return;
		}

		// Register the group.
		$dynamic_tags_manager->register_group(
			'dtb-post',
			array( 'title' => __( '⚡ DTB — Dynamic', 'dynamic-theme-builder' ) )
		);

		// Register each tag class using the appropriate method.
		foreach ( $this->tags as $tag_class ) {
			if ( method_exists( $dynamic_tags_manager, 'register' ) ) {
				$dynamic_tags_manager->register( new $tag_class() );
			} else {
				$dynamic_tags_manager->register_tag( new $tag_class() );
			}
		}
	}
}
