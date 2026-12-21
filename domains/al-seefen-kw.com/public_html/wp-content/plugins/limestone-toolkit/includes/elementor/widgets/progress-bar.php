<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Progress_Bar extends Widget_Base {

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
        return 'limestone-progress-bar';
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
        return esc_html__( 'Progress Bar', 'limestone-toolkit' );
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
        return 'eicon-skill-bar webtend-logo';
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
        return ['jquery-numerator'];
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
        return ['limestone', 'toolkit', 'webtend', 'skill', 'progress', 'circle'];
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
            'section_general',
            [
                'label' => esc_html__( 'Progress Bar', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'bar_type',
            [
                'label'       => esc_html__( 'Type', 'limestone-toolkit' ),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    'line'   => esc_html__( 'Line', 'limestone-toolkit' ),
                    'circle' => esc_html__( 'Circle', 'limestone-toolkit' ),
                ],
                'default'     => 'line',
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => esc_html__( 'Business Experience', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'percentage',
            [
                'label'   => esc_html__( 'Percentage', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 89,
                    'unit' => '%',
                ],
            ]
        );

        $this->add_control(
            'title_position',
            [
                'label'       => esc_html__( 'Title Position', 'limestone-toolkit' ),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    'title-top'    => esc_html__( 'Top', 'limestone-toolkit' ),
                    'title-bottom' => esc_html__( 'Bottom', 'limestone-toolkit' ),
                ],
                'default'     => 'title-top',
            ]
        );

		$this->add_control(
			'text_alignment',
			[
				'label'     => esc_html__( 'Alignment', 'limestone-toolkit' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'text-left' => [
						'title' => esc_html__( 'Left', 'limestone-toolkit' ),
						'icon'  => 'eicon-text-align-left',
					],
					'text-center'     => [
						'title' => esc_html__( 'Center', 'limestone-toolkit' ),
						'icon'  => 'eicon-text-align-center',
					],
					'text-right'   => [
						'title' => esc_html__( 'Right', 'limestone-toolkit' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'condition' => [
					'bar_type' => 'circle',
				],
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'progress_section_style',
            [
                'label' => esc_html__( 'Progress Box', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-progress-bar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-progress-bar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'box_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-progress-bar',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-progress-bar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-progress-bar' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'progress_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-progress-bar',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'bar_style',
            [
                'label' => esc_html__( 'Progress Bar', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'line_color',
            [
                'label'     => esc_html__( 'Line Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-progress-wrapper' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'bar_type' => 'line',
                ],
            ]
        );

        $this->add_control(
            'base_color',
            [
                'label'     => esc_html__( 'Base Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-progress-bar' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'bar_type' => 'line',
                ],
            ]
        );

        $this->add_responsive_control(
            'line_height',
            [
                'label'      => esc_html__( 'Line Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 50,
                        'step' => 1,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 7,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .elementor-progress-wrapper' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'bar_type' => 'line',
                ],
            ]
        );

        $this->add_control(
            'circle_base_color',
            [
                'label'     => esc_html__( 'Base Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'bar_type' => 'circle',
                ],
            ]
        );

        $this->add_control(
            'circle_line_color',
            [
                'label'     => esc_html__( 'Line Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'bar_type' => 'circle',
                ],
            ]
        );

        $this->add_responsive_control(
            'bar_width',
            [
                'label'      => esc_html__( 'Bar Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 200,
                        'step' => 1,
                    ],
                ],
                'condition'  => [
                    'bar_type' => 'circle',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .circle-progress' => '--line-width: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_responsive_control(
            'canvas_size',
            [
                'label'      => esc_html__( 'Canvas Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 500,
                        'step' => 1,
                    ],
                ],
                'condition'  => [
                    'bar_type' => 'circle',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .circle-progress' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'canvas_color',
            [
                'label'     => esc_html__( 'Canvas Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .circle-progress::before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'bar_type' => 'circle',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_style',
            [
                'label' => esc_html__( 'Content', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_header',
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
                    '{{WRAPPER}} .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_responsive_control(
            'title_gap',
            [
                'label'      => esc_html__( 'Gap', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-progress-bar' => '--title-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'percentage_header',
            [
                'label'     => esc_html__( 'Percentage', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'percentage_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-counter-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'percentage_typography',
                'selector' => '{{WRAPPER}} .elementor-counter-number',
            ]
        );

        $this->end_controls_section();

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

        $this->add_render_attribute( 'title', 'class', 'title' );
        $this->add_inline_editing_attributes( 'title', 'none' );

        $this->add_render_attribute( 'counter', [
            'class'         => 'elementor-counter-number',
            'data-duration' => '2000',
            'data-to-value' => $settings['percentage']['size'],
        ] );

        $this->add_render_attribute( 'progressbar_wrap', [
            'class'         => 'elementor-progress-wrapper',
            'role'          => 'progressbar',
            'aria-valuemin' => '0',
            'aria-valuemax' => '100',
            'aria-valuenow' => $settings['percentage']['size'],
        ] );

        $this->add_render_attribute( 'progressbar', [
            'class'    => 'elementor-progress-bar',
            'data-max' => $settings['percentage']['size'],
        ] );

        $this->add_render_attribute( 'chart', [
            'class'        => 'progress-chart',
            'data-percent' => $settings['percentage']['size'],
        ] );

		$circle_base_color = $settings['circle_base_color'] ? $settings['circle_base_color'] : '#f5f5f5';
		$circle_line_color = $settings['circle_line_color'] ? $settings['circle_line_color'] : '#ff8f26';

        $this->add_render_attribute( 'circle_progress', [
            'class'           => 'circle-progress',
            'data-percent'    => $settings['percentage']['size'],
            'data-base-color' => $circle_base_color,
            'data-line-color' => $circle_line_color,
			'style'           => 'background: '. $circle_base_color .';'
        ] );

		$this->add_render_attribute( 'progress_box', [
            'class' => 'limestone-progress-bar bar-' . $settings['bar_type'] . ' ' . $settings['title_position'] . ' ' . $settings['text_alignment'],
        ] );

        ?>
		<div <?php $this->print_render_attribute_string( 'progress_box' ) ?>>
			<?php if ( 'circle' === $settings['bar_type'] ): ?>
			<?php if ( ! empty( $settings['title'] ) ) : ?>
			<div class="progress-header">
				<span <?php $this->print_render_attribute_string( 'title' ); ?>>
					<?php echo lt_kses_basic( $settings['title'] ) ?>
				</span>
			</div>
			<?php endif; ?>
			<div <?php $this->print_render_attribute_string( 'circle_progress' ); ?>>
				<span <?php $this->print_render_attribute_string( 'counter' ); ?>>
					<?php echo esc_html__( '0', 'limestone-toolkit') ?>
				</span>
			</div>
			<?php else: ?>
			<div class="progress-header">
				<?php if ( ! empty( $settings['title'] ) ) : ?>
				<span <?php $this->print_render_attribute_string( 'title' ); ?>>
					<?php echo esc_html( $settings['title'] ) ?>
				</span>
				<?php endif; ?>
				<span <?php $this->print_render_attribute_string( 'counter' ); ?>>
					<?php echo esc_html__( '0', 'limestone-toolkit') ?>
				</span>
			</div>
			<div <?php $this->print_render_attribute_string( 'progressbar_wrap' ); ?>>
				<div <?php $this->print_render_attribute_string( 'progressbar' ); ?>></div>
			</div>
			<?php endif;?>
        </div>
		<?php
	}

	 /**
     * Render heading widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function content_template() {
		?>
		<#
			view.addRenderAttribute( 'title', 'class', 'title' );
			view.addInlineEditingAttributes( 'title', 'none' );

			view.addRenderAttribute( 'counter', {
				'class'         : 'elementor-counter-number',
				'data-duration' : 2000,
				'data-to-value' : settings.percentage.size
			} );

			view.addRenderAttribute( 'progressbar_wrap', {
				'class'         : 'elementor-progress-wrapper',
				'role'          : 'progressbar',
				'aria-valuemin' : 0,
           		'aria-valuemax' : 100,
				'aria-valuenow' : settings.percentage.size
			} );

			view.addRenderAttribute( 'progressbar', {
				'class'    : 'elementor-progress-bar',
           		'data-max' : settings.percentage.size
			} );

			view.addRenderAttribute( 'chart', {
				'class'        : 'progress-chart',
           		'data-percent' : settings.percentage.size
			} );

			var circleBaseColor = settings.circle_base_color ? settings.circle_base_color : '#f5f5f5';
			var circleLineColor = settings.circle_line_color ? settings.circle_line_color : '#ff8f26';

			view.addRenderAttribute( 'circle_progress', {
				'class'           : 'circle-progress',
				'data-percent'    : settings.percentage.size,
				'data-base-color' : circleBaseColor,
				'data-line-color' : circleLineColor,
			} );

			view.addRenderAttribute( 'progress_box', {
				'class'    : 'limestone-progress-bar bar-' + settings.bar_type + ' ' + settings.title_position + ' ' + settings.text_alignment,
           		'data-max' : settings.percentage.size
			} );
		#>
		<div {{{ view.getRenderAttributeString('progress_box') }}}>
			<# if ( 'circle' == settings.bar_type ) { #>
			<# if ( settings.title ) { #>
			<div class="progress-header">
				<span {{{ view.getRenderAttributeString('title') }}}>
				{{{ settings.title }}}
				</span>
			</div>
			<# } #>
			<div {{{ view.getRenderAttributeString('circle_progress') }}}>
				<span {{{ view.getRenderAttributeString('counter') }}}>0</span>
			</div>
			<# } else { #>
			<div class="progress-header">
				<# if ( settings.title ) { #>
				<span {{{ view.getRenderAttributeString('title') }}}>
				{{{ settings.title }}}
				</span>
				<# } #>
				<span {{{ view.getRenderAttributeString('counter') }}}>0</span>
			</div>
			<div {{{ view.getRenderAttributeString('progressbar_wrap') }}}>
				<div {{{ view.getRenderAttributeString('progressbar') }}}></div>
			</div>
			<# } #>
		</div>
		<?php
	}
}