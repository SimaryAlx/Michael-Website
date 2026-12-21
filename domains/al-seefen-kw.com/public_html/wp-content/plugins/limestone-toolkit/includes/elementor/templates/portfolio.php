<?php

namespace LimestoneToolkit\ElementorAddon\Templates;

use Elementor\Icons_Manager;
use WP_Query;

defined('ABSPATH') || exit;

/**
 * Portfolio Template
 */
class Portfolio_Template
{
    /**
     * Render Template
     *
     * @param array $settings
     * @return void
     */
    public function render($settings)
    {
        $wrapper   = ['limestone-portfolio-items'];

        if ('carousel' == $settings['layout']) {
            $wrapper[] = 'limestone-carousel-wrapper';
        }

        $wrapper[] = $settings['design'];

?>
        <div class="<?php echo esc_attr(implode(' ', $wrapper)) ?>">
            <?php if ('grid' == $settings['layout']) : ?>
                <?php $this->render_loop($settings); ?>
            <?php elseif ('carousel' == $settings['layout']) : ?>
                <div class="limestone-carousel-active">
                    <?php $this->render_loop($settings); ?>
                </div>
                <?php $this->carousel_navigation($settings); ?>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render Loop
     *
     * @param array $settings
     * @return void
     */
    public function render_loop($settings)
    {
        $args = [
            'post_type'           => 'limestone_portfolio',
            'post_status'         => 'publish',
            'posts_per_page'      => $settings['post_limit'],
            'orderby'             => $settings['order_by'],
            'order'               => $settings['sort_order'],
            'ignore_sticky_posts' => 1,
        ];

        if ('categories' == $settings['post_from'] && $settings['cat_slugs']) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'limestone_portfolio_category',
                    'field'    => 'slug',
                    'terms'    => $settings['cat_slugs'],
                ],
            ];
        }

        if ('specific-post' == $settings['post_from'] && $settings['post_ids']) {
            $args['post__in'] = $settings['post_ids'];
        }

        $wp_query = new WP_Query($args);

        while ($wp_query->have_posts()): $wp_query->the_post();
            if ('grid' == $settings['layout']) :
                self::render_portfolio_item($settings);
            elseif ('carousel' == $settings['layout']) : ?>
                <div class="limestone-carousel-item">
                    <?php self::render_portfolio_item($settings); ?>
                </div>
        <?php endif;
        endwhile;
        wp_reset_postdata();
    }

    /**
     * Render Render portfolio Item
     *
     * @param array $settings
     * @return void
     */
    public static function render_portfolio_item($settings)
    {
        $idd            = get_the_ID();
        $show_category =  $settings['show_category'];

        if ($settings['title_word']) {
            $the_title = wp_trim_words(get_the_title(), $settings['title_word'], '..');
        } else {
            $the_title = get_the_title();
        }

        ?>
        <div class="portfolio-item">
            <div class="portfolio-thumbnail">
                <?php
                echo get_the_post_thumbnail($idd, $settings['post_thumbnail_size']);
                ?>
            </div>
            <div class="portfolio-content">
                <?php self::get_portfolio_categories($idd, $show_category); ?>
                <<?php echo lt_escape_tags($settings['title_tag']) ?> class="title">
                    <a href="<?php echo esc_url(get_the_permalink()) ?>">
                        <?php echo wp_kses_post($the_title) ?>
                    </a>
                </<?php echo lt_escape_tags($settings['title_tag']) ?>>
                <?php if ('design-one' === $settings['design']) : ?>
                    <span class="divider"></span>
                <?php endif; ?>
                <?php if ('yes' === $settings['show_read_more']) : ?>
                    <a href="<?php echo esc_url(get_permalink()) ?>" class="read-more">
                        <?php
                        if ($settings['read_more_text'] && 'design-two' !== $settings['design'] && 'design-four' !== $settings['design']) {
                            echo esc_html($settings['read_more_text']);
                        }
                        if ($settings['read_more_icon']['value']) {
                            Icons_Manager::render_icon($settings['read_more_icon']);
                        }
                        ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    /**
     * Get Portfolio Categories
     *
     * @param integer $id
     * @param string $show_category
     * @return void
     */
    public static function get_portfolio_categories($id, $show_category)
    {
        $categories_list = get_the_term_list($id, 'limestone_portfolio_category', '', ' ', '');

        if ('yes' !== $show_category) {
            return;
        }

        if ($categories_list) : ?>
            <div class="categories">
                <?php echo $categories_list ?>
            </div>
        <?php endif;
    }

    /**
     * Carousel Navigation
     *
     * @param array $settings
     * @return void
     */
    public function carousel_navigation($settings)
    {
        if ('yes' === $settings['show_arrows'] && 'unique_ids' != $settings['arrow_type']): ?>
            <div class="limestone-carousel-arrows <?php echo esc_attr($settings['arrow_position']) ?>"">
			<div class=" limestone-prev-arrow" role="button">
                <?php
                if ($settings['arrow_prev_icon'] && ('icons' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'])) {
                    Icons_Manager::render_icon($settings['arrow_prev_icon']);
                }

                if ($settings['arrow_prev_text'] && ('text' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'])) {
                    echo esc_html($settings['arrow_prev_text']);
                }
                ?>
            </div>
            <div class="limestone-next-arrow" role="button">
                <?php
                if ($settings['arrow_next_text'] && ('text' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'])) {
                    echo esc_html($settings['arrow_next_text']);
                }

                if ($settings['arrow_next_icon'] && ('icons' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'])) {
                    Icons_Manager::render_icon($settings['arrow_next_icon']);
                }
                ?>
            </div>
            </div>
        <?php endif;
        if ('yes' === $settings['show_dots']): ?>
            <div class="limestone-carousel-dots <?php echo esc_attr($settings['dots_position']) ?>"></div>
<?php endif;
    }
}
