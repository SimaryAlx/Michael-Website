<?php
namespace LimestoneToolkit\Helper;

use CSF;

defined( 'ABSPATH' ) || exit;

/**
 * Limestone Toolkit Helper
 */
class Limestone_Metaboxes {
    protected static $instance = null;

    private $post_prefix      = 'limestone_post_meta';
    private $page_prefix      = 'limestone_page_meta';
    private $user_prefix      = 'limestone_user_meta';
    private $portfolio_prefix = 'limestone_portfolio_meta';
    private $product_prefix   = 'limestone_product_meta';

    private $template_builder_url;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize() {
        if (  ! class_exists( 'CSF' ) ) {
            return;
        }

        $this->template_builder_url = admin_url( 'edit.php?post_type=limestone_template' );

        $this->post_metaboxes();
        $this->page_metaboxes();
        $this->portfolio_metaboxes();
        $this->user_metaboxes();
		$this->product_metaboxes();
    }

    /**
     * Post Meta
     *
     * @return void
     */
    public function post_metaboxes() {
        CSF::createMetabox( $this->post_prefix, [
            'title'        => esc_html__( 'Limestone Post Options', 'limestone-toolkit' ),
            'post_type'    => 'post',
            'show_restore' => true,
        ] );

        // Page Layout
        CSF::createSection( $this->post_prefix, [
            'title'  => esc_html__( 'Layout', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Post Layout', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'post_details_layout',
                    'type'     => 'select',
                    'title'    => esc_html__( 'Layout', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Set the post layout.', 'limestone-toolkit' ),
                    'options'  => [
                        'default'    => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'full-width' => esc_html__( 'Full Width', 'limestone-toolkit' ),
                        'boxed'      => esc_html__( 'Boxed', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'       => 'blog_details_sidebar',
                    'type'     => 'select',
                    'title'    => esc_html__( 'Sidebar', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Select Blog Archive Sidebar. Left sidebar or right sidebar or No sidebar', 'limestone-toolkit' ),
                    'options'  => [
                        'default'       => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'left-sidebar'  => esc_html( 'Left Sidebar', 'limestone-toolkit' ),
                        'right-sidebar' => esc_html( 'Right Sidebar', 'limestone-toolkit' ),
                        'no-sidebar'    => esc_html( 'No Sidebar', 'limestone-toolkit' ),
                    ],
                    'default'  => 'right-sidebar',
                ],
                [
                    'id'         => 'content_spacing',
                    'type'       => 'spacing',
                    'title'      => esc_html__( 'Content Spacing', 'limestone-toolkit' ),
                    'show_units' => false,
                    'left'       => false,
                    'right'      => false,
                    'desc'       => esc_html__( 'Default top: 125px, bottom: 125px', 'limestone-toolkit' ),
                    'output'     => '.container-gap',
                ],
            ],
        ] );

        // Header
        CSF::createSection( $this->post_prefix, [
            'title'  => esc_html__( 'Header', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post header then disable default header', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'post_default_header',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Header', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default header. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default header. Set your post header form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'post_default_header', '==', 'disabled',
                    ],
                ],
            ],
        ] );

        // Page Title
        CSF::createSection( $this->post_prefix, [
            'title'  => esc_html__( 'Page Title', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Page Title', 'limestone-toolkit' ),
                ],
                [
                    'id'      => 'post_page_title',
                    'type'    => 'button_set',
                    'title'   => esc_html__( 'Page Title', 'limestone-toolkit' ),
                    'options' => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default' => 'default',
                ],
                [
                    'id'         => 'post_title_type',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Title Type', 'limestone-toolkit' ),
                    'options'    => [
                        'default' => esc_html__( 'Default', 'limestone-toolkit' ),
                        'custom'  => esc_html__( 'Custom', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['post_page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'post_custom_title',
                    'type'       => 'text',
                    'title'      => esc_html__( 'Custom Title', 'limestone-toolkit' ),
                    'dependency' => [
                        ['post_page_title', '!=', 'disabled'],
                        ['post_title_type', '==', 'custom'],
                    ],
                ],
                [
                    'id'         => 'customize_page_title_style',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Customize Style', 'limestone-toolkit' ),
                    'options'    => [
                        'yes' => esc_html__( 'Yes', 'limestone-toolkit' ),
                        'no'  => esc_html__( 'No', 'limestone-toolkit' ),
                    ],
                    'default'    => 'no',
                    'dependency' => ['post_page_title', '!=', 'disabled'],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__( 'Page Title Styling', 'limestone-toolkit' ),
                    'dependency' => [
                        ['post_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'page_title_bg',
                    'type'       => 'background',
                    'title'      => esc_html__( 'Background', 'limestone-toolkit' ),
                    'output'     => '.page-title-wrapper',
                    'dependency' => [
                        ['post_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'          => 'post_title_overly_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Overly Color', 'limestone-toolkit' ),
                    'output'      => '.page-title-wrapper::before',
                    'output_mode' => 'background-color',
                    'dependency'  => [
                        ['post_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_title_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .page-title',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['post_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_breadcrumb_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Breadcrumb Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .breadcrumb, .page-title-wrapper .breadcrumb a',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['post_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
            ],
        ] );

        // Footer
        CSF::createSection( $this->post_prefix, [
            'title'  => esc_html__( 'Footer', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post footer then disable default footer', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'post_default_footer',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Footer', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default footer. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default footer. Set your post footer form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'post_default_footer', '==', 'disabled',
                    ],
                ],
            ],
        ] );
    }

    /**
     * Page Meta
     *
     * @return void
     */
    public function page_metaboxes() {
        CSF::createMetabox( $this->page_prefix, [
            'title'        => esc_html__( 'Limestone Page Options', 'limestone-toolkit' ),
            'post_type'    => 'page',
            'show_restore' => true,
        ] );

        // Page Layout
        CSF::createSection( $this->page_prefix, [
            'title'  => esc_html__( 'Layout', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Page Layout', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'site_layout',
                    'type'     => 'select',
                    'title'    => esc_html__( 'Layout', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Set the page layout.', 'limestone-toolkit' ),
                    'options'  => [
                        'default'    => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'full-width' => esc_html__( 'Full Width', 'limestone-toolkit' ),
                        'boxed'      => esc_html__( 'Boxed', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'         => 'content_spacing',
                    'type'       => 'spacing',
                    'title'      => esc_html__( 'Content Spacing', 'limestone-toolkit' ),
                    'show_units' => false,
                    'left'       => false,
                    'right'      => false,
                    'desc'       => esc_html__( 'Default top: 125px, bottom: 125px', 'limestone-toolkit' ),
                    'output'     => '.container-gap',
                ],
				[
                    'id'       => 'page_grid_line',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Grid Line', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Show grid line to website', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'          => 'grid_line_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Line Color', 'limestone-toolkit' ),
                    'output'      => ['.limestone-grid-lines span'],
                    'output_mode' => 'background-color',
                    'dependency'  => ['page_grid_line', '!==', 'disabled'],
                ],
            ],
        ] );

        // Header
        CSF::createSection( $this->page_prefix, [
            'title'  => esc_html__( 'Header', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for page header then disable default header', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'page_default_header',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Header', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable page default header. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default header. Set your page header form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'page_default_header', '==', 'disabled',
                    ],
                ],
            ],
        ] );

        // Page Title
        CSF::createSection( $this->page_prefix, [
            'title'  => esc_html__( 'Page Title', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Page Title', 'limestone-toolkit' ),
                ],
                [
                    'id'      => 'page_title',
                    'type'    => 'button_set',
                    'title'   => esc_html__( 'Page Title', 'limestone-toolkit' ),
                    'options' => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default' => 'default',
                ],
                [
                    'id'         => 'page_title_type',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Title Type', 'limestone-toolkit' ),
                    'options'    => [
                        'default' => esc_html__( 'Default', 'limestone-toolkit' ),
                        'custom'  => esc_html__( 'Custom', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'page_custom_title',
                    'type'       => 'text',
                    'title'      => esc_html__( 'Custom Title', 'limestone-toolkit' ),
                    'dependency' => [
                        ['page_title', '!=', 'disabled'],
                        ['page_title_type', '==', 'custom'],
                    ],
                ],
                [
                    'id'         => 'page_breadcrumb',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Breadcrumb', 'limestone-toolkit' ),
                    'options'    => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'customize_page_title_style',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Customize Style', 'limestone-toolkit' ),
                    'options'    => [
                        'yes' => esc_html__( 'Yes', 'limestone-toolkit' ),
                        'no'  => esc_html__( 'No', 'limestone-toolkit' ),
                    ],
                    'default'    => 'no',
                    'dependency' => ['page_title', '!=', 'disabled'],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__( 'Page Title Styling', 'limestone-toolkit' ),
                    'dependency' => [
                        ['page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'page_title_bg',
                    'type'       => 'background',
                    'title'      => esc_html__( 'Background', 'limestone-toolkit' ),
                    'output'     => '.page-title-wrapper',
                    'dependency' => [
                        ['page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'          => 'page_title_overly_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Overly Color', 'limestone-toolkit' ),
                    'output'      => '.page-title-wrapper::before',
                    'output_mode' => 'background-color',
                    'dependency'  => [
                        ['page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_title_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .page-title',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_breadcrumb_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Breadcrumb Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .breadcrumb, .page-title-wrapper .breadcrumb a',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
            ],
        ] );

        // Footer
        CSF::createSection( $this->page_prefix, [
            'title'  => esc_html__( 'Footer', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for page footer then disable default footer', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'page_default_footer',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Footer', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable page default footer. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default footer. Set your page footer form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'page_default_footer', '==', 'disabled',
                    ],
                ],
            ],
        ] );

        // Back to Top
        CSF::createSection( $this->page_prefix, [
            'title'  => esc_html__( 'Back to Top', 'limestone-toolkit' ),
            'fields' => [
                [
                    'id'       => 'back_to_top_page',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Back to Top', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Add a back to top button on bottom right corner.', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'          => 'back_to_top_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Icon Color', 'limestone-toolkit' ),
                    'subtitle'    => esc_html__( 'Back to Top icon color', 'limestone-toolkit' ),
                    'output'      => '.back-to-top',
                    'output_mode' => 'color',
                    'dependency'  => ['back_to_top_page', '!=', 'disabled'],
                ],
                [
                    'id'          => 'back_to_top_bg',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Background', 'limestone-toolkit' ),
                    'subtitle'    => esc_html__( 'Back to Top icon background color', 'limestone-toolkit' ),
                    'output'      => '.back-to-top',
                    'output_mode' => 'background-color',
                    'dependency'  => ['back_to_top_page', '!=', 'disabled'],
                ],
                [
                    'id'          => 'back_top_hover_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Hover Color', 'limestone-toolkit' ),
                    'subtitle'    => esc_html__( 'Back to Top icon hover color', 'limestone-toolkit' ),
                    'output'      => '.back-to-top:hover',
                    'output_mode' => 'color',
                    'dependency'  => ['back_to_top_page', '!=', 'disabled'],
                ],
                [
                    'id'          => 'back_top_hover_bg',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Hover Background', 'limestone-toolkit' ),
                    'subtitle'    => esc_html__( 'Back to Top icon hover background color', 'limestone-toolkit' ),
                    'output'      => '.back-to-top:hover',
                    'output_mode' => 'background-color',
                    'dependency'  => ['back_to_top_page', '!=', 'disabled'],
                ],
            ],
        ] );
    }

    /**
     * Portfolio Meta
     *
     * @return void
     */
    public function portfolio_metaboxes() {
        CSF::createMetabox( $this->portfolio_prefix, [
            'title'        => esc_html__( 'Limestone Portfolio Options', 'limestone-toolkit' ),
            'post_type'    => 'limestone_portfolio',
            'show_restore' => true,
        ] );

        // Layout
        CSF::createSection( $this->portfolio_prefix, [
            'title'  => esc_html__( 'Layout', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Post Layout', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'portfolio_details_layout',
                    'type'     => 'select',
                    'title'    => esc_html__( 'Layout', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Set the post layout.', 'limestone-toolkit' ),
                    'options'  => [
                        'default'    => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'full-width' => esc_html__( 'Full Width', 'limestone-toolkit' ),
                        'boxed'      => esc_html__( 'Boxed', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'         => 'content_spacing',
                    'type'       => 'spacing',
                    'title'      => esc_html__( 'Content Spacing', 'limestone-toolkit' ),
                    'show_units' => false,
                    'left'       => false,
                    'right'      => false,
                    'desc'       => esc_html__( 'Default top: 125px, bottom: 125px', 'limestone-toolkit' ),
                    'output'     => '.container-gap',
                ],
            ],
        ] );

        // Header
        CSF::createSection( $this->portfolio_prefix, [
            'title'  => esc_html__( 'Header', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post header then disable default header', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'portfolio_default_header',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Header', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default header. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default header. Set your post header form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'portfolio_default_header', '==', 'disabled',
                    ],
                ],
            ],
        ] );

        // Page Title
        CSF::createSection( $this->portfolio_prefix, [
            'title'  => esc_html__( 'Page Title', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Page Title', 'limestone-toolkit' ),
                ],
                [
                    'id'      => 'portfolio_page_title',
                    'type'    => 'button_set',
                    'title'   => esc_html__( 'Page Title', 'limestone-toolkit' ),
                    'options' => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default' => 'default',
                ],
                [
                    'id'         => 'portfolio_page_title_type',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Title Type', 'limestone-toolkit' ),
                    'options'    => [
                        'default' => esc_html__( 'Default', 'limestone-toolkit' ),
                        'custom'  => esc_html__( 'Custom', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['portfolio_page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'portfolio_custom_title',
                    'type'       => 'text',
                    'title'      => esc_html__( 'Custom Title', 'limestone-toolkit' ),
                    'dependency' => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['portfolio_page_title_type', '==', 'custom'],
                    ],
                ],
                [
                    'id'         => 'portfolio_breadcrumb',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Breadcrumb', 'limestone-toolkit' ),
                    'options'    => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['portfolio_page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'customize_page_title_style',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Customize Style', 'limestone-toolkit' ),
                    'options'    => [
                        'yes' => esc_html__( 'Yes', 'limestone-toolkit' ),
                        'no'  => esc_html__( 'No', 'limestone-toolkit' ),
                    ],
                    'default'    => 'no',
                    'dependency' => ['portfolio_page_title', '!=', 'disabled'],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__( 'Page Title Styling', 'limestone-toolkit' ),
                    'dependency' => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'page_title_bg',
                    'type'       => 'background',
                    'title'      => esc_html__( 'Background', 'limestone-toolkit' ),
                    'output'     => '.page-title-wrapper',
                    'dependency' => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'          => 'post_title_overly_color',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Overly Color', 'limestone-toolkit' ),
                    'output'      => '.page-title-wrapper::before',
                    'output_mode' => 'background-color',
                    'dependency'  => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_title_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .page-title',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'               => 'page_breadcrumb_typo',
                    'type'             => 'typography',
                    'title'            => esc_html( 'Breadcrumb Typography', 'limestone-toolkit' ),
                    'output'           => '.page-title-wrapper .breadcrumb, .page-title-wrapper .breadcrumb a',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        ['portfolio_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
            ],
        ] );

        // Footer
        CSF::createSection( $this->portfolio_prefix, [
            'title'  => esc_html__( 'Footer', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post footer then disable default footer', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'portfolio_default_footer',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Footer', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default footer. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default footer. Set your post footer form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'portfolio_default_footer', '==', 'disabled',
                    ],
                ],
            ],
        ] );
    }

    /**
     * User Meta
     *
     * @return void
     */
    public function user_metaboxes() {
        CSF::createProfileOptions( $this->user_prefix, [
            'data_type' => 'serialize',
        ] );

        CSF::createSection( $this->user_prefix, [
            'fields' => [
                [
                    'title' => esc_html__( 'Limestone Author Options', 'limestone-toolkit' ),
                    'type'  => 'heading',
                ],
                [
                    'id'           => 'user_social_links',
                    'type'         => 'repeater',
                    'title'        => esc_html__( 'User Social Links', 'limestone-toolkit' ),
                    'button_title' => esc_html__( 'Add New', 'limestone-toolkit' ),
                    'fields'       => [
                        [
                            'id'    => 'social_icon',
                            'type'  => 'icon',
                            'title' => esc_html__( 'Icon', 'limestone-toolkit' ),
                        ],
                        [
                            'id'    => 'social_link',
                            'type'  => 'text',
                            'title' => esc_html__( 'Link', 'limestone-toolkit' ),
                        ],
                    ],
                ],
            ],
        ] );
    }

	/**
     * Product Metaboxes
     */
    public function product_metaboxes() {
        CSF::createMetabox( $this->product_prefix, [
            'title'        => esc_html__( 'limestone Product Options', 'limestone-toolkit' ),
            'post_type'    => 'product',
            'show_restore' => true,
        ] );

        // Layout
        CSF::createSection( $this->product_prefix, [
            'title'  => esc_html__( 'Layout', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Post Layout', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'product_details_layout',
                    'type'     => 'select',
                    'title'    => esc_html__( 'Layout', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Set the post layout.', 'limestone-toolkit' ),
                    'options'  => [
                        'default'    => esc_html__( 'Theme Default', 'limestone-toolkit' ),
                        'full-width' => esc_html__( 'Full Width', 'limestone-toolkit' ),
                        'boxed'      => esc_html__( 'Boxed', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',
                ],
                [
                    'id'         => 'content_spacing',
                    'type'       => 'spacing',
                    'title'      => esc_html__( 'Content Spacing', 'limestone-toolkit' ),
                    'show_units' => false,
                    'left'       => false,
                    'right'      => false,
                    'desc'       => esc_html__( 'Default top: 125px, bottom: 125px', 'limestone-toolkit' ),
                    'output'     => '.container-gap',
                ],
            ],
        ] );

        // Header
        CSF::createSection( $this->product_prefix, [
            'title'  => esc_html__( 'Header', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post header then disable default header', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'product_default_header',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Header', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default header. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default header. Set your post header form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'product_default_header', '==', 'disabled',
                    ],
                ],
                [
                    'id'      => 'product_transparent_header',
                    'type'    => 'button_set',
                    'title'   => esc_html__( 'Transparent Header', 'limestone-toolkit' ),
                    'desc'    => esc_html__( 'Set header to transparent background before scroll.', 'limestone-toolkit' ),
                    'options' => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default' => 'default',
                ],
            ],
        ] );

        // Page Title
        CSF::createSection( $this->product_prefix, [
            'title'  => esc_html__( 'Page Title', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__( 'Page Title', 'limestone-toolkit' ),
                ],
                [
                    'id'      => 'product_page_title',
                    'type'    => 'button_set',
                    'title'   => esc_html__( 'Page Title', 'limestone-toolkit' ),
                    'options' => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default' => 'default',
                ],
                [
                    'id'         => 'product_page_title_type',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Page Title Type', 'limestone-toolkit' ),
                    'options'    => [
                        'default' => esc_html__( 'Default', 'limestone-toolkit' ),
                        'custom'  => esc_html__( 'Custom', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['product_page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'product_custom_title',
                    'type'       => 'text',
                    'title'      => esc_html__( 'Custom Title', 'limestone-toolkit' ),
                    'dependency' => [
                        ['product_page_title', '!=', 'disabled'],
                        ['product_page_title_type', '==', 'custom'],
                    ],
                    'default'    => esc_html__( 'Product Details', 'limestone-toolkit' ),
                ],
                [
                    'id'         => 'product_breadcrumb',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Product Breadcrumb', 'limestone-toolkit' ),
                    'options'    => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'    => 'default',
                    'dependency' => ['product_page_title', '!=', 'disabled'],
                ],
                [
                    'id'         => 'customize_product_title_style',
                    'type'       => 'button_set',
                    'title'      => esc_html__( 'Customize Style', 'limestone-toolkit' ),
                    'options'    => [
                        'yes' => esc_html__( 'Yes', 'limestone-toolkit' ),
                        'no'  => esc_html__( 'No', 'limestone-toolkit' ),
                    ],
                    'default'    => 'no',
                    'dependency' => ['product_page_title', '!=', 'disabled'],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__( 'Page Title Styling', 'limestone-toolkit' ),
                    'dependency' => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_product_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'          => 'product_title_padding',
                    'type'        => 'spacing',
                    'title'       => esc_html__( 'Padding', 'limestone-toolkit' ),
                    'output'      => '.page-title-area',
                    'output_mode' => 'padding',
                    'dependency'  => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_product_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'product_title_border',
                    'type'       => 'border',
                    'title'      => esc_html__( 'Border', 'limestone-toolkit' ),
                    'output'     => '.page-title-area',
                    'dependency' => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_product_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'          => 'product_title_bg',
                    'type'        => 'color',
                    'title'       => esc_html__( 'Background Color', 'limestone-toolkit' ),
                    'output'      => '.page-title-area',
                    'output_mode' => 'background-color',
                    'dependency'  => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_product_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'product_title_typo',
                    'type'       => 'typography',
                    'title'      => esc_html( 'Typography', 'limestone-toolkit' ),
                    'output'     => '.page-title-area .page-title',
                    'dependency' => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
                [
                    'id'         => 'product_breadcrumb_typo',
                    'type'       => 'typography',
                    'title'      => esc_html( 'Breadcrumb Typography', 'limestone-toolkit' ),
                    'output'     => '.page-title-area .breadcrumb, .page-title-area .breadcrumb a',
                    'dependency' => [
                        ['product_page_title', '!=', 'disabled'],
                        ['customize_page_title_style', '==', 'yes'],
                    ],
                ],
            ],
        ] );

        // Footer
        CSF::createSection( $this->product_prefix, [
            'title'  => esc_html__( 'Footer', 'limestone-toolkit' ),
            'fields' => [
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__( 'If you used theme builder for post footer then disable default footer', 'limestone-toolkit' ),
                ],
                [
                    'id'       => 'product_default_footer',
                    'type'     => 'button_set',
                    'title'    => esc_html__( 'Default Footer', 'limestone-toolkit' ),
                    'subtitle' => esc_html__( 'Enable or Disable post default footer. Default comes form theme option', 'limestone-toolkit' ),
                    'options'  => [
                        'default'  => esc_html__( 'Default', 'limestone-toolkit' ),
                        'enabled'  => esc_html__( 'Enable', 'limestone-toolkit' ),
                        'disabled' => esc_html__( 'Disable', 'limestone-toolkit' ),
                    ],
                    'default'  => 'default',

                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__( 'You disabled default footer. Set your post footer form ', 'limestone-toolkit' ) . '<a href="' . esc_url( $this->template_builder_url ) . '">' . esc_html__( 'here', 'limestone-toolkit' ) . '</a>',
                    'dependency' => [
                        'product_default_footer', '==', 'disabled',
                    ],
                ],
            ],
        ] );
    }
}

Limestone_Metaboxes::instance()->initialize();