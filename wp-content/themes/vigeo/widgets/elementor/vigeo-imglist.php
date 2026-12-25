<?php
/**
 * Vigeo IMG List Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo IMG List Widget Class
 */
class VigeoIMGList_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_img_list';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo IMG List', 'vigeo');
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
        return ['vigeo', 'basic'];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
        return ['image', 'gallery', 'grid', 'list', 'vigeo'];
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
                'label' => esc_html__('Content', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Main Image (First Column - 50%)
        $this->add_control(
            'main_image',
            [
                'label' => esc_html__('Main Image', 'vigeo'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('Upload the main image (left side - 50%).', 'vigeo'),
            ]
        );

        // Main Image Link
        $this->add_control(
            'main_image_link',
            [
                'label' => esc_html__('Main Image Link', 'vigeo'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'default' => [
                    'url' => '',
                ],
                'label_block' => true,
            ]
        );

        // Grid Images (Second Column - 50%)
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'grid_image',
            [
                'label' => esc_html__('Grid Image', 'vigeo'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('Upload image for the grid (right side).', 'vigeo'),
            ]
        );

        $repeater->add_control(
            'grid_image_link',
            [
                'label' => esc_html__('Image Link', 'vigeo'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'default' => [
                    'url' => '',
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'grid_images',
            [
                'label' => esc_html__('Grid Images', 'vigeo'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'grid_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ],
                    [
                        'grid_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ],
                    [
                        'grid_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ],
                    [
                        'grid_image' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ],
                ],
                'title_field' => '{{{ grid_image.url }}}',
                'description' => esc_html__('Add up to 4 images for the grid.', 'vigeo'),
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

        $main_image = isset($settings['main_image']['url']) ? $settings['main_image']['url'] : '';
        $main_image_link = isset($settings['main_image_link']['url']) ? $settings['main_image_link']['url'] : '';
        $main_image_target = isset($settings['main_image_link']['is_external']) && $settings['main_image_link']['is_external'] ? '_blank' : '_self';
        $grid_images = $settings['grid_images'] ?? [];

        // Limit to 4 grid images
        $grid_images = array_slice($grid_images, 0, 4);

        ?>
<div class="vigeo-img-list-wrapper">
    <div class="vigeo-img-list-container">
        <!-- Left Column - 50% (Main Image) -->
        <div class="vigeo-img-list-main">
            <?php if (!empty($main_image)) : ?>
            <?php if (!empty($main_image_link)) : ?>
            <a href="<?php echo esc_url($main_image_link); ?>" target="<?php echo esc_attr($main_image_target); ?>">
                <img src="<?php echo esc_url($main_image); ?>" alt="Main Image">
            </a>
            <?php else : ?>
            <img src="<?php echo esc_url($main_image); ?>" alt="Main Image">
            <?php endif; ?>
            <?php else : ?>
            <div class="vigeo-img-list-placeholder"><?php echo esc_html__('Main Image', 'vigeo'); ?></div>
            <?php endif; ?>
        </div>

        <!-- Right Column - 50% (Grid Images) -->
        <div class="vigeo-img-list-grid">
            <?php if (!empty($grid_images)) : ?>
            <?php foreach ($grid_images as $index => $image_item) : 
                            $image_url = isset($image_item['grid_image']['url']) ? $image_item['grid_image']['url'] : '';
                            $image_link = isset($image_item['grid_image_link']['url']) ? $image_item['grid_image_link']['url'] : '';
                            $image_target = isset($image_item['grid_image_link']['is_external']) && $image_item['grid_image_link']['is_external'] ? '_blank' : '_self';
                        ?>
            <div class="vigeo-img-list-grid-item">
                <?php if (!empty($image_url)) : ?>
                <?php if (!empty($image_link)) : ?>
                <a href="<?php echo esc_url($image_link); ?>" target="<?php echo esc_attr($image_target); ?>">
                    <img src="<?php echo esc_url($image_url); ?>" alt="Grid Image <?php echo esc_attr($index + 1); ?>">
                </a>
                <?php else : ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="Grid Image <?php echo esc_attr($index + 1); ?>">
                <?php endif; ?>
                <?php else : ?>
                <div class="vigeo-img-list-placeholder">
                    <?php echo esc_html__('Image', 'vigeo') . ' ' . esc_html($index + 1); ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php else : ?>
            <?php for ($i = 1; $i <= 4; $i++) : ?>
            <div class="vigeo-img-list-grid-item">
                <div class="vigeo-img-list-placeholder"><?php echo esc_html__('Image', 'vigeo') . ' ' . esc_html($i); ?>
                </div>
            </div>
            <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.vigeo-img-list-wrapper {
    width: 100%;
    max-width: 100%;
}

.vigeo-img-list-container {
    display: flex;
    gap: 20px;
    width: 100%;
}

/* Left Column - 50% */
.vigeo-img-list-main {
    flex: 0 0 50%;
    width: 50%;
    position: relative;
    overflow: hidden;
}

.vigeo-img-list-main img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 5px;
}

.vigeo-img-list-main a {
    display: block;
    width: 100%;
    height: 100%;
}

/* Right Column - 50% (Grid) */
.vigeo-img-list-grid {
    flex: 0 0 50%;
    width: 50%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 20px;
}

.vigeo-img-list-grid-item {
    position: relative;
    overflow: hidden;
}

.vigeo-img-list-grid-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 5px;
}

.vigeo-img-list-grid-item a {
    display: block;
    width: 100%;
    height: 100%;
}

/* Placeholder */
.vigeo-img-list-placeholder {
    width: 100%;
    height: 100%;
    min-height: 150px;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-family: Poppins;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .vigeo-img-list-container {
        flex-direction: column;
    }

    .vigeo-img-list-main {
        flex: 0 0 100%;
        width: 100%;
        min-height: 200px;
    }

    .vigeo-img-list-grid {
        flex: 0 0 100%;
        width: 100%;
        min-height: 200px;
    }
}

@media (max-width: 576px) {
    .vigeo-img-list-grid {
        gap: 10px;
    }

    .vigeo-img-list-main {
        min-height: 150px;
    }

    .vigeo-img-list-grid-item {
        min-height: 80px;
    }

    .vigeo-img-list-placeholder {
        min-height: 80px;
        font-size: 12px;
    }
}
</style>
<?php
    }
}