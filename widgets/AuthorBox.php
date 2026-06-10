<?php
/**
 * Widget: Author Box.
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
 * Class AuthorBox
 */
class AuthorBox extends BaseWidget {

	public function get_name(): string {
		return 'dtb-author-box';
	}

	public function get_title(): string {
		return __( 'Author Box', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_author',
			array(
				'label' => __( 'Author Box', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_avatar',
			array(
				'label'        => __( 'Show Avatar', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'avatar_size',
			array(
				'label'     => __( 'Avatar Size (px)', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 80,
				'min'       => 24,
				'max'       => 300,
				'condition' => array( 'show_avatar' => 'yes' ),
			)
		);

		$this->add_control(
			'show_name',
			array(
				'label'        => __( 'Show Name', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_bio',
			array(
				'label'        => __( 'Show Bio', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_website',
			array(
				'label'        => __( 'Show Website', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'row'    => array( 'title' => __( 'Horizontal', 'dynamic-theme-builder' ), 'icon' => 'eicon-ellipsis-h' ),
					'column' => array( 'title' => __( 'Vertical', 'dynamic-theme-builder' ), 'icon' => 'eicon-ellipsis-v' ),
				),
				'default'   => 'row',
				'selectors' => array(
					'{{WRAPPER}} .dtb-author-box' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_author_style',
			array(
				'label' => __( 'Box', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_box_style_controls( '.dtb-author-box' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_author_name_style',
			array(
				'label' => __( 'Name', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-author-name' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_author_bio_style',
			array(
				'label' => __( 'Bio', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-author-bio' );

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings  = $this->get_settings_for_display();
		$post      = $this->get_current_post();
		$author_id = $post ? (int) $post->post_author : get_current_user_id();

		echo '<div class="dtb-author-box">';

		if ( 'yes' === $settings['show_avatar'] ) {
			$size = absint( $settings['avatar_size'] ?: 80 );
			echo '<div class="dtb-author-avatar">';
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo get_avatar( $author_id, $size, '', '', array( 'class' => 'dtb-avatar' ) );
			echo '</div>';
		}

		echo '<div class="dtb-author-info">';

		if ( 'yes' === $settings['show_name'] ) {
			$name = get_the_author_meta( 'display_name', $author_id );
			printf(
				'<div class="dtb-author-name"><a href="%s">%s</a></div>',
				esc_url( get_author_posts_url( $author_id ) ),
				esc_html( $name )
			);
		}

		if ( 'yes' === $settings['show_bio'] ) {
			$bio = get_the_author_meta( 'description', $author_id );
			if ( $bio ) {
				printf( '<div class="dtb-author-bio">%s</div>', wp_kses_post( $bio ) );
			}
		}

		if ( 'yes' === $settings['show_website'] ) {
			$website = get_the_author_meta( 'user_url', $author_id );
			if ( $website ) {
				printf(
					'<div class="dtb-author-website"><a href="%s" target="_blank" rel="noopener noreferrer">%s</a></div>',
					esc_url( $website ),
					esc_html( $website )
				);
			}
		}

		echo '</div>'; // .dtb-author-info
		echo '</div>'; // .dtb-author-box
	}
}
