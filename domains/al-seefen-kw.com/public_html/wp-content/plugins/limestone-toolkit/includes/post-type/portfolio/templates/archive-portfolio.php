<?php

/**
 * Portfolio Archive Template
 */

use LimestoneTheme\Classes\Limestone_Helper as Helper;
use LimestoneTheme\Classes\Limestone_Post_Helper;
use LimestoneToolkit\ElementorAddon\Templates\Portfolio_Template;

get_header();

$title    = Helper::get_option('portfolio_section_title', __('Our Popular Works', 'limestone-toolkit'));
$subtitle = Helper::get_option('portfolio_section_subtitle', __('Latest Works', 'limestone-toolkit'));

$title_world  = Helper::get_option('portfolio_title_world', 2);

$settings = [
    'layout'              => 'grid',
    'design'              => 'design-one',
    'title_tag'           => 'h5',
    'title_word'          => $title_world,
    'show_category'       => 'yes',
    'post_thumbnail_size' => 'large',
    'show_read_more'      => 'yes',
    'read_more_text'      => esc_html__('Read More', 'limestone-toolkit'),
    'read_more_icon'      => [
        'value' => 'far fa-angle-double-right',
        'library' => 'fa-regular',
    ],
];

?>
<div class="container container-gap no-sidebar>">
    <div class="content-area">
        <div class="portfolio-archive-content">
            <?php if (have_posts()): ?>
                <?php if ($title || $subtitle) : ?>
                    <div class="limestone-section-title">
                        <?php if ($subtitle) : ?>
                            <div class="subtitle">
                                <span class="icon"><i class="far fa-angle-double-right"></i></span>
                                <span class="subtitle-text"><?php echo esc_html($subtitle) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($title) : ?>
                            <h3 class="title"><?php echo esc_html($title) ?></h3>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="limestone-portfolio-items design-one">
                    <?php
                    while (have_posts()): the_post();
                        Portfolio_Template::render_portfolio_item($settings);
                    endwhile;
                    ?>
                </div>
                <?php Limestone_Post_Helper::pagination(); ?>
            <?php else : ?>
                <?php get_template_part('template-parts/contents/content', 'none'); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
get_footer();
