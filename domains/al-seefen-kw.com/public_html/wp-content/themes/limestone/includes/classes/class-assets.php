<?php

namespace LimestoneTheme\Classes;

defined('ABSPATH') || exit;

/**
 * Load Theme Assets
 */
class Limestone_Assets
{

    protected static $instance = null;

    public static function instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize()
    {
        add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'global_root_css']);

        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);

        add_action('wp_head', [$this, 'custom_header_scripts']);
        add_action('wp_footer', [$this, 'custom_footer_scripts']);
    }

    /**
     * Load Google Font
     *
     * @return string
     */
    public function google_font_url()
    {
        $fonts_url     = '';
        $font_families = [];
        $subsets       = 'latin';

        $primary_font = Limestone_Helper::get_option('primary_font', ['font-family' => '']);
        $secondary_font = Limestone_Helper::get_option('secondary_font', ['font-family' => '']);

        if ('' == $primary_font || is_array($primary_font) && ! $primary_font['font-family']) {
            if ('off' !== _x('on', 'Inter', 'limestone')) {
                $font_families[] = 'Inter:300i,300,400i,400,500,600,700';
            }
        }

        if ('' == $secondary_font || is_array($secondary_font) && ! $secondary_font['font-family']) {
            if ('off' !== _x('on', 'Poppins', 'limestone')) {
                $font_families[] = 'Poppins:400i,400,500i,500,600,700';
            }
        }

        if ($font_families) {
            $fonts_url = add_query_arg([
                'family' => urlencode(implode('|', $font_families)),
                'subset' => urlencode($subsets),
            ], 'https://fonts.googleapis.com/css');
        }

        return esc_url_raw($fonts_url);
    }

    /**
     * Admin Google Font
     */
    public function admin_google_font_url()
    {
        $fonts_url     = '';
        $font_families = [];
        $subsets       = 'latin';

        if ('off' !== _x('on', 'Inter', 'limestone')) {
            $font_families[] = 'Inter:300,400,500,600';
        }

        $fonts_url = add_query_arg([
            'family' => urlencode(implode('|', $font_families)),
            'subset' => urlencode($subsets),
        ], 'https://fonts.googleapis.com/css');

        return esc_url_raw($fonts_url);
    }

    /**
     * Register Scripts
     */
    public function register_scripts()
    {
        wp_register_style('magnific-popup', lIMESTONE_VENDOR . '/magnific-popup/style.min.css', [], '1.1.0');
        wp_register_script('magnific-popup', lIMESTONE_VENDOR . '/magnific-popup/scripts.min.js', ['jquery'], '1.1.0', true);

        wp_register_style('slick', lIMESTONE_VENDOR . '/slick/slick.min.css', [], '1.8.1');
        wp_register_script('slick', lIMESTONE_VENDOR . '/slick/slick.min.js', ['jquery'], '1.8.1', true);
    }

    /**
     * Enqueue Theme Style
     *
     * @return void
     */
    public function enqueue_styles()
    {
        wp_enqueue_style('limestone-fonts', $this->google_font_url(), [], null);
        wp_enqueue_style('fontawesome', lIMESTONE_VENDOR . '/fontawesome/all.min.css', [], '5.14');
        wp_enqueue_style('limestone-theme', lIMESTONE_ASSETS . '/css/theme.min.css', [], lIMESTONE_VERSION);
        wp_enqueue_style('limestone-style', get_stylesheet_uri(), [], lIMESTONE_VERSION);
    }

    /**
     * Inline CSS
     *
     * @return void
     */
    public function global_root_css()
    {
        $primary_font    = Limestone_Helper::get_option('primary_font', ['font-family' => '']);
        $secondary_font  = Limestone_Helper::get_option('secondary_font', ['font-family' => '']);
        $container_width = Limestone_Helper::get_option('container_width', []);
        $boxed_width     = Limestone_Helper::get_option('boxed_width', []);

        $inline_css = [];

        if (! empty($container_width)) {
            $inline_css[] = '--limestone-container-width: ' . $container_width['width'] . 'px';
        } else {
            $inline_css[] = '--limestone-container-width: 1320px';
        }

        if (! empty($boxed_width)) {
            $inline_css[] = '--limestone-boxed-width: ' . $boxed_width['width'] . 'px';
        } else {
            $inline_css[] = '--limestone-boxed-width: 1530px';
        }

        if (is_array($primary_font) && $primary_font['font-family']) {
            $inline_css[] = '--limestone-primary-font: ' . $primary_font['font-family'];
        } else {
            $inline_css[] = '--limestone-primary-font: Inter';
        }

        if (is_array($primary_font) && $secondary_font['font-family']) {
            $inline_css[] = '--limestone-secondary-font: ' . $secondary_font['font-family'];
        } else {
            $inline_css[] = '--limestone-secondary-font: Poppins';
        }

        $colors = Limestone_Helper::get_global_colors();

        foreach ($colors as $key => $color) {
            $inline_css[] = '--' . $color['slug'] . ':' . $color['value'];
        }

        if (did_action('elementor/loaded')) {
            foreach ($colors as $key => $color) {
                $inline_css[] = '--e-global-color-' . $key . ':' . $color['value'];
            }
        }

        $output = '
        :root {
            ' . esc_attr(implode('; ', $inline_css)) . '
        }
        ';

        wp_add_inline_style('limestone-theme', $output);
    }

    /**
     * Enqueue Theme Scripts
     *
     * @return void
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script('limestone-theme', lIMESTONE_ASSETS . '/js/theme.min.js', ['jquery'], lIMESTONE_VERSION, true);

        wp_localize_script(
            'limestone-theme',
            'limestoneLocalize',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
            ]
        );

        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }

    /**
     * Admin CSS
     */
    public function enqueue_admin_scripts()
    {
        wp_enqueue_style('limestone-admin-fonts', $this->admin_google_font_url(), [], null);
        wp_enqueue_style('limestone-admin', lIMESTONE_ASSETS . '/css/admin.min.css', [], lIMESTONE_VERSION, 'all');
        wp_enqueue_script('limestone-admin', lIMESTONE_ASSETS . '/js/admin.min.js', ['jquery'], lIMESTONE_VERSION, true);

        wp_localize_script(
            'limestone-admin',
            'limestoneAdminLocalize',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
            ]
        );
    }

    /**
     * Custom Header Scripts
     */
    public function custom_header_scripts()
    {
        if ('' !== Limestone_Helper::get_option('custom_header_scripts')): ?>
            <script>
                <?php echo Limestone_Helper::get_option('custom_header_scripts'); ?>
            </script>
        <?php endif;
    }

    /**
     * Custom Scripts
     */
    public function custom_footer_scripts()
    {
        if ('' !== Limestone_Helper::get_option('custom_footer_scripts')): ?>
            <script>
                <?php echo Limestone_Helper::get_option('custom_footer_scripts'); ?>
            </script>
<?php endif;
    }
}

Limestone_Assets::instance()->initialize();
