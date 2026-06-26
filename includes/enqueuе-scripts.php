<?php
function platinum_scripts()
{
    wp_dequeue_style('select2');
    wp_dequeue_style('woocommerce-select2');

    wp_deregister_style('select2');
    wp_deregister_style('woocommerce-select2');

    wp_enqueue_script(
        'platinum-font-awesome',
        'https://kit.fontawesome.com/632443de9e.js',
        array(),
        _S_VERSION,
        true
    );

    wp_enqueue_style(
        'platinum-style',
        get_stylesheet_uri(),
        array(),
        _S_VERSION
    );
    wp_style_add_data('platinum-style', 'rtl', 'replace');

    wp_enqueue_style(
        'platinum-reset-style',
        get_template_directory_uri() . '/assets/styles/reset.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'platinum-global-style',
        get_template_directory_uri() . '/assets/styles/global.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'platinum-parts-style',
        get_template_directory_uri() . '/assets/styles/parts.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'platinum-media-style',
        get_template_directory_uri() . '/assets/styles/media.css',
        array(),
        _S_VERSION
    );

    wp_enqueue_style(
        'platinum-swiper-style',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
        array(),
        null
    );

    wp_enqueue_script(
        'platinum-swiper-script',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        array(),
        null,
        true
    );

    wp_enqueue_script(
        'platinum-imask-script',
        'https://cdnjs.cloudflare.com/ajax/libs/imask/7.6.1/imask.min.js',
        [],
        null,
        true
    );



    if (is_front_page()) {
        wp_enqueue_style(
            'platinum-home-main-style',
            get_template_directory_uri() . '/assets/styles/pages/home/style.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style(
            'platinum-home-media-style',
            get_template_directory_uri() . '/assets/styles/pages/home/media.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style('lightgallery-css', 'https://cdn.jsdelivr.net/npm/lightgallery@2/css/lightgallery-bundle.min.css');
        wp_enqueue_script('lightgallery-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2/lightgallery.umd.js', [], null, true);
        wp_enqueue_script('lg-zoom', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/zoom/lg-zoom.umd.js', ['lightgallery-js'], null, true);
        wp_enqueue_script('lg-thumbnail', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/thumbnail/lg-thumbnail.umd.js', ['lightgallery-js'], null, true);
        wp_enqueue_script('lg-fullscreen', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/fullscreen/lg-fullscreen.umd.js', ['lightgallery-js'], null, true);

        wp_enqueue_script(
            'platinum-home-script',
            get_template_directory_uri() . '/assets/js/pages/home.js',
            array('jquery', 'platinum-swiper-script', 'platinum-imask-script'),
            null,
            true
        );
    }

    if (is_product()) {
        wp_enqueue_style(
            'platinum-product-main-style',
            get_template_directory_uri() . '/assets/styles/pages/product/style.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style(
            'platinum-product-media-style',
            get_template_directory_uri() . '/assets/styles/pages/product/media.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style('lightgallery-css', 'https://cdn.jsdelivr.net/npm/lightgallery@2/css/lightgallery-bundle.min.css');
        wp_enqueue_script('lightgallery-js', 'https://cdn.jsdelivr.net/npm/lightgallery@2/lightgallery.umd.js', [], null, true);
        wp_enqueue_script('lg-zoom', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/zoom/lg-zoom.umd.js', ['lightgallery-js'], null, true);
        wp_enqueue_script('lg-thumbnail', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/thumbnail/lg-thumbnail.umd.js', ['lightgallery-js'], null, true);
        wp_enqueue_script('lg-fullscreen', 'https://cdn.jsdelivr.net/npm/lightgallery@2/plugins/fullscreen/lg-fullscreen.umd.js', ['lightgallery-js'], null, true);

        wp_enqueue_style(
            'platinum-swiper-style',
            'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
            array(),
            null
        );

        wp_enqueue_script(
            'platinum-swiper-script',
            'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
            array(),
            null,
            true
        );

        wp_enqueue_script(
            'platinum-product-script',
            get_template_directory_uri() . '/assets/js/pages/product.js',
            array('jquery', 'platinum-swiper-script'),
            null,
            true
        );
    }

    if (is_shop() || is_product_category()) {
        wp_enqueue_style(
            'platinum-shop-main-style',
            get_template_directory_uri() . '/assets/styles/pages/shop/style.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style(
            'platinum-shop-media-style',
            get_template_directory_uri() . '/assets/styles/pages/shop/media.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_script(
            'platinum-shop-script',
            get_template_directory_uri() . '/assets/js/pages/shop.js',
            array('jquery'),
            null,
            true
        );
    }

    if (is_page_template('blog.php')) {
        wp_enqueue_style(
            'platinum-blog-main-style',
            get_template_directory_uri() . '/assets/styles/pages/blog/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-blog-media-style',
            get_template_directory_uri() . '/assets/styles/pages/blog/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page_template('history.php')) {
        wp_enqueue_style(
            'platinum-history-main-style',
            get_template_directory_uri() . '/assets/styles/pages/history/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-history-media-style',
            get_template_directory_uri() . '/assets/styles/pages/history/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page_template('about-water.php')) {
        wp_enqueue_style(
            'platinum-about-water-main-style',
            get_template_directory_uri() . '/assets/styles/pages/about-water/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-about-water-media-style',
            get_template_directory_uri() . '/assets/styles/pages/about-water/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page_template('properties.php')) {
        wp_enqueue_style(
            'platinum-properties-main-style',
            get_template_directory_uri() . '/assets/styles/pages/properties/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-properties-media-style',
            get_template_directory_uri() . '/assets/styles/pages/properties/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page_template('contacts.php')) {
        wp_enqueue_script('platinum-mask-script', 'https://unpkg.com/imask', [], null, true);
        wp_enqueue_script(
            'platinum-contacts-script',
            get_template_directory_uri() . '/assets/js/pages/contacts.js',
            array('jquery', 'platinum-mask-script'),
            null,
            true
        );

        wp_enqueue_style(
            'platinum-contacts-main-style',
            get_template_directory_uri() . '/assets/styles/pages/contacts/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-contacts-media-style',
            get_template_directory_uri() . '/assets/styles/pages/contacts/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page_template('wishlist.php')) {
        wp_enqueue_style(
            'platinum-wishlist-main-style',
            get_template_directory_uri() . '/assets/styles/pages/wishlist/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-wishlist-media-style',
            get_template_directory_uri() . '/assets/styles/pages/wishlist/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_single()) {
        wp_enqueue_style(
            'platinum-post-main-style',
            get_template_directory_uri() . '/assets/styles/pages/post/style.css',
            array(),
            _S_VERSION
        );
        wp_enqueue_style(
            'platinum-post-media-style',
            get_template_directory_uri() . '/assets/styles/pages/post/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_404()) {
        wp_enqueue_style(
            'platinum-error-main-style',
            get_template_directory_uri() . '/assets/styles/pages/error/style.css',
            array(),
            _S_VERSION
        );
         wp_enqueue_style(
            'platinum-error-media-style',
            get_template_directory_uri() . '/assets/styles/pages/error/media.css',
            array(),
            _S_VERSION
        );
    }

    if (is_page()) {
        wp_enqueue_style(
            'platinum-page-main-style',
            get_template_directory_uri() . '/assets/styles/pages/page/style.css',
            array(),
            _S_VERSION
        );

        wp_enqueue_style(
            'platinum-page-media-style',
            get_template_directory_uri() . '/assets/styles/pages/page/media.css',
            array(),
            _S_VERSION
        );
    }
    wp_enqueue_script(
        'platinum-app-script',
        get_template_directory_uri() . '/assets/js/app.js',
        array('jquery'),
        null,
        true
    );

    wp_enqueue_script(
        'platinum-ajax-script',
        get_template_directory_uri() . '/assets/js/ajax.js',
        array('jquery', 'platinum-imask-script'),
        null,
        true
    );

    wp_localize_script('platinum-ajax-script', 'my_ajax', [
        'ajax_url' => admin_url("admin-ajax.php")
    ]);

    wp_enqueue_script(
        'platinum-navigation',
        get_template_directory_uri() . '/js/navigation.js',
        array(),
        _S_VERSION,
        true
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'platinum_scripts');

add_action('wp_footer', function () {
    ?>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@videojs/html/cdn/video.js"></script>
    <?php
});