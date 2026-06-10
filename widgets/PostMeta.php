<?php
/**
 * Widget: Post Meta.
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
 * Class PostMeta
 *
 * Displays configurable post meta fields: author, date, categories, tags, comments.
 */
class PostMeta extends BaseWidget {

	public function get_name(): string {
		return 'dtb-post-meta';
	}

	public function get_title(): string {
		return __( 'Post Meta', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-post-info';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_meta',
			array(
				'label' => __( 'Post Meta', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'meta_items',
			array(
				'label'       => __( 'Meta Items', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => array(
					'author'         => __( 'Author', 'dynamic-theme-builder' ),
					'publish_date'   => __( 'Publish Date', 'dynamic-theme-builder' ),
					'modified_date'  => __( 'Modified Date', 'dynamic-theme-builder' ),
					'categories'     => __( 'Categories', 'dynamic-theme-builder' ),
					'tags'           => __( 'Tags', 'dynamic-theme-builder' ),
					'comments_count' => __( 'Comments Count', 'dynamic-theme-builder' ),
				),
				'default'     => array( 'author', 'publish_date', 'categories' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'   => __( 'Separator', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '·',
			)
		);

		$this->add_control(
			'date_format',
			array(
				'label'       => __( 'Date Format', 'dynamic-theme-builder' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'F j, Y',
				'placeholder' => 'F j, Y',
			)
		);

		$this->add_responsive_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'inline' => array( 'title' => __( 'Inline', 'dynamic-theme-builder' ), 'icon' => 'eicon-ellipsis-h' ),
					'block'  => array( 'title' => __( 'Block', 'dynamic-theme-builder' ), 'icon' => 'eicon-ellipsis-v' ),
				),
				'default' => 'inline',
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-meta' => 'flex-direction: {{VALUE === "block" ? "column" : "row"}};',
				),
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_meta_style',
			array(
				'label' => __( 'Meta', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'meta_typography',
				'selector' => '{{WRAPPER}} .dtb-post-meta',
			)
		);

		$this->add_control(
			'meta_color',
			array(
				'label'     => __( 'Text Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-meta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'meta_link_color',
			array(
				'label'     => __( 'Link Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-meta a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'meta_link_hover_color',
			array(
				'label'     => __( 'Link Hover Color', 'dynamic-theme-builder' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .dtb-post-meta a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'meta_spacing',
			array(
				'label'      => __( 'Items Gap', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-post-meta' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$post     = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-post-meta dtb-placeholder">' . esc_html__( 'Post meta will appear here.', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		$meta_items = $settings['meta_items'] ?: array( 'author', 'publish_date' );
		$separator  = $settings['separator'] ?: '·';
		$date_fmt   = $settings['date_format'] ?: get_option( 'date_format' );

		$items = array();

		foreach ( $meta_items as $item ) {
			switch ( $item ) {
				case 'author':
					$author_id = (int) $post->post_author;
					$items[]   = '<span class="dtb-meta-item dtb-meta-author">'
						. '<a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">'
						. esc_html( get_the_author_meta( 'display_name', $author_id ) )
						. '</a></span>';
					break;

				case 'publish_date':
					$items[] = '<span class="dtb-meta-item dtb-meta-date">'
						. esc_html( get_the_date( $date_fmt, $post ) )
						. '</span>';
					break;

				case 'modified_date':
					$items[] = '<span class="dtb-meta-item dtb-meta-modified">'
						. esc_html( get_the_modified_date( $date_fmt, $post ) )
						. '</span>';
					break;

				case 'categories':
					$cats = get_the_category( $post->ID );
					if ( $cats ) {
						$cat_links = array_map(
							static fn( $c ) => '<a href="' . esc_url( get_category_link( $c->term_id ) ) . '">' . esc_html( $c->name ) . '</a>',
							$cats
						);
						$items[] = '<span class="dtb-meta-item dtb-meta-categories">' . implode( ', ', $cat_links ) . '</span>';
					}
					break;

				case 'tags':
					$tags = get_the_tags( $post->ID );
					if ( $tags && ! is_wp_error( $tags ) ) {
						$tag_links = array_map(
							static fn( $t ) => '<a href="' . esc_url( get_tag_link( $t->term_id ) ) . '">' . esc_html( $t->name ) . '</a>',
							$tags
						);
						$items[] = '<span class="dtb-meta-item dtb-meta-tags">' . implode( ', ', $tag_links ) . '</span>';
					}
					break;

				case 'comments_count':
					$count   = get_comments_number( $post->ID );
					$items[] = '<span class="dtb-meta-item dtb-meta-comments">'
						. sprintf(
							esc_html( _n( '%d Comment', '%d Comments', $count, 'dynamic-theme-builder' ) ),
							(int) $count
						)
						. '</span>';
					break;
			}
		}

		if ( empty( $items ) ) {
			return;
		}

		$sep_html = '<span class="dtb-meta-separator" aria-hidden="true">' . esc_html( $separator ) . '</span>';

		echo '<div class="dtb-post-meta">';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo implode( $sep_html, $items );
		echo '</div>';
	}
}
