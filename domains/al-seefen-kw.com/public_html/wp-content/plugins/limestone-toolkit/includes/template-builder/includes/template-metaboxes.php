<?php
namespace LimestoneToolkit\TemplateBuilder;

use CSF;

defined( 'ABSPATH' ) || exit;

class Template_Metaboxes {

    protected static $instance = null;
    private $prefix            = 'limestone_template_meta';

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize() {
        if ( ! class_exists( 'CSF' ) ) {
            return;
        }

        $this->init_metaboxes();
    }

    public function init_metaboxes() {
        CSF::createMetabox( $this->prefix, [
            'title'        => esc_html__( 'Template Settings', 'limestone-toolkit' ),
            'post_type'    => 'limestone_template',
            'show_restore' => true,
            'theme'        => 'dark',
            'data_type'    => 'unserialize',
        ] );

        CSF::createSection( $this->prefix, [
            'fields' => [
                [
                    'id'     => 'limestone_tb_settings',
                    'type'   => 'fieldset',
                    'title'  => esc_html__( 'Common Settings', 'limestone-toolkit' ),
                    'fields' => [
                        [
                            'id'          => 'template_type',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Template Type', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Type', 'limestone-toolkit' ),
                            'options'     => [
                                'header'    => esc_html__( 'Header', 'limestone-toolkit' ),
                                'footer'    => esc_html__( 'Footer', 'limestone-toolkit' ),
                                'block'     => esc_html__( 'Block', 'limestone-toolkit' ),
                                'popup'     => esc_html__( 'Popup', 'limestone-toolkit' ),
                                'offcanvas' => esc_html__( 'OffCanvas', 'limestone-toolkit' ),
                            ],
                            'default'     => 'block',
                        ],
                        [
                            'id'         => 'popup_width',
                            'type'       => 'select',
                            'title'      => esc_html__( 'Popup Width', 'limestone-toolkit' ),
                            'subtitle'   => esc_html__( 'Select or type a value (PX)', 'limestone-toolkit' ),
                            'options'    => [
                                'full'   => esc_html__( 'Full', 'limestone-toolkit' ),
                                'custom' => esc_html__( 'Custom', 'limestone-toolkit' ),
                            ],
                            'default'    => 'custom',
                            'dependency' => ['template_type', '==', 'popup'],
                        ],
                        [
                            'id'         => 'set_popup_width',
                            'type'       => 'dimensions',
                            'title'      => esc_html__( 'Popup Width', 'limestone-toolkit' ),
                            'default'    => [
                                'width' => '820',
                            ],
                            'height'     => false,
                            'units'      => ['px'],
                            'show_units' => false,
                            'dependency' => ['template_type|popup_width', '==|==', 'popup|custom'],
                        ],
                        [
                            'id'         => 'popup_height',
                            'type'       => 'select',
                            'title'      => esc_html__( 'Popup Height', 'limestone-toolkit' ),
                            'subtitle'   => esc_html__( 'Set the popup max height.', 'limestone-toolkit' ),
                            'options'    => [
                                'fit_content' => esc_html__( 'Fit Content', 'limestone-toolkit' ),
                                'full'        => esc_html__( 'Full', 'limestone-toolkit' ),
                                'custom'      => esc_html__( 'Custom', 'limestone-toolkit' ),
                            ],
                            'default'    => 'fit_content',
                            'dependency' => ['template_type', '==', 'popup'],
                        ],
                        [
                            'id'         => 'set_popup_height',
                            'type'       => 'dimensions',
                            'title'      => esc_html__( 'Height', 'limestone-toolkit' ),
                            'default'    => [
                                'height' => '520',
                            ],
                            'width'      => false,
                            'units'      => ['px'],
                            'show_units' => false,
                            'dependency' => ['template_type|popup_height', '==|==', 'popup|custom'],
                        ],
                        [
                            'id'         => 'popup_position',
                            'type'       => 'select',
                            'title'      => esc_html__( 'Popup Position', 'limestone-toolkit' ),
                            'subtitle'   => esc_html__( 'Choose the popup position on page.', 'limestone-toolkit' ),
                            'options'    => [
                                'center-center' => esc_html__( 'Center Center', 'limestone-toolkit' ),
                                'center-left'   => esc_html__( 'Center Left', 'limestone-toolkit' ),
                                'center-right'  => esc_html__( 'Center Right', 'limestone-toolkit' ),
                                'bottom-center' => esc_html__( 'Bottom Center', 'limestone-toolkit' ),
                                'top-center'    => esc_html__( 'Top Center', 'limestone-toolkit' ),
                                'bottom-left'   => esc_html__( 'Bottom Left', 'limestone-toolkit' ),
                                'top-left'      => esc_html__( 'Top Left', 'limestone-toolkit' ),
                                'bottom-right'  => esc_html__( 'Bottom Right', 'limestone-toolkit' ),
                                'top-right'     => esc_html__( 'Top Right', 'limestone-toolkit' ),
                            ],
                            'default'    => 'center-center',
                            'dependency' => ['template_type', '==', 'popup'],
                        ],
						[
                            'id'         => 'popup_bg_color',
                            'type'       => 'color',
                            'title'      => esc_html__( 'Popup Background Color', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'default'    => '#ffffff',
                        ],
                        [
                            'id'         => 'popup_overly_color',
                            'type'       => 'color',
                            'title'      => esc_html__( 'Popup Overly Color', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'default'    => 'rgba(0, 0, 0, 0.5)',
                        ],
                        [
                            'id'         => 'popup_close_color',
                            'type'       => 'color',
                            'title'      => esc_html__( 'Popup Close Color', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'default'    => '#fb2614',
                        ],
                        [
                            'id'         => 'popup_close_bg',
                            'type'       => 'color',
                            'title'      => esc_html__( 'Popup Close Color', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'default'    => '#ffffff',
                        ],
                        [
                            'id'         => 'popup_close_size',
                            'type'       => 'dimensions',
                            'title'      => esc_html__( 'Popup Close Size', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'units'      => ['px'],
                            'default'    => [
                                'width'  => '40',
                                'height' => '40',
                            ],
                            'show_units' => false,
                        ],
                        [
                            'id'         => 'popup_close_radius',
                            'type'       => 'number',
                            'title'      => esc_html__( 'Popup Close Radius', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                        ],
                        [
                            'id'         => 'popup_delay',
                            'type'       => 'number',
                            'title'      => esc_html__( 'Popup Delay', 'limestone-toolkit' ),
                            'dependency' => ['template_type', '==', 'popup'],
                            'default'    => 3,
                            'subtitle'   => esc_html__( 'Show when page is loaded (Second).', 'limestone-toolkit' ),
                        ],
                        [
                            'id'         => 'offcanvas_width',
                            'type'       => 'dimensions',
                            'title'      => esc_html__( 'Width', 'limestone-toolkit' ),
                            'height'     => false,
                            'units'      => ['px'],
                            'default'    => [
                                'width' => '420',
                            ],
                            'show_units' => false,
                            'dependency' => ['template_type', '==', 'offcanvas'],
                        ],
                    ],
                ],
                [
                    'id'           => 'limestone_tb_include',
                    'type'         => 'repeater',
                    'title'        => esc_html__( 'Display On', 'limestone-toolkit' ),
                    'subtitle'     => esc_html__( 'Select the locations where this item should be visible.', 'limestone-toolkit' ),
                    'button_title' => esc_html__( 'Add Display Rule', 'limestone-toolkit' ),
                    'dependency'   => ['template_type', 'any', 'header,footer,popup'],
                    'fields'       => [
                        [
                            'type'    => 'subheading',
                            'content' => esc_html__( 'Define Rule', 'limestone-toolkit' ),
                        ],
                        [
                            'id'      => 'rule',
                            'type'    => 'select',
                            'title'   => esc_html__( 'Display on', 'limestone-toolkit' ),
                            'options' => [
                                'entire_website'     => esc_html__( 'Entire Website', 'limestone-toolkit' ),
                                'all_pages'          => esc_html__( 'All Pages', 'limestone-toolkit' ),
                                'front_page'         => esc_html__( 'Front Page', 'limestone-toolkit' ),
                                'post_page'          => esc_html__( 'Post Page', 'limestone-toolkit' ),
                                'post_details'       => esc_html__( 'Post Details', 'limestone-toolkit' ),
                                'all_archive'        => esc_html__( 'All Archive', 'limestone-toolkit' ),
                                'date_archive'       => esc_html__( 'Date Archive', 'limestone-toolkit' ),
                                'author_archive'     => esc_html__( 'Author Archive', 'limestone-toolkit' ),
                                'search_page'        => esc_html__( 'Search Page', 'limestone-toolkit' ),
                                '404_page'           => esc_html__( '404 Page', 'limestone-toolkit' ),
                                'specific_pages'     => esc_html__( 'Specific Pages', 'limestone-toolkit' ),
                                'specific_posts'     => esc_html__( 'Specific Posts', 'limestone-toolkit' ),
                                'shop_page'          => esc_html__( 'Shop Page', 'limestone-toolkit' ),
                                'product_details'    => esc_html__( 'Product Details', 'limestone-toolkit' ),
                                'specific_products'  => esc_html__( 'Specific Products', 'limestone-toolkit' ),
                                'portfolio_details'  => esc_html__( 'Portfolio Details', 'limestone-toolkit' ),
                                'specific_portfolio' => esc_html__( 'Specific Portfolio', 'limestone-toolkit' ),
                            ],
                        ],
                        [
                            'id'          => 'page_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Pages', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Pages', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'pages',
                            'dependency'  => ['rule', '==', 'specific_pages'],
                        ],
                        [
                            'id'          => 'posts_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Posts', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Posts', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'posts',
                            'dependency'  => ['rule', '==', 'specific_posts'],
                        ],
                        [
                            'id'          => 'product_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Products', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Products', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'post',
                            'query_args'  => [
                                'post_type' => 'product',
                            ],
                            'dependency'  => ['rule', '==', 'specific_products'],
                        ],
                        [
                            'id'          => 'portfolio_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Portfolio', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Portfolio', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'post',
                            'query_args'  => [
                                'post_type' => 'limestone_portfolio',
                            ],
                            'dependency'  => ['rule', '==', 'specific_portfolio'],
                        ],
                    ],
                ],
                [
                    'id'           => 'limestone_tb_exclude',
                    'type'         => 'repeater',
                    'title'        => esc_html__( 'Hide On', 'limestone-toolkit' ),
                    'subtitle'     => esc_html__( 'Select the locations where this item should be visible.', 'limestone-toolkit' ),
                    'button_title' => esc_html__( 'Add Hide Rule', 'limestone-toolkit' ),
                    'dependency'   => ['template_type', 'any', 'header,footer,popup'],
                    'fields'       => [
                        [
                            'type'    => 'subheading',
                            'content' => esc_html__( 'Hide Rule', 'limestone-toolkit' ),
                        ],
                        [
                            'id'      => 'rule',
                            'type'    => 'select',
                            'title'   => esc_html__( 'Hide on', 'limestone-toolkit' ),
                            'options' => [
                                'entire_website'     => esc_html__( 'Entire Website', 'limestone-toolkit' ),
                                'all_pages'          => esc_html__( 'All Pages', 'limestone-toolkit' ),
                                'front_page'         => esc_html__( 'Front Page', 'limestone-toolkit' ),
                                'post_page'          => esc_html__( 'Post Page', 'limestone-toolkit' ),
                                'post_details'       => esc_html__( 'Post Details', 'limestone-toolkit' ),
                                'all_archive'        => esc_html__( 'All Archive', 'limestone-toolkit' ),
                                'date_archive'       => esc_html__( 'Date Archive', 'limestone-toolkit' ),
                                'author_archive'     => esc_html__( 'Author Archive', 'limestone-toolkit' ),
                                'search_page'        => esc_html__( 'Search Page', 'limestone-toolkit' ),
                                '404_page'           => esc_html__( '404 Page', 'limestone-toolkit' ),
                                'specific_pages'     => esc_html__( 'Specific Pages', 'limestone-toolkit' ),
                                'specific_posts'     => esc_html__( 'Specific Posts', 'limestone-toolkit' ),
                                'shop_page'          => esc_html__( 'Shop Page', 'limestone-toolkit' ),
                                'product_details'    => esc_html__( 'Product Details', 'limestone-toolkit' ),
                                'specific_products'  => esc_html__( 'Specific Products', 'limestone-toolkit' ),
                                'portfolio_details'  => esc_html__( 'Portfolio Details', 'limestone-toolkit' ),
                                'specific_portfolio' => esc_html__( 'Specific Portfolio', 'limestone-toolkit' ),
                            ],
                        ],
                        [
                            'id'          => 'page_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Pages', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Pages', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'pages',
                            'dependency'  => ['rule', '==', 'specific_pages'],
                        ],
                        [
                            'id'          => 'posts_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Posts', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Posts', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'posts',
                            'dependency'  => ['rule', '==', 'specific_posts'],
                        ],
                        [
                            'id'          => 'product_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Products', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Products', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'post',
                            'query_args'  => [
                                'post_type' => 'product',
                            ],
                            'dependency'  => ['rule', '==', 'specific_products'],
                        ],
                        [
                            'id'          => 'portfolio_ids',
                            'type'        => 'select',
                            'title'       => esc_html__( 'Select Portfolio', 'limestone-toolkit' ),
                            'placeholder' => esc_html__( 'Select Portfolio', 'limestone-toolkit' ),
                            'chosen'      => true,
                            'ajax'        => true,
                            'multiple'    => true,
                            'sortable'    => true,
                            'options'     => 'post',
                            'query_args'  => [
                                'post_type' => 'limestone_portfolio',
                            ],
                            'dependency'  => ['rule', '==', 'specific_portfolio'],
                        ],
                    ],
                ],
            ],
        ] );
    }
}

Template_Metaboxes::instance()->initialize();