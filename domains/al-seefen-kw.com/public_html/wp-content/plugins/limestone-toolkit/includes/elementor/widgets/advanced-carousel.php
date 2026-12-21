<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Advanced_Carousel extends Widget_Base {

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
        return 'limestone-advanced-carousel';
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
        return esc_html__( 'Advanced Carousel', 'limestone-toolkit' );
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
        return 'eicon-post-slider webtend-logo';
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
        return ['limestone', 'toolkit', 'advanced', 'slider', 'carousel'];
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
            'section_slides',
            [
                'label' => esc_html__( 'Slides', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $slides = new Repeater();

        $slides->add_control(
            'content_type',
            [
                'label'   => esc_html__( 'Content Type', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'content',
                'options' => [
                    'content'  => esc_html__( 'Content', 'limestone-toolkit' ),
                    'block'    => esc_html__( 'Builder Block', 'limestone-toolkit' ),
                    'template' => esc_html__( 'Elementor Templates', 'limestone-toolkit' ),
                ],
            ]
        );

        $slides->start_controls_tabs(
            'slide_content_tabs'
        );

        $slides->start_controls_tab(
            'slide_content_tabs_content',
            [
                'label'     => esc_html__( 'Content', 'limestone-toolkit' ),
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'subtitle',
            [
                'label'       => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'rows'        => 2,
                'placeholder' => esc_html__( 'Type your sub title here', 'limestone-toolkit' ),
                'condition'   => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'rows'        => 3,
                'placeholder' => esc_html__( 'Type your title here', 'limestone-toolkit' ),
                'condition'   => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__( 'Type your description here', 'limestone-toolkit' ),
                'condition'   => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'button_text',
            [
                'label'     => esc_html__( 'Button Text', 'limestone-toolkit' ),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__( 'Get Started', 'limestone-toolkit' ),
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'button_link',
            [
                'label'       => esc_html__( 'Button Link', 'limestone-toolkit' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'limestone-toolkit' ),
                'default'     => [
                    'url' => '#',
                ],
                'condition'   => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'button_icon',
            [
                'label'            => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'             => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'skin'             => 'inline',
                'label_block'      => false,
                'default'          => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
                'condition'        => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->end_controls_tab();

        $slides->start_controls_tab(
            'slide_background_tabs',
            [
                'label'     => esc_html__( 'Background', 'limestone-toolkit' ),
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'           => 'slider_background',
                'label'          => esc_html__( 'Background', 'limestone-toolkit' ),
                'types'          => ['classic', 'gradient'],
                'selector'       => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-item-bg',
                'separator'      => 'before',
                'style_transfer' => true,
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'image'      => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                    'color'      => [
                        'default' => '#0B0301',
                    ],
                ],
                'condition'      => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'overly_color',
            [
                'label'     => esc_html__( 'Overly Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-item-bg::before' => 'background: {{VALUE}};',
                ],
            ]
        );

        $slides->add_responsive_control(
            'overly_opacity',
            [
                'label'      => esc_html__( 'Opacity', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-item-bg::before' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $slides->end_controls_tab();

        $slides->start_controls_tab(
            'slide_content_tabs_style',
            [
                'label'     => esc_html__( 'Style', 'limestone-toolkit' ),
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $slides->add_control(
            'slide_content_custom',
            [
                'label'        => esc_html__( 'Custom', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'No', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'description'  => esc_html__( 'Set custom style that will only affect this specific slide.', 'limestone-toolkit' ),
                'default'      => 'no',
            ]
        );

        $slides->add_responsive_control(
            'single_slider_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'  => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'           => 'slide_content_background',
                'label'          => esc_html__( 'Background', 'limestone-toolkit' ),
                'types'          => ['classic', 'gradient'],
                'selector'       => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-content',
                'separator'      => 'before',
                'style_transfer' => true,
                'condition'      => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_control(
            'slide_content_horizontal_align',
            [
                'label'     => esc_html__( 'Horizontal Align', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'flex-start' => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center'     => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end'   => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-container' => 'justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_control(
            'slide_text_align',
            [
                'label'     => esc_html__( 'Text Align', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-content' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_control(
            'slide_content_color',
            [
                'label'     => esc_html__( 'Content Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .slider-subtitle, {{WRAPPER}} {{CURRENT_ITEM}} .slider-title, {{WRAPPER}} {{CURRENT_ITEM}} .slider-desc' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'slide_content_border',
                'label'     => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector'  => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-content',
                'condition' => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'      => 'single_content_shadow',
                'selector'  => '{{WRAPPER}} {{CURRENT_ITEM}} .slider-content',
                'condition' => [
                    'content_type'         => 'content',
                    'slide_content_custom' => 'yes',
                ],
            ]
        );

        $slides->end_controls_tab();

        $slides->end_controls_tabs();

        $slides->add_control(
            'block_id',
            [
                'label'     => esc_html__( 'Select Block', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => lt_select_builder_block(),
                'condition' => [
                    'content_type' => 'block',
                ],
                'default'   => '0',
            ]
        );

        $slides->add_control(
            'template_id',
            [
                'label'     => esc_html__( 'Select Template', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => lt_select_elementor_template(),
                'condition' => [
                    'content_type' => 'template',
                ],
                'default'   => '0',
            ]
        );

        $this->add_control(
            'slides',
            [
                'label'   => esc_html__( 'Items', 'limestone-toolkit' ),
                'type'    => Controls_Manager::REPEATER,
                'fields'  => $slides->get_controls(),
                'default' => [
                    [
                        'content_type'                 => 'content',
                        'subtitle'                     => esc_html__( 'Construction Company', 'limestone-toolkit' ),
                        'title'                        => esc_html__( 'Construction & Building Agency', 'limestone-toolkit' ),
                        'description'                  => esc_html__( 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form', 'limestone-toolkit' ),
                        'slider_background_background' => 'classic',
                        'slider_background_color'      => '#0B0301',
                        'slider_background_image'      => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                        'button_text'                  => esc_html__( 'Explore Services', 'limestone-toolkit' ),
                        'button_link'                  => ['url' => '#'],
                        'button_icon'                  => [
                            'value'   => 'fas fa-angle-double-right',
                            'library' => 'fa-solid',
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'       => esc_html__( 'HTML Tag', 'limestone-toolkit' ),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => [
                    'h1' => [
                        'title' => esc_html__( 'H1', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h1',
                    ],
                    'h2' => [
                        'title' => esc_html__( 'H2', 'limestone-toolkit' ),
                        'icon'  => 'eicon-editor-h2',
                    ],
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
                'default'     => 'h1',
                'toggle'      => false,
            ]
        );

        $this->end_controls_section();

        $this->register_carousel_options();

        $this->start_controls_section(
            'section_slider_item_style',
            [
                'label' => esc_html__( 'Slider Item', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_control(
            'content_animation',
            [
                'label'     => esc_html__( 'Animation', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => '',
                'options'   => [
                    ''                     => esc_html__( 'None', 'limestone-toolkit' ),
                    'slider_animate_left'  => esc_html__( 'Fade in Left', 'limestone-toolkit' ),
                    'slider_animate_right' => esc_html__( 'Fade in Right', 'limestone-toolkit' ),
                    'slider_animate_up'    => esc_html__( 'Fade in Up', 'limestone-toolkit' ),
                    'slider_animate_down'  => esc_html__( 'Fade in Down', 'limestone-toolkit' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .slick-active .slider-content > *' => 'animation-name: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slider_container_width',
            [
                'label'      => esc_html__( 'Container Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range'      => [
                    'px' => [
                        'min'  => 5,
                        'max'  => 1500,
                        'step' => 5,
                    ],
                    '%'  => [
                        'min'  => 1,
                        'max'  => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min'  => 0.1,
                        'max'  => 15,
                        'step' => 0.1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .slider-container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slider_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .slider-content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_slider_style',
            [
                'label' => esc_html__( 'Content Area', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slider_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range'      => [
                    'px' => [
                        'min'  => 5,
                        'max'  => 1500,
                        'step' => 5,
                    ],
                    '%'  => [
                        'min'  => 1,
                        'max'  => 100,
                        'step' => 1,
                    ],
                    'em' => [
                        'min'  => 0.1,
                        'max'  => 15,
                        'step' => 0.1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .slider-content' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slider_content_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .slider-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'slide_content_horizontal_align',
            [
                'label'     => esc_html__( 'Horizontal Align', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'flex-start' => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center'     => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end'   => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-container' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'slide_content_text_align',
            [
                'label'     => esc_html__( 'Text Align', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'start'  => [
                        'title' => esc_html__( 'Left', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'end'    => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'content_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'content_border',
                'placeholder' => '0',
                'separator'   => 'before',
                'selector'    => '{{WRAPPER}} .slider-content',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_box_shadow',
                'selector' => '{{WRAPPER}} .slider-content',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__( 'Content', 'limestone-toolkit' ),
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
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-content .slider-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typo',
                'selector' => '{{WRAPPER}} .slider-content .slider-title',
            ]
        );

        $this->add_control(
            'subtitle_heading',
            [
                'label'     => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'subtitle_spacing',
            [
                'label'     => esc_html__( 'Bottom Spacing (px)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .slider-content .slider-subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-content .slider-subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'subtitle_typo',
                'selector' => '{{WRAPPER}} .slider-content .slider-subtitle',
            ]
        );

        $this->add_control(
            'subtitle_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-content .slider-subtitle' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'description_heading',
            [
                'label'     => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'description_spacing',
            [
                'label'      => esc_html__( 'Top Spacing (px)', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors'  => [
                    '{{WRAPPER}} .slider-content .slider-desc' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-content .slider-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'description_typo',
                'selector' => '{{WRAPPER}} .slider-content .slider-desc',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_button_style',
            [
                'label' => esc_html__( 'Button', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'btn_margin',
            [
                'label'     => esc_html__( 'Margin Top', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-button' => 'margin-top: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_text_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'btn_typography',
                'selector' => '{{WRAPPER}} .limestone-button',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'btn_border',
                'selector' => '{{WRAPPER}} .limestone-button',
            ]
        );

        $this->add_control(
            'btn_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->add_control(
            'hover_animation',
            [
                'label'     => esc_html__( 'Hover Animation', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'hover-normal'     => esc_html__( 'Effect A', 'limestone-toolkit' ),
                    'hover-left'       => esc_html__( 'Effect B', 'limestone-toolkit' ),
                    'hover-right'      => esc_html__( 'Effect C', 'limestone-toolkit' ),
                    'hover-left-right' => esc_html__( 'Effect D', 'limestone-toolkit' ),
                    'hover-top'        => esc_html__( 'Effect E', 'limestone-toolkit' ),
                    'hover-bottom'     => esc_html__( 'Effect F', 'limestone-toolkit' ),
                    'hover-top-bottom' => esc_html__( 'Effect G', 'limestone-toolkit' ),
                ],
                'default'   => 'hover-left-right',
                'separator' => 'before',
            ]
        );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .limestone-button'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .limestone-button svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .limestone-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-button',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'button_hover_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .limestone-button:hover'     => 'color: {{VALUE}};',
                    '{{WRAPPER}} .limestone-button:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .limestone-button:before, {{WRAPPER}} .limestone-button:after' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'btn_hover_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-button:hover',
            ]
        );

        $this->add_control(
            'btn_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'btn_border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->register_arrows_options();
        $this->register_dots_options();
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
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="limestone-carousel-wrapper limestone-advanced-carousel">
            <div class="limestone-carousel-active has-animation-events">
                <?php foreach( $settings['slides'] as $index => $slide ) : ?>
                <div class="limestone-carousel-item elementor-repeater-item-<?php echo $slide['_id']; ?>">
                    <?php
                        if( 'template' === $slide['content_type'] || 'block' === $slide['content_type'] ) {
                            if ( 'template' === $slide['content_type'] ) {
                                $t_id = $slide['template_id'];
                            } elseif ( 'block' === $slide['content_type'] ) {
                                $t_id = $slide['block_id'];
                            }

                            echo Plugin::$instance->frontend->get_builder_content_for_display( $t_id, true );
                        } else {
                            $this->slider_content( $slide );
                        }
                    ?>
                </div>
                <?php endforeach; ?>
            </div>
			<?php $this->render_carousel_navigation(); ?>
        </div>
        <?php
    }

	/**
     * Render Single Slider Item
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     *
     * @access protected
     */
    protected function slider_content( $slide ) {
		$settings = $this->get_settings_for_display();

		?>
        <div class="slider-content-wrapper">
			<div class="slider-item-bg"></div>
			<div class="slider-container">
				<div class="slider-content">
					<?php
						if ( ! empty( $slide['subtitle'] ) ) {
							$this->add_render_attribute( 'subtitle', 'class', 'slider-subtitle' );

							printf( '<span %1$s>%2$s</span>',
								$this->get_render_attribute_string( 'subtitle' ),
								esc_html( $slide['subtitle'] )
							);
						}
						if ( ! empty( $slide['title'] ) ) {
							$this->add_render_attribute( 'title', 'class', 'slider-title' );

							printf( '<%1$s %2$s>%3$s</%1$s>',
								lt_escape_tags( $settings['title_tag'], 'h2' ),
								$this->get_render_attribute_string( 'title' ),
								lt_kses_basic( $slide['title'] )
							);
						}
						if ( ! empty( $slide['description'] ) ) {
							$this->add_render_attribute( 'description', 'class', 'slider-desc' );

							printf( '<p %1$s>%2$s</p>',
								$this->get_render_attribute_string( 'description' ),
								lt_kses_basic( $slide['description'] )
							);
						}
					?>
					<?php if ( ! empty( $slide['button_link']['url'] ) ) :
						$this->add_link_attributes( 'button', $slide['button_link'] );
						$this->add_render_attribute( 'button', 'class', 'slider-button limestone-button icon-right' );

						if ( $settings['hover_animation'] ) {
							$this->add_render_attribute( 'button', 'class', $settings['hover_animation'] );
						}
					?>
					<a <?php $this->print_render_attribute_string( 'button' );?>>
						<?php if ( ! empty( $slide['button_text'] ) ): ?>
						<span class="button-text"><?php echo esc_html( $slide['button_text'] ) ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $slide['button_icon']['value'] ) ): ?>
						<span class="button-icon">
							<?php Icons_Manager::render_icon( $slide['button_icon'], [] ); ?>
						</span>
						<?php endif; ?>
					</a>
					<?php endif; ?>
				</div>
			</div>
        </div>
        <?php
	}
}