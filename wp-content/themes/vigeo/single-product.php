<?php
/**
 * This is the template for the single venue page
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

global $product;

// Force get WooCommerce product object
$product_id = get_the_ID();
$product = wc_get_product( $product_id );

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
    echo 'Product not found';
    get_footer();
    exit;
}

// Fixed: Use $product->get_id() instead of undefined get_id()
$product_id = $product->get_id();

// Product Taxonomies
$countries = wp_get_post_terms( $product_id, 'country' );
$cities = wp_get_post_terms( $product_id, 'city' );
$retreat_types = wp_get_post_terms( $product_id, 'retreat-type' );

$country_names = ! is_wp_error( $countries ) ? wp_list_pluck( $countries, 'name' ) : [];
$city_names = ! is_wp_error( $cities ) ? wp_list_pluck( $cities, 'name' ) : [];

$start_date = get_field( 'start_date', $product_id );
$end_date = get_field( 'end_date', $product_id );
$duration = get_field( 'duration', $product_id );
$featured = get_field( 'is_featured', $product_id );
$banner_image = get_field('retreat_banner_image',$product_id);
if ( ! $banner_image ) {
    $banner_image = get_stylesheet_directory_uri() . '/assets/images/retreat-default-bg.webp';
} elseif ( is_array( $banner_image ) ) {
    $banner_image = $banner_image['url'];
} elseif ( is_numeric( $banner_image ) ) {
    $banner_image = wp_get_attachment_image_url( $banner_image, 'full' );
}

if ( $start_date ) { 
							$start_date = DateTime::createFromFormat( 'Ymd', $start_date )->format( 'j M' ); 
						} 
						if ( $end_date ) { 
							$end_date = DateTime::createFromFormat( 'Ymd', $end_date )->format( 'j M Y' ); 
						}

// Build location string with proper handling
$location_parts = array_filter( array_merge( $city_names, $country_names ) );
$location_string = ! empty( $location_parts ) ? implode( ', ', $location_parts ) : 'Location not set';

?>

<div class="vigeo-banner-wrapper breadcumb-wrapper background-image"
    style="background-image:url('<?php echo esc_html($banner_image); ?>');">
    <div class="vigeo-banner-overlay"></div>

    <div class="container">
        <div class="vigeo-banner-row">

            <!-- Left Column -->
            <div class="vigeo-banner-left">
                <div class="retreat-detail-wrap">

                    <!-- Location -->
                    <a href="javascript:void(0);">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/icon-vigeo-location-pin.svg' ); ?>"
                            alt="Location" class="meta-icon">
                        <?php echo esc_html( $location_string ); ?>
                    </a>

                    <!-- Date -->
                    <?php if ( $start_date && $end_date ) : ?>
                    <a href="javascript:void(0);">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/icon-vigeo-calendar.svg' ); ?>"
                            alt="Calendar" class="meta-icon">
                        <?php echo esc_html( $start_date . ' - ' . $end_date ); ?>
                    </a>
                    <?php endif; ?>

                    <!-- Duration -->
                    <?php if ( ! empty( $duration ) ) : ?>
                    <a href="javascript:void(0);">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/icon-vigeo-clock.svg' ); ?>"
                            alt="Duration" class="meta-icon">
                        <?php echo esc_html( $duration ); ?>
                    </a>
                    <?php endif; ?>

                </div>

                <h1 class="vigeo-banner-title">
                    <?php echo esc_html( get_the_title() ); ?>
                </h1>

                <!-- Button -->
                <div class="vigeo-button-wrapper">
                    <?php
                    //if($product->is_purchasable()): echo 'is purchasable'; endif;
                    //if($product->is_in_stock()): echo 'is  in stock'; endif;
                     ?>
                    <?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
                    <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
                        class="vigeo-default-btn vs-btn style7">
                        Secure Your Spot!
                    </a>
                    <?php endif; ?>
                </div>
                        <?php
    if ( WC()->session ) {

        $success_message = WC()->session->get( 'vigeo_cart_success' );

        if ( $success_message ) :
    ?>

        <div class="vigeo-cart-success-message">
            <span class="success-icon">✓</span>
            <span><?php echo esc_html( $success_message ); ?></span>
        </div>

    <?php
            WC()->session->__unset( 'vigeo_cart_success' );

        endif;
    }
    ?>
            </div>

            <!-- Right Column -->
            <div class="vigeo-banner-right">
                <!-- Add content here if needed -->
            </div>

        </div>
    </div>
</div>

<!-- Breadcrumb -->
<div class="container vigeo-breadcumb">
    <?php
    if ( function_exists( 'wellnez_breadcrumbs' ) ) {
        wellnez_breadcrumbs(
            array(
                'breadcrumbs_classes' => 'breadcumb-menu text-white pt-1',
            )
        );
    } else {
        echo '<ul class="breadcumb-menu text-white pt-1">';
        echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
        echo '<li>' . esc_html( get_the_title() ) . '</li>';
        echo '</ul>';
    }
    ?>
</div>

<?php
// Elementor Content
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
endif;

get_footer();
?>