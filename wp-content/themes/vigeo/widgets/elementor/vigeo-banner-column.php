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

        // Popup Settings for Button 2
        $this->add_control(
            'button_2_popup_heading',
            [
                'label' => esc_html__( 'Popup Settings', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'button_2_popup_enable',
            [
                'label' => esc_html__( 'Enable Popup', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'description' => esc_html__( 'Enable popup when clicking Button 2.', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_2_popup_content',
            [
                'label' => esc_html__( 'Popup Content', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '[contact-form-7 id="123" title="Contact Form"]',
                'placeholder' => esc_html__( 'Enter popup content (shortcode allowed)', 'vigeo' ),
                'label_block' => true,
                'rows' => 6,
                'description' => esc_html__( 'You can use shortcodes, HTML, or text content here.', 'vigeo' ),
                'condition' => [
                    'button_2_popup_enable' => 'yes',
                ],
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
                'default' => '',
                'placeholder' => esc_html__( '[contact-form-7 id="123" title="Contact Form"]', 'vigeo' ),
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

        // Style Section - Popup
        $this->start_controls_section(
            'style_popup_section',
            [
                'label' => esc_html__( 'Popup', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'button_2_popup_enable' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'popup_overlay_bg',
            [
                'label' => esc_html__( 'Overlay Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0,0,0,0.8)',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-popup-overlay' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'popup_content_bg',
            [
                'label' => esc_html__( 'Popup Background', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-popup-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'popup_width',
            [
                'label' => esc_html__( 'Popup Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 300,
                        'max' => 1200,
                    ],
                    '%' => [
                        'min' => 30,
                        'max' => 95,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 95,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-popup-content' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'popup_padding',
            [
                'label' => esc_html__( 'Popup Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '40',
                    'right' => '40',
                    'bottom' => '40',
                    'left' => '40',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-popup-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'popup_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-popup-content' => 'border-radius: {{SIZE}}{{UNIT}};',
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
        $widget_id = $this->get_id();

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
        $btn2_icon = $settings['button_2_icon']['value'] ?? '';
        
        // Popup Settings
        $popup_enable = isset($settings['button_2_popup_enable']) && $settings['button_2_popup_enable'] === 'yes';
        $popup_content = $settings['button_2_popup_content'] ?? '';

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
                    <a href="#" class="vigeo-btn-2 <?php echo $popup_enable ? 'vigeo-popup-trigger' : ''; ?>"
                        data-popup="<?php echo esc_attr($widget_id); ?>" <?php if (!$popup_enable) : ?>
                        href="<?php echo esc_url($settings['button_2_url']['url'] ?? '#'); ?>"
                        target="<?php echo esc_attr($settings['button_2_url']['is_external'] ? '_blank' : '_self'); ?>"
                        rel="<?php echo esc_attr($settings['button_2_url']['nofollow'] ? 'nofollow' : ''); ?>"
                        <?php endif; ?>>
                        <?php echo esc_html($btn2_text); ?>
                        <?php if (!empty($btn2_icon)) : ?>
                        <i class="<?php echo esc_attr($btn2_icon); ?>"></i>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if( !empty($right_column_type) && !empty($shortcode)) :  ?>
            <!-- Right Column -->
            <div class="vigeo-banner-right">
                <?php if ($right_column_type === 'custom') : ?>
                <?php echo wp_kses_post($custom_content); ?>
                <?php else : ?>
                <?php echo do_shortcode($shortcode); ?>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Popup -->
<?php if ($popup_enable && !empty($popup_content)) : ?>
<div class="vigeo-popup-overlay" id="vigeo-popup-<?php echo esc_attr($widget_id); ?>">
    <div class="vigeo-popup-wrapper">
        <div class="vigeo-popup-content">
            <button class="vigeo-popup-close">&times;</button>
            <div class="vigeo-popup-body">
                <?php echo do_shortcode($popup_content); ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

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
</style>

<script>
(function($) {
    $(document).ready(function() {
        // Popup functionality
        <?php if ($popup_enable && !empty($popup_content)) : ?>
        var popupId = 'vigeo-popup-<?php echo esc_js($widget_id); ?>';
        var popup = $('#' + popupId);
        var triggers = $('.vigeo-popup-trigger[data-popup="<?php echo esc_js($widget_id); ?>"]');

        function openPopup() {
            popup.addClass('active');
            $('body').css('overflow', 'hidden');
        }

        function closePopup() {
            popup.removeClass('active');
            $('body').css('overflow', '');
        }

        triggers.on('click', function(e) {
            e.preventDefault();
            openPopup();
        });

        popup.find('.vigeo-popup-close').on('click', function() {
            closePopup();
        });

        popup.on('click', function(e) {
            if ($(e.target).is(popup)) {
                closePopup();
            }
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && popup.hasClass('active')) {
                closePopup();
            }
        });
        <?php endif; ?>
    });
})(jQuery);
</script>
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
    || 'Learn More' ; var btn2_icon=settings.button_2_icon.value || '' ; var
    popup_enable=settings.button_2_popup_enable==='yes' ; var popup_content=settings.button_2_popup_content || '' ; var
    bg_img=settings.banner_background_img.url || '' ; var bg_style=bg_img ? 'background-image: url(' + bg_img + ');'
    : '' ; var right_type=settings.right_column_type || 'shortcode' ; var shortcode=settings.right_column_shortcode
    || '' ; var custom_content=settings.right_column_custom_content || '' ; var widget_id=view.getID(); #>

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
                                                            <a href="#"
                                                                class="vigeo-btn-2 {{ popup_enable ? 'vigeo-popup-trigger' : '' }}"
                                                                data-popup="{{ widget_id }}">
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

    <# if (popup_enable && popup_content) { #>
        <div class="vigeo-popup-overlay" id="vigeo-popup-{{ widget_id }}">
            <div class="vigeo-popup-wrapper">
                <div class="vigeo-popup-content">
                    <button class="vigeo-popup-close">&times;</button>
                    <div class="vigeo-popup-body">
                        {{{ popup_content }}}
                    </div>
                </div>
            </div>
        </div>
        <# } #>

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

            /* Popup Styles */
            .vigeo-popup-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.8);
                z-index: 9999;
                justify-content: center;
                align-items: center;
            }

            .vigeo-popup-overlay.active {
                display: flex;
            }

            .vigeo-popup-wrapper {
                position: relative;
                max-width: 95%;
                max-height: 90vh;
            }

            .vigeo-popup-content {
                background-color: #ffffff;
                padding: 40px;
                border-radius: 10px;
                max-height: 90vh;
                overflow-y: auto;
                position: relative;
                width: 50%;
            }

            .vigeo-popup-close {
                position: absolute;
                top: 10px;
                right: 15px;
                font-size: 30px;
                background: none;
                border: none;
                cursor: pointer;
                color: #333;
                transition: color 0.3s ease;
                line-height: 1;
                z-index: 1;
            }

            .vigeo-popup-close:hover {
                color: #9F92BF;
            }

            .vigeo-popup-body {
                padding: 10px 0;
            }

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

                .vigeo-popup-content {
                    width: 90% !important;
                    padding: 30px !important;
                }
            }
            </style>

            <script>
            (function($) {
                $(document).ready(function() {
                    <
                    #
                    if (popup_enable && popup_content) {
                        # >
                            var popupId = 'vigeo-popup-{{ widget_id }}';
                        var popup = $('#' + popupId);
                        var triggers = $('.vigeo-popup-trigger[data-popup="{{ widget_id }}"]');

                        function openPopup() {
                            popup.addClass('active');
                            $('body').css('overflow', 'hidden');
                        }

                        function closePopup() {
                            popup.removeClass('active');
                            $('body').css('overflow', '');
                        }

                        triggers.on('click', function(e) {
                            e.preventDefault();
                            openPopup();
                        });

                        popup.find('.vigeo-popup-close').on('click', function() {
                            closePopup();
                        });

                        popup.on('click', function(e) {
                            if ($(e.target).is(popup)) {
                                closePopup();
                            }
                        });

                        $(document).on('keydown', function(e) {
                            if (e.key === 'Escape' && popup.hasClass('active')) {
                                closePopup();
                            }
                        }); <
                        #
                    }
                    # >
                });
            })(jQuery);
            </script>
            <?php
    }
}