<?php
use \Elementor\Controls_Manager;
/**
 * Vigeo Partner Showcase Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Partner Showcase Widget Class
 */
class Vigeo_Partner_Showcase extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_partner_showcase';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Partner Showcase', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-slider-push';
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
        return [ 'partner', 'showcase', 'logo', 'slider', 'vigeo' ];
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

        // Number of Partners
        $this->add_control(
            'partners_count',
            [
                'label' => esc_html__( 'Number of Partners to Show', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => -1,
                'min' => -1,
                'max' => 50,
                'description' => esc_html__( 'Use -1 to show all partners.', 'vigeo' ),
            ]
        );

        // Order
        $this->add_control(
            'partners_order',
            [
                'label' => esc_html__( 'Order', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ASC',
                'options' => [
                    'ASC' => esc_html__( 'Ascending', 'vigeo' ),
                    'DESC' => esc_html__( 'Descending', 'vigeo' ),
                ],
            ]
        );

        // Order By
        $this->add_control(
            'partners_order_by',
            [
                'label' => esc_html__( 'Order By', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'title',
                'options' => [
                    'title' => esc_html__( 'Title', 'vigeo' ),
                    'date' => esc_html__( 'Date', 'vigeo' ),
                    'rand' => esc_html__( 'Random', 'vigeo' ),
                ],
            ]
        );
        
        $this->add_control(
            'include_cats',
            [
                'label' 		=> __( 'Include Categories', 'vigeo' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
                'options' 		=> $this->vigeo_get_categories(),
            ]
        );

        $this->end_controls_section();

        // Slider Settings Section
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => esc_html__( 'Slider Settings', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Slides to Show
        $this->add_control(
            'slides_to_show',
            [
                'label' => esc_html__( 'Slides to Show', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '5',
                'options' => [
                    '1' => esc_html__( '1', 'vigeo' ),
                    '2' => esc_html__( '2', 'vigeo' ),
                    '3' => esc_html__( '3', 'vigeo' ),
                    '4' => esc_html__( '4', 'vigeo' ),
                    '5' => esc_html__( '5', 'vigeo' ),
                    '6' => esc_html__( '6', 'vigeo' ),
                ],
            ]
        );

        // Slides to Show - Tablet
        $this->add_control(
            'slides_to_show_tablet',
            [
                'label' => esc_html__( 'Slides to Show (Tablet)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => esc_html__( '1', 'vigeo' ),
                    '2' => esc_html__( '2', 'vigeo' ),
                    '3' => esc_html__( '3', 'vigeo' ),
                    '4' => esc_html__( '4', 'vigeo' ),
                ],
            ]
        );

        // Slides to Show - Mobile
        $this->add_control(
            'slides_to_show_mobile',
            [
                'label' => esc_html__( 'Slides to Show (Mobile)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '2',
                'options' => [
                    '1' => esc_html__( '1', 'vigeo' ),
                    '2' => esc_html__( '2', 'vigeo' ),
                    '3' => esc_html__( '3', 'vigeo' ),
                ],
            ]
        );

        // Autoplay
        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__( 'Autoplay', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Autoplay Speed
        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__( 'Autoplay Speed (ms)', 'vigeo' ),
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
                'label' => esc_html__( 'Infinite Loop', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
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

        // Show Arrows
        $this->add_control(
            'show_arrows',
            [
                'label' => esc_html__( 'Show Arrows', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'vigeo' ),
                'label_off' => esc_html__( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        // Pause on Hover
        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__( 'Pause on Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - Partner Logo
        $this->start_controls_section(
            'style_partner_logo',
            [
                'label' => esc_html__( 'Partner Logo', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'logo_background',
            [
                'label' => esc_html__( 'Logo Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'logo_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'logo_padding',
            [
                'label' => esc_html__( 'Logo Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
               
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'logo_margin',
            [
                'label' => esc_html__( 'Logo Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'logo_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-partner-item',
            ]
        );

        $this->add_control(
            'logo_opacity',
            [
                'label' => esc_html__( 'Logo Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'logo_hover_opacity',
            [
                'label' => esc_html__( 'Logo Hover Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item:hover img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'logo_scale_hover',
            [
                'label' => esc_html__( 'Logo Scale on Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 1.5,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'size' => 1.02,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item:hover img' => 'transform: scale({{SIZE}});',
                ],
            ]
        );

        $this->add_control(
            'logo_height',
            [
                'label' => esc_html__( 'Logo Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 200,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'logo_object_fit',
            [
                'label' => esc_html__( 'Logo Fit', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'contain',
                'options' => [
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'fill' => esc_html__( 'Fill', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-item img' => 'object-fit: {{VALUE}};',
                ],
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
            'pagination_position_top',
            [
                'label' => esc_html__( 'Position Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_dot_color',
            [
                'label' => esc_html__( 'Dot Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#D1D5DB',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots li button:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_dot_active_color',
            [
                'label' => esc_html__( 'Dot Active Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#E8A87C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots li.slick-active button:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_dot_size',
            [
                'label' => esc_html__( 'Dot Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots li button:before' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_dot_gap',
            [
                'label' => esc_html__( 'Dot Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots li' => 'margin: 0 {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_margin',
            [
                'label' => esc_html__( 'Margin Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots' => 'margin-top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-partner-slider .slick-dots' => 'position: relative; bottom: auto;',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Arrows
        $this->start_controls_section(
            'style_arrows',
            [
                'label' => esc_html__( 'Arrows', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label' => esc_html__( 'Arrow Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#1A1A2E',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label' => esc_html__( 'Arrow Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_hover_color',
            [
                'label' => esc_html__( 'Arrow Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#E8A87C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_hover_bg_color',
            [
                'label' => esc_html__( 'Arrow Hover Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_size',
            [
                'label' => esc_html__( 'Arrow Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 60,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow' => 'font-size: calc({{SIZE}}{{UNIT}} / 2);',
                ],
            ]
        );

        $this->add_control(
            'arrow_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => '50',
                    'right' => '50',
                    'bottom' => '50',
                    'left' => '50',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-partner-slider .slick-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'arrow_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-partner-slider .slick-arrow',
            ]
        );

        $this->end_controls_section();
    }

    public function vigeo_get_categories() {
        $cats = get_terms(array(
            'taxonomy' => 'partner-category',
            'hide_empty' => false,
        ));

        $catarr = [];

        foreach( $cats as $singlecat ) {
            $catarr[$singlecat->term_id] = __($singlecat->name,'vigeo');
        }

        return $catarr;
    }

    /**
     * Get column class based on slides to show
     */
    protected function get_slide_class($slides) {
        $classes = [
            '1' => 'col-12',
            '2' => 'col-lg-6 col-md-6 col-sm-12',
            '3' => 'col-lg-4 col-md-6 col-sm-12',
            '4' => 'col-lg-3 col-md-4 col-sm-12',
            '5' => 'col-lg-2-4 col-md-3 col-sm-12',
            '6' => 'col-lg-2 col-md-3 col-sm-12',
        ];
        return isset($classes[$slides]) ? $classes[$slides] : 'col-lg-2-4 col-md-3 col-sm-12';
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $section_title = $settings['section_title'] ?? '';
        $partners_count = $settings['partners_count'];
        $order = $settings['partners_order'];
        $order_by = $settings['partners_order_by'];
        $slides_to_show = $settings['slides_to_show'];
        $slides_to_show_tablet = $settings['slides_to_show_tablet'];
        $slides_to_show_mobile = $settings['slides_to_show_mobile'];
        $autoplay = isset($settings['autoplay']) && $settings['autoplay'];
        $autoplay_speed = $settings['autoplay_speed'] ?? 3000;
        $infinite_loop = isset($settings['infinite_loop']) && $settings['infinite_loop'];
        $show_pagination = isset($settings['show_pagination']) && $settings['show_pagination'];
        $show_arrows = isset($settings['show_arrows']) && $settings['show_arrows'];
        $pause_on_hover = isset($settings['pause_on_hover']) && $settings['pause_on_hover'];

        $slide_class = $this->get_slide_class($slides_to_show);

        $args = array(
            'post_type'      => 'partner',
            'posts_per_page' => $partners_count,
            'order'          => $order,
            'orderby'        => $order_by,
            'ignore_sticky_posts' => true,
        );

        if ( ! empty( $settings['include_cats'] ) ) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'partner-category',
                    'field'    => 'term_id',
                    'terms'    => $settings['include_cats'],
                    'operator' => 'IN',
                ),
            );
        }

        $partners = new \WP_Query($args);

        // Slider settings as data attributes
        $slider_data = array(
            'slides-to-show' => $slides_to_show,
            'slides-to-show-tablet' => $slides_to_show_tablet,
            'slides-to-show-mobile' => $slides_to_show_mobile,
            'autoplay' => $autoplay,
            'autoplay-speed' => $autoplay_speed,
            'infinite' => $infinite_loop,
            'dots' => $show_pagination,
            'arrows' => $show_arrows,
            'pause-on-hover' => $pause_on_hover,
        );

        $data_attrs = '';
        foreach ($slider_data as $key => $value) {
            $data_attrs .= ' data-' . $key . '="' . esc_attr($value) . '"';
        }

        ?>
<section class="vigeo-partner-showcase">
    <div class="container">
        <?php if ( ! empty( $section_title ) ) : ?>
        <div class="vigeo-partner-title-wrap">
            <h2 class="vigeo-partner-title"><?php echo esc_html( $section_title ); ?></h2>
        </div>
        <?php endif; ?>

        <?php if ( $partners->have_posts() ) : ?>
        <div class="vigeo-partner-slider" <?php echo $data_attrs; ?>>
            <div class="row vigeo-partner-slider-track">
                <?php while ( $partners->have_posts() ) : $partners->the_post(); 
                                    $partner_id = get_the_ID();
                                    $website = get_field('website', $partner_id);
                                    $logo = get_the_post_thumbnail_url($partner_id, 'medium');
                                ?>
                <div class="<?php echo esc_attr($slide_class); ?> vigeo-partner-slide">
                    <div class="vigeo-partner-item">
                        <?php if ( ! empty( $website ) ) : ?>
                        <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                                loading="lazy" />
                        </a>
                        <?php else : ?>
                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"
                            loading="lazy" />
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </div>
        <?php else : ?>
        <p class="vigeo-partner-empty"><?php esc_html_e( 'No partners found. Please add partner posts.', 'vigeo' ); ?>
        </p>
        <?php endif; ?>
    </div>
</section>
<?php
    }
}