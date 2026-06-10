<?php
/**
 * Widget: Share Buttons.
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
 * Class ShareButtons
 */
class ShareButtons extends BaseWidget {

	public function get_name(): string {
		return 'dtb-share-buttons';
	}

	public function get_title(): string {
		return __( 'Share Buttons', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-share';
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_share',
			array(
				'label' => __( 'Share Buttons', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'networks',
			array(
				'label'    => __( 'Networks', 'dynamic-theme-builder' ),
				'type'     => \Elementor\Controls_Manager::SELECT2,
				'multiple' => true,
				'options'  => array(
					'facebook'  => __( 'Facebook', 'dynamic-theme-builder' ),
					'twitter'   => __( 'X (Twitter)', 'dynamic-theme-builder' ),
					'linkedin'  => __( 'LinkedIn', 'dynamic-theme-builder' ),
					'whatsapp'  => __( 'WhatsApp', 'dynamic-theme-builder' ),
					'telegram'  => __( 'Telegram', 'dynamic-theme-builder' ),
					'copy_link' => __( 'Copy Link', 'dynamic-theme-builder' ),
				),
				'default'  => array( 'facebook', 'twitter', 'linkedin', 'whatsapp' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'show_labels',
			array(
				'label'        => __( 'Show Labels', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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
					'{{WRAPPER}} .dtb-share-buttons' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_share_style',
			array(
				'label' => __( 'Buttons', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'buttons_gap',
			array(
				'label'      => __( 'Gap', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'default'    => array( 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-share-buttons' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Button Padding', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'default'    => array( 'top' => '8', 'right' => '16', 'bottom' => '8', 'left' => '16', 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-share-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'border_radius',
			array(
				'label'      => __( 'Border Radius', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-share-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'selector' => '{{WRAPPER}} .dtb-share-btn',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Network configuration: label, icon character, URL pattern, bg color.
	 *
	 * @return array<string, array<string, string>>
	 */
	private function get_network_config(): array {
		return array(
			'facebook'  => array(
				'label' => __( 'Facebook', 'dynamic-theme-builder' ),
				'icon'  => 'f',
				'color' => '#1877F2',
				'url'   => 'https://www.facebook.com/sharer/sharer.php?u={url}',
			),
			'twitter'   => array(
				'label' => __( 'Share on X', 'dynamic-theme-builder' ),
				'icon'  => '𝕏',
				'color' => '#000000',
				'url'   => 'https://twitter.com/intent/tweet?url={url}&text={title}',
			),
			'linkedin'  => array(
				'label' => __( 'LinkedIn', 'dynamic-theme-builder' ),
				'icon'  => 'in',
				'color' => '#0A66C2',
				'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url={url}',
			),
			'whatsapp'  => array(
				'label' => __( 'WhatsApp', 'dynamic-theme-builder' ),
				'icon'  => '💬',
				'color' => '#25D366',
				'url'   => 'https://api.whatsapp.com/send?text={title}+{url}',
			),
			'telegram'  => array(
				'label' => __( 'Telegram', 'dynamic-theme-builder' ),
				'icon'  => '✈',
				'color' => '#0088cc',
				'url'   => 'https://t.me/share/url?url={url}&text={title}',
			),
			'copy_link' => array(
				'label' => __( 'Copy Link', 'dynamic-theme-builder' ),
				'icon'  => '🔗',
				'color' => '#6B7280',
				'url'   => 'copy',
			),
		);
	}

	protected function render(): void {
		$settings  = $this->get_settings_for_display();
		$post      = $this->get_current_post();
		$networks  = $settings['networks'] ?: array( 'facebook', 'twitter' );
		$config    = $this->get_network_config();
		$show_labels = 'yes' === $settings['show_labels'];

		$url   = $post ? esc_url( get_permalink( $post->ID ) ) : esc_url( get_permalink() );
		$title = $post ? get_the_title( $post->ID ) : get_the_title();

		echo '<div class="dtb-share-buttons">';

		foreach ( $networks as $network ) {
			if ( ! isset( $config[ $network ] ) ) {
				continue;
			}

			$net  = $config[ $network ];
			$href = 'copy' === $net['url']
				? '#'
				: str_replace( array( '{url}', '{title}' ), array( rawurlencode( $url ), rawurlencode( $title ) ), $net['url'] );

			$data_copy = 'copy_link' === $network ? ' data-copy-link="' . esc_attr( $url ) . '"' : '';
			$target    = 'copy' === $net['url'] ? '' : ' target="_blank" rel="noopener noreferrer"';

			printf(
				'<a class="dtb-share-btn dtb-share-%s" href="%s" style="background-color:%s;color:#fff;"%s%s>%s%s</a>',
				esc_attr( $network ),
				esc_url( $href ),
				esc_attr( $net['color'] ),
				$target,
				$data_copy,
				'<span class="dtb-share-icon">' . esc_html( $net['icon'] ) . '</span>',
				$show_labels ? '<span class="dtb-share-label">' . esc_html( $net['label'] ) . '</span>' : ''
			);
		}

		echo '</div>';
	}
}
