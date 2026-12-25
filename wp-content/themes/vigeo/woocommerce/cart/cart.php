<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>
<div class="row">
    <div class="col-md-12">

    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="select_packages mb-3">
            <h5><span>1</span>Your Selected Package</h5>
        </div>

        <form class="woocommerce-cart-form cart-table table-responsive vigeo-responsive"
            action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
            <?php do_action( 'woocommerce_before_cart_table' ); ?>

            <table
                class="shop_table cart_table shop_table_responsive responsive_table cart woocommerce-cart-form__contents table table-bordered"
                cellspacing="0">
                <thead>
                    <tr>
                        <th class="cart-col-image"><?php echo esc_html__( 'Image', 'wellnez' ); ?></th>
                        <th class="cart-col-productname"><?php echo esc_html__( 'Product Name', 'wellnez' ); ?></th>
                        <!-- <th class="cart-col-price"><?php echo esc_html__( 'Price/Unit', 'wellnez' ); ?></th>
                        <th class="cart-col-quantity"><?php echo esc_html__( 'Quantity', 'wellnez' ); ?></th> -->
                        <th class="cart-col-total"><?php echo esc_html__( 'Total', 'wellnez' ); ?></th>
                        <th class="cart-col-remove"><?php echo esc_html__( 'Remove', 'wellnez' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php do_action( 'woocommerce_before_cart_contents' ); ?>

                    <?php
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					?>
                    <tr
                        class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

                        <td class="product-name" data-title="<?php echo esc_attr__( 'Product', 'wellnez' ); ?>">
                            <?php
                                $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( array('120','120') ), $cart_item, $cart_item_key );

                                if ( ! $product_permalink ) {
                                    echo wp_kses_post($thumbnail); // PHPCS: XSS ok.
                                } else {
                                    printf( '<a class="cart-productimage" href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
                                }

                                do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

                                // Meta data.
                                echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.

                                // Backorder notification.
                                if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                                    echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'wellnez' ) . '</p>', $product_id ) );
                                }
?>





                        </td>
                        <td data-title="<?php echo esc_attr__( 'Name', 'wellnez' ); ?>">
                            <?php
								if ( ! $product_permalink ) {
									echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
								} else {
									echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a class="cart-productname" href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
								}
                                $product_id = $_product->get_id();
                                $product = wc_get_product($product_id);

                                $countries = wp_get_post_terms($product_id, 'country');
                                $cities = wp_get_post_terms($product_id, 'city');

                            $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];
                            $city_names = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];

                            $start_date = get_field('start_date', $product_id);
                            $end_date = get_field('end_date', $product_id);
                            $duration = get_field('duration', $product_id);

                            
                            if ($start_date) {
                                $start_date = DateTime::createFromFormat('Ymd', $start_date)->format('j M');
                            }
                            if ($end_date) {
                                $end_date = DateTime::createFromFormat('Ymd', $end_date)->format('j M Y');
                            }
                            $room_types = get_field('room_types', $product_id);
                            $additional_services = get_field('additional_services', $product_id);
                            $price = $product ? $product->get_price_html() : '';
							?>
                            <div class="cart-meta">
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                        alt="Location" class="">
                                    <?php echo esc_html(
                                                                implode(', ', $city_names) .
                                                                (!empty($city_names) && !empty($country_names) ? ', ' : '') .
                                                                implode(', ', $country_names)
                                                            ); ?>
                                </a>
                                <a href="javascript:void(0);" class="vigeo-date">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar.svg'); ?>"
                                        alt="Calendar Outline" class="">
                                    <?php if ($start_date && $end_date) : ?>
                                    <?php echo esc_html($start_date . ' - ' . $end_date); ?>
                                    <?php endif; ?>
                                </a>
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-o-clock.svg'); ?>"
                                        alt="Duration" class="">
                                    <?php echo esc_html($duration); ?>
                                </a>
                            </div>
                            <?php if (!empty($room_types)) : ?>

                            <div class="cart-select-field-group">

                                <div class="cart-select-field">

                                    <button type="button" class="cart-select-btn"
                                        id="cart-select-btn-<?php echo esc_attr($cart_item_key); ?>">

                                        <span class="cart-text"
                                            id="cart-selected-text-<?php echo esc_attr($cart_item_key); ?>">
                                            Select Room Types *
                                        </span>

                                        <span>
                                            <img decoding="async" src="<?php echo esc_url(
                            get_stylesheet_directory_uri() . '/assets/images/icon-arrow-down.svg'
                        ); ?>" alt="arrow-down">
                                        </span>

                                    </button>


                                    <div class="cart-select-dropdown">

                                        <?php foreach ($room_types as $room_type) : ?>

                                        <?php
                                        // ACF Relationship can return ID or WP_Post object
                                        $room_type_id = is_object($room_type)
                                            ? $room_type->ID
                                            : $room_type;

                                        $room_type_title = get_the_title($room_type_id);

                                       $room_type_price_original = get_field('price', $room_type_id);
    
    // FOX Currency Switcher နဲ့ ပြောင်းမယ်
    $room_type_price = $room_type_price_original;
    
    if (class_exists('WOOCS') && is_numeric($room_type_price_original)) {
        global $WOOCS;
        
        // လက်ရှိငွေကြေးရဲ့ rate ကိုယူမယ်
        $current_currency = $WOOCS->current_currency;
        $currencies = $WOOCS->get_currencies();
        
        // rate ရှိရင် ပြောင်းမယ်
        if (isset($currencies[$current_currency]) && isset($currencies[$current_currency]['rate'])) {
            $rate = floatval($currencies[$current_currency]['rate']);
            $room_type_price = floatval($room_type_price_original) * $rate;
        }
        
        // Decimal places ကိုလည်း ချိန်ညှိပေးမယ်
        if (isset($currencies[$current_currency]['decimals'])) {
            $decimals = intval($currencies[$current_currency]['decimals']);
            $room_type_price = number_format($room_type_price, $decimals, '.', '');
        }
    }
                                        ?>

                                        <label class="cart-option">

                                            <input type="radio"
                                                name="room_type[<?php echo esc_attr($cart_item_key); ?>]"
                                                class="vigeo-room_type-radio"
                                                value="<?php echo esc_attr($room_type_id); ?>" data-price-currency-symbol="<?php echo esc_attr(get_woocommerce_currency_symbol()); ?>"
                                                data-price="<?php echo esc_attr($room_type_price); ?>" <?php
                                                if (
                                                    !empty($cart_item['retreat_addons']['room_type']) &&
                                                    $cart_item['retreat_addons']['room_type'] == $room_type_id
                                                ) {
                                                    echo 'checked';
                                                }
                                                ?> required hidden>

                                            <span class="room-type-name">
                                                <?php echo esc_html($room_type_title); ?>
                                            </span>

                                            <?php if ($room_type_price !== '' && $room_type_price !== null) : ?>

                                            <span class="room-type-price">
                                                +<?php echo wc_price($room_type_price); ?>
                                            </span>

                                            <?php endif; ?>

                                        </label>

                                        <?php endforeach; ?>

                                    </div>

                                </div>

                            </div>

                            <?php endif; ?>
                            <div class="vigeo-cart-price">
                                <div>
                                    <span class="product-price"
                                        data-title="<?php echo esc_attr__( 'Price', 'wellnez' ); ?>">
                                        <?php
                                            //echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                        ?>
                                        <?php echo wp_kses_post( $price ); ?>
                                    </span>/ Person
                                </div>
                                <div>
                                    <div class="product-quantity"
                                        data-title="<?php echo esc_attr__( 'Quantity', 'wellnez' ); ?>">
                                        <?php
                                        if ( $_product->is_sold_individually() ) {
                                            $product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
                                        } else {
                                            $product_quantity = woocommerce_quantity_input(
                                                array(
                                                    'input_name'   => "cart[{$cart_item_key}][qty]",
                                                    'input_value'  => $cart_item['quantity'],
                                                    'max_value'    => $_product->get_max_purchase_quantity(),
                                                    'min_value'    => '0',
                                                    'product_name' => $_product->get_name(),
                                                ),
                                                $_product,
                                                false
                                            );
                                        }

                                        echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="vigeo-additional-services">

                                <?php if (!empty($additional_services)) : ?>

                                <div class="additional-services-wrapper">

                                    <h3 class="additional-services-title">
                                        Add Additional Services
                                    </h3>

                                    <div class="additional-service-list">

                                        <?php foreach ($additional_services as $service) : ?>

                                        <?php
                                                // ACF can return WP_Post object or ID
                                                $service_id = is_object($service)
                                                    ? $service->ID
                                                    : $service;

                                                $service_name = get_the_title($service_id);

                                                $service_price_original = get_field(
                                                    'price',
                                                    $service_id
                                                );
                    // FOX Currency Switcher နဲ့ ပြောင်းမယ်
    $service_price = $service_price_original;
    
    if (class_exists('WOOCS') && is_numeric($service_price_original)) {
        global $WOOCS;
        
        // လက်ရှိငွေကြေးရဲ့ rate ကိုယူမယ်
        $current_currency = $WOOCS->current_currency;
        $currencies = $WOOCS->get_currencies();
        
        // rate ရှိရင် ပြောင်းမယ်
        if (isset($currencies[$current_currency]) && isset($currencies[$current_currency]['rate'])) {
            $rate = floatval($currencies[$current_currency]['rate']);
            $service_price = floatval($service_price_original) * $rate;
        }
        
        // Decimal places ကိုလည်း ချိန်ညှိပေးမယ်
        if (isset($currencies[$current_currency]['decimals'])) {
            $decimals = intval($currencies[$current_currency]['decimals']);
            $service_price = number_format($service_price, $decimals, '.', '');
        }
    }
                                                ?>

                                        <div class="additional-service-item">

                                            <div class="service-name">
                                                <?php echo esc_html($service_name); ?>
                                            </div>

                                            <div class="service-price">
                                                <?php
                                                        echo wc_price($service_price);
                                                        ?>
                                            </div>

                                            <label class="service-add-btn">

                                                <input type="checkbox"
                                                    name="additional_services[<?php echo esc_attr($cart_item_key); ?>][]"
                                                    value="<?php echo esc_attr($service_id); ?>"
                                                    class="service-checkbox"
                                                    data-price="<?php echo esc_attr($service_price); ?>" <?php
                                                            if (
                                                                !empty($cart_item['retreat_addons']['additional_services']) &&
                                                                in_array(
                                                                    $service_id,
                                                                    $cart_item['retreat_addons']['additional_services']
                                                                )
                                                            ) {
                                                                echo 'checked';
                                                            }
                                                            ?> hidden>

                                                <span class="service-action">

                                                    <span class="add-icon">+</span>

                                                    <span class="action-text">
                                                        ADD
                                                    </span>

                                                </span>

                                            </label>

                                        </div>

                                        <?php endforeach; ?>

                                    </div>

                                </div>

                                <?php endif; ?>
                            </div>
                        </td>




                        <td class="product-subtotal" data-title="<?php echo esc_attr__( 'Total', 'wellnez' ); ?>">
                            <?php
                                echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
							?>
                        </td>
                        <td class="mini_cart_item" data-title="<?php echo esc_attr__( 'Remove', 'wellnez' ); ?>">
                            <?php
								// remove button
								echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									'woocommerce_cart_item_remove_link',
									sprintf(
										'<a href="%s" class="remove ml-3" aria-label="%s" data-product_id="%s" data-product_sku="%s" data-cart_item_key="%s"><i class="fal fa-trash-alt"></i></a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										esc_html__( 'Remove this item', 'wellnez' ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() ),
										esc_attr( $cart_item_key )
									),
									$cart_item_key
								);
							?>
                        </td>
                    </tr>
                    <?php
				}
			}
			?>

                    <?php do_action( 'woocommerce_cart_contents' ); ?>

                    <tr>
                        <td colspan="6" class="actions">
                            <!-- <?php //if ( wc_coupons_enabled() ) { ?>
                            <div class="vs-cart-coupon">
                                <input type="text" name="coupon_code" class="form-control" id="coupon_code" value=""
                                    placeholder="<?php //echo esc_attr__( 'Enter Coupon Code', 'wellnez' ); ?>" />
                                <button type="submit" class="vs-btn" name="apply_coupon"
                                    value="<?php //echo esc_attr__( 'Apply coupon', 'wellnez' ); ?>"><?php //echo esc_attr__( 'Submit', 'wellnez' ); ?></button>
                                <?php //do_action( 'woocommerce_cart_coupon' ); ?>
                            </div>
                            <?php //} ?> -->
                            <?php
						$wellnez_shop_page_url = get_permalink( wc_get_page_id( 'shop' ) );
					?>
                            <button type="submit" class=" vigeo-update_cart" name="update_cart"
                                value="<?php echo esc_attr__( 'Update cart', 'wellnez' ); ?>"><?php echo esc_html__( ' Update cart', 'wellnez' ); ?></button>
                            <!-- <a href="<?php echo esc_url( $wellnez_shop_page_url ); ?>"
                                class="vs-btn"><?php echo esc_html__('Continue Shopping','wellnez'); ?></a> -->


                            <div class="wc-proceed-to-checkout vigeo-proceed-to-checkout mt-3">
                                <?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
                            </div>


                            <?php do_action( 'woocommerce_cart_actions' ); ?>

                            <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>


                        </td>
                    </tr>

                    <?php do_action( 'woocommerce_after_cart_contents' ); ?>
                </tbody>
            </table>
            <?php do_action( 'woocommerce_after_cart_table' ); ?>
        </form>
        <div class="select_packages mb-3">
            <h5><span>2</span>Payment Details</h5>
        </div>
        <div class="select_packages mb-3">
            <h5><span>3</span>Confirmation</h5>
        </div>
    </div>
    <div class="col-md-4">
        <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

        <?php
	/**
	 * Cart collaterals hook.
	 *
	 * @hooked woocommerce_cross_sell_display
	 * @hooked woocommerce_cart_totals - 10
	 */
	do_action( 'woocommerce_cart_collaterals' );
?>
    </div>
</div>


<?php do_action( 'woocommerce_after_cart' ); ?>