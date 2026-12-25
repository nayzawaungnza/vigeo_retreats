<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to:
 * yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$checkout = WC()->checkout();

?>

<?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

<?php
// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html(
        apply_filters(
            'woocommerce_checkout_must_be_logged_in_message',
            __( 'You must be logged in to checkout.', 'wellnez' )
        )
    );

    return;
}
?>


<form name="checkout" method="post" class="checkout woocommerce-checkout mt-40"
    action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

    <div class="row">

        <div class="col-lg-8 col-md-8">
            <div class="select_packages mb-3">
                <h5><span>1</span>Your Selected Package</h5>
            </div>
            <div class="select_packages mb-3">
                <h5><span>2</span>Payment Details</h5>
            </div>

            <?php if ( $checkout->get_checkout_fields() ) : ?>

            <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

            <?php do_action( 'woocommerce_checkout_billing' ); ?>

            <?php do_action( 'woocommerce_checkout_shipping' ); ?>

            <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

            <?php endif; ?>


            <!-- =====================================
                 PAYMENT
                 ===================================== -->

            <div class="vigeo-payment">

                <?php
                /*
                 * IMPORTANT:
                 *
                 * Do NOT use:
                 *
                 * do_action( 'woocommerce_checkout_payment' );
                 *
                 * Call the WooCommerce payment function directly.
                 */
                woocommerce_checkout_payment();
                ?>

            </div>


            <?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

            <div class="select_packages mb-3 mt-3">
                <h5><span>3</span>Confirmation</h5>
            </div>

        </div>


        <!-- =========================================
             ORDER REVIEW
             ========================================= -->

        <div class="col-lg-4 col-md-4">

            <div class="col-lg-12">

                <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

                <!-- <h4 class="mt-4 pt-lg-2" id="order_review_heading">
                    <?php //echo esc_html__( 'Your order', 'wellnez' ); ?>
                </h4> -->

                <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

                <div id="order_review" class="woocommerce-cart-form">

                    <div class="vigeo-order-review">

                        <h2 class="h4 summary-title mt-2 mx-3">
                            <?php echo esc_html__( 'Order Summary', 'wellnez' ); ?>
                        </h2>
                        <?php
                        /*
                         * Order Review only.
                         *
                         * Payment has been removed from this
                         * hook in functions.php.
                         */
                        do_action( 'woocommerce_checkout_order_review' );
                        ?>

                    </div>

                </div>

                <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

                <div class="safe-note">
                    <p><i class="far fa-shield-check"></i>Safe and secure payment. 100% authentic</p>
                </div>
            </div>

        </div>

    </div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>