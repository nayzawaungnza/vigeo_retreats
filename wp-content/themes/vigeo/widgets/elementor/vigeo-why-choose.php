<?php
/**
 * Vigeo Why Choose Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Why Choose Widget Class
 */
class Vigeo_Why_Choose_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_why_choose';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Why Choose', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-info-box';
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
        return ['why choose', 'features', 'benefits', 'repeater', 'vigeo'];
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
                'default' => 'col-lg-4',
                'options' => [
                    'col-lg-12' => esc_html__('1 Column (Full Width)', 'vigeo'),
                    'col-lg-6' => esc_html__('2 Columns', 'vigeo'),
                    'col-lg-4' => esc_html__('3 Columns', 'vigeo'),
                    'col-lg-3' => esc_html__('4 Columns', 'vigeo'),
                    'col-lg-2' => esc_html__('6 Columns', 'vigeo'),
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
                'description' => esc_html__('Upload an icon or image for this feature.', 'vigeo'),
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Feature Title', 'vigeo'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Add your feature description here.', 'vigeo'),
                'label_block' => true,
                'rows' => 4,
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Why Choose Items', 'vigeo'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Qualified Visibility', 'vigeo'),
                        'description' => esc_html__('Connect with global organizers, corporate planners, and facilitators actively seeking the ideal backdrop for their next group retreat.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Enquiry-Ready Listing', 'vigeo'),
                        'description' => esc_html__('Your space is showcased with intentional highlights, facility and accommodation breakdown, and a frictionless enquiry path.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Search-Friendly Structure', 'vigeo'),
                        'description' => esc_html__('Boost your organic reach. Every listing is optimized for search engines and strategically categorized so organizers find you first.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Global Promotion', 'vigeo'),
                        'description' => esc_html__('Expand your reach. Selected packages include dedicated newsletter features, social media visibility, and premium placement across Vigeo channels.', 'vigeo'),
                    ]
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
<div class="vigeo-why-choose-wrapper">
    <div class="container">
        <div class="row">
            <?php foreach ($items as $item) : 
                        $image_url = isset($item['image']['url']) ? $item['image']['url'] : '';
                        $title = $item['title'] ?? '';
                        $description = $item['description'] ?? '';
                    ?>
            <div class="<?php echo esc_attr($column); ?>">
                <div class="vigeo-why-choose-item">
                    <?php if (!empty($image_url)) : ?>
                    <div class="vigeo-why-choose-image">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($title)) : ?>
                    <h3 class="vigeo-why-choose-title"><?php echo esc_html($title); ?></h3>
                    <?php endif; ?>

                    <?php if (!empty($description)) : ?>
                    <div class="vigeo-why-choose-description"><?php echo wp_kses_post($description); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.vigeo-why-choose-item {
    text-align: center;
    padding: 0px;
    border-radius: 5px;
    background: #fff;
    box-shadow: 0px 24px 64px 0px #5C60AB1A;
    margin-bottom: 30px;
}

.vigeo-why-choose-image {
    margin-bottom: 15px;

}

.vigeo-why-choose-image img {
    width: 100%;
    height: auto;
    opacity: 1;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;

}

.vigeo-why-choose-title {
    font-family: Poppins;
    font-weight: 600;
    font-style: normal;
    font-size: 20px;
    line-height: 48px;
    letter-spacing: 0%;
    text-align: center;
    text-transform: capitalize;
    color: #2A153C;
    margin: 0 0 0px 0;
    padding: 0px 25px;
}

.vigeo-why-choose-description {
    font-family: Poppins;
    font-weight: 400;
    font-style: normal;
    font-size: 16px;
    line-height: 28px;
    letter-spacing: 0%;
    text-align: center;
    color: #545555;
    padding: 0px 35px 25px 35px;
    max-width: 80%;
    margin: 0 auto;
}

.vigeo-why-choose-description p:last-child {
    margin-bottom: 0;
}
</style>
<?php
    }
}