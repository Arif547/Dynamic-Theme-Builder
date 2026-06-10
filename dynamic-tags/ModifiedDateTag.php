<?php
/**
 * Dynamic Tag: Modified Date.
 *
 * @package DynamicThemeBuilder\DynamicTags
 */

namespace DynamicThemeBuilder\DynamicTags;

use DynamicThemeBuilder\DynamicTags\Base\BaseTag;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ModifiedDateTag
 */
class ModifiedDateTag extends BaseTag {

	public function get_name(): string {
		return 'dtb-modified-date';
	}

	public function get_title(): string {
		return __( 'Modified Date', 'dynamic-theme-builder' );
	}

	public function get_categories(): array {
		return array( self::CAT_TEXT );
	}

	protected function register_controls(): void {
		$this->add_control(
			'format',
			array(
				'label'   => __( 'Date Format', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'F j, Y',
			)
		);
	}

	public function render(): void {
		$post   = $this->get_current_post();
		$format = $this->get_settings( 'format' ) ?: get_option( 'date_format' );

		if ( ! $post ) {
			return;
		}

		echo esc_html( get_the_modified_date( $format, $post ) );
	}
}
