<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Repeater;
use Elementor\Widget_Base;
defined( 'ABSPATH' ) || exit;

class Accordion extends Widget_Base {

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
		return 'limestone-accordion';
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
		return esc_html__( 'Accordion', 'limestone-toolkit' );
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
		return 'eicon-accordion webtend-logo';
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
		return ['limestone', 'toolkit', 'webtend', 'accordion', 'collapse'];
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
            'section_content_accordion',
            [
                'label' => esc_html__( 'Accordion', 'limestone-toolkit' ),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'acc_title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Accordion Title', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'content_type', [
                'label'   => esc_html__( 'Content Type', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'content'   => esc_html__( 'Content', 'limestone-toolkit' ),
                    'block'     => esc_html__( 'Builder Block', 'limestone-toolkit' ),
                    'template' => esc_html__( 'Elementor Templates', 'limestone-toolkit' ),
                ],
                'default' => 'content',
            ]
        );

        $repeater->add_control(
            'acc_content',
            [
                'label'      => esc_html__( 'Content', 'limestone-toolkit' ),
                'type'       => Controls_Manager::WYSIWYG,
                'default'    => esc_html__( 'Accordion Content', 'limestone-toolkit' ),
                'show_label' => true,
                'condition'  => [
                    'content_type' => 'content',
                ],
            ]
        );

        $repeater->add_control(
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

        $repeater->add_control(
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
            'accordions',
            [
                'label'       => esc_html__( 'Accordion Items', 'limestone-toolkit' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'acc_title'   => esc_html__( 'Accordion #1', 'limestone-toolkit' ),
                        'acc_content' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'limestone-toolkit' ),
                    ],
                    [
                        'acc_title'   => esc_html__( 'Accordion #2', 'limestone-toolkit' ),
                        'acc_content' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'limestone-toolkit' ),
                    ],
                ],
                'title_field' => '{{{ acc_title }}}',
            ]
        );

        $this->add_control(
            'selected_icon',
            [
                'label'            => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'             => Controls_Manager::ICONS,
                'separator'        => 'before',
                'default'          => [
                    'value'   => 'fas fa-plus',
                    'library' => 'fa-solid',
                ],
                'skin'             => 'inline',
                'label_block'      => false,
            ]
        );

        $this->add_control(
            'selected_active_icon',
            [
                'label'            => esc_html__( 'Active Icon', 'limestone-toolkit' ),
                'type'             => Controls_Manager::ICONS,
                'default'          => [
                    'value'   => 'fas fa-minus',
                    'library' => 'fa-solid',
                ],
                'skin'             => 'inline',
                'label_block'      => false,
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'accordion_item',
            [
                'label' => esc_html__( 'Accordion Item', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_gap',
            [
                'label'      => esc_html__( 'Item Gap', 'limestone-toolkit' ),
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
                    '{{WRAPPER}} .limestone-accordion .accordion-item:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'acc_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'acc_item_tabs' );

        $this->start_controls_tab(
            'acc_normal_tab',
            ['label' => esc_html__( 'Normal', 'limestone-toolkit' )]
        );

        $this->add_control(
            'acc_normal_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'acc_normal_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-accordion .accordion-item',
            ]
        );

        $this->add_responsive_control(
            'acc_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'acc_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-accordion .accordion-item',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'acc_active_tab',
            ['label' => esc_html__( 'Active', 'limestone-toolkit' )]
        );

        $this->add_control(
            'acc_active_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item.active-accordion' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'acc_active_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'condition' => [
                    'acc_normal_border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item.active-accordion ' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'acc_active_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-item.active-accordion' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'acc_active_box_shadow',
                'selector' => '{{WRAPPER}} .limestone-accordion .accordion-item.active-accordion',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'accordion_header',
            [
                'label' => esc_html__( 'Accordion Header', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'acc_header_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'header_typography',
                'selector' => '{{WRAPPER}} .limestone-accordion .accordion-header',
            ]
        );

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'header_border',
				'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
				'selector' => '{{WRAPPER}} .limestone-accordion .accordion-header',
			]
		);

		$this->add_control(
            'icon_size_pop',
            [
                'label'        => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'         => Controls_Manager::POPOVER_TOGGLE,
                'label_off'    => esc_html__( 'None', 'limestone-toolkit' ),
                'label_on'     => esc_html__( 'Custom', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->start_popover();

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__( 'Font Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 40,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header .icons' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
				'condition'  => [
                    'icon_size_pop' => 'yes',
                ],
            ]
        );

		$this->add_responsive_control(
            'icon_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 150,
                    ],
					'%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header .icons' => 'width: {{SIZE}}{{UNIT}};',
                ],
				'condition'  => [
                    'icon_size_pop' => 'yes',
                ],
            ]
        );

		$this->add_responsive_control(
            'icon_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 150,
                    ],
					'%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header .icons' => 'height: {{SIZE}}{{UNIT}};',
                ],
				'condition'  => [
                    'icon_size_pop' => 'yes',
                ],
            ]
        );

		$this->end_popover();

        $this->start_controls_tabs( 'acc_header_tabs' );

        $this->start_controls_tab(
            'header_normal_tab',
            ['label' => esc_html__( 'Normal', 'limestone-toolkit' )]
        );

        $this->add_control(
            'header_normal_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header' => 'color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
            'header_normal_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_normal_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header .icons' => 'color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
            'icon_normal_bg',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header .icons' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'header_active_tab',
            ['label' => esc_html__( 'Active', 'limestone-toolkit' )]
        );

        $this->add_control(
            'header_active_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header.active-header' => 'color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
            'header_active_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header.active-header' => 'background-color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
            'header_active_border',
            [
                'label'     => esc_html__( 'Border COlor', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header.active-header' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_active_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header.active-header .icons' => 'color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
            'icon_active_bg',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-header.active-header .icons' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'accordion_content',
            [
                'label' => esc_html__( 'Accordion Content', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'content_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-accordion .accordion-content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'content_typography',
                'selector' => '{{WRAPPER}} .limestone-accordion .accordion-content',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-accordion .accordion-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'content_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .limestone-accordion .accordion-content',
            ]
        );

		$this->add_control(
			'content_bg',
			[
				'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .limestone-accordion .accordion-content' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_shadow',
				'selector' => '{{WRAPPER}} .limestone-accordion .accordion-content',
			]
		);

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

        $dynamic_id = rand( 20, 999999 );

        $this->add_render_attribute( 'accordion', [
            'id'    => 'accordion-' . $dynamic_id,
            'class' => 'limestone-accordion',
        ] );

        if ( empty( $settings['accordions'] ) ) {
            return;
        }

        ?>
        <div <?php echo $this->get_render_attribute_string( 'accordion' ); ?>>
            <?php foreach ( $settings['accordions'] as $index => $item ) :
                $title_key     = $this->get_repeater_setting_key( 'acc_title', 'accordions', $index );
                $content_key   = $this->get_repeater_setting_key( 'acc_content', 'accordions', $index );

                $this->add_render_attribute( $title_key, [
                    'class'       => ['accordion-header'],
                    'data-target' => '#accordion-content-' . $dynamic_id . $index . '',
                ] );

                $this->add_render_attribute( $content_key, [
                    'class' => 'accordion-content',
                    'id'    => 'accordion-content-' . $dynamic_id . $index . '',
                ] );

                if ( '0' == $index ) {
                    $this->add_render_attribute( $title_key, 'class', 'active-header' );
                    $this->add_render_attribute( $content_key, 'class', 'active-content' );
                    $this->add_render_attribute( $content_key, 'style', 'display:block;' );
                } else {
                    $this->add_render_attribute( $content_key, 'style', 'display:none;' );
                }
                ?>
                <div class="accordion-item<?php if( '0' == $index ) : ?> active-accordion<?php endif; ?>">
                    <div <?php echo $this->get_render_attribute_string( $title_key ) ?>>
                        <span class="text">
                            <?php echo lt_kses_basic( $item['acc_title'] ) ?>
                        </span>
                        <span class="icons">
                            <span class="icon-open">
                                <?php Icons_Manager::render_icon( $settings['selected_icon'] ); ?>
                            </span>
                            <span class="icon-close">
                                <?php Icons_Manager::render_icon( $settings['selected_active_icon'] ); ?>
                            </span>
                        </span>
                    </div>
                    <div <?php echo $this->get_render_attribute_string( $content_key ) ?>>
                        <div class="content-inner">
                            <?php
                                if( 'template' === $item['content_type'] || 'block' === $item['content_type'] ) {
                                    if ( 'template' === $item['content_type'] ) {
                                        $t_id = $item['template_id'];
                                    } elseif ( 'block' === $item['content_type'] ) {
                                        $t_id = $item['block_id'];
                                    }

                                    echo Plugin::$instance->frontend->get_builder_content_for_display( $t_id, true );
                                } else {
                                    echo wp_kses_post( wpautop( $item['acc_content'] ) );
                                }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
            endforeach; ?>
        </div>
        <?php
    }
}