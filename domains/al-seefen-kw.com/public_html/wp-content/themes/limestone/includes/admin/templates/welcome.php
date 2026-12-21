<?php
/**
 * Template Welcome
 *
 * Welcome Template for admin panel
 *
 * @package Limestone
 */

$allowed_html = [
    'a' => [
        'href'   => true,
        'target' => true,
    ],
];

?>

<div class="limestone-dashboard-pages limestone-welcome-page">
	<div class="limestone-welcome-wrapper">
		<div class="wrapper-left">
			<div class="theme-screenshot">
				<img src="<?php echo esc_url( get_template_directory_uri() . "/screenshot.png" ); ?>">
			</div>
		</div>
		<div class="wrapper-right">
			<div class="limestone-welcome-title">
				<h3>
					<?php esc_html_e( 'Welcome to', 'limestone' );?>
					<?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?>

					<span class="version-theme">
						<?php esc_html_e( 'Version - ', 'limestone' );?>
						<?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?>
					</span>
					<?php if ( is_child_theme() ) : ?>
					<span class="version-theme">
						<?php esc_html_e( 'Parent Theme Version - ', 'limestone' );?>
						<?php echo lIMESTONE_VERSION; ?>
					</span>
					<?php endif; ?>
				</h3>
				<p>
					<?php echo sprintf( __( '%s is already installed and ready to use! Let\'s build something impressive.', 'limestone' ), lIMESTONE_NAME ); ?>
				</p>
			</div>
			<h6 class="limestone-welcome-step-title"><?php echo __( 'Just complete the steps below:', 'limestone' ); ?></h6>
			<ul>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 1', 'limestone' );?>
                    </span>
                    <?php echo sprintf(
						wp_kses( __( 'Check <a href="%s">Server status</a> to avoid errors with your WordPress.', 'limestone' ), $allowed_html ),
						esc_url( admin_url( 'admin.php?page=limestone_server_status' ) )
					); ?>
                </li>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 2', 'limestone' );?>
                    </span>
                    <?php esc_html_e( 'Install Required and recommended plugins.', 'limestone' );?>
                </li>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 3', 'limestone' );?>
                    </span>
                    <?php esc_html_e( 'Import demo content', 'limestone' );?>
                </li>
            </ul>
		</div>
	</div>
</div>