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

class Video_Popup extends Widget_Base {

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
        return 'limestone-video-popup';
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
        return esc_html__( 'Video Popup', 'limestone-toolkit' );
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
        return 'eicon-play webtend-logo';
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
        return ['magnific-popup'];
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
        return ['magnific-popup'];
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
        return ['limestone', 'toolkit', 'webtend', 'video', 'youtube', 'play', 'popup'];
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
            'widget_content',
            [
                'label' => esc_html__( 'General', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'video_type',
            [
                'label'   => esc_html__( 'Source', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'youtube',
                'options' => [
                    'youtube' => esc_html__( 'YouTube', 'limestone-toolkit' ),
                    'vimeo'   => esc_html__( 'Vimeo', 'limestone-toolkit' ),
                    'hosted'  => esc_html__( 'Self Hosted', 'limestone-toolkit' ),
                ],
            ]
        );

        $this->add_control(
            'youtube_url',
            [
                'label'       => esc_html__( 'Link', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter your URL', 'limestone-toolkit' ) . ' (YouTube)',
                'default'     => 'https://www.youtube.com/watch?v=XHOmBV4js_E',
                'label_block' => true,
                'condition'   => [
                    'video_type' => 'youtube',
                ],
            ]
        );

        $this->add_control(
            'vimeo_url',
            [
                'label'       => esc_html__( 'Link', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter your URL', 'limestone-toolkit' ) . ' (Vimeo)',
                'default'     => 'https://vimeo.com/235215203',
                'label_block' => true,
                'condition'   => [
                    'video_type' => 'vimeo',
                ],
            ]
        );

        $this->add_control(
            'insert_url',
            [
                'label'     => esc_html__( 'External URL', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SWITCHER,
                'condition' => [
                    'video_type' => 'hosted',
                ],
            ]
        );

        $this->add_control(
            'hosted_url',
            [
                'label'      => esc_html__( 'Choose File', 'limestone-toolkit' ),
                'type'       => Controls_Manager::MEDIA,
                'media_type' => 'video',
                'condition'  => [
                    'video_type' => 'hosted',
                    'insert_url' => '',
                ],
            ]
        );

        $this->add_control(
            'external_url',
            [
                'label'       => esc_html__( 'URL', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter your URL', 'limestone-toolkit' ) . ' (External)',
                'label_block' => true,
                'condition'   => [
                    'video_type' => 'hosted',
                    'insert_url' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_image',
            [
                'label'     => esc_html__( 'Show Image', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SWITCHER,
                'label_off' => esc_html__( 'Hide', 'limestone-toolkit' ),
                'label_on'  => esc_html__( 'Show', 'limestone-toolkit' ),
                'default'   => '',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'           => 'video_bg',
                'label'          => esc_html__( 'Section Label', 'limestone-toolkit' ),
                'types'          => ['classic'],
                'exclude'        => ['color'],
                'fields_options' => [
                    'background' => [
                        'label'   => esc_html__( 'Video Image', 'limestone-toolkit' ),
                        'default' => 'classic',
                    ],
                    'image'      => [
                        'label' => esc_html__( 'Select Image', 'limestone-toolkit' ),
                        'url'   => Utils::get_placeholder_image_src(),
                    ],
                ],
                'selector'       => '{{WRAPPER}} .limestone-video-popup.has-video-thumbnail',
                'condition'      => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'popup_icon_heading',
            [
                'label'     => esc_html__( 'Popup Button', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'btn_text',
            [
                'label'       => esc_html__( 'Text', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => false,
                'default'     => esc_html__( 'Watch Video', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Button Text', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'btn_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'default'     => [
                    'value'   => 'fas fa-play',
                    'library' => 'fa-solid',
                ],
                'skin'        => 'inline',
                'label_block' => false,
            ],
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'widget_style',
            [
                'label' => esc_html__( 'Video Area', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'video_img_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 2000,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup.has-video-thumbnail' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'video_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-video-popup',
            ]
        );

        $this->add_responsive_control(
            'video_radius',
            [
                'label'      => esc_html__( 'Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'overlay_heading',
            [
                'label'     => esc_html__( 'Overly', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'video_area_bg',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup.has-video-thumbnail::after' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'widget_btn_style',
            [
                'label' => esc_html__( 'Video Btn', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'vide_btn_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'vertical_alignment',
            [
                'label'     => esc_html__( 'Vertical Alignment', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'start'  => [
                        'title' => esc_html__( 'Start', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-start-v',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-center-v',
                    ],
                    'end'    => [
                        'title' => esc_html__( 'End', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-end-v',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup' => 'align-items: {{VALUE}};',
                ],
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'horizontal_alignment',
            [
                'label'     => esc_html__( 'Horizontal Alignment', 'limestone-toolkit' ),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'start'  => [
                        'title' => esc_html__( 'Start', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-start-h',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-center-h',
                    ],
                    'end'    => [
                        'title' => esc_html__( 'End', 'limestone-toolkit' ),
                        'icon'  => 'eicon-justify-end-h',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'video_text_typography',
                'label'    => esc_html__( 'Text Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-video-popup .popup-video .btn-text',
            ]
        );

        $this->add_responsive_control(
            'icon_indent',
            [
                'label'     => esc_html__( 'Text Spacing', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-text' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_heading',
            [
                'label'     => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'icon_area_size',
            [
                'label'      => esc_html__( 'Area Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 200,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_font_size',
            [
                'label'      => esc_html__( 'Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 50,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'icon_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon',
            ]
        );

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label'      => esc_html__( 'Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'video_popup_tabs' );

        $this->start_controls_tab(
            'popup_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'video_text_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_btn_bg_color',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'icon_btn_shadow',
                'label'    => esc_html__( 'Icon Shadow', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-video-popup .popup-video .btn-icon',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'popup_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'hover_video_text_color',
            [
                'label'     => esc_html__( 'Text Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video:hover .btn-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_icon_color',
            [
                'label'     => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video:hover .btn-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_icon_btn_bg_color',
            [
                'label'     => esc_html__( 'Icon Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-video-popup .popup-video:hover .btn-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'hover_icon_btn_shadow',
                'label'    => esc_html__( 'Icon Shadow', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-video-popup .popup-video:hover .btn-icon',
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

        $video_url = '';

        if ( 'hosted' === $settings['video_type'] ) {
            if ( !empty( $settings['insert_url'] ) ) {
                $video_url = $settings['external_url'];
            } else {
                $video_url = $settings['hosted_url']['url'];
            }
        } elseif ( 'vimeo' === $settings['video_type'] ) {
            $video_url = $settings['vimeo_url'];

        } elseif ( 'youtube' === $settings['video_type'] ) {
            $video_url = $settings['youtube_url'];
        }

		$this->add_render_attribute( 'wrapper', 'class', 'limestone-video-popup' );

		if ( 'yes' === $settings['show_image'] ) {
            $this->add_render_attribute( 'wrapper', 'class', 'has-video-thumbnail' );
        }

		$this->add_inline_editing_attributes( 'btn_text', 'none' );
		$this->add_render_attribute( 'btn_text', 'class', 'btn-text' );

        if( ! empty( $video_url ) ) : ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' );?>>
			<a href="<?php echo esc_url( $video_url ) ?>" class="popup-video">
				<?php if ( $settings['btn_icon']['value'] ) : ?>
				<span class="btn-icon">
					<?php Icons_Manager::render_icon( $settings['btn_icon'] ); ?>
				</span>
				<?php endif; ?>
				<?php if ( $settings['btn_text'] ) : ?>
				<span <?php $this->print_render_attribute_string( 'btn_text' );?>>
					<?php echo esc_html( $settings['btn_text'] );?>
				</span>
				<?php endif; ?>
			</a>
		</div>
		<?php endif;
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
		var video_url = '';

		if( 'hosted' === settings.video_type ) {
			if( settings.insert_url ) {
				video_url = settings.external_url;
			} else {
				video_url = settings.hosted_url.url;
			}
		} else if( 'vimeo' === settings.video_type ) {
			video_url = settings.vimeo_url;
		} else if ( 'youtube' === settings.video_type ) {
			video_url = settings.youtube_url;
		}

		var wrapper_class = 'limestone-video-popup';

		if ( 'yes' ==  settings.show_image ) {
			var wrapper_class = 'limestone-video-popup has-video-thumbnail';
		}

		var iconHTML = elementor.helpers.renderIcon( view, settings.btn_icon, {}, 'i' , 'object' );

		view.addRenderAttribute( 'btn_text', 'class', ' btn-text' );
		view.addInlineEditingAttributes( 'btn_text', 'none' );
        #>
        <div class="{{ wrapper_class }}">
			<a href="{{video_url}}" class="popup-video">
				<# if ( settings.btn_icon.value ) { #>
				<span class="btn-icon">
					<# if ( iconHTML.rendered ) { #>
						{{{ iconHTML.value }}}
					<# } #>
				</span>
				<# } #>
				<span {{{ view.getRenderAttributeString( 'btn_text' ) }}}>
					{{{ settings.btn_text }}}
				</span>
			</a>
        </div>
        <?php
    }
}