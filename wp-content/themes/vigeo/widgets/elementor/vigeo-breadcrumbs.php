<?php
/**
 * Vigeo Breadcrumb Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Breadcrumb Widget Class
 */
class Vigeo_Breadcrumb_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_breadcrumb';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Breadcrumb', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-breadcrumbs';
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
        return ['breadcrumb', 'breadcrumbs', 'navigation', 'vigeo'];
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

        // Use Built-in Breadcrumbs
        $this->add_control(
            'use_built_in',
            [
                'label' => esc_html__('Use Built-in Breadcrumbs', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
                'description' => esc_html__('Enable to use the theme\'s built-in breadcrumb function. Disable to create custom breadcrumbs.', 'vigeo'),
            ]
        );

        // Breadcrumb Classes (for built-in)
        $this->add_control(
            'breadcrumb_classes',
            [
                'label' => esc_html__('Breadcrumb Classes', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'breadcumb-menu text-white pt-1',
                'label_block' => true,
                'description' => esc_html__('Add custom classes to the breadcrumb list.', 'vigeo'),
                'condition' => [
                    'use_built_in' => 'yes',
                ],
            ]
        );

       

        // Breadcrumb Items Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_label',
            [
                'label' => esc_html__('Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Breadcrumb Item', 'vigeo'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'item_link',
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

        $repeater->add_control(
            'is_active',
            [
                'label' => esc_html__('Active Item', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'no',
                'description' => esc_html__('Mark as the current/active page.', 'vigeo'),
            ]
        );

        $this->add_control(
            'breadcrumb_items',
            [
                'label' => esc_html__('Breadcrumb Items', 'vigeo'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'item_label' => esc_html__('Home', 'vigeo'),
                        'item_link' => ['url' => home_url('/')],
                        'is_active' => 'no',
                    ],
                    [
                        'item_label' => esc_html__('Current Page', 'vigeo'),
                        'item_link' => ['url' => ''],
                        'is_active' => 'yes',
                    ],
                ],
                'title_field' => '{{{ item_label }}}',
                'condition' => [
                    'use_built_in' => '',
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

        $use_built_in = $settings['use_built_in'] ?? 'yes';
        $breadcrumb_classes = $settings['breadcrumb_classes'] ?? 'breadcumb-menu text-white pt-1';
        $breadcrumb_items = $settings['breadcrumb_items'] ?? [];

        ?>
<div class="container vigeo-breadcumb">
    <?php if ($use_built_in === 'yes') : ?>
    <?php 
            // Use the theme's built-in breadcrumb function
            if (function_exists('wellnez_breadcrumbs')) {
                wellnez_breadcrumbs(
                    array(
                        'breadcrumbs_classes' => $breadcrumb_classes,
                    )
                );
            } else {
                // Fallback if function doesn't exist
                echo '<ul class="' . esc_attr($breadcrumb_classes) . '">';
                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'vigeo') . '</a></li>';
                echo '<li>' . esc_html__('Page Title', 'vigeo') . '</li>';
                echo '</ul>';
            }
        ?>
    <?php else : ?>
    <?php if (!empty($breadcrumb_items)) : ?>
    <ul class="breadcumb-menu text-white pt-1">
        <?php foreach ($breadcrumb_items as $index => $item) : 
                        $label = $item['item_label'] ?? '';
                        $link = isset($item['item_link']['url']) ? $item['item_link']['url'] : '';
                        $is_active = $item['is_active'] ?? 'no';
                        $target = isset($item['item_link']['is_external']) && $item['item_link']['is_external'] ? '_blank' : '_self';
                    ?>
        <li class="<?php echo $is_active === 'yes' ? 'active' : ''; ?>">
            <?php if (!empty($link) && $is_active !== 'yes') : ?>
            <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>">
                <?php echo esc_html($label); ?>
            </a>
            <?php else : ?>
            <span><?php echo esc_html($label); ?></span>
            <?php endif; ?>

            <?php if ($index < count($breadcrumb_items) - 1) : ?>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php else : ?>
    <p><?php echo esc_html__('No breadcrumb items added.', 'vigeo'); ?></p>
    <?php endif; ?>
    <?php endif; ?>
</div>
<?php
    }
}