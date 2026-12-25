<?php
/**
 * Vigeo Thumbnail Image Widget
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
use \Elementor\Utils;

/**
 * Vigeo Thumbnail Image Widget Class
 */
class Vigeo_Thumbnail_Image extends Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_thumbnail_image';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Thumbnail Image', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-image';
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
        return ['thumbnail', 'image', 'gallery', 'vigeo', 'grid'];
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
                'label' => esc_html__('Images', 'vigeo'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__('Section Title', 'vigeo'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__('Enter section title', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Image 1 - Full Width (Top)
        $this->add_control(
            'image_full',
            [
                'label' => esc_html__('Full Width Image', 'vigeo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('This image will be displayed at full width on top.', 'vigeo'),
            ]
        );

        // Image 1 Link
        $this->add_control(
            'image_full_link',
            [
                'label' => esc_html__('Full Image Link', 'vigeo'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        // Divider
        $this->add_control(
            'divider_1',
            [
                'type' => Controls_Manager::DIVIDER,
            ]
        );

        // Image 2 - Left (50%)
        $this->add_control(
            'image_left',
            [
                'label' => esc_html__('Left Image (50%)', 'vigeo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('This image will be displayed on the left side (50%).', 'vigeo'),
            ]
        );

        // Image 2 Link
        $this->add_control(
            'image_left_link',
            [
                'label' => esc_html__('Left Image Link', 'vigeo'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        // Image 3 - Right (50%)
        $this->add_control(
            'image_right',
            [
                'label' => esc_html__('Right Image (50%)', 'vigeo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('This image will be displayed on the right side (50%).', 'vigeo'),
            ]
        );

        // Image 3 Link
        $this->add_control(
            'image_right_link',
            [
                'label' => esc_html__('Right Image Link', 'vigeo'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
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
                    '{{WRAPPER}} .vigeo-thumbnail-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'section_title_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumbnail-title',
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
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '40',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumbnail-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .vigeo-thumbnail-title-wrap' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Images
        $this->start_controls_section(
            'style_images',
            [
                'label' => esc_html__('Images', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Image Border Radius
        $this->add_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '5',
                    'right' => '5',
                    'bottom' => '5',
                    'left' => '5',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumbnail-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Image Box Shadow
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'label' => esc_html__('Box Shadow', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-thumbnail-image img',
            ]
        );

        // Image Gap
        $this->add_control(
            'image_gap',
            [
                'label' => esc_html__('Gap Between Images', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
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
                    '{{WRAPPER}} .vigeo-thumbnail-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Full Image Height
        $this->add_control(
            'full_image_height',
            [
                'label' => esc_html__('Full Image Height', 'vigeo'),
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
                    '{{WRAPPER}} .vigeo-thumbnail-image.full-image' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumbnail-image.full-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Half Image Height
        $this->add_control(
            'half_image_height',
            [
                'label' => esc_html__('Half Image Height', 'vigeo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 150,
                        'max' => 600,
                    ],
                    'vh' => [
                        'min' => 15,
                        'max' => 80,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumbnail-image.half-image' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-thumbnail-image.half-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Overlay
        $this->start_controls_section(
            'style_overlay',
            [
                'label' => esc_html__('Overlay', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'overlay_color',
            [
                'label' => esc_html__('Overlay Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumbnail-image::after' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'overlay_hover_color',
            [
                'label' => esc_html__('Overlay Hover Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-thumbnail-image:hover::after' => 'background: {{VALUE}};',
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

        $section_title = $settings['section_title'] ?? '';
        
        // Get images
        $image_full = $settings['image_full']['url'] ?? '';
        $image_left = $settings['image_left']['url'] ?? '';
        $image_right = $settings['image_right']['url'] ?? '';
        
        // Get links
        $image_full_link = $settings['image_full_link']['url'] ?? '';
        $image_full_target = $settings['image_full_link']['is_external'] ? '_blank' : '_self';
        $image_full_nofollow = $settings['image_full_link']['nofollow'] ? 'rel="nofollow"' : '';
        
        $image_left_link = $settings['image_left_link']['url'] ?? '';
        $image_left_target = $settings['image_left_link']['is_external'] ? '_blank' : '_self';
        $image_left_nofollow = $settings['image_left_link']['nofollow'] ? 'rel="nofollow"' : '';
        
        $image_right_link = $settings['image_right_link']['url'] ?? '';
        $image_right_target = $settings['image_right_link']['is_external'] ? '_blank' : '_self';
        $image_right_nofollow = $settings['image_right_link']['nofollow'] ? 'rel="nofollow"' : '';

        ?>
<div class="vigeo-thumbnail-wrapper">
    <?php if (!empty($section_title)): ?>
    <div class="vigeo-thumbnail-title-wrap">
        <h2 class="vigeo-thumbnail-title"><?php echo esc_html($section_title); ?></h2>
    </div>
    <?php endif; ?>

    <div class="vigeo-thumbnail-container">
        <!-- Full Width Image (Top) -->
        <?php if (!empty($image_full)): ?>
        <div class="vigeo-thumbnail-image full-image">
            <?php if (!empty($image_full_link)): ?>
            <a href="<?php echo esc_url($image_full_link); ?>" target="<?php echo esc_attr($image_full_target); ?>"
                <?php echo $image_full_nofollow; ?>>
                <img src="<?php echo esc_url($image_full); ?>"
                    alt="<?php echo esc_attr('Full Width Image', 'vigeo'); ?>" loading="lazy" />
            </a>
            <?php else: ?>
            <img src="<?php echo esc_url($image_full); ?>" alt="<?php echo esc_attr('Full Width Image', 'vigeo'); ?>"
                loading="lazy" />
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- 50% - 50% Grid (Bottom) -->
        <?php if (!empty($image_left) || !empty($image_right)): ?>
        <div class="vigeo-thumbnail-grid">
            <?php if (!empty($image_left)): ?>
            <div class="vigeo-thumbnail-image half-image half-left">
                <?php if (!empty($image_left_link)): ?>
                <a href="<?php echo esc_url($image_left_link); ?>" target="<?php echo esc_attr($image_left_target); ?>"
                    <?php echo $image_left_nofollow; ?>>
                    <img src="<?php echo esc_url($image_left); ?>" alt="<?php echo esc_attr('Left Image', 'vigeo'); ?>"
                        loading="lazy" />
                </a>
                <?php else: ?>
                <img src="<?php echo esc_url($image_left); ?>" alt="<?php echo esc_attr('Left Image', 'vigeo'); ?>"
                    loading="lazy" />
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($image_right)): ?>
            <div class="vigeo-thumbnail-image half-image half-right">
                <?php if (!empty($image_right_link)): ?>
                <a href="<?php echo esc_url($image_right_link); ?>"
                    target="<?php echo esc_attr($image_right_target); ?>" <?php echo $image_right_nofollow; ?>>
                    <img src="<?php echo esc_url($image_right); ?>"
                        alt="<?php echo esc_attr('Right Image', 'vigeo'); ?>" loading="lazy" />
                </a>
                <?php else: ?>
                <img src="<?php echo esc_url($image_right); ?>" alt="<?php echo esc_attr('Right Image', 'vigeo'); ?>"
                    loading="lazy" />
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.vigeo-thumbnail-wrapper {
    position: relative;
    padding: 0 20px;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-title-wrap {
    margin-bottom: 40px;
    text-align: center;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-title {
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 40px;
    line-height: 54px;
    margin: 0;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-container {
    max-width: 1300px;
    margin: 0 auto;
}

/* Full Width Image */
.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.full-image {
    position: relative;
    overflow: hidden;
    width: 100%;
    margin-bottom: 15px;
    border-radius: 5px;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.full-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.full-image:hover img {
    transform: scale(1.015);
    border-radius: 5px;
}

/* 50% - 50% Grid */
.vigeo-thumbnail-wrapper .vigeo-thumbnail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.half-image {
    position: relative;
    overflow: hidden;
    border-radius: 5px;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.half-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image.half-image:hover img {
    transform: scale(1.015);
    border-radius: 5px;
}

/* Links */
.vigeo-thumbnail-wrapper .vigeo-thumbnail-image a {
    display: block;
    width: 100%;
    height: 100%;
    text-decoration: none;
}

/* Overlay */
.vigeo-thumbnail-wrapper .vigeo-thumbnail-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0);
    transition: background 0.3s ease;
    pointer-events: none;
}

.vigeo-thumbnail-wrapper .vigeo-thumbnail-image:hover::after {
    background: rgba(159, 146, 191, 0);
}

/* Responsive */
@media (max-width: 768px) {
    .vigeo-thumbnail-wrapper .vigeo-thumbnail-title {
        font-size: 30px;
        line-height: 40px;
    }

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-image.full-image {}

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-image.half-image {}

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-grid {
        gap: 12px;
    }
}

@media (max-width: 576px) {
    .vigeo-thumbnail-wrapper .vigeo-thumbnail-title {
        font-size: 24px;
        line-height: 34px;
    }

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-image.full-image {}

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .vigeo-thumbnail-wrapper .vigeo-thumbnail-image.half-image {}
}
</style>
<?php
    }
}