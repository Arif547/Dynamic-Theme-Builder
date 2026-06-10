<?php
/**
 * Widget: Reading Time.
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
 * Class ReadingTime
 */
class ReadingTime extends BaseWidget {

	public function get_name(): string {
		return 'dtb-reading-time';
	}

	public function get_title(): string {
		return __( 'Reading Time', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-clock-o';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_reading_time',
			array(
				'label' => __( 'Reading Time', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'words_per_minute',
			array(
				'label'   => __( 'Words Per Minute', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 200,
				'min'     => 50,
				'max'     => 600,
			)
		);

		$this->add_control(
			'prefix_text',
			array(
				'label'   => __( 'Prefix Text', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( '⏱️', 'dynamic-theme-builder' ),
			)
		);

		$this->add_control(
			'suffix_text',
			array(
				'label'   => __( 'Suffix Text', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'min read', 'dynamic-theme-builder' ),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_reading_style',
			array(
				'label' => __( 'Reading Time', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-reading-time' );
		$this->add_control(
			'reading_time_color',
			array(
				'label'     => __( 'Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-reading-time' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		$content  = $post ? wp_strip_all_tags( $post->post_content ) : str_repeat( 'word ', 400 );
		$wpm      = absint( $settings['words_per_minute'] ?: 200 );
		$words    = str_word_count( $content );
		$minutes  = (int) ceil( $words / $wpm );
		$minutes  = max( 1, $minutes );

		$prefix = $settings['prefix_text'] ? esc_html( $settings['prefix_text'] ) . ' ' : '';
		$suffix = $settings['suffix_text'] ? ' ' . esc_html( $settings['suffix_text'] ) : '';

		printf(
			'<div class="dtb-reading-time">%s%d%s</div>',
			$prefix,
			$minutes,
			$suffix
		);
	}
}
