<?php
/**
 * Empty cart page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-empty.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked wc_empty_cart_message - 10
 */
do_action( 'woocommerce_cart_is_empty' );
?>

<div class="row">
    <div class="col-lg-9 col-md-9 col-sm-12 mx-auto">

        <div class="checkout-progress">

            <div class="progress-line"></div>

            <div class="progress-step step-1 active">
                <div class="step-circle">1</div>
                <div class="step-label">
                    <?php echo esc_html__( 'Items To Pay For', 'wellnez' ); ?>
                </div>
            </div>

            <div class="progress-step step-2">
                <div class="step-circle">2</div>
                <div class="step-label">
                    <?php echo esc_html__( 'Payment Details', 'wellnez' ); ?>
                </div>
            </div>

            <div class="progress-step step-3">
                <div class="step-circle">3</div>
                <div class="step-label">
                    <?php echo esc_html__( 'Confirmation', 'wellnez' ); ?>
                </div>
            </div>

        </div>

    </div>
</div>

<div class="d-flex justify-content-center mb-4">

    <div class="empty_cart text-center">

        <?php
        // Empty cart message.
        // echo '<h3 class="pt-5 pb-5 vigeo-empty-content">' . esc_html__( 'Currently you have no bookings selected.', 'wellnez' ) . '</h3>';

        if ( wc_get_page_id( 'shop' ) > 0 ) :
        ?>

        <img class="vigeo-empty-icon"
            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/Cart_Empty.svg' ); ?>"
            alt="<?php echo esc_attr__( 'Cart Empty Icon', 'wellnez' ); ?>">

        <h3 class="pt-5 pb-5 vigeo-empty-content">
            <?php echo esc_html__( 'Currently you have no bookings selected.', 'wellnez' ); ?>
        </h3>

        <a class="vigeo-default-btn" href="<?php echo esc_url( get_permalink( get_page_by_path( 'retreats' ) ) ); ?>">
            <?php echo esc_html__( 'Look at our Retreats', 'wellnez' ); ?>
        </a>

        <?php endif; ?>

    </div>

</div>