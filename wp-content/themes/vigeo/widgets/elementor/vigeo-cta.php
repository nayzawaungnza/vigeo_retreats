<?php
/**
 * Vigeo CTA Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo CTA Widget Class
 */
class Vigeo_CTA_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_cta';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo CTA', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-call-to-action';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return [ 'vigeo' ];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return [ 'cta', 'button', 'call to action', 'vigeo', 'action', 'primary', 'secondary' ];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {

        // Primary Button Section
        $this->start_controls_section(
            'primary_button_section',
            [
                'label' => esc_html__( 'Primary Button', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Primary Button Text
        $this->add_control(
            'primary_button_text',
            [
                'label' => esc_html__( 'Button Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Click Here', 'vigeo' ),
                'placeholder' => esc_html__( 'Enter button label', 'vigeo' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // Primary Button Link
        $this->add_control(
            'primary_button_link',
            [
                'label' => esc_html__( 'Button Link', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // Primary Button Icon
        $this->add_control(
            'primary_button_icon',
            [
                'label' => esc_html__( 'Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'recommended' => [
                    'fa-solid' => [
                        'fa-arrow-right',
                        'fa-chevron-right',
                        'fa-angle-right',
                        'fa-play',
                        'fa-download',
                        'fa-external-link-alt',
                    ],
                ],
                'skin' => 'inline',
                'label_block' => false,
                'default' => [
                    'value' => '',
                    'library' => 'solid',
                ],
            ]
        );

        // Primary Icon Position
        $this->add_control(
            'primary_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'right',
                'options' => [
                    'left' => esc_html__( 'Left', 'vigeo' ),
                    'right' => esc_html__( 'Right', 'vigeo' ),
                ],
                'condition' => [
                    'primary_button_icon[value]!' => '',
                ],
            ]
        );

        // Primary Icon Spacing
        $this->add_control(
            'primary_icon_spacing',
            [
                'label' => esc_html__( 'Icon Spacing', 'vigeo' ),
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
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'primary_button_icon[value]!' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Secondary Button Section
        $this->start_controls_section(
            'secondary_button_section',
            [
                'label' => esc_html__( 'Secondary Button', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Show Secondary Button (Default: false)
        $this->add_control(
            'show_secondary_button',
            [
                'label' => esc_html__( 'Show Secondary Button', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'vigeo' ),
                'label_off' => esc_html__( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => '',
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
                'default' => '',
                'description' => esc_html__( 'Enable popup when clicking Button 2.', 'vigeo' ),
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'button_2_popup_content',
            [
                'label' => esc_html__( 'Popup Content', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '[fluentform id="9"]',
                'placeholder' => esc_html__( 'Enter popup content (shortcode allowed)', 'vigeo' ),
                'label_block' => true,
                'rows' => 6,
                'description' => esc_html__( 'You can use shortcodes, HTML, or text content here.', 'vigeo' ),
                'condition' => [
                    'button_2_popup_enable' => 'yes',
                ],
            ]
        );

        // Secondary Button Text
        $this->add_control(
            'secondary_button_text',
            [
                'label' => esc_html__( 'Button Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Request A Call Back', 'vigeo' ),
                'placeholder' => esc_html__( 'Enter button label', 'vigeo' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        // Secondary Button Link
        $this->add_control(
            'secondary_button_link',
            [
                'label' => esc_html__( 'Button Link', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        // Secondary Button Icon
        $this->add_control(
            'secondary_button_icon',
            [
                'label' => esc_html__( 'Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'recommended' => [
                    'fa-solid' => [
                        'fa-arrow-right',
                        'fa-chevron-right',
                        'fa-angle-right',
                        'fa-play',
                        'fa-download',
                        'fa-external-link-alt',
                    ],
                ],
                'skin' => 'inline',
                'label_block' => false,
                'default' => [
                    'value' => '',
                    'library' => 'solid',
                ],
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        // Secondary Icon Position
        $this->add_control(
            'secondary_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'right',
                'options' => [
                    'left' => esc_html__( 'Left', 'vigeo' ),
                    'right' => esc_html__( 'Right', 'vigeo' ),
                ],
                'condition' => [
                    'secondary_button_icon[value]!' => '',
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        // Secondary Icon Spacing
        $this->add_control(
            'secondary_icon_spacing',
            [
                'label' => esc_html__( 'Icon Spacing', 'vigeo' ),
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
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'secondary_button_icon[value]!' => '',
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Layout Section
        $this->start_controls_section(
            'layout_section',
            [
                'label' => esc_html__( 'Layout', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Button Size Control
        $this->add_control(
            'button_size',
            [
                'label' => esc_html__( 'Button Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => esc_html__( 'Default', 'vigeo' ),
                    'small' => esc_html__( 'Small', 'vigeo' ),
                    'large' => esc_html__( 'Large', 'vigeo' ),
                ],
            ]
        );

        // Button Layout
        $this->add_control(
            'button_layout',
            [
                'label' => esc_html__( 'Button Layout', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'inline',
                'options' => [
                    'inline' => esc_html__( 'Inline', 'vigeo' ),
                    'stacked' => esc_html__( 'Stacked', 'vigeo' ),
                ],
            ]
        );

        // Alignment
        $this->add_control(
            'text_align',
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
                    '{{WRAPPER}} .vigeo-cta-wrapper' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-cta-buttons' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        // Gap between buttons
        $this->add_responsive_control(
            'button_gap',
            [
                'label' => esc_html__( 'Buttons Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-buttons' => 'gap: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Primary Button Style - Text
        $this->start_controls_section(
            'style_primary_text_section',
            [
                'label' => esc_html__( 'Primary Button - Label', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'primary_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'primary_text_color_hover',
            [
                'label' => esc_html__( 'Text Color Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'primary_text_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '500',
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

        $this->end_controls_section();

        // Primary Button Style - Background
        $this->start_controls_section(
            'style_primary_background_section',
            [
                'label' => esc_html__( 'Primary Button - Background', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'primary_background_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(159, 146, 191, 1)',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'primary_background_color_hover',
            [
                'label' => esc_html__( 'Background Color Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(159, 146, 191, 0.8)',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'primary_background_gradient',
                'label' => esc_html__( 'Background', 'vigeo' ),
                'types' => [ 'gradient' ],
                'selector' => '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button',
            ]
        );

        $this->end_controls_section();

        // Primary Button Style - Border & Radius
        $this->start_controls_section(
            'style_primary_border_section',
            [
                'label' => esc_html__( 'Primary Button - Border & Radius', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'primary_border_radius',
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
                    '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'primary_border',
                'label' => esc_html__( 'Border', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-cta-primary .vigeo-cta-button',
            ]
        );

        $this->end_controls_section();

        // Secondary Button Style - Text
        $this->start_controls_section(
            'style_secondary_text_section',
            [
                'label' => esc_html__( 'Secondary Button - Label', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'secondary_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2a153c',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_text_color_hover',
            [
                'label' => esc_html__( 'Text Color Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'secondary_text_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '500',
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

        $this->end_controls_section();

        // Secondary Button Style - Background & Border
        $this->start_controls_section(
            'style_secondary_background_section',
            [
                'label' => esc_html__( 'Secondary Button - Background & Border', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_secondary_button' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'secondary_background_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_background_color_hover',
            [
                'label' => esc_html__( 'Background Color Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2a153c',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2a153c',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_border_color_hover',
            [
                'label' => esc_html__( 'Border Color Hover', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2a153c',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'secondary_border_width',
            [
                'label' => esc_html__( 'Border Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        $this->add_control(
            'secondary_border_radius',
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
                    '{{WRAPPER}} .vigeo-cta-secondary .vigeo-cta-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    'size' => 90,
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
                    'top' => '15',
                    'right' => '30',
                    'bottom' => '20',
                    'left' => '30',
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

        // Common Style Section - Box Shadow
        $this->start_controls_section(
            'style_common_shadow_section',
            [
                'label' => esc_html__( 'Box Shadow (All Buttons)', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'common_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-cta-button',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'common_box_shadow_hover',
                'label' => esc_html__( 'Box Shadow Hover', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-cta-button:hover',
            ]
        );

        $this->end_controls_section();

        // Common Style Section - Padding & Margin
        $this->start_controls_section(
            'style_common_spacing_section',
            [
                'label' => esc_html__( 'Spacing (All Buttons)', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'common_button_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '16',
                    'right' => '35',
                    'bottom' => '16',
                    'left' => '35',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'common_button_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Common Style Section - Width
        $this->start_controls_section(
            'style_common_width_section',
            [
                'label' => esc_html__( 'Width & Sizing (All Buttons)', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'common_button_width',
            [
                'label' => esc_html__( 'Button Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-button' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'common_button_max_width',
            [
                'label' => esc_html__( 'Max Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-cta-button' => 'max-width: {{SIZE}}{{UNIT}};',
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
        ?>
<div class="vigeo-cta-wrapper">
    <div class="vigeo-cta-buttons vigeo-cta-layout-<?php echo esc_attr($settings['button_layout']); ?>">
        <?php
                // Primary Button
                $this->render_button($settings, 'primary', $widget_id);
                
                // Secondary Button (only if enabled)
                if (!empty($settings['show_secondary_button']) && $settings['show_secondary_button'] === 'yes') {
                    $this->render_button($settings, 'secondary', $widget_id);
                }
                ?>
    </div>
</div>
<?php
    }

    /**
     * Render individual button.
     */
    protected function render_button($settings, $type, $widget_id) {
        $prefix = $type . '_';
        $button_text = $settings[$prefix . 'button_text'] ?? '';
        $button_link = $settings[$prefix . 'button_link'] ?? [];
        $icon = $settings[$prefix . 'button_icon'] ?? '';
        $icon_position = $settings[$prefix . 'icon_position'] ?? 'right';
        $button_size = $settings['button_size'] ?? 'default';
        
        // Popup Settings
        $popup_enable = isset($settings['button_2_popup_enable']) && $settings['button_2_popup_enable'] === 'yes';
        $popup_content = $settings['button_2_popup_content'] ?? '';

        if (empty($button_text)) {
            return;
        }
        
        // Link attributes
        $this->add_link_attributes($type . '_button_link', $button_link);
        
        // Size class
        $size_class = 'vigeo-cta-size-' . $button_size;
        
        // Button type class
        $type_class = 'vigeo-cta-' . $type;
        
        // Icon HTML
        $icon_html = '';
        if (!empty($icon['value'])) {
            $icon_html = '<span class="vigeo-cta-icon vigeo-cta-icon-' . esc_attr($icon_position) . '">' . \Elementor\Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']) . '</span>';
        }
        
        // Additional class for secondary button
        $extra_class = ($type === 'secondary') ? ' vs-btn ' : '';
        
        // Popup attribute
        // Popup attribute and class
        $popup_attr = '';
        $popup_class = '';
        if ($popup_enable && $type === 'secondary') {
            $popup_class = ' vigeo-popup-trigger';
            $popup_attr = ' data-popup="' . esc_attr($widget_id) . '"';
        }
?>
<div class="<?php echo esc_attr($type_class); ?>">
    <a <?php echo $this->get_render_attribute_string($type . '_button_link'); ?>
        class="vigeo-cta-button <?php echo esc_attr($size_class . $extra_class . $popup_class); ?> vs-btn"
        <?php echo $popup_attr; ?>>
        <?php if ('left' === $icon_position && !empty($icon['value'])) : ?>
        <?php echo $icon_html; ?>
        <?php endif; ?>

        <span class="vigeo-cta-text"><?php echo wp_kses_post($button_text); ?></span>

        <?php if ('right' === $icon_position && !empty($icon['value'])) : ?>
        <?php echo $icon_html; ?>
        <?php endif; ?>
    </a>
</div>
<?php
        // Popup HTML
        if ($popup_enable && $type === 'secondary' && !empty($popup_content)) :
        ?>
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
        endif;
    }
}