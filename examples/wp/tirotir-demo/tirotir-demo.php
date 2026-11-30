<?php
/**
 * Plugin Name: Tirotir Demo — فهرست محصولات
 * Description: نوع نوشتهٔ «محصول»، شورت‌کد [product_list] و یک صفحهٔ تنظیمات.
 * Version: 1.0.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) {
    exit;                       // اجرای مستقیم فایل ممنوع
}

// ۱) نوع نوشتهٔ تازه: محصول
add_action('init', function () {
    register_post_type('product', [
        'labels'       => ['name' => 'محصولات', 'singular_name' => 'محصول'],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-cart',
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields'],   // لازم برای نمایش meta در REST
        'show_in_rest' => true,
    ]);
    register_post_meta('product', 'price', [
        'type' => 'integer', 'single' => true, 'show_in_rest' => true,
        'sanitize_callback' => 'absint',
    ]);
});

// ۲) شورت‌کد: [product_list max_price="90000" limit="5"]
add_shortcode('product_list', function ($atts) {
    $a = shortcode_atts(['max_price' => 0, 'limit' => 10], $atts, 'product_list');
    $args = [
        'post_type'      => 'product',
        'posts_per_page' => (int) $a['limit'],
        'meta_key'       => 'price',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
    ];
    if ((int) $a['max_price'] > 0) {
        $args['meta_query'] = [[
            'key' => 'price', 'value' => (int) $a['max_price'],
            'type' => 'NUMERIC', 'compare' => '<=',
        ]];
    }
    $q = new WP_Query($args);
    if (!$q->have_posts()) {
        return '<p>محصولی پیدا نشد.</p>';
    }
    $fmt = new NumberFormatter('fa_IR', NumberFormatter::DECIMAL);
    $html = '<ul class="tirotir-products">';
    while ($q->have_posts()) {
        $q->the_post();
        $price = (int) get_post_meta(get_the_ID(), 'price', true);
        $html .= sprintf(
            '<li><a href="%s">%s</a> — %s تومان</li>',
            esc_url(get_permalink()),          // فرار برای نشانی
            esc_html(get_the_title()),         // فرار برای متن
            esc_html($fmt->format($price))
        );
    }
    wp_reset_postdata();                       // برگرداندن حلقهٔ اصلی
    $html .= '</ul>';
    $note = get_option('tirotir_demo_note', '');
    if ($note !== '') {
        $html .= '<p class="note">' . esc_html($note) . '</p>';
    }
    return $html;
});

// ۳) فیلتر: افزودن یادداشت به پایین صفحهٔ تکی محصول
add_filter('the_content', function ($content) {
    if (is_singular('product') && in_the_loop() && is_main_query()) {
        $content .= '<p class="note">قیمت‌ها ممکن است تغییر کند.</p>';
    }
    return $content;
});

// ۴) صفحهٔ تنظیمات با Settings API (nonce و ذخیره‌سازی خودکار)
add_action('admin_menu', function () {
    add_options_page('تنظیمات محصولات', 'محصولات', 'manage_options', 'tirotir-demo', 'tirotir_demo_page');
});
add_action('admin_init', function () {
    register_setting('tirotir_demo', 'tirotir_demo_note', [
        'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '',
    ]);
    add_settings_section('main', 'تنظیمات', '__return_false', 'tirotir-demo');
    add_settings_field('note', 'یادداشت پایین فهرست', function () {
        printf('<input type="text" name="tirotir_demo_note" value="%s" class="regular-text">',
            esc_attr(get_option('tirotir_demo_note', '')));
    }, 'tirotir-demo', 'main');
});
function tirotir_demo_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    echo '<div class="wrap"><h1>تنظیمات محصولات</h1><form action="options.php" method="post">';
    settings_fields('tirotir_demo');
    do_settings_sections('tirotir-demo');
    submit_button();
    echo '</form></div>';
}
