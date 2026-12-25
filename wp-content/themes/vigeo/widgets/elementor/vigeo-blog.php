<?php
/**
 * Vigeo Blogs Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Blogs Widget Class
 */
class Vigeo_Blogs_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_blogs';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Blogs', 'vigeo' );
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
        return [ 'blogs', 'posts', 'categories', 'pagination', 'vigeo' ];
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

        // Category Filter
        $this->add_control(
            'blog_category',
            [
                'label' => esc_html__( 'Category', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => $this->get_blog_categories(),
                'default' => '',
                'description' => esc_html__( 'Select a category to filter posts. Leave empty to show all.', 'vigeo' ),
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 8,
                'min' => 1,
                'max' => 50,
                'description' => esc_html__( 'Number of posts to display per page.', 'vigeo' ),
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
                    'date' => esc_html__( 'Date', 'vigeo' ),
                    'title' => esc_html__( 'Title', 'vigeo' ),
                    'menu_order' => esc_html__( 'Menu Order', 'vigeo' ),
                    'rand' => esc_html__( 'Random', 'vigeo' ),
                    'ID' => esc_html__( 'ID', 'vigeo' ),
                    'modified' => esc_html__( 'Modified', 'vigeo' ),
                    'comment_count' => esc_html__( 'Comment Count', 'vigeo' ),
                ],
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

        // Title Length
        $this->add_control(
            'title_count',
            [
                'label' => esc_html__( 'Title Word Count', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 20,
            ]
        );

        // Enable Excerpt
        $this->add_control(
            'enable_excerpt',
            [
                'label' => esc_html__( 'Enable Excerpt', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'yes',
            ]
        );

        // Excerpt Length
        $this->add_control(
            'excerpt_count',
            [
                'label' => esc_html__( 'Excerpt Word Count', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 20,
                'min' => 5,
                'max' => 100,
                'condition' => [
                    'enable_excerpt' => 'yes',
                ],
            ]
        );

        // Enable Read Time
        $this->add_control(
            'enable_read_time',
            [
                'label' => esc_html__( 'Enable Read Time', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'yes',
            ]
        );

        // View More Button Text
        $this->add_control(
            'view_more_btn_text',
            [
                'label' => esc_html__( 'View More Button Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Read More', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Enable Pagination
        $this->add_control(
            'enable_pagination',
            [
                'label' => esc_html__( 'Enable Pagination', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - Container
        $this->start_controls_section(
            'style_container_section',
            [
                'label' => esc_html__( 'Container', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'container_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '20',
                    'right' => '20',
                    'bottom' => '20',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Categories
        $this->start_controls_section(
            'style_categories_section',
            [
                'label' => esc_html__( 'Categories', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'categories_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f7f7f700',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-categories-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'categories_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-categories-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'categories_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-categories-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'categories_heading_color',
            [
                'label' => esc_html__( 'Heading Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-categories-heading' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'categories_heading_typography',
                'label' => esc_html__( 'Heading Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-categories-heading',
                
            ]
        );

        $this->add_control(
            'category_item_color',
            [
                'label' => esc_html__( 'Category Item Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#545555',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-category-item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'category_item_hover_color',
            [
                'label' => esc_html__( 'Category Item Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-category-item:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'category_item_active_color',
            [
                'label' => esc_html__( 'Category Item Active Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-category-item.active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'category_item_typography',
                'label' => esc_html__( 'Category Item Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-category-item',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '400',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 18,
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'category_item_margin',
            [
                'label' => esc_html__( 'Category Item Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-category-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Posts
        $this->start_controls_section(
            'style_posts_section',
            [
                'label' => esc_html__( 'Posts', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'post_bg_color',
            [
                'label' => esc_html__( 'Post Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'post_padding',
            [
                'label' => esc_html__( 'Post Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'post_border_radius',
            [
                'label' => esc_html__( 'Post Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'post_margin_bottom',
            [
                'label' => esc_html__( 'Post Margin Bottom', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vs-vigeo-blog' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'style_title_section',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Title Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label' => esc_html__( 'Title Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-blog-title a',
                
            ]
        );

        $this->end_controls_section();

        // Style Section - Excerpt
        $this->start_controls_section(
            'style_excerpt_section',
            [
                'label' => esc_html__( 'Excerpt', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'excerpt_color',
            [
                'label' => esc_html__( 'Excerpt Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#545555',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-blog-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-blog-text',
                
            ]
        );

        $this->end_controls_section();

        // Style Section - Read Time
        $this->start_controls_section(
            'style_read_time_section',
            [
                'label' => esc_html__( 'Read Time', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'read_time_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#545555',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-rate' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'read_time_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-rate',
                
            ]
        );

        $this->end_controls_section();

        // Style Section - Category Label
        $this->start_controls_section(
            'style_category_label_section',
            [
                'label' => esc_html__( 'Category Label', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'category_label_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-a-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'category_label_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-a-text',
                
            ]
        );

        $this->end_controls_section();

        // Style Section - View More Button
        $this->start_controls_section(
            'style_button_section',
            [
                'label' => esc_html__( 'View More Button', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_hover_color',
            [
                'label' => esc_html__( 'Text Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_hover_color',
            [
                'label' => esc_html__( 'Background Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_hover_color',
            [
                'label' => esc_html__( 'Border Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-outline-btn',
                
            ]
        );

        $this->add_control(
            'button_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '5',
                    'right' => '5',
                    'bottom' => '5',
                    'left' => '5',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-outline-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Pagination
        $this->start_controls_section(
            'style_pagination_section',
            [
                'label' => esc_html__( 'Pagination', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'pagination_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-pagination span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_hover_color',
            [
                'label' => esc_html__( 'Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_color',
            [
                'label' => esc_html__( 'Active Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination .current' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_bg_color',
            [
                'label' => esc_html__( 'Active Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-pagination .current' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'pagination_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-pagination a, {{WRAPPER}} .vigeo-pagination span',
                
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get blog categories for select2
     */
    protected function get_blog_categories() {
        $categories = [];
        $terms = get_terms([
            'taxonomy' => 'category',
            'hide_empty' => false,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[$term->slug] = $term->name;
            }
        }

        return $categories;
    }

    /**
     * Get all categories for sidebar
     */
    protected function get_all_categories() {
        $categories = [];
        $terms = get_terms([
            'taxonomy' => 'category',
            'hide_empty' => true,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[] = [
                    'name' => $term->name,
                    'slug' => $term->slug,
                    'count' => $term->count,
                ];
            }
        }

        return $categories;
    }

    /**
     * Calculate read time
     */
    protected function get_read_time($content) {
        $words = str_word_count(strip_tags($content));
        $minutes = ceil($words / 200);
        return $minutes;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get current page
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        
        // Query args
        $args = [
            'post_type' => 'post',
            'posts_per_page' => $settings['posts_per_page'] ?? 8,
            'orderby' => $settings['order_by'] ?? 'date',
            'order' => $settings['order'] ?? 'DESC',
            'post_status' => 'publish',
            'paged' => $paged,
        ];

        // Add category filter
        if (!empty($settings['blog_category'])) {
            $args['category_name'] = $settings['blog_category'];
        }

        $blog_query = new \WP_Query($args);
        $all_categories = $this->get_all_categories();
        $current_category = $settings['blog_category'] ?? '';

        ?>
<div class="vs-vigeo-blog-wrapper">
    <div class="row">
        <!-- Left Side - Categories -->
        <div class="col-md-4">
            <div class="vigeo-categories-wrapper">
                <h3 class="vigeo-categories-heading"><?php echo esc_html__('Categories', 'vigeo'); ?></h3>
                <ul class="vigeo-categories-list">
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"
                            class="vigeo-category-item <?php echo empty($current_category) ? 'active' : ''; ?>">
                            <?php echo esc_html__('All', 'vigeo'); ?>
                        </a>
                    </li>
                    <?php foreach ($all_categories as $category) : ?>
                    <li>
                        <a href="<?php echo esc_url(get_term_link($category['slug'], 'category')); ?>"
                            class="vigeo-category-item <?php echo ($current_category === $category['slug']) ? 'active' : ''; ?>">
                            <?php echo esc_html($category['name']); ?>
                            <span class="category-count">(<?php echo esc_html($category['count']); ?>)</span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Right Side - Posts -->
        <div class="col-md-8">
            <div class="vigeo-posts-wrapper">
                <div class="row">
                    <?php if ($blog_query->have_posts()) : ?>
                    <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>

                    <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                        <div class="vs-vigeo-blog">
                            <?php if (has_post_thumbnail()) : ?>
                            <div class="vigeo-image">
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php the_post_thumbnail('vigeo-image-three', ['class' => 'w-100']); ?>
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="vigeo-image vigeo-blog-image">
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/vigeo-blog-default.webp"
                                        alt="Blog image">
                                </a>
                            </div>
                            <?php endif; ?>

                            <div class="vigeo-content">
                                <?php if ($settings['enable_read_time'] === 'yes') : 
                                            $read_time = $this->get_read_time(get_the_content());
                                        ?>
                                <a href="javascript:void(0);" class="vigeo-rate">
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-o-clock.svg"
                                        alt="read time">

                                    <?php echo esc_html($read_time . ' ' . __('min read', 'vigeo')); ?>
                                </a>
                                <?php endif; ?>

                                <?php if (get_the_title()) : 
                                            $vigeo_title_length = !empty($settings['title_count']) ? $settings['title_count'] : 6;
                                        ?>
                                <h3 class="vigeo-blog-title vigeo-blog-title h4 mb-10">
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo wp_kses_post(wp_trim_words(get_the_title(), $vigeo_title_length, '')); ?>
                                    </a>
                                </h3>
                                <?php endif; ?>

                                <?php if ($settings['enable_excerpt'] === 'yes') : 
                                            $excerpt_length = !empty($settings['excerpt_count']) ? $settings['excerpt_count'] : 20;
                                            $short_description = wp_trim_words(get_the_excerpt(), $excerpt_length, '...');
                                        ?>
                                <p class="vigeo-blog-text vigeo-blog-text">
                                    <?php echo wp_kses_post($short_description); ?>
                                </p>
                                <?php endif; ?>

                                <div class="vigeo-blog-meta">
                                    <?php 
                                            $categories = get_the_category();
                                            if (!empty($categories)) : 
                                            ?>
                                    <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>"
                                        class="vigeo-a-text">
                                        <?php echo esc_html($categories[0]->name); ?>
                                    </a>
                                    <?php endif; ?>

                                    <?php if (!empty($settings['view_more_btn_text'])) : ?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="vigeo-outline-btn">
                                        <?php echo esc_html($settings['view_more_btn_text']); ?>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endwhile; ?>

                    <?php if ($settings['enable_pagination'] === 'yes') : ?>
                    <div class="vigeo-pagination">
                        <?php
                                    echo paginate_links([
    'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
    'format'    => '?paged=%#%',
    'current'   => max(1, $paged),
    'total'     => $blog_query->max_num_pages,
    'prev_text' => '<i class="fas fa-chevron-left"></i>',
    'next_text' => '<i class="fas fa-chevron-right"></i>',
    'type'      => 'list',
]);
                                    ?>
                    </div>
                    <?php endif; ?>

                    <?php else : ?>
                    <p><?php echo esc_html__('No posts found.', 'vigeo'); ?></p>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    }
}