<?php
namespace LimestoneToolkit\ElementorAddon\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use LimestoneToolkit\ElementorAddon\Traits\Carousel_Helper;

defined( 'ABSPATH' ) || exit;

class Team_Members extends Widget_Base {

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
        return 'limestone-team-members';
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
        return esc_html__( 'Team Members', 'limestone-toolkit' );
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
        return 'eicon-person webtend-logo';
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
        return ['limestone', 'toolkit', 'webtend', 'members', 'team', 'slider', 'carousel'];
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
            'section_content_member',
            [
                'label' => esc_html__( 'Team Members', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => esc_html__( 'Layout', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid'     => esc_html__( 'Grid', 'limestone-toolkit' ),
                    'carousel' => esc_html__( 'Carousel', 'limestone-toolkit' ),
                ],
            ]
        );

        $this->add_control(
            'design',
            [
                'label'   => esc_html__( 'Design', 'limestone-toolkit' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'design-one',
                'options' => [
                    'design-one' => esc_html__( 'Design One', 'limestone-toolkit' ),
                    'design-two' => esc_html__( 'Design Two', 'limestone-toolkit' ),
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->start_controls_tabs( 'tab_member' );

        $repeater->start_controls_tab(
            'member_info_tab',
            [
                'label' => esc_html__( 'Information', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'photo',
            [
                'label'       => __( 'Photo', 'limestone-toolkit' ),
                'type'        => Controls_Manager::MEDIA,
                'label_block' => true,
                'default'     => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'name',
            [
                'label'       => esc_html__( 'Name', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Patrick V. Schroeder', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Member Name', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'job_title',
            [
                'label'       => esc_html__( 'Job Title', 'limestone-toolkit' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'UI/UX Designer', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Job Title', 'limestone-toolkit' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'member_url',
            [
                'label'       => esc_html__( 'URL', 'limestone-toolkit' ),
                'type'        => Controls_Manager::URL,
                'label_block' => true,
                'default'     => [
                    'url'               => '#',
                    'is_external'       => false,
                    'nofollow'          => false,
                    'custom_attributes' => '',
                ],
                'placeholder' => esc_html__( 'Type Member Details URL', 'limestone-toolkit' ),
            ]
        );

        $repeater->end_controls_tab();

        $repeater->start_controls_tab(
            'member_social_tab',
            [
                'label' => __( 'Social Links', 'limestone-toolkit' ),
            ]
        );

        $repeater->add_control(
            'show_social_links',
            [
                'label'        => esc_html__( 'Show Links', 'limestone-toolkit' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'limestone-toolkit' ),
                'label_off'    => esc_html__( 'Hide', 'limestone-toolkit' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $repeater->add_control(
            'facebook', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Facebook', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your Facebook address', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'twitter', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Twitter', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your Twitter address', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'linkedin', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'LinkedIn', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your LinkedIn address', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'instagram', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Instagram', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your Instagram address', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'website', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Website', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your profile link', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'email', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Email', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your Email address', 'limestone-toolkit' ),
                'input_type'  => 'email',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'github', [
                'label_block' => false,
                'type'        => Controls_Manager::TEXT,
                'label'       => esc_html__( 'Github', 'limestone-toolkit' ),
                'placeholder' => esc_html__( 'Add your Github address', 'limestone-toolkit' ),
                'input_type'  => 'url',
                'condition'   => [
                    'show_social_links' => 'yes',
                ],
            ]
        );

        $repeater->end_controls_tab();

        $repeater->end_controls_tabs();

        $this->add_control(
            'team_members',
            [
                'label'       => esc_html__( 'Members', 'limestone-toolkit' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'name'      => esc_html__( 'Donald M. Jackson', 'limestone-toolkit' ),
                        'job_title' => esc_html__( 'CEO & Founder', 'limestone-toolkit' ),
                        'facebook'  => '#',
                        'twitter'   => '#',
                        'instagram' => '#',
                        'linkedin'  => '#',
                        'photo'     => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name'      => esc_html__( 'Patrick V. Schroeder', 'limestone-toolkit' ),
                        'job_title' => esc_html__( 'Business Consultant', 'limestone-toolkit' ),
                        'facebook'  => '#',
                        'twitter'   => '#',
                        'instagram' => '#',
                        'linkedin'  => '#',
                        'photo'     => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name'      => esc_html__( 'James V. Decastro', 'limestone-toolkit' ),
                        'job_title' => esc_html__( 'Web Designer', 'limestone-toolkit' ),
                        'facebook'  => '#',
                        'twitter'   => '#',
                        'instagram' => '#',
                        'linkedin'  => '#',
                        'photo'     => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name'      => esc_html__( 'Michael A. Braun', 'limestone-toolkit' ),
                        'job_title' => esc_html__( 'Apps Designer', 'limestone-toolkit' ),
                        'facebook'  => '#',
                        'twitter'   => '#',
                        'instagram' => '#',
                        'linkedin'  => '#',
                        'photo'     => [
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
                'default'   => 'medium_large',
                'separator' => 'before',
            ]
        );

		$this->add_responsive_control(
            'text_align',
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
                'toggle'    => true,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'column',
            [
                'label'                => esc_html__( 'Grid Column', 'limestone-toolkit' ),
                'type'                 => Controls_Manager::SELECT,
                'options'              => [
                    ''  => esc_html__( 'Default', 'limestone-toolkit' ),
                    '1' => esc_html__( '1 column', 'limestone-toolkit' ),
                    '2' => esc_html__( '2 column', 'limestone-toolkit' ),
                    '3' => esc_html__( '3 column', 'limestone-toolkit' ),
                    '4' => esc_html__( '4 column', 'limestone-toolkit' ),
                    '5' => esc_html__( '5 column', 'limestone-toolkit' ),
                    '6' => esc_html__( '6 column', 'limestone-toolkit' ),
                ],
                'default'              => '',
                'tablet_extra_default' => '',
                'tablet_default'       => '',
                'mobile_default'       => '',
                'condition'            => [
                    'layout' => 'grid',
                ],
                'selectors'            => [
                    '{{WRAPPER}} .limestone-team-members' => 'grid-template-columns: repeat( {{VALUE}}, 1fr );',
                ],
            ]
        );

        $this->end_controls_section();

        $default_view = [
            'per_view_desk'   => 4,
            'per_view_tab'    => 2,
            'per_view_mobile' => 1,
        ];

        $this->register_carousel_options( ['layout_condition' => true, 'per_view_default' => $default_view] );

        $this->start_controls_section(
            'team_item_style',
            [
                'label' => esc_html__( 'Member Box', 'limestone-toolkit' ),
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
                    '{{WRAPPER}} .limestone-team-members' => 'grid-column-gap: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .limestone-team-members' => 'grid-row-gap: {{SIZE}}{{UNIT}};',
                ],
                'condition'  => [
                    'layout' => 'grid',
                ],
            ]
        );

        $this->add_responsive_control(
            'team_item_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-team-member' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'team_item_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-team-member' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'team_border',
                'label'    => esc_html__( 'label', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .limestone-team-member.design-one, {{WRAPPER}} .limestone-team-member::after',
            ]
        );

        $this->add_responsive_control(
            'team_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .limestone-team-member.design-one, {{WRAPPER}} .limestone-team-member::after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'team_member_tabs' );

        $this->start_controls_tab(
            'team_normal_tabs',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'team_normal_bg',
            [
                'label'     => esc_html__( 'Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member.design-one, {{WRAPPER}} .limestone-team-member::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'team_normal_shadow',
                'selector' => '{{WRAPPER}} .limestone-team-member.design-one, {{WRAPPER}} .limestone-team-member::after',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'team_hover_tabs',
            [
                'label' => esc_html__( 'Hover', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'team_hover_bg',
            [
                'label'     => esc_html__( 'Background', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member.design-one:hover, {{WRAPPER}} .limestone-team-member:hover::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'team_hover_border_color',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member.design-one:hover, {{WRAPPER}} .limestone-team-member:hover::after' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'team_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-team-member.design-one:hover, {{WRAPPER}} .limestone-team-member:hover::after',
            ]
        );

        $this->add_responsive_control(
            'team_content_padding',
            [
                'label'      => esc_html__( 'Content Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'separator'  => 'before',
                'selectors'  => [
                    '{{WRAPPER}} .member-info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'thumbnail_style',
            [
                'label' => esc_html__( 'Thumbnail', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'member_thumb_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .member-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumbnail_width',
            [
                'label'      => esc_html__( 'Width', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', '%', 'custom'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 500,
                        'step' => 1,
                    ],
					'%' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .member-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumbnail_height',
            [
                'label'      => esc_html__( 'Height', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', 'custom'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 500,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .member-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'thumbnail_border',
                'selector' => '{{WRAPPER}} .member-image img',
            ]
        );

        $this->add_responsive_control(
            'thumbnail_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .member-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'thumbnail_shadow',
                'selector' => '{{WRAPPER}} .member-image img',
            ]
        );

		$this->add_control(
			'thumbnail_overly_color',
			[
				'label'     => esc_html__( 'Overly Color', 'limestone-toolkit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .member-image::after' => 'background-color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'content_area',
            [
                'label' => esc_html__( 'Content Area', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'      => esc_html__( 'Margin', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .member-info' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .member-info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__( 'Border', 'limestone-toolkit' ),
                'selector' => '{{WRAPPER}} .member-info',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .member-info' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'content_area_tabs' );

        $this->start_controls_tab(
            'content_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_normal_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .member-info' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_normal_shadow',
                'selector' => '{{WRAPPER}} .member-info',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'content_hover_tab',
            [
                'label' => esc_html__( 'Normal', 'limestone-toolkit' ),
            ]
        );

        $this->add_control(
            'content_hover_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member:hover .member-info' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'content_hover_border',
            [
                'label'     => esc_html__( 'Border Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member:hover .member-info' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'content_hover_shadow',
                'selector' => '{{WRAPPER}} .limestone-team-member:hover .member-info',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'color_typography',
            [
                'label' => esc_html__( 'Color & Typography', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'name_heading',
            [
                'label' => esc_html__( 'Name', 'limestone-toolkit' ),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .member-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'name_hover_color',
            [
                'label'     => esc_html__( 'Color(Hover)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member:hover .member-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .member-name',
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
                    '{{WRAPPER}} .member-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__( 'Color(Hover)', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .limestone-team-member:hover .member-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .member-title',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'social_typography',
            [
                'label' => esc_html__( 'Social Icons', 'limestone-toolkit' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

		$this->add_control(
			'social_links_position',
			[
				'label'       => esc_html__( 'Icons Positions', 'limestone-toolkit' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'links-from-bottom'        => esc_html__( 'From Bottom', 'limestone-toolkit' ),
					'links-from-left'          => esc_html__( 'From Left', 'limestone-toolkit' ),
					'links-from-top'           => esc_html__( 'From Top', 'limestone-toolkit' ),
					'links-from-right'         => esc_html__( 'From Right', 'limestone-toolkit' ),
					'links-from-bottom-center' => esc_html__( 'From Bottom Center', 'limestone-toolkit' ),
				],
				'default'     => 'links-from-bottom',
			]
		);

        $this->add_responsive_control(
            'social_links_padding',
            [
                'label'      => esc_html__( 'Padding', 'limestone-toolkit' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .social-links' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_font_size',
            [
                'label'      => esc_html__( 'Icon Size', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .social-links a' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_space_between',
            [
                'label'      => esc_html__( 'Space Between', 'limestone-toolkit' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .social-links' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__( 'Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-links a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_area_bg',
            [
                'label'     => esc_html__( 'Background Color', 'limestone-toolkit' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-links' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->register_arrows_options( ['layout_condition' => true] );

        $this->register_dots_options( ['layout_condition' => true] );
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
    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['team_members'] ) ) {
            return;
        }

        $this->add_render_attribute( 'wrapper', 'class', 'limestone-team-members' );

        if( 'carousel' == $settings['layout'] ) {
            $this->add_render_attribute( 'wrapper', 'class', 'limestone-carousel-wrapper' );
        }

        ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php if( 'grid' == $settings['layout'] ) :
				foreach ( $settings['team_members'] as $index => $member ) {
                    $this->render_single_member( $index, $member, $settings['design'] );
                }
			elseif( 'carousel' == $settings['layout'] ) : ?>
			<div class="limestone-carousel-active">
				<?php foreach ( $settings['team_members'] as $index => $member ) : ?>
				<div class="limestone-carousel-item">
					<?php $this->render_single_member( $index, $member, $settings['design'] ); ?>
				</div>
				<?php endforeach; ?>
			</div>
			<?php $this->render_carousel_navigation(); ?>
			<?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render Team member
     *
     * @param int $index
     * @param array $member
     * @param string $design
	 *
     * @return void
     */
    protected function render_single_member( $index, $member, $design ) {
        $settings = $this->get_settings_for_display();

        if ( empty( $member['photo']['id'] && ! empty( $member['photo']['url'] ) ) ) {
            $image_url = $member['photo']['url'];
        } else {
            $image_url = Group_Control_Image_Size::get_attachment_image_src( $member['photo']['id'], 'thumbnail', $settings );
        }

        $name_key = $this->get_repeater_setting_key( 'name', 'team_members', $index );
        $this->add_render_attribute( $name_key, 'class', 'member-name' );

        $job_title_key = $this->get_repeater_setting_key( 'job_title', 'team_members', $index );
        $this->add_render_attribute( $job_title_key, 'class', 'member-title' );
        $this->add_inline_editing_attributes( $job_title_key, 'none' );

        $bio_key = $this->get_repeater_setting_key( 'bio', 'team_members', $index );
        $this->add_render_attribute( $bio_key, 'class', 'member-bio' );
        $this->add_inline_editing_attributes( $bio_key, 'basic' );

		$url_key = $this->get_repeater_setting_key( 'member_url', 'team_members', $index );
		$this->add_link_attributes( $url_key, $member['member_url'] );

        ?>
        <div class="limestone-team-member <?php echo esc_attr( $design ) ?>">
            <?php if ( $image_url ) : ?>
            <div class="member-image">
                <img src="<?php echo esc_url( $image_url ) ?>" alt="<?php echo esc_html( $member['name'] ) ?>">

				<?php if ( 'yes' === $member['show_social_links'] ) : ?>
                <div class="social-links <?php echo esc_attr( $settings['social_links_position'] ) ?>">
                    <?php
                        if ( !empty( $member['facebook'] ) ) {
                            printf('<a href="%1$s"><i class="fab fa-facebook-f"></i></a>',
                                esc_url( $member['facebook'] ),
                            );
                        }
                        if ( !empty( $member['twitter'] ) ) {
                            printf('<a href="%1$s"><i class="fab fa-twitter"></i></a>',
                                esc_url( $member['twitter'] ),
                            );
                        }
                        if ( !empty( $member['linkedin'] ) ) {
                            printf('<a href="%1$s"><i class="fab fa-linkedin-in"></i></a>',
                                esc_url( $member['linkedin'] ),
                            );
                        }
                        if ( !empty( $member['instagram'] ) ) {
                            printf('<a href="%1$s"><i class="fab fa-instagram"></i></a>',
                                esc_url( $member['instagram'] ),
                            );
                        }
                        if ( !empty( $member['website'] ) ) {
                            printf('<a href="%1$s"><i class="fas fa-globe"></i></a>',
                                esc_url( $member['website'] ),
                            );
                        }
                        if ( !empty( $member['email'] ) ) {
                            printf('<a href="%1$s"><i class="fas fa-envelope"></i></a>',
                                esc_url( $member['email'] ),
                            );
                        }
                        if ( !empty( $member['github'] ) ) {
                            printf('<a href="%1$s"><i class="fab fa-github"></i></a>',
                                esc_url( $member['github'] ),
                            );
                        }
                    ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="member-info">
				<?php
					if ( ! empty( $member['name'] ) ) {
						if ( ! empty( $member['member_url']['url'] ) ) {
							printf('<h4 class="member-name"><a %1$s>%2$s</a></h4>',
								$this->get_render_attribute_string( $url_key ),
								lt_kses_basic( $member['name'] )
							);
						} else {
					        $this->add_inline_editing_attributes( $name_key, 'none' );

							printf('<h4 %1$s>%2$s</h4>',
								$this->get_render_attribute_string( $name_key ),
								lt_kses_basic( $member['name'] )
							);
						}
					}

					if ( $member['job_title'] ) {
						printf( '<p %1$s>%2$s</p>',
							$this->get_render_attribute_string( $job_title_key ),
							lt_kses_basic( $member['job_title'] )
						);
					}
				?>
			</div>
        </div>
        <?php
    }
}