<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
    <div class="container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
            <?php bloginfo( 'name' ); ?>
        </a>

        <nav class="main-nav" aria-label="Primary">
            <?php wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => false,
            ) ); ?>
        </nav>

        <!-- WooCommerce Cart Icon -->
        <?php if ( function_exists( 'WC' ) ) : ?>
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-link">
                🛒
                <?php if ( WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
                    <span class="cart-count">
                        <?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?>
                    </span>
                <?php endif; ?>
                <?php esc_html_e( 'Cart', 'kamna-store' ); ?>
            </a>
        <?php endif; ?>
    </div>
</header>

<main class="site-main" role="main">
