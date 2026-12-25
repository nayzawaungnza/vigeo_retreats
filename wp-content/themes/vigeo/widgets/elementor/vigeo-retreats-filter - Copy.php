<?php
/**
 * Vigeo Retreat List Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Retreat List Widget Class
 */
class Vigeo_Retreat_Filter extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_retreat_filter';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Retreat Filter', 'vigeo' );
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
        return [ 'retreat', 'product', 'filter', 'vigeo', 'grid', 'ajax' ];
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
                'default' => 'Our Retreats',
                'placeholder' => esc_html__( 'Enter section title', 'vigeo' ),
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

        // Filter Placeholder - Duration
        $this->add_control(
            'filter_duration_label',
            [
                'label' => esc_html__( 'Duration Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Select Duration',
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
     * Get taxonomy terms for filter dropdown
     */
    protected function get_taxonomy_terms($taxonomy) {
        $terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'hide_empty' => true,
        ));
        return $terms;
    }

    /**
     * Get duration options for filter
     */
    protected function get_duration_options() {
        global $wpdb;
        $durations = $wpdb->get_col("
            SELECT DISTINCT meta_value 
            FROM {$wpdb->postmeta} 
            WHERE meta_key = 'duration' 
            AND meta_value != '' 
            ORDER BY meta_value ASC
        ");
        return $durations;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $section_title = $settings['section_title'] ?? 'Our Retreats';
        $posts_per_page = $settings['posts_per_page'] ?? 6;
        $order = $settings['order'] ?? 'DESC';
        $order_by = $settings['order_by'] ?? 'date';
        $show_filter = isset($settings['show_filter']) && $settings['show_filter'] === 'yes';
        $show_pagination = isset($settings['show_pagination']) && $settings['show_pagination'] === 'yes';
        //$enable_ajax = isset($settings['enable_ajax']) && $settings['enable_ajax'] === 'yes';
        // Force disable AJAX
$enable_ajax = false;
        $filter_country_label = $settings['filter_country_label'] ?? 'Select Country';
        $filter_retreat_type_label = $settings['filter_retreat_type_label'] ?? 'Select Retreat Type';
        $filter_duration_label = $settings['filter_duration_label'] ?? 'Select Duration';
        $filter_submit_text = $settings['filter_submit_text'] ?? 'Find Retreats';

        // Get current page for pagination
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        // Build query args
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => $posts_per_page,
            'order' => $order,
            'orderby' => $order_by,
            'paged' => $paged,
            'ignore_sticky_posts' => true,
            
        );

        // Filter logic - support multiple values
        if ($show_filter && isset($_GET['retreat_filter'])) {
            $filter_country = isset($_GET['country']) ? $_GET['country'] : array();
            $filter_retreat_type = isset($_GET['retreat_type']) ? $_GET['retreat_type'] : array();
            $filter_duration = isset($_GET['duration']) ? $_GET['duration'] : array();

            // Sanitize arrays
            if (!is_array($filter_country)) {
                $filter_country = array($filter_country);
            }
            if (!is_array($filter_retreat_type)) {
                $filter_retreat_type = array($filter_retreat_type);
            }
            if (!is_array($filter_duration)) {
                $filter_duration = array($filter_duration);
            }

            // Remove empty values
            $filter_country = array_filter($filter_country);
            $filter_retreat_type = array_filter($filter_retreat_type);
            $filter_duration = array_filter($filter_duration);

            $tax_query = array('relation' => 'AND');

            if (!empty($filter_country)) {
                $tax_query[] = array(
                    'taxonomy' => 'country',
                    'field' => 'slug',
                    'terms' => $filter_country,
                );
            }

            if (!empty($filter_retreat_type)) {
                $tax_query[] = array(
                    'taxonomy' => 'retreat-type',
                    'field' => 'slug',
                    'terms' => $filter_retreat_type,
                );
            }

            // Duration filter - using meta query
            if (!empty($filter_duration)) {
                $meta_query = array('relation' => 'OR');
                foreach ($filter_duration as $duration) {
                    $meta_query[] = array(
                        'key' => 'duration',
                        'value' => $duration,
                        'compare' => '=',
                    );
                }
                $args['meta_query'] = $meta_query;
            }

            if (count($tax_query) > 1) {
                $args['tax_query'] = $tax_query;
            }
        }

if ( ! isset( $args['meta_query'] ) ) {
    $args['meta_query'] = array();
}

$args['meta_query'] = array(
    'relation' => 'AND',

    array(
        'key'     => '_stock_status',
        'value'   => 'instock',
        'compare' => '='
    ),

    array(
        'key'     => '_stock',
        'value'   => 1,
        'type'    => 'NUMERIC',
        'compare' => '>='
    ),
);

// Hide Out of Stock Products
if ( ! isset( $args['tax_query'] ) ) {
    $args['tax_query'] = array();
}

$product_visibility = wc_get_product_visibility_term_ids();

$args['tax_query'][] = array(
    'taxonomy' => 'product_visibility',
    'field'    => 'term_taxonomy_id',
    'terms'    => array( $product_visibility['outofstock'] ),
    'operator' => 'NOT IN',
);
// Exclude Product Category
$args['tax_query'][] = array(
    'taxonomy' => 'product_cat',
    'field'    => 'slug',
    'terms'    => array( 'listing-package' ),
    'operator' => 'NOT IN',
);


        $retreats = new \WP_Query($args);

        // Get filter options
        $countries = $this->get_taxonomy_terms('country');
        $retreat_types = $this->get_taxonomy_terms('retreat-type');
        $durations = $this->get_duration_options();

        // Get selected values
        $selected_countries = isset($_GET['country']) ? (array)$_GET['country'] : array();
        $selected_retreat_types = isset($_GET['retreat_type']) ? (array)$_GET['retreat_type'] : array();
        $selected_durations = isset($_GET['duration']) ? (array)$_GET['duration'] : array();

        // AJAX data attributes
       // AJAX data attributes
// $ajax_data = '';
// if ($enable_ajax) {
//     $ajax_data = 'data-ajax="true" data-widget-id="' . esc_attr($widget_id) . '" data-post-per-page="' . esc_attr($posts_per_page) . '"';
// } else {
//     /
//     $ajax_data = 'data-ajax="true" data-widget-id="' . esc_attr($widget_id) . '" data-post-per-page="' . esc_attr($posts_per_page) . '"';
// }
// AJAX data attributes - FORCE SET even if not enabled for debugging
$ajax_data = 'data-ajax="true" data-widget-id="' . esc_attr($widget_id) . '" data-post-per-page="' . esc_attr($posts_per_page) . '"';
        ?>
<section class="vs-blog-wrapper vs-blog-layout2 vigeo-blog-layout vigeo-retreat-data link-inherit"
    id="vigeo-retreats-<?php echo esc_attr($widget_id); ?>" <?php echo $ajax_data; ?>>
    <div class="container">



        <?php if ($show_filter) : ?>
        <div class="vigeo-retreat-filter">
            <?php if (!empty($section_title)) : ?>
            <div class="vigeo-retreat-title-wrap">
                <h2 class="vigeo-retreat-section-title"><?php echo esc_html($section_title); ?></h2>
            </div>
            <?php endif; ?>
            <form method="get" action="<?php echo esc_url(get_permalink()); ?>" class="vigeo-filter-form"
                data-ajax="<?php echo $enable_ajax ? 'true' : 'false'; ?>">
                <div class="row">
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
                                    <span class="vigeo-text"><?php echo esc_html($filter_duration_label); ?></span>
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
                                    <?php foreach ($durations as $duration) : ?>
                                    <label class="vigeo-option">
                                        <input type="checkbox" name="duration[]"
                                            value="<?php echo esc_attr($duration); ?>"
                                            <?php echo in_array($duration, $selected_durations) ? 'checked' : ''; ?>>
                                        <span><?php echo esc_html($duration); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="vigeo-filter-group vigeo-filter-submit-wrap">
                            <button type="submit" name="retreat_filter" value="1" class="vigeo-filter-submit">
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
                            $featured = get_field('is_featured',$product_id);
                            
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
                                <?php if ($featured) :  ?>
                                <span class="retreat-featured">
                                    <img src=" <?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-featured-white.svg"
                                        alt="Featured">
                                    Featured
                                </span>
                                <?php endif;?>
                                <?php 
                                if ($product && $product->is_on_sale()) :
?>
                                <span class="retreat-featured">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-early-bird.svg"
                                        alt="Early Bird">
                                    Early Bird
                                </span>
                                <?php endif; ?>
                                <?php

                                if ($product && $product->managing_stock() && $product->get_stock_quantity() == 1) :
                                ?>
                                <span class="retreat-featured">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-last-sport.svg"
                                        alt="Last Spot Available">
                                    Last Spot Available
                                </span>
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo esc_url(get_the_permalink()); ?>">
                                <?php the_post_thumbnail('vigeo-image-two', array('class' => 'w-100 wp-post-image')); ?>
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
                                    <?php echo wp_kses_post(wp_trim_words(get_the_title(), 6, '')); ?>
                                </a>
                            </h3>
                            <?php endif; ?>

                            <p class="blog-text vigeo-blog-text">
                                <?php echo wp_kses_post(wp_trim_words(get_the_excerpt(), 16, '')); ?>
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
    $current_url = remove_query_arg(array('paged', 'country', 'retreat_type', 'duration', 'retreat_filter'), $current_url);
    
    // ========== FIX: Build add_args with all filter values ==========
    $add_args = array();
    
    // Add retreat_filter
    $add_args['retreat_filter'] = 1;
    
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
    
    // Add duration filter
    if (isset($_GET['duration']) && !empty($_GET['duration'])) {
        $durations = (array)$_GET['duration'];
        $durations = array_filter(array_map('sanitize_text_field', $durations));
        if (!empty($durations)) {
            $add_args['duration'] = $durations;
        }
    }
    
    $big = 999999999;
    $pagination_args = array(
        'base' => add_query_arg('paged', '%#%', $current_url),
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
     */
    protected function content_template() {
        ?>
<# var section_title=settings.section_title || 'Our Retreats' ; var show_filter=settings.show_filter==='yes' ; var
    show_pagination=settings.show_pagination==='yes' ; var enable_ajax=settings.enable_ajax==='yes' ; var
    filter_country_label=settings.filter_country_label || 'Select Country' ; var
    filter_retreat_type_label=settings.filter_retreat_type_label || 'Select Retreat Type' ; var
    filter_duration_label=settings.filter_duration_label || 'Select Duration' ; var
    filter_submit_text=settings.filter_submit_text || 'Find Retreats' ; #>
    <section class="vs-blog-wrapper vs-blog-layout2 vigeo-blog-layout link-inherit">
        <div class="container">

            <# if (section_title) { #>
                <div class="vigeo-retreat-title-wrap">
                    <h2 class="vigeo-retreat-section-title">{{{ section_title }}}</h2>
                </div>
                <# } #>

                    <# if (show_filter) { #>
                        <div class="vigeo-retreat-filter">
                            <form method="get" action="" class="vigeo-filter-form">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="vigeo-filter-group">
                                            <div class="vigeo-multiselect">
                                                <button type="button" class="vigeo-multiselect-btn">
                                                    <span class="vigeo-text">{{ filter_country_label }}</span>
                                                    <span><i class="fas fa-angle-down"></i></span>
                                                </button>
                                                <div class="vigeo-multiselect-dropdown">
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" class="vigeo-all" value="all">
                                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="country[]" value="cambodia">
                                                        <span>Cambodia</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="country[]" value="thailand">
                                                        <span>Thailand</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="country[]" value="vietnam">
                                                        <span>Vietnam</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="vigeo-filter-group">
                                            <div class="vigeo-multiselect">
                                                <button type="button" class="vigeo-multiselect-btn">
                                                    <span class="vigeo-text">{{ filter_retreat_type_label }}</span>
                                                    <span><i class="fas fa-angle-down"></i></span>
                                                </button>
                                                <div class="vigeo-multiselect-dropdown">
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" class="vigeo-all" value="all">
                                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="retreat_type[]" value="yoga">
                                                        <span>Yoga</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="retreat_type[]" value="meditation">
                                                        <span>Meditation</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="retreat_type[]" value="wellness">
                                                        <span>Wellness</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="vigeo-filter-group">
                                            <div class="vigeo-multiselect">
                                                <button type="button" class="vigeo-multiselect-btn">
                                                    <span class="vigeo-text">{{ filter_duration_label }}</span>
                                                    <span><i class="fas fa-angle-down"></i></span>
                                                </button>
                                                <div class="vigeo-multiselect-dropdown">
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" class="vigeo-all" value="all">
                                                        <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="duration[]" value="3 days">
                                                        <span>3 Days</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="duration[]" value="5 days">
                                                        <span>5 Days</span>
                                                    </label>
                                                    <label class="vigeo-option">
                                                        <input type="checkbox" name="duration[]" value="7 days">
                                                        <span>7 Days</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="vigeo-filter-group vigeo-filter-submit-wrap">
                                            <button type="submit" class="vigeo-filter-submit">
                                                <i class="fas fa-search"></i> {{ filter_submit_text }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <# } #>

                            <div class="vigeo-retreat-results">
                                <div class="row vigeo-retreat-grid">
                                    <# for (var i=1; i <=6; i++) { #>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="vs-blog">
                                                <div class="blog-image">
                                                    <a href="#">
                                                        <img src="<?php echo esc_url(\Elementor\Utils::get_placeholder_image_src()); ?>"
                                                            class="w-100 wp-post-image" alt="Retreat" />
                                                    </a>
                                                </div>

                                                <div class="blog-content vigeo-blog-content">
                                                    <a href="javascript:void(0);" class="vigeo-date">
                                                        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar-outline.svg'); ?>"
                                                            alt="Calendar Outline" class="meta-icon">
                                                        15 Jan - 20 Jan 2025
                                                    </a>

                                                    <h3 class="blog-title vigeo-blog-title h4 mt-3 mb-10">
                                                        <a href="#">Sample Retreat {{ i }}</a>
                                                    </h3>

                                                    <p class="blog-text vigeo-blog-text">
                                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                                    </p>

                                                    <div class="blog-meta vigeo-meta">
                                                        <div class="row">
                                                            <div class="col-md-8 col-lg-8 col-sm-12">
                                                                <div class="row">
                                                                    <div class="col-md-7 mt-2">
                                                                        <a href="javascript:void(0);">
                                                                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                                                                alt="Location" class="meta-icon">
                                                                            Phnom Penh, Cambodia
                                                                        </a>
                                                                    </div>

                                                                    <div class="col-md-5 mt-2">
                                                                        <a href="javascript:void(0);">
                                                                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-o-clock.svg'); ?>"
                                                                                alt="Duration" class="meta-icon">
                                                                            5 Days
                                                                        </a>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-7 mt-2">
                                                                        <a href="javascript:void(0);">
                                                                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-calendar.svg'); ?>"
                                                                                alt="Calendar" class="meta-icon">
                                                                            15 Jan - 20 Jan 2025
                                                                        </a>
                                                                    </div>

                                                                    <div class="col-md-5 mt-2">
                                                                        <a href="javascript:void(0);">
                                                                            <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-people.svg'); ?>"
                                                                                alt="Spots" class="meta-icon">
                                                                            12
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4 col-lg-4 col-sm-12 mt-2 text-md-end">
                                                                <span class="price-label">Start From/Person</span>
                                                                <span class="price mt-2">$1,200</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <# } #>
                                </div>

                                <# if (show_pagination) { #>
                                    <div class="vigeo-pagination-wrap">
                                        <ul class="page-numbers">
                                            <li><span class="page-numbers current">1</span></li>
                                            <li><a class="page-numbers" href="#">2</a></li>
                                            <li><a class="page-numbers" href="#">3</a></li>
                                            <li><a class="page-numbers" href="#"><i
                                                        class="fas fa-chevron-right"></i></a></li>
                                        </ul>
                                    </div>
                                    <# } #>
                            </div>
        </div>
    </section>
    <?php
    }
}