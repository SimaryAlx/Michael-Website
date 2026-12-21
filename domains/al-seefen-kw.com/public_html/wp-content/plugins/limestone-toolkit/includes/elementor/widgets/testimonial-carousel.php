<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;

defined( 'ABSPATH' ) || exit;

class Testimonial_Carousel extends Widget_Base {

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
        return 'limestone-testimonial-carousel';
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
        return esc_html__( 'Testimonial Carousel', 'limestone-toolkit' );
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
        return 'eicon-testimonial-carousel webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'carousel', 'testimonial', 'feedback', 'slider'];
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
                'label' => esc_html__( 'Testimonial', 'limestone-toolkit' ),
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
                    'design-four' => esc_html__( 'Design Four', 'limestone-toolkit' ),
                ],
                'default'     => 'design-one',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'rating',
            [
                'label' => esc_html__( 'Rating', 'limestone-toolkit' ),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 0,
                'max'   => 10,
                'step'  => 0.1,
            ]
        );

        $repeater->add_control(
            'tagline',
            [
                'label'       => esc_html__( 'Tagline', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter Tagline', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => esc_html__( 'Content', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 7,
                'placeholder' => esc_html__( 'Enter content', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label'     => esc_html__( 'Image', 'limestone-toolkit' ),
                'type'      => Controls_Manager::MEDIA,
                'separator' => 'before',
                'default'   => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'name',
            [
                'label'       => esc_html__( 'Name', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => false,
                'placeholder' => esc_html__( 'Enter Name', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'label_block' => false,
                'placeholder' => esc_html__( 'Enter Title', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label'       => esc_html__( 'Testimonials', 'limestone-toolkit' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'rating'      => '5',
                        'tagline'     => esc_html__( 'Quality Services', 'limestone-toolkit' ),
                        'description' => esc_html__( 'I have been using Limestone for the past few months, and I am blown away by its performance. It has completely transformed the way I work.', 'limestone-toolkit' ),
                        'name'        => esc_html__( 'Joe V. Rodriguez', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'CEO & Founder', 'limestone-toolkit' ),
                        'image'       => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'rating'      => '4.5',
                        'tagline'     => esc_html__( 'Quality Services', 'limestone-toolkit' ),
                        'description' => esc_html__( 'I have been using Limestone for the past few months, and I am blown away by its performance. It has completely transformed the way I work.', 'limestone-toolkit' ),
                        'name'        => esc_html__( 'James N. Johnson', 'limestone-toolkit' ),
                        'title'       => esc_html__( 'CEO & Founder', 'limestone-toolkit' ),
                        'image'       => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                ],
                'title_field' => '{{{ name }}}',
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'thumbnail',
                'default'   => 'full',
                'exclude'   => ['custom'],
                'separator' => 'none',
            ]
        );

        $this->end_controls_section();

        $this->register_carousel_options();

        $this->start_controls_section(
            'section_testimonial_area',
            [
                'label' => esc_html__( 'Testimonial Area', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'area_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-testimonial-carousel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'area_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-testimonial-carousel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'area_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-testimonial-carousel',
            ]
        );

        $this->add_responsive_control(
            'area_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-testimonial-carousel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'area_background',
                'label'    => esc_html__( 'Background', 'limestone-toolkit' ),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .limestone-testimonial-carousel',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'area_shadow',
                'selector' => '{{WRAPPER}} .limestone-testimonial-carousel',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_item_styling',
            [
                'label' => esc_html__( 'Testimonial Item', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_responsive_control(
            'item_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'item_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .testimonial-item',
            ]
        );

        $this->add_responsive_control(
            'item_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'item_bg_color',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .testimonial-item' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'testimonial_header',
            [
                'label'     => esc_html__( 'Header Area', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'header_area_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'header_area_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-header' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'header_area_bg',
            [
                'label'     => esc_html__( 'Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .testimonial-header, {{WRAPPER}} .testimonial-item::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'testimonial_content',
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
                    '{{WRAPPER}} .testimonial-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

		$this->add_responsive_control(
            'content_area_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .testimonial-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'content_area_bg',
            [
                'label'     => esc_html__( 'Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .testimonial-content' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_area_shadow',
                'selector' => '{{WRAPPER}} .testimonial-content',
            ]
        );

		$this->add_responsive_control(
            'description_margin',
            [
                'label'      => esc_html__( 'Description Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
				'separator'  => 'before',
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .reviewer-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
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
                    '{{WRAPPER}} .reviewer-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range'      => [
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                    'vh' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .reviewer-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_img_fit',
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
                    '{{WRAPPER}} .reviewer-image img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'image_img_position',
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
                    '{{WRAPPER}} .reviewer-image img' => 'object-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .reviewer-image img',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .reviewer-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'color_typo_section',
            [
                'label' => esc_html__( 'Color & Typography', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'desc_heading',
            [
                'label' => esc_html__( 'Description', 'limestone-toolkit' ),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .description' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typo',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .description',
            ]
        );

        $this->add_control(
            'name_heading',
            [
                'label'     => esc_html__( 'Name', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .reviewer-name' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'name_typo',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .reviewer-name',
            ]
        );

		$this->add_control(
			'line_color',
			[
				'label'     => esc_html__( 'Line Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .reviewer-name::before' => 'background-color: {{VALUE}}',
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
                    '{{WRAPPER}} .reviewer-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typo',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .reviewer-title',
            ]
        );

        $this->add_control(
            'tagline_heading',
            [
                'label'     => esc_html__( 'Tagline', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'tagline_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tagline' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tagline_typo',
                'label'    => esc_html__( 'Typography', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .tagline',
            ]
        );

        $this->add_control(
            'star_heading',
            [
                'label'     => esc_html__( 'Star', 'limestone-toolkit' ),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'star_size',
            [
                'label'     => esc_html__( 'Size', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .star-rating i' => 'font-size: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'star_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .star-rating i' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'start_active_color',
            [
                'label'     => esc_html__( 'Active Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .star-rating i::before' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        $this->register_arrows_options();

        $this->register_dots_options();

    }

    /**
     * Print the actual stars and calculate their filling.
     *
     * Rating type is float to allow stars-count to be a fraction.
     * Floored-rating type is int, to represent the rounded-down stars count.
     * In the `for` loop, the index type is float to allow comparing with the rating value.
     *
     * @since 2.3.0
     * @access protected
     */
    protected function render_stars( $rating ) {
        $rating         = (float) $rating;
        $floored_rating = floor( $rating );
        $icon           = '&#xE934;';

        $stars_html = '';

        for ( $stars = 1.0; $stars <= 5; $stars++ ) {
            if ( $stars <= $floored_rating ) {
                $stars_html .= '<i class="star-full">' . $icon . '</i>';
            } elseif ( $floored_rating + 1 === $stars && $rating !== $floored_rating ) {
                $stars_html .= '<i class="star-' . ( $rating - $floored_rating ) * 10 . '">' . $icon . '</i>';
            } else {
                $stars_html .= '<i class="star-empty">' . $icon . '</i>';
            }
        }

        return $stars_html;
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

		if ( empty( $settings['testimonials'] ) ) {
			return;
		}

		$this->add_render_attribute( 'wrapper', [
            'class' => 'limestone-testimonial-carousel limestone-carousel-wrapper ' . $settings['design'],
        ] );

        $this->add_render_attribute( 'item', [
            'class' => 'testimonial-item',
        ] );

		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
			<div class="limestone-carousel-active">
				<?php foreach ( $settings['testimonials'] as $index => $item ) : ?>
				<div class="limestone-carousel-item">
					<div <?php echo $this->get_render_attribute_string( 'item' ); ?>>
						<div class="testimonial-header">
							<?php if ( $item['image']['url'] || $item['image']['id'] ) :
								$image = wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size'] );

								if ( ! $image ) {
									$image = $item['image']['url'];
								}
							?>
							<div class="reviewer-image">
								<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
							</div>
							<?php endif; ?>
							<div class="tagline-rating">
								<?php
									if( $item['tagline'] ) {
										$tagline_key = $this->get_repeater_setting_key( 'tagline', 'testimonials', $index );
										$this->add_inline_editing_attributes( $tagline_key, 'none' );
										$this->add_render_attribute( $tagline_key, 'class', 'tagline' );

										printf( '<h5 %1$s>%2$s</h5>',
											$this->get_render_attribute_string( $tagline_key ),
											esc_html( $item['tagline'] )
										);
									}

									if ( $item['rating'] ) {
										printf( '<div class="star-rating">%1$s</div>',
											$this->render_stars( $item['rating'] )
										);
									}
								?>
							</div>
						</div>
						<div class="testimonial-content">
							<?php
								if( $item['description'] ) {
									$desc_key = $this->get_repeater_setting_key( 'description', 'testimonials', $index );
									$this->add_inline_editing_attributes( $desc_key, 'basic' );
									$this->add_render_attribute( $desc_key, 'class', 'description' );

									printf( '<p %1$s>%2$s</p>',
										$this->get_render_attribute_string( $desc_key ),
										lt_kses_basic( $item['description'] )
									);
								}
							?>
							<div class="reviewer-info">
								<?php
									if( $item['name'] ) {
										$name_key = $this->get_repeater_setting_key( 'name', 'testimonials', $index );
										$this->add_inline_editing_attributes( $name_key, 'none' );
										$this->add_render_attribute( $name_key, 'class', 'reviewer-name' );

										printf( '<h5 %1$s>%2$s</h5>',
											$this->get_render_attribute_string( $name_key ),
											esc_html( $item['name'] )
										);
									}
									if( $item['title'] ) {
										$title = $this->get_repeater_setting_key( 'title', 'testimonials', $index );
										$this->add_inline_editing_attributes( $title, 'none' );
										$this->add_render_attribute( $title, 'class', 'reviewer-title' );

										printf( '<span %1$s>%2$s</span>',
											$this->get_render_attribute_string( $title ),
											esc_html( $item['title'] )
										);
									}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<?php $this->render_carousel_navigation(); ?>
		</div>
		<?php
	}
}