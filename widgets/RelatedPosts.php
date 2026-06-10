<?php
/**
 * Widget: Related Posts.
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
 * Class RelatedPosts
 */
class RelatedPosts extends BaseWidget {

	public function get_name(): string {
		return 'dtb-related-posts';
	}

	public function get_title(): string {
		return __( 'Related Posts', 'dynamic-theme-builder' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	protected function register_controls(): void {
		// ── CONTENT TAB ──────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_related',
			array(
				'label' => __( 'Related Posts', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'query_by',
			array(
				'label'   => __( 'Query By', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'category',
				'options' => array(
					'category' => __( 'Category', 'dynamic-theme-builder' ),
					'tag'      => __( 'Tag', 'dynamic-theme-builder' ),
					'author'   => __( 'Author', 'dynamic-theme-builder' ),
				),
			)
		);

		$this->add_control(
			'posts_count',
			array(
				'label'   => __( 'Number of Posts', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
				'max'     => 12,
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
				'max'     => 6,
				'selectors' => array(
					'{{WRAPPER}} .dtb-related-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order By', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'          => __( 'Date', 'dynamic-theme-builder' ),
					'modified'      => __( 'Modified Date', 'dynamic-theme-builder' ),
					'title'         => __( 'Title', 'dynamic-theme-builder' ),
					'comment_count' => __( 'Comment Count', 'dynamic-theme-builder' ),
					'rand'          => __( 'Random', 'dynamic-theme-builder' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'dynamic-theme-builder' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => __( 'Descending', 'dynamic-theme-builder' ),
					'ASC'  => __( 'Ascending', 'dynamic-theme-builder' ),
				),
			)
		);

		$this->add_control(
			'show_thumbnail',
			array(
				'label'        => __( 'Show Thumbnail', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_date',
			array(
				'label'        => __( 'Show Date', 'dynamic-theme-builder' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_related_style',
			array(
				'label' => __( 'Cards', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'cards_gap',
			array(
				'label'      => __( 'Gap', 'dynamic-theme-builder' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .dtb-related-grid' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->register_box_style_controls( '.dtb-related-card' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_related_title_style',
			array(
				'label' => __( 'Title', 'dynamic-theme-builder' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->register_typography_controls( '.dtb-related-card__title a' );

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings  = $this->get_settings_for_display();
		$post      = $this->get_current_post();

		if ( ! $post ) {
			echo '<div class="dtb-related-posts dtb-placeholder">' . esc_html__( 'Related posts will appear here.', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		// Build query args based on query_by setting.
		$query_args = array(
			'post_type'      => $post->post_type,
			'posts_per_page' => absint( $settings['posts_count'] ?: 3 ),
			'post__not_in'   => array( $post->ID ),
			'orderby'        => sanitize_key( $settings['orderby'] ?: 'date' ),
			'order'          => in_array( $settings['order'], array( 'ASC', 'DESC' ), true ) ? $settings['order'] : 'DESC',
			'no_found_rows'  => true,
		);

		switch ( $settings['query_by'] ) {
			case 'category':
				$cats = wp_get_post_categories( $post->ID );
				if ( $cats ) {
					$query_args['category__in'] = $cats;
				}
				break;

			case 'tag':
				$tags = wp_get_post_tags( $post->ID, array( 'fields' => 'ids' ) );
				if ( $tags && ! is_wp_error( $tags ) ) {
					$query_args['tag__in'] = $tags;
				}
				break;

			case 'author':
				$query_args['author'] = $post->post_author;
				break;
		}

		$related = new \WP_Query( $query_args );

		if ( ! $related->have_posts() ) {
			echo '<div class="dtb-related-posts dtb-no-results">' . esc_html__( 'No related posts found.', 'dynamic-theme-builder' ) . '</div>';
			return;
		}

		echo '<div class="dtb-related-posts"><div class="dtb-related-grid">';

		while ( $related->have_posts() ) {
			$related->the_post();
			$r_id = get_the_ID();

			echo '<div class="dtb-related-card">';

			if ( 'yes' === $settings['show_thumbnail'] && has_post_thumbnail( $r_id ) ) {
				printf(
					'<a class="dtb-related-card__thumb" href="%s">%s</a>',
					esc_url( get_permalink() ),
					get_the_post_thumbnail( $r_id, 'medium', array( 'class' => 'dtb-img' ) )
				);
			}

			echo '<div class="dtb-related-card__body">';

			printf(
				'<div class="dtb-related-card__title"><a href="%s">%s</a></div>',
				esc_url( get_permalink() ),
				esc_html( get_the_title() )
			);

			if ( 'yes' === $settings['show_date'] ) {
				printf( '<div class="dtb-related-card__date">%s</div>', esc_html( get_the_date() ) );
			}

			echo '</div></div>'; // .body .card
		}

		wp_reset_postdata();

		echo '</div></div>'; // .grid .posts
	}
}
