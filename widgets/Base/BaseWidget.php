<?php
/**
 * Abstract Base Widget.
 *
 * @package DynamicThemeBuilder\Widgets\Base
 */

namespace DynamicThemeBuilder\Widgets\Base;

use DynamicThemeBuilder\Frontend\PreviewHandler;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract Class BaseWidget
 *
 * All DTB Elementor widgets extend this class.
 * Provides common style controls, responsive controls, and helper utilities.
 */
abstract class BaseWidget extends \Elementor\Widget_Base {

	/**
	 * Widget category name.
	 *
	 * @var string
	 */
	protected const CATEGORY = 'dtb-dynamic';

	/**
	 * Get widget categories.
	 *
	 * @return array<string>
	 */
	public function get_categories(): array {
		return array( self::CATEGORY );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array<string>
	 */
	public function get_keywords(): array {
		return array( 'dynamic', 'theme builder', 'dtb', 'post', 'template' );
	}

	/**
	 * Get the post object for the current context.
	 *
	 * In the Elementor editor, returns the preview post.
	 * On the frontend, returns the global $post.
	 *
	 * @return \WP_Post|null
	 */
	protected function get_current_post(): ?\WP_Post {
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ||
			\Elementor\Plugin::$instance->preview->is_preview_mode() ) {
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

	/**
	 * Register shared typography style controls.
	 *
	 * @param string $selector CSS selector.
	 * @param string $prefix   Control ID prefix.
	 * @return void
	 */
	protected function register_typography_controls( string $selector, string $prefix = '' ): void {
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => $prefix . 'typography',
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);

		$this->add_control(
			$prefix . 'color',
			array(
				'label'     => __( 'Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ' . $selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			$prefix . 'hover_color',
			array(
				'label'     => __( 'Hover Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ' . $selector . ':hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} ' . $selector . ' a:hover' => 'color: {{VALUE}};',
				),
			)
		);
	}

	/**
	 * Register common background + border style controls.
	 *
	 * @param string $selector CSS selector.
	 * @param string $prefix   Control ID prefix.
	 * @return void
	 */
	protected function register_box_style_controls( string $selector, string $prefix = '' ): void {
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => $prefix . 'background',
				'label'    => __( 'Background', 'dynamic-theme-builder' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => $prefix . 'border',
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);

		$this->add_control(
			$prefix . 'border_radius',
			array(
				'label'      => __( 'Border Radius', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} ' . $selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			$prefix . 'padding',
			array(
				'label'      => __( 'Padding', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} ' . $selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			$prefix . 'margin',
			array(
				'label'      => __( 'Margin', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} ' . $selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $prefix . 'box_shadow',
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);
	}

	/**
	 * Get alignment options.
	 *
	 * @return array<string, string>
	 */
	protected function get_alignment_options(): array {
		return array(
			'left'   => __( 'Left', 'dynamic-theme-builder' ),
			'center' => __( 'Center', 'dynamic-theme-builder' ),
			'right'  => __( 'Right', 'dynamic-theme-builder' ),
		);
	}

	/**
	 * Get HTML tag options.
	 *
	 * @return array<string, string>
	 */
	protected function get_html_tag_options(): array {
		return array(
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'h4'   => 'H4',
			'h5'   => 'H5',
			'h6'   => 'H6',
			'div'  => 'div',
			'span' => 'span',
			'p'    => 'p',
		);
	}
}
