<?php
/**
 *
 * @Packge      Wellnez
 * @Author      Vecuro
 * @version     1.0
 *
 */
add_filter( 'woocommerce_add_to_cart_redirect', 'vigeo_add_to_cart_redirect' );

function vigeo_add_to_cart_redirect( $url ) {

    if ( isset( $_REQUEST['add-to-cart'] ) ) {

        $product_id = absint( $_REQUEST['add-to-cart'] );

        if ( $product_id ) {

            // Store success message in WooCommerce session
            WC()->session->set(
                'vigeo_cart_success',
                'Added To Your Cart! Your Retreat is Saved and Ready for Checkout Whenever you are!'
            );

            // Redirect to the same product page
            return get_permalink( $product_id );
        }
    }

    return $url;
}

function redirect_venue_archive_to_venues_page() {
    if ( is_post_type_archive( 'venue' ) ) {
        wp_redirect( home_url( '/venues/' ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'redirect_venue_archive_to_venues_page' );
function redirect_destination_archive_to_service_page() {
    if ( is_post_type_archive( 'destination' ) && ! is_admin() ) {
        wp_redirect( home_url( '/service/destinations/' ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'redirect_destination_archive_to_service_page' );

add_filter( 'woocommerce_order_button_text', function( $button_text ) {
    return 'Submit';
} );
add_action(
    'wp',
    'vigeo_separate_checkout_payment'
);

function vigeo_separate_checkout_payment() {

    if (
        ! is_checkout()
        ||
        is_order_received_page()
    ) {
        return;
    }

    remove_action(
        'woocommerce_checkout_order_review',
        'woocommerce_checkout_payment',
        20
    );
}
/**
 * Get WooCommerce Product Add-Ons from cart item.
 */
function vigeo_get_cart_item_addons( $cart_item ) {

    if ( empty( $cart_item['addons'] ) ) {
        return array();
    }

    return $cart_item['addons'];
}


//
// add_action(
//     'woocommerce_after_cart_item_name',
//     'show_retreat_addons_in_cart',
//     10,
//     2
// );


// function show_retreat_addons_in_cart(
//     $cart_item,
//     $cart_item_key
// ){

//     $product_id = $cart_item['product_id'];


//     $addons = get_post_meta(
//         $product_id,
//         '_product_addons',
//         true
//     );


//     if(empty($addons)){
//         return;
//     }


//     echo '<div class="retreat-cart-addons">';


//     foreach($addons as $addon){


//         $addon_name = $addon['name'];
//         $addon_type = $addon['type'];


//         echo '<div class="addon-group">';

//         echo '<h4>';
//         echo esc_html($addon_name);
//         echo '</h4>';



//         /**
//          * Dropdown
//          */
//         if(
//             $addon_type === 'select'
//         ){

//             echo '<select 
//                 name="retreat_addon['.$cart_item_key.']['.$addon_name.']"
//             >';


//             echo '<option value="">Select</option>';


//             foreach($addon['options'] as $option){


//                 echo '<option 
//                 value="'.esc_attr($option['label']).'"
//                 >';


//                 echo esc_html($option['label']);


//                 if(!empty($option['price'])){

//                     echo ' (+'.wc_price($option['price']).')';

//                 }


//                 echo '</option>';


//             }


//             echo '</select>';

//         }



//         /**
//          * Multiple Choice
//          * (Radio)
//          */
//         elseif(
//             $addon_type === 'multiple_choice'
//         ){


//             foreach($addon['options'] as $index=>$option){


//                 echo '<label>';


//                 echo '<input 
//                 type="radio"
//                 name="retreat_addon['.$cart_item_key.']['.$addon_name.']"
//                 value="'.esc_attr($option['label']).'"
//                 >';


//                 echo esc_html($option['label']);


//                 if(!empty($option['price'])){

//                     echo ' (+'.wc_price($option['price']).')';

//                 }


//                 echo '</label><br>';


//             }


//         }



//         /**
//          * Checkbox
//          */
//         elseif(
//             $addon_type === 'checkbox'
//         ){


//             foreach($addon['options'] as $option){


//                 echo '<label>';


//                 echo '<input 
//                 type="checkbox"
//                 name="retreat_addon['.$cart_item_key.']['.$addon_name.'][]"
//                 value="'.esc_attr($option['label']).'"
//                 >';


//                 echo esc_html($option['label']);


//                 if(!empty($option['price'])){

//                     echo ' (+'.wc_price($option['price']).')';

//                 }


//                 echo '</label><br>';


//             }


//         }


//         echo '</div>';

//     }


//     echo '</div>';

// }
/**
 * Save retreat Room Type + Additional Services
 * when WooCommerce Update Cart is clicked.
 */
add_filter(
    'woocommerce_update_cart_action_cart_updated',
    'vigeo_save_retreat_cart_addons',
    20
);

function vigeo_save_retreat_cart_addons( $cart_updated ) {

    if ( ! WC()->cart ) {
        return $cart_updated;
    }

    /*
     * Make sure this is our Update Cart request.
     */
    if ( empty( $_POST['update_cart'] ) ) {
        return $cart_updated;
    }


    /*
     * Get posted addon data.
     */
    $room_types = isset( $_POST['room_type'] )
        ? wp_unslash( $_POST['room_type'] )
        : array();

    $additional_services = isset( $_POST['additional_services'] )
        ? wp_unslash( $_POST['additional_services'] )
        : array();


    /*
     * Loop cart items.
     */
    foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {

        $room_type_id = 0;
        $service_ids  = array();


        /*
         * Room Type
         */
        if ( isset( $room_types[ $cart_item_key ] ) ) {

            $room_type_id = absint(
                $room_types[ $cart_item_key ]
            );

        }


        /*
         * Additional Services
         */
        if ( isset( $additional_services[ $cart_item_key ] ) ) {

            $service_ids = array_map(
                'absint',
                (array) $additional_services[ $cart_item_key ]
            );

        }


        /*
         * Save into cart item.
         */
        WC()->cart->cart_contents[ $cart_item_key ]['retreat_addons'] = array(
            'room_type'           => $room_type_id,
            'additional_services' => $service_ids,
        );
    }


    /*
     * Tell WooCommerce that cart has changed.
     */
    return true;
}


/**
 * Calculate Retreat Addon prices.
 */
add_action(
    'woocommerce_before_calculate_totals',
    'vigeo_calculate_retreat_addon_prices',
    20
);

function vigeo_calculate_retreat_addon_prices( $cart ) {

    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }


    foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {

        if ( empty( $cart_item['retreat_addons'] ) ) {
            continue;
        }


        if (
            empty( $cart_item['data'] )
            ||
            ! $cart_item['data'] instanceof WC_Product
        ) {
            continue;
        }


        $product = $cart_item['data'];


        /*
         * Get original product price.
         *
         * Save it once so we don't add addon
         * prices repeatedly.
         */
        if (
            isset( $cart_item['retreat_base_price'] )
        ) {

            $base_price = (float) $cart_item['retreat_base_price'];

        } else {

            $base_price = (float) $product->get_price();

            $cart->cart_contents[ $cart_item_key ]['retreat_base_price'] =
                $base_price;
        }


        $addon_total = 0;


        /*
         * ==========================
         * ROOM TYPE
         * ==========================
         */

        $room_type_id = ! empty(
            $cart_item['retreat_addons']['room_type']
        )
            ? absint(
                $cart_item['retreat_addons']['room_type']
            )
            : 0;


        if ( $room_type_id ) {

            /*
             * Get allowed Room Types
             * from this product.
             */
            $allowed_room_types = get_field(
                'room_types',
                $cart_item['product_id']
            );


            $allowed_room_type_ids = array();


            if ( ! empty( $allowed_room_types ) ) {

                foreach ( $allowed_room_types as $room_type ) {

                    $allowed_room_type_ids[] = is_object( $room_type )
                        ? (int) $room_type->ID
                        : (int) $room_type;

                }
            }


            /*
             * Security check:
             * selected Room Type must belong
             * to this product.
             */
            if (
                in_array(
                    $room_type_id,
                    $allowed_room_type_ids,
                    true
                )
            ) {

                $room_type_price = get_field(
                    'price',
                    $room_type_id
                );


                $addon_total += (float) $room_type_price;

            }
        }


        /*
         * ==========================
         * ADDITIONAL SERVICES
         * ==========================
         */

        $selected_services = ! empty(
            $cart_item['retreat_addons']['additional_services']
        )
            ? $cart_item['retreat_addons']['additional_services']
            : array();


        if ( ! empty( $selected_services ) ) {

            /*
             * Get allowed services
             * from this product.
             */
            $allowed_services = get_field(
                'additional_services',
                $cart_item['product_id']
            );


            $allowed_service_ids = array();


            if ( ! empty( $allowed_services ) ) {

                foreach ( $allowed_services as $service ) {

                    $allowed_service_ids[] = is_object( $service )
                        ? (int) $service->ID
                        : (int) $service;

                }
            }


            /*
             * Calculate selected services.
             */
            foreach ( $selected_services as $service_id ) {

                $service_id = absint( $service_id );


                if (
                    in_array(
                        $service_id,
                        $allowed_service_ids,
                        true
                    )
                ) {

                    $service_price = get_field(
                        'price',
                        $service_id
                    );


                    $addon_total += (float) $service_price;

                }
            }
        }


        /*
         * ==========================
         * FINAL PRICE
         * ==========================
         */

        $final_price = $base_price + $addon_total;


        $product->set_price( $final_price );
    }
}


// Block checkout if room types missing
add_action('template_redirect', function() {
    if (!is_checkout()) return;
    if (is_wc_endpoint_url('order-pay') || is_wc_endpoint_url('order-received')) return;
    
    $has_error = false;
    foreach (WC()->cart->get_cart() as $item) {
        if (empty($item['retreat_addons']['room_type'])) {
            $has_error = true;
            break;
        }
    }
    
    if ($has_error) {
        wc_add_notice('⚠️ Please select room types for all items before checkout.', 'error');
        wp_safe_redirect(wc_get_cart_url());
        exit;
    }
});

// JavaScript for cart page
add_action('wp_footer', function() {
    if (!is_cart()) return;
    ?>
<script>
jQuery(function($) {
    function validateRoomTypes() {
        var allValid = true;

        // Check each cart item's room type selection
        $('.cart-select-field-group').each(function() {
            var $group = $(this);
            var $btn = $group.find('.cart-select-btn');
            var $radio = $group.find('.vigeo-room_type-radio:checked');

            // Check if this cart item has a selected room type
            if ($radio.length === 0) {
                allValid = false;
                $btn.css({
                    'border': '2px solid #d92427',
                    'background': '#fff9f9'
                });
            } else {
                $btn.css({
                    'border': '',
                    'background': ''
                });
            }
        });

        // Update checkout button
        var $checkoutBtn = $('.wc-proceed-to-checkout a');
        if (allValid) {
            $checkoutBtn.css({
                'opacity': '1',
                'pointer-events': 'auto',
                'background': ''
            }).html('Proceed to Checkout');
        } else {
            $checkoutBtn.css({
                'opacity': '0.6',
                'pointer-events': 'none',
                'background': '#ccc'
            }).html('Please Select Room Types');
        }

        return allValid;
    }

    // Initial validation
    validateRoomTypes();

    // Validate on room type change
    $(document).on('change', '.vigeo-room_type-radio', function() {
        validateRoomTypes();
    });

    // Validate on page update (AJAX)
    $(document.body).on('updated_cart_totals updated_wc_div', function() {
        setTimeout(validateRoomTypes, 100);
    });

    // Block checkout if room types not selected
    $(document).on('click', '.wc-proceed-to-checkout a', function(e) {
        if ($(this).css('pointer-events') === 'none') {
            e.preventDefault();
            e.stopPropagation();

            // Show alert and scroll to first error
            alert('⚠️ Please select room types for all items before proceeding to checkout.');

            var $firstError = $('.cart-select-btn[style*="border: 2px solid #d92427"]').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.closest('.cart-item').offset().top - 100
                }, 500);
            }

            return false;
        }
    });

    // Auto-trigger validation after cart updates
    $('.vigeo-update_cart').on('click', function() {
        setTimeout(validateRoomTypes, 500);
    });
});
</script>
<?php
});
//
// Add AJAX handler for saving cart addons
// ============================================
// ============================================
// AJAX HANDLER FOR QUANTITY UPDATE
// ============================================
add_action('wp_ajax_update_cart_quantity', 'vigeo_update_cart_quantity_ajax');
add_action('wp_ajax_nopriv_update_cart_quantity', 'vigeo_update_cart_quantity_ajax');

function vigeo_update_cart_quantity_ajax() {
    // Check nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'woocommerce-cart')) {
        wp_send_json_error(['message' => 'Security check failed']);
        return;
    }
    
    $cart_item_key = sanitize_text_field($_POST['cart_item_key'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    
    if (empty($cart_item_key)) {
        wp_send_json_error(['message' => 'Invalid cart item']);
        return;
    }
    
    // Update quantity
    if ($quantity === 0) {
        WC()->cart->remove_cart_item($cart_item_key);
    } else {
        WC()->cart->set_quantity($cart_item_key, $quantity, true);
    }
    
    WC()->cart->calculate_totals();
    
    // Get updated data
    $cart_total = WC()->cart->get_total();
    $cart_count = WC()->cart->get_cart_contents_count();
    
    // Get updated item subtotal if item still exists
    $subtotal = '';
    $cart_item = WC()->cart->get_cart_item($cart_item_key);
    if ($cart_item) {
        $product = $cart_item['data'];
        $subtotal = wc_price(WC()->cart->get_product_subtotal($product, $cart_item['quantity']));
    }
    
    wp_send_json_success([
        'message' => 'Quantity updated',
        'subtotal' => $subtotal,
        'cart_total' => $cart_total,
        'cart_total_html' => wc_price($cart_total),
        'cart_count' => $cart_count,
    ]);
}
//
if ( ! function_exists( 'vigeo_breadcrumbs' ) ) {
    function vigeo_breadcrumbs( $args = array() ) {
        if ( is_front_page() ) {
            return;
        }
        if ( get_theme_mod( 'ct_ignite_show_breadcrumbs_setting' ) == 'no' ) {
            return;
        }
        global $post;
        $defaults  = array(
            'breadcrumbs_id'      => '',
            'breadcrumbs_classes' => esc_html( 'breadcrumb' ),
            'home_title'          => esc_html__( 'Home', 'vigeo' )
        );
        $args    = apply_filters( 'vigeo_breadcrumbs_args', wp_parse_args( $args, $defaults ) );

        $args_el = array();

        if( $args['breadcrumbs_id'] ){

            $args_el[] =  'id="'.esc_attr( $args['breadcrumbs_id'] ).'"';
        }


        $allowhtml = array(
            'p'         => array(
                'class'     => array()
            ),
            'span'      => array(),
            'a'         => array(
                'href'      => array(),
                'title'     => array()
            ),
            'br'        => array(),
            'em'        => array(),
            'strong'    => array(),
            'b'         => array(),
        );

        /*
        * Begin Markup
        */

        // Open the breadcrumbs

        $html = '';
        $html .= '<ul class="breadcumb-menu text-white pt-1" '.implode( ' ',  $args_el ).'>';
        // Add Homepage link (always present)
        $html .= '<li><a href="' . esc_url( get_home_url('/') ) . '" title="' . esc_attr( $args['home_title'] ) . '">' . esc_attr( $args['home_title'] ) . '</a></li>';
        // Post
        if ( is_singular( 'post' ) ) {
            $category = get_the_category();
            if( ! empty( $category ) ){
                $category_values = array_values( $category );
                $last_category = end( $category_values );
                $cat_parents = rtrim( get_category_parents( $last_category->term_id, true, ',' ), ',' );
                $cat_parents = explode( ',', $cat_parents );
                foreach ( $cat_parents as $parent ) {
                    $html .= '<li>' . wp_kses( $parent, wp_kses_allowed_html( 'a' ) ) . '</li>';
                }
                $html .= '<li class="active" title="' . esc_attr( get_the_title() ) . '">' . wp_kses( get_the_title(), $allowhtml ) . '</li>';
            }
        } elseif ( is_singular( 'page' ) ) {
            if ( $post->post_parent ) {
                $parents = get_post_ancestors( $post->ID );
                $parents = array_reverse( $parents );
                foreach ( $parents as $parent ) {
                    $html .= '<li class="item-parent item-parent-' . esc_attr( $parent ) . '"><a class="bread-parent bread-parent-' . esc_attr( $parent ) . '" href="' . esc_url( get_permalink( $parent ) ) . '" title="' . esc_attr( get_the_title( $parent ) ) . '">' . esc_html( get_the_title( $parent ) ) . '</a></li>';
                }
            }
            $html .= '<li class="active" title="' . esc_attr( get_the_title() ) . '">' . wp_kses( get_the_title(), $allowhtml ) . '</li>';
        } elseif ( is_singular( 'attachment' ) ) {
            $parent_id        = $post->post_parent;
            $parent_title     = get_the_title( $parent_id );
            $parent_permalink = esc_url( get_permalink( $parent_id ) );
            $html .= '<li class="item-parent"><a class="bread-parent" href="' . esc_url( $parent_permalink ) . '" title="' . esc_attr( $parent_title ) . '">' . esc_attr( $parent_title ) . '</a></li>';
            $html .= '<li title="' . esc_attr( get_the_title() ) . '"> ' . wp_kses( get_the_title(), $allowhtml ) . '</li>';
        } elseif ( is_singular() ) {
          $post_type = get_post_type();

    // ==========================
    // SERVICE
    // ==========================
    if ( $post_type == 'service' ) {
echo 'service';
        $archive = get_post_type_archive_link( 'service' );
echo $archive;
        if ( $archive ) {
            $html .= '<li><a href="' . esc_url( $archive ) . '">Services</a></li>';
        }

        $html .= '<li class="active">' . get_the_title() . '</li>';
    }

    // ==========================
    // DESTINATION
    // ==========================
    elseif ( $post_type == 'destination' ) {

        $service = get_field( 'service' );

        $archive = get_post_type_archive_link( 'service' );

        if ( $archive ) {
            $html .= '<li><a href="' . esc_url( $archive ) . '">Services</a></li>';
        }

        if ( $service ) {

            if ( is_array( $service ) ) {
                $service = $service[0];
            }

            if ( is_numeric( $service ) ) {
                $service = get_post( $service );
            }

            $html .= '<li><a href="' . get_permalink( $service->ID ) . '">' . esc_html( $service->post_title ) . '</a></li>';
        }

        $html .= '<li class="active">' . get_the_title() . '</li>';
    }

    // ==========================
    // PLACE
    // ==========================
    elseif ( $post_type == 'place' ) {

        $destination = get_field( 'destination' );

        $archive = get_post_type_archive_link( 'service' );

        if ( $archive ) {
            $html .= '<li><a href="' . esc_url( $archive ) . '">Services</a></li>';
        }

        if ( $destination ) {

            if ( is_array( $destination ) ) {
                $destination = $destination[0];
            }

            if ( is_numeric( $destination ) ) {
                $destination = get_post( $destination );
            }

            $service = get_field( 'service', $destination->ID );

            if ( $service ) {

                if ( is_array( $service ) ) {
                    $service = $service[0];
                }

                if ( is_numeric( $service ) ) {
                    $service = get_post( $service );
                }

                $html .= '<li><a href="' . get_permalink( $service->ID ) . '">' . esc_html( $service->post_title ) . '</a></li>';
            }

            $html .= '<li><a href="' . get_permalink( $destination->ID ) . '">' . esc_html( $destination->post_title ) . '</a></li>';
        }

        $html .= '<li class="active">' . get_the_title() . '</li>';
    }

    // ==========================
    // OTHER POST TYPES
    // ==========================
    else {

        $post_type_object = get_post_type_object( $post_type );

        if ( $post_type_object && $post_type_object->has_archive ) {

            $html .= '<li><a href="' . get_post_type_archive_link( $post_type ) . '">' . esc_html( $post_type_object->labels->name ) . '</a></li>';
        }

        $html .= '<li class="active">' . get_the_title() . '</li>';
    }
        } elseif ( is_category() ) {
            $parent = get_queried_object()->category_parent;
            if ( $parent !== 0 ) {
                $parent_category = get_category( $parent );
                $category_link   = get_category_link( $parent );
                $html .= '<li class="item-parent item-parent-' . esc_attr( $parent_category->slug ) . '"><a class="bread-parent bread-parent-' . esc_attr( $parent_category->slug ) . '" href="' . esc_url( $category_link ) . '" title="' . esc_attr( $parent_category->name ) . '">' . wp_kses( $parent_category->name, $allowhtml ) . '</a></li>';
            }
            $html .= '<li class="active bread-cat" title="' . esc_attr( $post->ID ) . '">' . wp_kses( single_cat_title( '', false ), $allowhtml ) . '</li>';
        } elseif ( is_tag() ) {
            $html .= '<li class="active bread-tag">' . wp_kses( single_tag_title( '', false ), $allowhtml ) . '</li>';
        } elseif ( is_author() ) {
            $html .= '<li class="active bread-author">' . wp_kses( get_queried_object()->display_name, $allowhtml ) . '</li>';
        } elseif ( is_day() ) {
            $html .= '<li class="active bread-day">' . wp_kses( get_the_date(), $allowhtml ) . '</li>';
        } elseif ( is_month() ) {
            $html .= '<li class="active bread-month">' . wp_kses( get_the_date( 'F Y' ), $allowhtml ) . '</li>';
        } elseif ( is_year() ) {
            $html .= '<li class="active bread-year">' . wp_kses( get_the_date( 'Y' ), $allowhtml ) . '</li>';
        }elseif( is_post_type_archive() ){
            $html .= '<li class="active bread-archive">' . wp_kses( post_type_archive_title( '', false ), $allowhtml ) . '</li>';
        } elseif ( is_archive()  ) {
            $custom_tax_name = get_queried_object()->name;
            $html .= '<li class="active bread-archive">' . esc_attr( $custom_tax_name ) . '</li>';
        }elseif ( is_search() ) {
            $html .= '<li class="active bread-search">'.esc_html__('Search results for: ','vigeo') . get_search_query() . '</li>';
        } elseif ( is_404() ) {
            $html .= '<li>' . esc_html__( 'Error 404', 'vigeo' ) . '</li>';
        } elseif ( is_home() ) {
            $html .= '<li class="active">' . wp_kses( get_the_title( get_option( 'page_for_posts' ) ), $allowhtml ) . '</li>';
        }
        $html .= '</ul>';

        if( class_exists('woocommerce') ) {
            woocommerce_breadcrumb();
        } else {
            echo apply_filters( 'vigeo_breadcrumbs_filter', $html );
        }

    }
}
/**
 * Enqueue style of child theme
 */
function wellnez_child_enqueue_styles() {

    wp_enqueue_style( 'wellnez-style', get_template_directory_uri() . '/style.css' );
    // Select2 CSS
    // wp_enqueue_style(
    //     'select2',
    //     get_stylesheet_directory_uri() . '/assets/css/select2.min.css',
    //     array(),
    //     '4.1.0'
    // );

    // Select2 JS
    // wp_enqueue_script(
    //     'select2',
    //     get_stylesheet_directory_uri() . '/assets/js/select2.min.js',
    //     array('jquery'),
    //     '4.1.0',
    //     true
    // );
    //  wp_enqueue_style(
    //     'choices-css',
    //     'https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css'
    // );

    // wp_enqueue_script(
    //     'choices-js',
    //     'https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js',
    //     array(),
    //     null,
    //     true
    // );

    
    wp_enqueue_style( 'wellnez-child-style', get_stylesheet_directory_uri() . '/style.css',array( 'wellnez-style' ),wp_get_theme()->get('Version'));
wp_enqueue_style( 'vigeo-widget-style', get_stylesheet_directory_uri() . '/assets/css/vigeo-widgets.css' );

    wp_enqueue_script( 'custom-js', get_theme_file_uri( '/assets/js/custom.js' ), array( 'jquery' ), '', true );

  wp_localize_script('custom-js', 'vigeo_ajax', array(
    'ajax_url' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('vigeo_collaborators_nonce')
));

    // LOCALIZE THE SCRIPT - This is what you're missing!
    wp_localize_script( 'custom-js', 'vigeoAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'vigeo_retreat_filter_nonce' )
    ));
    
}
add_action( 'wp_enqueue_scripts', 'wellnez_child_enqueue_styles', 100000 );
add_image_size('vigeo-image-one', 360, 220, true);
add_image_size('vigeo-image-two', 530, 250, true);
add_image_size('vigeo-image-three',360,220,true);

/**
 * Allow SVG Upload
 */
function vigeo_allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'vigeo_allow_svg_upload');
/**
 * Rename WooCommerce Products to Retreats
 */
function custom_change_product_labels() {
    global $menu, $submenu;

    // Main Admin Menu
    if (isset($menu[55])) {
        $menu[55][0] = 'Retreats';
    }

    // Submenus
    if (isset($submenu['edit.php?post_type=product'])) {
        $submenu['edit.php?post_type=product'][5][0]  = 'All Retreats';
        $submenu['edit.php?post_type=product'][10][0] = 'Add Retreat';
    }
}
add_action('admin_menu', 'custom_change_product_labels');



function custom_change_product_object_labels() {

    global $wp_post_types;

    if (!isset($wp_post_types['product'])) {
        return;
    }

    $labels = &$wp_post_types['product']->labels;

    $labels->name                  = 'Retreats';
    $labels->singular_name         = 'Retreat';
    $labels->menu_name             = 'Retreats';
    $labels->name_admin_bar        = 'Retreat';

    $labels->all_items             = 'All Retreats';
    $labels->add_new               = 'Add Retreat';
    $labels->add_new_item          = 'Add New Retreat';
    $labels->edit_item             = 'Edit Retreat';
    $labels->new_item              = 'New Retreat';
    $labels->view_item             = 'View Retreat';
    $labels->view_items            = 'View Retreats';
    $labels->search_items          = 'Search Retreats';
    $labels->not_found             = 'No Retreats found';
    $labels->not_found_in_trash    = 'No Retreats found in Trash';

    $labels->archives              = 'Retreat Archives';
    $labels->attributes            = 'Retreat Attributes';
    $labels->featured_image        = 'Retreat Image';
    $labels->set_featured_image    = 'Set Retreat Image';
    $labels->remove_featured_image = 'Remove Retreat Image';
    $labels->use_featured_image    = 'Use as Retreat Image';
    $labels->filter_items_list     = 'Filter Retreats';
    $labels->items_list_navigation = 'Retreats navigation';
    $labels->items_list            = 'Retreats list';
}
add_action('init', 'custom_change_product_object_labels', 20);
/**
 * Rename WooCommerce Product text to Retreat
 */
function rename_woocommerce_product_text( $translated, $text, $domain ) {

    // Only WooCommerce
    if ( $domain !== 'woocommerce' ) {
        return $translated;
    }

    $replace = array(

        // Main
        'Product'                     => 'Retreat',
        'Products'                    => 'Retreats',

        // Editor
        'Product data'                => 'Retreat Details',
        'Product short description'   => 'Retreat Summary',
        'Product gallery'             => 'Retreat Gallery',
        'Product image'               => 'Retreat Featured Image',

        // Taxonomies
        'Product categories'          => 'Retreat Categories',
        'Product tags'                => 'Retreat Tags',
        'Product attributes'          => 'Retreat Attributes',

        // Linked products
        'Linked Products'             => 'Related Retreats',

        // Product types
        'Simple product'              => 'Simple Retreat',
        'Grouped product'             => 'Grouped Retreat',
        'External/Affiliate product'  => 'External Retreat',
        'Variable product'            => 'Variable Retreat',

        // Misc
        'Virtual'                     => 'Online',
        'Downloadable'                => 'Digital',
        'SKU'                         => 'Retreat Code',

    );

    if ( isset( $replace[ $text ] ) ) {
        return $replace[ $text ];
    }

    return $translated;
}
add_filter( 'gettext', 'rename_woocommerce_product_text', 20, 3 );
function retreat_woocommerce_text( $translated, $text, $domain ) {

    if ( $domain !== 'woocommerce' ) {
        return $translated;
    }

    $translated = str_replace('Products', 'Retreats', $translated);
    $translated = str_replace('Product', 'Retreat', $translated);
    $translated = str_replace('products', 'retreats', $translated);
    $translated = str_replace('product', 'retreat', $translated);

    return $translated;
}
add_filter( 'gettext', 'retreat_woocommerce_text', 20, 3 );

function vigeo_add_menu_items( $items, $args ) {

    // Only Primary Menu
    if ( $args->theme_location !== 'primary-menu' ) {
        return $items;
    }

    ob_start();
    ?>
<li class="menu-item menu-item-currency vigeo-menu-currency">
    <?php echo do_shortcode('[woocs sd=1]'); ?>
</li>
<?php if ( class_exists( 'WooCommerce' ) ) :

    $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

    $cart_icon = $cart_count > 0
        ? get_stylesheet_directory_uri() . '/assets/images/Vigeo_Cart_Active.svg'
        : get_stylesheet_directory_uri() . '/assets/images/Vigeo_Cart.svg';

?>
<li class="menu-item menu-item-cart">
    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="vigeo-cart">

        <img src="<?php echo esc_url( $cart_icon ); ?>" alt="Cart">

        <span class="cart-count">
            <?php echo esc_html( $cart_count ); ?>
        </span>

    </a>
</li>
<?php endif; ?>

<li class="menu-item menu-item-list-venue">
    <a href="<?php echo esc_url( home_url( '/list-your-venue/' ) ); ?>" class="vigeo-btn">
        List Your Venue
    </a>
</li>

<?php

    $items .= ob_get_clean();

    return $items;
}
add_filter( 'wp_nav_menu_items', 'vigeo_add_menu_items', 10, 2 );

add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
});

/**
 * ============================================
 * VIGEO ELEMENTOR WIDGETS
 * ============================================
 */

/**
 * Check if Elementor is active and register widgets
 */
function vigeo_register_elementor_widgets() {
    // Check if Elementor is installed and activated
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', 'vigeo_elementor_missing_notice' );
        return;
    }

    // Check if Elementor version is compatible
    if ( ! version_compare( ELEMENTOR_VERSION, '3.0.0', '>=' ) ) {
        add_action( 'admin_notices', 'vigeo_elementor_version_notice' );
        return;
    }

    // Register widgets
    add_action( 'elementor/widgets/register', 'vigeo_register_widgets' );
    
    // Register widget category
    add_action( 'elementor/elements/categories_registered', 'vigeo_add_elementor_category' );
}
add_action( 'after_setup_theme', 'vigeo_register_elementor_widgets' );

/**
 * Admin notice for missing Elementor
 */
function vigeo_elementor_missing_notice() {
    ?>
<div class="notice notice-warning is-dismissible">
    <p>
        <strong><?php esc_html_e( 'Vigeo Theme:', 'vigeo' ); ?></strong>
        <?php esc_html_e( 'Elementor plugin is required for the custom widgets to work. Please install and activate Elementor.', 'vigeo' ); ?>
    </p>
</div>
<?php
}

/**
 * Admin notice for outdated Elementor
 */
function vigeo_elementor_version_notice() {
    ?>
<div class="notice notice-warning is-dismissible">
    <p>
        <strong><?php esc_html_e( 'Vigeo Theme:', 'vigeo' ); ?></strong>
        <?php esc_html_e( 'Please update Elementor to version 3.0.0 or higher to use the custom widgets.', 'vigeo' ); ?>
    </p>
</div>
<?php
}

/**
 * Register custom Elementor widgets
 */
function vigeo_register_widgets( $widgets_manager ) {
    // Define widget paths
    $widget_path = get_stylesheet_directory() . '/widgets/elementor/';
    
    // Include Section Title widget
    $section_title_file = $widget_path . 'vigeo-section-title.php';
    if ( file_exists( $section_title_file ) ) {
        require_once $section_title_file;
        $widgets_manager->register( new \Vigeo_Section_Title_Widget() );
    }
    
     $section_vigeo_download_file = $widget_path . 'vigeo-download.php';
    if ( file_exists( $section_vigeo_download_file ) ) {
        require_once $section_vigeo_download_file;
        $widgets_manager->register( new \Vigeo_Download_Widget() );
    }
    // Include CTA widget
    $cta_file = $widget_path . 'vigeo-cta.php';
    if ( file_exists( $cta_file ) ) {
        require_once $cta_file;
        $widgets_manager->register( new \Vigeo_CTA_Widget() );
    }
    // Include Retreats widget
    $retreats_file = $widget_path . 'vigeo-retreats.php';
    if ( file_exists( $retreats_file ) ) {
        require_once $retreats_file;
        $widgets_manager->register( new \Vigeo_Retreats() );
    }
    $retreats_filter_file = $widget_path . 'vigeo-retreats-filter.php';
    if ( file_exists( $retreats_filter_file ) ) {
        require_once $retreats_filter_file;
        $widgets_manager->register( new \Vigeo_Retreat_Filter() );
    }

    // Include About Us Count Box widget
    $vigeo_about_us_count = $widget_path . 'vigeo-about-us-count-box.php';
    if ( file_exists( $vigeo_about_us_count ) ) {
        require_once $vigeo_about_us_count;
        $widgets_manager->register( new \Vigeo_About_Us_Count_Box_Widget() );
    }

    // Include Venue List Widget
$venue_list_file = $widget_path . 'vigeo-venue-list.php';
if ( file_exists( $venue_list_file ) ) {
    require_once $venue_list_file;
    $widgets_manager->register( new \Vigeo_Venue_List() ); 
}
$venue_list_filter_file = $widget_path . 'vigeo-venue-filter.php';
if ( file_exists( $venue_list_filter_file ) ) {
    require_once $venue_list_filter_file;
    $widgets_manager->register( new \Vigeo_Venue_Filter() ); 
}
    
   
        
        
$venue_by_category_file = $widget_path . 'vigeo-venue-by-category.php';
if ( file_exists( $venue_by_category_file ) ) {
    require_once $venue_by_category_file;
    $widgets_manager->register( new \Vigeo_Venue_By_Category () ); 
}
    $venue_recommand_package_file = $widget_path . 'vigeo-venue-recommand-package-for-single-traveler.php';
if ( file_exists( $venue_recommand_package_file ) ) {
    require_once $venue_recommand_package_file;
    $widgets_manager->register( new \Vigeo_Venue_Recommand_Package_For_Single_Travel () ); 
}
// Include Vigeo Charity Showcase Widget
$vigeo_charity_showcase_file = $widget_path . 'vigeo-charity-showcase.php';
if ( file_exists( $vigeo_charity_showcase_file ) ) {
    require_once $vigeo_charity_showcase_file;
    $widgets_manager->register( new \Vigeo_Charity_Showcase() ); 
}

// Include Vigeo How works Widget
$vigeo_how_works_file = $widget_path . 'vigeo-how-works.php';
if ( file_exists( $vigeo_how_works_file ) ) {
    require_once $vigeo_how_works_file;
    $widgets_manager->register( new \Vigeo_How_It_Works() ); 
}
$vigeo_title_icon_file = $widget_path . 'vigeo-title-icon.php';
if ( file_exists( $vigeo_title_icon_file ) ) {
    require_once $vigeo_title_icon_file;
    $widgets_manager->register( new \Vigeo_Section_Title_Icon() ); 
}

$vigeo_partner_showcase_file = $widget_path . 'vigeo-partner-showcase.php';
if ( file_exists( $vigeo_partner_showcase_file ) ) {
    require_once $vigeo_partner_showcase_file;
    $widgets_manager->register( new \Vigeo_Partner_Showcase() ); 
}

$vigeo_team_member_file = $widget_path . 'vigeo-team-member.php';
if ( file_exists( $vigeo_team_member_file ) ) {
    require_once $vigeo_team_member_file;
    $widgets_manager->register( new \Vigeo_Team_Member() ); 
}
$vigeo_team_member_style_file = $widget_path . 'vigeo-team-member-style.php';
if ( file_exists( $vigeo_team_member_style_file ) ) {
    require_once $vigeo_team_member_style_file;
    $widgets_manager->register( new \Vigeo_Team_Member_Style() ); 
}
  
$vigeo_testimonial_slide_file = $widget_path . 'vigeo-testimonial-slide.php';
if ( file_exists( $vigeo_testimonial_slide_file ) ) {
    require_once $vigeo_testimonial_slide_file;
    $widgets_manager->register( new \Vigeo_Testimonial_Slide() ); 
}

$vigeo_banner_file = $widget_path . 'vigeo-banner.php';
if ( file_exists( $vigeo_banner_file ) ) {
    require_once $vigeo_banner_file;
    $widgets_manager->register( new \Vigeo_Banner() ); 
}
$vigeo_banner_column_file = $widget_path . 'vigeo-banner-column.php';
if ( file_exists( $vigeo_banner_column_file ) ) {
    require_once $vigeo_banner_column_file;
    $widgets_manager->register( new \Vigeo_Banner_with_Column() ); 
}
$vigeo_faq_file = $widget_path . 'vigeo-faq.php';
if ( file_exists( $vigeo_faq_file ) ) {
    require_once $vigeo_faq_file;
    $widgets_manager->register( new \Vigeo_FAQ_Widget() ); 
}
$vigeo_blog_file = $widget_path . 'vigeo-blog.php';
if ( file_exists( $vigeo_blog_file ) ) {
    require_once $vigeo_blog_file;
    $widgets_manager->register( new \Vigeo_Blogs_Widget() ); 
}

 $vigeo_places_file = $widget_path . 'vigeo-places.php';
    if ( file_exists( $vigeo_places_file ) ) {
        require_once $vigeo_places_file;
        $widgets_manager->register( new \Vigeo_Places_Widget() );
    }

 $vigeo_gallery_file = $widget_path . 'vigeo-gallery.php';
    if ( file_exists( $vigeo_gallery_file ) ) {
        require_once $vigeo_gallery_file;
        $widgets_manager->register( new \Vigeo_Gallery() );
    }
    $vigeo_thumbnail_slider_file = $widget_path . 'vigeo-thumbnail-slider.php';
    if ( file_exists( $vigeo_thumbnail_slider_file ) ) {
        require_once $vigeo_thumbnail_slider_file;
        $widgets_manager->register( new \Vigeo_Thumbnail_Slider() );
    }
    $vigeo_thumbnail_image_file = $widget_path . 'vigeo-thumbnail-image.php';
    if ( file_exists( $vigeo_thumbnail_image_file ) ) {
        require_once $vigeo_thumbnail_image_file;
        $widgets_manager->register( new \Vigeo_Thumbnail_Image() );
    }

    $vigeo_collaborators_file = $widget_path . 'vigeo-collaborators.php';
    if ( file_exists( $vigeo_collaborators_file ) ) {
        require_once $vigeo_collaborators_file;
        $widgets_manager->register( new \Vigeo_Collaborators_Widget() );
    }
    $vigeo_destinations_list_file = $widget_path . 'vigeo-destinations-list.php';
    if ( file_exists( $vigeo_destinations_list_file ) ) {
        require_once $vigeo_destinations_list_file;
        $widgets_manager->register( new \Vigeo_Destinations_List_Widget() );
    }
    $vigeo_destinations_search_file = $widget_path . 'vigeo-destinations-search.php';
    if ( file_exists( $vigeo_destinations_search_file ) ) {
        require_once $vigeo_destinations_search_file;
        $widgets_manager->register( new \Vigeo_Destinations_Search_Widget() );
    }
    $vigeo_destination_file = $widget_path . 'vigeo-destination.php';
    if ( file_exists( $vigeo_destination_file ) ) {
        require_once $vigeo_destination_file;
        $widgets_manager->register( new \Vigeo_Destination_Widget() );
    }
     $vigeo_breadcrumbs_file = $widget_path . 'vigeo-breadcrumbs.php';
    if ( file_exists( $vigeo_breadcrumbs_file ) ) {
        require_once $vigeo_breadcrumbs_file;
        $widgets_manager->register( new \Vigeo_Breadcrumb_Widget() );
    }
    $vigeo_section_box_file = $widget_path . 'vigeo-section-box.php';
    if ( file_exists( $vigeo_section_box_file ) ) {
        require_once $vigeo_section_box_file;
        $widgets_manager->register( new \Vigeo_Section_Box_Widget() );
    }

    $vigeo_why_choose_file = $widget_path . 'vigeo-why-choose.php';
    if ( file_exists( $vigeo_why_choose_file ) ) {
        require_once $vigeo_why_choose_file;
        $widgets_manager->register( new \Vigeo_Why_Choose_Widget() );
    }
    $vigeo_brand_file = $widget_path . 'vigeo-brand.php';
    if ( file_exists( $vigeo_brand_file ) ) {
        require_once $vigeo_brand_file;
        $widgets_manager->register( new \Vigeo_Brand_Widget() );
    }
    $vigeo_listing_package_file = $widget_path . 'vigeo-listing-package.php';
    if ( file_exists( $vigeo_listing_package_file ) ) {
        require_once $vigeo_listing_package_file;
        $widgets_manager->register( new \Vigeo_Listing_Package_Widget() );
    }

    $vigeo_imglist_file = $widget_path . 'vigeo-imglist.php';
    if ( file_exists( $vigeo_imglist_file ) ) {
        require_once $vigeo_imglist_file;
        $widgets_manager->register( new \VigeoIMGList_Widget() );
    }
     $vigeo_content_file = $widget_path . 'vigeo-content.php';
    if ( file_exists( $vigeo_content_file ) ) {
        require_once $vigeo_content_file;
        $widgets_manager->register( new \Vigeo_Content_Widget() );
    }

    $vigeo_teacher_file = $widget_path . 'vigeo-teacher.php';
    if ( file_exists( $vigeo_teacher_file ) ) {
        require_once $vigeo_teacher_file;
        $widgets_manager->register( new \Vigeo_Teacher_Widget() );
    }
    $vigeo_include_exclude_file = $widget_path . 'vigeo-include-exclude.php';
    if ( file_exists( $vigeo_include_exclude_file ) ) {
        require_once $vigeo_include_exclude_file;
        $widgets_manager->register( new \Vigeo_Include_Exclude_Widget() );
    }
    $vigeo_room_types_file = $widget_path . 'vigeo-room-types.php';
    if ( file_exists( $vigeo_room_types_file ) ) {
        require_once $vigeo_room_types_file;
        $widgets_manager->register( new \Vigeo_Room_Type_Widget() );
    }
     $vigeo_retreats_similar_file = $widget_path . 'vigeo-retreats-similar.php';
    if ( file_exists( $vigeo_retreats_similar_file ) ) {
        require_once $vigeo_retreats_similar_file;
        $widgets_manager->register( new \Vigeo_Retreat_Similar() );
    }
    $vigeo_upcoming_retreats_venue_file = $widget_path . 'vigeo-upcoming-retreats-venue.php';
    if ( file_exists( $vigeo_upcoming_retreats_venue_file ) ) {
        require_once $vigeo_upcoming_retreats_venue_file;
        $widgets_manager->register( new \Vigeo_Upcoming_Retreats_Venue() );
    }

 }
// Add to your theme's functions.php file
require_once get_stylesheet_directory() . '/inc/shortcodes/vigeo-places-shortcode.php';
//require_once get_stylesheet_directory() . '/inc/shortcodes/vigeo-collaborators-shortcode.php';
/**
 * Add custom category for Vigeo widgets
 */
function vigeo_add_elementor_category( $elements_manager ) {
    $elements_manager->add_category(
        'vigeo',
        [
            'title' => esc_html__( 'A Vigeo Widgets', 'vigeo' ),
            'icon' => 'fa fa-puzzle-piece',
        ]
    );
}

// Venue Details Template Redirect
add_action('template_redirect', function () {

    
    if ( is_admin() ) {
        return;
    }

    // Skip Elementor Editor / Preview
    if (
        isset($_GET['action']) && $_GET['action'] === 'elementor' ||
        isset($_GET['elementor-preview']) ||
        isset($_GET['preview'])
    ) {
        return;
    }

    if ( is_page('venue-details') ) {

        $package_id = isset($_GET['package_id']) ? absint($_GET['package_id']) : 0;

        if ( ! $package_id ) {
            wp_safe_redirect( home_url('/list-your-venue/') );
            exit;
        }

        $product = wc_get_product($package_id);

        if ( ! $product || ! has_term('listing-package', 'product_cat', $package_id) ) {
            wp_safe_redirect( home_url('/list-your-venue/') );
            exit;
        }
    }

});
//
// add_filter('fluentform/rendering_field_data_select', function ($data, $field, $form) {

//     if ((int) $form->id !== 11) {
//         return $data;
//     }


//     $field_name = $data['attributes']['name'] ?? '';

//     if ($field_name !== 'venue') {
//         return $data;
//     }

//     $options = [];

//     $venues = get_posts([
//         'post_type'      => 'venue',
//         'posts_per_page' => -1,
//         'orderby'        => 'title',
//         'order'          => 'ASC'
//     ]);

//     foreach ($venues as $venue) {
//         $options[] = [
//             'label' => $venue->post_title,
//             'value' => $venue->ID
//         ];
//     }

//     $data['settings']['advanced_options'] = $options;

//     return $data;

// }, 10, 3);
//
add_action('wp_footer', function () {

    if (!is_singular('venue')) {
        return;
    }
?>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const venueId = "<?php echo get_the_ID(); ?>";

    document.querySelectorAll('.venue-list-select').forEach(function(select) {

        select.value = venueId;

        select.dispatchEvent(new Event('change', {
            bubbles: true
        }));

    });

});
</script>
<?php
});
// Fluent Form Hooks
add_filter('fluentform_insert_response_data', function($insertData, $formId){

    // Change 5 to your Fluent Form ID
    if($formId != 5){
        return $insertData;
    }


    if(empty($insertData['package_id'])){
        return $insertData;
    }


    $package_id = absint($insertData['package_id']);

    $product = wc_get_product($package_id);


    if(!$product){
        return $insertData;
    }


    // Security check
    if(!has_term('listing-package', 'product_cat', $package_id)){
        return $insertData;
    }


    $insertData['package_name'] = $product->get_name();

    $insertData['package_price'] = $product->get_price();


    return $insertData;


}, 10, 2);
/**
 * Load textdomain for child theme
 */
function vigeo_load_textdomain() {
    load_child_theme_textdomain( 'vigeo', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'vigeo_load_textdomain' );

/**
 * Enqueue styles and scripts
 */
function vigeo_enqueue_scripts() {
    // Only load if Elementor is active
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }

    // Enqueue widget styles
    wp_enqueue_style(
        'vigeo-widgets',
        get_stylesheet_directory_uri() . '/assets/css/vigeo-widgets.css',
        [],
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'vigeo_enqueue_scripts' );

/**
 * Add Google Fonts - Poppins (Essential for widget styling)
 * This is required for the widget to render with correct typography
 */
function vigeo_add_google_fonts() {
    // Check if Elementor is active
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    ?>
<!-- Vigeo Widgets Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<?php
}
add_action( 'wp_head', 'vigeo_add_google_fonts', 10 );

/**
 * Add Google Fonts to Elementor Editor for preview
 */
function vigeo_elementor_editor_google_fonts() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<?php
}
add_action( 'elementor/editor/after_enqueue_scripts', 'vigeo_elementor_editor_google_fonts' );

/**
 * Preconnect to Google Fonts for better performance
 */
function vigeo_google_fonts_preconnect() {
    ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php
}
add_action( 'wp_head', 'vigeo_google_fonts_preconnect', 5 );


// AJAX Handler for Retreat Filter
// AJAX Handler for Retreat Filter
add_action('wp_ajax_vigeo_retreat_filter', 'vigeo_retreat_filter_ajax');
add_action('wp_ajax_nopriv_vigeo_retreat_filter', 'vigeo_retreat_filter_ajax');

function vigeo_retreat_filter_ajax() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vigeo_retreat_filter_nonce')) {
        wp_send_json_error(array('message' => __('Security check failed.', 'vigeo')));
        return;
    }

    $widget_id = sanitize_text_field($_POST['widget_id'] ?? '');
    $posts_per_page = intval($_POST['posts_per_page'] ?? 6);
    $paged = intval($_POST['paged'] ?? 1);
    $country = isset($_POST['country']) ? (array)$_POST['country'] : array();
    $retreat_type = isset($_POST['retreat_type']) ? (array)$_POST['retreat_type'] : array();
    $duration = isset($_POST['duration']) ? (array)$_POST['duration'] : array();

    // Sanitize filters
    $country = array_map('sanitize_text_field', $country);
    $retreat_type = array_map('sanitize_text_field', $retreat_type);
    $duration = array_map('sanitize_text_field', $duration);

    // Build query args
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $posts_per_page,
        'paged' => $paged,
        'status' => 'publish',
        'ignore_sticky_posts' => true,
    );

    $tax_query = array('relation' => 'AND');

    if (!empty($country)) {
        $tax_query[] = array(
            'taxonomy' => 'country',
            'field' => 'slug',
            'terms' => $country,
        );
    }

    if (!empty($retreat_type)) {
        $tax_query[] = array(
            'taxonomy' => 'retreat-type',
            'field' => 'slug',
            'terms' => $retreat_type,
        );
    }

    if (!empty($duration)) {
        $meta_query = array('relation' => 'OR');
        foreach ($duration as $d) {
            $meta_query[] = array(
                'key' => 'duration',
                'value' => $d,
                'compare' => '=',
            );
        }
        $args['meta_query'] = $meta_query;
    }

    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    $retreats = new WP_Query($args);

    // Generate HTML
    ob_start();

    if ($retreats->have_posts()) {
        echo '<div class="row vigeo-retreat-grid">';
        while ($retreats->have_posts()) {
            $retreats->the_post();
            $product_id = get_the_ID();
            $product = wc_get_product($product_id);

            // Product Taxonomies
            $countries = wp_get_post_terms($product_id, 'country');
            $cities = wp_get_post_terms($product_id, 'city');
            $retreat_types = wp_get_post_terms($product_id, 'retreat-type');

            $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];
            $city_names = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];

            // ACF Fields
            $start_date = get_field('start_date', $product_id);
            $end_date = get_field('end_date', $product_id);
            $duration = get_field('duration', $product_id);
            $featured = get_field('is_featured', $product_id);
            
            if ($start_date) {
                $start_date = DateTime::createFromFormat('Ymd', $start_date)->format('j M');
            }
            if ($end_date) {
                $end_date = DateTime::createFromFormat('Ymd', $end_date)->format('j M Y');
            }

            $stock = $product ? $product->get_stock_quantity() : 0;
            $price = $product ? $product->get_price_html() : '';
            ?>
<div class="col-lg-6 col-md-6 col-sm-12">
    <div class="vs-blog">
        <?php if (has_post_thumbnail()) : ?>
        <div class="blog-image vigeo-retreat-image">
            <div class="vigeo-retreat-type">
                <?php if (!empty($retreat_types) && !is_wp_error($retreat_types)) :
                                foreach ($retreat_types as $term) :
                                    $retreat_type_icon = get_field('rtype-icon', $term);
                                    ?>
                <span>
                    <?php if ($retreat_type_icon) : ?>
                    <img src="<?php echo esc_url($retreat_type_icon['url']); ?>"
                        alt="<?php echo esc_attr($term->name); ?>">
                    <?php else : ?>
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/Icon-Yoga.svg'); ?>"
                        alt="<?php echo esc_attr($term->name); ?>">
                    <?php endif; ?>
                    <?php echo esc_html($term->name); ?>
                </span>
                <?php
                                endforeach;
                            endif; ?>

                <?php if ($featured) : ?>
                <span class="retreat-featured">
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-featured-white.svg"
                        alt="Featured">
                    Featured
                </span>
                <?php endif; ?>

                <?php if ($product && $product->is_on_sale()) : ?>
                <span class="retreat-featured">
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-early-bird.svg"
                        alt="Early Bird">
                    Early Bird
                </span>
                <?php endif; ?>

                <?php if ($product && $product->managing_stock() && $product->get_stock_quantity() == 1) : ?>
                <span class="retreat-featured">
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-last-sport.svg"
                        alt="Last Spot Available">
                    Last Spot Available
                </span>
                <?php endif; ?>
            </div>
            <a href="<?php echo esc_url(get_the_permalink()); ?>">
                <?php the_post_thumbnail('medium', array('class' => 'w-100 wp-post-image')); ?>
            </a>
        </div>
        <?php endif; ?>

        <div class="blog-content vigeo-blog-content">
            <a href="javascript:void(0);" class="vigeo-date">
                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar-outline.svg'); ?>"
                    alt="Calendar Outline" class="meta-icon">
                <?php if ($start_date && $end_date) : ?>
                <?php echo esc_html($start_date . ' - ' . $end_date); ?>
                <?php endif; ?>
            </a>

            <?php if (get_the_title()) : ?>
            <h3 class="blog-title vigeo-blog-title h4 mt-3 mb-10">
                <a href="<?php echo esc_url(get_the_permalink()); ?>">
                    <?php echo wp_kses_post(get_the_title()); ?>
                </a>
            </h3>
            <?php endif; ?>

            <p class="blog-text vigeo-blog-text">
                <?php echo wp_kses_post(get_the_excerpt()); ?>
            </p>

            <div class="blog-meta vigeo-meta">
                <div class="row">
                    <div class="col-md-8 col-lg-8 col-sm-12">
                        <div class="row">
                            <div class="col-md-7 mt-2">
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                        alt="Location" class="meta-icon">
                                    <?php echo esc_html(
                                                    implode(', ', $city_names) .
                                                    (!empty($city_names) && !empty($country_names) ? ', ' : '') .
                                                    implode(', ', $country_names)
                                                ); ?>
                                </a>
                            </div>

                            <div class="col-md-5 mt-2">
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-o-clock.svg'); ?>"
                                        alt="Duration" class="meta-icon">
                                    <?php echo esc_html($duration); ?>
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-7 mt-2">
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar.svg'); ?>"
                                        alt="Calendar" class="meta-icon">
                                    <?php if ($start_date && $end_date) : ?>
                                    <?php echo esc_html($start_date . ' - ' . $end_date); ?>
                                    <?php endif; ?>
                                </a>
                            </div>

                            <div class="col-md-5 mt-2">
                                <a href="javascript:void(0);">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-people.svg'); ?>"
                                        alt="Spots" class="meta-icon">
                                    <?php if ($product) : ?>
                                    <?php if ($product->is_in_stock()) : ?>
                                    <?php echo esc_html(intval($stock)); ?>
                                    <?php else : ?>
                                    <?php echo esc_html__('Sold Out', 'vigeo'); ?>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-4 col-sm-12 mt-2 text-md-end">
                        <?php if ($product) : ?>
                        <span class="price-label">Start From/Person</span>
                        <span class="price mt-2"><?php echo wp_kses_post($price); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p class="vigeo-retreat-empty">' . __('No retreats found.', 'vigeo') . '</p>';
    }

    $html = ob_get_clean();

    // ======== FIXED PAGINATION ========
    // Use home_url() without any query parameters
    $current_url = home_url('/');
    
    // Build pagination
    $pagination = '';
    if ($retreats->max_num_pages > 1) {
        $pagination = paginate_links(array(
            'base' => add_query_arg('paged', '%#%', $current_url),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'total' => $retreats->max_num_pages,
            'prev_text' => '<i class="fas fa-chevron-left"></i>',
            'next_text' => '<i class="fas fa-chevron-right"></i>',
            'type' => 'list',
            'add_args' => array(
                'retreat_filter' => 1,
            ),
        ));
    }

    wp_send_json_success(array(
        'html' => $html,
        'pagination' => $pagination,
        'found_posts' => $retreats->found_posts,
        'max_num_pages' => $retreats->max_num_pages,
        'current_page' => $paged,
    ));
}



// Add AJAX handler for load more
function vigeo_load_more_collaborators() {
    // Verify nonce with widget-specific nonce
    if (!isset($_POST['nonce']) || !isset($_POST['widget_id'])) {
        wp_die('Missing nonce or widget ID', '', array('response' => 400));
    }
    
    $widget_id = sanitize_text_field($_POST['widget_id']);
    $nonce = sanitize_text_field($_POST['nonce']);
    
    if (!wp_verify_nonce($nonce, 'vigeo_collaborators_nonce_' . $widget_id)) {
        wp_die('Invalid nonce', '', array('response' => 403));
    }

    $page = isset($_POST['page']) ? intval($_POST['page']) + 1 : 2;
    $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 2;
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
    $column = isset($_POST['column']) ? sanitize_text_field($_POST['column']) : '2';

    $args = [
        'post_type' => 'partner',
        'posts_per_page' => $posts_per_page,
        'paged' => $page,
        'ignore_sticky_posts' => true,
    ];

    // Add category filter if categories are selected
    if (!empty($category)) {
        $categories = explode(',', $category);
        $args['tax_query'] = [
            [
                'taxonomy' => 'partner-category',
                'field' => 'slug',
                'terms' => $categories,
            ],
        ];
    }

    $query = new \WP_Query($args);

    // Get column class
    $classes = [
        '1' => 'col-lg-12',
        '2' => 'col-lg-6',
        '3' => 'col-lg-4',
        '4' => 'col-lg-3',
    ];
    $column_class = isset($classes[$column]) ? $classes[$column] : 'col-lg-6';

    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $partner_types = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'names'));
            $partner_types_links = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'slugs'));
            $logo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
            $view_details_url = get_permalink();
            ?>
<div class="<?php echo esc_attr($column_class); ?> collaborator-item">
    <div class="collaborator-card">
        <?php if (!empty($partner_types)) : ?>
        <div class="collaborator-type">
            <?php foreach ($partner_types as $index => $type) : ?>
            <a href="<?php echo esc_url(get_term_link($partner_types_links[$index], 'partner-type')); ?>">
                <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-collaborators-badge.svg"
                    alt="Badge" class="badge-icon" />
                <?php echo esc_html($type); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($logo_url) : ?>
        <div class="collaborator-logo">
            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php the_title(); ?>" />
        </div>
        <?php endif; ?>

        <h3 class="collaborator-title"><?php the_title(); ?></h3>

        <div class="collaborator-content">
            <?php the_content(); ?>
        </div>

        <?php if ($view_details_url) : ?>
        <div class="collaborator-footer">
            <a href="<?php echo esc_url($view_details_url); ?>" class="collaborator-btn">
                View Details
                <span>&#8599;</span>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
        endwhile;
        wp_reset_postdata();
    endif;
    
    $output = ob_get_clean();
    echo $output;
    wp_die();
}
add_action('wp_ajax_vigeo_load_more_collaborators', 'vigeo_load_more_collaborators');
add_action('wp_ajax_nopriv_vigeo_load_more_collaborators', 'vigeo_load_more_collaborators');

add_filter( 'elementor/widget/render_content', function( $content, $widget ) {
    if ( 'html' === $widget->get_name() ) {
        $content = do_shortcode( $content );
    }
    return $content;
}, 10, 2 );