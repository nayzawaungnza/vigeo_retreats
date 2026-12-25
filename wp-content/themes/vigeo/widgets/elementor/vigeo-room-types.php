<?php
/**
 * Vigeo Room Type Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Room Type Widget Class
 */
class Vigeo_Room_Type_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_room_type';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Room Type', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-post';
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
        return ['room', 'type', 'product', 'relationship', 'vigeo'];
    }

    /**
     * Get script dependencies.
     *
     * @return array Script dependencies.
     */
    public function get_script_depends()
    {
        return ['jquery', 'slick'];
    }

    /**
     * Get style dependencies.
     *
     * @return array Style dependencies.
     */
    public function get_style_depends()
    {
        return ['slick', 'slick-theme'];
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

        // Product ID
        $this->add_control(
            'product_id',
            [
                'label' => esc_html__('Product ID', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => '',
                'min' => 1,
                'description' => esc_html__('Enter the product ID to get room types from. Leave empty to use current post ID.', 'vigeo'),
            ]
        );

        // Button Text
        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Secure Your Spot', 'vigeo'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // Room Slider Settings
        $this->start_controls_section(
            'room_slider_settings',
            [
                'label' => esc_html__('Room Slider Settings', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Slides to Show
        $this->add_control(
            'room_slides_to_show',
            [
                'label' => esc_html__('Slides to Show', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 2,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Slides to Scroll
        $this->add_control(
            'room_slides_to_scroll',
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
            'room_show_arrows',
            [
                'label' => esc_html__('Show Arrows', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Show Dots
        $this->add_control(
            'room_show_dots',
            [
                'label' => esc_html__('Show Dots', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'no',
            ]
        );

        // Autoplay
        $this->add_control(
            'room_autoplay',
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
            'room_autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'room_autoplay' => 'yes',
                ],
            ]
        );

        // Infinite Loop
        $this->add_control(
            'room_infinite',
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
            'room_pause_on_hover',
            [
                'label' => esc_html__('Pause on Hover', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
                'condition' => [
                    'room_autoplay' => 'yes',
                ],
            ]
        );

        // Speed
        $this->add_control(
            'room_speed',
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

        // Gallery Slider Settings
        $this->start_controls_section(
            'gallery_slider_settings',
            [
                'label' => esc_html__('Gallery Slider Settings', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Gallery Slides to Show
        $this->add_control(
            'gallery_slides_to_show',
            [
                'label' => esc_html__('Gallery Slides to Show', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Gallery Show Arrows
        $this->add_control(
            'gallery_show_arrows',
            [
                'label' => esc_html__('Show Arrows', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Gallery Show Dots
        $this->add_control(
            'gallery_show_dots',
            [
                'label' => esc_html__('Show Dots', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'no',
            ]
        );

        // Gallery Autoplay
        $this->add_control(
            'gallery_autoplay',
            [
                'label' => esc_html__('Autoplay', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Gallery Autoplay Speed
        $this->add_control(
            'gallery_autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'gallery_autoplay' => 'yes',
                ],
            ]
        );

        // Gallery Infinite
        $this->add_control(
            'gallery_infinite',
            [
                'label' => esc_html__('Infinite Loop', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get room types from product
     */
    protected function get_room_types($product_id)
    {
        $room_types = get_field('room_types', $product_id);
        
        if (empty($room_types)) {
            return [];
        }

        // If it's an array of post objects
        if (is_array($room_types) && isset($room_types[0]) && is_object($room_types[0])) {
            return $room_types;
        }

        // If it's an array of post IDs
        if (is_array($room_types)) {
            $args = [
                'post_type' => 'room-type',
                'post__in' => $room_types,
                'posts_per_page' => -1,
                'orderby' => 'post__in',
            ];
            $query = new \WP_Query($args);
            return $query->posts;
        }

        return [];
    }

    /**
     * Get product data for meta info
     */
    protected function get_product_data($product_id)
    {
        $data = [];

        // Get countries
        $countries = wp_get_post_terms($product_id, 'country');
        $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];

        // Get cities
        $cities = wp_get_post_terms($product_id, 'city');
        $city_names = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];

        // Get retreat types
        $retreat_types = wp_get_post_terms($product_id, 'retreat-type');
        $retreat_type_names = !is_wp_error($retreat_types) ? wp_list_pluck($retreat_types, 'name') : [];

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

        $data['location'] = implode(', ', $city_names) . (!empty($city_names) && !empty($country_names) ? ', ' : '') . implode(', ', $country_names);
        $data['dates'] = ($start_date && $end_date) ? $start_date . ' - ' . $end_date : '';
        $data['duration'] = $duration;
        $data['featured'] = $featured;

        return $data;
    }

    /**
     * Get room images (featured image + gallery)
     */
    protected function get_room_images($room_id)
    {
        $images = [];

        // Add featured image
        if (has_post_thumbnail($room_id)) {
            $images[] = get_the_post_thumbnail_url($room_id, 'large');
        }

        // Add gallery images
        $gallery = get_field('gallery', $room_id);
        if (!empty($gallery) && is_array($gallery)) {
            foreach ($gallery as $image) {
                if (isset($image['url'])) {
                    $images[] = $image['url'];
                } elseif (is_numeric($image)) {
                    $image_url = wp_get_attachment_image_url($image, 'large');
                    if ($image_url) {
                        $images[] = $image_url;
                    }
                }
            }
        }

        return $images;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $product_id = intval($settings['product_id'] ?? 0);
        $button_text = $settings['button_text'] ?? esc_html__('Secure Your Spot', 'vigeo');

        // Room slider settings
        $room_slides_to_show = intval($settings['room_slides_to_show'] ?? 2);
        $room_slides_to_scroll = intval($settings['room_slides_to_scroll'] ?? 1);
        $room_show_arrows = $settings['room_show_arrows'] ?? 'yes';
        $room_show_dots = $settings['room_show_dots'] ?? 'no';
        $room_autoplay = $settings['room_autoplay'] ?? 'yes';
        $room_autoplay_speed = intval($settings['room_autoplay_speed'] ?? 3000);
        $room_infinite = $settings['room_infinite'] ?? 'yes';
        $room_pause_on_hover = $settings['room_pause_on_hover'] ?? 'yes';
        $room_speed = intval($settings['room_speed'] ?? 500);

        // Gallery slider settings
        $gallery_slides_to_show = intval($settings['gallery_slides_to_show'] ?? 1);
        $gallery_show_arrows = $settings['gallery_show_arrows'] ?? 'yes';
        $gallery_show_dots = $settings['gallery_show_dots'] ?? 'no';
        $gallery_autoplay = $settings['gallery_autoplay'] ?? 'yes';
        $gallery_autoplay_speed = intval($settings['gallery_autoplay_speed'] ?? 3000);
        $gallery_infinite = $settings['gallery_infinite'] ?? 'yes';

        // If no product ID, use current post ID
        if (empty($product_id)) {
            $product_id = get_the_ID();
        }

        if (empty($product_id)) {
            echo '<p>' . esc_html__('No product found.', 'vigeo') . '</p>';
            return;
        }

        $product = wc_get_product( $product_id );

        // Get room types
        $room_types = $this->get_room_types($product_id);

        if (empty($room_types)) {
            echo '<p>' . esc_html__('No room types found.', 'vigeo') . '</p>';
            return;
        }

        // Get product data for meta info
        $product_data = $this->get_product_data($product_id);

        // Unique slider ID
        $slider_id = 'vigeo-room-slider-' . $widget_id;

        ?>
<div class="vigeo-room-type-wrapper" id="vigeo-room-type-<?php echo esc_attr($widget_id); ?>">
    <div class="vigeo-room-slider-container">
        <div class="vigeo-room-main-slider" id="<?php echo esc_attr($slider_id); ?>"
            data-slides-to-show="<?php echo esc_attr($room_slides_to_show); ?>"
            data-slides-to-scroll="<?php echo esc_attr($room_slides_to_scroll); ?>"
            data-arrows="<?php echo esc_attr($room_show_arrows === 'yes' ? 'true' : 'false'); ?>"
            data-dots="<?php echo esc_attr($room_show_dots === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay="<?php echo esc_attr($room_autoplay === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay-speed="<?php echo esc_attr($room_autoplay_speed); ?>"
            data-infinite="<?php echo esc_attr($room_infinite === 'yes' ? 'true' : 'false'); ?>"
            data-pause-on-hover="<?php echo esc_attr($room_pause_on_hover === 'yes' ? 'true' : 'false'); ?>"
            data-speed="<?php echo esc_attr($room_speed); ?>">

            <?php foreach ($room_types as $room) : 
                        $room_id = is_object($room) ? $room->ID : $room;
                        $room_title = is_object($room) ? $room->post_title : get_the_title($room);
                        $room_price = get_field('price', $room_id);
                        $room_permalink = is_object($room) ? get_permalink($room->ID) : get_permalink($room);
                        
                        // Get images
                        $images = $this->get_room_images($room_id);
                        if (empty($images)) {
                            $images = ['https://via.placeholder.com/800x600/9F92BF/FFFFFF?text=' . urlencode($room_title)];
                        }
                    ?>
            <div class="vigeo-room-slide-item">
                <div class="vigeo-room-card">
                    <!-- Gallery Slider -->
                    <div class="vigeo-room-gallery-slider"
                        data-slides-to-show="<?php echo esc_attr($gallery_slides_to_show); ?>"
                        data-arrows="<?php echo esc_attr($gallery_show_arrows === 'yes' ? 'true' : 'false'); ?>"
                        data-dots="<?php echo esc_attr($gallery_show_dots === 'yes' ? 'true' : 'false'); ?>"
                        data-autoplay="<?php echo esc_attr($gallery_autoplay === 'yes' ? 'true' : 'false'); ?>"
                        data-autoplay-speed="<?php echo esc_attr($gallery_autoplay_speed); ?>"
                        data-infinite="<?php echo esc_attr($gallery_infinite === 'yes' ? 'true' : 'false'); ?>">
                        <?php foreach ($images as $image_url) : ?>
                        <div class="vigeo-room-gallery-slide">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($room_title); ?>"
                                loading="lazy" />
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Room Content -->
                    <div class="vigeo-room-content">
                        <!-- Room Name -->
                        <h3 class="vigeo-room-title"><?php echo esc_html($room_title); ?></h3>

                        <!-- Location -->
                        <?php if (!empty($product_data['location'])) : ?>
                        <a href="javascript:void(0);" class="vigeo-room-meta">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                alt="Location" class="meta-icon">
                            <?php echo esc_html($product_data['location']); ?>
                        </a>
                        <?php endif; ?>

                        <!-- Dates -->
                        <?php if (!empty($product_data['dates'])) : ?>
                        <a href="javascript:void(0);" class="vigeo-room-meta">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar.svg'); ?>"
                                alt="Calendar" class="meta-icon">
                            <?php echo esc_html($product_data['dates']); ?>
                        </a>
                        <?php endif; ?>

                        <!-- Duration -->
                        <?php if (!empty($product_data['duration'])) : ?>
                        <a href="javascript:void(0);" class="vigeo-room-meta">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-o-clock.svg'); ?>"
                                alt="Duration" class="meta-icon">
                            <?php echo esc_html($product_data['duration']); ?>
                        </a>
                        <?php endif; ?>

                        <div class="vigeo-room-button-wrapper">
                            <!-- Price -->
                            <?php if (!empty($room_price)) : ?>
                            <div class="vigeo-room-price">
                                <span
                                    class="vigeo-room-price-amount">$<?php echo esc_html(number_format($room_price, 0)); ?></span>
                                <span class="vigeo-room-price-label">/
                                    <?php echo esc_html__('Person', 'vigeo'); ?></span>
                            </div>
                            <?php endif; ?>

                            <!-- Button -->
                            <div class="vigeo-room-button">
                                <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="vigeo-room-btn">
                                    <?php echo esc_html($button_text); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.vigeo-room-type-wrapper {
    width: 100%;
    max-width: 100%;
}

.vigeo-room-slider-container {
    width: 100%;
    position: relative;
}

/* Room Card */
.vigeo-room-card {
    background: #FFFFFF;
    overflow: hidden;
    height: 100%;
    box-shadow: 0px 21px 46px 0px #0000001A;
    margin: 10px;
    transition: all 0.3s ease;

    opacity: 1;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;

}

.vigeo-room-card:hover {
    box-shadow: 0px 21px 46px 0px #0000001A;

    transform: translateY(-1px);
}

.vigeo-room-button-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;

}

/* Gallery Slider */
.vigeo-room-gallery-slider {
    position: relative;
    overflow: hidden;
}

.vigeo-room-gallery-slide {
    height: 280px;
    overflow: hidden;
}

.vigeo-room-gallery-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Gallery Slick Arrows */
.vigeo-room-gallery-slider .slick-prev,
.vigeo-room-gallery-slider .slick-next {
    z-index: 10;
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    color: #2A153C;
}

.vigeo-room-gallery-slider .slick-prev {
    left: 12px;
}

.vigeo-room-gallery-slider .slick-next {
    right: 12px;
}

.vigeo-room-gallery-slider .slick-prev:hover,
.vigeo-room-gallery-slider .slick-next:hover {
    background: #2A153C;
    color: #fff;
}

.vigeo-room-gallery-slider .slick-prev:before {
    content: '\f104' !important;
    font-family: 'Font Awesome 5 Pro' !important;
}

.vigeo-room-gallery-slider .slick-next:before {
    content: '\f105' !important;
    font-family: 'Font Awesome 5 Pro' !important;
}

.vigeo-room-gallery-slider .slick-prev:before,
.vigeo-room-gallery-slider .slick-next:before {

    font-size: 18px;
    line-height: 1;
    opacity: 1;
    color: #2A153C;
    transition: color 0.3s ease;
}

.vigeo-room-gallery-slider .slick-prev:hover:before,
.vigeo-room-gallery-slider .slick-next:hover:before {
    color: #FFFFFF;
}

/* Gallery Slick Dots */
.vigeo-room-gallery-slider .slick-dots {
    bottom: 12px;
}

.vigeo-room-gallery-slider .slick-dots li button:before {
    font-size: 10px;
    color: #FFFFFF;
    opacity: 0.6;
}

.vigeo-room-gallery-slider .slick-dots li.slick-active button:before {
    color: #9F92BF;
    opacity: 1;
}

/* Room Content */
.vigeo-room-content {
    padding: 24px 28px 28px;
}

.vigeo-room-title {
    font-family: Poppins;
    font-weight: 600;
    font-size: 24px;
    color: #2A153C;
    margin: 0 0 12px 0;
}

.vigeo-room-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: Poppins;
    font-weight: 400;
    font-size: 14px;
    color: #545555;
    text-decoration: none;
    margin-bottom: 6px;
    transition: color 0.3s ease;
}

.vigeo-room-meta:hover {
    color: #9F92BF;
}

.vigeo-room-meta .meta-icon {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.vigeo-room-price {
    margin: 16px 0 18px;
}

.vigeo-room-price-amount {
    font-family: Poppins;
    font-weight: 700;
    font-size: 32px;
    color: #2A153C;
}

.vigeo-room-price-label {
    font-family: Poppins;
    font-weight: 400;
    font-size: 16px;
    color: #545555;
}

.vigeo-room-button {
    margin-top: 4px;
}

.vigeo-room-btn {
    display: inline-block;
    padding: 12px 30px;
    background: #9F92BF;
    color: #FFFFFF;
    font-family: Poppins;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-align: center;
    width: 100%;
}

.vigeo-room-btn:hover {
    background: #2A153C;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(159, 146, 191, 0.3);
}

/* Room Main Slider Arrows */
.vigeo-room-main-slider .slick-prev,
.vigeo-room-main-slider .slick-next {
    z-index: 20;
    width: 38px;
    height: 38px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 50%;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
    color: #2A153C;
    transition: all 0.3s ease;
    line-height: 1.5;
}

.vigeo-room-main-slider .slick-prev {
    left: 5px;
}

.vigeo-room-main-slider .slick-next {
    right: 5px;
}

.vigeo-room-main-slider .slick-prev:hover,
.vigeo-room-main-slider .slick-next:hover {
    background: #2A153C;
    color: #fff;
}

.vigeo-room-main-slider .slick-prev:before {
    content: '\f104' !important;
    font-family: 'Font Awesome 5 Pro' !important;
}

.vigeo-room-main-slider .slick-next:before {
    content: '\f105' !important;
    font-family: 'Font Awesome 5 Pro' !important;
}

.vigeo-room-main-slider .slick-prev:before,
.vigeo-room-main-slider .slick-next:before {

    font-size: 20px;
    line-height: 1;
    opacity: 1;
    color: #2A153C;
    transition: color 0.3s ease;
}

.vigeo-room-main-slider .slick-prev:hover:before,
.vigeo-room-main-slider .slick-next:hover:before {
    color: #FFFFFF;
}

/* Room Main Slider Dots */
.vigeo-room-main-slider .slick-dots {
    bottom: -40px;
}

.vigeo-room-main-slider .slick-dots li button:before {
    font-size: 12px;
    color: #D1D5DB;
    opacity: 1;
}

.vigeo-room-main-slider .slick-dots li.slick-active button:before {
    color: #9F92BF;
}

/* Responsive */
@media (max-width: 768px) {
    .vigeo-room-gallery-slide {
        height: 220px;
    }

    .vigeo-room-content {
        padding: 18px 20px 22px;
    }

    .vigeo-room-title {
        font-size: 20px;
    }

    .vigeo-room-price-amount {
        font-size: 26px;
    }

    .vigeo-room-main-slider .slick-prev {
        left: 5px;
    }

    .vigeo-room-main-slider .slick-next {
        right: 5px;
    }

    .vigeo-room-main-slider .slick-prev,
    .vigeo-room-main-slider .slick-next {
        width: 36px;
        height: 36px;
    }
}

@media (max-width: 576px) {
    .vigeo-room-gallery-slide {
        height: 180px;
    }

    .vigeo-room-title {
        font-size: 18px;
    }

    .vigeo-room-meta {
        font-size: 13px;
    }

    .vigeo-room-price-amount {
        font-size: 22px;
    }

    .vigeo-room-btn {
        font-size: 14px;
        padding: 10px 20px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var container = $('#vigeo-room-type-' + widgetId);

    if (!container.length || typeof $.fn.slick === 'undefined') {
        return;
    }

    // Initialize Room Main Slider
    var mainSlider = container.find('.vigeo-room-main-slider');
    if (mainSlider.length) {
        var slidesToShow = parseInt(mainSlider.data('slides-to-show'));
        var slidesToScroll = parseInt(mainSlider.data('slides-to-scroll'));
        var arrows = mainSlider.data('arrows');
        var dots = mainSlider.data('dots');
        var autoplay = mainSlider.data('autoplay');
        var autoplaySpeed = parseInt(mainSlider.data('autoplay-speed'));
        var infinite = mainSlider.data('infinite');
        var pauseOnHover = mainSlider.data('pause-on-hover');
        var speed = parseInt(mainSlider.data('speed'));

        mainSlider.slick({
            slidesToShow: slidesToShow,
            slidesToScroll: slidesToScroll,
            arrows: arrows,
            dots: dots,
            autoplay: autoplay,
            autoplaySpeed: autoplaySpeed,
            infinite: infinite,
            pauseOnHover: pauseOnHover,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            speed: speed,
            responsive: [{
                breakpoint: 992,
                settings: {
                    slidesToShow: Math.min(slidesToShow, 2)
                }
            }, {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });
    }

    // Initialize Gallery Sliders
    container.find('.vigeo-room-gallery-slider').each(function() {
        var gallerySlider = $(this);
        var gallerySlidesToShow = parseInt(gallerySlider.data('slides-to-show'));
        var galleryArrows = gallerySlider.data('arrows');
        var galleryDots = gallerySlider.data('dots');
        var galleryAutoplay = gallerySlider.data('autoplay');
        var galleryAutoplaySpeed = parseInt(gallerySlider.data('autoplay-speed'));
        var galleryInfinite = gallerySlider.data('infinite');

        gallerySlider.slick({
            slidesToShow: gallerySlidesToShow,
            slidesToScroll: 1,
            arrows: galleryArrows,
            dots: galleryDots,
            autoplay: galleryAutoplay,
            autoplaySpeed: galleryAutoplaySpeed,
            infinite: galleryInfinite,
            speed: 500,
            pauseOnHover: true,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            responsive: [{
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    arrows: galleryArrows,
                    dots: true
                }
            }]
        });
    });
});
</script>
<?php
    }
}