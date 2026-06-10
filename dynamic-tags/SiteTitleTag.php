<?php
/**
 * Dynamic Tag: Site Title.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SiteTitleTag
 */
class SiteTitleTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-site-title';
	}

	public function get_title(): string {
		return __( 'Site Title', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	public function render(): void {
		echo esc_html( get_bloginfo( 'name' ) );
	}
}
