<?php
namespace LimestoneTheme\Classes;

defined( 'ABSPATH' ) || exit;

/**
 * Post Helper Function
 */
class Limestone_Post_Helper {
    /**
     * Get Post Media
     *
     * @param int $idd
     * @return void
     */
    public static function render_media( $idd = '', $class = '' ) {
        if ( ! has_post_thumbnail() ) {
            return;
        }

        if ( empty( $idd ) ) {
            $idd = get_the_ID();
        }

        $wrapper_class = ['entry-media'];

        if ( ! empty( $class ) ) {
            $wrapper_class[] = $class;
        };

        if ( 'no-sidebar' === Limestone_Helper::content_sidebar() ) {
            $size = 'limestone_1290x620';
        } else {
            $size = 'limestone_850x520';
        }

		$archive_category = Limestone_Helper::get_option( 'archive_post_category', 'yes' );

        ?>
        <div class="<?php echo esc_attr( implode( ' ', $wrapper_class ) ) ?>">
            <?php the_post_thumbnail( $size, ['alt' => wp_kses_post( get_the_title() )] ); ?>

			<?php if ( 'product' !== get_post_type() && 'yes' === $archive_category && ! is_single() ) {
				echo get_the_category_list();
			} ?>
        </div>
        <?php
    }

	/**
     * Get Post Meta
     *
     * @return void
     */
    public static function post_archive_meta( $idd ) {
		if ( empty( $idd ) ) {
            $idd = get_the_ID();
        }

        $author_id = get_post_field( 'post_author', $idd );

		$default_meta_items = [
			'author'   => esc_html__( 'Author', 'limestone' ),
			'date'     => esc_html__( 'Date', 'limestone' ),
			'comments' => esc_html__( 'Comments', 'limestone' ),
		];

		if ( is_single()  ) {
			$meta_items = Limestone_Helper::get_option( 'details_meta_items', ['enabled' => $default_meta_items] );
		} else {
			$meta_items = Limestone_Helper::get_option( 'archive_meta_items', ['enabled' => $default_meta_items] );
		}

		if ( array_key_exists( 'enabled', $meta_items ) ) {
			$enable_meta_items = $meta_items['enabled'];
		} else {
			$enable_meta_items = [];
		}

        ?>
		<div class="entry-post-meta">
			<?php if ( array_key_exists( 'author', $enable_meta_items ) ) : ?>
            <span class="author">
                <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ) ?>">
                    <i class="fal fa-user"></i>
                    <?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ) ?>
                </a>
            </span>
			<?php endif; ?>
			<?php if ( array_key_exists( 'date', $enable_meta_items ) ) : ?>
            <span class="date">
                <i class="fal fa-calendar-alt"></i>
                <?php echo esc_html( get_the_date() ) ?>
            </span>
			<?php endif; ?>
            <?php if ( array_key_exists( 'comments', $enable_meta_items ) && !post_password_required() && ( comments_open() || get_comments_number() ) ) : ?>
            <span class="comments">
                <a href="<?php echo esc_url( esc_url( get_comments_link() ) ) ?>">
                    <i class="fal fa-comments"></i>
                    <span><?php echo esc_html__( 'Comments ', 'limestone' ) ?></span>
                    <?php echo '(' . esc_html( get_comments_number() ) . ')'  ?>
                </a>
            </span>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Post Navigation
     *
     * @return void
     */
    public static function post_navigation() {
        if ( 'post' === get_post_type() ) {
            $prev = get_previous_post();
            $next = get_next_post();
            if ( ! empty( $prev ) || ! empty( $next ) ) :
            ?>
            <div class="entry-post-navigation">
                <?php if ( ! empty( $prev ) ) :
                $prev_id = $prev->ID; ?>
                <div class="prev-post">
					<?php if ( has_post_thumbnail( $prev_id ) ) : ?>
					<div class="post-thumbnail">
						<?php echo get_the_post_thumbnail( $prev_id, 'thumbnail' ) ?>
					</div>
					<?php endif; ?>
					<div class="post-content">
						<h4 class="post-title">
							<a href="<?php echo esc_url( get_permalink( $prev_id ) ) ?>">
								<?php echo wp_kses_post( wp_trim_words( get_the_title( $prev_id ), '4', '...' ) ); ?>
							</a>
						</h4>
						<a href="<?php echo esc_url( get_permalink( $prev_id ) ) ?>" class="read-more">
							<?php echo esc_html__( 'Read More', 'limestone' ) ?>
							<i class="far fa-arrow-right"></i>
						</a>
					</div>
                </div>
                <?php endif; if ( ! empty( $next ) ) :
                $next_id = $next->ID; ?>
                <div class="next-post">
					<?php if ( has_post_thumbnail( $next_id ) ) : ?>
					<div class="post-thumbnail">
						<?php echo get_the_post_thumbnail( $next_id, 'thumbnail' ) ?>
					</div>
					<?php endif; ?>
					<div class="post-content">
						<h4 class="post-title">
							<a href="<?php echo esc_url( get_permalink( $next_id ) ) ?>">
								<?php echo wp_kses_post( wp_trim_words( get_the_title( $next_id ), '4', '...' ) ); ?>
							</a>
						</h4>
						<a href="<?php echo esc_url( get_permalink( $next_id ) ) ?>" class="read-more">
							<?php echo esc_html__( 'Read More', 'limestone' ) ?>
							<i class="far fa-arrow-right"></i>
						</a>
					</div>
                </div>
                <?php endif; ?>
            </div>
            <?php
            endif;
        }
    }

    /**
     * Post Author Info
     *
     * @return void
     */
    public static function post_author_info() {
        global $post;
        $user_id = get_the_author_meta('ID');

        // Get author's display name - NB! changed display_name to first_name. Error in code.
        $display_name = get_the_author_meta( 'display_name', $post->post_author );

        // If display name is not available then use nickname as display name
        if ( empty( $display_name ) ) {
            $display_name = get_the_author_meta( 'nickname', $post->post_author );
        }

        $user_description   = get_the_author_meta( 'user_description', $post->post_author );
        $user_posts = get_author_posts_url( $user_id );
        $user_avatar = get_avatar( $user_id , 160 );

        $user_meta = get_user_meta( $user_id, 'limestone_user_meta', true );

        ?>
        <div class="entry-author-info">
            <div class="author-avatar">
                <?php echo wp_kses_post( $user_avatar ); ?>
            </div>
            <div class="author-desc">
                <h4 class="name">
                    <a href="<?php echo esc_url( $user_posts ) ?>"> <?php echo esc_html( $display_name ) ?> </a>
                </h4>
                <?php
                    echo wpautop( $user_description );

                    if( !empty( $user_meta['user_social_links'] ) ) : ?>
                    <ul class="user-links">
                        <?php foreach ( $user_meta['user_social_links'] as $item ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $item['social_link'] ) ?>">
                                <i class="<?php echo esc_attr( $item['social_icon'] ) ?>"></i>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif;
                ?>
            </div>
        </div>
        <?php
    }

    /**
     * Pagination
     *
     * @param $query
     * @return void
     */
    public static function pagination( $query = false ) {
        if ( $query != false ) {
            $wp_query = $query;
        } else {
            global $paged, $wp_query;
        }

        if ( empty( $paged ) ) {
            $query_vars = $wp_query->query_vars;
            $paged      = isset( $query_vars['paged'] ) ? $query_vars['paged'] : 1;
        }

        $max_page = $wp_query->max_num_pages;

        // Exit if pagination not need
        if ( ! ( $max_page > 1 ) ) {
            return;
        }

        //return $output;
        $big = 999999999;

        $page_items = paginate_links( [
            'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'type'      => 'array',
            'current'   => max( 1, $paged ),
            'end_size'  => 1,
            'mid_size'  => 1,
            'total'     => $max_page,
            'prev_text' => '<i class="far fa-angle-left"></i>',
            'next_text' => '<i class="far fa-angle-right"></i>',
        ] );
        ?>
        <ul class="limestone-pagination">
            <?php foreach ( $page_items as $key => $value ) : ?>
                <li class="page"><?php echo wp_kses_post( $value ) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php
    }
}