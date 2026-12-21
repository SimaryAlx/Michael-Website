<?php

if (  ! defined( 'ABSPATH' ) ) {
    exit( 'No direct script access allowed' );
}

if ( class_exists( 'CSF' ) ) {
    CSF::createWidget( 'limestone_wp_cta_widget', [
        'title'       => esc_html__( '*Limestone CTA', 'limestone-toolkit' ),
        'classname'   => 'limestone-wp-cta',
        'description' => esc_html__( 'Call to Action', 'limestone-toolkit' ),
        'fields'      => [
            [
                'id'      => 'title',
                'type'    => 'text',
                'title'   => esc_html( 'Title', 'limestone-toolkit' ),
                'default' => esc_html__( 'Need Any Consultation?.', 'limestone-toolkit' ),
            ],
            [
                'id'      => 'button_text',
                'type'    => 'text',
                'title'   => esc_html( 'Button Text', 'limestone-toolkit' ),
                'default' => esc_html( 'Get A Quote', 'limestone-toolkit' ),
            ],
            [
                'id'      => 'button_url',
                'type'    => 'text',
                'title'   => esc_html( 'Button URL', 'limestone-toolkit' ),
                'default' => esc_html( '#', 'limestone-toolkit' ),
            ],
            [
                'id'      => 'bg_image',
                'type'    => 'media',
                'title'   => esc_html( 'Background Image', 'limestone-toolkit' ),
                'library' => 'image',
            ],
        ],
    ] );

    function limestone_wp_cta_widget( $args, $instance ) {

        $allowed_html = [
            'div' => [
                'id'    => [],
                'class' => [],
            ],
            'h3'  => [
                'class' => [],
            ],
            'h4'  => [
                'class' => [],
            ],
            'h5'  => [
                'class' => [],
            ],
            'h6'  => [
                'class' => [],
            ],
			'br'  => [],
        ];

        echo wp_kses( $args['before_widget'], $allowed_html );

        if (  ! empty( $instance['title'] ) ) {
            echo wp_kses( $args['before_title'], $allowed_html ) . apply_filters( 'widget_title', $instance['title'] ) . wp_kses( $args['after_title'], $allowed_html );
        }
        ?>
        <a href="<?php esc_url( $instance['button_url'] )?>" class="limestone-button hover-left-right icon-right">
            <span class="button-text"><?php echo esc_html( $instance['button_text'] ) ?></span>
            <span class="button-icon"><i class="far fa-arrow-right"></i></span>
        </a>
		<?php if ( $instance['bg_image']['id'] ) : ?>
		<div class="cta-background" style="background-image: url( <?php echo wp_get_attachment_image_url( $instance['bg_image']['id'], 'medium' ) ?> );"></div>
		<?php endif; ?>
        <?php echo wp_kses( $args['after_widget'], $allowed_html );
    }
}