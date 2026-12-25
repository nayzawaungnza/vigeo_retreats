<?php
/**
 * Vigeo Destination Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Destination Widget Class
 */
class Vigeo_Destination_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_destination';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Destination', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-post';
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
        return ['destination', 'post', 'latest', 'vigeo'];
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

        // Select Destination
        $this->add_control(
            'select_destination',
            [
                'label' => esc_html__('Select Destination', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_destination_options(),
                'default' => '',
                'description' => esc_html__('Select a destination to display. Leave empty to show the latest.', 'vigeo'),
            ]
        );

        // Show Title
        $this->add_control(
            'show_title',
            [
                'label' => esc_html__('Show Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Show Featured Image
        $this->add_control(
            'show_featured_image',
            [
                'label' => esc_html__('Show Featured Image', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Show Content
        $this->add_control(
            'show_content',
            [
                'label' => esc_html__('Show Content', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Show View Details Button
        $this->add_control(
            'show_view_details_btn',
            [
                'label' => esc_html__('Show View Details Button', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // View Details Button Text
        $this->add_control(
            'view_details_text',
            [
                'label' => esc_html__('View Details Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('View Details', 'vigeo'),
                'condition' => [
                    'show_view_details_btn' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get destination options for select control
     */
    protected function get_destination_options()
    {
        $args = [
            'post_type' => 'destination',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        $posts = get_posts($args);
        $options = ['' => esc_html__('Latest Destination (Auto)', 'vigeo')];

        if (!empty($posts)) {
            foreach ($posts as $post) {
                $options[$post->ID] = $post->post_title;
            }
        }

        return $options;
    }

    /**
     * Get destination post
     */
    protected function get_destination_post($specific_id = '')
    {
        $post_id = 0;

        // If specific destination is selected
        if (!empty($specific_id)) {
            $post_id = $specific_id;
        } else {
            // Get the latest destination post
            $args = [
                'post_type' => 'destination',
                'posts_per_page' => 1,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
            ];

            $posts = get_posts($args);
            if (!empty($posts)) {
                $post_id = $posts[0]->ID;
            }
        }

        if ($post_id) {
            return get_post($post_id);
        }

        return null;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $select_destination = $settings['select_destination'] ?? '';
        $show_title = $settings['show_title'] ?? 'yes';
        $show_featured_image = $settings['show_featured_image'] ?? 'yes';
        $show_content = $settings['show_content'] ?? 'yes';
        $show_view_details_btn = $settings['show_view_details_btn'] ?? 'yes';
        $view_details_text = $settings['view_details_text'] ?? esc_html__('View Details', 'vigeo');

        // Get destination post
        $destination_post = $this->get_destination_post($select_destination);

        if (!$destination_post) {
            echo '<p>' . esc_html__('No destination found.', 'vigeo') . '</p>';
            return;
        }

        $image_url = get_the_post_thumbnail_url($destination_post->ID, 'large');
        $content = $destination_post->post_content;

        ?>
<div class="vigeo-destination-wrapper">
    <div class="vigeo-destination-card">
        <?php if ($show_featured_image === 'yes' && $image_url) : ?>
        <div class="vigeo-destination-image">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($destination_post->post_title); ?>">
        </div>
        <?php endif; ?>

        <div class="vigeo-destination-content">
            <?php if ($show_title === 'yes') : ?>
            <h2 class="vigeo-destination-title">
                <?php echo esc_html($destination_post->post_title); ?>
            </h2>
            <?php endif; ?>

            <?php if ($show_content === 'yes') : ?>
            <div class="vigeo-destination-body">
                <?php 
                    // Render Elementor content if available, otherwise display plain content
                    if (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->db->is_built_with_elementor($destination_post->ID)) {
                        echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($destination_post->ID);
                    } else {
                        echo wp_kses_post($content);
                    }
                ?>
            </div>
            <?php endif; ?>

            <?php if ($show_view_details_btn === 'yes') : ?>
            <div class="vigeo-destination-footer">
                <a href="<?php echo esc_url(get_permalink($destination_post->ID)); ?>" class="vigeo-destination-btn">
                    <?php echo esc_html($view_details_text); ?>
                    <span>&#8594;</span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.vigeo-destination-wrapper {
    width: 100%;
    max-width: 100%;
}

.vigeo-destination-card {
    background: #FFFFFF;
    border: 0px solid #EBE9F0;
    border-radius: 0px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.vigeo-destination-card:hover {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0);
}

.vigeo-destination-image {
    width: 100%;
    overflow: hidden;
    position: relative;
}

.vigeo-destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.vigeo-destination-card:hover .vigeo-destination-image img {
    transform: scale(1.01);
}

.vigeo-destination-content {
    padding: 0px;
}

.vigeo-destination-title {
    font-family: Poppins;
    font-weight: 600;
    font-size: 28px;
    color: #2A153C;
    margin-bottom: 15px;
}

.vigeo-destination-body {
    font-family: Poppins;
    font-weight: 400;
    color: #545555;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 0px;
}

.vigeo-destination-body p:last-child {
    margin-bottom: 0;
}

.vigeo-destination-footer {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 0px solid #F0EEF5;
}

.vigeo-destination-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 30px;
    background: #2A153C;
    color: #FFFFFF;
    font-family: Poppins;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.vigeo-destination-btn:hover {
    background: #9F92BF;
    color: #FFFFFF;
    gap: 15px;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(159, 146, 191, 0.3);
}

.vigeo-destination-btn span {
    font-size: 20px;
    transition: transform 0.3s ease;
}

.vigeo-destination-btn:hover span {
    transform: translateX(1px);
}
</style>
<?php
    }
}