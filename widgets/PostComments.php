<?php
/**
 * Widget: Post Comments.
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
 * Class PostComments
 */
class PostComments extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-comments';
	}

	public function get_title(): string {
		return __( 'Post Comments', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-comments';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_comments',
			array(
				'label' => __( 'Comments', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_form',
			array(
				'label'        => __( 'Show Comment Form', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_list',
			array(
				'label'        => __( 'Show Comments List', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_comments_style',
			array(
				'label' => __( 'Comments', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'comments_typography',
				'selector' => '{{WRAPPER}} .dtb-post-comments',
			)
		);

		$this->add_control(
			'comments_color',
			array(
				'label'     => __( 'Text Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-comments' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'comments_padding',
			array(
				'label'      => __( 'Padding', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-post-comments' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		if ( ! $post || ! comments_open( $post->ID ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="dtb-post-comments dtb-placeholder">' . esc_html__( 'Comments section will appear here.', 'dynamic-theme-builder' ) . '</div>';
			}
			return;
		}

		echo '<div class="dtb-post-comments">';

		if ( 'yes' === $settings['show_list'] ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			comments_template();
		}

		echo '</div>';
	}
}
