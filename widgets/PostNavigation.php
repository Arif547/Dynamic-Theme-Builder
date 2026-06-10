<?php
/**
 * Widget: Post Navigation (Previous / Next).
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
 * Class PostNavigation
 */
class PostNavigation extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-navigation';
	}

	public function get_title(): string {
		return __( 'Post Navigation', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-post-navigation';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_nav',
			array(
				'label' => __( 'Navigation', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_label',
			array(
				'label'        => __( 'Show Prev/Next Labels', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => __( 'Show Post Title', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_thumbnail',
			array(
				'label'        => __( 'Show Thumbnail', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'prev_label',
			array(
				'label'   => __( 'Previous Label', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( '← Previous', 'dynamic-theme-builder' ),
			)
		);

		$this->add_control(
			'next_label',
			array(
				'label'   => __( 'Next Label', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Next →', 'dynamic-theme-builder' ),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_nav_style',
			array(
				'label' => __( 'Navigation', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-nav-link' );
		$this->register_box_style_controls( '.dtb-post-navigation' );

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-post-navigation dtb-placeholder">' . esc_html__( 'Post navigation will appear here.', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		$prev_post = get_previous_post();
		$next_post = get_next_post();

		if ( ! $prev_post && ! $next_post ) {
			return;
		}

		$show_label     = 'yes' === $settings['show_label'];
		$show_title     = 'yes' === $settings['show_title'];
		$show_thumbnail = 'yes' === $settings['show_thumbnail'];

		echo '<div class="dtb-post-navigation">';

		// Previous.
		echo '<div class="dtb-nav-prev">';
		if ( $prev_post ) {
			echo '<a class="dtb-nav-link" href="' . esc_url( get_permalink( $prev_post ) ) . '">';

			if ( $show_thumbnail && has_post_thumbnail( $prev_post ) ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo get_the_post_thumbnail( $prev_post, 'thumbnail', array( 'class' => 'dtb-nav-thumb' ) );
			}

			echo '<span class="dtb-nav-text">';
			if ( $show_label ) {
				echo '<span class="dtb-nav-label">' . esc_html( $settings['prev_label'] ) . '</span>';
			}
			if ( $show_title ) {
				echo '<span class="dtb-nav-title">' . esc_html( get_the_title( $prev_post ) ) . '</span>';
			}
			echo '</span></a>';
		}
		echo '</div>';

		// Next.
		echo '<div class="dtb-nav-next">';
		if ( $next_post ) {
			echo '<a class="dtb-nav-link" href="' . esc_url( get_permalink( $next_post ) ) . '">';

			echo '<span class="dtb-nav-text">';
			if ( $show_label ) {
				echo '<span class="dtb-nav-label">' . esc_html( $settings['next_label'] ) . '</span>';
			}
			if ( $show_title ) {
				echo '<span class="dtb-nav-title">' . esc_html( get_the_title( $next_post ) ) . '</span>';
			}
			echo '</span>';

			if ( $show_thumbnail && has_post_thumbnail( $next_post ) ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo get_the_post_thumbnail( $next_post, 'thumbnail', array( 'class' => 'dtb-nav-thumb' ) );
			}

			echo '</a>';
		}
		echo '</div>';

		echo '</div>'; // .dtb-post-navigation
	}
}
