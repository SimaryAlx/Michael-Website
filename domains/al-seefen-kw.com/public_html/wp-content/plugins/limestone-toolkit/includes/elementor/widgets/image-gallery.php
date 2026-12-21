<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Image_Gallery extends Widget_Base {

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
        return 'limestone-image-gallery';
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
        return esc_html__( 'Image Gallery', 'limestone-toolkit' );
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
        return 'eicon-gallery-grid webtend-logo';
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
        return ['slick', 'magnific-popup'];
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
        return ['slick', 'magnific-popup'];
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
        return ['limestone', 'toolkit', 'webtend', 'gallery', 'grid', 'carousel'];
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
            'section_image_gallery',
            [
                'label' => esc_html__( 'Gallery', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'     => esc_html__( 'Layout', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'grid',
                'options'   => [
                    'grid'     => esc_html__( 'Grid', 'limestone-toolkit' ),
                    'carousel' => esc_html__( 'Carousel', 'limestone-toolkit' ),
                ],
                'separator' => 'after',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'type'    => Controls_Manager::MEDIA,
                'label'   => esc_html__( 'Image', 'limestone-toolkit' ),
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Type title here', 'limestone-toolkit' ),
            ]
        );

        $placeholder = [
            'image' => [
                'url' => Utils::get_placeholder_image_src(),
            ],
            'title' => esc_html__( 'Image Title', 'limestone-toolkit' ),
        ];

        $this->add_control(
            'gallery_items',
            [
                'show_label'  => false,
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '<# print(title || "Gallery Item"); #>',
                'default'     => array_fill( 0, 4, $placeholder ),
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'thumbnail',
                'default'   => 'medium',
                'separator' => 'before',
                'exclude'   => [
                    'custom',
                ],
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label'        => esc_html__( 'Show Title', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'no',
                'separator'    => 'before',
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
                'default'     => 'h5',
                'toggle'      => false,
                'condition'   => [
                    'show_title' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_popup',
            [
                'label'        => esc_html__( 'Show Popup', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
                'separator'    => 'before',
            ]
        );

        $this->add_control(
            'popup_icon',
            [
                'label'       => esc_html__( 'Icon', 'limestone-toolkit' ),
                'type'        => Controls_Manager::ICONS,
                'separator'   => 'before',
                'default'     => [
                    'value'   => 'fas fa-plus',
                    'library' => 'fa-solid',
                ],
                'skin'        => 'inline',
                'label_block' => false,
                'condition'   => [
                    'show_popup' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'column',
            [
                'label'                => esc_html__( 'Grid Column', 'limestone-toolkit' ),
                'type'                 => Controls_Manager::SELECT,
                'options'              => [
                    ''   => esc_html__( 'Default', 'limestone-toolkit' ),
                    '1'  => esc_html__( '1 column', 'limestone-toolkit' ),
                    '2'  => esc_html__( '2 column', 'limestone-toolkit' ),
                    '3'  => esc_html__( '3 column', 'limestone-toolkit' ),
                    '4'  => esc_html__( '4 column', 'limestone-toolkit' ),
                    '5'  => esc_html__( '5 column', 'limestone-toolkit' ),
                    '6'  => esc_html__( '6 column', 'limestone-toolkit' ),
                    '7'  => esc_html__( '7 column', 'limestone-toolkit' ),
                    '8'  => esc_html__( '8 column', 'limestone-toolkit' ),
                    '9'  => esc_html__( '9 column', 'limestone-toolkit' ),
                    '10' => esc_html__( '10 column', 'limestone-toolkit' ),
                ],
                'default'              => '',
                'tablet_extra_default' => '',
                'tablet_default'       => '',
                'mobile_default'       => '',
                'condition'            => [
                    'layout' => 'grid',
                ],
                'selectors'            => [
                    '{{WRAPPER}} .limestone-image-gallery' => 'grid-template-columns: repeat( {{VALUE}}, 1fr );',
                ],
            ]
        );

        $this->end_controls_section();

        $default_view = [
            'per_view_desk'   => 4,
            'per_view_tab'    => 3,
            'per_view_mobile' => 2,
        ];

        $this->register_carousel_options( ['layout_condition' => true, 'per_view_default' => $default_view] );

		$this->start_controls_section(
            'carousel_item_style-section',
            [
                'label' => esc_html__( 'Image Wrap', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'column_gap',
            [
                'label'      => esc_html__( 'Column Gap', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-image-gallery' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'row_gap',
            [
                'label'      => esc_html__( 'Row Gap', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-image-gallery' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_carousel_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .gallery-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_carousel_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .gallery-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'box_item_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .gallery-image',
            ]
        );

        $this->add_control(
            'box_item_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .gallery-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'carousel_item_tab' );

        $this->start_controls_tab( 'carousel_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'logo_carousel_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'box_item_shadow',
                'selector' => '{{WRAPPER}} .gallery-image',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab( 'carousel_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'logo_hover_carousel_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'logo_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'box_item_hover_shadow',
                'selector' => '{{WRAPPER}} .gallery-image:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs( 'carousel_item_tab' );

        $this->end_controls_section();

        $this->start_controls_section(
            'image_style_section',
            [
                'label' => esc_html__( 'Gallery Image', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
            'img_v_alignment',
            [
                'label'     => esc_html__( 'Vertical Alignment', 'limestone-toolkit' ),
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
                'toggle'    => false,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image' => 'align-items: {{VALUE}};',
                ],
            ]
        );

		$this->add_responsive_control(
            'img_h_alignment',
            [
                'label'     => esc_html__( 'Horizontal Alignment', 'limestone-toolkit' ),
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
                'toggle'    => false,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'img_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw', 'custom'],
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
                    '{{WRAPPER}} .gallery-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'img_max_width',
            [
                'label'      => esc_html__( 'Max Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw', 'custom'],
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
                    '{{WRAPPER}} .gallery-image img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'img_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh', 'custom'],
                'range'      => [
                    'px' => [
                        'min' => 1,
                        'max' => 500,
                    ],
                    'vh' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .gallery-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_img_fit',
            [
                'label'     => esc_html__( 'Object Fit', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''        => esc_html__( 'Default', 'limestone-toolkit' ),
                    'fill'    => esc_html__( 'Fill', 'limestone-toolkit' ),
                    'cover'   => esc_html__( 'Cover', 'limestone-toolkit' ),
                    'contain' => esc_html__( 'Contain', 'limestone-toolkit' ),
                ],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .gallery-image img' => 'object-fit: {{VALUE}};',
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
                    '{{WRAPPER}} .gallery-image img' => 'object-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'        => 'img_border',
                'placeholder' => '0',
                'default'     => '0',
                'selector'    => '{{WRAPPER}} .gallery-image img',
            ]
        );

        $this->add_control(
            'img_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .gallery-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'img_item_tab' );

        $this->start_controls_tab( 'img_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'normal_image_filter',
                'selector' => '{{WRAPPER}} .gallery-image img',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'img_shadow',
                'selector' => '{{WRAPPER}} .gallery-image img',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab( 'img_hover_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'hover_image_filter',
                'selector' => '{{WRAPPER}} .gallery-image:hover img',
            ]
        );

        $this->add_control(
            'img_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-image:hover img' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'img-hover_shadow',
                'selector' => '{{WRAPPER}} .gallery-image:hover img',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Hover Content', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
				'conditions' => [
                    'relation' => 'or',
                    'terms'    => [
                        [
                            'name'     => 'show_title',
                            'operator' => '==',
                            'value'    => 'yes',
                        ],
                        [
                            'name'     => 'show_popup',
                            'operator' => '==',
                            'value'    => 'yes',
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'content_bg',
            [
                'label'     => esc_html__( 'Overly Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hover-content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'hover_icon_heading',
            [
                'label'     => esc_html__( 'Hover icon', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'hover_icon_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hover-icon' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'hover_icon_size',
            [
                'label'     => esc_html__( 'Size', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hover-icon' => 'font-size: {{SIZE}}{{UNIT}}',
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

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typo',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .gallery-title',
            ]
        );

		$this->add_responsive_control(
            'title_gap',
            [
                'label'     => esc_html__( 'Gap', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-title' => 'margin-top: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->end_controls_section();

        $this->register_arrows_options( ['layout_condition' => true] );
        $this->register_dots_options( ['layout_condition' => true] );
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

        if ( empty( $settings['gallery_items'] ) ) {
            return;
        }

        $this->add_render_attribute( 'wrapper', 'class', 'limestone-image-gallery' );

        if ( 'carousel' == $settings['layout'] ) {
            $this->add_render_attribute( 'wrapper', 'class', 'limestone-carousel-wrapper' );
        }

        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
            <?php if ( 'grid' == $settings['layout'] ):
            foreach ( $settings['gallery_items'] as $index => $item ) {
                $this->render_single_item( $item );
            } elseif ( 'carousel' == $settings['layout'] ): ?>
			<div class="limestone-carousel-active">
				<?php foreach ( $settings['gallery_items'] as $index => $item ): ?>
				<div class="limestone-carousel-item">
					<?php $this->render_single_item( $item ); ?>
				</div>
				<?php endforeach;?>
			</div>
			<?php $this->render_carousel_navigation();?>
			<?php endif;?>
        </div>
        <?php
	}

    /**
     * Render SIng
     */
    protected function render_single_item( $item ) {
        $settings = $this->get_settings_for_display();

		?>
		<div class="gallery-image">
            <?php
				$image      = wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size'] );
				$main_image = wp_get_attachment_image_url( $item['image']['id'], 'full' );

				if ( ! $main_image ) {
					$main_image = $item['image']['url'];
				}
				if ( ! $image ) {
					$image = $item['image']['url'];
				}

				if ( 'yes' === $settings['show_popup'] ) : ?>
				<a href="<?php echo esc_url( $main_image ) ?>" class="gallery-image-link">
					<img src="<?php echo esc_url( $image ) ?>" alt="<?php echo esc_attr( $item['title'] ) ?>">

					<div class="hover-content">
						<?php if ( $settings['popup_icon']['value'] ) : ?>
						<div class="hover-icon">
							<?php Icons_Manager::render_icon( $settings['popup_icon'] ); ?>
						</div>
						<?php endif;
						if ( ! empty( $item['title'] && 'yes' === $settings['show_title'] ) ) {
							printf( '<%1$s class="gallery-title">%2$s</%1$s>',
								lt_escape_tags( $settings['title_tag'], 'h5' ),
								lt_kses_basic( $item['title'] )
							);
						}?>
					</div>
				</a>
				<?php else : ?>
				<img src="<?php echo esc_url( $image ) ?>" alt="<?php echo esc_attr( $item['title'] ) ?>">
					<?php if ( ! empty( $item['title'] && 'yes' === $settings['show_title'] ) ) : ?>
					<div class="hover-content">
						<?php printf( '<%1$s class="gallery-title">%2$s</%1$s>',
							lt_escape_tags( $settings['title_tag'], 'h5' ),
							lt_kses_basic( $item['title'] )
						); ?>
					</div>
					<?php endif; ?>
				<?php endif;
			?>
        </div>
		<?php
    }
}