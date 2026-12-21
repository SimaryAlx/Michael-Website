<?php

namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

defined('ABSPATH') || exit;

class Portfolio_Masonry extends Widget_Base
{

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
        return 'limestone-portfolio-masonry';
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
        return esc_html__('Portfolio Masonry', 'limestone-toolkit');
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
        return ['portfolio', 'masonry', 'limestone'];
    }

    /**
     * Get Script Depends
     * 
     * @return array
     */
    public function get_script_depends()
    {
        return ['isotope', 'imagesloaded'];
    }

    /**
     * Get Style Depends
     * 
     * @return array
     */
    public function get_style_depends()
    {
        return ['animate'];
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

        // Query Settings Section
        $this->start_controls_section(
            'section_query',
            [
                'label' => esc_html__('Query', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'post_from',
            [
                'label'   => esc_html__('Post From', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'all',
                'options' => [
                    'all'          => esc_html__('All', 'limestone-toolkit'),
                    'specific-post' => esc_html__('Specific Posts', 'limestone-toolkit'),
                    'categories'    => esc_html__('Categories', 'limestone-toolkit'),
                ],
            ]
        );

        $this->add_control(
            'post_ids',
            [
                'label'       => esc_html__('Select Posts', 'limestone-toolkit'),
                'type'        => Controls_Manager::SELECT2,
                'options'     => lt_select_post('limestone_portfolio'),
                'label_block' => true,
                'multiple'    => true,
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
                'label_block' => true,
                'multiple'    => true,
                'condition'   => [
                    'post_from' => 'categories',
                ],
            ]
        );

        $this->add_control(
            'post_limit',
            [
                'label'   => esc_html__('Post Limit', 'limestone-toolkit'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 12,
            ]
        );

        $this->add_control(
            'order_by',
            [
                'label'   => esc_html__('Order By', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date'          => esc_html__('Date', 'limestone-toolkit'),
                    'ID'            => esc_html__('ID', 'limestone-toolkit'),
                    'title'         => esc_html__('Title', 'limestone-toolkit'),
                    'modified'      => esc_html__('Modified', 'limestone-toolkit'),
                    'comment_count' => esc_html__('Comment Count', 'limestone-toolkit'),
                    'rand'          => esc_html__('Random', 'limestone-toolkit'),
                ],
            ]
        );

        $this->add_control(
            'sort_order',
            [
                'label'   => esc_html__('Sort Order', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'DESC' => esc_html__('Descending', 'limestone-toolkit'),
                    'ASC'  => esc_html__('Ascending', 'limestone-toolkit'),
                ],
            ]
        );

        $this->end_controls_section();

        // Portfolio Display Settings Section
        $this->start_controls_section(
            'section_portfolio_display',
            [
                'label' => esc_html__('Portfolio Display', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'show_category',
            [
                'label'        => esc_html__('Show Category', 'limestone-toolkit'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'limestone-toolkit'),
                'label_off'    => esc_html__('Hide', 'limestone-toolkit'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'   => esc_html__('Title HTML Tag', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'h5',
                'options' => [
                    'h1'   => esc_html__('H1', 'limestone-toolkit'),
                    'h2'   => esc_html__('H2', 'limestone-toolkit'),
                    'h3'   => esc_html__('H3', 'limestone-toolkit'),
                    'h4'   => esc_html__('H4', 'limestone-toolkit'),
                    'h5'   => esc_html__('H5', 'limestone-toolkit'),
                    'h6'   => esc_html__('H6', 'limestone-toolkit'),
                    'div'  => esc_html__('DIV', 'limestone-toolkit'),
                    'span' => esc_html__('SPAN', 'limestone-toolkit'),
                    'p'    => esc_html__('P', 'limestone-toolkit'),
                ],
            ]
        );

        $this->add_control(
            'title_word',
            [
                'label'       => esc_html__('Title Word Count', 'limestone-toolkit'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => '',
                'description' => esc_html__('Leave empty to show full title', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'post_thumbnail_size',
            [
                'label'   => esc_html__('Thumbnail Size', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'large',
                'options' => [
                    'thumbnail' => esc_html__('Thumbnail', 'limestone-toolkit'),
                    'medium'    => esc_html__('Medium', 'limestone-toolkit'),
                    'large'     => esc_html__('Large', 'limestone-toolkit'),
                    'full'      => esc_html__('Full', 'limestone-toolkit'),
                ],
            ]
        );

        $this->end_controls_section();

        // Masonry Settings Section
        $this->start_controls_section(
            'section_masonry_settings',
            [
                'label' => esc_html__('Masonry Settings', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'masonry_columns',
            [
                'label'   => esc_html__('Columns', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '2' => esc_html__('2 Columns', 'limestone-toolkit'),
                    '3' => esc_html__('3 Columns', 'limestone-toolkit'),
                    '4' => esc_html__('4 Columns', 'limestone-toolkit'),
                    '5' => esc_html__('5 Columns', 'limestone-toolkit'),
                ],
                'description' => esc_html__('This option is only Shown changed front end.', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'masonry_gutter',
            [
                'label'      => esc_html__('Gutter', 'limestone-toolkit'),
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
                    'size' => 30,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-item' => 'padding: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .limestone-portfolio-items' => 'margin: -{{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'show_filter',
            [
                'label'        => esc_html__('Show Filter', 'limestone-toolkit'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'limestone-toolkit'),
                'label_off'    => esc_html__('Hide', 'limestone-toolkit'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'all_text',
            [
                'label'     => esc_html__('All Text', 'limestone-toolkit'),
                'type'      => Controls_Manager::TEXT,
                'default'   => esc_html__('Show All', 'limestone-toolkit'),
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'filter_category_limit',
            [
                'label'       => esc_html__('Category Filter Limit', 'limestone-toolkit'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 0,
                'min'         => 0,
                'description' => esc_html__('Set the maximum number of categories to display in filter (0 = show all)', 'limestone-toolkit'),
                'condition'   => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Add new styling sections
        $this->start_controls_section(
            'section_filter_style',
            [
                'label' => esc_html__('Filter Buttons', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'filter_typography',
                'label'    => esc_html__('Typography', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .project-nav li',
            ]
        );

        $this->add_responsive_control(
            'filter_spacing',
            [
                'label'      => esc_html__('Spacing', 'limestone-toolkit'),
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
                    '{{WRAPPER}} .project-nav li:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'filter_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .project-nav li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'filter_margin_bottom',
            [
                'label'      => esc_html__('Bottom Margin', 'limestone-toolkit'),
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
                    '{{WRAPPER}} .project-nav' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('filter_tabs');

        $this->start_controls_tab(
            'filter_normal_tab',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'filter_color',
            [
                'label'     => esc_html__('Text Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_background',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'filter_border',
                'label'    => esc_html__('Border', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .project-nav li',
            ]
        );

        $this->add_control(
            'filter_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .project-nav li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'filter_hover_tab',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'filter_hover_color',
            [
                'label'     => esc_html__('Text Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_hover_background',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li:hover' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'filter_border_border!' => '',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'filter_active_tab',
            [
                'label' => esc_html__('Active', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'filter_active_color',
            [
                'label'     => esc_html__('Text Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li.active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_active_background',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li.active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_active_border_color',
            [
                'label'     => esc_html__('Border Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project-nav li.active' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'filter_border_border!' => '',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // Portfolio Item Style
        $this->start_controls_section(
            'section_portfolio_item_style',
            [
                'label' => esc_html__('Portfolio Item', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'portfolio_item_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .portfolio-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} 0 0;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'portfolio_item_box_shadow',
                'selector' => '{{WRAPPER}} .portfolio-item',
            ]
        );

        $this->add_control(
            'portfolio_item_background',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'portfolio_item_border',
                'label'    => esc_html__('Border', 'limestone-toolkit'),
                'selector' => '{{WRAPPER}} .portfolio-item',
            ]
        );

        $this->add_responsive_control(
            'portfolio_item_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'portfolio_content_heading',
            [
                'label'     => esc_html__('Content Area', 'limestone-toolkit'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'portfolio_content_background',
            [
                'label'     => esc_html__('Background Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'portfolio_content_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Category Style
        $this->start_controls_section(
            'section_category_style',
            [
                'label' => esc_html__('Category', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_category' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'category_typography',
                'selector' => '{{WRAPPER}} .portfolio-content .categories a',
            ]
        );

        $this->start_controls_tabs('category_tabs');

        $this->start_controls_tab(
            'category_normal_tab',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'category_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .categories a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'category_background',
            [
                'label'     => esc_html__('Background', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .categories a' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'category_hover_tab',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'category_hover_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .categories a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'category_hover_background',
            [
                'label'     => esc_html__('Background', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .categories a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'category_padding',
            [
                'label'      => esc_html__('Padding', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .categories a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->add_responsive_control(
            'category_margin',
            [
                'label'      => esc_html__('Margin', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .categories a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'category_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .categories a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Title Style
        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__('Title', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .portfolio-content .title',
            ]
        );

        $this->start_controls_tabs('title_tabs');

        $this->start_controls_tab(
            'title_normal_tab',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'title_hover_tab',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => esc_html__('Margin', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->end_controls_section();

        // Read More Style
        $this->start_controls_section(
            'section_read_more_style',
            [
                'label' => esc_html__('Read More', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'read_more_size',
            [
                'label'      => esc_html__('Icon Size', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => [
                        'min'  => 8,
                        'max'  => 50,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .read-more i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('read_more_tabs');

        $this->start_controls_tab(
            'read_more_normal_tab',
            [
                'label' => esc_html__('Normal', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'read_more_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .read-more' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_background',
            [
                'label'     => esc_html__('Background', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .read-more' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'read_more_hover_tab',
            [
                'label' => esc_html__('Hover', 'limestone-toolkit'),
            ]
        );

        $this->add_control(
            'read_more_hover_color',
            [
                'label'     => esc_html__('Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .read-more:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_background',
            [
                'label'     => esc_html__('Background', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-content .read-more:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'read_more_width',
            [
                'label'      => esc_html__('Width', 'limestone-toolkit'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 20,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .read-more' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->add_responsive_control(
            'read_more_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'limestone-toolkit'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-content .read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Hover Effects
        $this->start_controls_section(
            'section_hover_effects',
            [
                'label' => esc_html__('Hover Effects', 'limestone-toolkit'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'hover_animation',
            [
                'label'   => esc_html__('Hover Animation', 'limestone-toolkit'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'      => esc_html__('None', 'limestone-toolkit'),
                    'zoom'      => esc_html__('Zoom', 'limestone-toolkit'),
                    'fade'      => esc_html__('Fade', 'limestone-toolkit'),
                    'slide-up'  => esc_html__('Slide Up', 'limestone-toolkit'),
                    'slide-down' => esc_html__('Slide Down', 'limestone-toolkit'),
                ],
            ]
        );

        $this->add_control(
            'hover_overlay_color',
            [
                'label'     => esc_html__('Overlay Color', 'limestone-toolkit'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .portfolio-thumbnail:before' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'hover_animation!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'hover_overlay_opacity',
            [
                'label'     => esc_html__('Overlay Opacity', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item:hover .portfolio-thumbnail:before' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'hover_animation!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'transition_duration',
            [
                'label'     => esc_html__('Transition Duration', 'limestone-toolkit'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min'  => 0.1,
                        'max'  => 2,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .portfolio-item' => 'transition-duration: {{SIZE}}s;',
                    '{{WRAPPER}} .portfolio-thumbnail img' => 'transition-duration: {{SIZE}}s;',
                    '{{WRAPPER}} .portfolio-content' => 'transition-duration: {{SIZE}}s;',
                    '{{WRAPPER}} .portfolio-thumbnail:before' => 'transition-duration: {{SIZE}}s;',
                ],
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
    public function render()
    {
        $settings = $this->get_settings_for_display();

        // Set defaults for settings if not set
        $settings['masonry_columns'] = !empty($settings['masonry_columns']) ? $settings['masonry_columns'] : '3';
        $settings['show_filter'] = isset($settings['show_filter']) ? $settings['show_filter'] : 'yes';
        $settings['all_text'] = !empty($settings['all_text']) ? $settings['all_text'] : esc_html__('Show All', 'limestone-toolkit');
        $settings['show_category'] = isset($settings['show_category']) ? $settings['show_category'] : 'yes';
        $settings['title_tag'] = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h5';
        $settings['post_thumbnail_size'] = !empty($settings['post_thumbnail_size']) ? $settings['post_thumbnail_size'] : 'large';
        $settings['filter_category_limit'] = isset($settings['filter_category_limit']) ? absint($settings['filter_category_limit']) : 0;

        // Generate a unique ID for this widget instance
        $widget_id = 'limestone-portfolio-masonry-' . $this->get_id();

        // Query portfolio items
        $args = [
            'post_type'           => 'limestone_portfolio',
            'post_status'         => 'publish',
            'posts_per_page'      => $settings['post_limit'],
            'orderby'             => $settings['order_by'],
            'order'               => $settings['sort_order'],
            'ignore_sticky_posts' => 1,
        ];

        if ('categories' == $settings['post_from'] && $settings['cat_slugs']) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'limestone_portfolio_category',
                    'field'    => 'slug',
                    'terms'    => $settings['cat_slugs'],
                ],
            ];
        }

        if ('specific-post' == $settings['post_from'] && $settings['post_ids']) {
            $args['post__in'] = $settings['post_ids'];
        }

        // Get all portfolio posts
        $portfolio_query = new \WP_Query($args);

        // Get all portfolio categories
        $portfolio_categories = get_terms([
            'taxonomy' => 'limestone_portfolio_category',
            'hide_empty' => false,
        ]);

        // Apply category limit if set
        if ($settings['filter_category_limit'] > 0 && !empty($portfolio_categories)) {
            $portfolio_categories = array_slice($portfolio_categories, 0, $settings['filter_category_limit']);
        }

?>
        <?php if (isset($settings['show_filter']) && 'yes' === $settings['show_filter']) : ?>
            <div class="elementor-widget-container limestone-masonry-filter">
                <ul class="project-nav mb-65" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                    <li data-filter="*" class="active"><?php echo esc_html($settings['all_text'] ?: 'Show All'); ?></li>
                    <?php foreach ($portfolio_categories as $category) : ?>
                        <li data-filter=".<?php echo esc_attr($category->slug); ?>"><?php echo esc_html($category->name); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div id="<?php echo esc_attr($widget_id); ?>" class="limestone-portfolio-items design-two columns-<?php echo esc_attr($settings['masonry_columns']); ?>">
            <?php
            if ($portfolio_query->have_posts()) :
                while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
                    // Get post categories for class names
                    $post_categories = get_the_terms(get_the_ID(), 'limestone_portfolio_category');
                    $category_classes = '';
                    $category_links = '';

                    if (!empty($post_categories) && !is_wp_error($post_categories)) {
                        foreach ($post_categories as $category) {
                            $category_classes .= $category->slug . ' ';
                            $category_links .= '<a href="' . esc_url(get_term_link($category)) . '" rel="tag">' . esc_html($category->name) . '</a>';
                        }
                    }

                    // Get the title with optional word limit
                    $title = get_the_title();
                    if (!empty($settings['title_word']) && is_numeric($settings['title_word'])) {
                        $words = explode(' ', $title, $settings['title_word'] + 1);
                        if (count($words) > $settings['title_word']) {
                            array_pop($words);
                            $title = implode(' ', $words) . '...';
                        }
                    }

                    // Get post item tag
                    $item_tag = !empty($settings['title_tag']) ? $settings['title_tag'] : 'h5';
            ?>
                    <div class="portfolio-item <?php echo esc_attr(trim($category_classes)); ?>">
                        <div class="portfolio-thumbnail">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail($settings['post_thumbnail_size'], [
                                    'class' => 'attachment-large size-large wp-post-image',
                                    'loading' => $portfolio_query->current_post > 2 ? 'lazy' : ($portfolio_query->current_post === 0 ? 'fetchpriority="high"' : ''),
                                ]);
                            }
                            ?>
                        </div>
                        <div class="portfolio-content">
                            <?php if (isset($settings['show_category']) && 'yes' === $settings['show_category'] && !empty($category_links)) : ?>
                                <div class="categories">
                                    <?php echo $category_links; ?>
                                </div>
                            <?php endif; ?>
                            <<?php echo $item_tag; ?> class="title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php echo esc_html($title); ?>
                                </a>
                            </<?php echo $item_tag; ?>>
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <i class="fas fa-angle-double-right"></i>
                            </a>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else:
                echo '<p>' . esc_html__('No portfolio items found.', 'limestone-toolkit') . '</p>';
            endif;
            ?>
        </div>

        <script>
            jQuery(document).ready(function($) {
                // Initialize isotope for masonry layout
                var initIsotope = function() {
                    var $grid = $('#<?php echo esc_js($widget_id); ?>');

                    $grid.imagesLoaded(function() {
                        $grid.isotope({
                            itemSelector: '.portfolio-item',
                            percentPosition: true,
                            masonry: {
                                columnWidth: '.portfolio-item',
                            }
                        });

                        // Filter items on button click
                        $('.project-nav').on('click', 'li', function() {
                            var filterValue = $(this).attr('data-filter');
                            $grid.isotope({
                                filter: filterValue
                            });

                            // Add active class
                            $('.project-nav li').removeClass('active');
                            $(this).addClass('active');
                        });
                    });
                };

                // Initialize on document ready (for frontend)
                if (!window.elementorFrontend || !window.elementorFrontend.isEditMode()) {
                    initIsotope();
                }

                // Support for Elementor editor
                if (window.elementorFrontend && window.elementorFrontend.hooks) {
                    elementorFrontend.hooks.addAction('frontend/element_ready/portfolio-masonry.default', function($scope) {
                        setTimeout(function() {
                            var $grid = $('#<?php echo esc_js($widget_id); ?>');
                            if ($grid.length) {
                                $grid.imagesLoaded(function() {
                                    $grid.isotope({
                                        itemSelector: '.portfolio-item',
                                        percentPosition: true,
                                        masonry: {
                                            columnWidth: '.portfolio-item',
                                        }
                                    });
                                });
                            }
                        }, 100);
                    });
                }
            });
        </script>

        <style>
            <?php
            // Add CSS for hover effects based on the settings
            if (!empty($settings['hover_animation']) && $settings['hover_animation'] !== 'none') :
            ?>#<?php echo esc_attr($widget_id); ?>.portfolio-thumbnail {
                position: relative;
                overflow: hidden;
            }

            #<?php echo esc_attr($widget_id); ?>.portfolio-thumbnail:before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                opacity: 0;
                transition: opacity <?php echo !empty($settings['transition_duration']['size']) ? esc_attr($settings['transition_duration']['size']) : '0.3'; ?>s;
                z-index: 1;
            }

            <?php if ($settings['hover_animation'] === 'zoom') : ?>#<?php echo esc_attr($widget_id); ?>.portfolio-thumbnail img {
                transition: transform <?php echo !empty($settings['transition_duration']['size']) ? esc_attr($settings['transition_duration']['size']) : '0.3'; ?>s;
            }

            #<?php echo esc_attr($widget_id); ?>.portfolio-item:hover .portfolio-thumbnail img {
                transform: scale(1.1);
            }

            <?php endif; ?><?php if ($settings['hover_animation'] === 'fade') : ?>#<?php echo esc_attr($widget_id); ?>.portfolio-item {
                transition: opacity <?php echo !empty($settings['transition_duration']['size']) ? esc_attr($settings['transition_duration']['size']) : '0.3'; ?>s;
            }

            #<?php echo esc_attr($widget_id); ?>.portfolio-item:hover {
                opacity: 0.9;
            }

            <?php endif; ?><?php if ($settings['hover_animation'] === 'slide-up') : ?>#<?php echo esc_attr($widget_id); ?>.portfolio-content {
                transform: translateY(0);
                transition: transform <?php echo !empty($settings['transition_duration']['size']) ? esc_attr($settings['transition_duration']['size']) : '0.3'; ?>s;
            }

            #<?php echo esc_attr($widget_id); ?>.portfolio-item:hover .portfolio-content {
                transform: translateY(-10px);
            }

            <?php endif; ?><?php if ($settings['hover_animation'] === 'slide-down') : ?>#<?php echo esc_attr($widget_id); ?>.portfolio-content {
                transform: translateY(0);
                transition: transform <?php echo !empty($settings['transition_duration']['size']) ? esc_attr($settings['transition_duration']['size']) : '0.3'; ?>s;
            }

            #<?php echo esc_attr($widget_id); ?>.portfolio-item:hover .portfolio-content {
                transform: translateY(10px);
            }

            <?php endif; ?>#<?php echo esc_attr($widget_id); ?>.portfolio-item:hover .portfolio-thumbnail:before {
                opacity: <?php echo !empty($settings['hover_overlay_opacity']['size']) ? esc_attr($settings['hover_overlay_opacity']['size']) : '0.5'; ?>;
            }

            <?php endif; ?>

            /* Additional responsive styles for portfolio columns */
            #<?php echo esc_attr($widget_id); ?>.columns-2 .portfolio-item {
                width: 50%;
            }

            #<?php echo esc_attr($widget_id); ?>.columns-3 .portfolio-item {
                width: 33.333%;
            }

            #<?php echo esc_attr($widget_id); ?>.columns-4 .portfolio-item {
                width: 25%;
            }

            .elementor-editor-active #<?php echo esc_attr($widget_id); ?>.columns-5 .portfolio-item,
            .elementor-editor-active #<?php echo esc_attr($widget_id); ?>.columns-2 .portfolio-item,
            .elementor-editor-active #<?php echo esc_attr($widget_id); ?>.columns-3 .portfolio-item,
            .elementor-editor-active #<?php echo esc_attr($widget_id); ?>.columns-4 .portfolio-item {
                width: 100%;
            }

            #<?php echo esc_attr($widget_id); ?>.columns-5 .portfolio-item {
                width: 20%;
            }

            @media only screen and (max-width: 1024px) {

                #<?php echo esc_attr($widget_id); ?>.columns-4 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-5 .portfolio-item {
                    width: 33.333%;
                }
            }

            @media only screen and (max-width: 767px) {

                #<?php echo esc_attr($widget_id); ?>.columns-3 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-4 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-5 .portfolio-item {
                    width: 50%;
                }
            }

            @media only screen and (max-width: 479px) {

                #<?php echo esc_attr($widget_id); ?>.columns-2 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-3 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-4 .portfolio-item,
                #<?php echo esc_attr($widget_id); ?>.columns-5 .portfolio-item {
                    width: 100%;
                }
            }
        </style>
<?php
    }
}
