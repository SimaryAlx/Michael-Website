<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Pricing_Table extends Widget_Base {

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
        return 'limestone-pricing-table';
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
        return esc_html__( 'Pricing Table', 'limestone-toolkit' );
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
        return 'eicon-price-table webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'price', 'table'];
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
            'section_header',
            [
                'label' => esc_html__( 'Header', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => esc_html__( 'Enter Title', 'limestone-toolkit' ),
                'default'     => esc_html__( 'Basic Plan', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__( 'Enter Description', 'limestone-toolkit' ),
                'default'     => esc_html__( 'For Individual Company and Team ', 'limestone-toolkit' ),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_pricing',
            [
                'label' => esc_html__( 'Pricing', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'currency',
            [
                'label'       => esc_html__( 'Currency', 'limestone-toolkit' ),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    ''             => esc_html__( 'None', 'limestone-toolkit' ),
                    'baht'         => '&#3647; ' . _x( 'Baht', 'Currency Symbol', 'limestone-toolkit' ),
                    'bdt'          => '&#2547; ' . _x( 'BD Taka', 'Currency Symbol', 'limestone-toolkit' ),
                    'dollar'       => '&#36; ' . _x( 'Dollar', 'Currency Symbol', 'limestone-toolkit' ),
                    'euro'         => '&#128; ' . _x( 'Euro', 'Currency Symbol', 'limestone-toolkit' ),
                    'franc'        => '&#8355; ' . _x( 'Franc', 'Currency Symbol', 'limestone-toolkit' ),
                    'guilder'      => '&fnof; ' . _x( 'Guilder', 'Currency Symbol', 'limestone-toolkit' ),
                    'krona'        => 'kr ' . _x( 'Krona', 'Currency Symbol', 'limestone-toolkit' ),
                    'lira'         => '&#8356; ' . _x( 'Lira', 'Currency Symbol', 'limestone-toolkit' ),
                    'peseta'       => '&#8359 ' . _x( 'Peseta', 'Currency Symbol', 'limestone-toolkit' ),
                    'peso'         => '&#8369; ' . _x( 'Peso', 'Currency Symbol', 'limestone-toolkit' ),
                    'pound'        => '&#163; ' . _x( 'Pound Sterling', 'Currency Symbol', 'limestone-toolkit' ),
                    'real'         => 'R$ ' . _x( 'Real', 'Currency Symbol', 'limestone-toolkit' ),
                    'ruble'        => '&#8381; ' . _x( 'Ruble', 'Currency Symbol', 'limestone-toolkit' ),
                    'rupee'        => '&#8360; ' . _x( 'Rupee', 'Currency Symbol', 'limestone-toolkit' ),
                    'indian_rupee' => '&#8377; ' . _x( 'Rupee (Indian)', 'Currency Symbol', 'limestone-toolkit' ),
                    'shekel'       => '&#8362; ' . _x( 'Shekel', 'Currency Symbol', 'limestone-toolkit' ),
                    'won'          => '&#8361; ' . _x( 'Won', 'Currency Symbol', 'limestone-toolkit' ),
                    'yen'          => '&#165; ' . _x( 'Yen/Yuan', 'Currency Symbol', 'limestone-toolkit' ),
                    'custom'       => esc_html__( 'Custom', 'limestone-toolkit' ),
                ],
                'default'     => 'dollar',
            ]
        );

        $this->add_control(
            'currency_custom',
            [
                'label'     => esc_html__( 'Custom Symbol', 'limestone-toolkit' ),
                'type'      => Controls_Manager::TEXT,
                'condition' => [
                    'currency' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'price',
            [
                'label'   => esc_html__( 'Price', 'limestone-toolkit' ),
                'type'    => Controls_Manager::TEXT,
                'default' => '00/',
            ]
        );

        $this->add_control(
            'period',
            [
                'label'   => esc_html__( 'Period', 'limestone-toolkit' ),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__( 'Per Month', 'limestone-toolkit' ),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_features',
            [
                'label' => esc_html__( 'Features', 'limestone-toolkit' ),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'feature_text',
            [
                'label'   => esc_html__( 'Text', 'limestone-toolkit' ),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Exciting Feature', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'feature_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'default'     => [
                    'value'   => 'fas fa-check',
                    'library' => 'fa-solid',
                ],
                'skin'        => 'inline',
                'label_block' => false,
            ]
        );

        $repeater->add_control(
            'single_features_text_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .features-list {{CURRENT_ITEM}} .feature-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $repeater->add_control(
            'single_features_icon_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .features-list {{CURRENT_ITEM}} .feature-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'features_list',
            [
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'show_label'  => false,
                'default'     => [
                    [
                        'feature_text' => esc_html__( 'Construction & Building', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                    [
                        'feature_text' => esc_html__( 'Architecture', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                    [
                        'feature_text' => esc_html__( 'Interior Design', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                    [
                        'feature_text' => esc_html__( 'Material Supply', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                    [
                        'feature_text' => esc_html__( 'Welding & Laser', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                    [
                        'feature_text' => esc_html__( 'House Renovation', 'limestone-toolkit' ),
                        'icon'         => 'fas fa-check',
                    ],
                ],
                'title_field' => '{{{ feature_text }}}',
            ]
        );

        $this->add_control(
            'hide_icon',
            [
                'type'         => Controls_Manager::SWITCHER,
                'label'        => esc_html__( 'Hide Icon', 'limestone-toolkit' ),
                'default'      => 'no',
                'label_on'     => esc_html__( 'Yes', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'No', 'limestone-toolkit' ),
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_button',
            [
                'label' => esc_html__( 'Button', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__( 'Button Text', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Choose Package', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Type button text here', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_link',
            [
                'label'       => esc_html__( 'Link', 'limestone-toolkit' ),
                'type'        => Controls_Manager::URL,
                'label_block' => true,
                'placeholder' => 'https://example.com',
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'selected_button_icon',
            [
                'label'   => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'    => Controls_Manager::ICONS,
                'default' => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
				'label_block' => false,
				'skin' => 'inline'
            ]
        );

        $this->add_responsive_control(
            'icon_indent',
            [
                'label'     => esc_html__( 'Icon Spacing', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-button.icon-right .button-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'selected_button_icon[value]!' => '',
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
                    '{{WRAPPER}} .limestone-button .button-icon' => 'transform: rotate({{SIZE}}deg);',
                ],
                'condition' => [
                    'selected_button_icon[value]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_badge',
            [
                'label' => esc_html__( 'Badge', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'show_badge',
            [
                'label'        => esc_html__( 'Show', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'badge_text',
            [
                'label'       => esc_html__( 'Badge Text', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Popular Package', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Type badge text', 'limestone-toolkit' ),
                'condition'   => [
                    'show_badge' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_general',
            [
                'label' => esc_html__( 'General', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'table_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-pricing-table' => 'Margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'table_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-pricing-table' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'table_bg',
                'label'    => esc_html__( 'Background', 'limestone-toolkit' ),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .limestone-pricing-table',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'table_border',
                'selector'  => '{{WRAPPER}} .limestone-pricing-table',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'table_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-pricing-table',
            ]
        );

        $this->add_control(
            'heading_area',
            [
                'label'     => esc_html__( 'Header Area', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'header_text_align',
            [
                'label'     => esc_html__( 'Alignment', 'limestone-toolkit' ),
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
                    '{{WRAPPER}} .table-header' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'heading_area_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .table-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->add_control(
			'header_bg_color',
			[
				 'label'       => esc_html__( 'Background Color', 'limestone-toolkit' ),
				 'type'     => Controls_Manager::COLOR,
				 'selectors' => [
					 '{{WRAPPER}} .table-header' => 'background-color: {{VALUE}}',
				 ],
			]
		);

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'header_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .table-header',
            ]
        );

        $this->add_control(
            'content_area',
            [
                'label'     => esc_html__( 'Content Area', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'content_area_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .table-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->add_control(
			'content_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .table-content' => 'background-color: {{VALUE}}',
				],
			]
		);

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .table-content',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_title_desc',
            [
                'label' => esc_html__( 'Title & Description', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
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

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__( 'Title Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .table-title',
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

        $this->add_responsive_control(
            'desc_spacing',
            [
                'label'      => esc_html__( 'Spacing Top', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors'  => [
                    '{{WRAPPER}} .table-desc' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .table-desc',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_pricing',
            [
                'label' => esc_html__( 'Pricing', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'price_spacing',
            [
                'label'      => esc_html__( 'Spacing', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors'  => [
                    '{{WRAPPER}} .table-price' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_price',
            [
                'type'  => Controls_Manager::HEADING,
                'label' => esc_html__( 'Price', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-price .table-price-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'price_typography',
                'selector' => '{{WRAPPER}} .table-price .table-price-text',
            ]
        );

        $this->add_control(
            'heading_currency',
            [
                'type'      => Controls_Manager::HEADING,
                'label'     => esc_html__( 'Currency', 'limestone-toolkit' ),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'currency_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-price .table-currency' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'currency_typography',
                'selector' => '{{WRAPPER}} .table-price .table-currency',
            ]
        );

        $this->add_control(
            'heading_period',
            [
                'type'      => Controls_Manager::HEADING,
                'label'     => esc_html__( 'Period', 'limestone-toolkit' ),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'period_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-price .table-period' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'period_typography',
                'selector' => '{{WRAPPER}} .table-price .table-period',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_features',
            [
                'label' => esc_html__( 'Features', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'features_list_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .features-list li' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'features_list_typography',
                'selector' => '{{WRAPPER}} .features-list li .feature-text',
            ]
        );

        $this->add_control(
            'features_icon_color',
            [
                'label'     => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .features-list li .feature-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'features_icon_size',
            [
                'label'      => esc_html__( 'Icon size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'min'        => 1,
                'max'        => 100,
                'selectors'  => [
                    '{{WRAPPER}} .features-list li .feature-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_button',
            [
                'label' => esc_html__( 'Button', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'button_spacing',
            [
                'label'      => esc_html__( 'Spacing Top', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'min'        => 1,
                'max'        => 100,
                'selectors'  => [
                    '{{WRAPPER}} .table-btn' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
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
            Group_Control_Border::get_type(),
            [
                'name'     => 'button_border',
                'selector' => '{{WRAPPER}} .limestone-button',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .limestone-button',
            ]
        );

		$this->add_responsive_control(
			'button_icon_size',
			[
				'label'   => esc_html__( 'Icon Size', 'limestone-toolkit' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => [
					'px' => [
						'min' => 0,
						'max' => 200,
					]
				],
				'selectors' => [
					 '{{WRAPPER}} .limestone-button .button-icon' => 'font-size: {{SIZE}}{{UNIT}}',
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

        $this->start_controls_tabs( 'tabs_button' );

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
                'selectors' => [
                    '{{WRAPPER}} .limestone-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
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
                'selectors' => [
                    '{{WRAPPER}} .limestone-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-button::before, {{WRAPPER}} .limestone-button::after' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_hover_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-button:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_badge',
            [
                'label'     => esc_html__( 'Badge', 'limestone-toolkit' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_badge' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .table-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'badge_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .table-badge',
            ]
        );

        $this->add_control(
            'badge_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-badge' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'badge_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-badge' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'badge_border',
                'selector' => '{{WRAPPER}} table-badge',
            ]
        );

        $this->add_responsive_control(
            'badge_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .table-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'badge_box_shadow',
                'selector' => '{{WRAPPER}} .table-badge',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get Currency symbol
     *
     * @param $symbol_name
     * @return void
     */
    private static function get_currency_symbol( $symbol_name ) {
        $symbols = [
            'baht'         => '&#3647;',
            'bdt'          => '&#2547;',
            'dollar'       => '&#36;',
            'euro'         => '&#128;',
            'franc'        => '&#8355;',
            'guilder'      => '&fnof;',
            'indian_rupee' => '&#8377;',
            'pound'        => '&#163;',
            'peso'         => '&#8369;',
            'peseta'       => '&#8359',
            'lira'         => '&#8356;',
            'ruble'        => '&#8381;',
            'shekel'       => '&#8362;',
            'rupee'        => '&#8360;',
            'real'         => 'R$',
            'krona'        => 'kr',
            'won'          => '&#8361;',
            'yen'          => '&#165;',
        ];

        return isset( $symbols[$symbol_name] ) ? $symbols[$symbol_name] : '';
    }

    /**
     * Table Price
     *
     * @return void
     */
    public function table_price( $settings ) {
        $settings = $this->get_settings_for_display();

        $this->add_inline_editing_attributes( 'price', 'none' );
        $this->add_render_attribute( 'price', 'class', 'table-price-text' );

        $this->add_inline_editing_attributes( 'period', 'none' );
        $this->add_render_attribute( 'period', 'class', 'table-period' );

        if ( $settings['currency'] === 'custom' ) {
            $currency = $settings['currency_custom'];
        } else {
            $currency = self::get_currency_symbol( $settings['currency'] );
        }

        if ( $settings['price'] ):
        ?>
		<div class="table-price">
			<span class="table-currency">
				<?php echo esc_html( $currency ); ?>
			</span>
			<span <?php echo $this->get_render_attribute_string( 'price' ); ?>>
				<?php echo esc_html( $settings['price'] ); ?>
			</span>
			<?php if ( $settings['period'] ): ?>
			<span <?php echo $this->get_render_attribute_string( 'period' ); ?>>
				<?php echo esc_html( $settings['period'] ); ?>
			</span>
			<?php endif;?>
		</div>
		<?php endif;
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

        $this->add_link_attributes( 'button_url', $settings['button_link'] );
        $this->add_render_attribute( 'button_url', 'class', 'limestone-button icon-right' );

		if ( $settings['hover_animation'] ) {
            $this->add_render_attribute( 'button_url', 'class', $settings['hover_animation'] );
        }

		$this->add_render_attribute( 'button_text', 'class', 'button-text' );
        $this->add_inline_editing_attributes( 'button_text', 'none' );

		$this->add_render_attribute( 'description', 'class', 'table-desc' );
		$this->add_inline_editing_attributes( 'description', 'none' );
        ?>
        <div class="limestone-pricing-table">
			<div class="table-header">
				<?php
					if ( ! empty( $settings['title'] ) ) {
						$this->add_render_attribute( 'title', 'class', 'table-title' );
						$this->add_inline_editing_attributes( 'title', 'none' );

						printf( '<h4 %1$s>%2$s</h4>',
							$this->get_render_attribute_string( 'title' ),
							lt_kses_basic( $settings['title'] )
						);
					}

					if ( ! empty( $settings['description'] ) ) {
						printf( '<p %1$s>%2$s</p>',
							$this->get_render_attribute_string( 'description' ),
							lt_kses_basic( $settings['description'] )
						);
					}

					$this->table_price( $settings );
				?>
			</div>
			<div class="table-content">
				<?php if ( is_array( $settings['features_list'] ) ) : ?>
				<ul class="features-list">
					<?php foreach ( $settings['features_list'] as $index => $feature ) :
						$feature_text_key = $this->get_repeater_setting_key( 'feature_text', 'features_list', $index );
						$this->add_render_attribute( $feature_text_key, 'class', 'feature-text' );
						$this->add_inline_editing_attributes( $feature_text_key, 'none' );
						?>
						<li class="elementor-repeater-item-<?php echo $feature['_id']; ?>">
							<?php if ( 'yes' !== $settings['hide_icon'] ) : ?>
							<span class="feature-icon">
								<?php Icons_Manager::render_icon( $feature['feature_icon'] );?>
							</span>
							<?php endif; ?>
							<span <?php echo $this->get_render_attribute_string( $feature_text_key ); ?>>
								<?php echo esc_html( $feature['feature_text'] ); ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
				<?php if ( $settings['button_link']['url'] ) : ?>
				<div class="table-btn">
					<a <?php $this->print_render_attribute_string( 'button_url' ); ?>>
						<span <?php echo $this->get_render_attribute_string( 'button_text' ); ?>>
							<?php echo esc_html( $settings['button_text'] ); ?>
						</span>
						<?php if ( $settings['selected_button_icon']['value'] ) : ?>
						<span class="button-icon">
							<?php Icons_Manager::render_icon( $settings['selected_button_icon'] );?>
						</span>
						<?php endif; ?>
					</a>
				</div>
				<?php endif; ?>
			</div>
			<?php
				if ( 'yes' === $settings['show_badge'] && ! empty( $settings['badge_text'] ) ) {
					$this->add_render_attribute( 'badge_text', 'class', 'table-badge' );
					$this->add_inline_editing_attributes( 'badge_text', 'none' );

					printf( '<span %1$s>%2$s</span>',
						$this->get_render_attribute_string( 'badge_text' ),
						esc_html( $settings['badge_text'] )
					);
				}
			?>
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
			view.addRenderAttribute( 'description', 'class', 'table-desc' );
			view.addInlineEditingAttributes( 'description', 'none' );
		#>
		<div class="limestone-pricing-table">
			<div class="table-header">
				<# if( settings.title ) {
					view.addRenderAttribute( 'title', 'class', 'table-title' );
            		view.addInlineEditingAttributes( 'title', 'none' ); #>
					<h4 {{{ view.getRenderAttributeString( 'title' ) }}}>
						{{{ settings.title }}}
					</h4>
				<# } #>

				<# if( settings.description ) {#>
					<p {{{ view.getRenderAttributeString( 'description' ) }}}>
						{{{ settings.description }}}
					</p>
				<# } #>

				<#
				var symbols = {
					baht         : '&#3647;',
					bdt          : '&#2547;',
					dollar       : '&#36;',
					euro         : '&#128;',
					franc        : '&#8355;',
					guilder      : '&fnof;',
					indian_rupee : '&#8377;',
					pound        : '&#163;',
					peso         : '&#8369;',
					peseta       : '&#8359',
					lira         : '&#8356;',
					ruble        : '&#8381;',
					shekel       : '&#8362;',
					rupee        : '&#8360;',
					real         : 'R$',
					krona        : 'kr',
					won          : '&#8361;',
					yen          : '&#165;',
				};

				var symbol = '';

				if ( settings.currency ) {
					if ( 'custom' !== settings.currency ) {
						symbol = symbols[ settings.currency ];
					} else {
						symbol = settings.currency_custom;
					}
				}

				view.addInlineEditingAttributes( 'price', 'none' );
				view.addRenderAttribute( 'price', 'class', 'table-price-text' );

				view.addInlineEditingAttributes( 'period', 'none' );
				view.addRenderAttribute( 'period', 'class', 'table-period' );

				#>
				<div class="table-price">
					<span class="table-currency">
						{{{ symbol }}}
					</span>
					<span {{{ view.getRenderAttributeString( 'price' ) }}}>
						{{{ settings.price }}}
					</span>
					<# if ( settings.period ) { #>
                    <span {{{ view.getRenderAttributeString( 'period' ) }}}>
                        {{{ settings.period }}}
                    </span>
                    <# } #>
				</div>
			</div>

			<div class="table-content">
				<# if ( settings.features_list ) { #>
					<ul class="features-list">
						<# _.each( settings.features_list, function( feature, index ) {
							var featureTextKey = view.getRepeaterSettingKey( 'feature_text', 'features_list', index );
							view.addRenderAttribute( featureTextKey, 'class', 'feature-text' );
							view.addInlineEditingAttributes( featureTextKey, 'none' );

							var featureIconHTML = elementor.helpers.renderIcon( view, feature.feature_icon, {}, 'i' , 'object' ); #>
							<li class="elementor-repeater-item-{{{ feature._id }}}">
								<# if ( 'yes' != settings.hide_icon ) { #>
								<span class="feature-icon">
									<# if ( featureIconHTML.rendered ) { #>
										{{{ featureIconHTML.value }}}
									<# } #>
								</span>
								<# } #>
								<span {{{ view.getRenderAttributeString( featureTextKey ) }}}>
									{{{ feature.feature_text }}}
								</span>
							</li>
						<# } ); #>
					</ul>
				<#	} #>
				<# if ( settings.button_link.url ) {
					var button_class = 'limestone-button' + ' ' + settings.hover_animation + ' ' + 'icon-right';

					var iconHTML = elementor.helpers.renderIcon( view, settings.selected_button_icon, {}, 'i' , 'object' ); #>
					<div class="table-btn">
						<a class="{{{ button_class }}}" href="{{ settings.button_link.url }}">
							<# if( settings.title ) {
								view.addRenderAttribute( 'button_text', 'class', 'button-text' );
								view.addInlineEditingAttributes( 'button_text', 'none' ); #>
								<span {{{ view.getRenderAttributeString( 'button_text' ) }}}>
									{{{ settings.button_text }}}
								</span>
							<# } #>
							<# if( settings.selected_button_icon.value ) { #>
							<span class="button-icon">
								<# if ( iconHTML.rendered ) { #>
									{{{ iconHTML.value }}}
								<# } #>
							</span>
							<# } #>
						</a>
					</div>
				<# } #>
			</div>

			<# if ( 'yes' == settings.show_badge && settings.badge_text ) {
				view.addRenderAttribute( 'badge_text', 'class', 'table-badge' );
				view.addInlineEditingAttributes( 'badge_text', 'none' ); #>
				<span {{{ view.getRenderAttributeString( 'badge_text' ) }}}>
					{{{ settings.badge_text }}}
				</span>
			<# } #>
		</div>
		<?php
	}
}