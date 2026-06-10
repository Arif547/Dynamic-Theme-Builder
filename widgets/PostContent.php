<?php
/**
 * Widget: Post Content.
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
 * Class PostContent
 *
 * Renders the full dynamic post content — supporting Gutenberg blocks,
 * shortcodes, embeds, and all WordPress content filters.
 */
class PostContent extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-content';
	}

	public function get_title(): string {
		return __( 'Post Content', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-post-content';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Post Content', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'content_max_width',
			array(
				'label'      => __( 'Max Width', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 1600 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-post-content' => 'max-width: {{SIZE}}{{UNIT}}; margin-left: auto; margin-right: auto;',
				),
			)
		);

		$this->add_responsive_control(
			'content_align',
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
					'{{WRAPPER}} .dtb-post-content' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_content_style',
			array(
				'label' => __( 'Content', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'content_color',
			array(
				'label'     => __( 'Text Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-content' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .dtb-post-content',
			)
		);

		$this->end_controls_section();

		// Headings Style.
		$this->start_controls_section(
			'section_headings_style',
			array(
				'label' => __( 'Headings', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		foreach ( range( 1, 6 ) as $level ) {
			$this->add_control(
				"h{$level}_color",
				array(
					'label'     => sprintf( 'H%d %s', $level, __( 'Color', 'dynamic-theme-builder' ) ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						"{{WRAPPER}} .dtb-post-content h{$level}" => 'color: {{VALUE}};',
					),
				)
			);
		}

		$this->end_controls_section();

		// Links Style.
		$this->start_controls_section(
			'section_links_style',
			array(
				'label' => __( 'Links', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => __( 'Link Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-content a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'link_hover_color',
			array(
				'label'     => __( 'Link Hover Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-content a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// Spacing.
		$this->start_controls_section(
			'section_content_spacing',
			array(
				'label' => __( 'Spacing', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => __( 'Padding', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$post = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-post-content dtb-placeholder">' . esc_html__( 'Post content will appear here.', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		$content = '';

		// If the queried post was built with Elementor, render the Elementor content directly.
		if ( class_exists( '\Elementor\Plugin' ) ) {
			if ( \Elementor\Plugin::$instance->db->is_built_with_elementor( $post->ID ) ) {
				// Prevent recursion if template ID is somehow same as post ID.
				$active_template_id = 0;
				if ( ! empty( $GLOBALS['dtb_active_template_id'] ) ) {
					$active_template_id = (int) $GLOBALS['dtb_active_template_id'];
				}
				if ( $post->ID !== $active_template_id ) {
					$content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $post->ID );
				}
			}
		}

		// Fallback to standard the_content filter (Gutenberg/Classic Editor).
		if ( empty( $content ) ) {
			$content = apply_filters( 'the_content', $post->post_content );
		}

		echo '<div class="dtb-post-content entry-content">';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $content;
		echo '</div>';
	}
}
