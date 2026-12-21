<?php
/**
 * Required Plugin for Limestone theme
 *
 * @package Limestone
 */

if (  ! defined( 'ABSPATH' ) ) {
    exit( 'No direct script access allowed' );
}

add_action( 'tgmpa_register', 'limestone_register_required_plugins' );
function limestone_register_required_plugins() {
    $plugins = [
        [
            'name'     => esc_html__( 'Elementor Website Builder', 'limestone' ),
            'slug'     => 'elementor',
            'required' => true,
            'version'  => '3.12',
        ],
        [
            'name'     => esc_html__( 'Limestone Toolkit', 'limestone' ),
            'slug'     => 'limestone-toolkit',
            'source'   => lIMESTONE_INCLUDES . '/library/plugins/limestone-toolkit.zip',
            'required' => true,
            'version'  => '1.0.4',
        ],
        [
            'name'     => esc_html__( 'MetForm', 'limestone' ),
            'slug'     => 'metform',
            'required' => false,
        ],
        [
            'name'     => esc_html__( 'WooCommerce', 'limestone' ),
            'slug'     => 'woocommerce',
            'required' => false,
        ],
        [
            'name'     => esc_html__( 'One Click Demo Import', 'limestone' ),
            'slug'     => 'one-click-demo-import',
            'required' => false,
        ],
    ];

    $config = [
        'id'           => 'limestone_theme_plugins',
        'default_path' => '',
        'menu'         => 'limestone_required_plugins',
        'parent_slug'  => 'limestone_dashboard',
        'capability'   => 'manage_options',
        'has_notices'  => true,
        'dismissable'  => true,
        'dismiss_msg'  => '',
        'is_automatic' => false,
        'message'      => '',
        'strings'      => [
            'menu_title' => esc_html__( 'Required Plugins', 'limestone' ),
            'page_title' => esc_html__( 'Required Plugins', 'limestone' ),
        ],
    ];

    tgmpa( $plugins, $config );
}
