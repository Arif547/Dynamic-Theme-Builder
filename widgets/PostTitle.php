<?php
/**
 * Widget: Post Title.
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
 * Class PostTitle
 *
 * Renders the dynamic post/page title.
 */
class PostTitle extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-title';
	}

	public function get_title(): string {
		return __( 'Post Title', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-post-title';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_title',
			array(
				'label' => __( 'Post Title', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'html_tag',
			array(
				'label'   => __( 'HTML Tag', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => $this->get_html_tag_options(),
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
					'{{WRAPPER}} .dtb-post-title' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'before_text',
			array(
				'label'       => __( 'Before Title', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => __( 'e.g. "Reading:"', 'dynamic-theme-builder' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'after_text',
			array(
				'label'   => __( 'After Title', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'link',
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
			'fallback_text',
			array(
				'label'       => __( 'Fallback Text', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => __( 'Untitled', 'dynamic-theme-builder' ),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_title_style',
			array(
				'label' => __( 'Title', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-post-title' );
		$this->register_box_style_controls( '.dtb-post-title' );

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		$title = $post ? get_the_title( $post->ID ) : ( $settings['fallback_text'] ?: __( 'Post Title', 'dynamic-theme-builder' ) );

		if ( empty( $title ) ) {
			$title = $settings['fallback_text'] ?: __( 'Post Title', 'dynamic-theme-builder' );
		}

		$tag      = \Elementor\Utils::validate_html_tag( $settings['html_tag'] );
		$before   = $settings['before_text'] ? '<span class="dtb-title-before">' . esc_html( $settings['before_text'] ) . '</span> ' : '';
		$after    = $settings['after_text'] ? ' <span class="dtb-title-after">' . esc_html( $settings['after_text'] ) . '</span>' : '';

		if ( 'yes' === $settings['link'] && $post ) {
			$title_output = '<a href="' . esc_url( get_permalink( $post->ID ) ) . '">' . esc_html( $title ) . '</a>';
		} else {
			$title_output = esc_html( $title );
		}

		printf(
			'<%1$s class="dtb-post-title">%2$s%3$s%4$s</%1$s>',
			esc_attr( $tag ),
			wp_kses_post( $before ),
			wp_kses_post( $title_output ),
			wp_kses_post( $after )
		);
	}
}
