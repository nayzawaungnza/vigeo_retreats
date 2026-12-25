echo '<div class="header-actions d-flex align-items-center gap-5">';
    // Cart Icon
    if ( class_exists( 'WooCommerce' ) ) {
    echo '<a href="' . esc_url( wc_get_cart_url() ) . '" class="vigeo-cart">';
        echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/Vigeo_Cart.png' ) . '" alt="Cart"
            class="cart-icon">';

        echo '<span class="cart-count">';
            echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
            echo '</span>';

        echo '</a>';
    }

    // List viego-blog
    echo '<a href="' . esc_url( home_url('/list-your-venue/') ) . '" class="vigeo-btn style3">';
        echo 'List Your Venue';
        echo '</a>';

    echo '</div>';


<div class="vs-viego-blog">

    <?php if (has_post_thumbnail()) : ?>
    <!-- viego-blog Image -->
    <div class="vigeo-image">
        <a href="<?php echo esc_url(get_permalink()); ?>">
            <?php the_post_thumbnail('viego-blog-post-image-one', ['class' => 'w-100']); ?>
        </a>

    </div>
    <?php endif; ?>

    <div class="vigeo-content">
        <?php if ($read_time ) : ?>
        <a href="javascript:void(0);" class="vigeo-rate">
            <img src=" <?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-read-time.svg"
                alt="read time">
            shwo read time text
        </a>
        <?php endif; ?>
        <?php
                            if (get_the_title()) :
                                $vigeo_title_length = !empty($settings['title_count']) ? $settings['title_count'] : 6;
                            ?>
        <h3 class="viego-blog-title vigeo-blog-title h4 mb-10">
            <a href="<?php echo esc_url(get_permalink()); ?>">
                <?php echo wp_kses_post(wp_trim_words(get_the_title(), $vigeo_title_length, '')); ?>
            </a>
        </h3>
        <?php endif; ?>

        <?php
                            if ($settings['enable_excerpt'] === 'yes') :
                            ?>
        <p class="viego-blog-text vigeo-blog-text">
            <?php echo wp_kses_post($short_description); ?>
        </p>
        <?php endif; ?>



        <div class="viego-blog-meta">

            <a href="javascript:void(0);" class="vigeo-a-text">
                category show
            </a>
            <?php if (!empty($settings['view_more_btn_text'])) : ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="vigeo-outline-btn">
                <?php echo esc_html($settings['view_more_btn_text']); ?>

            </a>
            <?php endif; ?>



        </div>

    </div>

</div>