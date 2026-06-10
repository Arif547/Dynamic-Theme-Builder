<?php
/**
 * Dynamic Tag: Site Tagline.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SiteTaglineTag
 */
class SiteTaglineTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-site-tagline';
	}

	public function get_title(): string {
		return __( 'Site Tagline', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	public function render(): void {
		echo esc_html( get_bloginfo( 'description' ) );
	}
}
