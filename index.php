<?php
/**
 * Main template — Home / Shop page.
 *
 * @package KamnaStore
 */
get_header(); ?>

    <!-- HERO BANNER -->
    <section class="store-hero" aria-label="<?php esc_attr_e( 'Store Banner', 'kamna-store' ); ?>">
        <div class="container">
            <h1><?php esc_html_e( 'Welcome to the Store', 'kamna-store' ); ?></h1>
            <p><?php esc_html_e( 'Discover our collection — quality products, great prices.', 'kamna-store' ); ?></p>
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--accent">
                <?php esc_html_e( 'Shop Now →', 'kamna-store' ); ?>
            </a>
        </div>
    </section>

    <!-- PRODUCT CATEGORIES -->
    <section class="section" aria-label="<?php esc_attr_e( 'Categories', 'kamna-store' ); ?>">
        <div class="container">
            <h2><?php esc_html_e( 'Shop by Category', 'kamna-store' ); ?></h2>

            <div class="categories-grid">
                <?php
                $categories = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => false,
                    'number'     => 6,
                ) );

                if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                    foreach ( $categories as $category ) :
                        $thumbnail_id  = get_term_meta( $category->term_id, 'thumbnail_id', true );
                        $thumbnail_url = $thumbnail_id
                            ? wp_get_attachment_url( $thumbnail_id )
                            : wc_placeholder_img_src();
                        $cat_url = get_term_link( $category );
                        ?>
                        <a href="<?php echo esc_url( $cat_url ); ?>" class="category-tile">
                            <img src="<?php echo esc_url( $thumbnail_url ); ?>"
                                 alt="<?php echo esc_attr( $category->name ); ?>"
                                 loading="lazy">
                            <div class="category-tile__name">
                                <?php echo esc_html( $category->name ); ?>
                            </div>
                        </a>
                    <?php endforeach;
                else : ?>
                    <p><?php esc_html_e( 'No categories found.', 'kamna-store' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS -->
    <section class="products-section section" aria-label="<?php esc_attr_e( 'Featured Products', 'kamna-store' ); ?>">
        <div class="container">
            <h2><?php esc_html_e( 'Featured Products', 'kamna-store' ); ?></h2>

            <?php
            echo do_shortcode( '[products limit="6" columns="3" visibility="featured"]' );
            ?>

            <div style="text-align:center; margin-top: 2rem;">
                <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--outline">
                    <?php esc_html_e( 'View All Products →', 'kamna-store' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- LATEST ARRIVALS -->
    <section class="products-section" style="background: #fff; padding: 3rem 0;" aria-label="<?php esc_attr_e( 'New Arrivals', 'kamna-store' ); ?>">
        <div class="container">
            <h2><?php esc_html_e( 'New Arrivals', 'kamna-store' ); ?></h2>
            <?php echo do_shortcode( '[products limit="3" columns="3" orderby="date" order="DESC"]' ); ?>
        </div>
    </section>

<?php get_footer(); ?>
