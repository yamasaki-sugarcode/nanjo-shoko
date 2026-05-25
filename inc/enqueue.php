<?php
/**
 * 商品券特設ページ用 CSS / JS
 */

function my_enqueue_shouhinken_assets() {
    if (is_page('shouhinken2027')) {

        wp_enqueue_style(
            'google-fonts-zen-maru-gothic',
            'https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;500;700;900&display=swap',
            array(),
            null
        );

        wp_enqueue_style(
            'shouhinken2026-style',
            get_template_directory_uri() . '/css/shouhinken2026.css',
            array('google-fonts-zen-maru-gothic'),
            '1.0.0'
        );

        wp_enqueue_script(
            'shouhinken2026-script',
            get_template_directory_uri() . '/js/shouhinken2026.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'my_enqueue_shouhinken_assets');
