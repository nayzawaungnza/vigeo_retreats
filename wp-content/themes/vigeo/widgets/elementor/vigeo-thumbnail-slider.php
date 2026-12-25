<?php
/**
 * Vigeo Thumbnail Slider Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
use \Elementor\Utils;

/**
 * Vigeo Thumbnail Slider Widget Class
 */
class Vigeo_Thumbnail_Slider extends Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_thumbnail_slider';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Thumbnail Slider', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-slider-push';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories()
    {
        return ['vigeo'];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
        return ['slider', 'thumbnail', 'gallery', 'slick', 'vigeo', 'image'];
    }

    /**
     * Get script dependencies
     */
    public function get_script_depends()
    {
        return ['jquery', 'slick'];
    }

    /**
     * Get style dependencies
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
                'label' => esc_html__('Slider Content', 'vigeo'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__('Section Title', 'vigeo'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('', 'vigeo'),
                'placeholder' => esc_html__('Enter section title', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Slider Style
        $this->add_control(
            'slider_style',
            [
                'label' => esc_html__('Slider Style', 'vigeo'),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => esc_html__('Style One', 'vigeo'),
                    '2' => esc_html__('Style Two', 'vigeo'),
                ],
            ]
        );

        // Repeater for Slider Images
        $repeater = new Repeater();

        $repeater->add_control(
            'slider_image',
            [
                'label' => esc_html__('Image', 'vigeo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'slider_title',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__('Enter title', 'vigeo'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'slider_description',
            [
                'label' => esc_html__('Description', 'vigeo'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
                'placeholder' => esc_html__('Enter description', 'vigeo'),
                'rows' => 3,
            ]
        );

        $repeater->add_control(
            'slider_link',
            [
                'label' => esc_html__('Link', 'vigeo'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'slider_list',
            [
                'label' => esc_html__('Slider Items', 'vigeo'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'slider_image' => ['url' => Utils::get_placeholder_image_src()],
                        'slider_title' => 'Slide 1',
                        'slider_description' => 'Description for slide 1',
                    ],
                    [
                        'slider_image' => ['url' => Utils::get_placeholder_image_src()],
                        'slider_title' => 'Slide 2',
                        'slider_description' => 'Description for slide 2',
                    ],
                    [
                        'slider_image' => ['url' => Utils::get_placeholder_image_src()],
                        'slider_title' => 'Slide 3',
                        'slider_description' => 'Description for slide 3',
                    ],
                    [
                        'slider_image' => ['url' => Utils::get_placeholder_image_src()],
                        'slider_title' => 'Slide 4',
                        'slider_description' => 'Description for slide 4',
                    ],
                    [
                        'slider_image' => ['url' => Utils::get_placeholder_image_src()],
                        'slider_title' => 'Slide 5',
                        'slider_description' => 'Description for slide 5',
                    ],
                ],
                'title_field' => '{{{ slider_title }}}',
            ]
        );

        $this->end_controls_section();

        // Slider Settings Section
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => esc_html__('Slider Settings', 'vigeo'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slide_to_show',
            [
                'label' => esc_html__('Main Slides to Show', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 6,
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
            'thumbnail_slides',
            [
                'label' => esc_html__('Thumbnail Slides to Show', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 8,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
            ]
        );

        $this->add_control(
            'slider_arrows',
            [
                'label' => esc_html__('Arrows', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'slider_dots',
            [
                'label' => esc_html__('Dots', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'slider_autoplay',
            [
                'label' => esc_html__('Autoplay', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'slider_autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'vigeo'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'slider_autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'slider_infinite',
            [
                'label' => esc_html__('Infinite Loop', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'slider_fade',
            [
                'label' => esc_html__('Fade Effect', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->end_controls_section();

        // Style Section - Section Title
        $this->start_controls_section(
            'style_section_title',
            [
                'label' => esc_html__('Section Title', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'section_title_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slider-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'section_title_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumb-slider-title',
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
                            'size' => 40,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 54,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'section_title_margin',
            [
                'label' => esc_html__('Margin', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slider-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_title_alignment',
            [
                'label' => esc_html__('Alignment', 'vigeo'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'vigeo'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'vigeo'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'vigeo'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slider-title-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Main Slider
        $this->start_controls_section(
            'style_main_slider',
            [
                'label' => esc_html__('Main Slider', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'main_slider_height',
            [
                'label' => esc_html__('Slider Height', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 800,
                    ],
                    'vh' => [
                        'min' => 20,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .vigeo-thumb-slide' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .vigeo-thumb-slide img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'main_slider_border_radius',
            [
                'label' => esc_html__('Border Radius', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '8',
                    'right' => '8',
                    'bottom' => '8',
                    'left' => '8',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .vigeo-thumb-slide' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .vigeo-thumb-slide img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'main_slider_box_shadow',
                'label' => esc_html__('Box Shadow', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumb-main-slider .vigeo-thumb-slide',
            ]
        );

        $this->end_controls_section();

        // Style Section - Thumbnail
        $this->start_controls_section(
            'style_thumbnail',
            [
                'label' => esc_html__('Thumbnail', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'thumbnail_height',
            [
                'label' => esc_html__('Thumbnail Height', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 200,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_border_radius',
            [
                'label' => esc_html__('Border Radius', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '8',
                    'right' => '8',
                    'bottom' => '8',
                    'left' => '8',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_border_color',
            [
                'label' => esc_html__('Border Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_active_border_color',
            [
                'label' => esc_html__('Active Border Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .slick-current .vigeo-thumb-slide' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_border_width',
            [
                'label' => esc_html__('Border Width', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'border-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'border-style: solid;',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_opacity',
            [
                'label' => esc_html__('Opacity (Inactive)', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0.1,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0.9,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .vigeo-thumb-slide' => 'opacity: {{SIZE}};',
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .slick-current .vigeo-thumb-slide' => 'opacity: 1;',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_spacing',
            [
                'label' => esc_html__('Spacing Between Thumbnails', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-nav-slider .slick-slide' => 'padding: 0 {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Content Overlay
        $this->start_controls_section(
            'style_content_overlay',
            [
                'label' => esc_html__('Content Overlay', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'overlay_background',
            [
                'label' => esc_html__('Overlay Background', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.1)',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-content' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'content_alignment',
            [
                'label' => esc_html__('Content Alignment', 'vigeo'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'vigeo'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'vigeo'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'vigeo'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Content Padding', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '30',
                    'right' => '40',
                    'bottom' => '30',
                    'left' => '40',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'style_title',
            [
                'label' => esc_html__('Slide Title', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'slide_title_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'slide_title_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumb-slide-title',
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
                            'size' => 32,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 42,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_title_margin',
            [
                'label' => esc_html__('Margin', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Description
        $this->start_controls_section(
            'style_description',
            [
                'label' => esc_html__('Slide Description', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'slide_description_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'slide_description_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumb-slide-desc',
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
                            'size' => 26,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_description_margin',
            [
                'label' => esc_html__('Margin', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-slide-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Dots
        $this->start_controls_section(
            'style_dots',
            [
                'label' => esc_html__('Dots', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_dots' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'dots_color',
            [
                'label' => esc_html__('Dot Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#D1D5DB',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-dots li button:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dots_active_color',
            [
                'label' => esc_html__('Dot Active Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-dots li.slick-active button:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dots_size',
            [
                'label' => esc_html__('Dot Size', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-dots li button:before' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dots_position_bottom',
            [
                'label' => esc_html__('Position Bottom', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => -40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-dots' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Arrows
        $this->start_controls_section(
            'style_arrows',
            [
                'label' => esc_html__('Arrows', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrows_color',
            [
                'label' => esc_html__('Arrow Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-prev:before' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-next:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrows_hover_color',
            [
                'label' => esc_html__('Arrow Hover Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-prev:hover:before' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-next:hover:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrows_bg_color',
            [
                'label' => esc_html__('Arrow Background Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-prev' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-next' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrows_bg_hover_color',
            [
                'label' => esc_html__('Arrow Background Hover Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-prev:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .vigeo-thumb-main-slider .slick-next:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $slider_style = $settings['slider_style'] ?? '1';
        $slider_items = $settings['slider_list'] ?? [];
        

        if (empty($slider_items)) {
            echo '<div class="vigeo-thumb-slider-empty"><p>' . esc_html__('No slider items found.', 'vigeo') . '</p></div>';
            return;
        }

        // Style One: Standard Thumbnail Slider
        if ($slider_style == '1') {
            $this->render_style_one($settings, $slider_items);
        } 
        // Style Two: Grid with Thumbnails
        else {
            $this->render_style_two($settings, $slider_items);
        }
    }

    /**
     * Render Style One - Standard Thumbnail Slider
     */
    protected function render_style_one($settings, $slider_items)
    {
        $widget_id = $this->get_id();
        
        $section_title = $settings['section_title'] ?? '';
        $slide_to_show = $settings['slide_to_show']['size'] ?? 1;
        $thumbnail_slides = $settings['thumbnail_slides']['size'] ?? 5;
        $slider_arrows = isset($settings['slider_arrows']) && $settings['slider_arrows'] === 'yes';
        $slider_dots = isset($settings['slider_dots']) && $settings['slider_dots'] === 'yes';
        $slider_autoplay = isset($settings['slider_autoplay']) && $settings['slider_autoplay'] === 'yes';
        $slider_autoplay_speed = $settings['slider_autoplay_speed'] ?? 3000;
        $slider_infinite = isset($settings['slider_infinite']) && $settings['slider_infinite'] === 'yes';
        $slider_fade = isset($settings['slider_fade']) && $settings['slider_fade'] === 'yes';

        // Unique ID for this instance
        $main_slider_id = 'vigeo-thumb-main-' . $widget_id;
        $nav_slider_id = 'vigeo-thumb-nav-' . $widget_id;

        ?>
<div class="vigeo-thumb-slider-wrapper style-one" data-widget-id="<?php echo esc_attr($widget_id); ?>">
    <?php if (!empty($section_title)): ?>
    <div class="vigeo-thumb-slider-title-wrap">
        <h2 class="vigeo-thumb-slider-title"><?php echo esc_html($section_title); ?></h2>
    </div>
    <?php endif; ?>

    <div class="vigeo-thumb-slider-container">
        <!-- Main Slider -->
        <div class="vigeo-thumb-main-slider" id="<?php echo esc_attr($main_slider_id); ?>"
            data-slide-to-show="<?php echo esc_attr($slide_to_show); ?>"
            data-arrows="<?php echo $slider_arrows ? 'true' : 'false'; ?>"
            data-dots="<?php echo $slider_dots ? 'true' : 'false'; ?>"
            data-autoplay="<?php echo $slider_autoplay ? 'true' : 'false'; ?>"
            data-autoplay-speed="<?php echo esc_attr($slider_autoplay_speed); ?>"
            data-infinite="<?php echo $slider_infinite ? 'true' : 'false'; ?>"
            data-fade="<?php echo $slider_fade ? 'true' : 'false'; ?>"
            data-nav-id="<?php echo esc_attr($nav_slider_id); ?>">
            <?php foreach ($slider_items as $item): 
                        $image_url = $item['slider_image']['url'] ?? '';
                        $image_title = $item['slider_title'] ?? '';
                        $image_desc = $item['slider_description'] ?? '';
                        $image_link = $item['slider_link']['url'] ?? '';
                        $link_target = $item['slider_link']['is_external'] ? '_blank' : '_self';
                        $link_nofollow = $item['slider_link']['nofollow'] ? 'rel="nofollow"' : '';
                        
                        if (empty($image_url)) {
                            continue;
                        }
                    ?>
            <div class="vigeo-thumb-slide">
                <?php if (!empty($image_link) && $image_link != '#'): ?>
                <a href="<?php echo esc_url($image_link); ?>" target="<?php echo esc_attr($link_target); ?>"
                    <?php echo $link_nofollow; ?>>
                    <img src="<?php echo esc_url($image_url); ?>"
                        alt="<?php echo esc_attr($image_title ?: 'Slide Image'); ?>" loading="lazy" />
                    <?php if (!empty($image_title) || !empty($image_desc)): ?>
                    <div class="vigeo-thumb-slide-content">
                        <?php if (!empty($image_title)): ?>
                        <h3 class="vigeo-thumb-slide-title"><?php echo esc_html($image_title); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($image_desc)): ?>
                        <p class="vigeo-thumb-slide-desc"><?php echo esc_html($image_desc); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </a>
                <?php else: ?>
                <img src="<?php echo esc_url($image_url); ?>"
                    alt="<?php echo esc_attr($image_title ?: 'Slide Image'); ?>" loading="lazy" />
                <?php if (!empty($image_title) || !empty($image_desc)): ?>
                <div class="vigeo-thumb-slide-content">
                    <?php if (!empty($image_title)): ?>
                    <h3 class="vigeo-thumb-slide-title"><?php echo esc_html($image_title); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($image_desc)): ?>
                    <p class="vigeo-thumb-slide-desc"><?php echo esc_html($image_desc); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Thumbnail Navigation -->
        <div class="vigeo-thumb-nav-slider" id="<?php echo esc_attr($nav_slider_id); ?>"
            data-thumbnail-slides="<?php echo esc_attr($thumbnail_slides); ?>"
            data-main-id="<?php echo esc_attr($main_slider_id); ?>">
            <?php foreach ($slider_items as $item): 
                        $image_url = $item['slider_image']['url'] ?? '';
                        $image_title = $item['slider_title'] ?? '';
                        
                        if (empty($image_url)) {
                            continue;
                        }
                    ?>
            <div class="vigeo-thumb-slide">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_title ?: 'Thumbnail'); ?>"
                    loading="lazy" />
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var mainSliderId = '<?php echo esc_js($main_slider_id); ?>';
    var navSliderId = '<?php echo esc_js($nav_slider_id); ?>';

    var mainSlider = $('#' + mainSliderId);
    var navSlider = $('#' + navSliderId);

    if (mainSlider.length && navSlider.length) {
        var slideToShow = parseInt(mainSlider.data('slide-to-show')) || 1;
        var arrows = mainSlider.data('arrows');
        var dots = mainSlider.data('dots');
        var autoplay = mainSlider.data('autoplay');
        var autoplaySpeed = parseInt(mainSlider.data('autoplay-speed')) || 3000;
        var infinite = mainSlider.data('infinite');
        var fade = mainSlider.data('fade');
        var thumbnailSlides = parseInt(navSlider.data('thumbnail-slides')) || 5;

        // Initialize Main Slider
        mainSlider.slick({
            slidesToShow: slideToShow,
            slidesToScroll: 1,
            arrows: arrows,
            dots: dots,
            autoplay: autoplay,
            autoplaySpeed: autoplaySpeed,
            infinite: infinite,
            fade: fade,
            speed: 500,
            pauseOnHover: true,
            asNavFor: navSlider,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: Math.min(slideToShow, 1)
                }
            }, {
                breakpoint: 576,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });

        // Initialize Thumbnail Slider
        navSlider.slick({
            slidesToShow: Math.min(thumbnailSlides, mainSlider.slick('getSlick').slideCount),
            slidesToScroll: 1,
            arrows: false,
            dots: false,
            infinite: infinite,
            speed: 300,
            focusOnSelect: true,
            asNavFor: mainSlider,
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: Math.min(thumbnailSlides, 4)
                }
            }, {
                breakpoint: 768,
                settings: {
                    slidesToShow: Math.min(thumbnailSlides, 3)
                }
            }, {
                breakpoint: 576,
                settings: {
                    slidesToShow: Math.min(thumbnailSlides, 3)
                }
            }]
        });
    }
});
</script>
<?php
    }

    /**
     * Render Style Two - Grid with Thumbnails
     */
    protected function render_style_two($settings, $slider_items)
    {
        $widget_id = $this->get_id();
        $section_title = $settings['section_title'] ?? '';
        $slide_to_show = $settings['slide_to_show']['size'] ?? 1;
        $slider_arrows = isset($settings['slider_arrows']) && $settings['slider_arrows'] === 'yes';
        $slider_dots = isset($settings['slider_dots']) && $settings['slider_dots'] === 'yes';
        $slider_autoplay = isset($settings['slider_autoplay']) && $settings['slider_autoplay'] === 'yes';
        $slider_autoplay_speed = $settings['slider_autoplay_speed'] ?? 3000;
        $slider_infinite = isset($settings['slider_infinite']) && $settings['slider_infinite'] === 'yes';
        $slider_fade = isset($settings['slider_fade']) && $settings['slider_fade'] === 'yes';

        // Unique ID for this instance
        $main_slider_id = 'vigeo-thumb-main-' . $widget_id;

        ?>
<section class="vigeo-thumb-slider-wrapper style-two" data-widget-id="<?php echo esc_attr($widget_id); ?>">
    <div class="container">
        <?php if (!empty($section_title)): ?>
        <div class="vigeo-thumb-slider-title-wrap">
            <h2 class="vigeo-thumb-slider-title"><?php echo esc_html($section_title); ?></h2>
        </div>
        <?php endif; ?>

        <div class="row gx-30">
            <div class="col-lg-8">
                <div class="vigeo-thumb-main-slider" id="<?php echo esc_attr($main_slider_id); ?>"
                    data-slide-to-show="<?php echo esc_attr($slide_to_show); ?>"
                    data-arrows="<?php echo $slider_arrows ? 'true' : 'false'; ?>"
                    data-dots="<?php echo $slider_dots ? 'true' : 'false'; ?>"
                    data-autoplay="<?php echo $slider_autoplay ? 'true' : 'false'; ?>"
                    data-autoplay-speed="<?php echo esc_attr($slider_autoplay_speed); ?>"
                    data-infinite="<?php echo $slider_infinite ? 'true' : 'false'; ?>"
                    data-fade="<?php echo $slider_fade ? 'true' : 'false'; ?>">
                    <?php foreach ($slider_items as $item): 
                                $image_url = $item['slider_image']['url'] ?? '';
                                $image_title = $item['slider_title'] ?? '';
                                $image_desc = $item['slider_description'] ?? '';
                                $image_link = $item['slider_link']['url'] ?? '';
                                $link_target = $item['slider_link']['is_external'] ? '_blank' : '_self';
                                $link_nofollow = $item['slider_link']['nofollow'] ? 'rel="nofollow"' : '';
                                
                                if (empty($image_url)) {
                                    continue;
                                }
                            ?>
                    <div class="vigeo-thumb-slide">
                        <?php if (!empty($image_link) && $image_link != '#'): ?>
                        <a href="<?php echo esc_url($image_link); ?>" target="<?php echo esc_attr($link_target); ?>"
                            <?php echo $link_nofollow; ?>>
                            <img src="<?php echo esc_url($image_url); ?>"
                                alt="<?php echo esc_attr($image_title ?: 'Slide Image'); ?>" loading="lazy" />
                            <?php if (!empty($image_title) || !empty($image_desc)): ?>
                            <div class="vigeo-thumb-slide-content">
                                <?php if (!empty($image_title)): ?>
                                <h3 class="vigeo-thumb-slide-title"><?php echo esc_html($image_title); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($image_desc)): ?>
                                <p class="vigeo-thumb-slide-desc"><?php echo esc_html($image_desc); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </a>
                        <?php else: ?>
                        <img src="<?php echo esc_url($image_url); ?>"
                            alt="<?php echo esc_attr($image_title ?: 'Slide Image'); ?>" loading="lazy" />
                        <?php if (!empty($image_title) || !empty($image_desc)): ?>
                        <div class="vigeo-thumb-slide-content">
                            <?php if (!empty($image_title)): ?>
                            <h3 class="vigeo-thumb-slide-title"><?php echo esc_html($image_title); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($image_desc)): ?>
                            <p class="vigeo-thumb-slide-desc"><?php echo esc_html($image_desc); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="vigeo-thumb-grid">
                    <?php foreach ($slider_items as $index => $item): 
                                $image_url = $item['slider_image']['url'] ?? '';
                                $image_title = $item['slider_title'] ?? '';
                                
                                if (empty($image_url)) {
                                    continue;
                                }
                            ?>
                    <div class="vigeo-thumb-grid-item" data-index="<?php echo esc_attr($index); ?>"
                        data-main-id="<?php echo esc_attr($main_slider_id); ?>">
                        <img src="<?php echo esc_url($image_url); ?>"
                            alt="<?php echo esc_attr($image_title ?: 'Thumbnail'); ?>" loading="lazy" />
                        <?php if (!empty($image_title)): ?>
                        <span class="vigeo-thumb-grid-label"><?php echo esc_html($image_title); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var mainSliderId = '<?php echo esc_js($main_slider_id); ?>';
    var mainSlider = $('#' + mainSliderId);
    var gridItems = $('.vigeo-thumb-grid-item[data-main-id="' + mainSliderId + '"]');

    if (mainSlider.length && gridItems.length) {
        var slideToShow = parseInt(mainSlider.data('slide-to-show')) || 1;
        var arrows = mainSlider.data('arrows');
        var dots = mainSlider.data('dots');
        var autoplay = mainSlider.data('autoplay');
        var autoplaySpeed = parseInt(mainSlider.data('autoplay-speed')) || 3000;
        var infinite = mainSlider.data('infinite');
        var fade = mainSlider.data('fade');

        // Initialize Main Slider
        mainSlider.slick({
            slidesToShow: slideToShow,
            slidesToScroll: 1,
            arrows: arrows,
            dots: dots,
            autoplay: autoplay,
            autoplaySpeed: autoplaySpeed,
            infinite: infinite,
            fade: fade,
            speed: 500,
            pauseOnHover: true,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: Math.min(slideToShow, 1)
                }
            }, {
                breakpoint: 576,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });

        // Grid Item Click - Sync with Main Slider
        gridItems.on('click', function() {
            var index = $(this).data('index');
            mainSlider.slick('slickGoTo', index);
            gridItems.removeClass('active');
            $(this).addClass('active');
        });

        // Sync active state on slider change
        mainSlider.on('afterChange', function(event, slick, currentSlide) {
            gridItems.removeClass('active');
            gridItems.each(function() {
                if ($(this).data('index') === currentSlide) {
                    $(this).addClass('active');
                }
            });
        });

        // Set initial active state
        var currentSlide = mainSlider.slick('slickCurrentSlide');
        gridItems.removeClass('active');
        gridItems.each(function() {
            if ($(this).data('index') === currentSlide) {
                $(this).addClass('active');
            }
        });
    }
});
</script>
<?php
    }
}