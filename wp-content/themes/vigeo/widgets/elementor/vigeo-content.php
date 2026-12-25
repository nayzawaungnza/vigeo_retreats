<?php
/**
 * Vigeo Content Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Content Widget Class
 */
class Vigeo_Content_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_content';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Content', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-text-area';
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
        return ['content', 'overview', 'read more', 'toggle', 'vigeo'];
    }

    /**
     * Get script dependencies.
     *
     * @return array Script dependencies.
     */
    public function get_script_depends()
    {
        return ['jquery'];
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

        // Overview Content (WYSIWYG)
        $this->add_control(
            'overview_content',
            [
                'label' => esc_html__('Overview', 'vigeo'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<p>' . esc_html__('Add your overview content here. This is the first paragraph.', 'vigeo') . '</p>
<p>' . esc_html__('This is the second paragraph of your overview.', 'vigeo') . '</p>
<p>' . esc_html__('This is the third paragraph. It will be hidden initially.', 'vigeo') . '</p>
<p>' . esc_html__('This is the fourth paragraph. It will also be hidden initially.', 'vigeo') . '</p>',
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->end_controls_section();

        // Settings Section
        $this->start_controls_section(
            'settings_section',
            [
                'label' => esc_html__('Settings', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Initial Visible Paragraphs
        $this->add_control(
            'visible_paragraphs',
            [
                'label' => esc_html__('Initial Visible Paragraphs', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 2,
                'min' => 1,
                'max' => 10,
                'description' => esc_html__('Number of paragraphs to show initially.', 'vigeo'),
            ]
        );

        // See More Button Text
        $this->add_control(
            'see_more_text',
            [
                'label' => esc_html__('See More Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('See More', 'vigeo'),
                'label_block' => true,
            ]
        );

        // See Less Button Text
        $this->add_control(
            'see_less_text',
            [
                'label' => esc_html__('See Less Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('See Less', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Animation Speed
        $this->add_control(
            'animation_speed',
            [
                'label' => esc_html__('Animation Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 400,
                'min' => 100,
                'max' => 1000,
                'step' => 50,
                'description' => esc_html__('Duration of the slide animation in milliseconds.', 'vigeo'),
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Split content into paragraphs.
     *
     * @param string $content The HTML content.
     * @return array Array of paragraph HTML strings.
     */
    protected function split_into_paragraphs($content)
    {
        // Clean up content
        $content = wpautop($content);

        // Use regex to find paragraph tags
        preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $content, $matches);

        $paragraphs = [];

        if (!empty($matches[0])) {
            foreach ($matches[0] as $paragraph) {
                $paragraphs[] = $paragraph;
            }
        }

        // If no paragraphs found, treat content as a single paragraph
        if (empty($paragraphs) && !empty($content)) {
            $paragraphs[] = '<p>' . $content . '</p>';
        }

        return $paragraphs;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $overview_content = $settings['overview_content'] ?? '';
        $visible_paragraphs = intval($settings['visible_paragraphs'] ?? 2);
        $see_more_text = $settings['see_more_text'] ?? esc_html__('See More', 'vigeo');
        $see_less_text = $settings['see_less_text'] ?? esc_html__('See Less', 'vigeo');
        $animation_speed = intval($settings['animation_speed'] ?? 400);

        if (empty($overview_content)) {
            echo '<p>' . esc_html__('No content added.', 'vigeo') . '</p>';
            return;
        }

        // Split content into paragraphs
        $paragraphs = $this->split_into_paragraphs($overview_content);
        $total_paragraphs = count($paragraphs);

        // Determine if we need to show the toggle button
        $show_toggle = $total_paragraphs > $visible_paragraphs;

        // Split paragraphs into visible and hidden
        $visible_paragraphs_list = array_slice($paragraphs, 0, $visible_paragraphs);
        $hidden_paragraphs_list = array_slice($paragraphs, $visible_paragraphs);

        // Generate unique widget ID for multiple instances
        $widget_id = 'vigeo-overview-' . $this->get_id();

        ?>
<div class="vigeo-overview-wrapper" id="<?php echo esc_attr($widget_id); ?>">
    <div class="vigeo-overview-content">
        <?php if (!empty($visible_paragraphs_list)) : ?>
        <div class="vigeo-overview-visible">
            <?php foreach ($visible_paragraphs_list as $paragraph) : ?>
            <?php echo wp_kses_post($paragraph); ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($show_toggle && !empty($hidden_paragraphs_list)) : ?>
        <div class="vigeo-overview-hidden" style="display: none; overflow: hidden;">
            <?php foreach ($hidden_paragraphs_list as $paragraph) : ?>
            <?php echo wp_kses_post($paragraph); ?>
            <?php endforeach; ?>
        </div>
        <div class="vigeo-overview-toggle">
            <button class="vigeo-overview-btn" data-state="hidden"
                data-speed="<?php echo esc_attr($animation_speed); ?>">
                <span class="vigeo-overview-btn-text"><?php echo esc_html($see_more_text); ?></span><i
                    class="far fa-angle-down"></i>
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Vigeo Overview Styles */
.vigeo-overview-wrapper {
    width: 100%;
    max-width: 100%;
}

.vigeo-overview-content {
    width: 100%;
}

.vigeo-overview-content p {
    margin-bottom: 5px;
    text-align: justify;
    font-family: Poppins;
    font-weight: 400;
    font-size: 18px;
    line-height: 26px;
    letter-spacing: 0%;
    color: #545555;
}

.vigeo-overview-visible {
    width: 100%;
}

.vigeo-overview-hidden {
    width: 100%;
    overflow: hidden;
}

.vigeo-overview-toggle {
    margin-top: 5px;
}

.vigeo-overview-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 0px;
    background: #9F92BF00;
    color: #545555;
    border: none;
    border-radius: 8px;
    font-family: Poppins;
    font-weight: 400;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.3s ease;
    gap: 5px;
}

.vigeo-overview-btn i {
    margin-top: 3px;
}

.vigeo-overview-btn:hover {
    background: #2A153C00;
    color: #545555;
}

.vigeo-overview-btn:focus {
    outline: 2px solid #2A153C00;
    outline-offset: 2px;
}

.vigeo-overview-btn .vigeo-overview-btn-text {
    display: inline-block;
}

/* Responsive */
@media (max-width: 576px) {
    .vigeo-overview-btn {

        font-size: 14px;
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
(function($) {
    'use strict';

    $(document).ready(function() {
        // Use the specific widget ID to target only this instance
        var widgetId = '<?php echo esc_js($widget_id); ?>';
        var container = $('#' + widgetId);

        if (!container.length) {
            return;
        }

        var hiddenContent = container.find('.vigeo-overview-hidden');
        var toggleBtn = container.find('.vigeo-overview-btn');

        // If there's no toggle button or hidden content, exit
        if (!toggleBtn.length || !hiddenContent.length) {
            return;
        }

        var btnText = toggleBtn.find('.vigeo-overview-btn-text');
        var speed = parseInt(toggleBtn.data('speed')) || 400;
        var isOpen = false;

        // Store initial height for animation
        hiddenContent.css({
            'height': '0',
            'display': 'block',
            'overflow': 'hidden'
        });

        // Toggle button click handler
        toggleBtn.on('click', function(e) {
            e.preventDefault();

            if (isOpen) {
                // Slide up to collapse
                var currentHeight = hiddenContent.outerHeight();
                hiddenContent.css('height', currentHeight + 'px');

                setTimeout(function() {
                    hiddenContent.css('height', '0');
                }, 10);

                // Update button text
                btnText.text('<?php echo esc_js($see_more_text); ?>');
                toggleBtn.data('state', 'hidden');
                isOpen = false;
            } else {
                // Slide down to expand
                var height = hiddenContent[0].scrollHeight;
                hiddenContent.css('height', '0');

                setTimeout(function() {
                    hiddenContent.css('height', height + 'px');
                }, 10);

                // Update button text
                btnText.text('<?php echo esc_js($see_less_text); ?>');
                toggleBtn.data('state', 'visible');
                isOpen = true;
            }
        });

        // Handle transition end to clean up inline styles
        hiddenContent.on('transitionend', function(e) {
            if (e.propertyName === 'height') {
                var currentHeight = parseInt(hiddenContent.css('height'));
                var scrollHeight = hiddenContent[0].scrollHeight;

                if (currentHeight === scrollHeight) {
                    hiddenContent.css('height', 'auto');
                }
            }
        });

        // Set initial state if content should be hidden
        if (toggleBtn.data('state') === 'hidden') {
            hiddenContent.css({
                'height': '0',
                'display': 'block',
                'overflow': 'hidden'
            });
        }
    });

})(jQuery);
</script>
<?php
    }
}