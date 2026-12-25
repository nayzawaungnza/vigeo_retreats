<?php
/**
 * Vigeo Brand Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Brand Widget Class
 */
class Vigeo_Brand_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_brand';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Brand', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-image-box';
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
        return ['brand', 'logo', 'partner', 'repeater', 'vigeo'];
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

        // Column
        $this->add_control(
            'column',
            [
                'label' => esc_html__('Column', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'col-lg-3 col-md-3 col-sm-12',
                'options' => [
                    'col-lg-12 col-md-12 col-sm-12' => esc_html__('1 Column (Full Width)', 'vigeo'),
                    'col-lg-6 col-md-6 col-sm-12' => esc_html__('2 Columns', 'vigeo'),
                    'col-lg-4 col-md-4 col-sm-12' => esc_html__('3 Columns', 'vigeo'),
                    'col-lg-3 col-md-3 col-sm-12' => esc_html__('4 Columns', 'vigeo'),
                    'col-lg-2 col-md-2 col-sm-12' => esc_html__('6 Columns', 'vigeo'),
                ],
            ]
        );

        

        // Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'vigeo'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__('Upload a brand logo or image.', 'vigeo'),
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Brand Title', 'vigeo'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Add your brand description here.', 'vigeo'),
                'label_block' => true,
                'rows' => 3,
            ]
        );
        // Button Label
        $repeater->add_control(
            'button_label',
            [
                'label' => esc_html__('Button Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'vigeo'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'vigeo'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'default' => [
                    'url' => '',
                ],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Brand Items', 'vigeo'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Vigeo Retreats', 'vigeo'),
                        'description' => esc_html__('Vigeo Retreats creates and promotes retreat experiences in collaboration with hotels offering strong facilities and serene settings. Core segments include women’s wellness, yoga, healing, longevity, and corporate wellness retreats.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Vigeo Sports', 'vigeo'),
                        'description' => esc_html__('Vigeo Sports specializes in planning, booking, and coordinating training camps at leading sports resorts worldwide for diverse groups across multiple sports. Core segments include swimming, triathlon, padel, tennis, and team sports.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Vigeo FIT', 'vigeo'),
                        'description' => esc_html__('Vigeo FIT connects fitness coaches and camp organizers with specialized hotels and resorts worldwide. Core segments include fitness, HYROX, CrossFit, Les Mills, and Muay Thai.', 'vigeo'),
                    ],
                ],
                'title_field' => '{{{ title }}}',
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
        $items = $settings['items'] ?? [];
        $column = $settings['column'] ?? 'col-lg-4';

        if (empty($items)) {
            echo '<p>' . esc_html__('No items added.', 'vigeo') . '</p>';
            return;
        }

        ?>
<div class="vigeo-brand-wrapper">
    <div class="container">
        <div class="row">
            <?php foreach ($items as $item) : 
                        $image_url = isset($item['image']['url']) ? $item['image']['url'] : '';
                        $title = $item['title'] ?? '';
                        $description = $item['description'] ?? '';
                        $button_label = $item['button_label'] ?? esc_html__('Learn More', 'vigeo');
                        $link_url = isset($item['link']['url']) ? $item['link']['url'] : '';
                        $link_target = isset($item['link']['is_external']) && $item['link']['is_external'] ? '_blank' : '_self';
                    ?>
            <div class="<?php echo esc_attr($column); ?>">
                <div class="vigeo-brand-item">
                    <?php if (!empty($image_url)) : ?>
                    <div class="vigeo-brand-image">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($title)) : ?>
                    <h3 class="vigeo-brand-title"><?php echo esc_html($title); ?></h3>
                    <?php endif; ?>

                    <?php if (!empty($description)) : ?>
                    <div class="vigeo-brand-description"><?php echo wp_kses_post($description); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($link_url)) : ?>
                    <div class="vigeo-brand-footer">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"
                            class="vigeo-brand-btn">
                            <?php echo esc_html($button_label); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.vigeo-brand-item {
    opacity: 1;
    border-radius: 16px;
    border: 1px solid #9F92BF;
    text-align: left;
    padding: 30px;
    height: 100%;
    transition: all 0.3s ease;
}

.vigeo-brand-item:hover {
    border-color: #2A153C;
}

.vigeo-brand-image {
    margin-bottom: 25px;
}

.vigeo-brand-image img {
    max-width: 100%;
    height: auto;
}

.vigeo-brand-title {
    font-family: Poppins;
    font-weight: 600;
    font-style: normal;
    font-size: 22px;
    line-height: 24px;
    letter-spacing: 0%;
    vertical-align: middle;
    color: #121212;
    margin: 5px 0px 15px 0px;
}

.vigeo-brand-description {
    font-family: Poppins;
    font-weight: 400;
    font-style: normal;
    font-size: 18px;
    line-height: 24px;
    letter-spacing: 0%;
    vertical-align: middle;
    color: #545555;
    margin-bottom: 20px;
}

.vigeo-brand-description p:last-child {
    margin-bottom: 0;
}

.vigeo-brand-footer {
    margin-top: auto;
}

.vigeo-brand-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
    border-radius: 5px;
    height: 60px;
    color: #FFFFFF;
    background: #9F92BF;
    padding: 0 30px;
    font-family: Poppins;
    font-weight: 500;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.vigeo-brand-btn:hover {
    background: #2A153C;
    color: #FFFFFF;
}
</style>
<?php
    }
}