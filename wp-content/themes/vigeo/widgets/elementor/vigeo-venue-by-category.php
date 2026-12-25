<?php
/**
 * Vigeo Venue By Category Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Venue By Category Widget Class
 */
class Vigeo_Venue_By_Category extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_venue_by_category';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Venue By Category', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-posts-grid';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return [ 'vigeo', 'basic' ];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return [ 'retreat', 'venue', 'category', 'filter', 'vigeo', 'grid', 'ajax' ];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__( 'Section Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Venues by Category',
                'placeholder' => esc_html__( 'Enter section title', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Category Selection - Multi-select (Admin only)
        $this->add_control(
            'selected_categories',
            [
                'label' => esc_html__( 'Select Venue Categories', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_venue_category_options(),
                'description' => esc_html__( 'Select categories to display venues from. Leave empty to show all.', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => -1,
                'max' => 50,
                'description' => esc_html__( 'Use -1 to show all products.', 'vigeo' ),
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => esc_html__( 'Order', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => esc_html__( 'Ascending', 'vigeo' ),
                    'DESC' => esc_html__( 'Descending', 'vigeo' ),
                ],
            ]
        );

        // Order By
        $this->add_control(
            'order_by',
            [
                'label' => esc_html__( 'Order By', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'title' => esc_html__( 'Title', 'vigeo' ),
                    'date' => esc_html__( 'Date', 'vigeo' ),
                    'rand' => esc_html__( 'Random', 'vigeo' ),
                    'menu_order' => esc_html__( 'Menu Order', 'vigeo' ),
                ],
            ]
        );

        // Show Filter
        $this->add_control(
            'show_filter',
            [
                'label' => esc_html__( 'Show Filter', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'vigeo' ),
                'label_off' => esc_html__( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Show Pagination
        $this->add_control(
            'show_pagination',
            [
                'label' => esc_html__( 'Show Pagination', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'vigeo' ),
                'label_off' => esc_html__( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Filter Placeholder - Country
        $this->add_control(
            'filter_country_label',
            [
                'label' => esc_html__( 'Country Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Select Country',
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        // Filter Placeholder - Retreat Type
        $this->add_control(
            'filter_retreat_type_label',
            [
                'label' => esc_html__( 'Retreat Type Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Select Activity',
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        // Filter Placeholder - capacity
        $this->add_control(
            'filter_capacity_label',
            [
                'label' => esc_html__( 'Capacity Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Select capacity',
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        // Filter Submit Button Text
        $this->add_control(
            'filter_submit_text',
            [
                'label' => esc_html__( 'Submit Button Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Search',
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        // Enable AJAX
        $this->add_control(
            'enable_ajax',
            [
                'label' => esc_html__( 'Enable AJAX Filter', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'description' => esc_html__( 'Enable AJAX-based filtering without page reload.', 'vigeo' ),
            ]
        );

        $this->end_controls_section();

        // Style Section - Section Title
        $this->start_controls_section(
            'style_section_title',
            [
                'label' => esc_html__( 'Section Title', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'section_title_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-section-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'section_title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-retreat-section-title',
            ]
        );

        $this->add_responsive_control(
            'section_title_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_title_alignment',
            [
                'label' => esc_html__( 'Alignment', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'vigeo' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'vigeo' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'vigeo' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-title-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Filter
        $this->start_controls_section(
            'style_filter_section',
            [
                'label' => esc_html__( 'Filter', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_filter' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'filter_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#F9F6FF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-filter' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '20',
                    'right' => '20',
                    'bottom' => '40',
                    'left' => '20',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-filter' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'filter_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-retreat-filter' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Multiselect Button Style
        $this->add_control(
            'multiselect_btn_bg',
            [
                'label' => esc_html__( 'Button Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-multiselect-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'multiselect_btn_color',
            [
                'label' => esc_html__( 'Button Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-multiselect-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'multiselect_btn_border_color',
            [
                'label' => esc_html__( 'Button Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-multiselect-btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'multiselect_dropdown_bg',
            [
                'label' => esc_html__( 'Dropdown Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-multiselect-dropdown' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'multiselect_option_hover_bg',
            [
                'label' => esc_html__( 'Option Hover Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-option:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'multiselect_checkbox_accent',
            [
                'label' => esc_html__( 'Checkbox Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-option input[type="checkbox"]:checked' => 'accent-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_submit_bg',
            [
                'label' => esc_html__( 'Submit Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-filter-submit' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_submit_hover_bg',
            [
                'label' => esc_html__( 'Submit Hover Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-filter-submit:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'filter_submit_color',
            [
                'label' => esc_html__( 'Submit Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-filter-submit' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'filter_submit_typography',
                'label' => esc_html__( 'Submit Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-filter-submit',
            ]
        );

        $this->end_controls_section();

        // Style Section - Retreat Card
        $this->start_controls_section(
            'style_retreat_card',
            [
                'label' => esc_html__( 'Retreat Card', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vs-blog' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vs-blog' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vs-blog',
            ]
        );

        $this->end_controls_section();

        // Style Section - Pagination
        $this->start_controls_section(
            'style_pagination',
            [
                'label' => esc_html__( 'Pagination', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_pagination' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'pagination_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-pagination span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_color',
            [
                'label' => esc_html__( 'Active Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination .current' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-pagination .current' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-pagination a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Loader
        $this->start_controls_section(
            'style_loader',
            [
                'label' => esc_html__( 'Loader', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_ajax' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'loader_color',
            [
                'label' => esc_html__( 'Loader Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-loader::before' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-loader::after' => 'border-top-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'loader_size',
            [
                'label' => esc_html__( 'Loader Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 80,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-loader::before' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-loader::after' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get venue category options for select2 control
     */
    protected function get_venue_category_options() {
        $categories = get_terms(array(
            'taxonomy' => 'venue-category',
            'hide_empty' => false,
        ));

        $options = array();
        if (!is_wp_error($categories) && !empty($categories)) {
            foreach ($categories as $category) {
                $options[$category->term_id] = $category->name . ' (' . $category->count . ')';
            }
        }
        return $options;
    }

    /**
     * Get taxonomy terms for filter dropdown
     */
    protected function get_taxonomy_terms($taxonomy) {
        
    // Get only published WooCommerce product IDs
    $venue_ids = get_posts(array(
        'post_type'      => 'venue',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ));

    // No products found
    if (empty($venue_ids)) {
        return array();
    }

    // Get only taxonomy terms used by products
    $terms = get_terms(array(
        'taxonomy'   => $taxonomy,
        'hide_empty' => true,
        'object_ids' => $venue_ids,
    ));
        return $terms;
    }

    /**
     * Get capacity options for filter
     */
    protected function get_capacity_options() {
        global $wpdb;
        $capacitys = $wpdb->get_col("
            SELECT DISTINCT meta_value 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = 'capacity' 
            AND meta_value != '' 
            ORDER BY meta_value ASC
        ");
        return $capacitys;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $section_title = $settings['section_title'] ?? 'Venues by Category';
        $selected_categories = $settings['selected_categories'] ?? array();
        $posts_per_page = $settings['posts_per_page'] ?? 6;
        $order = $settings['order'] ?? 'DESC';
        $order_by = $settings['order_by'] ?? 'date';
        $show_filter = isset($settings['show_filter']) && $settings['show_filter'] === 'yes';
        $show_pagination = isset($settings['show_pagination']) && $settings['show_pagination'] === 'yes';
        $enable_ajax = isset($settings['enable_ajax']) && $settings['enable_ajax'] === 'yes';
        
        $filter_country_label = $settings['filter_country_label'] ?? 'Select Country';
        $filter_retreat_type_label = $settings['filter_retreat_type_label'] ?? 'Select Activity';
        $filter_capacity_label = $settings['filter_capacity_label'] ?? 'Select capacity';
        $filter_submit_text = $settings['filter_submit_text'] ?? 'Find Retreats';

        // Get current page for pagination
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        // Build query args
        $args = array(
            'post_type' => 'venue',
            'posts_per_page' => $posts_per_page,
            'order' => $order,
            'orderby' => $order_by,
            'paged' => $paged,
            'ignore_sticky_posts' => true,
            
        );

        // Add category filter from widget settings (admin selected)
        if (!empty($selected_categories)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'venue-category',
                    'field' => 'term_id',
                    'terms' => $selected_categories,
                    'operator' => 'IN',
                ),
            );
        }

        // Filter logic - support multiple values (frontend filters)
        if ($show_filter && isset($_GET['venue_filter'])) {
            $filter_country = isset($_GET['country']) ? $_GET['country'] : array();
            $filter_retreat_type = isset($_GET['retreat_type']) ? $_GET['retreat_type'] : array();
            $filter_capacity = isset($_GET['capacity']) ? $_GET['capacity'] : array();

            // Sanitize arrays
            if (!is_array($filter_country)) {
                $filter_country = array($filter_country);
            }
            if (!is_array($filter_retreat_type)) {
                $filter_retreat_type = array($filter_retreat_type);
            }
            if (!is_array($filter_capacity)) {
                $filter_capacity = array($filter_capacity);
            }

            // Remove empty values
            $filter_country = array_filter($filter_country);
            $filter_retreat_type = array_filter($filter_retreat_type);
            $filter_capacity = array_filter($filter_capacity);

            $tax_query = array(
                'relation' => 'AND',
            );

            // If we already have a tax_query from selected categories, use it
            if (isset($args['tax_query'])) {
                $tax_query = $args['tax_query'];
                $tax_query['relation'] = 'AND';
            }

            if (!empty($filter_retreat_type)) {
                $tax_query[] = array(
                    'taxonomy' => 'retreat-type',
                    'field' => 'slug',
                    'terms' => $filter_retreat_type,
                );
            }
            
            if (!empty($filter_country)) {
                $tax_query[] = array(
                    'taxonomy' => 'country',
                    'field' => 'slug',
                    'terms' => $filter_country,
                );
            }

            // capacity filter - using meta query
            if (!empty($filter_capacity)) {
                $meta_query = array('relation' => 'OR');
                foreach ($filter_capacity as $capacity) {
                    $meta_query[] = array(
                        'key' => 'capacity',
                        'value' => $capacity,
                        'compare' => '=',
                    );
                }
                $args['meta_query'] = $meta_query;
            }

            if (count($tax_query) > 1) {
                $args['tax_query'] = $tax_query;
            }
        }

        $retreats = new \WP_Query($args);

        // Get filter options
        $countries = $this->get_taxonomy_terms('country');
        $retreat_types = $this->get_taxonomy_terms('retreat-type');
        $capacitys = $this->get_capacity_options();

        // Get selected values
        $selected_countries = isset($_GET['country']) ? (array)$_GET['country'] : array();
        $selected_retreat_types = isset($_GET['retreat_type']) ? (array)$_GET['retreat_type'] : array();
        $selected_capacitys = isset($_GET['capacity']) ? (array)$_GET['capacity'] : array();

        // AJAX data attributes
        $ajax_data = '';
        if ($enable_ajax) {
            $ajax_data = 'data-ajax="true" data-widget-id="' . esc_attr($widget_id) . '" data-post-per-page="' . esc_attr($posts_per_page) . '"';
        }
        ?>
<section class="vs-blog-wrapper vs-blog-layout2 vigeo-blog-layout vigeo-venue-data link-inherit"
    id="vigeo-retreats-<?php echo esc_attr($widget_id); ?>" <?php echo $ajax_data; ?>>
    <div class="container">

        <?php if ($show_filter) : ?>
        <div class="vigeo-retreat-filter">
            <?php if (!empty($section_title)) : ?>
            <div class="vigeo-retreat-title-wrap">
                <h2 class="vigeo-retreat-section-title"><?php echo esc_html($section_title); ?></h2>
            </div>
            <?php endif; ?>
            <form method="get" action="<?php echo esc_url(remove_query_arg('paged', get_permalink())); ?>"
                class="vigeo-filter-form" data-ajax="<?php echo $enable_ajax ? 'true' : 'false'; ?>">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="vigeo-filter-group">
                            <div class="vigeo-multiselect">
                                <button type="button" class="vigeo-multiselect-btn">
                                    <span class="vigeo-text"><?php echo esc_html($filter_retreat_type_label); ?></span>
                                    <span><img
                                            src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-arrow-down.svg"
                                            alt="arrow-down"></span>
                                </button>
                                <div class="vigeo-multiselect-dropdown">
                                    <label class="vigeo-option">
                                        <input type="checkbox" class="vigeo-all" value="all">
                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                    </label>
                                    <?php foreach ($retreat_types as $term) : ?>
                                    <label class="vigeo-option">
                                        <input type="checkbox" name="retreat_type[]"
                                            value="<?php echo esc_attr($term->slug); ?>"
                                            <?php echo in_array($term->slug, $selected_retreat_types) ? 'checked' : ''; ?>>
                                        <span><?php echo esc_html($term->name); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="vigeo-filter-group">
                            <div class="vigeo-multiselect">
                                <button type="button" class="vigeo-multiselect-btn">
                                    <span class="vigeo-text"><?php echo esc_html($filter_country_label); ?></span>
                                    <span><img
                                            src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-arrow-down.svg"
                                            alt="arrow-down"></span>
                                </button>
                                <div class="vigeo-multiselect-dropdown">
                                    <label class="vigeo-option">
                                        <input type="checkbox" class="vigeo-all" value="all">
                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                    </label>
                                    <?php foreach ($countries as $term) : ?>
                                    <label class="vigeo-option">
                                        <input type="checkbox" name="country[]"
                                            value="<?php echo esc_attr($term->slug); ?>"
                                            <?php echo in_array($term->slug, $selected_countries) ? 'checked' : ''; ?>>
                                        <span><?php echo esc_html($term->name); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="vigeo-filter-group">
                            <div class="vigeo-multiselect">
                                <button type="button" class="vigeo-multiselect-btn">
                                    <span class="vigeo-text"><?php echo esc_html($filter_capacity_label); ?></span>
                                    <span>
                                        <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-arrow-down.svg"
                                            alt="arrow-down">
                                    </span>
                                </button>
                                <div class="vigeo-multiselect-dropdown">
                                    <label class="vigeo-option">
                                        <input type="checkbox" class="vigeo-all" value="all">
                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                    </label>
                                    <?php foreach ($capacitys as $capacity) : ?>
                                    <label class="vigeo-option">
                                        <input type="checkbox" name="capacity[]"
                                            value="<?php echo esc_attr($capacity); ?>"
                                            <?php echo in_array($capacity, $selected_capacitys) ? 'checked' : ''; ?>>
                                        <span><?php echo esc_html($capacity); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="vigeo-filter-group vigeo-filter-submit-wrap">
                            <button type="submit" name="venue_filter" value="1" class="vigeo-filter-submit">
                                <?php echo esc_html($filter_submit_text); ?>
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-search-magnify-glass.svg"
                                    alt="icon-search-magnify-glass">
                            </button>
                            <?php if ($enable_ajax) : ?>
                            <button type="reset" class="vigeo-filter-reset" style="display:none;">
                                <i class="fas fa-times"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="vigeo-retreat-results">
            <?php if ($retreats->have_posts()) : ?>
            <div class="row vigeo-retreat-grid">
                <?php while ($retreats->have_posts()) : $retreats->the_post(); 
                            $venue_id = get_the_ID();

                            // Product Taxonomies
                            $countries = wp_get_post_terms($venue_id, 'country');
                            $cities = wp_get_post_terms($venue_id, 'city');
                            $retreat_types = wp_get_post_terms($venue_id, 'retreat-type');
                            $venue_categories = wp_get_post_terms($venue_id, 'venue-category');

                            $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];
                            $city_names = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];
                            $retreat_type_names = !is_wp_error($retreat_types) ? wp_list_pluck($retreat_types, 'name') : [];
                            $venue_category_names = !is_wp_error($venue_categories) ? wp_list_pluck($venue_categories, 'name') : [];

                            $short_description = get_field('short_description', $venue_id);
                            $is_featured       = get_field('is_featured', $venue_id);
                            $venue_rating = (int) get_field('venue_rating', $venue_id);
                            $venue_rating = max(0, min(5, $venue_rating));

                        ?>
                <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                    <div class="vs-venue">

                        <?php if (has_post_thumbnail()) : ?>
                        <!-- Venue Image -->
                        <div class="vigeo-image">
                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php the_post_thumbnail('vigeo-image-two', ['class' => 'w-100']); ?>
                            </a>
                            <?php if ($is_featured) : ?>
                            <span class="vigeo-featured">
                                <img src=" <?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-featured.svg"
                                    alt="Featured">
                                Featured
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($venue_category_names)) : ?>
                            <span class="vigeo-category-badge" style="position:absolute; bottom:10px; left:10px; background:rgba(42,21,60,0.8); color:#fff; padding:5px 12px; border-radius:20px; font-size:12px;">
                                <?php echo esc_html(implode(' | ', $venue_category_names)); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <div class="vigeo-content">
                            <?php if ($venue_rating > 0) : ?>
                            <a href="javascript:void(0);" class="vigeo-rate">
                                <?php for ($i = 1; $i <= $venue_rating; $i++) : ?>
                                <i class="fas fa-star"></i>
                                <?php endfor; ?>
                            </a>
                            <?php endif; ?>
                            <?php
                            if (get_the_title()) :
                                $vigeo_title_length = !empty($settings['title_count']) ? $settings['title_count'] : 6;
                            ?>
                            <h3 class="venue-title vigeo-blog-title h4 mb-10">
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php echo wp_kses_post(wp_trim_words(get_the_title(), $vigeo_title_length, '')); ?>
                                </a>
                            </h3>
                            <?php endif; ?>

                            <p class="venue-text vigeo-blog-text">
                                <?php echo esc_html( get_the_excerpt() ); ?>
                            </p>

                            <div class="venue-meta">
                                <a href="javascript:void(0);" class="vigeo-a-text">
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

                                <?php if (!empty($settings['view_more_btn_text'])) : ?>
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="vigeo-outline-btn">
                                    <?php echo esc_html($settings['view_more_btn_text']); ?>
                                </a>
                                <?php endif; ?>
                            </div>
                            <div class="venue-retreat-type">
                                <a href="javascript:void(0);" class="vigeo-a-text">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-best-vigeo.svg'); ?>"
                                        alt="Best For" class="meta-icon">
                                    <span class="span-best">Best For :
                                    </span><?php echo esc_html(implode(' | ', $retreat_type_names));?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <?php if ($show_pagination) : ?>
            <div class="vigeo-pagination-wrap">
                <?php
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    if (isset($_GET['paged'])) {
        $paged = intval($_GET['paged']);
    }
    
    // Get current URL without any query parameters
    $current_url = get_permalink();
    if (empty($current_url) || is_wp_error($current_url)) {
        $current_url = home_url('/');
    }
    
    // Remove existing query parameters
    $current_url = remove_query_arg(array('paged', 'country', 'retreat_type', 'capacity', 'venue_filter'), $current_url);
    
    // Build add_args with all filter values
    $add_args = array();
    
    // Add venue_filter
    $add_args['venue_filter'] = 1;
    
    // Add country filter
    if (isset($_GET['country']) && !empty($_GET['country'])) {
        $countries = (array)$_GET['country'];
        $countries = array_filter(array_map('sanitize_text_field', $countries));
        if (!empty($countries)) {
            $add_args['country'] = $countries;
        }
    }
    
    // Add retreat_type filter
    if (isset($_GET['retreat_type']) && !empty($_GET['retreat_type'])) {
        $retreat_types = (array)$_GET['retreat_type'];
        $retreat_types = array_filter(array_map('sanitize_text_field', $retreat_types));
        if (!empty($retreat_types)) {
            $add_args['retreat_type'] = $retreat_types;
        }
    }
    
    // Add capacity filter
    if (isset($_GET['capacity']) && !empty($_GET['capacity'])) {
        $capacitys = (array)$_GET['capacity'];
        $capacitys = array_filter(array_map('sanitize_text_field', $capacitys));
        if (!empty($capacitys)) {
            $add_args['capacity'] = $capacitys;
        }
    }
    
    $big = 999999999;
    $pagination_args = array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, $paged),
        'total' => $retreats->max_num_pages,
        'prev_text' => '<i class="fas fa-chevron-left"></i>',
        'next_text' => '<i class="fas fa-chevron-right"></i>',
        'type' => 'list',
        'add_args' => $add_args,
    );
    
    echo paginate_links($pagination_args);
    ?>
            </div>
            <?php endif; ?>
            <?php else : ?>
            <p class="vigeo-retreat-empty"><?php esc_html_e('No retreats found.', 'vigeo'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
    }

    /**
     * Render widget output in the editor.
     * This method has been removed as requested.
     */
    // content_template() method removed
}