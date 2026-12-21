<?php
namespace LimestoneToolkit\ElementorAddon\Helper;

if (  ! defined( 'ABSPATH' ) ) {
    exit( 'No direct script access allowed' );
}

class Icons_Manager {

    public function __construct() {
        add_filter( 'elementor/icons_manager/additional_tabs', [$this, 'add_icons_tab'] );
    }

    public function add_icons_tab( $tabs ) {
        $icon_css = get_template_directory_uri() . '/assets/vendor/flaticon/style.min.css';

        $tabs['limestone-flaticon'] = [
            'name'          => 'limestone-flaticon',
            'label'         => esc_html__( 'Limestone Icons', 'limestone-toolkit' ),
            'url'           => $icon_css,
            'prefix'        => 'flaticon-',
            'displayPrefix' => 'flaticon',
            'labelIcon'     => 'far fa-folder-open',
            'ver'           => '1.0',
            'icons'         => $this->icon_list(),
            'native'        => true,
        ];
        return $tabs;
    }

    /**
     * Get a list of happy icons
     *
     * @return array
     */
    public function icon_list() {
        $icons = [
            'envelope',
            'levels',
            'levels-1',
            'building',
            'flash',
            'house',
            'square',
            'square-1',
            'circle',
            'circle-1',
            'left-arrow',
            'right-arrow',
            'excavator',
            'sketch',
            'engineer',
            'maintenance',
            'trophy',
            'customer-support',
            'prototype',
            'manufacture',
            'process',
            'stairs',
            'brick-wall',
            'blueprint',
            'architecture',
            'welding',
            'worker',
            'data',
            'phone',
            'machine-milling',
            'construction',
            'construction-machine',
            'architecture-1',
            'hamburger',
            'wrench',
            'power-plant',
            'excavator-1',
            'concrete-mixer',
            'loader',
            'helmet',
            'curve',
            'architect',
            'menu',
            'plumber',
            'planing',
            'open',
            'engineering',
            'wrench-1',
            'tools',
            'geometrical-shapes',
            'construction-worker',
            'shape',
            'mechanic',
            'concrete-mixer-1',
            'software-development',
            'labor-day',
            'backhoe',
            'labor-day-1',
            'architectural',
            'maintenance-1',
            'check-mark',
            'home',
            'software-engineering',
            'hard-hat',
            'moving',
            'home-1',
            'favorites',
            'right-quote',
            'quote',
            'quote-1',
            'quote-2',
            'drafting',
            'under-construction',
            'map',
            'industrial-park',
            'roof',
            'theodolite',
            'friendship',
            'manufacturing',
            'menu-1',
            'menu-2',
            'menu-3',
            'menu-4',
            'more',
            'more-1',
            'dots',
            'engineer-1',
            'engineer-2',
            'power-shovel',
            'search-engine',
        ];

        return $icons;
    }
}

new Icons_Manager();