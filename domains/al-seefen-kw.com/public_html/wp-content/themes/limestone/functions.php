<?php

/**
 * Limestone functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Limestone
 */

/**
 * Define constant
 */
$theme   = wp_get_theme();
$name    = ! $theme->parent() ? $theme->get('Name') : $theme->parent()->get('Name');
$version = ! $theme->parent() ? $theme->get('Version') : $theme->parent()->get('Version');

define('lIMESTONE_NAME', $name);
define('lIMESTONE_VERSION', $version);
define('lIMESTONE_PATH', untrailingslashit(get_template_directory()));
define('lIMESTONE_URI', untrailingslashit(get_template_directory_uri()));
define('lIMESTONE_ASSETS', untrailingslashit(get_template_directory_uri()) . '/assets');
define('lIMESTONE_VENDOR', untrailingslashit(get_template_directory_uri()) . '/assets/vendor');
define('lIMESTONE_INCLUDES', lIMESTONE_PATH . '/includes');
define('lIMESTONE_CLASSES', lIMESTONE_PATH . '/includes/classes');
define('lIMESTONE_ADMIN', lIMESTONE_PATH . '/includes/admin');
define('lIMESTONE_IS_RTL', is_rtl());

/**
 * Load theme files
 */
require_once lIMESTONE_CLASSES . '/class-setup.php';
require_once lIMESTONE_CLASSES . '/class-helper.php';
require_once lIMESTONE_CLASSES . '/class-assets.php';
require_once lIMESTONE_CLASSES . '/class-post-helper.php';
require_once lIMESTONE_CLASSES . '/class-comment-walker.php';
require_once lIMESTONE_CLASSES . '/class-breadcrumb.php';
require_once lIMESTONE_ADMIN . '/class-admin-panel.php';
require_once lIMESTONE_INCLUDES . '/library/class-tgm-plugin-activation.php';
require_once lIMESTONE_INCLUDES . '/library/required-plugin.php';

if (class_exists('Woocommerce')) {
	require_once lIMESTONE_CLASSES . '/class-woocommerce.php';
}





add_action('wp_head', function() {
    if ( is_home() || is_post_type_archive('post') ) {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pageTitle = document.querySelector('.page-title, .entry-title, h1.page-title, h1.entry-title');
            if (pageTitle) {
                // نتحقق من لغة الصفحة الحالية
                const lang = document.documentElement.lang || '';
                if (lang.startsWith('ar')) {
                    pageTitle.textContent = 'المدونة';
                } else {
                    pageTitle.textContent = 'Blog';
                }
            }
        });
        </script>
        <?php
    }
});



// ✅ 1) Fix duplicated URLs inside widget settings before render
add_action('elementor/frontend/widget/before_render', function($widget) {

    if ( $widget->get_name() !== 'limestone-advanced-carousel' ) {
        return;
    }

    $settings = $widget->get_settings_for_display();

    if ( empty($settings['slides']) ) return;

    foreach ($settings['slides'] as $i => $slide) {
        if ( isset($slide['button_link']['url']) ) {

            $raw = $slide['button_link']['url'];

            // ✅ Extract only the first valid URL
            preg_match('/https?:\/\/[^\s"]+/i', $raw, $match);

            if (!empty($match[0])) {
                $settings['slides'][$i]['button_link']['url'] = $match[0];
            }
        }
    }

    $widget->set_settings($settings);

}, 9999);


// ✅ 2) Clean the final HTML output to remove repeated URLs
add_filter('elementor/frontend/widget/render_content', function($content, $widget){

    if ( $widget->get_name() !== 'limestone-advanced-carousel' ) {
        return $content;
    }

    // ✅ Remove any duplicated URLs inside <a href="...">
    $content = preg_replace_callback(
        '/<a[^>]+href="([^"]+)"[^>]*>/i',
        function($m){
            $url = $m[1];

            // extract only first URL
            preg_match('/https?:\/\/[^\s"]+/i', $url, $match);
            $clean = $match[0] ?? $url;

            return str_replace($m[1], $clean, $m[0]);
        },
        $content
    );

    return $content;

}, 9999, 2);


// ✅ 3) Prevent Slick from cloning the URL incorrectly (JS Fix)
add_action('wp_footer', function(){
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll('.limestone-carousel-item a').forEach(function(a){
            if (!a.href) return;

            // Keep only first URL
            let urls = a.getAttribute("href").trim().split(/\s+/);
            if (urls.length > 1) {
                a.setAttribute("href", urls[0]);
            }
        });

        // Also fix cloned slides
        document.querySelectorAll('.slick-cloned a').forEach(function(a){
            if (!a.href) return;

            let urls = a.getAttribute("href").trim().split(/\s+/);
            if (urls.length > 1) {
                a.setAttribute("href", urls[0]);
            }
        });
    });
    </script>
    <?php
});

// ✅ إصلاح مشكلة أن السلايدر يعطي كل السلايدز نفس الرابط (ياخذ رابط أول سلايد)
add_filter('elementor/frontend/widget/render_content', function($content, $widget){

    if ( $widget->get_name() !== 'limestone-advanced-carousel' ) {
        return $content;
    }

    $settings = $widget->get_settings_for_display();
    if ( empty($settings['slides']) || !is_array($settings['slides']) ) {
        return $content;
    }

    // ✅ استخراج الروابط الصحيحة لكل سلايد بالترتيب
    $urls = [];
    foreach ($settings['slides'] as $slide) {
        $url = isset($slide['button_link']['url']) ? trim($slide['button_link']['url']) : '';
        preg_match('/https?:\/\/[^\s"]+/', $url, $match);
        $urls[] = $match[0] ?? '';
    }

    // ✅ استبدال الروابط داخل HTML النهائي حسب الترتيب (سلايد 1، 2، 3...)
    $content = preg_replace_callback(
        '/(<a[^>]+class="[^"]*slider-button[^"]*"[^>]+href=")([^"]*)(")/i',
        function($m) use (&$urls) {

            // هات اللينك الصحيح بالترتيب
            $correct = array_shift($urls);
            return $m[1] . $correct . $m[3];
        },
        $content
    );

    return $content;

}, 9999);


// ✅ إصلاح الروابط داخل السلايدز الـ cloned
add_action('wp_footer', function(){
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        const originals = document.querySelectorAll('.limestone-carousel-item:not(.slick-cloned) a.slider-button');
        const clones = document.querySelectorAll('.limestone-carousel-item.slick-cloned a.slider-button');

        let urls = [];

        originals.forEach(a => {
            let href = a.getAttribute("href");
            if (href) {
                urls.push(href);
            }
        });

        // ✅ تطبيق الروابط الصحيحة على cloned بنفس ترتيب السلايدز
        let i = 0;
        clones.forEach(a => {
            if (urls[i]) {
                a.setAttribute("href", urls[i]);
            }
            i++;
            if (i >= urls.length) i = 0;
        });

    });
    </script>
    <?php
});
