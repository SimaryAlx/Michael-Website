<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Iconic_Image_Card extends Widget_Base {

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
        return 'limestone-iconic-image-card';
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
        return esc_html__( 'Iconic Image Card', 'limestone-toolkit' );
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
        return 'eicon-image-box webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'iconic', 'card', 'content', 'image'];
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
            'content_section',
            [
                'label' => esc_html__( 'Content', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'design',
            [
                'label'       => esc_html__( 'Design', 'limestone-toolkit' ),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    'design-one'   => esc_html__( 'Design One', 'limestone-toolkit' ),
                    'design-two'   => esc_html__( 'Design Two', 'limestone-toolkit' ),
                    'design-three' => esc_html__( 'Design Three', 'limestone-toolkit' ),
                ],
                'default'     => 'design-one',
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
				'label_block' => true,
                'separator'   => 'before',
                'default'     => esc_html__( 'Interior Design', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter title', 'limestone-toolkit' ),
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
            'title_link',
            [
                'label'        => esc_html__( 'Use title link', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'No', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 5,
                'separator'   => 'before',
                'default'     => esc_html__( 'We denounce with righted indignation and dislike men', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Enter description', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'read_more_heading',
            [
                'label'     => esc_html__( 'Read More', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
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
            'read_more_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'label_block' => false,
                'default'     => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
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

        $this->add_control(
            'card_link',
            [
                'label'       => esc_html__( 'Card URL', 'limestone-toolkit' ),
                'separator'   => 'before',
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'limestone-toolkit' ),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_icon_section',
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
                    'value'   => 'far fa-paper-plane',
                    'library' => 'fa-regular',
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

        $this->end_controls_section();

        $this->start_controls_section(
            'content_image_section',
            [
                'label' => esc_html__( 'Card Image', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'card_image',
            [
                'label'     => esc_html__( 'Select Image', 'limestone-toolkit' ),
                'type'      => Controls_Manager::MEDIA,
                'separator' => 'before',
                'default'   => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'card_image',
                'default'   => 'medium_large',
                'separator' => 'none',
                'exclude'   => [
                    'custom',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'card_style_section',
            [
                'label' => esc_html__( 'Card', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'card_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card',
            ]
        );

        $this->add_responsive_control(
            'card_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'card_tab' );

        $this->start_controls_tab(
            'card_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'card_normal_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'card_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'card_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'card_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover' => 'border-color: {{VALUE}}',
                ],
                'condition' => [
                    'card_border!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'content_area',
            [
                'label'     => esc_html__( 'Content Area', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card .content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card .content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card .content',
            ]
        );

        $this->start_controls_tabs( 'content_area_tab' );

        $this->start_controls_tab(
            'content_area_normal',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card .content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_shadow',
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card .content',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'content_area_hover',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_bg_hover',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'content_hover_border',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .content' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-iconic-image-card:hover .content',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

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
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_type',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_responsive_control(
            'title_bottom_spacing',
            [
                'label'      => esc_html__( 'Bottom Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_divider',
            [
                'label'     => esc_html__( 'Divider', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'design!' => 'design-one',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_bottom_padding',
            [
                'label'      => esc_html__( 'Top Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title' => 'padding-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'design!' => 'design-one',
                ],
            ]
        );

        $this->add_responsive_control(
            'divider_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .title' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'design!' => 'design-one',
                ],
            ]
        );

        $this->add_control(
            'divider_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title' => 'border-color: {{VALUE}}',
                ],
                'condition' => [
                    'design!' => 'design-one',
                ],
            ]
        );

        $this->add_control(
            'divider_hover_color',
            [
                'label'     => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .title' => 'border-color: {{VALUE}}',
                ],
                'condition' => [
                    'design!' => 'design-one',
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

        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'description_hover_color',
            [
                'label'     => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'description_type',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .description',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'icon_style_sec	',
            [
                'label' => esc_html__( 'Icon', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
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

        $this->add_responsive_control(
            'icon_space',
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
                    '{{WRAPPER}} .limestone-iconic-image-card' => '--icon-space: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .icon' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'icon_type' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label'     => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .icon' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'icon_type' => 'icon',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'image_style_section',
            [
                'label' => esc_html__( 'Image', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vw'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => '--image-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vh'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-iconic-image-card' => '--image-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'img_fit',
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
                    '{{WRAPPER}} .image img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'img_position',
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
                    '{{WRAPPER}} .image img' => 'object-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'img_border',
                'label'     => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector'  => '{{WRAPPER}} .image',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'img_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'selector' => '{{WRAPPER}} .read-more',
            ]
        );

        $this->add_responsive_control(
            'read_more_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .read-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'read_more_top_space',
            [
                'label'      => esc_html__( 'Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .read-more' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'read_more_border',
                'placeholder' => '0',
                'separator'   => 'before',
                'selector'    => '{{WRAPPER}} .read-more',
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
                    '{{WRAPPER}} .read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .read-more' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .read-more' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .read-more' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .read-more' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-iconic-image-card:hover .read-more' => 'border-color: {{VALUE}};',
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
     * Render Icon
     *
     * @return void
     */
    protected function render_icon() {
		$settings = $this->get_settings_for_display();

		$has_icon  =  ! empty( $settings['selected_icon']['value'] );
        $has_image =  ! empty( $settings['selected_image']['url'] );

        if ( $has_icon && 'icon' == $settings['icon_type'] ) {
            $this->add_render_attribute( 'font-icon', 'class', $settings['selected_icon'] );
        } elseif ( $has_image && 'image' == $settings['icon_type'] ) {
            $this->add_render_attribute( 'image-icon', 'src', $settings['selected_image']['url'] );
            $this->add_render_attribute( 'image-icon', 'alt', $settings['title'] );
        }

		if ( ! $has_icon && ! $has_image ) {
			return;
		}

		if ( 'design-one' === $settings['design'] ) {
            $wrapper_tag = 'div';
        } else {
            $wrapper_tag = 'span';
        }

		?>
		<<?php echo lt_escape_tags( $wrapper_tag ) ?> class="icon">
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
		 </<?php echo lt_escape_tags( $wrapper_tag ) ?>>
		<?php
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
		?>
		<div class="limestone-iconic-image-card <?php echo esc_attr( $settings['design'] ) ?>">
			<?php if ( $settings['card_image']['url'] ) : ?>
			<div class="image">
				<?php echo Group_Control_Image_Size::get_attachment_image_html( $settings, 'card_image', 'card_image' ); ?>
			</div>
			<?php endif; ?>
			<div class="content">
				<?php if ( 'design-one' === $settings['design'] ) {
					$this->render_icon();
				} ?>
				<?php if ( ! empty( $settings['title'] ) ) : ?>
					<<?php echo lt_escape_tags( $settings['title_tag'], 'h4' ) ?> class="title">
                        <?php
							if ( 'design-one' !== $settings['design'] ) {
								$this->render_icon();
							}

							$this->add_inline_editing_attributes( 'title', 'none' );
							$this->add_render_attribute( 'title', 'class', 'title-text' );

							if ( 'yes' == $settings['title_link'] && ! empty( $settings['card_link']['url'] ) ) {
								$this->add_link_attributes( 'title', $settings['card_link'] );

								printf( '<a %1$s>%2$s</a>',
									$this->get_render_attribute_string( 'title' ),
									lt_kses_basic( $settings['title'] )
								);
							} else {
								printf( '<span %1$s>%2$s</span>',
									$this->get_render_attribute_string( 'title' ),
									lt_kses_basic( $settings['title'] )
								);
							}
                        ?>
                    </<?php echo lt_escape_tags( $settings['title_tag'], 'h4' ) ?>>
				<?php endif; ?>

				<?php
					if ( ! empty( $settings['description'] ) ) {
                        $this->add_render_attribute( 'description', 'class', 'description' );
                        $this->add_inline_editing_attributes( 'description', 'basic' );

                        printf( '<p %1$s>%2$s</p>',
                            $this->get_render_attribute_string( 'description' ),
                            lt_kses_basic( $settings['description'] )
                        );
                    }

					if ( $settings['card_link']['url'] && ! empty( $settings['read_more_text'] )) :
                        $this->add_render_attribute( 'read_more', 'class', 'read-more' );
                        $this->add_render_attribute( 'read_more', 'class', 'icon-' . $settings['read_more_icon_align'] );
						$this->add_link_attributes( 'read_more', $settings['card_link'] );

                        $this->add_render_attribute( 'read_more_text', 'class', 'read-more-text' );
                        $this->add_inline_editing_attributes( 'read_more_text', 'none' );

                        ?>
                        <a <?php echo $this->get_render_attribute_string( 'read_more' ); ?>>
                            <span <?php echo $this->get_render_attribute_string( 'read_more_text' ) ?>>
								<?php echo esc_html( $settings['read_more_text'] ); ?>
							</span>
							<?php if ( $settings['read_more_icon']['value'] ) : ?>
                            <span class="read-more-icon">
								<?php Icons_Manager::render_icon( $settings['read_more_icon'] ); ?>
							</span>
							<?php endif; ?>
                        </a>
                        <?php
                    endif;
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
		#>
		<div class="limestone-iconic-image-card {{{ settings.design }}}">
			<# if ( settings.card_image.url ) { #>
			<div class="image">
				<#
					var image = {
						id: settings.card_image.id,
						url: settings.card_image.url,
						size: settings.card_image_size
					};

					imageUrl = elementor.imagesManager.getImageUrl( image );
				#>
				<img src="{{{ imageUrl }}}">
			</div>
			<# } #>
			<div class="content">
				<# if ( 'design-one' == settings.design ) { #>
					<# if (( settings.selected_image.url && settings.icon_type == 'image' ) || ( settings.selected_icon.value  && settings.icon_type == 'icon' )) { #>
					<div class="icon">
						<# if ( settings.selected_image.url && settings.icon_type == 'image' ) { #>
							<img src="{{{settings.image.url}}}" alt="{{{ settings.title }}}">
						<# } else if ( settings.selected_icon.value  && settings.icon_type == 'icon' ) { #>
							<# if ( iconHTML.rendered ) { #>
								{{{ iconHTML.value }}}
							<# } #>
						<# } #>
					</div>
					<# } #>
				<# } #>

				<# if ( settings.title ) { #>
                    <{{{settings.title_tag}}} class="title">
                        <# if ( 'design-one' != settings.design ) { #>
                            <# if (( settings.selected_image.url && settings.icon_type == 'image' ) || ( settings.selected_icon.value  && settings.icon_type == 'icon' )) { #>
							<span class="icon">
								<# if ( settings.selected_image.url && settings.icon_type == 'image' ) { #>
									<img src="{{{settings.image.url}}}" alt="{{{ settings.title }}}">
								<# } else if ( settings.selected_icon.value  && settings.icon_type == 'icon' ) { #>
									<# if ( iconHTML.rendered ) { #>
										{{{ iconHTML.value }}}
									<# } #>
								<# } #>
							</span>
							<# } #>
                        <# } #>
                        <#
                            view.addInlineEditingAttributes( 'title', 'none' );
                            view.addRenderAttribute( 'title', 'class', 'title-text' );

                            if( 'yes' == settings.title_link && settings.card_url ) {
                                view.addRenderAttribute( 'title', 'href', settings.card_url.url );

                                var title_html = '<a ' + view.getRenderAttributeString( 'title' ) + '>' + settings.title + '</a>';
                                print( title_html );
                            } else {
                                var title_html = '<span ' + view.getRenderAttributeString( 'title' ) + '>' + settings.title + '</span>';
                                print( title_html );
                            }
                        #>
                    </{{{settings.title_tag}}}>
                <# } #>

				<# if ( settings.description ) {
                    view.addRenderAttribute( 'description', 'class', 'description' );
                    view.addInlineEditingAttributes( 'description', 'basic' ); #>
                    <p {{{ view.getRenderAttributeString('description') }}}>
                        {{{ settings.description }}}
                    </p>
                <# } #>

				<# if ( settings.card_link.url && settings.read_more_text ) {
                    view.addRenderAttribute( 'read_more', 'class', 'read-more' );
                    view.addRenderAttribute( 'read_more', 'class', 'icon-' + settings.read_more_icon_align );
                    view.addRenderAttribute( 'card_link', 'href', settings.card_link.url );

                    view.addRenderAttribute( 'read_more_text', 'class', 'read-more-text' );
                    view.addInlineEditingAttributes( 'read_more_text', 'none' );

                    var iconHTMLMore = elementor.helpers.renderIcon( view, settings.read_more_icon, {}, 'i' , 'object' ); #>
                    <a {{{ view.getRenderAttributeString('read_more') }}}>
                        <span {{{ view.getRenderAttributeString('read_more_text') }}}>
							{{{ settings.read_more_text }}}
						</span>
						<# if ( iconHTMLMore.rendered ) { #>
						<span class="read-more-icon">
							{{{ iconHTMLMore.value }}}
						</span>
                        <# } #>
                    </a>
                <# } #>
			</div>
		</div>
		<?php
	}
}