<?php
/**
 * Vigeo Download Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Download Widget Class
 */
class Vigeo_Download_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_download';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Download', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-download-button';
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
        return [ 'download', 'button', 'file', 'secure', 'vigeo' ];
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

        // Button Label
        $this->add_control(
            'button_label',
            [
                'label' => esc_html__( 'Button Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Download Now', 'vigeo' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // File URL
        $this->add_control(
            'file_url',
            [
                'label' => esc_html__( 'File URL', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-domain.com/file.pdf', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'Enter the URL of the file to download.', 'vigeo' ),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // File Name
        $this->add_control(
            'file_name',
            [
                'label' => esc_html__( 'Download File Name', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__( 'my-file.pdf', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'Optional: Specify the name of the downloaded file.', 'vigeo' ),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // Button Icon
        $this->add_control(
            'button_icon',
            [
                'label' => esc_html__( 'Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-download',
                    'library' => 'fa-solid',
                ],
                'label_block' => true,
            ]
        );

        // Icon Position
        $this->add_control(
            'icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'left',
                'options' => [
                    'left' => esc_html__( 'Left', 'vigeo' ),
                    'right' => esc_html__( 'Right', 'vigeo' ),
                ],
            ]
        );

        // Button Alignment
        $this->add_control(
            'button_alignment',
            [
                'label' => esc_html__( 'Alignment', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'start' => [
                        'title' => esc_html__( 'start', 'vigeo' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'vigeo' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'end' => [
                        'title' => esc_html__( 'end', 'vigeo' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-download-wrapper' => 'align-item: {{VALUE}};',
                ],
            ]
        );

        // Secure Download
        $this->add_control(
            'secure_download',
            [
                'label' => esc_html__( 'Secure Download', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'yes',
                'description' => esc_html__( 'Enable to add security token to download link (requires server-side support).', 'vigeo' ),
            ]
        );

        // Download Count
        $this->add_control(
            'show_download_count',
            [
                'label' => esc_html__( 'Show Download Count', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'no',
            ]
        );

        // Download Count Text
        $this->add_control(
            'download_count_text',
            [
                'label' => esc_html__( 'Download Count Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Downloads', 'vigeo' ),
                'condition' => [
                    'show_download_count' => 'yes',
                ],
            ]
        );

        // Button Description
        $this->add_control(
            'button_description',
            [
                'label' => esc_html__( 'Description', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 3,
                'placeholder' => esc_html__( 'Add a short description below the button', 'vigeo' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // Open in New Tab
        $this->add_control(
            'open_new_tab',
            [
                'label' => esc_html__( 'Open in New Tab', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'vigeo' ),
                'label_off' => esc_html__( 'No', 'vigeo' ),
                'default' => 'no',
            ]
        );

        $this->end_controls_section();

        // Style Section - Button
        $this->start_controls_section(
            'style_button_section',
            [
                'label' => esc_html__( 'Button', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Button Width
        $this->add_responsive_control(
            'button_width',
            [
                'label' => esc_html__( 'Width', 'vigeo' ),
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
                    '{{WRAPPER}} .vigeo-default-btn' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Button Typography
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-default-btn',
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

        // Button Padding
        $this->add_control(
            'button_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em' ],
                'default' => [
                    'top' => '15',
                    'right' => '34',
                    'bottom' => '15',
                    'left' => '34',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Button Border Radius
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
                    '{{WRAPPER}} .vigeo-default-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Button Gap
        $this->add_control(
            'button_gap',
            [
                'label' => esc_html__( 'Icon Gap', 'vigeo' ),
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
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn .btn-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-default-btn .btn-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Button Icon Size
        $this->add_control(
            'button_icon_size',
            [
                'label' => esc_html__( 'Icon Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 12,
                        'max' => 40,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-default-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs(
            'button_style_tabs'
        );

        // Normal State
        $this->start_controls_tab(
            'button_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .vigeo-default-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-default-btn',
            ]
        );

        $this->end_controls_tab();

        // Hover State
        $this->start_controls_tab(
            'button_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'vigeo' ),
            ]
        );

        $this->add_control(
            'button_text_hover_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_hover_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_border_hover_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_hover_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-default-btn:hover',
            ]
        );

        $this->add_control(
            'button_hover_animation',
            [
                'label' => esc_html__( 'Hover Animation', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => esc_html__( 'None', 'vigeo' ),
                    'pulse' => esc_html__( 'Pulse', 'vigeo' ),
                    'bounce' => esc_html__( 'Bounce', 'vigeo' ),
                    'shake' => esc_html__( 'Shake', 'vigeo' ),
                    'grow' => esc_html__( 'Grow', 'vigeo' ),
                    'shrink' => esc_html__( 'Shrink', 'vigeo' ),
                    'float' => esc_html__( 'Float', 'vigeo' ),
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'button_border_style',
            [
                'label' => esc_html__( 'Border Style', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'none' => esc_html__( 'None', 'vigeo' ),
                    'solid' => esc_html__( 'Solid', 'vigeo' ),
                    'dashed' => esc_html__( 'Dashed', 'vigeo' ),
                    'dotted' => esc_html__( 'Dotted', 'vigeo' ),
                    'double' => esc_html__( 'Double', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn' => 'border-style: {{VALUE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'button_border_width',
            [
                'label' => esc_html__( 'Border Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px' ],
                'default' => [
                    'top' => '2',
                    'right' => '2',
                    'bottom' => '2',
                    'left' => '2',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-default-btn' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'condition' => [
                    'button_description!' => '',
                ],
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#666666',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-download-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-download-description',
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
                            'size' => 14,
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'description_margin_top',
            [
                'label' => esc_html__( 'Margin Top', 'vigeo' ),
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
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-download-description' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Download Count
        $this->start_controls_section(
            'style_download_count_section',
            [
                'label' => esc_html__( 'Download Count', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_download_count' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'download_count_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#999999',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-download-count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'download_count_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-download-count',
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
                            'size' => 12,
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'download_count_margin_top',
            [
                'label' => esc_html__( 'Margin Top', 'vigeo' ),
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
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-download-count' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Generate secure download token
     */
    protected function generate_secure_token($file_url) {
        $secret_key = defined('SECURE_DOWNLOAD_KEY') ? SECURE_DOWNLOAD_KEY : AUTH_KEY;
        $token = hash_hmac('sha256', $file_url . time(), $secret_key);
        return $token;
    }

    /**
     * Get download count
     */
    protected function get_download_count($file_url) {
        $downloads = get_option('vigeo_download_counts', []);
        $file_hash = md5($file_url);
        return isset($downloads[$file_hash]) ? intval($downloads[$file_hash]) : 0;
    }

    /**
     * Increment download count
     */
    protected function increment_download_count($file_url) {
        $downloads = get_option('vigeo_download_counts', []);
        $file_hash = md5($file_url);
        
        if (!isset($downloads[$file_hash])) {
            $downloads[$file_hash] = 0;
        }
        
        $downloads[$file_hash]++;
        update_option('vigeo_download_counts', $downloads);
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $button_label = $settings['button_label'] ?? esc_html__('Download Now', 'vigeo');
        $file_url = $settings['file_url']['url'] ?? '';
        $file_name = $settings['file_name'] ?? '';
        $icon_position = $settings['icon_position'] ?? 'left';
        $secure_download = $settings['secure_download'] ?? 'yes';
        $open_new_tab = $settings['open_new_tab'] ?? 'no';
        $button_description = $settings['button_description'] ?? '';
        $show_download_count = $settings['show_download_count'] ?? 'no';
        $download_count_text = $settings['download_count_text'] ?? esc_html__('Downloads', 'vigeo');
        $button_icon = $settings['button_icon'] ?? ['value' => 'fas fa-download'];
        $hover_animation = $settings['button_hover_animation'] ?? 'none';

        // Generate secure download URL
        $download_url = $file_url;
        if (!empty($file_url) && $secure_download === 'yes') {
            $token = $this->generate_secure_token($file_url);
            $download_url = add_query_arg([
                'vigeo_download' => 'true',
                'file' => urlencode($file_url),
                'token' => $token,
            ], home_url('/'));
        }

        // Get download count
        $download_count = 0;
        if ($show_download_count === 'yes' && !empty($file_url)) {
            $download_count = $this->get_download_count($file_url);
        }

        // Target attribute
        $target = $open_new_tab === 'yes' ? '_blank' : '_self';

        // Animation class
        $animation_class = '';
        if ($hover_animation !== 'none') {
            $animation_class = ' elementor-animation-' . $hover_animation;
        }

        ?>
<div class="vigeo-download-wrapper">
    <?php if (!empty($file_url)) : ?>
    <a href="<?php echo esc_url($download_url); ?>"
        class="vigeo-default-btn vs-btn <?php echo esc_attr($animation_class); ?>"
        target="<?php echo esc_attr($target); ?>" download="<?php echo esc_attr($file_name); ?>"
        data-file="<?php echo esc_url($file_url); ?>" data-secure="<?php echo esc_attr($secure_download); ?>">

        <?php if ($icon_position === 'left' && !empty($button_icon['value'])) : ?>
        <span class="btn-icon-left">
            <?php \Elementor\Icons_Manager::render_icon($button_icon, ['aria-hidden' => 'true']); ?>
        </span>
        <?php endif; ?>

        <span class="btn-label"><?php echo esc_html($button_label); ?></span>

        <?php if ($icon_position === 'right' && !empty($button_icon['value'])) : ?>
        <span class="btn-icon-right">
            <?php \Elementor\Icons_Manager::render_icon($button_icon, ['aria-hidden' => 'true']); ?>
        </span>
        <?php endif; ?>
    </a>

    <?php if (!empty($button_description)) : ?>
    <div class="vigeo-download-description">
        <?php echo wp_kses_post($button_description); ?>
    </div>
    <?php endif; ?>

    <?php if ($show_download_count === 'yes') : ?>
    <div class="vigeo-download-count">
        <span class="count-number"><?php echo esc_html($download_count); ?></span>
        <span class="count-label"><?php echo esc_html($download_count_text); ?></span>
    </div>
    <?php endif; ?>

    <?php else : ?>
    <p class="vigeo-download-error">
        <?php echo esc_html__('Please add a file URL in the widget settings.', 'vigeo'); ?>
    </p>
    <?php endif; ?>
</div>

<style>
/* Download Wrapper */
.vigeo-download-wrapper {
    display: flex;
    flex-direction: column;
    align-items: start;
    width: 100%;
}

/* Download Button - Style 7 */
.vigeo-default-btn.vs-btn.style7 {}

.vigeo-default-btn.vs-btn.style7 .btn-label {
    position: relative;
    z-index: 1;
}

.vigeo-default-btn.vs-btn.style7 .btn-icon-left,
.vigeo-default-btn.vs-btn.style7 .btn-icon-right {
    display: inline-flex;
    align-items: center;
    position: relative;
    z-index: 1;
}

.vigeo-default-btn.vs-btn.style7 i,
.vigeo-default-btn.vs-btn.style7 svg {
    font-size: 18px;
    transition: all 0.3s ease;
}


/* Hover Animation - Pulse */
.vigeo-default-btn.vs-btn.style7.elementor-animation-pulse:hover {
    animation: pulse 1s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.05);
    }

    100% {
        transform: scale(1);
    }
}

/* Hover Animation - Bounce */
.vigeo-default-btn.vs-btn.style7.elementor-animation-bounce:hover {
    animation: bounce 1s;
}

@keyframes bounce {

    0%,
    20%,
    50%,
    80%,
    100% {
        transform: translateY(0);
    }

    40% {
        transform: translateY(-10px);
    }

    60% {
        transform: translateY(-5px);
    }
}

/* Hover Animation - Shake */
.vigeo-default-btn.vs-btn.style7.elementor-animation-shake:hover {
    animation: shake 0.5s;
}

@keyframes shake {

    0%,
    100% {
        transform: translateX(0);
    }

    25% {
        transform: translateX(-5px);
    }

    75% {
        transform: translateX(5px);
    }
}

/* Hover Animation - Grow */
.vigeo-default-btn.vs-btn.style7.elementor-animation-grow:hover {
    transform: scale(1.1);
}

/* Hover Animation - Shrink */
.vigeo-default-btn.vs-btn.style7.elementor-animation-shrink:hover {
    transform: scale(0.9);
}

/* Hover Animation - Float */
.vigeo-default-btn.vs-btn.style7.elementor-animation-float:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 123, 255, 0.4);
}

/* Loading State */
.vigeo-default-btn.vs-btn.style7.loading {
    pointer-events: none;
    opacity: 0.7;
}

.vigeo-default-btn.vs-btn.style7.loading .btn-label:after {
    content: '...';
    animation: dots 1s infinite;
}

@keyframes dots {
    0% {
        content: '';
    }

    33% {
        content: '.';
    }

    66% {
        content: '..';
    }

    100% {
        content: '...';
    }
}

/* Description */
.vigeo-download-description {
    color: #666666;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 14px;
    margin-top: 10px;
    text-align: center;
}

/* Download Count */
.vigeo-download-count {
    color: #999999;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 12px;
    margin-top: 5px;
    text-align: center;
}

.vigeo-download-count .count-number {
    font-weight: 600;
    color: #666666;
    margin-right: 3px;
}

/* Error Message */
.vigeo-download-error {
    color: #dc3545;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 14px;
    padding: 15px;
    background-color: #f8d7da;
    border-radius: 5px;
    border: 1px solid #f5c6cb;
}

/* Responsive */
@media (max-width: 768px) {
    .vigeo-default-btn.vs-btn.style7 {
        padding: 12px 25px;
        font-size: 14px;
        min-height: 44px;
        width: 100%;
    }

    .vigeo-default-btn.vs-btn.style7 i,
    .vigeo-default-btn.vs-btn.style7 svg {
        font-size: 16px;
    }
}

@media (max-width: 576px) {
    .vigeo-default-btn.vs-btn.style7 {
        padding: 10px 20px;
        font-size: 13px;
        min-height: 40px;
    }

    .vigeo-download-description {
        font-size: 13px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const downloadButtons = document.querySelectorAll('.vigeo-default-btn.vs-btn.style7[data-secure="yes"]');

    downloadButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            // Add loading state
            this.classList.add('loading');

            // Track download (optional)
            const fileUrl = this.dataset.file;
            if (fileUrl) {
                // You can add analytics tracking here
                console.log('Download initiated:', fileUrl);
            }
        });
    });
});
</script>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<div class="vigeo-download-wrapper">
    <a href="#" class="vigeo-default-btn vs-btn style7">
        <span class="btn-icon-left">
            <i class="fas fa-download" aria-hidden="true"></i>
        </span>
        <span class="btn-label"><?php echo esc_html__('Download Now', 'vigeo'); ?></span>
    </a>

    <div class="vigeo-download-description">
        <?php echo esc_html__('Secure download with 256-bit encryption', 'vigeo'); ?>
    </div>

    <div class="vigeo-download-count">
        <span class="count-number">1,234</span>
        <span class="count-label"><?php echo esc_html__('Downloads', 'vigeo'); ?></span>
    </div>
</div>

<style>
.vigeo-download-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
}



.vigeo-default-btn.vs-btn.style7 .btn-icon-left,
.vigeo-default-btn.vs-btn.style7 .btn-icon-right {
    display: inline-flex;
    align-items: center;
}

.vigeo-default-btn.vs-btn.style7 i,
.vigeo-default-btn.vs-btn.style7 svg {
    font-size: 18px;
}



.vigeo-download-description {
    color: #666666;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 14px;
    margin-top: 10px;
    text-align: center;
}

.vigeo-download-count {
    color: #999999;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 12px;
    margin-top: 5px;
    text-align: center;
}

.vigeo-download-count .count-number {
    font-weight: 600;
    color: #666666;
    margin-right: 3px;
}
</style>
<?php
    }
}