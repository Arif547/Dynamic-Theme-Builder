<?php
/**
 * Widget: Post Featured Image.
 *
 * @package DynamicThemeBuilder\Widgets
 */

namespace DynamicThemeBuilder\Widgets;

use DynamicThemeBuilder\Widgets\Base\BaseWidget;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PostFeaturedImage
 */
class PostFeaturedImage extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-featured-image';
	}

	public function get_title(): string {
		return __( 'Featured Image', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-featured-image';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_image',
			array(
				'label' => __( 'Featured Image', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => __( 'Image Size', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'large',
				'options' => $this->get_image_size_options(),
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => __( 'Alignment', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => __( 'Left', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => __( 'Center', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => __( 'Right', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .dtb-featured-image' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'link_to_post',
			array(
				'label'        => __( 'Link to Post', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'dynamic-theme-builder' ),
				'label_off'    => __( 'No', 'dynamic-theme-builder' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'lazy_load',
			array(
				'label'        => __( 'Lazy Load', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'fallback_image',
			array(
				'label'   => __( 'Fallback Image', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_image_style',
			array(
				'label' => __( 'Image', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => __( 'Width', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1200 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-featured-image img' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => __( 'Height', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-featured-image img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border',
				'selector' => '{{WRAPPER}} .dtb-featured-image img',
			)
		);

		$this->add_control(
			'image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-featured-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_shadow',
				'selector' => '{{WRAPPER}} .dtb-featured-image img',
			)
		);

		$this->add_responsive_control(
			'image_padding',
			array(
				'label'      => __( 'Padding', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-featured-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_margin',
			array(
				'label'      => __( 'Margin', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-featured-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Get available WordPress image size options.
	 *
	 * @return array<string, string>
	 */
	private function get_image_size_options(): array {
		$sizes   = get_intermediate_image_sizes();
		$options = array( 'full' => __( 'Full', 'dynamic-theme-builder' ) );

		foreach ( $sizes as $size ) {
			$options[ $size ] = ucwords( str_replace( array( '-', '_' ), ' ', $size ) );
		}

		return $options;
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-featured-image dtb-placeholder">' . esc_html__( 'Featured Image', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		$image_size    = $settings['image_size'] ?: 'large';
		$lazy_load     = 'yes' === $settings['lazy_load'] ? 'lazy' : 'eager';
		$thumbnail_id  = get_post_thumbnail_id( $post->ID );

		if ( ! $thumbnail_id ) {
			// Use fallback.
			if ( ! empty( $settings['fallback_image']['id'] ) ) {
				$thumbnail_id = (int) $settings['fallback_image']['id'];
			} else {
				echo '<div class="dtb-featured-image dtb-no-image"></div>';
				return;
			}
		}

		$img_attrs = array( 'loading' => $lazy_load, 'class' => 'dtb-img' );
		$img_html  = wp_get_attachment_image( $thumbnail_id, $image_size, false, $img_attrs );

		echo '<div class="dtb-featured-image">';

		if ( 'yes' === $settings['link_to_post'] ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $post->ID ) ), $img_html ); // phpcs:ignore
		} else {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo $img_html;
		}

		echo '</div>';
	}
}
