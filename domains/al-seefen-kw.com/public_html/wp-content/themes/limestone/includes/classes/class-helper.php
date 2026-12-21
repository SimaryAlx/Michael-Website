<?php

namespace LimestoneTheme\Classes;

defined( 'ABSPATH' ) || exit;

/**
 * Initial Helper functions for this theme.
 */
class Limestone_Helper {

	/**
	 * Get Theme options
	 *
	 * @param  string  $option  option ID
	 * @param  mixed|null  $default
	 *
	 * @return mixed|null
	 */
	public static function get_option( $option, $default = null ) {
		$options = get_option( 'limestone_options' );

		return ( isset( $options[ $option ] ) ) ? $options[ $option ] : $default;
	}

	/**
	 * Get a meta options
	 *
	 * @param  string  $prefix_key  meta unique slug
	 * @param  string  $meta_key  meta slug
	 * @param  mixed|null  $default  set a default value
	 * @param  int  $id  post id
	 *
	 * @return mixed|null
	 */
	public static function get_meta( $prefix_key, $meta_key, $default = null, $id = '' ) {
		if ( ! $id ) {
			$id = get_the_ID();
		}

		$meta_boxes = get_post_meta( $id, $prefix_key, true );

		return ( isset( $meta_boxes[ $meta_key ] ) ) ? $meta_boxes[ $meta_key ] : $default;
	}

	/**
	 * Check if this Page created with elementor
	 *
	 * @return boolean
	 */
	public static function is_elementor_page() {
		global $post;
		$is_elementor = false;

		if ( \class_exists( '\Elementor\Plugin' ) ) {
			$is_elementor = \Elementor\Plugin::$instance->documents->get( $post->ID )->is_built_with_elementor();
		}

		return $is_elementor;
	}

	/**
	 * Get content layout
	 *
	 * @return string
	 */
	public static function site_layout() {
		$layout = self::get_option( 'site_layout', 'full-width' );

		if ( is_page() ) {
			$page_layout = self::get_meta( 'limestone_page_meta', 'site_layout', 'default' );

			if ( 'default' !== $page_layout ) {
				$layout = $page_layout;
			}
		} elseif ( is_single() && 'limestone_portfolio' === get_post_type() ) {
			$portfolio_layout = self::get_meta( 'limestone_portfolio_meta', 'portfolio_details_layout', 'default' );

			if ( 'default' !== $portfolio_layout ) {
				$layout = $portfolio_layout;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_layout = self::get_meta( 'limestone_product_meta', 'product_details_layout', 'default' );

			if ( 'default' !== $product_layout ) {
				$layout = $product_layout;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_layout = self::get_meta( 'limestone_post_meta', 'post_details_layout', 'default' );

			if ( 'default' !== $post_layout ) {
				$layout = $post_layout;
			}
		}

		return $layout;
	}

	/**
	 * Get Content Sidebar
	 *
	 * @return string
	 */
	public static function content_sidebar() {
		$sidebar = 'right-sidebar';

		if ( is_page() ) {
			$sidebar = 'no-sidebar';
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$sidebar      = self::get_option( 'blog_details_sidebar', 'right-sidebar' );
			$post_sidebar = self::get_meta( 'limestone_post_meta', 'post_details_sidebar', 'default' );

			if ( 'default' !== $post_sidebar ) {
				$sidebar = $post_sidebar;
			}
		} elseif ( ! is_page() ) {
			$sidebar = self::get_option( 'blog_archive_sidebar', 'right-sidebar' );
		}

		if ( ! is_active_sidebar( 'primary_sidebar' ) ) {
			$sidebar = 'no-sidebar';
		}

		return $sidebar;
	}

	/**
	 * Get container classes
	 *
	 * @return void
	 */
	public static function container() {
		$classes = [ 'container' ];

		if ( is_page() ) {
			if ( self::is_elementor_page() ) {
				$classes[] = 'container-elementor';
			} else {
				$classes[] = 'container-gap';
			}
		} elseif ( is_single() && 'limestone_portfolio' == get_post_type() ) {
			if ( self::is_elementor_page() ) {
				$classes[] = 'container-elementor';
			} else {
				$classes[] = 'container-gap';
			}
		} elseif ( is_archive() && is_post_type_archive( 'limestone_portfolio' ) ) {
			$classes[] = 'container-gap no-sidebar';
		} elseif ( ( is_archive() || is_single() ) && 'product' == get_post_type() ) {
			$classes[] = 'container-gap no-sidebar';
		} else {
			$classes[] = 'container-gap';

			if ( 'left-sidebar' === self::content_sidebar() ) {
				$classes[] = 'have-sidebar left-sidebar';
			} elseif ( 'right-sidebar' === self::content_sidebar() ) {
				$classes[] = 'have-sidebar right-sidebar';
			} elseif ( 'no-sidebar' === self::content_sidebar() ) {
				$classes[] = 'no-sidebar';
			}
		}

		echo esc_attr( implode( ' ', $classes ) );
	}

	/**
	 * Check Default header
	 *
	 * @return string
	 */
	public static function check_default_header() {
		$default_header = self::get_option( 'default_header', 'enabled' );

		if ( is_page() ) {
			$page_default_header = self::get_meta( 'limestone_page_meta', 'page_default_header', 'default' );

			if ( 'default' !== $page_default_header ) {
				$default_header = $page_default_header;
			}
		} elseif ( is_single() && 'limestone_portfolio' === get_post_type() ) {
			$portfolio_default_header = self::get_meta( 'limestone_portfolio_meta', 'portfolio_default_header',
				'default' );

			if ( 'default' !== $portfolio_default_header ) {
				$default_header = $portfolio_default_header;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_default_header = self::get_meta( 'limestone_product_meta', 'product_default_header', 'default' );

			if ( 'default' !== $product_default_header ) {
				$default_header = $product_default_header;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_default_header = self::get_meta( 'limestone_post_meta', 'post_default_header', 'default' );

			if ( 'default' !== $post_default_header ) {
				$default_header = $post_default_header;
			}
		}

		return $default_header;
	}

	/**
	 * Check Default Footer
	 *
	 * @return string
	 */
	public static function check_default_footer() {
		$default_footer = self::get_option( 'default_footer', 'enabled' );

		if ( is_page() ) {
			$page_default_footer = self::get_meta( 'limestone_page_meta', 'page_default_footer', 'default' );

			if ( 'default' !== $page_default_footer ) {
				$default_footer = $page_default_footer;
			}
		} elseif ( is_single() && 'limestone_portfolio' === get_post_type() ) {
			$portfolio_default_footer = self::get_meta( 'limestone_portfolio_meta', 'portfolio_default_footer',
				'default' );

			if ( 'default' !== $portfolio_default_footer ) {
				$default_footer = $portfolio_default_footer;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_default_footer = self::get_meta( 'limestone_product_meta', 'product_default_footer', 'default' );

			if ( 'default' !== $product_default_footer ) {
				$default_footer = $product_default_footer;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_default_footer = self::get_meta( 'limestone_post_meta', 'post_default_footer', 'default' );

			if ( 'default' !== $post_default_footer ) {
				$default_footer = $post_default_footer;
			}
		}

		return $default_footer;
	}

	/**
	 * Set Theme Default Colors
	 *
	 * @return array
	 */
	public static function get_default_colors() {
		$colors = [];

		$primary_color     = self::get_option( 'primary_color', '' );
		$secondary_color   = self::get_option( 'secondary_color', '' );
		$headline_color    = self::get_option( 'headline_color', '' );
		$footer_text_color = self::get_option( 'footer_text_color', '' );
		$body_color        = self::get_option( 'body_color', '' );
		$border_color      = self::get_option( 'border_color', '' );
		$dark_neutral      = self::get_option( 'dark_neutral', '' );
		$light_neutral     = self::get_option( 'light_neutral', '' );
		$white_neutral     = self::get_option( 'white_neutral', '' );

		$colors[ 'limestone_primary' ] = [
			'slug'  => 'limestone-primary-color',
			'title' => esc_html__( 'Limestone Primary Color', 'limestone' ),
			'value' => ! empty( $primary_color ) ? $primary_color : '#ff8f26',
		];

		$colors[ 'limestone_secondary' ] = [
			'slug'  => 'limestone-secondary-color',
			'title' => esc_html__( 'Limestone Secondary Color', 'limestone' ),
			'value' => ! empty( $secondary_color ) ? $secondary_color : '#f07400',
		];

		$colors[ 'limestone_body' ] = [
			'slug'  => 'limestone-body-color',
			'title' => esc_html__( 'Limestone Body Color', 'limestone' ),
			'value' => ! empty( $body_color ) ? $body_color : '#768492;',
		];

		$colors[ 'limestone_headline' ] = [
			'slug'  => 'limestone-headline-color',
			'title' => esc_html__( 'Limestone Headline Color', 'limestone' ),
			'value' => ! empty( $headline_color ) ? $headline_color : '#000000',
		];

		$colors[ 'footer_text_color' ] = [
			'slug'  => 'limestone-footer-color',
			'title' => esc_html__( 'Limestone Footer Color', 'limestone' ),
			'value' => ! empty( $footer_text_color ) ? $footer_text_color : '#b5b5ba',
		];

		$colors[ 'limestone_border' ] = [
			'slug'  => 'limestone-border-color',
			'title' => esc_html__( 'Limestone Border Color', 'limestone' ),
			'value' => ! empty( $border_color ) ? $border_color : '#eaeaec',
		];

		$colors[ 'light_neutral' ] = [
			'slug'  => 'limestone-light-neutral',
			'title' => esc_html__( 'Limestone Light Neutral', 'limestone' ),
			'value' => ! empty( $light_neutral ) ? $light_neutral : '#f5f5f5',
		];

		$colors[ 'white_neutral' ] = [
			'slug'  => 'limestone-white-neutral',
			'title' => esc_html__( 'Limestone White Neutral', 'limestone' ),
			'value' => ! empty( $white_neutral ) ? $white_neutral : '#ffffff',
		];

		$colors[ 'dark_neutral' ] = [
			'slug'  => 'limestone-dark-neutral',
			'title' => esc_html__( 'Limestone Dark Neutral', 'limestone' ),
			'value' => ! empty( $dark_neutral ) ? $dark_neutral : '#2a2c38',
		];

		return $colors;
	}

	/**
	 * Get theme Global Color
	 *
	 * @return array
	 */
	public static function get_global_colors() {
		$colors = self::get_default_colors();

		// Add Custom Global Color
		$custom_colors = self::get_option( 'custom_global_color', [] );

		if ( is_array( $custom_colors ) && ! empty( $custom_colors ) ) {
			foreach ( $custom_colors as $index => $custom_color ) {
				if ( $custom_color[ 'color_value' ] ) {
					$color_index = $index + 1;
					$color_slug  = 'limestone_custom_color_' . $color_index;

					$colors[ $color_slug ] = [
						'slug'  => 'limestone-custom-color-' . $color_index,
						'title' => esc_html( $custom_color[ 'color_title' ] ),
						'value' => $custom_color[ 'color_value' ],
					];
				}
			}
		}

		return $colors;
	}

	/**
	 * Get Elementor content for display
	 *
	 * @param  int  $content_id
	 *
	 * @return string
	 */
	public static function get_elementor_content( $content_id ) {
		$content = '';

		if ( \class_exists( '\Elementor\Plugin' ) ) {
			$elementor_instance = \Elementor\Plugin::instance();
			$content            = $elementor_instance->frontend->get_builder_content_for_display( $content_id );
		}

		return $content;
	}

	/**
	 * Undocumented function
	 *
	 * @param  string  $name  Svg Icon Name
	 *
	 * @return false|string
	 */
	public static function render_svg_icon( $name ) {
		$icon_path = lIMESTONE_PATH . "/assets/svg/{$name}.svg";

		if ( ! file_exists( $icon_path ) ) {
			return false;
		}

		ob_start();

		include $icon_path;

		return ob_get_clean();
	}

	/**
	 * Back to Top
	 *
	 * @return string
	 */
	public static function site_back_to_top() {
		$back_to_top = self::get_option( 'back_to_top', 'enabled' );

		if ( is_page() ) {
			$back_to_top_page = self::get_meta( 'limestone_page_meta', 'back_to_top_page', 'default' );

			if ( 'default' !== $back_to_top_page ) {
				$back_to_top = $back_to_top_page;
			}
		}

		return $back_to_top;
	}

	/**
	 * Check Page Grid Line
	 *
	 * @return string
	 */
	public static function site_grid_line() {
		$site_grid_lone = self::get_option( 'site_grid_line', 'enabled' );

		if ( is_page() ) {
			$page_grid_line = self::get_meta( 'limestone_page_meta', 'page_grid_line', 'default' );

			if ( 'default' !== $page_grid_line ) {
				$site_grid_lone = $page_grid_line;
			}
		}

		return $site_grid_lone;
	}
}