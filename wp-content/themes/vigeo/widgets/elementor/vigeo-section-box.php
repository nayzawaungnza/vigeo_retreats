<?php
/**
 * Vigeo Section Box Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Section Box Widget Class
 */
class Vigeo_Section_Box_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_section_box';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Section Box', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-container';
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
        return ['section', 'box', 'title', 'description', 'background', 'vigeo'];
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

        // Columns
        $this->add_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => esc_html__('1 Column', 'vigeo'),
                    '2' => esc_html__('2 Columns', 'vigeo'),
                    '3' => esc_html__('3 Columns', 'vigeo'),
                    '4' => esc_html__('4 Columns', 'vigeo'),
                    '5' => esc_html__('5 Columns', 'vigeo'),
                    '6' => esc_html__('6 Columns', 'vigeo'),
                ],
            ]
        );

        // Gap
        $this->add_control(
            'gap',
            [
                'label' => esc_html__('Gap', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-box-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Section Title', 'vigeo'),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'vigeo'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => esc_html__('Add your section description here.', 'vigeo'),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'background_image',
            [
                'label' => esc_html__('Background Image', 'vigeo'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => esc_html__('Upload a background image for the section box.', 'vigeo'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Section Items', 'vigeo'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Section Title 1', 'vigeo'),
                        'description' => esc_html__('Add your section description here.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Section Title 2', 'vigeo'),
                        'description' => esc_html__('Add your section description here.', 'vigeo'),
                    ],
                    [
                        'title' => esc_html__('Section Title 3', 'vigeo'),
                        'description' => esc_html__('Add your section description here.', 'vigeo'),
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
        $columns = intval($settings['columns'] ?? 3);

        if (empty($items)) {
            echo '<p>' . esc_html__('No items added.', 'vigeo') . '</p>';
            return;
        }

        ?>
<div class="vigeo-section-box-wrapper">
    <div class="vigeo-section-box-grid" style="grid-template-columns: repeat(<?php echo esc_attr($columns); ?>, 1fr);">
        <?php foreach ($items as $item) : 
                    $title = $item['title'] ?? '';
                    $description = $item['description'] ?? '';
                    $background_image = isset($item['background_image']['url']) ? $item['background_image']['url'] : '';
                ?>
        <div class="vigeo-section-box" <?php if (!empty($background_image)) : ?>
            style="background-image: url('<?php echo esc_url($background_image); ?>');" <?php endif; ?>>
            <div class="vigeo-section-box-content">
                <?php if (!empty($title)) : ?>
                <h2 class="vigeo-section-box-title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if (!empty($description)) : ?>
                <div class="vigeo-section-box-description vigeo-default-list"><?php echo wp_kses_post($description); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.vigeo-section-box-wrapper {
    width: 100%;
}

.vigeo-section-box-grid {
    display: grid;
    gap: 30px;
    width: 100%;
}

.vigeo-section-box {
    background-color: #F9F6FF;
    border-radius: 8px;
    padding: 40px 60px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    width: 100%;
    min-height: 200px;
}

.vigeo-section-box-content {
    position: relative;
    z-index: 1;
}

.vigeo-section-box-title {
    font-family: Poppins;
    font-weight: 600;
    font-style: normal;
    font-size: 36px;
    line-height: 50px;
    letter-spacing: 0%;
    vertical-align: middle;
    text-transform: capitalize;
    color: #2A153C;
    margin: 0 0 15px 0;
}

.vigeo-section-box-description {
    font-family: Poppins;
    font-weight: 400;
    font-style: normal;
    font-size: 16px;
    line-height: 24px;
    letter-spacing: 0%;
    color: #545555;
}

.vigeo-section-box-description p:last-child {
    margin-bottom: 0;
}

.vigeo-default-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
}



.vigeo-section-box-description.vigeo-default-list ul li {
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 992px) {
    .vigeo-section-box-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 576px) {
    .vigeo-section-box-grid {
        grid-template-columns: 1fr !important;
    }

    .vigeo-section-box {
        padding: 30px 20px;
    }

    .vigeo-section-box-title {
        font-size: 28px;
        line-height: 38px;
    }
}
</style>
<?php
    }
}