<?php
namespace LimestoneToolkit\ElementorAddon\Helper;

if (  ! defined( 'ABSPATH' ) ) {
    exit( 'No direct script access allowed' );
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use LimestoneTheme\Classes\Limestone_Helper;

class Limestone_Extenders {
    protected static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize() {
        // Section Option
        add_action( 'elementor/element/section/section_layout/before_section_end', [$this, 'register_controls_section'], 10, 1 );

        // Sticky Options
        add_action( 'elementor/element/section/section_advanced/after_section_end', [$this, 'register_controls_sticky'], 10, 1 );
        add_action( 'elementor/element/container/section_layout/after_section_end', [$this, 'register_controls_sticky'], 10, 1 );
        add_action( 'elementor/frontend/section/before_render', [$this, 'sticky_before_render'], 10, 1 );
        add_action( 'elementor/frontend/container/before_render', [$this, 'sticky_before_render'], 10, 1 );

        // Column Options
        add_action( 'elementor/element/column/layout/before_section_end', [$this, 'register_controls_column'], 10, 1 );

        // Global Color
        add_action( 'rest_request_after_callbacks', [$this, 'elementor_add_theme_colors'], 999, 3 );
        add_filter( 'rest_request_after_callbacks', [$this, 'display_global_colors_front_end'], 999, 3 );
    }

    /**
     * Column Alignment
     *
     * @return void
     */
    public function register_controls_section( $section ) {
        $section->add_responsive_control(
            'column_align', [
                'label'     => esc_html__( 'Horizontal Align', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'separator' => 'before',
                'options'   => [
                    'flex-start' => esc_html__( 'Left', 'limestone-toolkit' ),
                    'center'     => esc_html__( 'Center', 'limestone-toolkit' ),
                    'flex-end'   => esc_html__( 'End', 'limestone-toolkit' ),
                ],
                'default'   => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .elementor-container' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $section->add_responsive_control(
            'overflow_x', [
                'label'     => esc_html__( 'Overflow X', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''        => esc_html__( 'Default', 'limestone-toolkit' ),
                    'visible' => esc_html__( 'Visible', 'limestone-toolkit' ),
                    'hidden'  => esc_html__( 'Hidden', 'limestone-toolkit' ),
                    'scroll'  => esc_html__( 'Scroll', 'limestone-toolkit' ),
                    'auto'    => esc_html__( 'Auto', 'limestone-toolkit' ),
                ],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}' => 'overflow-x: {{VALUE}};',
                ],
            ]
        );

        $section->add_responsive_control(
            'overflow_y', [
                'label'     => esc_html__( 'Overflow Y', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''        => esc_html__( 'Default', 'limestone-toolkit' ),
                    'visible' => esc_html__( 'Visible', 'limestone-toolkit' ),
                    'hidden'  => esc_html__( 'Hidden', 'limestone-toolkit' ),
                    'scroll'  => esc_html__( 'Scroll', 'limestone-toolkit' ),
                    'auto'    => esc_html__( 'Auto', 'limestone-toolkit' ),
                ],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}}' => 'overflow-y: {{VALUE}};',
                ],
            ]
        );
    }

    /**
     * Sticky Section
     *
     * @return void
     */
    public function register_controls_sticky( $section ) {

        $section->start_controls_section(
            'section_sticky_controls',
            [
                'label' => esc_html__( 'Limestone Sticky', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_ADVANCED,
            ]
        );

        $section->add_control(
            'section_sticky_on',
            [
                'label'        => esc_html__( 'Enable Sticky', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'description'  => esc_html__( 'Make the section stick to the top when scrolling. This settings will not work in inner section or inner container', 'limestone-toolkit' ),
            ]
        );

        $section->add_responsive_control(
            'section_sticky_offset',
            [
                'label'     => esc_html__( 'Offset', 'limestone-toolkit' ),
                'type'      => Controls_Manager::SLIDER,
                'condition' => [
                    'section_sticky_on' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}}.limestone-sticky.limestone-sticky-active' => 'top: {{SIZE}}px;',
                ],
            ]
        );

        $section->add_control(
            'section_sticky_active_bg',
            [
                'label'     => esc_html__( 'Active Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.limestone-sticky.limestone-sticky-active' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'section_sticky_on' => 'yes',
                ],
            ]
        );

        $section->add_responsive_control(
            'section_sticky_active_padding',
            [
                'label'      => esc_html__( 'Active Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}}.limestone-sticky.limestone-sticky-active' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'  => [
                    'section_sticky_on' => 'yes',
                ],
            ]
        );

        $section->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'label'     => esc_html__( 'Active Box Shadow', 'limestone-toolkit' ),
                'name'      => 'section_sticky_active_shadow',
                'selector'  => '{{WRAPPER}}.limestone-sticky.limestone-sticky-active',
                'condition' => [
                    'section_sticky_on' => 'yes',
                ],
            ]
        );

        $section->end_controls_section();
    }

    /**
     * Sticky Before Render
     *
     * @param $section
     * @return void
     */
    public function sticky_before_render( $section ) {
        $settings = $section->get_settings_for_display();

        if (  ! empty( $settings['section_sticky_on'] ) == 'yes' ) {
            $section->add_render_attribute( '_wrapper', 'class', 'limestone-sticky' );
        }
    }

    /**
     * Column Order Option
     *
     * @return void
     */
    public function register_controls_column( $column ) {
        $column->add_responsive_control(
            'limestone_column_order',
            [
                'label'          => __( 'Column Order', 'limestone-toolkit' ),
                'type'           => Controls_Manager::NUMBER,
                'style_transfer' => true,
                'separator'      => 'before',
                'selectors'      => [
                    '{{WRAPPER}}.elementor-column' => '-webkit-box-ordinal-group: calc({{VALUE}} + 1 ); -ms-flex-order:{{VALUE}}; order: {{VALUE}};',
                ],
                'description'    => sprintf(
                    __( 'Column ordering is a great addition for responsive design. You can learn more about CSS order property from %sMDN%s.', 'limestone-toolkit' ),
                    '<a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Flexible_Box_Layout/Ordering_Flex_Items#The_order_property" target="_blank">',
                    '</a>'
                ),
            ]
        );
    }

    /**
     * Display theme global colors to Elementor Global colors
     *
     * @since 3.7.0
     * @param object          $response rest request response.
     * @param array           $handler Route handler used for the request.
     * @param WP_REST_Request $request Request used to generate the response.
     * @return object
     */
    public function elementor_add_theme_colors( $response, $handler, $request ) {
        $route = $request->get_route();

        if ( '/elementor/v1/globals' != $route ) {
            return $response;
        }

        $data = $response->get_data();

        $theme_colors = Limestone_Helper::get_global_colors();

        foreach ( $theme_colors as $key => $color ) {
            $data['colors'][$key] = [
                'id'    => $key,
                'title' => $color['title'],
                'value' => $color['value'],
            ];
        }

        $response->set_data( $data );

        return $response;
    }

    /**
     * Display global colors on Elementor front end Page.
     *
     * @since 3.7.0
     * @param object          $response rest request response.
     * @param array           $handler Route handler used for the request.
     * @param WP_REST_Request $request Request used to generate the response.
     * @return object
     */
    public function display_global_colors_front_end( $response, $handler, $request ) {

        $route = $request->get_route();

        if ( 0 !== strpos( $route, '/elementor/v1/globals' ) ) {
            return $response;
        }

        $theme_colors = Limestone_Helper::get_global_colors();

        $rest_id = substr( $route, strrpos( $route, '/' ) + 1 );

        if (  ! in_array( $rest_id, array_keys( $theme_colors ), true ) ) {
            return $response;
        }

        $response = rest_ensure_response(
            [
                'id'    => esc_attr( $rest_id ),
                'title' => $theme_colors[$rest_id]['title'],
                'value' => $theme_colors[$rest_id]['value'],
            ]
        );

        return $response;
    }
}

Limestone_Extenders::instance()->initialize();
