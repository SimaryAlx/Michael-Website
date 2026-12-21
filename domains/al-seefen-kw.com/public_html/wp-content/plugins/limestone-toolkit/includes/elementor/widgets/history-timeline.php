<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class History_Timeline extends Widget_Base {
    use Carousel_Helper;

    /**
     * Retrieve the widget name.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'limestone-history-timeline';
    }

    /**
     * Retrieve the widget title.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'History Timeline', 'limestone-toolkit' );
    }

    /**
     * Retrieve the widget icon.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-form-vertical webtend-logo';
    }

    /**
     * Retrieve the list of categories the widget belongs to.
     *
     * Used to determine where to display the widget in the editor.
     *
     * Note that Currently, Elementor supports only one category.
     * When multiple categories passed, Elementor uses the first one.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return ['limestone_elements'];
    }

    /**
     * Retrieve the list of Scripts the widget depended on.
     *
     * Used to set Scripts dependencies required to run the widget.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return array Widget Scripts dependencies.
     */
    public function get_script_depends() {
        return ['slick'];
    }

    /**
     * Retrieve the list of Style the widget depended on.
     *
     * Used to set style dependencies required to run the widget.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return array Widget style dependencies.
     */
    public function get_style_depends() {
        return ['slick'];
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return ['limestone', 'toolkit', 'webtend', 'company', 'timeline', 'horizontal', 'slider', 'carousel'];
    }

    /**
     * Register the widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    protected function register_controls() {
        $this->start_controls_section(
            'section_history_content',
            [
                'label' => esc_html__( 'History Timeline', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => esc_html__( 'Layout', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'carousel',
                'options' => [
                    'grid'     => esc_html__( 'Grid', 'limestone-toolkit' ),
                    'carousel' => esc_html__( 'Carousel', 'limestone-toolkit' ),
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'year',
            [
                'label'       => esc_html__( 'Year', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => false,
                'default'     => esc_html__( '1993', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter timeline year', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => esc_html__( 'When We Started', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter timeline title', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 6,
                'default'     => esc_html__( 'With a vision to empower organizations and individuals to reach their full potential.', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter time description', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'timeline_items',
            [
                'label'       => esc_html__( 'Items', 'limestone-toolkit' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'year'        => esc_html__( '1993', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'When We Started', 'limestone-toolkit' ),
                        'description' => esc_html__( 'With a vision to empower organizations and individuals to reach their full potential.', 'limestone-toolkit' ),
                    ],
					[
                        'year'        => esc_html__( '1995', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'Join 100+ Employee', 'limestone-toolkit' ),
                        'description' => esc_html__( 'Join our thriving company and become part of our team of over 100 employees.', 'limestone-toolkit' ),
                    ],
					[
                        'year'        => esc_html__( '1998', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'Awards Winning', 'limestone-toolkit' ),
                        'description' => esc_html__( 'We take immense pride in our award-winning achievements, a testament to our.', 'limestone-toolkit' ),
                    ],
					[
                        'year'        => esc_html__( '2001', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'Best Dream Company', 'limestone-toolkit' ),
                        'description' => esc_html__( 'Our company has cultivated a culture that nurtures and supports employees dreams.', 'limestone-toolkit' ),
                    ],
                ],
                'title_field' => '{{{ year }}}',
            ]
        );

        $this->add_responsive_control(
            'column',
            [
                'label'                => esc_html__( 'Grid Column', 'limestone-toolkit' ),
                'type'                 => Controls_Manager::SELECT,
                'options'              => [
                    ''  => esc_html__( 'Default', 'limestone-toolkit' ),
                    '1' => esc_html__( '1 column', 'limestone-toolkit' ),
                    '2' => esc_html__( '2 column', 'limestone-toolkit' ),
                    '3' => esc_html__( '3 column', 'limestone-toolkit' ),
                    '4' => esc_html__( '4 column', 'limestone-toolkit' ),
                    '5' => esc_html__( '5 column', 'limestone-toolkit' ),
                    '6' => esc_html__( '6 column', 'limestone-toolkit' ),
                ],
                'default'              => '',
                'tablet_extra_default' => '',
                'tablet_default'       => '',
                'mobile_default'       => '',
                'condition'            => [
                    'layout' => 'grid',
                ],
                'separator'            => 'before',
                'selectors'            => [
                    '{{WRAPPER}} .limestone-history-timeline' => 'grid-template-columns: repeat( {{VALUE}}, 1fr );',
                ],
            ]
        );

        $this->end_controls_section();

        $default_view = [
            'per_view_desk'   => 4,
            'per_view_tab'    => 2,
            'per_view_mobile' => 1,
        ];
        $this->register_carousel_options( ['layout_condition' => true, 'per_view_default' => $default_view] );

        $this->start_controls_section(
            'section_wrapper_style',
            [
                'label' => esc_html__( 'Timeline Box', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label'      => esc_html__( 'Column Gap', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-history-timeline' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label'      => esc_html__( 'Row Gap', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-history-timeline' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_control(
            'line_color',
            [
                'label'     => esc_html__( 'Line Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .history-timeline-line' => 'background-color: {{VALUE}}',
                ],
            ]
        );

		$this->add_responsive_control(
			'line_height',
			[
				'label'     => esc_html__( 'Line height', 'limestone-toolkit' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 10,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .history-timeline-line' => 'height: {{SIZE}}{{UNIT}}',
				],
			]
		);

        $this->add_control(
            'content_area',
            [
                'label'     => esc_html__( 'Content', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .timeline-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'history_content_tab' );

        $this->start_controls_tab(
            'history_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'history_content_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .timeline-content, {{WRAPPER}} .timeline-content::before' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_box_shadow',
                'selector' => '{{WRAPPER}} .timeline-content',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'history_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'hover_history_content_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-history-box:hover .timeline-content, {{WRAPPER}} .limestone-history-box:hover .timeline-content::before' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'hover_content_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-history-box:hover .timeline-content',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'timeline_year_section',
            [
                'label' => esc_html__( 'Timeline year', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'year_size',
            [
                'label'      => esc_html__( 'Area Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-history-timeline' => '--year-size: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'year_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .timeline-year' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'year_bottom_gap',
            [
                'label'     => esc_html__( 'Bottom Gap', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 150,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .timeline-year' => 'margin-bottom: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'year_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .timeline-year',
            ]
        );

        $this->start_controls_tabs( 'year_tab' );

        $this->start_controls_tab(
            'normal_year_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'year_normal_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .timeline-year' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'year_normal_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .timeline-year' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'year_box_shadow',
                'selector' => '{{WRAPPER}} .timeline-year',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'hover_year_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'year_hover_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-history-box:hover .timeline-year' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'year_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-history-box:hover .timeline-year' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'hover_year_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-history-box:hover .timeline-year',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'title_des_section',
            [
                'label' => esc_html__( 'Title & Description', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-history-box:hover .title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_responsive_control(
            'title_gap',
            [
                'label'     => esc_html__( 'Bottom Gap', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'desc_heading',
            [
                'label'     => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'desc_hover_color',
            [
                'label'     => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-history-box:hover .description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .description',
            ]
        );

        $this->end_controls_section();

        $this->register_arrows_options( ['layout_condition' => true] );

        $this->register_dots_options( ['layout_condition' => true] );
    }

    /**
     * Render the widget output on the Frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['timeline_items'] ) ) {
            return;
        }

        $this->add_render_attribute( 'wrapper', 'class', 'limestone-history-timeline' );

        if( 'carousel' == $settings['layout'] ) {
            $this->add_render_attribute( 'wrapper', 'class', 'limestone-carousel-wrapper' );
        }
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="history-timeline-line"></div>
			<?php if( 'grid' == $settings['layout'] ) :
				foreach ( $settings['timeline_items'] as $index => $item ) {
					$this->render_single_item( $item, $index );
				}
			elseif( 'carousel' == $settings['layout'] ) : ?>
			<div class="limestone-carousel-active">
				<?php foreach ( $settings['timeline_items'] as $index => $item ) : ?>
				<div class="limestone-carousel-item">
					<?php $this->render_single_item( $item, $index ); ?>
				</div>
				<?php endforeach; ?>
			</div>
			<?php $this->render_carousel_navigation(); ?>

			<?php endif; ?>

		</div>
		<?php
    }

	/**
	 * Render Single Item
	 *
	 * @return void
	 */
	protected function render_single_item( $item, $index ) {
		?>
		<div class="limestone-history-box">
			<?php
			if( $item['year'] ) {
				$year_key = $this->get_repeater_setting_key( 'year', 'timeline_items', $index );
				$this->add_inline_editing_attributes( $year_key, 'none' );
				$this->add_render_attribute( $year_key, 'class', 'timeline-year' );

				printf( '<div %1$s>%2$s</div>',
					$this->get_render_attribute_string( $year_key ),
					lt_kses_basic( $item['year'] )
				);
			}
			?>
			<div class="timeline-content">
				<?php
				if( $item['title'] ) {
					$title_key = $this->get_repeater_setting_key( 'title', 'timeline_items', $index );
					$this->add_inline_editing_attributes( $title_key, 'none' );
					$this->add_render_attribute( $title_key, 'class', 'title' );

					printf( '<h5 %1$s>%2$s</h5>',
						$this->get_render_attribute_string( $title_key ),
						lt_kses_basic( $item['title'] )
					);
				}
				if( $item['description'] ) {
					$desc_key = $this->get_repeater_setting_key( 'description', 'timeline_items', $index );
					$this->add_inline_editing_attributes( $desc_key, 'basic' );
					$this->add_render_attribute( $desc_key, 'class', 'description' );

					printf( '<p %1$s>%2$s</p>',
						$this->get_render_attribute_string( $desc_key ),
						lt_kses_basic( $item['description'] )
					);
				}
				?>
			</div>
		</div>
		<?php
	}
}