<?php
/**
 * Abstract Base Dynamic Tag.
 *
 * @package DynamicThemeBuilder\DynamicTags\Base
 */

namespace DynamicThemeBuilder\DynamicTags\Base;

use DynamicThemeBuilder\Frontend\PreviewHandler;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract Class BaseTag
 *
 * All DTB dynamic tags extend this class.
 * Provides get_current_post() context resolution and safe category constants.
 *
 * We use string literals for category slugs so this plugin works with any
 * Elementor version without depending on \Elementor\Modules\DynamicTags\Module.
 *
 * Elementor category strings:
 *  - text     : \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY
 *  - image    : \Elementor\Modules\DynamicTags\Module::IMAGE_CATEGORY
 *  - media    : \Elementor\Modules\DynamicTags\Module::MEDIA_CATEGORY
 *  - post_id  : \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY
 *  - number   : \Elementor\Modules\DynamicTags\Module::NUMBER_CATEGORY
 *  - url      : \Elementor\Modules\DynamicTags\Module::URL_CATEGORY
 *  - color    : \Elementor\Modules\DynamicTags\Module::COLOR_CATEGORY
 */
abstract class BaseTag extends \Elementor\Core\DynamicTags\Tag {

	/**
	 * Category string constants (safe string literals).
	 */
	protected const CAT_TEXT   = 'text';
	protected const CAT_IMAGE  = 'image';
	protected const CAT_MEDIA  = 'media';
	protected const CAT_NUMBER = 'number';
	protected const CAT_URL    = 'url';
	protected const CAT_COLOR  = 'color';

	/**
	 * Tag group.
	 *
	 * @var string
	 */
	protected const GROUP = 'dtb-post';

	/**
	 * Get the group this tag belongs to.
	 *
	 * @return array<string>
	 */
	public function get_group(): array {
		return array( self::GROUP );
	}

	/**
	 * Get the post object for the current context.
	 *
	 * @return \WP_Post|null
	 */
	protected function get_current_post(): ?\WP_Post {
		if ( isset( \Elementor\Plugin::$instance->editor ) &&
			( \Elementor\Plugin::$instance->editor->is_edit_mode() ||
				\Elementor\Plugin::$instance->preview->is_preview_mode() ) ) {
			$preview = PreviewHandler::get_preview_post();
			if ( $preview ) {
				return $preview;
			}
		}

		global $post;
		return $post instanceof \WP_Post ? $post : null;
	}

	/**
	 * Get the current post ID safely.
	 *
	 * @return int
	 */
	protected function get_current_post_id(): int {
		$post = $this->get_current_post();
		return $post ? $post->ID : 0;
	}
}
