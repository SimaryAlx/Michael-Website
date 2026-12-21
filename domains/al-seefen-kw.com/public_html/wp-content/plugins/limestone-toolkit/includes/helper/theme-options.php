<?php

namespace LimestoneToolkit\Helper;

use CSF;
use LimestoneTheme\Admin\Limestone_Admin_Panel;
use LimestoneTheme\Classes\Limestone_Helper;

defined('ABSPATH') || exit;

/**
 * Limestone Toolkit Helper
 */
class Limestone_Theme_Options
{
    protected static $instance = null;

    private $options_prefix = 'limestone_options';
    private $menu_slug      = 'limestone_options';
    private $template_builder_url;

    public static function instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize()
    {
        if (! class_exists('CSF')) {
            return;
        }

        $this->template_builder_url = admin_url('edit.php?post_type=limestone_template');

        $this->theme_options();
        $this->general_section();
        $this->header_section();
        $this->footer_section();
        $this->page_title_section();
        $this->blog_section();
        $this->portfolio_section();
        $this->shop_section();
        $this->color_scheme_section();
        $this->typography_section();
        $this->error_section();
        $this->maintenance_section();
        $this->custom_scrips_section();
        $this->backup_section();

        add_filter('csf_color_palette', [$this, 'custom_color_palette']);
        add_filter('csf_options_before', [$this, 'add_dashboard_banner']);
    }

    /**
     * Create Theme Option
     */
    public function theme_options()
    {
        CSF::createOptions($this->options_prefix, [
            'menu_title'         => esc_html__('Theme Options', 'limestone-toolkit'),
            'menu_slug'          => $this->menu_slug,
            'framework_title'    => esc_html__('Theme Options', 'limestone-toolkit'),
            'show_in_customizer' => true,
            'menu_type'          => 'submenu',
            'menu_parent'        => 'limestone_dashboard',
            'show_bar_menu'      => false,
        ]);
    }

    /**
     * General Option
     */
    public function general_section()
    {
        CSF::createSection($this->options_prefix, [
            'id'    => 'general_options',
            'title' => esc_html__('General', 'limestone-toolkit'),
        ]);

        /**
         * Site Layout
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'general_options',
            'title'  => esc_html__('Layout', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Layout', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'site_layout',
                    'type'     => 'select',
                    'title'    => esc_html__('Layout', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Set the website layout.', 'limestone-toolkit'),
                    'options'  => [
                        'full-width' => esc_html__('Full Width', 'limestone-toolkit'),
                        'boxed'      => esc_html__('Boxed', 'limestone-toolkit'),
                    ],
                    'default'  => 'full-width',
                ],
                [
                    'id'         => 'boxed_width',
                    'type'       => 'dimensions',
                    'title'      => esc_html__('Boxed Container Width.', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Set the boxed outer container width.', 'limestone-toolkit'),
                    'default'    => [
                        'width' => '1530',
                        'unit'  => 'px',
                    ],
                    'height'     => false,
                    'units'      => ['px'],
                    'dependency' => ['site_layout', '==', 'boxed'],
                ],
                [
                    'id'         => 'boxed_container_color',
                    'type'       => 'background',
                    'title'      => esc_html__('Boxed Background Color', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Set the boxed inner container background color.', 'limestone-toolkit'),
                    'output'     => '.limestone-boxed-layout .limestone-body-content',
                    'dependency' => ['site_layout', '==', 'boxed'],
                ],
                [
                    'id'       => 'body_bg',
                    'type'     => 'background',
                    'title'    => esc_html__('Body Background', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Set the <body> background.', 'limestone-toolkit'),
                    'output'   => 'body',
                ],
                [
                    'id'       => 'container_width',
                    'type'     => 'dimensions',
                    'title'    => esc_html__('Container Width.', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Set the container maximum width.', 'limestone-toolkit'),
                    'default'  => [
                        'width' => '1320',
                        'unit'  => 'px',
                    ],
                    'height'   => false,
                    'units'    => ['px'],
                ],
                [
                    'id'       => 'site_border',
                    'type'     => 'switcher',
                    'title'    => esc_html__('Site Border', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Set a colored border around the website.', 'limestone-toolkit'),
                    'default'  => false,
                ],
                [
                    'id'          => 'site_border_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Site Border Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Set the site border color.', 'limestone-toolkit'),
                    'output'      => '.limestone-site-border .limestone-body-content',
                    'output_mode' => 'border-color',
                    'dependency'  => ['site_border', '==', true],
                ],
                [
                    'id'          => 'site_border_width',
                    'type'        => 'number',
                    'title'       => esc_html__('Site Border Width.', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Set the site border width.', 'limestone-toolkit'),
                    'unit'        => 'px',
                    'output'      => '.limestone-site-border .limestone-body-content',
                    'output_mode' => 'border-width',
                    'dependency'  => ['site_border', '==', true],
                ],
            ],
        ]);

        /**
         * Preloader
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'general_options',
            'title'  => esc_html__('Preloader', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Preloader', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'site_preloader',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Site Preloader', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable site Preloader', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enabled', 'limestone-toolkit'),
                        'Disabled' => esc_html__('Disabled', 'limestone-toolkit'),
                    ],
                    'default'  => 'enabled',
                ],
                [
                    'id'         => 'preloader_text',
                    'type'       => 'text',
                    'title'      => esc_html__('Preloader Text', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Site Preloader Main Text', 'limestone-toolkit'),
                    'default'    => esc_html__('Limestone', 'limestone-toolkit'),
                    'dependency' => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'id'         => 'preloader_loading_text',
                    'type'       => 'text',
                    'title'      => esc_html__('Loading Text', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Site Preloader small Text', 'limestone-toolkit'),
                    'default'    => esc_html__('Loading', 'limestone-toolkit'),
                    'dependency' => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__('Preloader Styling', 'limestone-toolkit'),
                    'dependency' => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'id'          => 'preloader_background',
                    'type'        => 'color',
                    'title'       => esc_html__('Background Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Preloader background color', 'limestone-toolkit'),
                    'output'      => '.site-preloader .preloader-layer .overly',
                    'output_mode' => 'background-color',
                    'dependency'  => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'id'          => 'preloader_text_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Text Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Preloader text colors', 'limestone-toolkit'),
                    'output'      => '.site-preloader .animation-preloader .loading-text, .site-preloader .animation-preloader .text-loading .letters-loading::before',
                    'output_mode' => 'color',
                    'dependency'  => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'id'          => 'spinner_base_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Spinner Base Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Preloader spinner base color', 'limestone-toolkit'),
                    'output'      => '.site-preloader .animation-preloader .spinner',
                    'output_mode' => 'border-color',
                    'dependency'  => ['site_preloader', '==', 'enabled'],
                ],
                [
                    'id'          => 'spinner_line_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Spinner Line Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Preloader spinner line color', 'limestone-toolkit'),
                    'output'      => '.site-preloader .animation-preloader .spinner',
                    'output_mode' => 'border-top-color',
                    'dependency'  => ['site_preloader', '==', 'enabled'],
                ],
            ],
        ]);

        /**
         * Back to Top
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'general_options',
            'title'  => esc_html__('Back to Top', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Back to Top', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'back_to_top',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Back to Top', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Add a back to top button on bottom right corner.', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'  => 'enabled',
                ],
                [
                    'id'         => 'back_to_top_mobile',
                    'type'       => 'switcher',
                    'title'      => esc_html__('Show on Mobile', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Show the back to top button on mobile devices..', 'limestone-toolkit'),
                    'default'    => true,
                    'dependency' => ['back_to_top', '==', 'enabled'],
                ],
                [
                    'id'          => 'back_to_top_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Icon Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Back to Top icon color', 'limestone-toolkit'),
                    'output'      => '.back-to-top',
                    'output_mode' => 'color',
                    'dependency'  => ['back_to_top', '==', 'enabled'],
                ],
                [
                    'id'          => 'back_to_top_bg',
                    'type'        => 'color',
                    'title'       => esc_html__('Background', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Back to Top icon background color', 'limestone-toolkit'),
                    'output'      => '.back-to-top',
                    'output_mode' => 'background-color',
                    'dependency'  => ['back_to_top', '==', 'enabled'],
                ],
                [
                    'id'          => 'back_top_hover_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Hover Color', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Back to Top icon hover color', 'limestone-toolkit'),
                    'output'      => '.back-to-top:hover',
                    'output_mode' => 'color',
                    'dependency'  => ['back_to_top', '==', 'enabled'],
                ],
                [
                    'id'          => 'back_top_hover_bg',
                    'type'        => 'color',
                    'title'       => esc_html__('Hover Background', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Back to Top icon hover background color', 'limestone-toolkit'),
                    'output'      => '.back-to-top:hover',
                    'output_mode' => 'background-color',
                    'dependency'  => ['back_to_top', '==', 'enabled'],
                ],
            ],
        ]);

        /**
         * Grid Line
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'general_options',
            'title'  => esc_html__('Grid Lines', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Grid Lines', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'site_grid_line',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Grid Line', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Show grid line to website', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'  => 'enabled',
                ],
                [
                    'id'          => 'line_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Line Color', 'limestone-toolkit'),
                    'output'      => ['.limestone-grid-lines span'],
                    'output_mode' => 'background-color',
                    'dependency'  => ['site_grid_line', '==', 'enabled'],
                ],
            ],
        ]);
    }

    /**
     * Header Options
     */
    public function header_section()
    {
        CSF::createSection($this->options_prefix, [
            'id'    => 'header_options',
            'title' => esc_html__('Header', 'limestone-toolkit'),
        ]);

        /**
         * Header Layout
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'header_options',
            'title'  => esc_html__('General', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('General', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__('If you used theme builder for site header then disable default theme header', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'default_header',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Default Header', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Theme default header', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'  => 'disabled',
                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__('You disabled default theme header. Set your site header form ', 'limestone-toolkit') . '<a href="' . esc_url($this->template_builder_url) . '">' . esc_html__('here', 'limestone-toolkit') . '</a>',
                    'dependency' => [
                        'default_header',
                        '==',
                        'disabled',
                    ],
                ],
                [
                    'id'         => 'mobile_breakpoint',
                    'type'       => 'select',
                    'title'      => esc_html__('Breakpoint', 'limestone-toolkit'),
                    'options'    => [
                        'mobile-expand-xl'   => esc_html__('Large (< 1200px)', 'limestone-toolkit'),
                        'mobile-expand-lg'   => esc_html__('Tablet (< 1025px)', 'limestone-toolkit'),
                        'mobile-expand-md'   => esc_html__('Mobile (< 768px)', 'limestone-toolkit'),
                        'mobile-expand-none' => esc_html__('None', 'limestone-toolkit'),
                    ],
                    'default'    => 'mobile-expand-xl',
                    'dependency' => [
                        'default_header',
                        '==',
                        'enabled',
                    ],
                ],
                [
                    'id'         => 'header_button',
                    'type'       => 'button_set',
                    'title'      => esc_html__('Show Header Button', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Show a button to header right side', 'limestone-toolkit'),
                    'options'    => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'    => 'enabled',
                    'dependency' => [
                        'default_header',
                        '==',
                        'enabled',
                    ],
                ],
                [
                    'id'         => 'button_text',
                    'title'      => esc_html__('Button Text', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Text for Header Button.', 'limestone-toolkit'),
                    'type'       => 'text',
                    'default'    => esc_html__('Get a Quote', 'limestone-toolkit'),
                    'dependency' => [
                        ['default_header', '==', 'enabled'],
                        ['header_button', '==', 'enabled'],
                    ],
                ],
                [
                    'id'         => 'button_url',
                    'title'      => esc_html__('Button URL', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('URL for Header Button.', 'limestone-toolkit'),
                    'type'       => 'text',
                    'default'    => '#',
                    'dependency' => [
                        ['default_header', '==', 'enabled'],
                        ['header_button', '==', 'enabled'],
                    ],
                ],
                [
                    'id'         => 'button_icon',
                    'title'      => esc_html__('Button Icon', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Icon for Header Button.', 'limestone-toolkit'),
                    'type'       => 'icon',
                    'default'    => 'fa fa-arrow-right',
                    'dependency' => [
                        ['default_header', '==', 'enabled'],
                        ['header_button', '==', 'enabled'],
                    ],
                ],
                [
                    'id'         => 'hide_panel_button',
                    'type'       => 'button_set',
                    'title'      => esc_html__('Hide Button From Mobile Panel', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Show OR Hide Header Button From Mobile Panel', 'limestone-toolkit'),
                    'options'    => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'    => 'no',
                    'dependency' => [
                        ['default_header', '==', 'enabled'],
                        ['header_button', '==', 'enabled'],
                    ],
                ],
            ],
        ]);

        /**
         * Site Logo
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'header_options',
            'title'  => esc_html__('Logo', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Header Logo', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'site_logo_type',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Site Logo Type', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Select site logo type', 'limestone-toolkit'),
                    'options'  => [
                        'text'  => esc_html__('Text', 'limestone-toolkit'),
                        'image' => esc_html__('Image', 'limestone-toolkit'),
                    ],
                    'default'  => 'image',
                ],
                [
                    'id'         => 'site_text_logo',
                    'type'       => 'text',
                    'title'      => esc_html__('Text logo', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Type logo text', 'limestone-toolkit'),
                    'default'    => esc_html__('Limestone', 'limestone-toolkit'),
                    'dependency' => ['site_logo_type', '==', 'text'],
                ],
                [
                    'id'         => 'site_image_logo',
                    'type'       => 'media',
                    'title'      => esc_html__('Image logo', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Upload OR Select image for site logo', 'limestone-toolkit'),
                    'library'    => 'image',
                    'url'        => false,
                    'default'    => [
                        'url'       => LT_THEME_ASSETS . '/img/logo.png',
                        'thumbnail' => LT_THEME_ASSETS . '/img/logo.png',
                    ],
                    'dependency' => ['site_logo_type', '==', 'image'],
                ],
                [
                    'id'         => 'logo_dimension',
                    'type'       => 'dimensions',
                    'title'      => esc_html__('Logo Dimensions', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Site logo Dimensions', 'limestone-toolkit'),
                    'output'     => '.default-header .limestone-site-logo img',
                    'dependency' => ['site_logo_type', '==', 'image'],
                ],
                [
                    'id'          => 'logo_max_width',
                    'type'        => 'number',
                    'unit'        => 'px',
                    'title'       => esc_html__('Max Width', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Logo wrapper max width', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-site-logo',
                    'output_mode' => 'max-width',
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Mobile Panel Logo', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'panel_logo_type',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Panel Logo Type', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Select Logo type', 'limestone-toolkit'),
                    'options'  => [
                        'text'  => esc_html__('Text', 'limestone-toolkit'),
                        'image' => esc_html__('Image', 'limestone-toolkit'),
                    ],
                    'default'  => 'image',
                ],
                [
                    'id'         => 'panel_text_logo',
                    'type'       => 'text',
                    'title'      => esc_html__('Text logo', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Type logo text', 'limestone-toolkit'),
                    'default'    => 'Limestone',
                    'dependency' => ['panel_logo_type', '==', 'text'],
                ],
                [
                    'id'         => 'panel_image_logo',
                    'type'       => 'media',
                    'title'      => esc_html__('Image logo', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Select OR Upload image', 'limestone-toolkit'),
                    'library'    => 'image',
                    'url'        => false,
                    'default'    => [
                        'url'       => LT_THEME_ASSETS . '/img/logo.png',
                        'thumbnail' => LT_THEME_ASSETS . '/img/logo.png',
                    ],
                    'dependency' => ['panel_logo_type', '==', 'image'],
                ],
                [
                    'id'         => 'slide_panel_dimension',
                    'type'       => 'dimensions',
                    'title'      => esc_html__('Logo Dimensions', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Image logo Dimensions', 'limestone-toolkit'),
                    'output'     => '.default-header .slide-panel-logo img',
                    'dependency' => ['panel_logo_type', '==', 'image'],
                ],
                [
                    'id'          => 'panel_logo_max_width',
                    'type'        => 'number',
                    'unit'        => 'px',
                    'title'       => esc_html__('Max Width', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Logo wrapper max width', 'limestone-toolkit'),
                    'output'      => '.limestone-nav-menu .slide-panel-wrapper .slide-panel-logo',
                    'output_mode' => 'max-width',
                ],
            ],
        ]);

        /**
         * Styling
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'header_options',
            'title'  => esc_html__('Styling', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Header Styling', 'limestone-toolkit'),
                ],
                [
                    'id'               => 'header_bg',
                    'type'             => 'color',
                    'title'            => esc_html__('Header Background', 'limestone-toolkit'),
                    'output'           => ['.site-header.default-header'],
                    'output_mode'      => 'background-color',
                    'output_important' => true,
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Menu Items', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'menu_item_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Menu Item Color', 'limestone-toolkit'),
                    'desc'        => esc_html__('This is the menu item font color.', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .nav-menu-wrapper a',
                    'output_mode' => 'color',
                ],
                [
                    'id'          => 'menu_item_hover_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Active/Hover Color', 'limestone-toolkit'),
                    'desc'        => esc_html__('This is the menu item font color.', 'limestone-toolkit'),
                    'output'      => ['.default-header .limestone-nav-menu .nav-menu-wrapper a:hover, .default-header .limestone-nav-menu .nav-menu-wrapper li.current_page_item > a'],
                    'output_mode' => 'color',
                ],
                [
                    'id'     => 'menu_typography',
                    'type'   => 'typography',
                    'title'  => esc_html__('Menu Typography', 'limestone-toolkit'),
                    'color'  => false,
                    'output' => '.default-header .limestone-nav-menu .nav-menu-wrapper a',
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Submenu', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'submenu_bg',
                    'type'        => 'color',
                    'title'       => esc_html__('Submenu Background', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .nav-menu-wrapper .sub-menu',
                    'output_mode' => 'background-color',
                ],
                [
                    'id'          => 'submenu_item_divider',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Divider', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .nav-menu-wrapper .sub-menu li:not(:last-child)',
                    'output_mode' => 'border-color',
                ],
                [
                    'id'          => 'submenu_item_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Color', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .nav-menu-wrapper .sub-menu a',
                    'output_mode' => 'color',
                ],
                [
                    'id'          => 'submenu_item_hover_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Hover Color', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .nav-menu-wrapper .sub-menu a:hover',
                    'output_mode' => 'color',
                ],
                [
                    'id'     => 'submenu_typography',
                    'type'   => 'typography',
                    'title'  => esc_html__('Item Typography', 'limestone-toolkit'),
                    'color'  => false,
                    'output' => '.default-header .limestone-nav-menu .nav-menu-wrapper .sub-menu a',
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Mobile Slide Panel', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'slide_panel_bg',
                    'type'        => 'color',
                    'title'       => esc_html__('Background', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .slide-panel-wrapper.show-panel .slide-panel-content',
                    'output_mode' => 'background-color',
                ],
                [
                    'id'          => 'panel_item_divider',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Divider', 'limestone-toolkit'),
                    'output'      => ['.default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-menu a', '.default-header .limestone-nav-menu .slide-panel-wrapper ul.primary-menu, .default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-menu a .submenu-toggler'],
                    'output_mode' => 'border-color',
                ],
                [
                    'id'          => 'panel_item_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Color', 'limestone-toolkit'),
                    'output'      => ['.default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-menu a', '.default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-close'],
                    'output_mode' => 'color',
                ],
                [
                    'id'          => 'panel_item_hover_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Item Hover Color', 'limestone-toolkit'),
                    'output'      => '.default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-menu li.current_page_item > a',
                    'output_mode' => 'color',
                ],
                [
                    'id'     => 'panel_typography',
                    'type'   => 'typography',
                    'title'  => esc_html__('Item Typography', 'limestone-toolkit'),
                    'color'  => false,
                    'output' => '.default-header .limestone-nav-menu .slide-panel-wrapper .slide-panel-menu a',
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Toggle Icon', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'toggle_icon_type',
                    'type'    => 'select',
                    'title'   => esc_html__('Icon Type', 'limestone-toolkit'),
                    'options' => [
                        'default' => esc_html__('Default', 'limestone-toolkit'),
                        'custom'  => esc_html__('Custom', 'limestone-toolkit'),
                    ],
                    'default' => 'default',
                ],
                [
                    'id'         => 'toggle_custom_icon',
                    'type'       => 'icon',
                    'title'      => esc_html__('Select Icon', 'limestone-toolkit'),
                    'default'    => 'fas fa-bars',
                    'dependency' => [
                        ['toggle_icon_type', '==', 'custom'],
                    ],
                ],
                [
                    'id'     => 'toggler_icon_size',
                    'type'   => 'dimensions',
                    'title'  => esc_html__('Icon Size', 'limestone-toolkit'),
                    'output' => '.limestone-nav-menu .navbar-toggler',
                    'units'  => ['px'],
                ],
                [
                    'id'          => 'toggler_font_size',
                    'type'        => 'slider',
                    'title'       => esc_html__('Font Size', 'limestone-toolkit'),
                    'min'         => 0,
                    'max'         => 100,
                    'step'        => 1,
                    'unit'        => 'px',
                    'output'      => '.limestone-nav-menu .navbar-toggler',
                    'output_mode' => 'font-size',
                ],
                [
                    'id'     => 'toggler_color',
                    'type'   => 'color',
                    'title'  => esc_html__('Color', 'limestone-toolkit'),
                    'output' => [
                        'border-color'     => '.limestone-nav-menu .navbar-toggler',
                        'color'            => '.limestone-nav-menu .navbar-toggler',
                        'background-color' => '.limestone-nav-menu .navbar-toggler .line',
                    ],
                ],
                [
                    'id'     => 'opt-border-1',
                    'type'   => 'border',
                    'title'  => esc_html__('Border', 'limestone-toolkit'),
                    'output' => '.limestone-nav-menu .navbar-toggler',
                ],
            ],
        ]);
    }

    /**
     * Footer Options
     */
    public function footer_section()
    {
        CSF::createSection($this->options_prefix, [
            'id'    => 'footer_options',
            'title' => esc_html__('Footer', 'limestone-toolkit'),
        ]);

        /**
         * Footer Layout
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'footer_options',
            'title'  => esc_html__('General', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('General', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__('If you used theme builder for site footer then disable default theme header', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'default_footer',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Default Footer', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Theme default footer', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'  => 'enabled',
                ],
                [
                    'type'       => 'notice',
                    'style'      => 'warning',
                    'content'    => esc_html__('You disabled default theme footer. Set your site footer form ', 'limestone-toolkit') . '<a href="' . esc_url($this->template_builder_url) . '">' . esc_html__('here', 'limestone-toolkit') . '</a>',
                    'dependency' => [
                        'default_footer',
                        '==',
                        'disabled',
                    ],
                ],
            ],
        ]);

        /**
         * Footer Widgets
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'footer_options',
            'title'  => esc_html__('Footer Widgets', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Footer Widgets', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'footer_background',
                    'type'        => 'background',
                    'title'       => esc_html__('Footer background', 'limestone-toolkit'),
                    'output'      => '.site-footer .footer-widgets',
                    'output_mode' => 'background-color',
                ],
                [
                    'id'     => 'footer_text_color',
                    'type'   => 'color',
                    'title'  => esc_html__('Text Color', 'limestone-toolkit'),
                    'output' => [
                        '--text-color' => '.site-footer',
                    ],
                ],
                [
                    'id'     => 'footer_text_hover_color',
                    'type'   => 'color',
                    'title'  => esc_html__('Hover Color', 'limestone-toolkit'),
                    'output' => [
                        '--hover-text-color' => '.site-footer',
                    ],
                ],
                [
                    'id'               => 'footer_content_typography',
                    'type'             => 'typography',
                    'title'            => esc_html__('Content Typography', 'limestone-toolkit'),
                    'color'            => false,
                    'line_height_unit' => 'em',
                    'preview'          => false,
                    'output'           => ['.site-footer .footer-widgets .widget'],
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Widget Title', 'limestone-toolkit'),
                ],
                [
                    'id'               => 'footer_title_typography',
                    'type'             => 'typography',
                    'title'            => esc_html__('Title', 'limestone-toolkit'),
                    'output'           => '.footer-widgets .widget .widget-title',
                    'color'            => false,
                    'line_height_unit' => 'em',
                    'preview'          => false,
                ],
                [
                    'id'     => 'footer_title_color',
                    'type'   => 'color',
                    'title'  => esc_html__('Color', 'limestone-toolkit'),
                    'output' => '.footer-widgets .widget .widget-title, .footer-widgets .widget.widget_rss a.rsswidget',
                ],
            ],
        ]);

        /**
         * Footer Widgets
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'footer_options',
            'title'  => esc_html__('Footer Copyright', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Footer', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'copyright_text',
                    'type'    => 'textarea',
                    'title'   => esc_html__('Copyright Text', 'limestone-toolkit'),
                    'default' => esc_html__('Copyright © 2023. All rights reserved.', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Style', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'copyright_color_bg',
                    'type'        => 'color',
                    'title'       => esc_html__('Copyright Background', 'limestone-toolkit'),
                    'output'      => '.site-footer .footer-copyright',
                    'output_mode' => 'background-color',
                ],
                [
                    'id'     => 'copyright_color',
                    'type'   => 'color',
                    'title'  => esc_html__('Copyright text color', 'limestone-toolkit'),
                    'output' => '.site-footer .footer-copyright, .site-footer .footer-copyright a',
                ],
            ],
        ]);
    }

    /**
     * Page Title
     */
    public function page_title_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Page Title', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Page Title', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'site_page_title',
                    'type'    => 'button_set',
                    'title'   => esc_html__('Site Page Title', 'limestone-toolkit'),
                    'options' => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default' => 'enabled',
                ],
                [
                    'id'         => 'site_breadcrumb',
                    'type'       => 'button_set',
                    'title'      => esc_html__('Site Breadcrumb', 'limestone-toolkit'),
                    'options'    => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'    => 'enabled',
                    'dependency' => ['site_page_title', '==', 'enabled'],
                ],
                [
                    'id'         => 'breadcrumb_home_title',
                    'type'       => 'text',
                    'title'      => esc_html__('Breadcrumb Root Title', 'limestone-toolkit'),
                    'default'    => esc_html__('Home', 'limestone-toolkit'),
                    'dependency' => [
                        ['site_page_title', '==', 'enabled'],
                        ['site_breadcrumb', '==', 'enabled'],
                    ],
                ],
                [
                    'id'         => 'separator_icon',
                    'type'       => 'icon',
                    'title'      => esc_html__('Breadcrumb Separator icon', 'limestone-toolkit'),
                    'default'    => 'fas fa-angle-double-right',
                    'dependency' => [
                        ['site_page_title', '==', 'enabled'],
                        ['site_breadcrumb', '==', 'enabled'],
                    ],
                ],
                [
                    'type'       => 'subheading',
                    'content'    => esc_html__('Page Title Styling', 'limestone-toolkit'),
                    'dependency' => ['site_page_title', '==', 'enabled'],
                ],
                [
                    'id'         => 'page_title_bg',
                    'type'       => 'background',
                    'title'      => esc_html__('Background', 'limestone-toolkit'),
                    'output'     => '.page-title-wrapper',
                    'dependency' => ['site_page_title', '==', 'enabled'],
                ],
                [
                    'id'          => 'page_title_overly_color',
                    'type'        => 'color',
                    'title'       => esc_html__('Overly Color', 'limestone-toolkit'),
                    'output'      => '.page-title-wrapper::before',
                    'dependency'  => ['site_page_title', '==', 'enabled'],
                    'output_mode' => 'background-color',
                ],
                [
                    'id'         => 'page_title_typo',
                    'type'       => 'typography',
                    'title'      => esc_html('Typography', 'limestone-toolkit'),
                    'output'     => '.page-title-wrapper .page-title',
                    'dependency' => ['site_page_title', '==', 'enabled'],
                ],
                [
                    'id'               => 'page_breadcrumb_typo',
                    'type'             => 'typography',
                    'line_height_unit' => 'em',
                    'title'            => esc_html('Breadcrumb Typography', 'limestone-toolkit'),
                    'output'           => '.page-title-wrapper .breadcrumb, .page-title-wrapper .breadcrumb a',
                    'dependency'       => ['site_page_title', '==', 'enabled'],
                ],
            ],
        ]);
    }

    /**
     * Blog Options
     */
    public function blog_section()
    {
        CSF::createSection($this->options_prefix, [
            'id'    => 'blog_options',
            'title' => esc_html__('Blog', 'limestone-toolkit'),
        ]);

        /**
         * Blog Archive
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'blog_options',
            'title'  => esc_html__('Blog Archive', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Blog Archive', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'blog_archive_title',
                    'type'        => 'text',
                    'title'       => esc_html__('Blog Archive Title', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Archive page title.', 'limestone-toolkit'),
                    'placeholder' => esc_html__('Type title', 'limestone-toolkit'),
                    'default'     => esc_html__('Latest News', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'blog_archive_sidebar',
                    'type'     => 'select',
                    'title'    => esc_html__('Sidebar', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Select Blog Archive Sidebar. Left sidebar or right sidebar or No sidebar', 'limestone-toolkit'),
                    'options'  => [
                        'left-sidebar'  => esc_html('Left Sidebar', 'limestone-toolkit'),
                        'right-sidebar' => esc_html('Right Sidebar', 'limestone-toolkit'),
                        'no-sidebar'    => esc_html('No Sidebar', 'limestone-toolkit'),
                    ],
                    'default'  => 'right-sidebar',
                ],
                [
                    'id'       => 'archive_post_category',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Categories', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable post categories on blog archive page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'       => 'archive_post_meta',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Meta', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post meta.', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'         => 'archive_meta_items',
                    'type'       => 'sorter',
                    'title'      => esc_html__('Meta Items', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Select Post Meta items', 'limestone-toolkit'),
                    'default'    => [
                        'enabled'  => [
                            'author'   => esc_html__('Author', 'limestone-toolkit'),
                            'date'     => esc_html__('Date', 'limestone-toolkit'),
                            'comments' => esc_html__('Comments', 'limestone-toolkit'),
                        ],
                        'disabled' => [],
                    ],
                    'dependency' => [
                        'archive_post_meta',
                        '==',
                        'yes',
                    ],
                ],
                [
                    'id'       => 'archive_post_excerpt',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Excerpt', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post Excerpt on Blog Archive page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'         => 'post_excerpt_count',
                    'type'       => 'number',
                    'title'      => esc_html__('Excerpt Word Count', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Set how many words you want to show in the post Excerpt', 'limestone-toolkit'),
                    'default'    => 35,
                    'dependency' => [
                        'archive_post_excerpt',
                        '==',
                        'yes',
                    ],
                ],
                [
                    'id'       => 'archive_post_button',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Read More Button', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post Read More Button on Blog Archive page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'         => 'post_button_text',
                    'type'       => 'text',
                    'title'      => esc_html__('Button Text', 'limestone-toolkit'),
                    'default'    => esc_html__('Read More', 'limestone-toolkit'),
                    'dependency' => [
                        'archive_post_button',
                        '==',
                        'yes',
                    ],
                ],
            ],
        ]);

        /**
         * Blog Single
         */
        CSF::createSection($this->options_prefix, [
            'parent' => 'blog_options',
            'title'  => esc_html__('Blog Details', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Blog Details', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'blog_details_sidebar',
                    'type'    => 'select',
                    'title'   => esc_html__('Sidebar', 'limestone-toolkit'),
                    'options' => [
                        'left-sidebar'  => esc_html('Left Sidebar', 'limestone-toolkit'),
                        'right-sidebar' => esc_html('Right Sidebar', 'limestone-toolkit'),
                        'no-sidebar'    => esc_html('No Sidebar', 'limestone-toolkit'),
                    ],
                    'default' => 'right-sidebar',
                    'desc'    => esc_html__('Select Blog Details Sidebar. Left sidebar or right sidebar or No sidebar', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'post_details_category',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Categories', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable post categories on blog archive page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'       => 'post_details_meta',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Meta', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post meta.', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'         => 'details_meta_items',
                    'type'       => 'sorter',
                    'title'      => esc_html__('Meta Items', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Select Post Meta items', 'limestone-toolkit'),
                    'default'    => [
                        'enabled'  => [
                            'author'   => esc_html__('Author', 'limestone-toolkit'),
                            'date'     => esc_html__('Date', 'limestone-toolkit'),
                            'comments' => esc_html__('Comments', 'limestone-toolkit'),
                        ],
                        'disabled' => [],
                    ],
                    'dependency' => [
                        'post_details_meta',
                        '==',
                        'yes',
                    ],
                ],
                [
                    'id'       => 'blog_details_share',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Show Post Share Links', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post social share links.', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'no',
                ],
                [
                    'id'         => 'social_share_item',
                    'type'       => 'sorter',
                    'title'      => esc_html__('Social Share Links', 'limestone-toolkit'),
                    'default'    => [
                        'enabled'  => [
                            'facebook'  => esc_html__('Facebook', 'limestone-toolkit'),
                            'twitter'   => esc_html__('Twitter', 'limestone-toolkit'),
                            'pinterest' => esc_html__('Pinterest', 'limestone-toolkit'),
                            'linkedin'  => esc_html__('Linkedin', 'limestone-toolkit'),
                        ],
                        'disabled' => [
                            'reddit'   => esc_html__('Reddit', 'limestone-toolkit'),
                            'whatsapp' => esc_html__('Whatsapp', 'limestone-toolkit'),
                            'telegram' => esc_html__('Telegram', 'limestone-toolkit'),
                        ],
                    ],
                    'dependency' => [
                        'blog_details_share',
                        '==',
                        'yes',
                    ],
                ],
                [
                    'id'       => 'blog_details_tag',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Related Tags', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable related tag on Blog Details page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'       => 'blog_details_nav',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Navigation', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post navigation on Blog Details page', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'yes',
                ],
                [
                    'id'       => 'blog_author_info',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Post Author', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable or Disable Post author information box.', 'limestone-toolkit'),
                    'options'  => [
                        'yes' => esc_html__('Yes', 'limestone-toolkit'),
                        'no'  => esc_html__('No', 'limestone-toolkit'),
                    ],
                    'default'  => 'no',
                ],
            ],
        ]);
    }

    /**
     * Portfolio Options
     */
    public function portfolio_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Portfolio', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Portfolio', 'limestone-toolkit'),
                ],
                [
                    'id'          => 'portfolio_slug',
                    'type'        => 'text',
                    'title'       => esc_html__('Portfolio Slug', 'limestone-toolkit'),
                    'placeholder' => esc_html__('portfolio', 'limestone-toolkit'),
                    'desc'        => esc_html__('You can customize the permalink structure (site_domain/post_type_slug/post_slug) by changing the post type slug (post_type_slug) from here. Don\'t forget to save the permalinks settings from Settings > Permalinks after changing the slug value.', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'portfolio_post_per_page',
                    'type'     => 'number',
                    'title'    => esc_html__('Post Per Page', 'limestone-toolkit'),
                    'default'  => 9,
                    'subtitle' => esc_html__('Number of posts to show per page', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Page Title Area', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'archive_page_title',
                    'type'     => 'text',
                    'title'    => esc_html__('Page Title', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Archive Page Title', 'limestone-toolkit'),
                    'default'  => esc_html__('Our Portfolio', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'portfolio_parent_page',
                    'type'     => 'select',
                    'title'    => esc_html__('Portfolio Parent Page', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Select a Parent page for portfolio Breadcrumb. Default is Portfolio page', 'limestone-toolkit'),
                    'options'  => [
                        'archive_page' => esc_html__('Archive Page', 'limestone-toolkit'),
                        'custom_page'  => esc_html__('Custom Page.', 'limestone-toolkit'),
                        'none'         => esc_html__('None', 'limestone-toolkit'),
                    ],
                    'default'  => 'archive_page',
                ],
                [
                    'id'          => 'portfolio_custom_page',
                    'type'        => 'select',
                    'title'       => esc_html__('Select Parent Page', 'limestone-toolkit'),
                    'subtitle'    => esc_html__('Root page fot Portfolio', 'limestone-toolkit'),
                    'placeholder' => esc_html__('Select a page', 'limestone-toolkit'),
                    'options'     => 'pages',
                    'query_args'  => [
                        'posts_per_page' => -1,
                    ],
                    'dependency'  => [
                        'portfolio_parent_page',
                        '==',
                        'custom_page',
                    ],
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Archive Page Design', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'portfolio_section_title',
                    'title'   => esc_html__('Section Title', 'limestone-toolkit'),
                    'type'    => 'text',
                    'default' => esc_html__('Our Popular Works', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'portfolio_section_subtitle',
                    'title'   => esc_html__('Subtitle', 'limestone-toolkit'),
                    'type'    => 'text',
                    'default' => esc_html__('Latest Works', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'portfolio_title_world',
                    'type'     => 'number',
                    'title'    => esc_html__('Select How many worlds you want to show in the profile items title', 'limestone-toolkit'),
                    'default'  => 2,
                    'subtitle' => esc_html__('Title Length', 'limestone-toolkit'),
                ],
            ],
        ]);
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function shop_section()
    {
        CSF::createSection($this->options_prefix, [
            'id'     => 'shop_options',
            'title'  => esc_html__('Shop', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Shop', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'product_loop_columns',
                    'type'    => 'button_set',
                    'title'   => esc_html__('Columns', 'limestone-toolkit'),
                    'options' => [
                        '1' => esc_html__('One', 'limestone-toolkit'),
                        '2' => esc_html__('Two', 'limestone-toolkit'),
                        '3' => esc_html__('Three', 'limestone-toolkit'),
                        '4' => esc_html__('Four', 'limestone-toolkit'),
                        '5' => esc_html__('Five', 'limestone-toolkit'),
                        '6' => esc_html__('Six', 'limestone-toolkit'),
                    ],
                    'default' => '4',
                    'desc'    => esc_html__('How many column should be shown per row?', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'product_loop_per_page',
                    'type'    => 'number',
                    'title'   => esc_html__('Product Per page', 'limestone-toolkit'),
                    'default' => 12,
                    'desc'    => esc_html__('How many products should be shown per page?', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'subheading',
                    'content' => esc_html__('Related Product', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'enable_related_product',
                    'type'    => 'switcher',
                    'title'   => esc_html__('Related Product', 'limestone-toolkit'),
                    'default' => true,
                ],

                [
                    'id'      => 'related_product_columns',
                    'type'    => 'button_set',
                    'title'   => esc_html__('Columns', 'limestone-toolkit'),
                    'options' => [
                        '1' => esc_html__('One', 'limestone-toolkit'),
                        '2' => esc_html__('Two', 'limestone-toolkit'),
                        '3' => esc_html__('Three', 'limestone-toolkit'),
                        '4' => esc_html__('Four', 'limestone-toolkit'),
                        '5' => esc_html__('Five', 'limestone-toolkit'),
                        '6' => esc_html__('Six', 'limestone-toolkit'),
                    ],
                    'default' => '4',
                    'desc'    => esc_html__('How many column should be shown per row?', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'related_product_per_page',
                    'type'    => 'number',
                    'title'   => esc_html__('Product Per page', 'limestone-toolkit'),
                    'default' => 4,
                    'desc'    => esc_html__('How many products should be shown per page?', 'limestone-toolkit'),
                ],
            ],
        ]);
    }

    /**
     * Color Options
     */
    public function color_scheme_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Color Scheme', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Color Scheme', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'primary_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Primary', 'limestone-toolkit'),
                    'default'  => '#ff8f26',
                    'subtitle' => esc_html__('Your main brand color. Used by most elements throughout the website.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #ff8f26', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'secondary_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Secondary', 'limestone-toolkit'),
                    'default'  => '#f07400',
                    'subtitle' => esc_html__('Your secondary brand color. Used mainly as hover color or by secondary elements.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #f07400', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'body_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Body', 'limestone-toolkit'),
                    'default'  => '#768492',
                    'subtitle' => esc_html__('A neutral white, easy to read color, used by all text elements.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #768492', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'headline_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Headline', 'limestone-toolkit'),
                    'default'  => '#000000',
                    'subtitle' => esc_html__('A white, contrasting color, used by all headlines in your website.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #000000', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'footer_text_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Footer Text', 'limestone-toolkit'),
                    'default'  => '#b5b5ba',
                    'subtitle' => esc_html__('A off white text color, used by all footer widget in your website.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #b5b5ba', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'border_color',
                    'type'     => 'color',
                    'title'    => esc_html__('Border', 'limestone-toolkit'),
                    'default'  => '#eaeaec',
                    'subtitle' => esc_html__('Generally used as common color for border etc.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #eaeaec', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'light_neutral',
                    'type'     => 'color',
                    'title'    => esc_html__('Light Neutral', 'limestone-toolkit'),
                    'default'  => '#f5f5f5',
                    'subtitle' => esc_html__('Generally used as background color light sections, gray background, elements etc.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #f5f5f5', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'white_neutral',
                    'type'     => 'color',
                    'title'    => esc_html__('White Neutral', 'limestone-toolkit'),
                    'default'  => '#ffffff',
                    'subtitle' => esc_html__('Generally used as background color for body, text color for hover elements etc.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #ffffff', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'dark_neutral',
                    'type'     => 'color',
                    'title'    => esc_html__('Dark Neutral', 'limestone-toolkit'),
                    'default'  => '#2a2c38',
                    'subtitle' => esc_html__('Generally used as background color for dark sections etc.', 'limestone-toolkit'),
                    'desc'     => esc_html__('Default: #2a2c38', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'custom_global_color',
                    'type'     => 'group',
                    'title'    => esc_html__('Add Global Color', 'limestone-toolkit'),
                    'subtitle' => esc_html__('If you want to add custom global color, you can add here. Those global will be elementor global color as well.', 'limestone-toolkit'),
                    'fields'   => [
                        [
                            'id'    => 'color_title',
                            'type'  => 'text',
                            'title' => esc_html__('Title', 'limestone-toolkit'),
                        ],
                        [
                            'id'    => 'color_value',
                            'type'  => 'color',
                            'title' => esc_html__('Color', 'limestone-toolkit'),
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Typography Options
     */
    public function typography_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Typography', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Typography', 'limestone-toolkit'),
                ],
                [
                    'id'                 => 'primary_font',
                    'type'               => 'typography',
                    'title'              => esc_html__('Primary Font', 'limestone-toolkit'),
                    'subtitle'           => esc_html__('The main font of your website. The most readable font, used by all text elements.', 'limestone-toolkit'),
                    'font_weight'        => true,
                    'font_style'         => true,
                    'extra_styles'       => true,
                    'font_size'          => false,
                    'line_height'        => false,
                    'letter_spacing'     => false,
                    'text_align'         => false,
                    'text_transform'     => false,
                    'color'              => false,
                    'backup_font_family' => false,
                    'subset'             => true,
                    'preview'            => false,
                ],
                [
                    'id'                 => 'secondary_font',
                    'type'               => 'typography',
                    'title'              => esc_html__('Secondary Font', 'limestone-toolkit'),
                    'subtitle'           => esc_html__('The secondary font of your website. Used by secondary headlines and smaller elements.', 'limestone-toolkit'),
                    'font_weight'        => true,
                    'font_style'         => true,
                    'extra_styles'       => true,
                    'font_size'          => false,
                    'line_height'        => false,
                    'letter_spacing'     => false,
                    'text_align'         => false,
                    'text_transform'     => false,
                    'color'              => false,
                    'backup_font_family' => false,
                    'subset'             => true,
                    'preview'            => false,
                ],
                [
                    'type'    => 'notice',
                    'style'   => 'info',
                    'content' => esc_html__('For better performance, it\'s recommended you limit typography to two font families.', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'body_typo_types',
                    'type'    => 'button_set',
                    'title'   => esc_html__('Body Typography', 'limestone-toolkit'),
                    'options' => [
                        'default-font' => esc_html__('Default', 'limestone-toolkit'),
                        'custom-font'  => esc_html__('Custom', 'limestone-toolkit'),
                    ],
                    'default' => 'default-font',
                ],
                [
                    'id'               => 'body_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Body', 'limestone-toolkit'),
                    'output'           => 'body',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'body_typo_types',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'      => 'heading_typo_type',
                    'type'    => 'button_set',
                    'title'   => esc_html__('Heading Typography', 'limestone-toolkit'),
                    'options' => [
                        'default-font' => esc_html__('Default', 'limestone-toolkit'),
                        'custom-font'  => esc_html__('Custom', 'limestone-toolkit'),
                    ],
                    'default' => 'default-font',
                ],
                [
                    'id'               => 'heading1_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 1', 'limestone-toolkit'),
                    'output'           => 'h1',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'               => 'heading2_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 2', 'limestone-toolkit'),
                    'output'           => 'h2',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'               => 'heading3_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 3', 'limestone-toolkit'),
                    'output'           => 'h3',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'               => 'heading4_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 4', 'limestone-toolkit'),
                    'output'           => 'h4',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'               => 'heading5_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 5', 'limestone-toolkit'),
                    'output'           => 'h5',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
                [
                    'id'               => 'heading6_typo',
                    'type'             => 'typography',
                    'title'            => esc_html__('Heading 6', 'limestone-toolkit'),
                    'output'           => 'h6',
                    'line_height_unit' => 'em',
                    'dependency'       => [
                        'heading_typo_type',
                        '==',
                        'custom-font',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Custom Script Options
     */
    public function custom_scrips_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Custom Scripts', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Custom Scripts', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'custom_header_scripts',
                    'type'     => 'code_editor',
                    'title'    => esc_html__('Js Code(Head)', 'limestone-toolkit'),
                    'settings' => [
                        'theme' => 'mbo',
                        'mode'  => 'javascript',
                    ],
                    'subtitle' => esc_html__('Add your custom js code here. Must Be type without script tag and valid code, It will insert the code to wp_head hook.
                    ', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'custom_footer_scripts',
                    'type'     => 'code_editor',
                    'title'    => esc_html__('Js Code(Footer)', 'limestone-toolkit'),
                    'settings' => [
                        'theme' => 'mbo',
                        'mode'  => 'javascript',
                    ],
                    'subtitle' => esc_html__('Add your custom js code here. Must Be type without script tag and valid code, It will insert the code to wp_footer hook.
                    ', 'limestone-toolkit'),
                ],
                [
                    'type'    => 'submessage',
                    'style'   => 'info',
                    'content' => esc_html__('You Can add also custom css in Appearance>Customize>Additional CSS', 'limestone-toolkit'),
                ],
            ],
        ]);
    }

    /**
     * Error Options
     */
    public function error_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('404 Page', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('404 Page', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'error_title',
                    'type'    => 'text',
                    'title'   => esc_html__('Title', 'limestone-toolkit'),
                    'default' => esc_html__('Oops! Nothing Was Found!', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'error_message',
                    'type'    => 'textarea',
                    'title'   => esc_html__('Message', 'limestone-toolkit'),
                    'default' => esc_html__('Sorry! page did not found. The page you are looking for does not exist or has been moved', 'limestone-toolkit'),
                ],
                [
                    'id'      => 'error_button_text',
                    'type'    => 'text',
                    'title'   => esc_html__('Error Button Text', 'limestone-toolkit'),
                    'default' => esc_html__('Go to Home', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'error_img',
                    'type'     => 'media',
                    'title'    => esc_html__('404 Illustration', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Upload OR Select a illustration for 404 page', 'limestone-toolkit'),
                    'library'  => 'image',
                    'url'      => false,
                    'default'  => [
                        'url'       => LT_THEME_ASSETS . '/img/404-illustration.png',
                        'thumbnail' => LT_THEME_ASSETS . '/img/404-illustration.png',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Maintenance Options
     */
    public function maintenance_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Maintenance Mode', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Maintenance Mode', 'limestone-toolkit'),
                ],
                [
                    'id'       => 'maintenance_mode',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Maintenance Mode', 'limestone-toolkit'),
                    'subtitle' => esc_html__('Enable maintenance mode top your website.', 'limestone-toolkit'),
                    'options'  => [
                        'enabled'  => esc_html__('Enable', 'limestone-toolkit'),
                        'disabled' => esc_html__('Disable', 'limestone-toolkit'),
                    ],
                    'default'  => 'disabled',
                ],
                [
                    'id'          => 'maintenance_page',
                    'type'        => 'select',
                    'title'       => esc_html__('Maintenance Page', 'limestone-toolkit'),
                    'placeholder' => esc_html__('Default', 'limestone-toolkit'),
                    'options'     => 'pages',
                    'dependency'  => ['maintenance_mode', '==', 'enabled'],
                ],
                [
                    'id'         => 'maintenance_title',
                    'type'       => 'text',
                    'title'      => esc_html__('Maintenance Title', 'limestone-toolkit'),
                    'default'    => esc_html__('The site is currently down for maintenance', 'limestone-toolkit'),
                    'dependency' => [
                        ['maintenance_mode', '==', 'enabled'],
                        ['maintenance_page', '==', ''],
                    ],
                ],
                [
                    'id'         => 'maintenance_subtitle',
                    'type'       => 'textarea',
                    'title'      => esc_html__('Maintenance Subtitle', 'limestone-toolkit'),
                    'default'    => esc_html__('We apologize for any inconvenience caused', 'limestone-toolkit'),
                    'dependency' => [
                        ['maintenance_mode', '==', 'enabled'],
                        ['maintenance_page', '==', ''],
                    ],
                ],
                [
                    'id'         => 'maintenance_img',
                    'type'       => 'media',
                    'title'      => esc_html__('Maintenance Img', 'limestone-toolkit'),
                    'subtitle'   => esc_html__('Upload OR Select a illustration for maintenance page', 'limestone-toolkit'),
                    'library'    => 'image',
                    'url'        => false,
                    'default'    => [
                        'url'       => LT_THEME_ASSETS . '/img/maintenance.png',
                        'thumbnail' => LT_THEME_ASSETS . '/img/maintenance.png',
                    ],
                    'dependency' => [
                        ['maintenance_mode', '==', 'enabled'],
                        ['maintenance_page', '==', ''],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Backup Options
     */
    public function backup_section()
    {
        CSF::createSection($this->options_prefix, [
            'title'  => esc_html__('Backup', 'limestone-toolkit'),
            'fields' => [
                [
                    'type'    => 'heading',
                    'content' => esc_html__('Backup', 'limestone-toolkit'),
                ],
                [
                    'type' => 'backup',
                ],
            ],
        ]);
    }

    /**
     * Add custom color palette
     */
    public function custom_color_palette()
    {
        $colors = Limestone_Helper::get_default_colors();

        $new_color = [];

        foreach ($colors as $color) {
            array_push($new_color, $color['value']);
        }

        return $new_color;
    }

    public function add_dashboard_banner()
    {
        Limestone_Admin_Panel::render_heading();
    }
}

Limestone_Theme_Options::instance()->initialize();
