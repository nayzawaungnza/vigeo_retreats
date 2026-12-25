<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Box_Shadow;

/**
 * Vigeo Upcoming Retreats for Venue Widget
 *
 * @package Vigeo
 */
class Vigeo_Upcoming_Retreats_Venue extends Widget_Base {

    public function get_name() {
        return 'vigeo_upcoming_retreats_venue';
    }

    public function get_title() {
        return __( 'Vigeo Upcoming Retreats for Venue', 'vigeo' );
    }

    public function get_icon() {
        return 'fa fa-building';
    }

    public function get_categories() {
        return [ 'vigeo' ];
    }

    public function get_keywords() {
        return [ 'venue', 'upcoming', 'retreats', 'vigeo', 'product' ];
    }

    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'upcoming_retreats_section',
            [
                'label' => __( 'Upcoming Retreats for Venue', 'vigeo' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'venue_id',
            [
                'label' => __( 'Venue ID', 'vigeo' ),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'description' => __( 'Enter the Venue Post ID. Leave empty to use current post ID.', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __( 'Section Title', 'vigeo' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( '', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'retreats_count',
            [
                'label' => __( 'Number of Retreats', 'vigeo' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 20,
            ]
        );

        $this->add_control(
            'title_count',
            [
                'label' => __( 'Title Length', 'vigeo' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 20,
                'min' => 1,
                'max' => 20,
            ]
        );

        $this->add_control(
            'enable_excerpt',
            [
                'label' => __( 'Enable Excerpt?', 'vigeo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'vigeo' ),
                'label_off' => __( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'excerpt_count',
            [
                'label' => __( 'Excerpt Length', 'vigeo' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 35,
                'min' => 5,
                'max' => 50,
                'condition' => [ 'enable_excerpt' => 'yes' ],
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label' => __( 'Show Read More Button?', 'vigeo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'vigeo' ),
                'label_off' => __( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'view_more_btn_text',
            [
                'label' => __( 'Read More Button Text', 'vigeo' ),
                'type' => Controls_Manager::TEXT,
                'default' => __('Read More', 'vigeo'),
                'label_block' => true,
                'condition' => [ 'show_read_more' => 'yes' ],
            ]
        );

        $this->add_control(
            'show_meta',
            [
                'label' => __( 'Show Meta Information?', 'vigeo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'vigeo' ),
                'label_off' => __( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'retreats_order',
            [
                'label' => __( 'Order', 'vigeo' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'ASC' => __( 'ASC', 'vigeo' ),
                    'DESC' => __( 'DESC', 'vigeo' ),
                ],
                'default' => 'ASC',
                'description' => __( 'Order by start date (earliest first recommended)', 'vigeo' ),
            ]
        );

        $this->add_control(
            'retreats_order_by',
            [
                'label' => __( 'Order By', 'vigeo' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'ID' => __( 'ID', 'vigeo' ),
                    'author' => __( 'Author', 'vigeo' ),
                    'title' => __( 'Title', 'vigeo' ),
                    'date' => __( 'Date', 'vigeo' ),
                    'rand' => __( 'Random', 'vigeo' ),
                    'meta_value' => __( 'Start Date (ACF)', 'vigeo' ),
                ],
                'default' => 'meta_value',
                'description' => __( 'Start Date is recommended for upcoming retreats', 'vigeo' ),
            ]
        );

        $this->add_control(
            'exclude_cats',
            [
                'label' => __( 'Exclude Categories', 'vigeo' ),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->vigeo_get_categories(),
            ]
        );

        $this->add_control(
            'exclude_tags',
            [
                'label' => __( 'Exclude Tags', 'vigeo' ),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->vigeo_get_tags(),
            ]
        );

        $this->end_controls_section();

        // Slider Control Section
        $this->start_controls_section(
            'upcoming_slider_control',
            [
                'label' => __( 'Slider Control', 'vigeo' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slide_to_show_desktop',
            [
                'label' => __( 'Slide To Show (Desktop)', 'vigeo' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 2,
                ],
            ]
        );

        $this->add_control(
            'slide_to_show_tablet',
            [
                'label' => __( 'Slide To Show (Tablet)', 'vigeo' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 2,
                ],
            ]
        );

        $this->add_control(
            'slide_to_show_mobile',
            [
                'label' => __( 'Slide To Show (Mobile)', 'vigeo' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1,
                ],
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => __( 'Show Navigation', 'vigeo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'vigeo' ),
                'label_off' => __( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - General
        $this->start_controls_section(
            'general_style',
            [
                'label' => __( 'General', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'section_title_color',
            [
                'label' => __( 'Section Title Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .upcoming-section-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'section_title_typography',
                'label' => __( 'Section Title Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .upcoming-section-title',
            ]
        );

        $this->add_control(
            'section_title_margin',
            [
                'label' => __( 'Section Title Margin', 'vigeo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .upcoming-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => __( 'Background', 'vigeo' ),
                'types' => [ 'classic', 'gradient', 'video' ],
                'selector' => '{{WRAPPER}} .vigeo-blog-content',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow',
                'label' => __( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-blog-content',
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'upcoming_title_style_section',
            [
                'label' => __( 'Title', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'upcoming_title_color',
            [
                'label' => __( 'Title Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'upcoming_title_hover_color',
            [
                'label' => __( 'Title Hover Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'upcoming_title_typography',
                'label' => __( 'Title Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-blog-title',
            ]
        );

        $this->add_responsive_control(
            'upcoming_title_margin',
            [
                'label' => __( 'Title Margin', 'vigeo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'upcoming_title_padding',
            [
                'label' => __( 'Title Padding', 'vigeo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Excerpt
        $this->start_controls_section(
            'upcoming_desc_style_section',
            [
                'label' => __( 'Excerpt', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'enable_excerpt' => 'yes' ],
            ]
        );

        $this->add_control(
            'upcoming_desc_color',
            [
                'label' => __( 'Excerpt Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-text' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'upcoming_desc_typography',
                'label' => __( 'Excerpt Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-blog-text',
            ]
        );

        $this->add_responsive_control(
            'upcoming_desc_margin',
            [
                'label' => __( 'Excerpt Margin', 'vigeo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'upcoming_desc_padding',
            [
                'label' => __( 'Excerpt Padding', 'vigeo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Read More Button
        $this->start_controls_section(
            'read_more_style_section',
            [
                'label' => __( 'Read More Button', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_read_more' => 'yes' ],
            ]
        );

        $this->add_control(
            'read_more_color',
            [
                'label' => __( 'Text Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .link-btn' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'read_more_hover_color',
            [
                'label' => __( 'Text Hover Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .link-btn:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'read_more_typography',
                'label' => __( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .link-btn',
            ]
        );

        $this->end_controls_section();

        // Style Section - Meta
        $this->start_controls_section(
            'upcoming_meta_style',
            [
                'label' => __( 'Meta Information', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_meta' => 'yes' ],
            ]
        );

        $this->add_control(
            'upcoming_meta_color',
            [
                'label' => __( 'Meta Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-meta a, {{WRAPPER}} .vigeo-meta span' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'upcoming_meta_hover_color',
            [
                'label' => __( 'Meta Hover Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-meta a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'upcoming_meta_typography',
                'label' => __( 'Meta Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-meta a, {{WRAPPER}} .vigeo-meta span',
            ]
        );

        $this->add_control(
            'upcoming_price_color',
            [
                'label' => __( 'Price Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .price' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'upcoming_price_typography',
                'label' => __( 'Price Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .price',
            ]
        );

        $this->add_control(
            'upcoming_price_label_color',
            [
                'label' => __( 'Price Label Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .price-label' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'upcoming_price_label_typography',
                'label' => __( 'Price Label Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .price-label',
            ]
        );

        $this->end_controls_section();

        // Navigation Style
        $this->start_controls_section(
            'upcoming_navigation_style',
            [
                'label' => __( 'Navigation', 'vigeo' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_navigation' => 'yes' ],
            ]
        );

        $this->add_control(
            'upcoming_nav_arrow_color',
            [
                'label' => __( 'Arrow Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slick-arrow' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'upcoming_nav_arrow_bg_color',
            [
                'label' => __( 'Arrow Background Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slick-arrow' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'upcoming_nav_arrow_hover_color',
            [
                'label' => __( 'Arrow Hover Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slick-arrow:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'upcoming_nav_arrow_hover_bg_color',
            [
                'label' => __( 'Arrow Hover Background Color', 'vigeo' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slick-arrow:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get categories for select options
     */
    public function vigeo_get_categories() {
        $cats = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
        ));

        $catarr = [];
        foreach ($cats as $singlecat) {
            $catarr[$singlecat->term_id] = __($singlecat->name, 'vigeo');
        }
        return $catarr;
    }

    /**
     * Get tags for select options
     */
    public function vigeo_get_tags() {
        $cats = get_terms(array(
            'taxonomy' => 'product_tag',
            'hide_empty' => true,
        ));

        $catarr = [];
        foreach ($cats as $singlecat) {
            $catarr[$singlecat->term_id] = __($singlecat->name, 'vigeo');
        }
        return $catarr;
    }

    /**
     * Get venue ID
     */
    protected function get_venue_id($settings) {
        $venue_id = $settings['venue_id'];
        
        // If no venue ID provided, use current post ID
        if (empty($venue_id)) {
            global $post;
            $venue_id = isset($post->ID) ? $post->ID : 0;
        }
        
        return intval($venue_id);
    }

    /**
     * Get retreat IDs from venue's relationship field
     */
    protected function get_retreat_ids_from_venue($venue_id) {
        if (!$venue_id) {
            return [];
        }

        // Get the 'retreats' relationship field
        $retreat_ids = get_field('retreats', $venue_id);
        
        // If it's already an array of IDs, return it
        if (is_array($retreat_ids) && !empty($retreat_ids)) {
            // Check if it's an array of post objects or IDs
            if (is_object(reset($retreat_ids))) {
                // It's an array of post objects
                return wp_list_pluck($retreat_ids, 'ID');
            }
            // It's an array of IDs
            return $retreat_ids;
        }
        
        // If it's a single post object
        if (is_object($retreat_ids)) {
            return [$retreat_ids->ID];
        }
        
        // If it's a single ID
        if (is_numeric($retreat_ids)) {
            return [$retreat_ids];
        }

        return [];
    }

    /**
     * Build tax query for upcoming retreats
     */
    protected function build_tax_query($settings) {
        $tax_query = array(
            'relation' => 'AND',
        );

        // Always exclude listing-package category
        $tax_query[] = array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => array('listing-package'),
            'operator' => 'NOT IN',
        );

        // Add user excluded categories
        if (!empty($settings['exclude_cats'])) {
            $tax_query[] = array(
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'operator' => 'NOT IN',
                'terms' => $settings['exclude_cats'],
            );
        }

        // Add user excluded tags
        if (!empty($settings['exclude_tags'])) {
            $tax_query[] = array(
                'taxonomy' => 'product_tag',
                'field' => 'term_id',
                'operator' => 'NOT IN',
                'terms' => $settings['exclude_tags'],
            );
        }

        // Hide out of stock products
        $product_visibility = wc_get_product_visibility_term_ids();
        $tax_query[] = array(
            'taxonomy' => 'product_visibility',
            'field' => 'term_taxonomy_id',
            'terms' => array($product_visibility['outofstock']),
            'operator' => 'NOT IN',
        );

        return $tax_query;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get venue ID
        $venue_id = $this->get_venue_id($settings);
        
        // If no venue ID, show nothing
        if (!$venue_id) {
            return;
        }

        // Get retreat IDs from venue
        $retreat_ids = $this->get_retreat_ids_from_venue($venue_id);

        // If no retreats found, show nothing
        if (empty($retreat_ids)) {
            return;
        }

        // Get widget ID for unique section ID
        $widget_id = $this->get_id();

        // Get slide settings
        $slide_to_show_desktop = isset($settings['slide_to_show_desktop']['size']) ? $settings['slide_to_show_desktop']['size'] : 3;
        $slide_to_show_tablet = isset($settings['slide_to_show_tablet']['size']) ? $settings['slide_to_show_tablet']['size'] : 2;
        $slide_to_show_mobile = isset($settings['slide_to_show_mobile']['size']) ? $settings['slide_to_show_mobile']['size'] : 1;

        // Build responsive classes for columns
        $desktop_class = 'col-lg-' . (12 / $slide_to_show_desktop);
        $tablet_class = 'col-md-' . (12 / $slide_to_show_tablet);
        $mobile_class = 'col-12';

        // Data attributes for slider
        $slide_data = 'data-slide-to-show="' . esc_attr($slide_to_show_desktop) . '"';
        $slide_data .= ' data-slide-to-show-tablet="' . esc_attr($slide_to_show_tablet) . '"';
        $slide_data .= ' data-slide-to-show-mobile="' . esc_attr($slide_to_show_mobile) . '"';
        $slide_data .= ' data-arrows="' . (($settings['show_navigation'] == 'yes') ? 'true' : 'false') . '"';

        // Build query args
        $args = array(
            'post_type' => 'product',
            'post__in' => $retreat_ids,
            'posts_per_page' => esc_attr($settings['retreats_count'] ?: 3),
            'order' => esc_attr($settings['retreats_order']),
            'orderby' => esc_attr($settings['retreats_order_by']),
            'ignore_sticky_posts' => true,
            'meta_query' => array(
                'relation' => 'AND',
                array(
                    'key' => '_stock_status',
                    'value' => 'instock',
                    'compare' => '='
                ),
                array(
                    'key' => '_stock',
                    'value' => 1,
                    'type' => 'NUMERIC',
                    'compare' => '>='
                ),
            ),
            'tax_query' => $this->build_tax_query($settings),
        );

        // Add meta_key for ordering by start date if needed
        if ($settings['retreats_order_by'] === 'meta_value') {
            $args['meta_key'] = 'start_date';
            $args['meta_type'] = 'DATE';
        }

        $retreats = new WP_Query($args);

        if ($retreats->have_posts()) :
        ?>
<!-- Upcoming Retreats for Venue Area -->
<section class="vs-blog-wrapper vs-blog-layout2 vigeo-blog-layout link-inherit vigeo-upcoming-retreats-venue"
    id="vigeo-upcoming-venue-<?php echo esc_attr($widget_id); ?>">
    <div class="container">
        <?php if (!empty($settings['section_title'])) : ?>
        <div class="row">
            <div class="col-12">
                <h2 class="upcoming-section-title"><?php echo esc_html($settings['section_title']); ?></h2>
            </div>
        </div>
        <?php endif; ?>

        <div class="row vs-carousel" <?php echo $slide_data; ?>>
            <?php while ($retreats->have_posts()) : $retreats->the_post(); ?>
            <?php
                        $product_id = get_the_ID();
                        $product = wc_get_product($product_id);

                        // Product Taxonomies
                        $countries = wp_get_post_terms($product_id, 'country');
                        $cities = wp_get_post_terms($product_id, 'city');

                        // Convert terms to names
                        $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];
                        $city_names = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];

                        // ACF Fields
                        $start_date = get_field('start_date', $product_id);
                        $end_date = get_field('end_date', $product_id);
                        $duration = get_field('duration', $product_id);
                        
                        // Format dates if they exist
                        $formatted_start = '';
                        $formatted_end = '';
                        
                        if ($start_date) {
                            $date_obj = DateTime::createFromFormat('Ymd', $start_date);
                            if ($date_obj) {
                                $formatted_start = $date_obj->format('j M');
                            }
                        }
                        if ($end_date) {
                            $date_obj = DateTime::createFromFormat('Ymd', $end_date);
                            if ($date_obj) {
                                $formatted_end = $date_obj->format('j M Y');
                            }
                        }

                        // WooCommerce
                        $stock = $product ? $product->get_stock_quantity() : 0;
                        $price = $product ? $product->get_price_html() : '';
                    ?>

            <div class="<?php echo esc_attr($desktop_class . ' ' . $tablet_class . ' ' . $mobile_class); ?>">
                <div class="vs-blog">
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="blog-image">
                        <a href="<?php echo esc_url(get_the_permalink()); ?>">
                            <?php the_post_thumbnail('vigeo-image-two', array('class' => 'w-100 wp-post-image')); ?>
                        </a>
                    </div>
                    <?php endif; ?>

                    <div class="blog-content vigeo-blog-content">
                        <?php if ($formatted_start && $formatted_end) : ?>
                        <a href="javascript:void(0);" class="vigeo-date">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar-outline.svg'); ?>"
                                alt="Calendar Outline" class="meta-icon">
                            <?php echo esc_html($formatted_start . ' - ' . $formatted_end); ?>
                        </a>
                        <?php endif; ?>

                        <?php if (get_the_title()) : ?>
                        <?php 
                                    $title_length = isset($settings['title_count']) ? $settings['title_count'] : 6;
                                ?>
                        <h3 class="blog-title vigeo-blog-title h4 mt-3 mb-10">
                            <a href="<?php echo esc_url(get_the_permalink()); ?>">
                                <?php echo wp_kses_post(wp_trim_words(get_the_title(), $title_length, '')); ?>
                            </a>
                        </h3>
                        <?php endif; ?>

                        <?php if (isset($settings['enable_excerpt']) && $settings['enable_excerpt'] === 'yes') : ?>
                        <?php 
                                    $excerpt_length = isset($settings['excerpt_count']) ? $settings['excerpt_count'] : 16;
                                ?>
                        <p class="blog-text vigeo-blog-text">
                            <?php echo wp_kses_post(wp_trim_words(get_the_excerpt(), $excerpt_length, '')); ?>
                        </p>
                        <?php endif; ?>

                        <?php if (isset($settings['show_meta']) && $settings['show_meta'] === 'yes') : ?>
                        <div class="blog-meta vigeo-meta">
                            <div class="row">
                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-6 mt-2">
                                            <a href="javascript:void(0);">
                                                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                                    alt="Location" class="meta-icon">
                                                <?php
                                                            echo esc_html(
                                                                implode(', ', $city_names) .
                                                                (!empty($city_names) && !empty($country_names) ? ', ' : '') .
                                                                implode(', ', $country_names)
                                                            );
                                                        ?>
                                            </a>
                                        </div>

                                        <div class="col-md-3 mt-2">
                                            <a href="javascript:void(0);">
                                                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-people.svg'); ?>"
                                                    alt="Spots" class="meta-icon">
                                                <?php
                                                            if ($product) {
                                                                if ($product->is_in_stock()) {
                                                                    echo esc_html(intval($stock));
                                                                } else {
                                                                    echo esc_html__('Sold Out', 'vigeo');
                                                                }
                                                            }
                                                        ?>
                                            </a>
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <?php if (!empty($settings['view_more_btn_text']) && isset($settings['show_read_more']) && $settings['show_read_more'] === 'yes') : ?>
                                            <a href="<?php echo esc_url(get_the_permalink()); ?>"
                                                class="vigeo-link-btn">
                                                <?php echo esc_html($settings['view_more_btn_text']); ?>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<!-- Upcoming Retreats for Venue Area End -->
<?php
        endif;
    }
}