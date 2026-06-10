<?php
/**
 * Widget: Breadcrumbs.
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
 * Class Breadcrumbs
 */
class Breadcrumbs extends BaseWidget {

	public function get_name(): string {
		return 'dtb-breadcrumbs';
	}

	public function get_title(): string {
		return __( 'Breadcrumbs', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-navigation-horizontal';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_breadcrumbs',
			array(
				'label' => __( 'Breadcrumbs', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'home_label',
			array(
				'label'   => __( 'Home Label', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Home', 'dynamic-theme-builder' ),
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'   => __( 'Separator', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '/',
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => __( 'Alignment', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => __( 'Left', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => __( 'Center', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => __( 'Right', 'dynamic-theme-builder' ), 'icon' => 'eicon-text-align-right' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .dtb-breadcrumbs' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_breadcrumbs_style',
			array(
				'label' => __( 'Breadcrumbs', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-breadcrumbs' );

		$this->add_control(
			'breadcrumb_color',
			array(
				'label'     => __( 'Text Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-breadcrumbs' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'breadcrumb_link_color',
			array(
				'label'     => __( 'Link Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-breadcrumbs a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => __( 'Separator Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-breadcrumb-sep' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings  = $this->get_settings_for_display();
		$separator = '<span class="dtb-breadcrumb-sep" aria-hidden="true">' . esc_html( $settings['separator'] ?: '/' ) . '</span>';
		$home      = $settings['home_label'] ?: __( 'Home', 'dynamic-theme-builder' );

		$crumbs = array();

		// Home.
		$crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $home ) . '</a>';

		// Category archive.
		if ( is_category() || is_single() ) {
			$category = get_the_category( get_the_ID() );
			if ( ! empty( $category ) ) {
				$cat = $category[0];
				$crumbs[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
			}
		}

		// Tag archive.
		if ( is_tag() ) {
			$crumbs[] = '<span>' . esc_html( single_tag_title( '', false ) ) . '</span>';
		}

		// Search.
		if ( is_search() ) {
			$crumbs[] = '<span>' . sprintf( esc_html__( 'Search: %s', 'dynamic-theme-builder' ), get_search_query() ) . '</span>';
		}

		// Author.
		if ( is_author() ) {
			$crumbs[] = '<span>' . esc_html( get_queried_object()->display_name ?? '' ) . '</span>';
		}

		// Current page/post.
		if ( is_singular() ) {
			$crumbs[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
		} elseif ( is_404() ) {
			$crumbs[] = '<span>' . esc_html__( '404 Not Found', 'dynamic-theme-builder' ) . '</span>';
		} elseif ( is_archive() ) {
			$crumbs[] = '<span>' . esc_html( get_the_archive_title() ) . '</span>';
		}

		if ( count( $crumbs ) <= 1 ) {
			return;
		}

		echo '<nav class="dtb-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'dynamic-theme-builder' ) . '">';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo implode( $separator, $crumbs );
		echo '</nav>';
	}
}
