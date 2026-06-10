<?php
/**
 * Widget: Post Excerpt.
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
 * Class PostExcerpt
 */
class PostExcerpt extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-excerpt';
	}

	public function get_title(): string {
		return __( 'Post Excerpt', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-post-excerpt';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_excerpt',
			array(
				'label' => __( 'Post Excerpt', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'excerpt_length',
			array(
				'label'   => __( 'Excerpt Length (words)', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 55,
				'min'     => 0,
				'max'     => 500,
			)
		);

		$this->add_control(
			'read_more_text',
			array(
				'label'   => __( 'Read More Text', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Read More', 'dynamic-theme-builder' ),
			)
		);

		$this->add_control(
			'show_read_more',
			array(
				'label'        => __( 'Show Read More Link', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'fallback_text',
			array(
				'label'       => __( 'Fallback Text', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'placeholder' => __( 'No excerpt available.', 'dynamic-theme-builder' ),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_excerpt_style',
			array(
				'label' => __( 'Excerpt', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-post-excerpt' );

		$this->add_responsive_control(
			'text_align',
			array(
				'label'     => __( 'Alignment', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'    => array( 'title' => __( 'Left', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-left' ),
					'center'  => array( 'title' => __( 'Center', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-center' ),
					'right'   => array( 'title' => __( 'Right', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-right' ),
					'justify' => array( 'title' => __( 'Justify', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-justify' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-excerpt' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// Read More Link style.
		$this->start_controls_section(
			'section_readmore_style',
			array(
				'label'     => __( 'Read More', 'dynamic-theme-builder' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_read_more' => 'yes' ),
			)
		);

		$this->add_control(
			'read_more_color',
			array(
				'label'     => __( 'Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-read-more' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'read_more_typography',
				'selector' => '{{WRAPPER}} .dtb-read-more',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-post-excerpt">' . esc_html( $settings['fallback_text'] ?: __( 'Post excerpt will appear here.', 'dynamic-theme-builder' ) ) . '</div>';
			return;
		}

		$length  = absint( $settings['excerpt_length'] ?: 55 );
		$excerpt = $post->post_excerpt;

		if ( empty( $excerpt ) ) {
			$excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), $length, '&hellip;' );
		} else {
			$excerpt = wp_trim_words( $excerpt, $length, '&hellip;' );
		}

		if ( empty( $excerpt ) && ! empty( $settings['fallback_text'] ) ) {
			$excerpt = esc_html( $settings['fallback_text'] );
		}

		echo '<div class="dtb-post-excerpt">';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wpautop( wp_kses_post( $excerpt ) );

		if ( 'yes' === $settings['show_read_more'] && ! empty( $settings['read_more_text'] ) ) {
			printf(
				'<a class="dtb-read-more" href="%s">%s</a>',
				esc_url( get_permalink( $post->ID ) ),
				esc_html( $settings['read_more_text'] )
			);
		}

		echo '</div>';
	}
}
