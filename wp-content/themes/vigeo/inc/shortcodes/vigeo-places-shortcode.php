<?php
/**
 * Vigeo Places Shortcode
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Places Shortcode Class
 */
class Vigeo_Places_Shortcode
{

    /**
     * Constructor
     */
    public function __construct()
    {
        add_shortcode('vigeo_places', array($this, 'render_shortcode'));
    }

    /**
     * Render Shortcode
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_shortcode($atts)
    {
        // Default attributes - only keep posts_per_page, order, order_by
        $atts = shortcode_atts(
            array(
                'posts_per_page' => 3,
                'order' => 'ASC',
                'order_by' => 'title',
            ),
            $atts,
            'vigeo_places'
        );

        // Sanitize attributes
        $posts_per_page = intval($atts['posts_per_page']);
        $order = sanitize_text_field($atts['order']);
        $order_by = sanitize_text_field($atts['order_by']);

        // Get current post ID
        $current_post_id = get_the_ID();
        
        if (empty($current_post_id)) {
            return '<div class="vigeo-places-empty"><p>' . esc_html__('No destination found.', 'vigeo') . '</p></div>';
        }

        // Get places from ACF relationship field
        $places = $this->get_places_from_current_post($current_post_id, $posts_per_page, $order, $order_by);

        if (empty($places)) {
            return '<div class="vigeo-places-empty"><p>' . esc_html__('No places found.', 'vigeo') . '</p></div>';
        }

        // Generate unique ID
        $widget_id = 'vigeo-places-' . uniqid();

        ob_start();
        ?>
<div class="vigeo-places-wrapper">
    <div class="container">
        <div class="row vigeo-places-slider" id="<?php echo esc_attr($widget_id); ?>" data-slide-to-show="3"
            data-arrows="false" data-dots="true" data-autoplay="true" data-autoplay-speed="3000" data-infinite="true">

            <?php foreach ($places as $place): 
                        $place_id = is_object($place) ? $place->ID : $place;
                        $place_title = is_object($place) ? $place->post_title : get_the_title($place);
                        $place_permalink = is_object($place) ? get_permalink($place->ID) : get_permalink($place);
                        $place_description = is_object($place) ? wp_trim_words($place->post_excerpt ?: $place->post_content, 20, '...') : '';
                        
                        // Get image
                        $image_url = '';
                        if (has_post_thumbnail($place_id)) {
                            $image_url = get_the_post_thumbnail_url($place_id, 'medium');
                        }
                        
                        // Get place categories
                        $place_types = wp_get_post_terms($place_id, 'place-category');
                        $place_types_name = !is_wp_error($place_types) ? wp_list_pluck($place_types, 'name') : [];
                        $place_types_html = !empty($place_types_name) ? implode(' | ', $place_types_name) : '';
                    ?>
            <div class="col-lg-4">
                <div class="vigeo-place">
                    <!-- Place Image -->
                    <div class="vigeo-place-image">
                        <a href="<?php echo esc_url($place_permalink); ?>">
                            <?php if ($image_url): ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($place_title); ?>"
                                class="w-100 wp-place-image" loading="lazy" />
                            <?php else: ?>
                            <img src="https://via.placeholder.com/360x220/9F92BF/FFFFFF?text=<?php echo urlencode($place_title); ?>"
                                alt="<?php echo esc_attr($place_title); ?>" class="w-100 wp-place-image"
                                loading="lazy" />
                            <?php endif; ?>
                        </a>
                    </div>

                    <div class="vigeo-place-content">
                        <h3 class="vigeo-title vigeo-place-title h4 mb-10">
                            <a href="<?php echo esc_url($place_permalink); ?>">
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-map-color.svg"
                                    alt="Icon" class="title-icon" /> <?php echo esc_html($place_title); ?>
                            </a>
                        </h3>

                        <?php if (!empty($place_description)): ?>
                        <p class="vigeo-text vigeo-place-text">
                            <?php echo esc_html($place_description); ?>
                        </p>
                        <?php endif; ?>

                        <?php if (!empty($place_types_html)): ?>
                        <div class="vigeo-place-type">
                            <a href="javascript:void(0);" class="vigeo-a-text">
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-lotus.svg"
                                    alt="Icon" class="meta-icon" />
                                <span class="span-place-type"><?php echo esc_html($place_types_html); ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>



<script>
jQuery(document).ready(function($) {
    var sliderId = '<?php echo esc_js($widget_id); ?>';
    var slider = $('#' + sliderId);

    if (slider.length) {
        slider.slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            autoplay: true,
            autoplaySpeed: 3000,
            infinite: true,
            speed: 500,
            pauseOnHover: true,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        dots: true,
                        arrows: false
                    }
                }
            ]
        });
    }
});
</script>
<?php
        return ob_get_clean();
    }

    /**
     * Get places from current post's relationship field
     */
    protected function get_places_from_current_post($current_post_id, $posts_per_page, $order, $order_by)
    {
        $places = [];

        // Get places from ACF relationship field
        $places_ids = get_field('places', $current_post_id);

        if (!empty($places_ids)) {
            // If it's an array of post objects
            if (is_array($places_ids) && isset($places_ids[0]) && is_object($places_ids[0])) {
                $places = $places_ids;
                // Apply posts_per_page limit
                if ($posts_per_page > 0 && count($places) > $posts_per_page) {
                    $places = array_slice($places, 0, $posts_per_page);
                }
            } 
            // If it's an array of post IDs
            elseif (is_array($places_ids)) {
                $args = [
                    'post_type' => 'place',
                    'post__in' => $places_ids,
                    'posts_per_page' => $posts_per_page,
                    'orderby' => $order_by === 'menu_order' ? 'post__in' : $order_by,
                    'order' => $order,
                    'ignore_sticky_posts' => true,
                ];
                $query = new \WP_Query($args);
                $places = $query->posts;
            }
        }

        return $places;
    }
}

// Initialize shortcode
new Vigeo_Places_Shortcode();
// [vigeo_places posts_per_page="6" order="DESC" order_by="date"]