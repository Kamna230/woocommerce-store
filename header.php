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

        <!-- WooCommerce Cart Icon (opens mini-cart panel) -->
        <?php if ( function_exists( 'WC' ) ) : ?>
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-link" aria-haspopup="true" aria-label="<?php esc_attr_e( 'Open cart', 'kamna-store' ); ?>">
                🛒
                <span class="cart-count" id="cart-count-badge"
                      <?php echo ( WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) ? '' : 'style="display:none"'; ?>>
                    <?php echo WC()->cart ? esc_html( WC()->cart->get_cart_contents_count() ) : '0'; ?>
                </span>
                <span><?php esc_html_e( 'Cart', 'kamna-store' ); ?></span>
            </a>
        <?php endif; ?>

        <!-- Mobile Nav Toggle -->
        <button class="nav-toggle-store" id="nav-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'kamna-store' ); ?>">
            <span></span><span></span><span></span>
        </button>

    </div>
</header>

<!-- =====================================================
     MINI-CART SLIDE-IN PANEL
     ===================================================== -->
<div id="mini-cart-overlay" class="mini-cart-overlay" aria-hidden="true"></div>

<aside id="mini-cart-panel" class="mini-cart-panel" aria-hidden="true" aria-label="<?php esc_attr_e( 'Shopping cart', 'kamna-store' ); ?>">
    <div class="mini-cart-panel__header">
        <h3><?php esc_html_e( 'Your Cart', 'kamna-store' ); ?></h3>
        <button id="mini-cart-close" class="mini-cart-close" aria-label="<?php esc_attr_e( 'Close cart', 'kamna-store' ); ?>">&#x2715;</button>
    </div>

    <div class="mini-cart-panel__body" id="mini-cart-body">
        <?php if ( function_exists( 'WC' ) && WC()->cart ) :
            $cart_items = WC()->cart->get_cart();
            if ( $cart_items ) : ?>
                <ul class="mini-cart-items">
                    <?php foreach ( $cart_items as $item ) :
                        $product = $item['data'];
                        ?>
                        <li class="mini-cart-item">
                            <?php echo $product->get_image( array( 60, 60 ) ); ?>
                            <div class="mini-cart-item__info">
                                <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
                                    <?php echo esc_html( $product->get_name() ); ?>
                                </a>
                                <span class="mini-cart-item__qty">
                                    <?php echo esc_html( $item['quantity'] ); ?> &times;
                                    <?php echo wp_kses_post( $product->get_price_html() ); ?>
                                </span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mini-cart-panel__total">
                    <strong><?php esc_html_e( 'Total:', 'kamna-store' ); ?></strong>
                    <?php echo wp_kses_post( WC()->cart->get_cart_total() ); ?>
                </div>
            <?php else : ?>
                <p class="mini-cart-empty"><?php esc_html_e( 'Your cart is empty.', 'kamna-store' ); ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if ( function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty() ) : ?>
        <div class="mini-cart-panel__footer">
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn--outline" style="width:100%;text-align:center;margin-bottom:.5rem;">
                <?php esc_html_e( 'View Cart', 'kamna-store' ); ?>
            </a>
            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn--primary" style="width:100%;text-align:center;">
                <?php esc_html_e( 'Checkout', 'kamna-store' ); ?>
            </a>
        </div>
    <?php endif; ?>
</aside>

<main class="site-main" role="main">
