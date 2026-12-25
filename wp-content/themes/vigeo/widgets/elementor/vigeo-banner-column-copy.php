<?php
/**
 * Vigeo Banner with Column Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Banner with Column Widget Class
 */
class Vigeo_Banner_with_Column extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_banner_with_column';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Banner with Column', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-page-title';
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
        return [ 'banner', 'hero', 'column', 'split', 'cta', 'vigeo' ];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {

        // Left Column Content Section
        $this->start_controls_section(
            'left_content_section',
            [
                'label' => esc_html__( 'Left Column Content', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Subtitle
        $this->add_control(
            'banner_subtitle',
            [
                'label' => esc_html__( 'Subtitle', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Welcome to Vigeo',
                'placeholder' => esc_html__( 'Enter subtitle', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Banner Title
        $this->add_control(
            'banner_title',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Create Amazing <span>Websites</span>',
                'placeholder' => esc_html__( 'Enter banner title', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'You can use HTML tags like &lt;span&gt;, &lt;br&gt;, &lt;strong&gt;, etc.', 'vigeo' ),
            ]
        );

        // Banner Description
        $this->add_control(
            'banner_description',
            [
                'label' => esc_html__( 'Description', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Build beautiful websites with our powerful Elementor widgets and premium design templates.',
                'placeholder' => esc_html__( 'Enter banner description', 'vigeo' ),
                'label_block' => true,
                'rows' => 4,
            ]
        );

        // Button 1
        $this->add_control(
            'button_1_text',
            [
                'label' => esc_html__( 'Button 1 Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Get Started',
                'placeholder' => esc_html__( 'Enter button text', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_1_url',
            [
                'label' => esc_html__( 'Button 1 URL', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_1_icon',
            [
                'label' => esc_html__( 'Button 1 Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => '',
                    'library' => 'fa-solid',
                ],
                'label_block' => true,
            ]
        );

        // Button 2
        $this->add_control(
            'button_2_text',
            [
                'label' => esc_html__( 'Button 2 Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Learn More',
                'placeholder' => esc_html__( 'Enter button text', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_2_url',
            [
                'label' => esc_html__( 'Button 2 URL', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_2_icon',
            [
                'label' => esc_html__( 'Button 2 Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => '',
                    'library' => 'solid',
                ],
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // Right Column Content Section
        $this->start_controls_section(
            'right_content_section',
            [
                'label' => esc_html__( 'Right Column Content', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Right Column Type
        $this->add_control(
            'right_column_type',
            [
                'label' => esc_html__( 'Right Column Type', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'shortcode',
                'options' => [
                    'shortcode' => esc_html__( 'Shortcode', 'vigeo' ),
                    'form' => esc_html__( 'Form (Shortcode)', 'vigeo' ),
                    'custom' => esc_html__( 'Custom HTML/Content', 'vigeo' ),
                ],
            ]
        );

        // Shortcode Field
        $this->add_control(
            'right_column_shortcode',
            [
                'label' => esc_html__( 'Shortcode / Form', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '[contact-form-7 id="123" title="Contact Form"]',
                'placeholder' => esc_html__( 'Enter shortcode or form code', 'vigeo' ),
                'label_block' => true,
                'rows' => 4,
                'description' => esc_html__( 'Enter shortcode for forms, contact forms, or any other shortcode.', 'vigeo' ),
                'condition' => [
                    'right_column_type' => ['shortcode', 'form'],
                ],
            ]
        );

        // Custom Content
        $this->add_control(
            'right_column_custom_content',
            [
                'label' => esc_html__( 'Custom Content', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<div class="custom-content"><h3>Custom Content</h3><p>Add any HTML content here.</p></div>',
                'placeholder' => esc_html__( 'Enter custom content', 'vigeo' ),
                'description' => esc_html__( 'Add custom HTML, text, or any content here.', 'vigeo' ),
                'condition' => [
                    'right_column_type' => 'custom',
                ],
            ]
        );

        $this->end_controls_section();

        // Background Section
        $this->start_controls_section(
            'background_section',
            [
                'label' => esc_html__( 'Background', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Background Image
        $this->add_control(
            'banner_background_img',
            [
                'label' => esc_html__( 'Background Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => esc_html__( 'Upload a background image for the banner.', 'vigeo' ),
            ]
        );

        // Overlay Color
        $this->add_control(
            'overlay_color',
            [
                'label' => esc_html__( 'Overlay Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
              
                'description' => esc_html__( 'Add an overlay color on top of the background image.', 'vigeo' ),
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-overlay' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'overlay_opacity',
            [
                'label' => esc_html__( 'Overlay Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-overlay' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Banner
        $this->start_controls_section(
            'style_banner_section',
            [
                'label' => esc_html__( 'Banner', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'banner_height',
            [
                'label' => esc_html__( 'Banner Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 900,
                    ],
                    'vh' => [
                        'min' => 20,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 506,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'banner_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'banner_bg_color',
            [
                'label' => esc_html__( 'Background Color (Fallback)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0a0a0a',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'banner_bg_position',
            [
                'label' => esc_html__( 'Background Position', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => [
                    'top left' => esc_html__( 'Top Left', 'vigeo' ),
                    'top center' => esc_html__( 'Top Center', 'vigeo' ),
                    'top right' => esc_html__( 'Top Right', 'vigeo' ),
                    'center left' => esc_html__( 'Center Left', 'vigeo' ),
                    'center center' => esc_html__( 'Center Center', 'vigeo' ),
                    'center right' => esc_html__( 'Center Right', 'vigeo' ),
                    'bottom left' => esc_html__( 'Bottom Left', 'vigeo' ),
                    'bottom center' => esc_html__( 'Bottom Center', 'vigeo' ),
                    'bottom right' => esc_html__( 'Bottom Right', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'background-position: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'banner_bg_size',
            [
                'label' => esc_html__( 'Background Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'auto' => esc_html__( 'Auto', 'vigeo' ),
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'background-size: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'banner_gap',
            [
                'label' => esc_html__( 'Column Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-row' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Subtitle
        $this->start_controls_section(
            'style_subtitle_section',
            [
                'label' => esc_html__( 'Subtitle', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-banner-subtitle',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '600',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 17,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => '%',
                            'size' => 15,
                        ]
                    ]
                ],
            ]
        );

        $this->add_responsive_control(
            'subtitle_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '10',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-banner-title',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '600',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 65,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 69,
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'title_span_color',
            [
                'label' => esc_html__( 'Span Highlight Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '20',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_text_shadow',
            [
                'label' => esc_html__( 'Text Shadow', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '2px 2px 4px rgba(0,0,0,0.3)',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'text-shadow: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Description
        $this->start_controls_section(
            'style_description_section',
            [
                'label' => esc_html__( 'Description', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#cccccc',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-banner-description',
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
                            'size' => 16,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 28,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '30',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_max_width',
            [
                'label' => esc_html__( 'Max Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 90,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Buttons
        $this->start_controls_section(
            'style_buttons_section',
            [
                'label' => esc_html__( 'Buttons', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'button_gap',
            [
                'label' => esc_html__( 'Buttons Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-button-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Button 1 Style
        $this->add_control(
            'button_1_heading',
            [
                'label' => esc_html__( 'Button 1', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_1_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-btn-1',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '500',
                    ],
                ],
            ]
        );

        $this->start_controls_tabs( 'button_1_tabs' );

        $this->start_controls_tab(
            'button_1_normal',
            [
                'label' => esc_html__( 'Normal', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_1_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_1_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_1_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_1_hover',
            [
                'label' => esc_html__( 'Hover', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_1_hover_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_1_hover_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_1_hover_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'button_1_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '12',
                    'right' => '30',
                    'bottom' => '12',
                    'left' => '30',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'button_1_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_1_border_width',
            [
                'label' => esc_html__( 'Border Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 5,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-1' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        // Button 2 Style
        $this->add_control(
            'button_2_heading',
            [
                'label' => esc_html__( 'Button 2', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_2_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-btn-2',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '500',
                    ],
                ],
            ]
        );

        $this->start_controls_tabs( 'button_2_tabs' );

        $this->start_controls_tab(
            'button_2_normal',
            [
                'label' => esc_html__( 'Normal', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_2_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_2_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_2_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_2_hover',
            [
                'label' => esc_html__( 'Hover', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_2_hover_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_2_hover_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_2_hover_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'button_2_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '12',
                    'right' => '30',
                    'bottom' => '12',
                    'left' => '30',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'button_2_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_2_border_width',
            [
                'label' => esc_html__( 'Border Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 5,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-btn-2' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Right Column
        $this->start_controls_section(
            'style_right_column_section',
            [
                'label' => esc_html__( 'Right Column', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'right_column_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-right' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'right_column_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '30',
                    'right' => '30',
                    'bottom' => '30',
                    'left' => '30',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-right' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'right_column_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-right' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'right_column_shadow',
            [
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-right' => 'box-shadow: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Left Column
        $this->start_controls_section(
            'style_left_column_section',
            [
                'label' => esc_html__( 'Left Column', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'left_column_vertical_align',
            [
                'label' => esc_html__( 'Vertical Alignment', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__( 'Top', 'vigeo' ),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'vigeo' ),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__( 'Bottom', 'vigeo' ),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-left' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'left_column_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-left' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $subtitle = $settings['banner_subtitle'] ?? '';
        $title = $settings['banner_title'] ?? 'Create Amazing <span>Websites</span>';
        $description = $settings['banner_description'] ?? '';
        
        // Button 1
        $btn1_text = $settings['button_1_text'] ?? 'Get Started';
        $btn1_url = $settings['button_1_url']['url'] ?? '#';
        $btn1_target = $settings['button_1_url']['is_external'] ? '_blank' : '_self';
        $btn1_nofollow = $settings['button_1_url']['nofollow'] ? 'nofollow' : '';
        $btn1_icon = $settings['button_1_icon']['value'] ?? 'fas fa-arrow-right';
        
        // Button 2
        $btn2_text = $settings['button_2_text'] ?? 'Learn More';
        $btn2_url = $settings['button_2_url']['url'] ?? '#';
        $btn2_target = $settings['button_2_url']['is_external'] ? '_blank' : '_self';
        $btn2_nofollow = $settings['button_2_url']['nofollow'] ? 'nofollow' : '';
        $btn2_icon = $settings['button_2_icon']['value'] ?? '';

        // Background
        $bg_img = $settings['banner_background_img']['url'] ?? '';
        $bg_style = !empty($bg_img) ? 'background-image: url(' . esc_url($bg_img) . ');' : '';

        // Right Column
        $right_column_type = $settings['right_column_type'] ?? 'shortcode';
        $shortcode = $settings['right_column_shortcode'] ?? '';
        $custom_content = $settings['right_column_custom_content'] ?? '';

        ?>
<div class="vigeo-banner-wrapper background-image" style="<?php echo esc_attr($bg_style); ?>">
    <div class="vigeo-banner-overlay"></div>
    <div class="container">
        <div class="vigeo-banner-row">
            <!-- Left Column -->
            <div class="vigeo-banner-left">
                <?php if (!empty($subtitle)) : ?>
                <div class="vigeo-banner-subtitle"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>

                <?php if (!empty($title)) : ?>
                <h1 class="vigeo-banner-title"><?php echo wp_kses_post($title); ?></h1>
                <?php endif; ?>

                <?php if (!empty($description)) : ?>
                <p class="vigeo-banner-description"><?php echo esc_html($description); ?></p>
                <?php endif; ?>

                <div class="vigeo-button-wrapper">
                    <?php if (!empty($btn1_text)) : ?>
                    <a href="<?php echo esc_url($btn1_url); ?>" target="<?php echo esc_attr($btn1_target); ?>"
                        rel="<?php echo esc_attr($btn1_nofollow); ?>" class="vigeo-btn-1">
                        <?php echo esc_html($btn1_text); ?>
                        <?php if (!empty($btn1_icon)) : ?>
                        <i class="<?php echo esc_attr($btn1_icon); ?>"></i>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($btn2_text)) : ?>
                    <a href="<?php echo esc_url($btn2_url); ?>" target="<?php echo esc_attr($btn2_target); ?>"
                        rel="<?php echo esc_attr($btn2_nofollow); ?>" class="vigeo-btn-2">
                        <?php echo esc_html($btn2_text); ?>
                        <?php if (!empty($btn2_icon)) : ?>
                        <i class="<?php echo esc_attr($btn2_icon); ?>"></i>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div class="vigeo-banner-right">
                <?php if ($right_column_type === 'custom') : ?>
                <?php echo wp_kses_post($custom_content); ?>
                <?php else : ?>
                <?php echo do_shortcode($shortcode); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.vigeo-banner-wrapper {
    position: relative;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    min-height: 506px;
    width: 100%;
}


.vigeo-banner-wrapper .container {}

.vigeo-banner-row {
    display: flex;
    align-items: start;
    gap: 50px;
    flex-wrap: wrap;

}

.vigeo-banner-right .frm-fluent-form .vs-btn.style7 {
    padding: 15px 34px;
    text-transform: capitalize;
    font-family: Poppins;
    font-weight: 500;
    font-style: Medium;
    font-size: 16px;
    leading-trim: NONE;
    line-height: 100%;
    letter-spacing: 0%;
    text-align: center;
    text-transform: capitalize;
    width: 100%;
    border-radius: 5px;
    background: #9F92BF;
}

.vigeo-banner-left {
    flex: 1;
    min-width: 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    z-index: 2;
}

.vigeo-banner-right {
    flex: 1;
    min-width: 300px;
    background-color: rgba(255, 255, 255, 0.1);
    padding: 30px;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    z-index: 2;
    position: relative;
}

.vigeo-banner-right .fluentform::before {
    content: 'Connect with Us';
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 40px;
    text-align: center;
    line-height: 80px;
    letter-spacing: 0%;
    text-align: center;
    text-transform: capitalize;
    width: 100%;
    display: block;
}

.vigeo-banner-subtitle {}

.vigeo-banner-title {}

.vigeo-banner-title span {}

.vigeo-banner-description {}

.vigeo-button-wrapper {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.vigeo-btn-1,
.vigeo-btn-2 {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 30px;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    border-radius: 5px;
    cursor: pointer;
}

.vigeo-btn-1 {}

.vigeo-btn-1:hover {}

.vigeo-btn-2 {}

.vigeo-btn-2:hover {}

@media (max-width: 768px) {
    .vigeo-banner-row {
        flex-direction: column;
        gap: 30px;
    }

    .vigeo-banner-left,
    .vigeo-banner-right {
        flex: 0 0 100%;
        min-width: unset;
        width: 100%;
    }

    .vigeo-banner-title {
        font-size: 32px;
    }

    .vigeo-banner-description {
        max-width: 100%;
        font-size: 16px;
    }

    .vigeo-banner-wrapper {
        min-height: 400px;
    }

    .vigeo-button-wrapper {
        flex-direction: column;
        width: 100%;
    }

    .vigeo-btn-1,
    .vigeo-btn-2 {
        justify-content: center;
        width: 100%;
    }
}
</style>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<# var subtitle=settings.banner_subtitle || '' ; var title=settings.banner_title
    || 'Create Amazing <span>Websites</span>' ; var description=settings.banner_description || '' ; var
    btn1_text=settings.button_1_text || 'Get Started' ; var btn1_url=settings.button_1_url.url || '#' ; var
    btn1_icon=settings.button_1_icon.value || 'fas fa-arrow-right' ; var btn2_text=settings.button_2_text
    || 'Learn More' ; var btn2_url=settings.button_2_url.url || '#' ; var btn2_icon=settings.button_2_icon.value || '' ;
    var bg_img=settings.banner_background_img.url || '' ; var bg_style=bg_img ? 'background-image: url(' + bg_img + ');'
    : '' ; var right_type=settings.right_column_type || 'shortcode' ; var shortcode=settings.right_column_shortcode
    || '' ; var custom_content=settings.right_column_custom_content || '' ; #>

    <div class="vigeo-banner-wrapper background-image" style="{{ bg_style }}">
        <div class="vigeo-banner-overlay"></div>
        <div class="container">
            <div class="vigeo-banner-row">
                <div class="vigeo-banner-left">
                    <# if (subtitle) { #>
                        <div class="vigeo-banner-subtitle">{{{ subtitle }}}</div>
                        <# } #>

                            <# if (title) { #>
                                <h1 class="vigeo-banner-title">{{{ title }}}</h1>
                                <# } #>

                                    <# if (description) { #>
                                        <p class="vigeo-banner-description">{{{ description }}}</p>
                                        <# } #>

                                            <div class="vigeo-button-wrapper">
                                                <# if (btn1_text) { #>
                                                    <a href="{{ btn1_url }}" class="vigeo-btn-1">
                                                        {{{ btn1_text }}}
                                                        <# if (btn1_icon) { #>
                                                            <i class="{{ btn1_icon }}"></i>
                                                            <# } #>
                                                    </a>
                                                    <# } #>

                                                        <# if (btn2_text) { #>
                                                            <a href="{{ btn2_url }}" class="vigeo-btn-2">
                                                                {{{ btn2_text }}}
                                                                <# if (btn2_icon) { #>
                                                                    <i class="{{ btn2_icon }}"></i>
                                                                    <# } #>
                                                            </a>
                                                            <# } #>
                                            </div>
                </div>

                <div class="vigeo-banner-right">
                    <# if (right_type==='custom' ) { #>
                        {{{ custom_content }}}
                        <# } else { #>
                            {{{ shortcode }}}
                            <# } #>
                </div>
            </div>
        </div>
    </div>

    <style>
    .vigeo-banner-wrapper {
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        min-height: 506px;
        width: 100%;
    }


    .vigeo-banner-wrapper .container {}

    .vigeo-banner-row {
        display: flex;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .vigeo-banner-left {
        flex: 1;
        min-width: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        z-index: 2;
    }

    .vigeo-banner-right {
        flex: 1;
        min-width: 300px;
        background-color: rgba(255, 255, 255, 0.1);
        padding: 30px;
        border-radius: 10px;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 2;
    }

    .vigeo-banner-subtitle {}

    .vigeo-banner-title {}

    .vigeo-banner-title span {}

    .vigeo-banner-description {}

    .vigeo-button-wrapper {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .vigeo-btn-1,
    .vigeo-btn-2 {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 30px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        border-radius: 5px;
        cursor: pointer;
    }

    .vigeo-btn-1 {}

    .vigeo-btn-1:hover {}

    .vigeo-btn-2 {}

    .vigeo-btn-2:hover {}

    @media (max-width: 768px) {
        .vigeo-banner-row {
            flex-direction: column;
            gap: 30px;
        }

        .vigeo-banner-left,
        .vigeo-banner-right {
            flex: 0 0 100%;
            min-width: unset;
            width: 100%;
        }

        .vigeo-banner-title {
            font-size: 32px;
        }

        .vigeo-banner-description {
            max-width: 100%;
            font-size: 16px;
        }

        .vigeo-banner-wrapper {
            min-height: 400px;
        }

        .vigeo-button-wrapper {
            flex-direction: column;
            width: 100%;
        }

        .vigeo-btn-1,
        .vigeo-btn-2 {
            justify-content: center;
            width: 100%;
        }
    }
    </style>
    <?php
    }
}
?>

    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">

        <div class="awba-application-tabs">
            // for each tab_label
            <button class="awba-tab" data-target="#cultivation-methods-widget">

                စိုက်ပျိုးနည်း အပြည့်အစုံ </button>

            <button class="awba-tab active" data-target="#fertilizer-application-widget">

                မြေသြဇာ အသုံးပြုရန်အတွက် </button>

            <button class="awba-tab" data-target="#herbicide-application-widget">

                ပေါင်းသတ်ဆေး အသုံးပြုရန်အတွက် </button>

            <button class="awba-tab" data-target="#fungicide-application-widget">

                မှိုသတ်ဆေး အသုံးပြုရန်အတွက် </button>

            <button class="awba-tab" data-target="#insecticide-application-widget">

                ပိုးသတ်ဆေး အသုံးပြုရန်အတွက် </button>

            <button class="awba-tab" data-target="#foliar-spray-application-widget">

                ရွက်ဖြန်းအားဆေး အသုံးပြုရန်အတွက် </button>

        </div>

    </div>



    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">

        <div class="awba-application-tabs-content">

            <div id="cultivation-methods-widget" class="awba-tab-content">

                <h3 class="awba-widget-title">စိုက်ပျိုးနည်း အပြည့်အစုံ</h3>

                <div
                    class="so-widget-cultivation-methods-widget so-widget-cultivation-methods-widget-default-d75171398898">
                    <div class="cultivation-content">

                        description

                    </div>

                </div>
            </div>

            <div id="fertilizer-application-widget" class="awba-tab-content active">

                <h3 class="awba-widget-title">title</h3>

                description




                <div class="application-items">

                    //application items loop

                    <div class="application-item">

                        <div class="row">

                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                <div class="item-image img-thumbnail">

                                    <img width="500" height="400"
                                        src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Peanuts-500x400.jpg"
                                        class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb" alt="">
                                </div>

                            </div>

                            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                <h3 class="item-title">မြေခံ</h3>



                                <div class="item-description">

                                    <p>တစ်ဧကလျှင် ရွှေကောမက် ပဲမျိုးစုံ (၂၅-၅၀) ကီလို နှင့် ကောမက် ဂျပ်ဆမ်
                                        (၂၅-၅၀) ကီလို အသုံးပြုပါ။</p>

                                    <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                            href="https://myanmaawba.com/shwe-comet/">ရွှေကောမက်
                                            ပဲမျိုးစုံ</a>&nbsp;,&nbsp;<a
                                            href="https://myanmaawba.com/comet-gypsum/">ကောမက် ဂျစ်ပ်ဆမ်</a></p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="application-item">

                        <div class="row">

                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                <div class="item-image img-thumbnail">

                                    <img width="500" height="400"
                                        src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Peanuts-500x400.jpg"
                                        class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb" alt="">
                                </div>

                            </div>

                            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                <h3 class="item-title">စိုက်ပြီး ၂၅-၃၀ ရက်သား (ဘောင်လုံးချိန်)</h3>



                                <div class="item-description">

                                    <p>တစ်ဧကလျှင် ကောမက်ထွက်တိုးဂျီ-၄၅ (၂၅) ကီလို အသုံးပြုပါ။</p>

                                    <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                            href="https://myanmaawba.com/comet-htwettoe-45/">ကောမက်ထွက်တိုးဂျီ</a>
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>



                </div>



            </div>

            <div id="herbicide-application-widget" class="awba-tab-content">

                <h3 class="awba-widget-title">ပေါင်းသတ်ဆေး အသုံးပြုရန်အတွက် </h3>

                <div
                    class="so-widget-herbicide-application-widget so-widget-herbicide-application-widget-default-d75171398898">
                    <div class="application-widget kadence-widget">

                        <div class="row">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                            </div>







                        </div>



                        <div class="application-items">



                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/မုံညှင်း-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ပေါင်းမျိူးစုံ/မုန်ညင်း</h3>



                                        <div class="item-description">

                                            <p>မြေပဲမစိုက်မီ နှင့် စိုက်ပြီး ၁၅ ရက်သားအတွင်း မြေတွင်းအစိုဓာက်ကောင်းချိန်
                                                ဖျန်းရ သော ဟက်ကာ ပေါင်းသတ်ဆေးရှိပါသည်။ ဆေးဖျန်းပုံးတစ်ပုံးလျှင် ၈၀ – ၁၀၀
                                                စီစီနှုန်းဖြင့် ၅-၆ ပုံးဖျန်းပါ။<br>

                                                နောက်သီးနှံ နှမ်းစိုက်မည်ဆိုလျှင် မက်တယ်ပေါင်းသတ်ဆေးကို ဆေးတစ်ပုံးလျှင်
                                                ၁၀၀ – ၁၅၀ စီစီ ဖြင့် မြေပဲစိုက်ပြီးပြီးခြင်း အစိုဓာက်ကောင်းချိန်
                                                မြေပြင်ကိုဖျန်းပါ။ပေါင်းအုပ်ဆေးဖြစ်ပါသည်။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/hacker-10-sl/">ဟက်ကာ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ရွက်ပြန့်-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ရွက်ပြန့်နှင့် မြက်ပေါင်း အုပ်ဆေး</h3>



                                        <div class="item-description">

                                            <p>မြေပဲစိုက်ပြီးပြီးခြင်း ပင်စီ ကို ၂၀၀ – ၃၀၀ စီစီ ဖြင့် ၅ ပုံးဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/pency/">ပင်စီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/မြက်ပေါင်း-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">မြက်ပေါင်း</h3>



                                        <div class="item-description">

                                            <p>မြေပဲပေါက်ပြီး ၁၀-၄၅ ရက်အတွင်း ဆေးဖျန်းပုံးတစ်ပုံးလျှင် ဖော်ကျွန်း ၃၀
                                                စီစီနှုန်းဖြင့် ၅-၆ ပုံးဖျန်းပါ။ အခြားပေါင်းများရှိလျှင် ဟက်ကာ နှင့်
                                                ရောစပ်ပက်ဖျန်းနိုင်သည်။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/fortune/">ဖော်ကျွန်း</a>&nbsp;,<a
                                                    href="https://myanmaawba.com/hacker-10-sl/">ဟက်ကာ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>



                        </div>



                    </div>

                </div>
            </div>

            <div id="fungicide-application-widget" class="awba-tab-content">

                <h3 class="awba-widget-title">မှိုသတ်ဆေး အသုံးပြုရန်အတွက် </h3>

                <div
                    class="so-widget-fungicide-application-widget so-widget-fungicide-application-widget-default-d75171398898">
                    <div class="application-widget kadence-widget">

                        <div class="row">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                            </div>







                        </div>



                        <div class="application-items">



                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ရွက်ပြောက်-3-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">မြေပဲရွက်ပြောက်ရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ယူနတီ ၂၀ စီစီ နှုန်းဖြင့် နှံစပ်အောင်ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/unity/">ယူနတီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ခါးရိ-rotated-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ခါးရိရောဂါ/ အပင်ခြေမှိုစွဲပုပ်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ရီဗိုက် ၃၀ စီစီ + သမားတော် ၁၀၀ ဂရမ် နှုန်းဖြင့်
                                                နှံ့စပ်အောင်ဖျန်းပါ။ ( သို့မဟုတ် ) နီဗိုစူပါ ဆေးတစ်ပုံးလျှင် ၁၀ ဂရမ်
                                                နှုန်း နှံ့စပ်အောင်ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/revive/">ရီဗိုက်&nbsp;</a>, ,&nbsp;<a
                                                    href="https://myanmaawba.com/thamartaw/">သမားတော်&nbsp;</a>,<a
                                                    href="https://myanmaawba.com/nevo-super-750-wdg/">နီဗိုစူပါ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/သတ်ပုံအနာကွက်-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">သပ်ပုံအနာကွက်ရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဆင်နာဂျီ ၆၀ ဂရမ်နှုန်းဖြင့် နှံ့စပ်အောင်ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/synergy/">ဆင်နာဂျီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/မြစ်ခြောက်ဆွေး-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">မြစ်ခြောက်ဆွေးရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျင် ရီဗိုက် ၃၀စီစီ ကို အပင်ခြေထိ နှံ့စပ်အောင် ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/revive/">ရီဗိုက်&nbsp;</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="263" height="192"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/စွယ်ပုပ်စွယ်ပြတ်.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">စွယ်ပုပ်စွယ်ပြတ်ရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျင် ရီဗိုက် ၃၀စီစီ ကိုအပင်ခြေထိ နှံ့စပ်အောင် ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/revive/">ရီဗိုက်&nbsp;</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/သံချေး-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">သံချေးရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျင် ယူနတီ ၂၀စီစီ ကို နှံ့စပ်အောင် ဖျန်းပေးပါ၊၊</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/unity/">&nbsp;ယူနတီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/သီးတောင့်ပုပ်ရောဂါ-500x400.jpeg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">မြေပဲသီးတောင့်ပုပ်ရောဂါ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျင် ယူနတီ ၂၀စီစီ ကို နှံ့စပ်အောင် ဖျန်းပေးပါ၊၊</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း –&nbsp;<a
                                                    href="https://myanmaawba.com/unity/">&nbsp;ယူနတီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>



                        </div>



                    </div>

                </div>
            </div>

            <div id="insecticide-application-widget" class="awba-tab-content">

                <h3 class="awba-widget-title">ပိုးသတ်ဆေး အသုံးပြုရန်အတွက် </h3>

                <div
                    class="so-widget-insecticide-application-widget so-widget-insecticide-application-widget-default-d75171398898">
                    <div class="application-widget kadence-widget">

                        <div class="row">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                            </div>







                        </div>



                        <div class="application-items">



                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ငမြောင်တောင်-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ငမြောင်တောင်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် အလန်း ၂၀ ဂရမ် ၊ ဇိုင်ကလုံး ၄၀ စီစီ ၊ ငှက်ကြီးတောင် ၂၀
                                                စီစီ ကိုတစ်လှည့်စီ အလှည့်ကျသုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/alarm/">အလန်း</a>,<a
                                                    href="https://myanmaawba.com/xyclone/">ဇိုင်ကလုံး</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/hkt/">ငှက်ကြီးတောင်</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ယင်ဖြူ-2-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ပျ ၊ ယင်ဖြူ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဘက်တား ၂၀ ဂရမ် ၊ ပိုင်ဒီ ၁၀ ဂရမ် နှင့် ဘလိတ် ၂၀ ဂရမ် ကို
                                                တစ်လှည့်စီ အလှည့်ကျသုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/better/">ဘက်တား</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/pydi/">ပိုင်ဒီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ရွက်လိပ်ရွက်ကပ်-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">မြေပဲရွက်ကပ်ပိုး</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် အလန်း ၂၀ ဂရမ် ၊ ဇိုင်ကလုံး ၄၀ စီစီ ၊ ငှက်ကြီးတောင် ၂၀
                                                စီစီ ကိုတစ်လှည့်စီ အလှည့်ကျသုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/alarm/">အလန်း</a>,<a
                                                    href="https://myanmaawba.com/xyclone/">ဇိုင်ကလုံး</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/hkt/">ငှက်ကြီးတောင်</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ဖိုးလမင်းကျိုင်း-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ဖိုးလမင်းကျိုင်း ၊ မြေခွေးပုရစ်၊ ပင်ဖြတ်ပိုး</h3>



                                        <div class="item-description">

                                            <p>တော်ပီဒို ၃ ဂျီအာ အား တစ်ဧက ၄-၅ကီလိုအသုံးပြု၍ စိုက်ကျင်းတစ်လျှောက်
                                                မစိုက်မီ ထည့်သွင်းအသုံးပြုပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/topedo3gr/">တော်ပီဒို ၃ ဂျီအာ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="310" height="163"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/လှေး-1.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">လှေးပိုး</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဘက်တား ၂၀ ဂရမ် ၊ တော်ပီဒို ၄၀ စီစီ ၊ ဘလိတ် ၂၀ ဂရမ်
                                                တစ်လှည့်စီ အလှည့်ကျသုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/better/">ဘက်တား</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/topedo-50sc/">တော်ပီဒို</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/ပိုးစေးနဲ-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ပိုးစေးနဲ</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဆပ်ပြာမှုန့် ၂ ဇွန်း + ဒီမွန် ၁.၈ ၂၀ စီစီ + ပိုင်ဒီ ၁၀
                                                ဂရမ် ရောစပ် အသုံးပြုပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/demon/">ဒီမွန်</a>,<a
                                                    href="https://myanmaawba.com/pydi/">ပိုင်ဒီ</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>



                        </div>



                    </div>

                </div>
            </div>

            <div id="foliar-spray-application-widget" class="awba-tab-content">

                <h3 class="awba-widget-title">ရွက်ဖြန်းအားဆေး အသုံးပြုရန်အတွက် </h3>

                <div
                    class="so-widget-foliar-spray-application-widget so-widget-foliar-spray-application-widget-default-d75171398898">
                    <div class="application-widget kadence-widget">

                        <div class="row">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                            </div>







                        </div>



                        <div class="application-items">



                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/groundnut_stems_flower-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">အပင်ကြီးထွားစေရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် တင်ပို ၂၀ စီစီ + ကောမက်အားကောင်း (မြေပဲ ) ၅၀ ဂရမ် သုံးပါ။
                                            </p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/tempo/">တင်ပို</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/arkaung/">ကောမက်အားကောင်း</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">အသီး၊အပွင့်များစေရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ကောမက်ပီဖိုလန် ၅၀ ဂရမ် နှင့် တင်ပို ၂၀ စီစီ
                                                ရောစပ်အသုံးပြုပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/tempo/">တင်ပို</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/comet-pfolan/">ကောမက်ပီဖိုလန်</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Comet-Cab-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">အသီးအောင်စေရန်အတွက်သုံးစွဲရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ကောမက်ပီဖိုလန် ၅၀ ဂရမ် နှင့် တင်ပို ၂၀ စီစီ
                                                ရောစပ်အသုံးပြုပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/tempo/">တင်ပို</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/comet-pfolan/">ကောမက်ပီဖိုလန်</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Peanuts-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">အသီး၊ အပွင့်၊ အပင်၏ အရည်အသွေးကောင်းစေရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ကယ်ဘိုမဂ်စူပါ ၄၀ စီစီ ၊ ကောမက်အားကောင်း (မြေပဲ) ၅၀ ဂရမ် ၊
                                                ကောမက်ထရေ့စ် ၂၀ ဂရမ် ရောစပ်အသုံးပြုပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/calbomag-super/">ကယ်လ်ဘိုမဂ်စူပါ</a>,<a
                                                    href="https://myanmaawba.com/arkaung/">&nbsp;ကောမက်အားကောင်း&nbsp;</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/trace/">ကောမက်ထရေ့စ်</a>,</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Untitled-design-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">ရေငတ်ဒဏ်နှင့် ရောဂါဒဏ်ခံ နိုင်ရည်ရှိစေရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် တင်ပို ၂၀ စီစီ ၊ ကောမက်အားကောင်း (မြေပဲ) ၅၀ ဂရမ်
                                                ရောစပ်ပက်ဖျန်းပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/tempo/">တင်ပို</a>,&nbsp;<a
                                                    href="https://myanmaawba.com/arkaung/">ကောမက်အားကောင်း</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Untitled-design-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">အပင်ဟုန်ခြင်းကိုကာကွယ်၍ အသီး ကြီးထွားမှုကိုအားပေးစေရန်
                                        </h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဂိုးလ် ၄၀ စီစီ သုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/goal/">ဂိုးလ်</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="application-item">

                                <div class="row">

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                                        <div class="item-image img-thumbnail">

                                            <img width="500" height="400"
                                                src="https://awba.rankupmyanmar.com/wp-content/uploads/2025/09/Untitled-design-1-500x400.jpg"
                                                class="attachment-awba-rectangle-thumb size-awba-rectangle-thumb"
                                                alt="">
                                        </div>

                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">

                                        <h3 class="item-title">သုံးစွဲသောဆေးများကို အာနိသင်ပိုကောင်းစေရန်</h3>



                                        <div class="item-description">

                                            <p>ဆေးတစ်ပုံးလျှင် ဝမ်းဒါး (‌ကော်ရည်) ၁၀ စီစီ သုံးပါ။</p>

                                            <p>အသုံးပြုရမည့်ပစ္စည်း-&nbsp;<a
                                                    href="https://myanmaawba.com/wonder/">ဝမ်းဒါး</a></p>

                                        </div>

                                    </div>

                                </div>

                            </div>



                        </div>



                    </div>

                </div>
            </div>



            <div class="social-crop-share">

                <div class="social-share-wrapper">

                    <h4>Share this crop : </h4>

                    <div class="social-icons"> <a
                            href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fawba.rankupmyanmar.com%2Fcrop%2Fpenuts%2F"
                            target="_blank" class="social-icon facebook" title="Share on Facebook"> <i
                                class="fab fa-facebook-f"></i> </a> <a
                            href="fb-messenger://share/?link=https%3A%2F%2Fawba.rankupmyanmar.com%2Fcrop%2Fpenuts%2F&amp;app_id=YOUR_FB_APP_ID"
                            target="_blank" class="social-icon messenger" title="Share on Messenger"> <i
                                class="fab fa-facebook-messenger"></i> </a> <a
                            href="viber://forward?text=%E1%80%99%E1%80%BC%E1%80%B1%E1%80%95%E1%80%B2%20https%3A%2F%2Fawba.rankupmyanmar.com%2Fcrop%2Fpenuts%2F"
                            target="_blank" class="social-icon viber" title="Share on Viber"> <i
                                class="fab fa-viber"></i> </a> <a
                            href="https://t.me/share/url?url=https%3A%2F%2Fawba.rankupmyanmar.com%2Fcrop%2Fpenuts%2F&amp;text=%E1%80%99%E1%80%BC%E1%80%B1%E1%80%95%E1%80%B2"
                            target="_blank" class="social-icon telegram" title="Share on Telegram">

                            <i class="fab fa-telegram-plane"></i> </a> <a
                            href="https://www.linkedin.com/sharing/share-offsite/?url=https%3A%2F%2Fawba.rankupmyanmar.com%2Fcrop%2Fpenuts%2F"
                            target="_blank" class="social-icon linkedin" title="Share on LinkedIn"> <i
                                class="fab fa-linkedin-in"></i> </a> </div>

                </div>
            </div>

        </div>





    </div>