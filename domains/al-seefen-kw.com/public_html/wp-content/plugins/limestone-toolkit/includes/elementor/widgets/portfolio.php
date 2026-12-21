<?php

namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use LimestoneToolkit\ElementorAddon\Templates\Portfolio_Template;
use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;

defined('ABSPATH') || exit;

class Portfolio extends Widget_Base
{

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
    public function get_name()
    {
        return 'limestone-portfolio';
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
    public function get_title()
    {
        return esc_html__('Portfolio', 'limestone-toolkit');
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
    public function get_icon()
    {
        return 'eicon-posts-grid webtend-logo';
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
    public function get_categories()
    {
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
    public function get_script_depends()
    {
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
    public function get_style_depends()
    {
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
    public function get_keywords()
    {
        return ['limestone', 'toolkit', 'webtend', 'portfolio', 'project', 'slider', 'carousel'];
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
    protected function register_controls()
    {
        $this->start_controls_section(
            'widget_content',
            [
                'label' => esc_html__('General', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => esc_html__('Layout', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid'     => esc_html__('Grid', 'limestone-toolkit'),
                    'carousel' => esc_html__('Carousel', 'limestone-toolkit'),
                ],
            ]
        );

        $this->add_control(
            'design',
            [
                'label'       => esc_html__('Design', 'limestone-toolkit'),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    'design-one'   => esc_html__('Design One', 'limestone-toolkit'),
                    'design-two'   => esc_html__('Design Two', 'limestone-toolkit'),
                    'design-three' => esc_html__('Design Three', 'limestone-toolkit'),
                    'design-four'  => esc_html__('Design Four', 'limestone-toolkit'),
                ],
                'default'     => 'design-one',
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'       => esc_html__('Title Tag', 'limestone-toolkit'),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => [
                    'h3' => [
                        'title' => esc_html__('H3', 'limestone-toolkit'),
                        'icon'  => 'eicon-editor-h3',
                    ],
                    'h4' => [
                        'title' => esc_html__('H4', 'limestone-toolkit'),
                        'icon'  => 'eicon-editor-h4',
                    ],
                    'h5' => [
                        'title' => esc_html__('H5', 'limestone-toolkit'),
                        'icon'  => 'eicon-editor-h5',
                    ],
                    'h6' => [
                        'title' => esc_html__('H6', 'limestone-toolkit'),
                        'icon'  => 'eicon-editor-h6',
                    ],
                ],
                'default'     => 'h5',
                'toggle'      => false,
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'title_word',
            [
                'label'   => esc_html__('Title Length', 'limestone-toolkit'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 5,
            ]
        );

        $this->add_control(
            'show_category',
            [
                'label'        => esc_html__('Show Category', 'limestone-toolkit'),
                'type'         => Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'label_on'     => esc_html__('Yes', 'limestone-toolkit'),
                'label_off'    => esc_html__('No', 'limestone-toolkit'),
                'return_value' => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label'        => esc_html__('Show Read More', 'limestone-toolkit'),
                'type'         => Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'label_on'     => esc_html__('Yes', 'limestone-toolkit'),
                'label_off'    => esc_html__('No', 'limestone-toolkit'),
                'return_value' => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label'     => esc_html__('Read More Text', 'limestone-toolkit'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Read More', 'limestone-toolkit'),
                'condition' => [
                    'show_read_more' => 'yes',
                    'design!'        => ['design-two', 'design-four'],
                ],
            ]
        );

        $this->add_control(
            'read_more_icon',
            [
                'label'       => esc_html__('Read More Icon', 'limestone-toolkit'),
                'label_block' => false,
                'type'        => Controls_Manager::ICONS,
                'skin'        => 'inline',
                'default'     => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'post_thumbnail',
                'default'   => 'large',
                'exclude'   => [
                    'custom',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'column',
            [
                'label'     => esc_html__('Grid Column', 'limestone-toolkit'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''  => esc_html__('Default', 'limestone-toolkit'),
                    '1' => esc_html__('1 column', 'limestone-toolkit'),
                    '2' => esc_html__('2 column', 'limestone-toolkit'),
                    '3' => esc_html__('3 column', 'limestone-toolkit'),
                    '4' => esc_html__('4 column', 'limestone-toolkit'),
                ],
                'condition' => [
                    'layout' => 'grid',
                ],
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .limestone-portfolio-items' => 'grid-template-columns: repeat( {{VALUE}}, 1fr );',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'query_content',
            [
                'label' => esc_html__('Query', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'post_from',
            [
                'label'   => esc_html__('Portfolio From', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'all'           => esc_html__('All Posts', 'limestone-toolkit'),
                    'categories'    => esc_html__('Categories', 'limestone-toolkit'),
                    'specific-post' => esc_html__('Specific Posts', 'limestone-toolkit'),
                ],
                'default' => 'all',
            ]
        );

        $this->add_control(
            'post_ids',
            [
                'label'       => esc_html__('Select Portfolio', 'limestone-toolkit'),
                'type'        => Controls_Manager::SELECT2,
                'options'     => lt_select_post('limestone_portfolio'),
                'multiple'    => true,
                'label_block' => true,
                'condition'   => [
                    'post_from' => 'specific-post',
                ],
            ]
        );

        $this->add_control(
            'cat_slugs',
            [
                'label'       => esc_html__('Select Categories', 'limestone-toolkit'),
                'type'        => Controls_Manager::SELECT2,
                'options'     => lt_select_category('limestone_portfolio_category'),
                'multiple'    => true,
                'label_block' => true,
                'condition'   => [
                    'post_from' => 'categories',
                ],
            ]
        );

        $this->add_control(
            'post_limit',
            [
                'label'   => esc_html__('Limit Item', 'limestone-toolkit'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
            ]
        );

        $this->add_control(
            'order_by',
            [
                'label'   => esc_html__('Order By', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'ID'     => esc_html__('ID', 'limestone-toolkit'),
                    'author' => esc_html__('Author', 'limestone-toolkit'),
                    'title'  => esc_html__('Title', 'limestone-toolkit'),
                    'date'   => esc_html__('Date', 'limestone-toolkit'),
                    'rand'   => esc_html__('Random', 'limestone-toolkit'),
                ],
                'default' => 'date',
            ]
        );

        $this->add_control(
            'sort_order',
            [
                'label'   => esc_html__('Sort Order', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'ASC'  => esc_html__('Ascending', 'limestone-toolkit'),
                    'DESC' => esc_html__('Descending', 'limestone-toolkit'),
                ],
                'default' => 'DESC',
            ]
        );

        $this->end_controls_section();

        $default_view = [
            'per_view_desk'   => 3,
            'per_view_tab'    => 2,
            'per_view_mobile' => 1,
        ];

        $this->register_carousel_options(['layout_condition' => true, 'per_view_default' => $default_view]);

        $this->start_controls_section(
            'portfolio_item',
            [
                'label' => esc_html__('Portfolio Item', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label'      => esc_html__('Column Gap', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-portfolio-items' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label'      => esc_html__('Row Gap', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-portfolio-items' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_margin',
            [
                'label'      => esc_html__('Margin', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'item_border',
                'label'    => esc_html__('Border', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .portfolio-item',
            ]
        );

        $this->start_controls_tabs('portfolio_item_tabs');

        $this->start_controls_tab(
            'item_normal_tab',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'item_bg_color',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'item_box_shadow',
                'selector' => '{{WRAPPER}} .portfolio-item',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'item_hover_tab',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'hover_item_bg_color',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'hover_item_border_color',
            [
                'label'     => esc_html__('Border Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'hover_item_box_shadow',
                'selector' => '{{WRAPPER}} .portfolio-item:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'content_style_section',
            [
                'label' => esc_html__('Content Area', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_max_width',
            [
                'label'      => esc_html__('Max Width', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw'],
                'range'      => [
                    '%'  => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vw' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'      => esc_html__('Margin', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__('Border', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .portfolio-content',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('content_tab');

        $this->start_controls_tab(
            'content_tab_normal',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'content_bg',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_shadow',
                'selector' => '{{WRAPPER}} .portfolio-content',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'content_tab_hover',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'content_hover_bg',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .portfolio-content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_hover_shadow',
                'selector' => '{{WRAPPER}} .portfolio-item:hover .portfolio-content',
            ]
        );

        $this->add_control(
            'content_hover_border',
            [
                'label'     => esc_html__('Border Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .portfolio-content' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'thumbnail_style',
            [
                'label' => esc_html__('Thumbnail', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label'      => esc_html__('Margin', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-thumbnail' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__('Width', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-thumbnail img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label'      => esc_html__('Height', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-thumbnail img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'img_fit',
            [
                'label'     => esc_html__('Object Fit', 'limestone-toolkit'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__('Default', 'limestone-toolkit'),
                    'cover'      => esc_html__('Cover', 'limestone-toolkit'),
                    'fill'       => esc_html__('Fill', 'limestone-toolkit'),
                    'contain'    => esc_html__('Contain', 'limestone-toolkit'),
                    'none'       => esc_html__('None', 'limestone-toolkit'),
                    'scale-down' => esc_html__('Scale Down', 'limestone-toolkit'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .portfolio-thumbnail img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'img_position',
            [
                'label'     => esc_html__('Object Position', 'limestone-toolkit'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''       => esc_html__('Default', 'limestone-toolkit'),
                    'top'    => esc_html__('Top', 'limestone-toolkit'),
                    'bottom' => esc_html__('Bottom', 'limestone-toolkit'),
                    'left'   => esc_html__('left', 'limestone-toolkit'),
                    'right'  => esc_html__('Right', 'limestone-toolkit'),
                    'center' => esc_html__('Center', 'limestone-toolkit'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .portfolio-thumbnail img' => 'object-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_overly',
            [
                'label'     => esc_html__('Overly', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-thumbnail::before' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'thumb_border',
                'label'    => esc_html__('Border', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .portfolio-thumbnail',
            ]
        );

        $this->add_responsive_control(
            'thumb_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'color_typo_style_section',
            [
                'label' => esc_html__('Color & Typography', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('Title', 'limestone-toolkit'),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__('Color(Hover)', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .title' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'design!' => 'design-two',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typo',
                'label'    => esc_html__('Typography', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_responsive_control(
            'title_bottom_space',
            [
                'label'     => esc_html__('Spacing', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .title' => 'margin-bottom: {{SIZE}}px;',
                ],
                'condition' => [
                    'design' => ['design-two', 'design-two'],
                ],
            ]
        );

        $this->add_control(
            'title_divider_color',
            [
                'label'     => esc_html__('Divider Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-portfolio-items .divider' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'design' => 'design-one',
                ],
            ]
        );

        $this->add_control(
            'title_h_divider_color',
            [
                'label'     => esc_html__('Divider Hover Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .divider' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'design' => 'design-one',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_divider_space',
            [
                'label'              => esc_html__('Divider Spacing', 'limestone-toolkit'),
                'type'               => Controls_Manager::DIMENSIONS,
                'size_units'         => ['px', '%', 'em', 'custom'],
                'allowed_dimensions' => 'vertical',
                'selectors'          => [
                    '{{WRAPPER}} .portfolio-item .divider' => 'margin-top: {{TOP}}{{UNIT}}; margin-bottom: {{BOTTOM}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'category_heading',
            [
                'label'     => esc_html__('Categories', 'limestone-toolkit'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_category' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'category_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .categories a' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'show_category' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'category_hover_color',
            [
                'label'     => esc_html__('Color(Hover)', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .categories a' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'show_category' => 'yes',
                    'design!'       => 'design-two',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'category_typo',
                'label'     => esc_html__('Typography', 'limestone-toolkit'),
                'selector'  => '{{WRAPPER}} .categories a',
                'condition' => [
                    'show_category' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'category_bottom_space',
            [
                'label'     => esc_html__('Spacing', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .categories' => 'margin-bottom: {{SIZE}}px;',
                ],
            ]
        );

        $this->add_control(
            'read_more_heading',
            [
                'label'     => esc_html__('Read More', 'limestone-toolkit'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'read_more_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .read-more' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'read_more_icon_bg',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .read-more' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'show_read_more' => 'yes',
                    'design'         => ['design-two', 'design-four'],
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_color',
            [
                'label'     => esc_html__('Color(Hover)', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .read-more' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'show_read_more' => 'yes',
                    'design!'        => ['design-two', 'design-four'],
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'read_more_typo',
                'label'     => esc_html__('Typography', 'limestone-toolkit'),
                'selector'  => '{{WRAPPER}} .read-more',
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'read_more_area_size',
            [
                'label'     => esc_html__('Area Size', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 150,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-portfolio-items.design-two .read-more'                        => 'width: {{SIZE}}px; height: {{SIZE}}px;',
                    '{{WRAPPER}} .limestone-portfolio-items.design-four .read-more'                       => 'width: {{SIZE}}px;',
                    '{{WRAPPER}} .limestone-portfolio-items.design-four .portfolio-item:hover .read-more' => 'height: {{SIZE}}px;',
                ],
                'condition' => [
                    'design' => ['design-two', 'design-four'],
                ],
            ]
        );

        $this->add_responsive_control(
            'read_more_top_space',
            [
                'label'     => esc_html__('Spacing', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .read-more' => 'margin-top: {{SIZE}}px;',
                ],
                'condition' => [
                    'design' => 'design-four',
                ],
            ]
        );

        $this->end_controls_section();

        $this->register_arrows_options(['layout_condition' => true]);

        $this->register_dots_options(['layout_condition' => true]);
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
    public function render()
    {
        $settings = $this->get_settings_for_display();

        $template = new Portfolio_Template();

        $template->render($settings);
    }
}
