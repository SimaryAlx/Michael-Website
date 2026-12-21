<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Limestone
 */

use LimestoneTheme\Classes\Limestone_Helper as Helper;
use LimestoneTheme\Classes\Limestone_Post_Helper;

$archive_meta   = Helper::get_option( 'archive_post_meta', 'yes' );
$show_excerpt  = Helper::get_option( 'archive_post_excerpt', 'no' );
$excerpt_count = Helper::get_option( 'post_excerpt_count', 10 );
$show_button   = Helper::get_option( 'archive_post_button', 'yes' );
$button_text   = Helper::get_option( 'post_button_text', __( 'Read More', 'limestone' ) );

$post_class = ['entry-post', 'clearfix'];

if ( ! has_post_thumbnail() ) {
    $post_class[] = 'no-thumbnail';
}

?>

<article id="post-<?php the_ID();?>" <?php post_class( $post_class );?>>
    <?php Limestone_Post_Helper::render_media(); ?>
    <div class="entry-summary">
        <?php
			if ( 'product' !== get_post_type() && 'yes' === $archive_meta ) {
                Limestone_Post_Helper::post_archive_meta( get_the_ID() );
            }

            the_title( '<h4 class="post-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h4>' );

            if ( 'yes' === $show_excerpt ) {
                if ( has_excerpt() ) {
                    echo wpautop( wp_trim_words( get_the_excerpt(), $excerpt_count, '...' ) );
                } else {
                    echo wpautop( wp_trim_words( get_the_content(), $excerpt_count, '...' ) );
                }
            }

            if ( 'yes' === $show_button && ! empty( $button_text ) ) {
                if ( 'product' === get_post_type() ) {
                    echo '<a class="read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'View Product', 'limestone' ) . '<i class="far fa-angle-double-right"></i></a>';
                } else {
                    echo '<a class="read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html( $button_text ) . '<i class="far fa-angle-double-right"></i></a>';
                }
            }
        ?>
    </div>
</article>