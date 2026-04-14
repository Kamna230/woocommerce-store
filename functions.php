<?php
/**
 * WooCommerce Store Theme — Functions
 *
 * Adds WooCommerce support, custom templates, and
 * store-specific hooks for a clean e-commerce experience.
 *
 * @package KamnaStore
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// THEME SETUP
// ============================================================

function kamna_store_setup() {
    load_theme_textdomain( 'kamna-store', get_template_directory() . '/languages' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo' );

    // WooCommerce support — required to prevent WC from adding its own wrappers
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 600,
        'single_image_width'    => 800,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'kamna-store' ),
        'footer'  => __( 'Footer Navigation', 'kamna-store' ),
    ) );
}
add_action( 'after_setup_theme', 'kamna_store_setup' );


// ============================================================
// ENQUEUE ASSETS
// ============================================================

function kamna_store_enqueue_assets() {
    wp_enqueue_style(
        'kamna-store-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@700&display=swap',
        array(), null
    );
    wp_enqueue_style(
        'kamna-store-style',
        get_stylesheet_uri(),
        array( 'kamna-store-fonts' ),
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_script(
        'kamna-store-js',
        get_template_directory_uri() . '/assets/js/store.js',
        array( 'jquery' ),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'kamna_store_enqueue_assets' );


// ============================================================
// WOOCOMMERCE CUSTOMIZATIONS
// ============================================================

/**
 * Remove default WooCommerce breadcrumbs (we use our own).
 */
add_action( 'woocommerce_before_main_content', 'kamna_woo_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content',  'kamna_woo_wrapper_end',   10 );

function kamna_woo_wrapper_start() {
    echo '<section class="woo-content section"><div class="container">';
}
function kamna_woo_wrapper_end() {
    echo '</div></section>';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );


/**
 * Customize the number of products per row.
 */
function kamna_woo_loop_columns() {
    return 3;
}
add_filter( 'loop_shop_columns', 'kamna_woo_loop_columns' );


/**
 * Show custom sale badge text.
 */
function kamna_woo_sale_flash( $html, $post, $product ) {
    return '<span class="onsale">Sale!</span>';
}
add_filter( 'woocommerce_sale_flash', 'kamna_woo_sale_flash', 10, 3 );


/**
 * Add custom message above checkout form.
 */
function kamna_checkout_message() {
    if ( ! is_checkout() ) return;
    echo '<p class="checkout-message">' .
        esc_html__( 'Secure checkout. Your data is safe with us.', 'kamna-store' ) .
    '</p>';
}
add_action( 'woocommerce_before_checkout_form', 'kamna_checkout_message', 5 );


/**
 * Add "Free shipping" note to cart if applicable.
 */
function kamna_free_shipping_notice() {
    $threshold = 500; // ₹500 free shipping threshold
    $cart_total = WC()->cart ? WC()->cart->subtotal : 0;
    $remaining  = $threshold - $cart_total;

    if ( $remaining > 0 ) {
        echo '<p class="free-shipping-notice">' .
            sprintf(
                esc_html__( 'Add ₹%s more to get FREE shipping!', 'kamna-store' ),
                esc_html( number_format( $remaining, 2 ) )
            ) .
        '</p>';
    } else {
        echo '<p class="free-shipping-notice free-shipping-notice--qualified">' .
            esc_html__( '🎉 You qualify for FREE shipping!', 'kamna-store' ) .
        '</p>';
    }
}
add_action( 'woocommerce_before_cart', 'kamna_free_shipping_notice' );


/**
 * Remove WooCommerce default sidebar on shop pages.
 */
function kamna_woo_remove_sidebar() {
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'kamna_woo_remove_sidebar' );


/**
 * Add a custom field to product pages: "Built With" tech note.
 * (Demonstrates use of WooCommerce hooks for custom fields)
 */
function kamna_product_custom_field_display() {
    global $product;
    $built_with = get_post_meta( $product->get_id(), '_built_with', true );
    if ( $built_with ) {
        echo '<p class="product-tech"><strong>' .
            esc_html__( 'Built With: ', 'kamna-store' ) .
            '</strong>' . esc_html( $built_with ) . '</p>';
    }
}
add_action( 'woocommerce_single_product_summary', 'kamna_product_custom_field_display', 25 );


// ============================================================
// WIDGET AREAS
// ============================================================

function kamna_store_register_sidebars() {
    register_sidebar( array(
        'name'          => __( 'Shop Sidebar', 'kamna-store' ),
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="shop-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="shop-widget__title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'kamna_store_register_sidebars' );


// ============================================================
// SECURITY
// ============================================================
remove_action( 'wp_head', 'wp_generator' );
