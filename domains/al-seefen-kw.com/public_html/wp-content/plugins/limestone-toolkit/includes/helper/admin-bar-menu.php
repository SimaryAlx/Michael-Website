<?php
namespace LimestoneToolkit\Helper;

defined( 'ABSPATH' ) || exit;

/**
 * Limestone Admin Bar Menu
 */
class Limestone_Admin_Bar_Menu {
    protected static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize() {
        add_action( 'admin_bar_menu', [$this, 'add_admin_bar_menu'], 99 );
    }

    /**
     * Add Nav to admin bar
     *
     * @return void
     */
    public function add_admin_bar_menu( $admin_bar ) {
        $admin_bar->add_menu( [
            'id'    => 'limestone-menu-item',
            'title' => __( 'Limestone', 'limestone-toolkit' ),
            'href'  => get_site_url( null, 'wp-admin/admin.php?page=limestone_dashboard' ),
            'meta'  => [
                'title'  => __( 'Limestone', 'limestone-toolkit' ),
                'target' => '_self',
            ],
        ] );

        $admin_bar->add_menu( [
            'parent' => 'limestone-menu-item',
            'id'     => 'limestone-welcome',
            'title'  => __( 'Welcome', 'limestone-toolkit' ),
            'href'   => get_site_url( null, 'wp-admin/admin.php?page=limestone_dashboard' ),
            'meta'   => [
                'title'  => __( 'Welcome', 'limestone-toolkit' ),
                'target' => '_self',
            ],
        ] );

        $admin_bar->add_menu( [
            'parent' => 'limestone-menu-item',
            'id'     => 'limestone-theme-option',
            'title'  => __( 'Theme Options', 'limestone-toolkit' ),
            'href'   => get_site_url( null, 'wp-admin/admin.php?page=limestone_options' ),
            'meta'   => [
                'title'  => __( 'Theme Options', 'limestone-toolkit' ),
                'target' => '_self',
            ],
        ] );

        $admin_bar->add_menu( [
            'parent' => 'limestone-menu-item',
			'id'     => 'limestone-help-center',
            'title'  => __( 'Help Center', 'limestone-toolkit' ),
            'href'   => get_site_url( null, 'wp-admin/admin.php?page=limestone_help_center' ),
            'meta'   => [
                'title'  => __( 'Help Center', 'limestone-toolkit' ),
                'target' => '_self',
            ],
        ] );
    }
}

Limestone_Admin_Bar_Menu::instance()->initialize();