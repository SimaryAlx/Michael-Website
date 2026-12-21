<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Fancy_Info_Box extends Widget_Base {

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
        return 'limestone-fancy-info-box';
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
        return esc_html__( 'Fancy Info Box', 'limestone-toolkit' );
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
        return 'eicon-icon-box webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'fancy', 'info', 'iconic'];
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
            'section_content_heading',
            [
                'label' => esc_html__( 'Title & Description', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label'       => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter subtitle', 'limestone-toolkit' ),
                'default'     => esc_html__( '01', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter title', 'limestone-toolkit' ),
                'default'     => esc_html__( 'Construction & Planning', 'limestone-toolkit' ),
                'label_block' => true,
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
                'default'     => 'h4',
                'toggle'      => false,
            ]
        );

        $this->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'To take a trivial example which undertakes laborious way.', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter description', 'limestone-toolkit' ),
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
                    'value'   => 'far fa-grin',
                    'library' => 'fa-regular',
                ],
                'condition'   => [
                    'icon_type' => 'icon',
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'image',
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

        $this->end_controls_section();

        $this->start_controls_section(
            'section_content_read_more',
            [
                'label' => esc_html( 'Read More', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label'       => esc_html__( 'Text', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Read More', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Read More', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'read_more_link',
            [
                'label'       => esc_html__( 'Link to', 'limestone-toolkit' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'limestone-toolkit' ),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'read_more_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'default'     => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
                'label_block' => false,
                'skin'        => 'inline',
            ]
        );

        $this->add_control(
            'read_more_icon_align',
            [
                'label'     => esc_html__( 'Icon Position', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'right',
                'options'   => [
                    'left'  => esc_html__( 'Left', 'limestone-toolkit' ),
                    'right' => esc_html__( 'Right', 'limestone-toolkit' ),
                ],
                'condition' => [
                    'read_more_icon[value]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'box_style_section',
            [
                'label' => esc_html__( 'Info Box', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'box_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-fancy-info-box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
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
                    'text-right'  => [
                        'title' => esc_html__( 'Right', 'limestone-toolkit' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'toggle'  => false,
                'default' => 'text-left',
            ]
        );

        $this->add_control(
            'content_area_heading',
            [
                'label'     => esc_html__( 'Content Area', 'limestone-toolkit' ),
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
                    '{{WRAPPER}} .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'content_area_tabs' );

        $this->start_controls_tab(
            'content_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_normal_background',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .content',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_normal_shadow',
                'selector' => '{{WRAPPER}} .content',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'content_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_hover_background',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'content_hover_border',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .content' => 'border-color: {{VALUE}}',
                ],
                'condition' => [
                    'content_border_border!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-fancy-info-box:hover .content',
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
                            'name'     => 'image[url]',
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
                    '{{WRAPPER}} .icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .icon' => 'font-size: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .icon i, {{WRAPPER}} .icon svg, {{WRAPPER}} .icon img' => 'transform: rotate({{SIZE}}deg);',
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
                    '{{WRAPPER}} .icon img' => 'width: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .icon img' => 'height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .icon img' => 'object-fit: {{VALUE}};',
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
                    '{{WRAPPER}} .icon img' => 'object-position: {{VALUE}};',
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
                    '{{WRAPPER}} .icon' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type!' => 'image',
                ],
            ]
        );

        $this->add_control(
            'icon_background',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'icon_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .icon',
            ]
        );

        $this->add_responsive_control(
            'icon_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .icon'     => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .icon img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'icon_shadow',
                'selector' => '{{WRAPPER}} .icon',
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
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .icon' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_type!' => 'image',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_bg',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .icon' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .icon' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_border_border!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'icon_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-fancy-info-box:hover .icon',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_color_typo_style',
            [
                'label' => esc_html__( 'Color & Typography', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'subtitle_heading',
            [
                'label' => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .subtitle',
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'subtitle_hover_color',
            [
                'label'     => esc_html__( 'Color(Hover)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'subtitle_space',
            [
                'label'      => esc_html__( 'Bottom Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label'     => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .title',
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

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__( 'Color(Hover)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_space',
            [
                'label'      => esc_html__( 'Bottom Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .description',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'desc_hover_color',
            [
                'label'     => esc_html__( 'Color(Hover)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_read_more',
            [
                'label' => esc_html__( 'Read More', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'read_more_typography',
                'selector' => '{{WRAPPER}} .read-more-btn',
            ]
        );

        $this->add_responsive_control(
            'read_more_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .read-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'read_more_border',
                'placeholder' => '0',
                'separator'   => 'before',
                'selector'    => '{{WRAPPER}} .read-more-btn',
            ]
        );

        $this->add_responsive_control(
            'read_more_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'separator'  => 'after',
                'selectors'  => [
                    '{{WRAPPER}} .read-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_read_more_style' );

        $this->start_controls_tab(
            'tab_read_more_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'read_more_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .read-more-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .read-more-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_read_more_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'read_more_hover_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .read-more-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .read-more-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-fancy-info-box:hover .read-more-btn' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'read_more_border_border!' => '',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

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

		$this->add_render_attribute( 'wrapper', [
			'class' => 'limestone-fancy-info-box ' . $settings['text_align']
		]);

		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ) ?>>
			<?php if ( ( 'image' == $settings['icon_type'] && $settings['selected_image']['url'] ) || ( 'icon' == $settings['icon_type'] && $settings['selected_icon']['value'] ) ) : ?>
			<div class="icon">
				<?php
					if ( 'icon' == $settings['icon_type'] ) {
						Icons_Manager::render_icon( $settings['selected_icon'] );
					} elseif ( 'image' == $settings['icon_type'] ) {
						printf( '<img src="%1$s" alt="%1$s">',
							esc_url( $settings['selected_image']['url'] ),
							esc_html( $settings['title'] )
						);
					}
				?>
			</div>
			<?php endif; ?>
			<div class="content">
				<?php
					if ( ! empty( $settings['subtitle'] ) ) {
						$this->add_inline_editing_attributes( 'subtitle', 'none' );
						$this->add_render_attribute( 'subtitle', 'class', 'subtitle' );

						printf( '<span %1$s>%2$s</span>',
							$this->get_render_attribute_string( 'subtitle' ),
							lt_kses_basic( $settings['subtitle'] )
						);
					}

					if ( ! empty( $settings['title'] ) ) {
						$this->add_inline_editing_attributes( 'title', 'none' );
						$this->add_render_attribute( 'title', 'class', 'title' );

						printf( '<%1$s %2$s>%3$s</%1$s>',
							lt_escape_tags( $settings['title_tag'], 'h4' ),
							$this->get_render_attribute_string( 'title' ),
							lt_kses_basic( $settings['title'] )
						);
					}

					if ( ! empty( $settings['description'] ) ) {
                        $this->add_render_attribute( 'description', 'class', 'description' );
                        $this->add_inline_editing_attributes( 'description', 'basic' );

                        printf( '<p %1$s>%2$s</p>',
                            $this->get_render_attribute_string( 'description' ),
                            lt_kses_basic( $settings['description'] )
                        );
                    }
				?>
            </div>
			<?php if ( ! empty( $settings['read_more_text'] ) ) :
				$this->add_render_attribute( 'read_more', 'class', 'read-more-btn' );
				$this->add_render_attribute( 'read_more', 'class', 'icon-' . $settings['read_more_icon_align'] );
				$this->add_render_attribute( 'read_more_text', 'class', 'btn-text' );
				$this->add_inline_editing_attributes( 'read_more_text', 'none' );

				if ( ! empty( $settings['read_more_link']['url'] ) ) {
					$this->add_link_attributes( 'read_more', $settings['read_more_link'] );
				}

				?>
				<a <?php echo $this->get_render_attribute_string( 'read_more' ); ?>>
					<span <?php echo $this->get_render_attribute_string( 'read_more_text' ) ?>>
						<?php echo esc_html( $settings['read_more_text'] ); ?>
					</span>
					<?php if ( $settings['read_more_icon']['value'] ) : ?>
					<span class="btn-icon">
						<?php Icons_Manager::render_icon( $settings['read_more_icon'] ); ?>
					</span>
					<?php endif; ?>
				</a>
			<?php endif; ?>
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
				'class' : 'limestone-fancy-info-box ' + settings.text_align
			})
        #>
		<div {{{ view.getRenderAttributeString('wrapper') }}}>
			<# if (( settings.icon_type == 'image' && settings.selected_image ) || ( settings.selected_icon.value  && settings.icon_type == 'icon' )) { #>
			<div class="icon">
				<# if ( settings.selected_image && settings.icon_type == 'image' ) { #>
					<img src="{{{settings.selected_image.url}}}" alt="{{{ settings.title_text }}}">
				<# } else if ( settings.selected_icon.value  && settings.icon_type == 'icon' ) { #>
					<# if ( iconHTML && iconHTML.rendered ) { #>
						{{{ iconHTML.value }}}
					<# } #>
				<# } #>
			</div>
			<# } #>
			<div class="content">
				<# if ( settings.subtitle ) {
                    view.addRenderAttribute( 'subtitle', 'class', 'subtitle' );
                    view.addInlineEditingAttributes( 'subtitle', 'none' ); #>
                    <span {{{ view.getRenderAttributeString('subtitle') }}}>
                        {{{ settings.subtitle }}}
                    </span>
                <# } #>
				<# if( settings.title ) {
					view.addRenderAttribute( 'title', 'class', 'title' );
          			  view.addInlineEditingAttributes( 'title', 'none' );
					#>
					<{{{ settings.title_tag }}} {{{ view.getRenderAttributeString( 'title' ) }}}>
						{{{ settings.title }}}
					</{{{ settings.title_tag }}}>
				<# } #>
				<# if ( settings.description ) {
                    view.addRenderAttribute( 'description', 'class', 'description' );
                    view.addInlineEditingAttributes( 'description', 'basic' ); #>
                    <p {{{ view.getRenderAttributeString('description') }}}>
                        {{{ settings.description }}}
                    </p>
                <# } #>
            </div>
			<# if ( settings.read_more_text ) {
				view.addRenderAttribute( 'read_more', 'class', 'read-more-btn' );
				view.addRenderAttribute( 'read_more', 'class', 'icon-' + settings.read_more_icon_align );
				view.addRenderAttribute( 'read_more', 'href', settings.read_more_link.url );
				view.addRenderAttribute( 'read_more_text', 'class', 'btn-text' );
				view.addInlineEditingAttributes( 'read_more_text', 'none' );

				var iconHTMLMore = elementor.helpers.renderIcon( view, settings.read_more_icon, {}, 'i' , 'object' );
				#>
				<a {{{ view.getRenderAttributeString('read_more') }}}>
					<span {{{ view.getRenderAttributeString('read_more_text') }}}>
						{{{ settings.read_more_text }}}
					</span>
					<# if ( iconHTMLMore.rendered ) { #>
					<span class="btn-icon">
						{{{ iconHTMLMore.value }}}
					</span>
					<# } #>
				</a>
			<# } #>
		</div>
		<?php
	}
}