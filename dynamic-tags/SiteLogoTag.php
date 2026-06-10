<?php
/**
 * Dynamic Tag: Site Logo.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class SiteLogoTag
 */
class SiteLogoTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-site-logo';
	}

	public function get_title(): string {
		return __( 'Site Logo', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_IMAGE );
	}

	public function render(): void {
		$logo_id = get_theme_mod( 'custom_logo' );

		if ( ! $logo_id ) {
			return;
		}

		$url = wp_get_attachment_image_url( $logo_id, 'full' );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_json_encode( array( 'id' => $logo_id, 'url' => $url ) );
	}
}
