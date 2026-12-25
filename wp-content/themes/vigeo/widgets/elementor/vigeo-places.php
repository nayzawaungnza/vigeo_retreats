<?php
/**
 * Vigeo Places Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Places Widget Class
 */
class Vigeo_Places_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_places';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Places', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-post-list';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories()
    {
        return ['vigeo', 'basic'];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
        return ['places', 'destination', 'slider', 'vigeo'];
    }

    /**
     * Get script dependencies
     */
    public function get_script_depends()
    {
        return ['jquery', 'slick'];
    }

    /**
     * Get style dependencies
     */
    public function get_style_depends()
    {
        return ['slick'];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls()
    {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Select Destination
        $this->add_control(
            'select_destination',
            [
                'label' => esc_html__('Select Destination', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_destination_options(),
                'default' => '',
                'description' => esc_html__('Select a destination to get places from. Leave empty to use current post.', 'vigeo'),
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 1,
                'max' => 20,
            ]
        );

        // Order By
        $this->add_control(
            'order_by',
            [
                'label' => esc_html__('Order By', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'title',
                'options' => [
                    'date' => esc_html__('Date', 'vigeo'),
                    'title' => esc_html__('Title', 'vigeo'),
                    'menu_order' => esc_html__('Menu Order', 'vigeo'),
                    'rand' => esc_html__('Random', 'vigeo'),
                ],
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ASC',
                'options' => [
                    'ASC' => esc_html__('Ascending', 'vigeo'),
                    'DESC' => esc_html__('Descending', 'vigeo'),
                ],
            ]
        );

        $this->end_controls_section();

        // Slider Settings Section
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => esc_html__('Slider Settings', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Slides to Show
        $this->add_control(
            'slides_to_show',
            [
                'label' => esc_html__('Slides to Show', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Slides to Scroll
        $this->add_control(
            'slides_to_scroll',
            [
                'label' => esc_html__('Slides to Scroll', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Show Arrows
        $this->add_control(
            'show_arrows',
            [
                'label' => esc_html__('Show Arrows', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'no',
            ]
        );

        // Show Dots
        $this->add_control(
            'show_dots',
            [
                'label' => esc_html__('Show Dots', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Autoplay
        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__('Autoplay', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Autoplay Speed
        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        // Infinite Loop
        $this->add_control(
            'infinite_loop',
            [
                'label' => esc_html__('Infinite Loop', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Pause on Hover
        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__('Pause on Hover', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        // Speed
        $this->add_control(
            'speed',
            [
                'label' => esc_html__('Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 500,
                'min' => 100,
                'max' => 2000,
                'step' => 100,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get destination options for select control
     */
    protected function get_destination_options()
    {
        $args = [
            'post_type' => 'destination',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        $posts = get_posts($args);
        $options = ['' => esc_html__('Current Post (Auto)', 'vigeo')];

        if (!empty($posts)) {
            foreach ($posts as $post) {
                $options[$post->ID] = $post->post_title;
            }
        }

        return $options;
    }

    /**
     * Get places from destination post's relationship field
     */
    protected function get_places_from_post($post_id, $posts_per_page, $order, $order_by)
    {
        $places = [];

        // Get places from ACF relationship field
        $places_ids = get_field('places', $post_id);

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

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $select_destination = $settings['select_destination'] ?? '';
        $posts_per_page = intval($settings['posts_per_page'] ?? 3);
        $order_by = $settings['order_by'] ?? 'title';
        $order = $settings['order'] ?? 'ASC';
        
        // Slider settings
        $slides_to_show = intval($settings['slides_to_show'] ?? 3);
        $slides_to_scroll = intval($settings['slides_to_scroll'] ?? 1);
        $show_arrows = $settings['show_arrows'] ?? 'no';
        $show_dots = $settings['show_dots'] ?? 'yes';
        $autoplay = $settings['autoplay'] ?? 'yes';
        $autoplay_speed = intval($settings['autoplay_speed'] ?? 3000);
        $infinite_loop = $settings['infinite_loop'] ?? 'yes';
        $pause_on_hover = $settings['pause_on_hover'] ?? 'yes';
        $speed = intval($settings['speed'] ?? 500);

        // Get destination post ID
        $destination_post_id = $select_destination;
        if (empty($destination_post_id)) {
            $destination_post_id = get_the_ID();
        }

        if (empty($destination_post_id)) {
            echo '<div class="vigeo-places-empty"><p>' . esc_html__('No destination found.', 'vigeo') . '</p></div>';
            return;
        }

        // Get places from destination
        $places = $this->get_places_from_post($destination_post_id, $posts_per_page, $order, $order_by);

        if (empty($places)) {
            echo '<div class="vigeo-places-empty"><p>' . esc_html__('No places found.', 'vigeo') . '</p></div>';
            return;
        }

        // Generate unique ID
        $widget_id = 'vigeo-places-' . $this->get_id();

        ?>
<div class="vigeo-places-wrapper">
    <div class="container">
        <div class="row vigeo-places-slider" id="<?php echo esc_attr($widget_id); ?>"
            data-slide-to-show="<?php echo esc_attr($slides_to_show); ?>"
            data-slides-to-scroll="<?php echo esc_attr($slides_to_scroll); ?>"
            data-arrows="<?php echo esc_attr($show_arrows === 'yes' ? 'true' : 'false'); ?>"
            data-dots="<?php echo esc_attr($show_dots === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay="<?php echo esc_attr($autoplay === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay-speed="<?php echo esc_attr($autoplay_speed); ?>"
            data-infinite="<?php echo esc_attr($infinite_loop === 'yes' ? 'true' : 'false'); ?>"
            data-pause-on-hover="<?php echo esc_attr($pause_on_hover === 'yes' ? 'true' : 'false'); ?>"
            data-speed="<?php echo esc_attr($speed); ?>">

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
                                    alt="Icon" class="title-icon" />
                                <?php echo esc_html($place_title); ?><?php echo ', ' ?><?php echo esc_html(get_the_title( $destination_post_id)); ?>
                            </a>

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

    if (slider.length && typeof $.fn.slick !== 'undefined') {
        slider.slick({
            slidesToShow: parseInt(slider.data('slide-to-show')) || 3,
            slidesToScroll: parseInt(slider.data('slides-to-scroll')) || 1,
            arrows: slider.data('arrows'),
            dots: slider.data('dots'),
            autoplay: slider.data('autoplay'),
            autoplaySpeed: parseInt(slider.data('autoplay-speed')) || 3000,
            infinite: slider.data('infinite'),
            pauseOnHover: slider.data('pause-on-hover'),
            speed: parseInt(slider.data('speed')) || 500,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: Math.min(parseInt(slider.data('slide-to-show')) || 3, 3)
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: Math.min(parseInt(slider.data('slide-to-show')) || 3, 2)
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
    }
}