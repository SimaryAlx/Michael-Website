<?php
namespace LimestoneToolkit\ElementorAddon\Templates;

use LimestoneTheme\Classes\Limestone_Post_Helper;
use Elementor\Icons_Manager;
use WP_Query;

defined( 'ABSPATH' ) || exit;

/**
 * Portfolio Template
 */
class Posts_Template {

    /**
     * Render Template
     *
     * @param array $settings
     * @return void
     */
    public function render( $settings ) {
		$wrapper = 'limestone-post-boxes';

        if( 'carousel' == $settings['layout'] ) {
            $wrapper = 'limestone-post-boxes limestone-carousel-wrapper';
        }
        ?>
        <div class="<?php echo esc_attr( $wrapper ); ?>">
            <?php if( 'grid' == $settings['layout'] ) : ?>
                <?php $this->render_loop( $settings );?>
            <?php elseif( 'carousel' == $settings['layout'] ) : ?>
                <div class="limestone-carousel-active">
                    <?php $this->render_loop( $settings );?>
                </div>
				<?php $this->carousel_navigation( $settings ); ?>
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
	public function render_loop( $settings ) {
        $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;

        $args = [
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $settings['post_limit'],
            'orderby'             => $settings['order_by'],
            'order'               => $settings['sort_order'],
            'ignore_sticky_posts' => 1,
            'paged'               => $paged
        ];

        if ( 'categories' == $settings['post_from'] && $settings['cat_slugs'] ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => $settings['cat_slugs'],
                ],
            ];
        }

        if ( 'specific-post' == $settings['post_from'] && $settings['post_ids'] ) {
            $args['post__in'] = $settings['post_ids'];
        }

        $wp_query = new WP_Query( $args );

        while ( $wp_query->have_posts() ): $wp_query->the_post();
            if ( 'grid' == $settings['layout'] ) :
                $this->render_post_item( $settings );
            elseif( 'carousel' == $settings['layout'] ) : ?>
                <div class="limestone-carousel-item">
                    <?php $this->render_post_item( $settings ); ?>
                </div>
            <?php endif;
        endwhile;
        wp_reset_postdata();

        if ( 'yes' === $settings['show_pagination'] ) {
			Limestone_Post_Helper::pagination( $wp_query );
        }
    }

	/**
	 * Render Post Item
	 *
	 * @param array $settings
	 * @return void
	 */
	public function render_post_item( $settings ) {
        $idd = get_the_ID();

        if ( $settings['title_word'] ) {
            $the_title = wp_trim_words( get_the_title(), $settings['title_word'], '..' );
        } else {
            $the_title = get_the_title();
        }

        $excerpt_count = $settings['excerpt_count'];

		$post_class = 'limestone-post-box' .' '. $settings['thumb_position'] .' '. $settings['meta_position'];
        ?>
        <div class="<?php echo esc_attr( $post_class ) ?>">
            <?php if ( has_post_thumbnail() && 'yes' === $settings['show_thumbnail'] ): ?>
            <div class="post-thumbnail">
				<div class="thumbnail-wrap">
					<?php echo get_the_post_thumbnail( $idd, $settings['post_thumbnail_size'] ); ?>
				</div>

				<?php
					if ( 'yes' === $settings['category_badge'] ) {
						$this->post_category();
					}

					if ( 'yes' === $settings['date_badge'] ) {
						$this->post_date( $settings['date_format'], true );
					}
				?>
            </div>
            <?php endif;?>
            <div class="post-content">
				<?php $this->render_post_meta( $settings ); ?>

                <<?php echo lt_escape_tags( $settings['title_tag'], 'h4' ); ?> class="post-title">
                    <a href="<?php echo get_the_permalink() ?>">
                        <?php echo $the_title; ?>
                    </a>
                </<?php echo lt_escape_tags( $settings['title_tag'], 'h4' ); ?>>

				<?php if ( 'yes' === $settings['show_excerpt'] ) : ?>
				<p class="post-excerpt">
					<?php
					if ( has_excerpt() ) {
						echo wp_trim_words( get_the_excerpt(), $excerpt_count, '...' );
					} else {
						echo wp_trim_words( get_the_content(), $excerpt_count, '...' );
					}
					?>
				</p>
				<?php endif; ?>

				<?php if ( 'yes' === $settings['show_read_more'] && ! empty( $settings['read_more_text'] ) ) : ?>
				<a href="<?php echo esc_url( get_permalink() ) ?>" class="read-more">
					<?php echo esc_html( $settings['read_more_text'] ) ?>
					<span class="read-more-icon">
						<?php Icons_Manager::render_icon( $settings['read_more_icon'] ); ?>
					</span>
				</a>
				<?php endif; ?>
            </div>
        </div>
        <?php
    }

	/**
	  * Render Post Category
	  *
	  * @param boolean $badge
	  * @return void
	  */
	public function post_category( $badge = false ) {
		$category = get_the_terms(get_the_ID(), 'category');

		if ( ! empty( $category[0] ) ) : ?>
		<a href="<?php echo esc_url( get_term_link( $category[0]->term_id ) ) ?>" class="post-category">
			<?php echo esc_html( $category[0]->name ) ?>
		</a>
		<?php endif;
	}

	/**
	 * Render Post Author
	 *
	 * @return void
	 */
	public function post_author() {
        $author_id = get_post_field( 'post_author', get_the_ID() );
		?>
		<a class="post-author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ) ?>">
			<i class="fal fa-user"></i>
			<?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ) ?>
		</a>
		<?php
	}

	/**
	 * Render Post Date
	 *
	 * @param string $date_format
	 * @param boolean $badge
	 *
	 * @return void
	 */
	public function post_date( $date_format, $badge = false ) {
		?>
		<a class="post-date" href="<?php echo esc_url( get_the_permalink() ) ?>">
			<?php if ( ! $badge ) : ?>
			<i class="far fa-calendar-alt"></i>
			<?php endif; ?>
			<?php echo esc_html( get_the_date( $date_format ) ) ?>
		</a>
		<?php
	}

	/**
	 * Render Post Comments Count
	 *
	 * @return void
	 */
	public function post_comments() {
        if ( ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) ): ?>
		<a class="post-comments" href="<?php echo esc_url( esc_url( get_comments_link() ) ) ?>">
			<i class="far fa-comments"></i>
			<span><?php echo esc_html__( 'Comments ', 'limestone-toolkit' ) ?> </span>
			<?php echo '(' . esc_html( get_comments_number() ) . ')'  ?>
		</a>
		<?php endif;
    }

	/**
	 * Render Post Meta
	 *
	 * @param array $settings
	 * @return void
	 */
	public function render_post_meta($settings) {
		$active_meta = $settings['active_meta'];
		$meta_items = [];

		foreach ($active_meta as $meta_type) {
			if ($meta_type === 'author' || $meta_type === 'comments' || ($meta_type === 'category' && $settings['category_badge'] !== 'yes') || ($meta_type === 'date' && $settings['date_badge'] !== 'yes')) {
				$meta_items[] = $meta_type;
			}
		}

		if (!empty($meta_items)) :
		?>
		<div class="post-meta">
			<?php
			foreach ( $meta_items as $meta_item ) {
				switch ( $meta_item ) {
					case 'category':
						$this->post_category();
						break;
					case 'author':
						$this->post_author();
						break;
					case 'date':
						$this->post_date( $settings['date_format'] );
						break;
					case 'comments':
						$this->post_comments();
						break;
				}
			}
			?>
		</div>
		<?php endif;
	}


	/**
	 * Carousel Navigation
	 *
	 * @param array $settings
	 * @return void
	 */
	public function carousel_navigation( $settings ) {
        if ( 'yes' === $settings['show_arrows'] && 'unique_ids' != $settings['arrow_type'] ): ?>
		<div class="limestone-carousel-arrows <?php echo esc_attr( $settings['arrow_position'] ) ?>"">
			<div class="limestone-prev-arrow" role="button">
				<?php
					if ( $settings['arrow_prev_icon'] && ( 'icons' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'] ) ) {
						Icons_Manager::render_icon( $settings['arrow_prev_icon'] );
					}

					if ( $settings['arrow_prev_text'] && ( 'text' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'] ) ) {
						echo esc_html( $settings['arrow_prev_text'] );
					}
        		?>
			</div>
			<div class="limestone-next-arrow" role="button">
				<?php
					if ( $settings['arrow_next_text'] && ( 'text' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'] ) ) {
						echo esc_html( $settings['arrow_next_text'] );
					}

					if ( $settings['arrow_next_icon'] && ( 'icons' != $settings['arrow_type'] || 'text_icons' != $settings['arrow_type'] ) ) {
						Icons_Manager::render_icon( $settings['arrow_next_icon'] );
					}
        		?>
			</div>
		</div>
		<?php endif;
        if ( 'yes' === $settings['show_dots'] ): ?>
		<div class="limestone-carousel-dots <?php echo esc_attr( $settings['dots_position'] ) ?>"></div>
		<?php endif;
    }
}