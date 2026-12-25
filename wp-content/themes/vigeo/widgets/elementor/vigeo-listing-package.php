<?php
/**
 * Vigeo Listing Package Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Listing Package Widget Class
 */
class Vigeo_Listing_Package_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_listing_package';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Listing Package', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-posts-grid';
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
        return ['listing', 'package', 'pricing', 'product_cat', 'vigeo'];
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

        // Select Product Categories
        $this->add_control(
            'product_categories',
            [
                'label' => esc_html__('Select Product Categories', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_product_categories(),
                'default' => [],
                'label_block' => true,
                'description' => esc_html__('Select product categories to display. Leave empty to show all.', 'vigeo'),
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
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
                'default' => 'date',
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

       

        // Most Popular Label
        $this->add_control(
            'most_popular_label',
            [
                'label' => esc_html__('Most Popular Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Most Popular', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Essential Button Label
        // $this->add_control(
        //     'essential_button_label',
        //     [
        //         'label' => esc_html__('Essential Button Label', 'vigeo'),
        //         'type' => \Elementor\Controls_Manager::TEXT,
        //         'default' => esc_html__('Select Essential', 'vigeo'),
        //         'label_block' => true,
        //     ]
        // );

        // Download Button Label
        $this->add_control(
            'download_button_label',
            [
                'label' => esc_html__('Download Button Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Download Listing PDF', 'vigeo'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get product categories for select control
     */
    protected function get_product_categories()
    {
        $categories = [];
        $terms = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[$term->term_id] = $term->name;
            }
        }

        return $categories;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $product_categories = $settings['product_categories'] ?? [];
        $posts_per_page = intval($settings['posts_per_page'] ?? 6);
        $order_by = $settings['order_by'] ?? 'date';
        $order = $settings['order'] ?? 'ASC';
        $most_popular_label = $settings['most_popular_label'] ?? esc_html__('Most Popular', 'vigeo');
        //$essential_button_label = $settings['essential_button_label'] ?? esc_html__('Essential', 'vigeo');
        $download_button_label = $settings['download_button_label'] ?? esc_html__('Download Listing PDF', 'vigeo');

        // Build query args
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $posts_per_page,
            'orderby' => $order_by,
            'order' => $order,
            'post_status' => 'publish',
        ];

        // Add category filter if categories are selected
        if (!empty($product_categories)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $product_categories,
                ],
            ];
        }

        $query = new \WP_Query($args);

        if (!$query->have_posts()) {
            echo '<p>' . esc_html__('No products found.', 'vigeo') . '</p>';
            return;
        }

        ?>
<div class="vigeo-listing-package-wrapper">
    <div class="vigeo-listing-package-grid">
        <?php 
        // Find middle price product
$products_price = array();

foreach ($query->posts as $post_obj) {

    $product = wc_get_product($post_obj->ID);

    if ($product) {
        $products_price[$post_obj->ID] = (float) $product->get_price();
    }
}

// Sort by price
asort($products_price);

// Get middle product ID
$product_ids = array_keys($products_price);

$middle_index = floor(count($product_ids) / 2);

$most_popular_id = isset($product_ids[$middle_index]) ? $product_ids[$middle_index] : 0;
         ?>
        <?php while ($query->have_posts()) : $query->the_post();
                    $product_id = get_the_ID();
                    $product_title = get_the_title();
                    $product_content = get_the_content();
                    
                    $product    = wc_get_product( $product_id );
                    $price = $product ? $product->get_price_html() : '';
                    // Get price
                    // $price = get_post_meta($product_id, '_regular_price', true);
                    // $price_html = !empty($price) ? '$' . number_format($price, 0) : '';
                    
                    // Get listing file
                    $listing_file = get_field('listing_file', $product_id);
                    $button_label = get_field('list_button_label',$product_id);
                    if(empty($button_label)):
                        $button_label = "Select Package";
                    endif;
                    
                    // Get product categories
                    $product_terms = wp_get_post_terms($product_id, 'product_cat');
                    $term_names = !is_wp_error($product_terms) ? wp_list_pluck($product_terms, 'name') : [];
                    
                    // Most Popular = Middle Price Product
$is_most_popular = ($product_id == $most_popular_id);
                ?>
        <div class="vigeo-listing-package-item <?php echo $is_most_popular ? 'most-popular' : ''; ?>">
            <div class="vigeo-listing-package-card">
                <div class="vigeo-listing-flex">
                    <!-- Icon -->
                    <div class="vigeo-listing-package-icon">
                        <img class="display-icon"
                            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/vigeo-package-listing.svg' ); ?>"
                            alt="">
                        <img class="hover-icon"
                            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/vigeo-package-listing-icon.svg' ); ?>"
                            alt="">
                    </div>

                    <!-- Most Popular Badge -->
                    <?php if ($is_most_popular) : ?>
                    <div class="vigeo-listing-package-badge">
                        <?php echo esc_html($most_popular_label); ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Title -->
                <h3 class="vigeo-listing-package-title"><?php echo esc_html($product_title); ?></h3>

                <!-- Price -->
                <?php if (!empty($price)) : ?>
                <div class="vigeo-listing-package-price">
                    <span class="vigeo-listing-package-amount"><?php echo wp_kses_post($price); ?></span>
                    <span class="vigeo-listing-package-period">/<?php echo esc_html__('Month', 'vigeo'); ?></span>
                </div>
                <?php endif; ?>

                <!-- Content -->
                <?php if (!empty($product_content)) : ?>
                <div class="vigeo-listing-package-content vigeo-default-list">
                    <?php echo the_content(); ?>
                </div>
                <?php endif; ?>

                <!-- Buttons -->
                <div class="vigeo-listing-package-buttons">
                    <a href="<?php echo home_url('/list-your-venue/venue-detail/?package_id=' . get_the_ID()); ?>"
                        class="vigeo-listing-package-btn essential-btn">
                        <?php echo esc_html($button_label); ?>
                    </a>

                    <?php if (!empty($listing_file)) : ?>
                    <a href="<?php echo esc_url($listing_file); ?>" class="vigeo-listing-package-btn download-btn"
                        target="_blank" download>
                        <?php echo esc_html($download_button_label); ?>
                    </a>
                    <?php else: ?>
                    <a href="javascript:void(0);" class="vigeo-listing-package-btn download-btn" target="_blank"
                        download>
                        <?php echo esc_html($download_button_label); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</div>


<?php
    }
}