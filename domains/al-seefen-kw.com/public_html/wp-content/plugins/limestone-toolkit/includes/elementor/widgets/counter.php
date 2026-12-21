<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Counter extends Widget_Base {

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
        return 'limestone-counter';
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
        return esc_html__( 'Counter', 'limestone-toolkit' );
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
        return 'eicon-counter webtend-logo';
    }

    /**
     * Retrieve the list of categories the widget belongs to.
     *
     * Used to determine where to display the widget in the editor.
     *
     * Note that currently Elementor supports only one category.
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
        return ['limestone', 'toolkit', 'webtend', 'counter', 'fun', 'Fact'];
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
            'section_content',
            [
                'label' => esc_html__( 'Counter', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'starting_number',
            [
                'label'   => esc_html__( 'Starting Number', 'limestone-toolkit' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 1,
                'min'     => 1,
            ]
        );

        $this->add_control(
            'ending_number',
            [
                'label'   => esc_html__( 'Ending Number', 'limestone-toolkit' ),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 1,
                'default' => 100,
            ]
        );

        $this->add_control(
            'prefix',
            [
                'label'       => esc_html__( 'Number Prefix', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => esc_html__( 'Plus', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'suffix',
            [
                'label'       => esc_html__( 'Number Suffix', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '+',
                'placeholder' => esc_html__( 'Plus', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'duration',
            [
                'label'   => esc_html__( 'Animation Duration', 'limestone-toolkit' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3000,
                'min'     => 100,
                'step'    => 100,
            ]
        );

        $this->add_control(
            'thousand_separator',
            [
                'label'     => esc_html__( 'Thousand Separator', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SWITCHER,
                'default'   => 'yes',
                'label_on'  => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off' => esc_html__( 'Hide', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'thousand_separator_char',
            [
                'label'     => esc_html__( 'Separator', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'condition' => [
                    'thousand_separator' => 'yes',
                ],
                'options'   => [
                    ''  => esc_html__( 'Default', 'limestone-toolkit' ),
                    '.' => esc_html__( 'Dot', 'limestone-toolkit' ),
                    ',' => esc_html__( 'Comma', 'limestone-toolkit' ),
                    ' ' => esc_html__( 'Space', 'limestone-toolkit' ),
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_title_desc',
            [
                'label' => esc_html__( 'Title & Description', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'title_text',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Counter Title', 'limestone-toolkit' ),
                'default'     => esc_html__( 'Years Of Experience', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description_text',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__( 'Enter description', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'       => esc_html__( 'HTML Tag', 'limestone-toolkit' ),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => [
                    'h3' => [
                        'title' => esc_html__( 'H3', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h3',
                    ],
                    'h4' => [
                        'title' => esc_html__( 'H4', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h4',
                    ],
                    'h5' => [
                        'title' => esc_html__( 'H5', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h5',
                    ],
                    'h6' => [
                        'title' => esc_html__( 'H6', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h6',
                    ],
                ],
                'default'     => 'h6',
                'toggle'      => false,
            ]
        );

        $this->add_control(
            'inline_counter_title',
            [
                'label'        => esc_html__( 'Inline Counter & Title', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'No', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'icon_section',
            [
                'label' => esc_html__( 'Icon', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'icon_type',
            [
                'label'   => esc_html__( 'Icon Type', 'limestone-toolkit' ),
                'type'    => Controls_Manager::CHOOSE,
                'toggle'  => false,
                'default' => 'icon',
                'options' => [
                    'icon'  => [
                        'title' => esc_html__( 'Icon', 'limestone-toolkit' ),
                        'icon'  => 'fas fa-star',
                    ],
                    'image' => [
                        'title' => esc_html__( 'Image', 'limestone-toolkit' ),
                        'icon'  => 'far fa-image',
                    ],
                ],
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
				'default'     => [
                    'value'   => 'fas fa-square-full',
                    'library' => 'fa-solid',
                ],
                'condition'   => [
                    'icon_type' => 'icon',
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'selected_image',
            [
                'label'       => esc_html__( 'Image Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::MEDIA,
                'render_type' => 'template',
                'default'     => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition'   => [
                    'icon_type' => 'image',
                ],
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label'      => esc_html__( 'Icon Position', 'limestone-toolkit' ),
                'type'       => Controls_Manager::CHOOSE,
                'default'    => 'top',
                'options'    => [
                    'left'  => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'top'   => [
                        'title' => esc_html__( 'Top', 'limestone-toolkit' ),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default'    => 'top',
                'toggle'     => false,
                'conditions' => [
                    'relation' => 'or',
                    'terms'    => [
                        [
                            'name'     => 'selected_icon[value]',
                            'operator' => '!=',
                            'value'    => '',
                        ],
                        [
                            'name'     => 'selected_image[url]',
                            'operator' => '!=',
                            'value'    => '',
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'icon_vertical_alignment',
            [
                'label'     => esc_html__( 'Icon Vertical Alignment', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'flex-start' => [
                        'title' => esc_html__( 'Top', 'limestone-toolkit' ),
                        'icon'  => 'eicon-v-align-top',
                    ],
                    'center'     => [
                        'title' => esc_html__( 'Middle', 'limestone-toolkit' ),
                        'icon'  => 'eicon-v-align-middle',
                    ],
                    'flex-end'   => [
                        'title' => esc_html__( 'Bottom', 'limestone-toolkit' ),
                        'icon'  => 'eicon-v-align-bottom',
                    ],
                ],
                'default'   => 'center',
                'toggle'    => false,
                'condition' => [
                    'icon_position' => ['left', 'right'],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_counter_box',
            [
                'label' => esc_html__( 'Counter Box', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_align',
            [
                'label'   => esc_html__( 'Alignment', 'limestone-toolkit' ),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'text-left'   => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'text-center' => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'text-right'  => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'toggle'  => false,
                'default' => 'text-left',
            ]
        );

        $this->add_responsive_control(
            'info_box_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-counter-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'info_box_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-counter-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'counter_box_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .limestone-counter-box',
            ]
        );

        $this->add_responsive_control(
            'info_box_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-counter-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->start_controls_tabs( 'counter_box_tab' );

        $this->start_controls_tab(
            'counter_box_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'counter_box_bg',
                'selector' => '{{WRAPPER}} .limestone-counter-box',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'counter_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-counter-box',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'counter_box_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'counter_box_hover_bg',
                'selector' => '{{WRAPPER}} .limestone-counter-box::before',
            ]
        );

        $this->add_control(
            'counter_box_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'counter_box_border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'counter_box_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-counter-box:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_icon',
            [
                'label'      => esc_html__( 'Icon/Image', 'limestone-toolkit' ),
                'tab'        => Controls_Manager::TAB_STYLE,
                'conditions' => [
                    'relation' => 'or',
                    'terms'    => [
                        [
                            'name'     => 'selected_icon[value]',
                            'operator' => '!=',
                            'value'    => '',
                        ],
                        [
                            'name'     => 'selected_image[url]',
                            'operator' => '!=',
                            'value'    => '',
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_area_size',
            [
                'label'      => esc_html__( 'Area Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 6,
                        'max' => 500,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_font_size',
            [
                'label'      => esc_html__( 'Font Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'icon_type' => 'icon',
                ],
            ]
        );

		$this->add_responsive_control(
            'icon_rotate',
            [
                'label'     => esc_html__( 'Icon Rotate', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min'  => -360,
                        'max'  => 360,
                        'step' => 5,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .counter-icon i, {{WRAPPER}} .counter-icon svg, {{WRAPPER}} .counter-icon img' => 'transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

		$this->add_control(
            'icon_image_pop',
            [
                'label'        => esc_html__( 'Image Icon', 'limestone-toolkit' ),
                'type'         => Controls_Manager::POPOVER_TOGGLE,
                'label_off'    => esc_html__( 'None', 'limestone-toolkit' ),
                'label_on'     => esc_html__( 'Custom', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [
                    'icon_type' => 'image',
                ],
            ]
        );

        $this->start_popover();

        $this->add_responsive_control(
            'icon_img_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'vh', 'vw'],
                'range'      => [
                    'px' => [
                        'min' => 6,
                        'max' => 500,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'icon_type'      => 'image',
                    'icon_image_pop' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_img_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'vh', 'vw'],
                'range'      => [
                    'px' => [
                        'min' => 6,
                        'max' => 500,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon img' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'icon_type'      => 'image',
                    'icon_image_pop' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'icon_img_fit',
            [
                'label'     => esc_html__( 'Object Fit', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__( 'Default', 'limestone-toolkit' ),
                    'cover'      => esc_html__( 'Cover', 'limestone-toolkit' ),
                    'fill'       => esc_html__( 'Fill', 'limestone-toolkit' ),
                    'contain'    => esc_html__( 'Contain', 'limestone-toolkit' ),
                    'none'       => esc_html__( 'None', 'limestone-toolkit' ),
                    'scale-down' => esc_html__( 'Scale Down', 'limestone-toolkit' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .counter-icon img' => 'object-fit: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type'      => 'image',
                    'icon_image_pop' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'icon_img_position',
            [
                'label'     => esc_html__( 'Object Position', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''       => esc_html__( 'Default', 'limestone-toolkit' ),
                    'top'    => esc_html__( 'Top', 'limestone-toolkit' ),
                    'bottom' => esc_html__( 'Bottom', 'limestone-toolkit' ),
                    'left'   => esc_html__( 'left', 'limestone-toolkit' ),
                    'right'  => esc_html__( 'Right', 'limestone-toolkit' ),
                    'center' => esc_html__( 'Center', 'limestone-toolkit' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .counter-icon img' => 'object-position: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type'      => 'image',
                    'icon_image_pop' => 'yes',
                ],
            ]
        );

        $this->end_popover();

        $this->start_controls_tabs( 'icon_tabs' );

        $this->start_controls_tab(
            'icon_colors_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-icon'       => 'color: {{VALUE}};',
                    '{{WRAPPER}} .counter-icon svg *' => 'fill: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type!' => 'image',
                ],
            ]
        );

		$this->add_control(
			'icon_background_color',
			[
				'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'icon_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .counter-icon',
            ]
        );

        $this->add_responsive_control(
            'icon_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .counter-icon'     => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .counter-icon img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'icon_shadow',
                'selector' => '{{WRAPPER}} .counter-icon',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'icon_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-icon'       => 'color: {{VALUE}};',
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-icon svg *' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type!' => 'image',
                ],
            ]
        );

		$this->add_control(
			'icon_hover_background_color',
			[
				'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .limestone-counter-box:hover .counter-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

        $this->add_control(
            'icon_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-icon' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_border_border!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_hover_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-icon'     => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-icon img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'icon_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-counter-box:hover .counter-icon',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_counter_style',
            [
                'label' => esc_html__( 'Counter', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'counter_typography',
                'selector' => '{{WRAPPER}} .counter-wrap',
            ]
        );

        $this->start_controls_tabs( 'tabs-counter_style' );

        $this->start_controls_tab(
            'tab_counter_style_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'counter_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-wrap' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_counter_style_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'counter_hover_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-wrap' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'counter_bottom_space',
            [
                'label'     => esc_html__( 'Spacing', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .counter-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_title_desc_style',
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .counter-title',
            ]
        );

        $this->add_control(
            'title_divider',
            [
                'label'        => esc_html__( 'Show Divider', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_responsive_control(
            'divider_size',
            [
                'label'      => esc_html__( 'Divider Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title-divider' => 'height: {{SIZE}}{{UNIT}}',
                ],
                'condition'  => [
                    'title_divider' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'divider_top_spacing',
            [
                'label'      => esc_html__( 'Spacing(Top)', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title-divider' => 'margin-top: {{SIZE}}{{UNIT}}',
                ],
                'condition'  => [
                    'title_divider' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'divider_bottom_spacing',
            [
                'label'      => esc_html__( 'Spacing(Bottom)', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title-divider' => 'margin-bottom: {{SIZE}}{{UNIT}}',
                ],
                'condition'  => [
                    'title_divider' => 'yes',
                ],
            ]
        );

        $this->start_controls_tabs( 'title_tabs' );

        $this->start_controls_tab(
            'title_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'divider_color',
            [
                'label'     => esc_html__( 'Divider Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title-divider' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'title_divider' => 'yes',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'title_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_divider_color',
            [
                'label'     => esc_html__( 'Divider Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .title-divider' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'title_divider' => 'yes',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'desc_heading',
            [
                'label'     => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .counter-desc',
            ]
        );

        $this->add_responsive_control(
            'desc_top_space',
            [
                'label'     => esc_html__( 'Spacing', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .counter-desc' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_desc_style' );

        $this->start_controls_tab(
            'tabs_desc_style_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_desc_style_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'desc_hover_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-counter-box:hover .counter-desc' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'description_text!' => '',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    /**
     * Render the widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    public function render() {
        $settings = $this->get_settings_for_display();

        $this->add_render_attribute( 'counter', [
            'class'           => 'elementor-counter-number',
            'data-duration'   => $settings['duration'],
            'data-to-value'   => $settings['ending_number'],
            'data-from-value' => $settings['starting_number'],
        ] );

        if ( ! empty( $settings['thousand_separator'] ) ) {
            $delimiter = empty( $settings['thousand_separator_char'] ) ? ',' : $settings['thousand_separator_char'];
            $this->add_render_attribute( 'counter', 'data-delimiter', $delimiter );
        }

		$this->add_render_attribute( 'wrapper', [
			'class' => 'limestone-counter-box ' . $settings['text_align'] . ' icon-' . $settings['icon_position']
		]);

        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrapper' ) ?>>
			<?php if ( ( 'image' == $settings['icon_type'] && $settings['selected_image']['url'] ) || ( 'icon' == $settings['icon_type'] && $settings['selected_icon']['value'] ) ) : ?>
			<div class="counter-icon">
				<?php
					if ( 'icon' == $settings['icon_type'] ) {
						Icons_Manager::render_icon( $settings['selected_icon'] );
					} elseif ( 'image' == $settings['icon_type'] ) {
						printf( '<img src="%1$s">',
							esc_url( $settings['selected_image']['url'] )
						);
					}
				?>
			</div>
			<?php endif; ?>
            <div class="counter-inner">
                <?php if ( $settings['ending_number'] && $settings['starting_number'] ): ?>
                <div class="counter-wrap">
                    <?php
                        if ( $settings['prefix'] ) {
                            printf( '<span class="counter-prefix">%1$s</span>',
                                esc_html( $settings['prefix'] )
                            );
                        }

                        if ( $settings['ending_number'] && $settings['starting_number'] ) {
                            printf( '<span %1$s>%2$s</span>',
                                $this->get_render_attribute_string( 'counter' ),
                                esc_html( $settings['starting_number'] )
                            );
                        }

                        if ( $settings['suffix'] ) {
                            printf( '<span class="counter-suffix">%1$s</span>',
                                esc_html( $settings['suffix'] )
                            );
                        }

						if ( 'yes' === $settings['inline_counter_title'] && $settings['title_text'] ) {
							$this->add_render_attribute( 'title_text', 'class', 'counter-title' );
							$this->add_inline_editing_attributes( 'title_text', 'none' );

							printf( '<%1$s %2$s>%3$s</%1$s>',
								tag_escape( $settings['title_tag'] ),
								$this->get_render_attribute_string( 'title_text' ),
								lt_kses_basic( $settings['title_text'] )
							);
						}
                    ?>
                </div>
                <?php endif;?>
                <?php
                    if ( 'yes' !== $settings['inline_counter_title'] && $settings['title_text'] ) {
                        $this->add_render_attribute( 'title_text', 'class', 'counter-title' );
                        $this->add_inline_editing_attributes( 'title_text', 'none' );

                        printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['title_tag'] ),
                            $this->get_render_attribute_string( 'title_text' ),
                            lt_kses_basic( $settings['title_text'] )
                        );
                    }

					if ( 'yes' === $settings['title_divider'] ) : ?>
					<span class="title-divider"></span>
					<?php endif;

                    if ( ! empty( $settings['description_text'] ) ) {
                        $this->add_render_attribute( 'description_text', 'class', 'counter-desc' );
                        $this->add_inline_editing_attributes( 'description_text', 'basic' );

                        printf( '<p %1$s>%2$s</p>',
                            $this->get_render_attribute_string( 'description_text' ),
                            lt_kses_basic( $settings['description_text'] )
                        );
                    }
                ?>
            </div>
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
            var iconHTML = elementor.helpers.renderIcon( view, settings.selected_icon, {}, 'i' , 'object' );

			view.addRenderAttribute( 'wrapper', {
				'class' : 'limestone-counter-box ' + settings.text_align + ' icon-' + settings.icon_position
			} );

            view.addRenderAttribute( 'title_text', 'class', 'counter-title' );
            view.addInlineEditingAttributes( 'title_text', 'none' );

            var wrapper_class = 'limestone-counter-box ' + settings.text_align + ' icon-' + settings.icon_position;
        #>
        <div {{{ view.getRenderAttributeString('wrapper') }}}>
            <# if (( settings.selected_image.url && settings.icon_type == 'image' ) || ( settings.selected_icon.value  && settings.icon_type == 'icon' )) { #>
            <div class="counter-icon">
                <# if ( settings.selected_image.url && settings.icon_type == 'image' ) { #>
                    <img src="{{{settings.selected_image.url}}}" alt="{{{ settings.title_text }}}">
                <# } else if ( settings.selected_icon.value  && settings.icon_type == 'icon' ) { #>
                    <# if ( iconHTML && iconHTML.rendered ) { #>
                        {{{ iconHTML.value }}}
                    <# } #>
                <# } #>
            </div>
            <# } #>
            <div class="counter-inner">
                <# if ( settings.ending_number && settings.starting_number ) { #>
                <div class="counter-wrap">
                    <# if( settings.prefix ) { #>
					<span class="counter-prefix">{{{ settings.prefix }}}</span>
                    <# } #>
                    <span class="elementor-counter-number" data-duration="{{ settings.duration }}" data-to-value="{{ settings.ending_number }}" data-delimiter="{{ settings.thousand_separator ? settings.thousand_separator_char || ',' : '' }}">{{{ settings.starting_number }}}</span>
                    <# if( settings.suffix ) { #>
					<span class="counter-suffix">{{{ settings.suffix }}}</span>
                    <# } #>
					<# if( 'yes' == settings.inline_counter_title &&  settings.title_text ) { #>
						<{{{ settings.title_tag }}} {{{ view.getRenderAttributeString( 'title_text' ) }}}>{{{ settings.title_text }}}</{{{ settings.title_tag }}}>
					<# } #>
                </div>
                <# } #>
                <# if( 'yes' != settings.inline_counter_title &&  settings.title_text ) { #>
                    <{{{ settings.title_tag }}} {{{ view.getRenderAttributeString( 'title_text' ) }}}>{{{ settings.title_text }}}</{{{ settings.title_tag }}}>
                <# } #>
				<# if ( 'yes' == settings.title_divider ) { #>
				<span class="title-divider"></span>
				<# } #>
                <# if ( settings.description_text ) {
                    view.addRenderAttribute( 'description_text', 'class', 'counter-desc' );
                    view.addInlineEditingAttributes( 'description_text', 'basic' ); #>
                    <p {{{ view.getRenderAttributeString('description_text') }}}>
                        {{{ settings.description_text }}}
                    </p>
                <# } #>
            </div>
        </div>
        <?php
    }
}