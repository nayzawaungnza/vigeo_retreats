<?php
/**
 * This is the template for the single venue page
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();


$venue_id = get_the_ID();


// Venue Taxonomies
$countries = wp_get_post_terms( $venue_id, 'country' );
$cities = wp_get_post_terms( $venue_id, 'city' );

$country_names = ! is_wp_error( $countries ) ? wp_list_pluck( $countries, 'name' ) : [];
$city_names = ! is_wp_error( $cities ) ? wp_list_pluck( $cities, 'name' ) : [];

$start_date = get_field( 'start_date', $venue_id );
$end_date = get_field( 'end_date', $venue_id );
$duration = get_field( 'duration', $venue_id );
$featured = get_field( 'is_featured', $venue_id );
$venue_rating = get_field( 'venue_rating', $venue_id );
$capacity = get_field( 'capacity', $venue_id );
$sub_heading = get_field( 'sub_heading', $venue_id );
$distance = get_field( 'distance_airport', $venue_id );
$banner_image = get_field('venue_banner_image',$venue_id);
if ( ! $banner_image ) {
    $banner_image = get_stylesheet_directory_uri() . '/assets/images/retreat-default-bg.webp';
} elseif ( is_array( $banner_image ) ) {
    $banner_image = $banner_image['url'];
} elseif ( is_numeric( $banner_image ) ) {
    $banner_image = wp_get_attachment_image_url( $banner_image, 'full' );
}

if ( $start_date ) {
    if ( is_numeric( $start_date ) ) {
        $date = DateTime::createFromFormat( 'U', $start_date );
    } else {
        $date = DateTime::createFromFormat( 'Ymd', $start_date );
        if ( ! $date ) {
            // Try alternative formats
            $date = DateTime::createFromFormat( 'Y-m-d', $start_date );
        }
    }
    
    if ( $date ) {
        $start_date = $date->format( 'j M' );
    }
}

if ( $end_date ) {
    if ( is_numeric( $end_date ) ) {
        $date = DateTime::createFromFormat( 'U', $end_date );
    } else {
        $date = DateTime::createFromFormat( 'Ymd', $end_date );
        if ( ! $date ) {
            $date = DateTime::createFromFormat( 'Y-m-d', $end_date );
        }
    }
    
    if ( $date ) {
        $end_date = $date->format( 'j M Y' );
    }
}

// Build location string with proper handling
$location_parts = array_filter( array_merge( $city_names, $country_names ) );
$location_string = ! empty( $location_parts ) ? implode( ', ', $location_parts ) : 'Location not set';
$retreat_types = wp_get_post_terms($venue_id, 'retreat-type');
                        $retreat_types_name = !is_wp_error($retreat_types) ? wp_list_pluck($retreat_types, 'name') : [];
                        $retreat_types_html = !empty($retreat_types_name) ? implode(' | ', $retreat_types_name) : '';
                        $venue_rating = (int) get_field('venue_rating', $venue_id);
                            $venue_rating = max(0, min(5, $venue_rating));
?>

<div class="vigeo-banner-wrapper breadcumb-wrapper background-image"
    style="background-image:url('<?php echo esc_html($banner_image); ?>');">
    <div class="vigeo-banner-overlay"></div>

    <div class="container">
        <div class="vigeo-banner-row">

            <!-- Left Column -->
            <div class="vigeo-banner-left">
                <?php if(!empty($sub_heading)) : ?>
                <h6 class="vigeo-sub-heading"><?php echo esc_html($sub_heading); ?></h6>
                <?php endif;?>
                <h1 class="vigeo-banner-title">
                    <?php echo esc_html( get_the_title() ); ?>
                </h1>
                <div class="retreat-detail-wrap">
                    <!-- Location -->
                    <a href="javascript:void(0);">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/icon-vigeo-location-pin.svg' ); ?>"
                            alt="Location" class="meta-icon">
                        <?php echo esc_html( $location_string ); ?>
                    </a>
                    <?php if (!empty($retreat_types_html)): ?>
                    <div class="vigeo-place-type">
                        <a href="javascript:void(0);" class="vigeo-a-text">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-lotus.svg"
                                alt="Icon" class="meta-icon" style="width:30px;" />
                            <span class="span-place-type">Best for: <?php echo esc_html($retreat_types_html); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>

                </div>
                <div class="retreat-detail-wrap">
                    <!-- Location -->
                    <?php if(!empty($distance)) : ?>
                    <a href="javascript:void(0);">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/icon-vigeo-distance-pin.svg' ); ?>"
                            alt="Location" class="meta-icon">
                        <?php echo esc_html( $distance ); ?>
                    </a>
                    <?php endif;?>

                    <?php if ($venue_rating > 0) : ?>
                    <a href="javascript:void(0);" class="vigeo-venu-rate">
                        <?php for ($i = 1; $i <= $venue_rating; $i++) : ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </a>
                    <?php endif; ?>

                </div>



                <!-- Button -->
                <div class="vigeo-button-wrapper">


                </div>
            </div>

            <!-- Right Column -->
            <div class="vigeo-banner-right">
                <?php echo do_shortcode('[fluentform id="11"]'); ?>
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