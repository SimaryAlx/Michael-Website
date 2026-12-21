<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Section_Title extends Widget_Base {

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
        return 'limestone-section-title';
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
        return esc_html__( 'Section Title', 'limestone-toolkit' );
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
        return 'eicon-heading webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'heading', 'title'];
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
                'label' => esc_html__( 'General', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label'       => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'default'     => esc_html__( 'About Company', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Type section subtitle', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 5,
                'default'     => esc_html__( 'Modern Construction & Building Service Provider', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Type your section title', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'split_title',
            [
                'label'        => esc_html__( 'Split Title', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'split_text',
            [
                'label'       => esc_html__( 'Split Text', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
                'placeholder' => esc_html__( 'Type split text', 'limestone-toolkit' ),
                'condition'   => [
                    'split_title' => 'yes',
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
                'default'     => 'h3',
                'toggle'      => false,
            ]
        );

		$this->add_control(
            'text_align',
            [
                'label'       => esc_html__( 'Text Align', 'limestone-toolkit' ),
                'type'        => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options'     => [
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
                'default'     => 'left',
                'toggle'      => true,
                'selectors'   => [
                    '{{WRAPPER}} .limestone-section-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'subtitle_style',
            [
                'label'       => esc_html__( 'Section Label', 'limestone-toolkit' ),
                'type'        => Controls_Manager::SELECT,
                'label_block' => false,
                'options'     => [
                    ''     => esc_html__( 'None', 'limestone-toolkit' ),
                    'line' => esc_html__( 'Line', 'limestone-toolkit' ),
                    'icon' => esc_html__( 'Icon', 'limestone-toolkit' ),
                ],
                'default'     => 'icon',
                'separator'   => 'before',
            ]
        );

        $this->add_control(
            'subtitle_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'label_block' => false,
                'skin'        => 'inline',
                'default'     => [
                    'value'   => 'fas fa-angle-double-right',
                    'library' => 'fa-solid',
                ],
                'condition'   => [
                    'subtitle_style' => 'icon',
                ],
            ],
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'wrapper_style',
            [
                'label' => esc_html__( 'Section Title', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'wrapper_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-section-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'subtitle_style_section',
            [
                'label' => esc_html__( 'Subtitle', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .subtitle' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'subtitle_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .subtitle',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'     => 'subtitle_text_shadow',
                'selector' => '{{WRAPPER}} .subtitle',
            ]
        );

        $this->add_responsive_control(
            'subtitle_gap',
            [
                'label'     => esc_html__( 'Bottom Gap', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'title_style',
            [
                'label' => esc_html__( 'Title', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'     => 'title_text_shadow',
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_control(
            'split_text_heading',
            [
                'label'     => esc_html__( 'Split Text', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'split_title' => 'yes',
                    'split_text!' => '',
                ],
            ]
        );

        $this->add_control(
            'title_split_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title .split-text' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'split_title' => 'yes',
                    'split_text!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'      => 'title_split_typography',
                'label'     => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector'  => '{{WRAPPER}} .title .split-text',
                'condition' => [
                    'split_title' => 'yes',
                    'split_text!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name'      => 'title_split_text_shadow',
                'selector'  => '{{WRAPPER}} .title .split-text',
                'condition' => [
                    'split_title' => 'yes',
                    'split_text!' => '',
                ],
            ]
        );

        $this->end_controls_section();

		$this->start_controls_section(
			'line_arrow_style',
			[
				'label'     => esc_html__( 'Line/Arrow', 'limestone-toolkit' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'subtitle_style!' => '',
				],
			]
		);

		$this->add_control(
            'line_arrow_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-section-title .icon' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .limestone-section-title .line' => 'background-color: {{VALUE}}',
                ],
            ]
        );

		$this->add_responsive_control(
			'line_arrow_gap',
			[
				'label'   => esc_html__( 'Gap', 'limestone-toolkit' ),
				'type'    => Controls_Manager::SLIDER,
				'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
				'selectors' => [
					'{{WRAPPER}} .limestone-section-title' => '--line-gap: {{SIZE}}{{UNIT}}; --icon-gap: {{SIZE}}{{UNIT}}',
				],
			]
		);

        $this->add_responsive_control(
            'line_width',
            [
                'label'     => esc_html__( 'Line Width', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-section-title .line' => 'width: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'subtitle_style' => 'line',
                ],
            ]
        );

        $this->add_responsive_control(
            'line_height',
            [
                'label'     => esc_html__( 'Line Height', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-section-title .line' => 'height: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'subtitle_style' => 'line',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'     => esc_html__( 'Icon Size', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
				'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 120,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-section-title .icon' => 'font-size: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'subtitle_style' => 'icon',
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
    public function render() {
        $settings = $this->get_settings_for_display();
        ?>
		<div class="limestone-section-title">
			<?php if ( ! empty( $settings['subtitle'] ) ):
				$this->add_inline_editing_attributes( 'subtitle', 'none' );
				$this->add_render_attribute( 'subtitle', 'class', 'subtitle-text' );
			?>
			<div class="subtitle">
				<?php if ( 'line' === $settings['subtitle_style'] ) : ?>
				<span class="line"></span>
				<?php elseif ( 'icon' === $settings['subtitle_style'] && ! empty( $settings['subtitle_icon']['value'] ) ) : ?>
				<span class="icon"><?php Icons_Manager::render_icon( $settings['subtitle_icon'] );?></span>
				<?php endif; ?>
				<span <?php echo $this->get_render_attribute_string( 'subtitle' ) ?>>
					<?php echo lt_kses_basic( $settings['subtitle'] ) ?>
				</span>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $settings['title'] ) ): ?>
			<<?php echo lt_escape_tags( $settings['title_tag'] ) ?> class="title">
				<?php
				$this->add_inline_editing_attributes( 'title', 'basic' );
				$this->add_render_attribute( 'title', 'class', 'main-text' );
				?>
				<span <?php echo $this->get_render_attribute_string( 'title' ) ?>>
					<?php echo lt_kses_basic( $settings['title'] ) ?>
				</span>
				<?php if ( 'yes' === $settings['split_title'] && ! empty( $settings['split_text'] ) ) :
				$this->add_inline_editing_attributes( 'split_text', 'basic' );
				$this->add_render_attribute( 'split_text', 'class', 'split-text' );
				?>
				<span <?php echo $this->get_render_attribute_string( 'split_text' ) ?>>
					<?php echo lt_kses_basic( $settings['split_text'] ) ?>
				</span>
				<?php endif; ?>
			</<?php echo lt_escape_tags( $settings['title_tag'] ) ?>>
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
            var iconHTML = elementor.helpers.renderIcon( view, settings.subtitle_icon, '', 'i' , 'object' );
		#>
		<div class="limestone-section-title">
			<# if ( settings.subtitle ) { #>
				<#
				view.addInlineEditingAttributes( 'subtitle', 'none' );
				view.addRenderAttribute( 'subtitle', 'class', 'subtitle-text' );
				#>
			<div class="subtitle">
				<# if ( 'line' == settings.subtitle_style ) { #>
				<span class="line"></span>
				<# } else if ( 'icon' == settings.subtitle_style && settings.subtitle_icon.value ) { #>
				<span class="icon">{{{ iconHTML.value }}}</span>
				<# } #>
				<span {{{ view.getRenderAttributeString( 'subtitle' ) }}}>
					{{{ settings.subtitle }}}
				</span>
			</div>
			<# } #>
			<# if ( settings.title ) { #>
			<{{{ settings.title_tag }}} class="title">
				<#
				view.addInlineEditingAttributes( 'title', 'basic' );
				view.addRenderAttribute( 'title', 'class', 'main-text' );
				#>
				<span {{{ view.getRenderAttributeString( 'title' ) }}}>
					{{{ settings.title }}}
				</span>
				<# if ( 'yes' == settings.split_title && settings.split_text ) { #>
				<#
				view.addInlineEditingAttributes( 'split_text', 'basic' );
				view.addRenderAttribute( 'split_text', 'class', 'split-text' );
				#>
				<span {{{ view.getRenderAttributeString( 'split_text' ) }}}>
					{{{ settings.split_text }}}
				</span>
				<# } #>
			</{{{ settings.title_tag }}}>
			<# } #>
		</div>
		<?php
	}
}