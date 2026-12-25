<?php
/**
 * Vigeo Gallery Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Repeater;
use \Elementor\Utils;

/**
 * Vigeo Gallery Widget Class
 */
class Vigeo_Gallery extends Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_gallery';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Gallery', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-gallery-grid';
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
        return ['gallery', 'image', 'slider', 'slick', 'vigeo', 'photos'];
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
            'gallery_image_section',
            [
                'label' => esc_html__('Gallery Images', 'vigeo'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Gallery Style
        $this->add_control(
            'gallery_style',
            [
                'label' => esc_html__('Gallery Style', 'vigeo'),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => esc_html__('Style One (Slider)', 'vigeo'),
                    '2' => esc_html__('Style Two (Grid)', 'vigeo'),
                ],
            ]
        );

        // Section Subtitle (for Style 2)
        $this->add_control(
            'section_subtitle',
            [
                'label' => esc_html__('Section SubTitle', 'vigeo'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Gallery', 'vigeo'),
                'label_block' => true,
                'condition' => ['gallery_style' => '2'],
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__('Section Title', 'vigeo'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Label Settings
        $this->add_control(
            'show_label',
            [
                'label' => esc_html__('Show Label', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'no',
                'description' => esc_html__('Show label on top of image overlay.', 'vigeo'),
                'separator' => 'before',
            ]
        );
        //Slide to show
        $this->add_control(
            'slide_to_show',
            [
                'label' => esc_html__('Slide to Show', 'vigeo'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'default' => '5',
            ]
        );
        //centerMode
        $this->add_control(
            'center_mode',
            [
                'label' => esc_html__('Center Mode', 'vigeo'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        // Repeater for Gallery Images
        $repeater = new Repeater();

        $repeater->add_control(
            'gallery_image',
            [
                'label' => esc_html__('Gallery Image', 'vigeo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'image_label',
            [
                'label' => esc_html__('Image Label', 'vigeo'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__('Enter image label', 'vigeo'),
                'label_block' => true,
                'description' => esc_html__('Label will appear on top of image overlay.', 'vigeo'),
            ]
        );

        $repeater->add_control(
            'image_link',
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
            'gallery',
            [
                'label' => esc_html__('Gallery Images', 'vigeo'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'gallery_image' => ['url' => Utils::get_placeholder_image_src()],
                        'image_label' => 'Image 1',
                    ],
                    [
                        'gallery_image' => ['url' => Utils::get_placeholder_image_src()],
                        'image_label' => 'Image 2',
                    ],
                    [
                        'gallery_image' => ['url' => Utils::get_placeholder_image_src()],
                        'image_label' => 'Image 3',
                    ],
                    [
                        'gallery_image' => ['url' => Utils::get_placeholder_image_src()],
                        'image_label' => 'Image 4',
                    ],
                    [
                        'gallery_image' => ['url' => Utils::get_placeholder_image_src()],
                        'image_label' => 'Image 5',
                    ],
                ],
                'title_field' => '{{{ image_label }}}',
            ]
        );

        $this->end_controls_section();

        
        
        // Style Section - Gallery Image
        $this->start_controls_section(
            'style_gallery_image',
            [
                'label' => esc_html__('Gallery Image', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'vigeo'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '0',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-gallery-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'label' => esc_html__('Box Shadow', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-gallery-item img',
            ]
        );

        $this->add_control(
            'image_height',
            [
                'label' => esc_html__('Image Height', 'vigeo'),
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
                    '{{WRAPPER}} .vigeo-gallery-item' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-gallery-item img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Label
        $this->start_controls_section(
            'style_label',
            [
                'label' => esc_html__('Label', 'vigeo'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_label' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-gallery-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'label_bg_color',
            [
                'label' => esc_html__('Background Color', 'vigeo'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-gallery-label' => 'background-color: {{VALUE}};',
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

        $gallery_style = $settings['gallery_style'] ?? '1';
        $section_title = $settings['section_title'] ?? '';
        $section_subtitle = $settings['section_subtitle'] ?? '';
        $gallery_items = $settings['gallery'] ?? [];
        $show_label = isset($settings['show_label']) && $settings['show_label'] === 'yes';
        $centerMode = isset($settings['center_mode']) && $settings['center_mode'] === 'yes';
        $slide_to_show = isset($settings['slide_to_show']) ? $settings['slide_to_show'] : 5;

        if (empty($gallery_items)) {
            echo '<div class="vigeo-gallery-empty"><p>' . esc_html__('No gallery images found.', 'vigeo') . '</p></div>';
            return;
        }

        // Style 1: Slider with Center Mode
        if ($gallery_style == '1') {
            $this->render_style_one($gallery_items, $show_label, $section_title,$slide_to_show,$centerMode);
        } 
        // Style 2: Grid Layout
        else {
            $this->render_style_two($gallery_items, $show_label, $section_title, $section_subtitle);
        }
    }

    /**
     * Render Style One - Slider with Center Mode
     */
    protected function render_style_one($gallery_items, $show_label, $section_title,$slide_to_show,$centerMode)
    {
        $widget_id = $this->get_id();
        $slide_to_show = $slide_to_show ?? 5;

        $this->add_render_attribute('wrapper', 'class', 'vigeo-gallery-slider');
        $this->add_render_attribute('wrapper', 'data-slide-to-show', $slide_to_show);
        $this->add_render_attribute('wrapper','data-center-mode',$centerMode ? 'true' : 'false'
);

        ?>
<div class="vigeo-gallery-wrapper style-one">
    <?php if (!empty($section_title)): ?>
    <div class="vigeo-gallery-title-wrap">
        <h2 class="vigeo-gallery-title"><?php echo esc_html($section_title); ?></h2>
    </div>
    <?php endif; ?>

    <div <?php echo $this->get_render_attribute_string('wrapper'); ?>>
        <?php foreach ($gallery_items as $item): 
                    $image_url = $item['gallery_image']['url'] ?? '';
                    $image_label = $item['image_label'] ?? '';
                    $image_link = $item['image_link']['url'] ?? '';
                    $link_target = $item['image_link']['is_external'] ? '_blank' : '_self';
                    $link_nofollow = $item['image_link']['nofollow'] ? 'rel="nofollow"' : '';
                    
                    if (empty($image_url)) {
                        continue;
                    }
                ?>
        <div class="vigeo-gallery-item">
            <?php if (!empty($image_link)): ?>
            <a href="<?php echo esc_url($image_link); ?>" target="<?php echo esc_attr($link_target); ?>"
                <?php echo $link_nofollow; ?>>
                <img src="<?php echo esc_url($image_url); ?>"
                    alt="<?php echo esc_attr($image_label ?: 'Gallery Image'); ?>" loading="lazy" />
                <?php if ($show_label && !empty($image_label)): ?>
                <span class="vigeo-gallery-label"><?php echo esc_html($image_label); ?></span>
                <?php endif; ?>
            </a>
            <?php else: ?>
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_label ?: 'Gallery Image'); ?>"
                loading="lazy" />
            <?php if ($show_label && !empty($image_label)): ?>
            <span class="vigeo-gallery-label"><?php echo esc_html($image_label); ?></span>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>



<script>
jQuery(document).ready(function($) {
    var slider = $('.vigeo-gallery-slider');
    if (slider.length) {
        slider.each(function() {
            var $this = $(this);
            console.log('this', $this);
            console.log($this.data('center-mode'));
            var slideToShow = parseInt($this.data('slide-to-show')) || 5;
            var centerMode = $this.data('center-mode');
            console.log(centerMode);
            $this.slick({
                slidesToShow: slideToShow,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
                autoplay: true,
                autoplaySpeed: 3000,
                infinite: true,
                centerMode: centerMode,
                centerPadding: '200px',
                speed: 500,
                pauseOnHover: true,
                responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        centerMode: true,
                        //centerPadding: '0px'
                    }
                }, {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        centerMode: true,
                        //centerPadding: '0px'
                    }
                }, {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        centerMode: false,
                        dots: false,
                        arrows: false
                    }
                }]
            });
        });
    }
});
</script>
<?php
    }

    /**
     * Render Style Two - Grid Layout
     */
    protected function render_style_two($gallery_items, $show_label, $section_title, $section_subtitle)
    {
        ?>
<section class="vigeo-gallery-wrapper style-two">
    <div class="container">
        <div class="row gx-30">
            <?php  if (!empty($section_subtitle) || !empty($section_title)): ?>
            <div class="text-center text-lg-start col-lg-4 align-self-center">
                <div class="title-area mb-30">
                    <?php if (!empty($section_subtitle)): ?>
                    <span class="sub-title"><?php echo esc_html($section_subtitle); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($section_title)): ?>
                    <h2 class="sec-title mb-0"><?php echo esc_html($section_title); ?></h2>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif;  ?>
            <?php foreach ($gallery_items as $item): 
                        $image_url = $item['gallery_image']['url'] ?? '';
                        $image_label = $item['image_label'] ?? '';
                        $image_link = $item['image_link']['url'] ?? '';
                        $link_target = $item['image_link']['is_external'] ? '_blank' : '_self';
                        $link_nofollow = $item['image_link']['nofollow'] ? 'rel="nofollow"' : '';
                        
                        if (empty($image_url)) {
                            continue;
                        }
                    ?>
            <div class="mb-0 p-2 col-sm-6 col-lg-6">
                <div class="vigeo-gallery-box">
                    <?php if (!empty($image_link)): ?>
                    <a href="<?php echo esc_url($image_link); ?>" target="<?php echo esc_attr($link_target); ?>"
                        <?php echo $link_nofollow; ?>>
                        <img src="<?php echo esc_url($image_url); ?>"
                            alt="<?php echo esc_attr($image_label ?: 'Gallery Image'); ?>" class="w-100"
                            loading="lazy" />
                        <?php if ($show_label && !empty($image_label)): ?>
                        <span class="vigeo-gallery-label-grid"><?php echo esc_html($image_label); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php else: ?>
                    <img src="<?php echo esc_url($image_url); ?>"
                        alt="<?php echo esc_attr($image_label ?: 'Gallery Image'); ?>" class="w-100" loading="lazy" />
                    <?php if ($show_label && !empty($image_label)): ?>
                    <span class="vigeo-gallery-label-grid"><?php echo esc_html($image_label); ?></span>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.vigeo-gallery-wrapper.style-two {
    padding: 60px 0;
}

.vigeo-gallery-wrapper.style-two .sub-title {
    font-family: Poppins;
    font-weight: 500;
    color: #9F92BF;
    font-size: 16px;
    line-height: 28px;
    display: block;
    margin-bottom: 5px;
}

.vigeo-gallery-wrapper.style-two .sec-title {
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 40px;
    line-height: 54px;
    margin: 0;
}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
    background: linear-gradient(180deg, rgba(42, 21, 60, 0) 32.88%, rgba(42, 21, 60, 0.252551) 75.29%, rgba(42, 21, 60, 0.7) 100%);

}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box:hover img {
    transform: scale(1.01);
}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(42, 21, 60, 0) 32.88%, rgba(42, 21, 60, 0.252551) 75.29%, rgba(42, 21, 60, 0.7) 100%);
    transition: background 0.3s ease;
    pointer-events: none;
}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box:hover::after {
    background: linear-gradient(180deg, rgba(42, 21, 60, 0) 32.88%, rgba(42, 21, 60, 0.252551) 75.29%, rgba(42, 21, 60, 0.7) 100%);

}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-box a {
    display: block;
    width: 100%;
    height: 100%;
    text-decoration: none;
}

.vigeo-gallery-wrapper.style-two .vigeo-gallery-label-grid {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    color: #FFFFFF;
    background-color: rgba(42, 21, 60, 0);
    padding: 10px 20px;
    font-family: Poppins;
    font-weight: 700;
    font-size: 20px;
    line-height: 100%;
    letter-spacing: 0%;
    text-transform: capitalize;
    color: #fff;
    z-index: 2;
    pointer-events: none;
    width: 100%;
    display: block;
    word-wrap: break-word;
}

@media (max-width: 768px) {
    .vigeo-gallery-wrapper.style-two .sec-title {
        font-size: 30px;
        line-height: 40px;
    }

    .vigeo-gallery-wrapper.style-two .vigeo-gallery-box img {}

    .vigeo-gallery-wrapper.style-two .vigeo-gallery-label-grid {
        font-size: 16px;
        padding: 8px 15px;
    }
}

@media (max-width: 576px) {
    .vigeo-gallery-wrapper.style-two .sec-title {
        font-size: 24px;
        line-height: 34px;
    }

    .vigeo-gallery-wrapper.style-two .vigeo-gallery-box img {}

    .vigeo-gallery-wrapper.style-two .vigeo-gallery-label-grid {
        font-size: 14px;
        padding: 6px 12px;
    }
}
</style>
<?php
    }
}