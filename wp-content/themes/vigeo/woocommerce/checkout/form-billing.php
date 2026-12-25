<?php
/**
 * Checkout billing information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-billing.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 * @global WC_Checkout $checkout
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-billing-fields">
    <?php if ( wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>

    <h2 class="h4"><?php echo esc_html__( 'Billing &amp; Shipping', 'wellnez' ); ?></h2>

    <?php else : ?>

    <h2 class="h4"><?php echo esc_html__( 'Billing details', 'wellnez' ); ?></h2>

    <?php endif; ?>

    <?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>

    <div class="woocommerce-billing-fields__field-wrapper">
        <div class="row">
            <?php
            $fields = $checkout->get_checkout_fields( 'billing' );
            
            // 1. First Name - col-lg-6
            if ( isset($fields['billing_first_name']) ) {
                $fields['billing_first_name']['class'] = array('col-lg-6');
                $fields['billing_first_name']['label'] = 'First Name';
                $fields['billing_first_name']['label_class'] = array('');
                $fields['billing_first_name']['placeholder'] = 'First Name';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_first_name', $fields['billing_first_name'], $checkout->get_value( 'billing_first_name' ) );
                //echo '</div>';
            }
            
            // 2. Last Name - col-lg-6
            if ( isset($fields['billing_last_name']) ) {
                $fields['billing_last_name']['class'] = array('col-lg-6');
                $fields['billing_last_name']['label'] = 'Last Name';
                $fields['billing_last_name']['label_class'] = array('');
                $fields['billing_last_name']['placeholder'] = 'Last Name';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_last_name', $fields['billing_last_name'], $checkout->get_value( 'billing_last_name' ) );
                //echo '</div>';
            }
            
            // 3. Phone - col-lg-6
            if ( isset($fields['billing_phone']) ) {
                $fields['billing_phone']['class'] = array('col-lg-6');
                $fields['billing_phone']['label'] = 'Phone';
                $fields['billing_phone']['label_class'] = array('');
				$fields['billing_phone']['required'] = true ;
                $fields['billing_phone']['placeholder'] = 'Phone';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_phone', $fields['billing_phone'], $checkout->get_value( 'billing_phone' ) );
                //echo '</div>';
            }
            
            // 4. Email - col-lg-6
            if ( isset($fields['billing_email']) ) {
                $fields['billing_email']['class'] = array('col-lg-6');
                $fields['billing_email']['label'] = 'Email';
                $fields['billing_email']['label_class'] = array('');
                $fields['billing_email']['placeholder'] = 'Email';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_email', $fields['billing_email'], $checkout->get_value( 'billing_email' ) );
                //echo '</div>';
            }
            
            // 5. Address - col-12
            if ( isset($fields['billing_address_1']) ) {
                $fields['billing_address_1']['class'] = array('col-12');
                $fields['billing_address_1']['label'] = 'Address';
                $fields['billing_address_1']['label_class'] = array('');
                $fields['billing_address_1']['placeholder'] = 'Address';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_address_1', $fields['billing_address_1'], $checkout->get_value( 'billing_address_1' ) );
                //echo '</div>';
            }
            
            // 6. City - col-lg-6
            if ( isset($fields['billing_city']) ) {
                $fields['billing_city']['class'] = array('col-lg-6');
                $fields['billing_city']['label'] = 'City';
                $fields['billing_city']['label_class'] = array('');
                $fields['billing_city']['placeholder'] = 'City';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_city', $fields['billing_city'], $checkout->get_value( 'billing_city' ) );
                //echo '</div>';
            }
            
            // 7. State - col-lg-6
            if ( isset($fields['billing_state']) ) {
                $fields['billing_state']['class'] = array('col-lg-6');
                $fields['billing_state']['label'] = 'State';
                $fields['billing_state']['label_class'] = array('');
                $fields['billing_state']['placeholder'] = 'State';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_state', $fields['billing_state'], $checkout->get_value( 'billing_state' ) );
                //echo '</div>';
            }
            
            // 8. Postcode - col-lg-6
            if ( isset($fields['billing_postcode']) ) {
                $fields['billing_postcode']['class'] = array('col-lg-6');
                $fields['billing_postcode']['label'] = 'Postcode';
                $fields['billing_postcode']['label_class'] = array('');
                $fields['billing_postcode']['placeholder'] = 'Postcode';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_postcode', $fields['billing_postcode'], $checkout->get_value( 'billing_postcode' ) );
                //echo '</div>';
            }
            
            // 9. Country - col-lg-6
            if ( isset($fields['billing_country']) ) {
                $fields['billing_country']['class'] = array('col-lg-6');
                $fields['billing_country']['label'] = 'Country';
                $fields['billing_country']['label_class'] = array('');
                $fields['billing_country']['placeholder'] = 'Country';
                //echo '<div class="">';
                woocommerce_form_field( 'billing_country', $fields['billing_country'], $checkout->get_value( 'billing_country' ) );
                //echo '</div>';
            }
            ?>
        </div>
    </div>

    <?php do_action( 'woocommerce_after_checkout_billing_form', $checkout ); ?>
    <div class="billing-actions">
        <button type="button" class="btn btn-save" id="billing-save-btn">
            <i class="fas fa-save"></i> Save
        </button>
        <button type="button" class="btn btn-reset" id="billing-reset-btn">
            <i class="fas fa-undo"></i> Reset
        </button>
    </div>
</div>

<?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
<div class="woocommerce-account-fields">
    <?php if ( ! $checkout->is_registration_required() ) : ?>

    <p class="form-row form-row-wide create-account custom-checkbox">
        <input class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" id="createaccount"
            <?php checked( ( true === $checkout->get_value( 'createaccount' ) || ( true === apply_filters( 'woocommerce_create_account_default_checked', false ) ) ), true ); ?>
            type="checkbox" name="createaccount" value="1" />
        <label for="createaccount" class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
            <span><?php echo esc_html__( 'Create an account?', 'wellnez' ); ?></span>
            <span class="checkmark"></span>
        </label>
    </p>

    <?php endif; ?>

    <?php do_action( 'woocommerce_before_checkout_registration_form', $checkout ); ?>

    <?php if ( $checkout->get_checkout_fields( 'account' ) ) : ?>

    <div class="create-account">
        <?php foreach ( $checkout->get_checkout_fields( 'account' ) as $key => $field ) : ?>
        <?php woocommerce_form_field( $key, $field, $checkout->get_value( $key ) ); ?>
        <?php endforeach; ?>
        <div class="clear"></div>
    </div>

    <?php endif; ?>

    <?php do_action( 'woocommerce_after_checkout_registration_form', $checkout ); ?>
</div>
<?php endif; ?>