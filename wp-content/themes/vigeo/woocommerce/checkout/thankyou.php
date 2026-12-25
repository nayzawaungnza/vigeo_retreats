<?php
/**
 * Thankyou page
 *
 * Custom WooCommerce thank-you / order confirmation layout.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>



<div class="woocommerce-order vigeo-order-confirmation">

    <?php if ( $order ) : ?>

    <?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

    <?php if ( $order->has_status( 'failed' ) ) : ?>

    <div class="vigeo-order-failed">
        <h2><?php esc_html_e( 'Order Payment Failed', 'wellnez' ); ?></h2>
        <p>
            <?php esc_html_e( 'Unfortunately your order cannot be processed. Please attempt your purchase again.', 'wellnez' ); ?>
        </p>
        <div class="vigeo-order-actions">
            <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>">
                <?php esc_html_e( 'Pay Again', 'wellnez' ); ?>
            </a>
            <?php if ( is_user_logged_in() ) : ?>
            <a class="secondary" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
                <?php esc_html_e( 'My Account', 'wellnez' ); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php else : ?>



    <div class="vigeo-confirmation-header">
        <h1 class="vigeo-order-confirm-title"><?php esc_html_e( 'Order Confirmation', 'wellnez' ); ?></h1>
        <img class="vigeo-empty-icon"
            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/Order_Confirmation.svg' ); ?>"
            alt="<?php echo esc_attr__( 'Order Confirmation Icon', 'wellnez' ); ?>">
        <p class="vigeo-order-confirmation-message">
            <?php esc_html_e( 'Thank you for choosing us. Your booking has been received successfully. Please keep the information below for your records.', 'wellnez' ); ?>
        </p>
    </div>

    <div class="vigeo-confirmation-icon" aria-hidden="true">
        <div class="vigeo-bag">
            <div class="vigeo-bag-handle"></div>
            <div class="vigeo-lotus">
                <span class="petal-center"></span>
                <span class="petal-left"></span>
                <span class="petal-right"></span>
                <span class="petal-bottom-left"></span>
                <span class="petal-bottom-right"></span>
            </div>
        </div>
        <div class="vigeo-confirmation-dot"></div>
    </div>

    <div class="vigeo-confirmation-message">
        <h2><?php esc_html_e( 'Thank You for your order!', 'wellnez' ); ?></h2>
        <p>
            <?php esc_html_e( 'Please check your email/phone for confirmation and order details.', 'wellnez' ); ?>
        </p>
    </div>

    <?php if ( $order->get_billing_email() ) : ?>
    <div class="vigeo-contact">
        <?php esc_html_e( 'For any questions or concerns contact', 'wellnez' ); ?>
        <a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>">
            <?php echo esc_html( $order->get_billing_email() ); ?>
        </a>
    </div>
    <?php endif; ?>

    <div class="vigeo-order-card">
        <h3><?php esc_html_e( 'Booking Information', 'wellnez' ); ?></h3>

        <div class="vigeo-order-details">
            <div class="vigeo-order-detail">
                <span><?php esc_html_e( 'Order number', 'wellnez' ); ?></span>
                <strong><?php echo esc_html( $order->get_order_number() ); ?></strong>
            </div>

            <div class="vigeo-order-detail">
                <span><?php esc_html_e( 'Date', 'wellnez' ); ?></span>
                <strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
            </div>

            <div class="vigeo-order-detail">
                <span><?php esc_html_e( 'Email', 'wellnez' ); ?></span>
                <strong><?php echo esc_html( $order->get_billing_email() ); ?></strong>
            </div>

            <div class="vigeo-order-detail">
                <span><?php esc_html_e( 'Total', 'wellnez' ); ?></span>
                <strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
            </div>

            <?php if ( $order->get_payment_method_title() ) : ?>
            <div class="vigeo-order-detail">
                <span><?php esc_html_e( 'Payment method', 'wellnez' ); ?></span>
                <strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
            </div>
            <?php endif; ?>
        </div>

        <div class="vigeo-order-actions">
            <?php if ( is_user_logged_in() ) : ?>
            <a class="secondary" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
                <?php esc_html_e( 'My Account', 'wellnez' ); ?>
            </a>
            <?php endif; ?>

            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
                <?php esc_html_e( 'Continue Browsing', 'wellnez' ); ?>
            </a>
        </div>
    </div>

    <?php
            // Keep WooCommerce payment-method specific thank-you hooks.
            do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() );
            do_action( 'woocommerce_thankyou', $order->get_id() );
            ?>

    <?php endif; ?>

    <?php else : ?>

    <?php wc_get_template( 'checkout/review-order.php', array( 'order' => false ) ); ?>

    <?php endif; ?>

</div>