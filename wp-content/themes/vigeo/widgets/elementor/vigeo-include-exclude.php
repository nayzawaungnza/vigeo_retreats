<?php
/**
 * Vigeo Include Exclude Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Include Exclude Widget Class
 */
class Vigeo_Include_Exclude_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_include_exclude';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Include Exclude', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-checklist';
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
        return ['include', 'exclude', 'retreat', 'checklist', 'vigeo'];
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

        // Include Section
        $this->start_controls_section(
            'include_section',
            [
                'label' => esc_html__('Include', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Include Title
        $this->add_control(
            'include_title',
            [
                'label' => esc_html__('Include Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Included In Retreat', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Include Content (WYSIWYG)
        $this->add_control(
            'include_content',
            [
                'label' => esc_html__('Include Content', 'vigeo'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<ul class="retreat-list included">
                    <li>Airport Pickup &amp; Drop-Off</li>
                    <li>7 Nights At Kapuhala Luxury Resort</li>
                    <li>3 Delicious Vegan Meals Per Day</li>
                    <li>Water, Tea, Coffee Served Throughout The Day</li>
                    <li>Daily Yoga Classes</li>
                    <li>Private Wellness Consultation</li>
                    <li>Guided Meditation Sessions</li>
                    <li>Nature Excursions</li>
                </ul>',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // Exclude Section
        $this->start_controls_section(
            'exclude_section',
            [
                'label' => esc_html__('Exclude', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Exclude Title
        $this->add_control(
            'exclude_title',
            [
                'label' => esc_html__('Exclude Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Not Included In Retreat', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Exclude Content (WYSIWYG)
        $this->add_control(
            'exclude_content',
            [
                'label' => esc_html__('Exclude Content', 'vigeo'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => '<ul class="retreat-list excluded">
                    <li>Travel Insurance</li>
                    <li>Visa Fee</li>
                    <li>Additional Treatments (Private Sessions &amp; Massage Treatments)</li>
                    <li>Additional Activities Not Included In The Itinerary</li>
                    <li>Flights Costs</li>
                    <li>Airport Transfers Outside Designated Times</li>
                    <li>Personal Expenses</li>
                </ul>',
                'label_block' => true,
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

        // Items Per Column
        $this->add_control(
            'items_per_column',
            [
                'label' => esc_html__('Items Per Column', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5,
                'min' => 1,
                'max' => 20,
                'description' => esc_html__('Number of items to show initially per column.', 'vigeo'),
            ]
        );

        // View More Button Text
        $this->add_control(
            'view_more_text',
            [
                'label' => esc_html__('View More Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('View More', 'vigeo'),
                'label_block' => true,
            ]
        );

        // View Less Button Text
        $this->add_control(
            'view_less_text',
            [
                'label' => esc_html__('View Less Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('View Less', 'vigeo'),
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
     * Extract list items from content.
     *
     * @param string $content The HTML content.
     * @return array Array of list item HTML strings.
     */
    protected function extract_list_items($content)
    {
        $items = [];

        // Try to find li tags
        preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $content, $matches);

        if (!empty($matches[0])) {
            foreach ($matches[0] as $item) {
                $items[] = $item;
            }
        } else {
            // If no li tags found, try to find p tags
            preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $content, $p_matches);
            if (!empty($p_matches[0])) {
                foreach ($p_matches[0] as $item) {
                    $items[] = '<li>' . strip_tags($item) . '</li>';
                }
            }
        }

        return $items;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $include_title = $settings['include_title'] ?? esc_html__('Included In Retreat', 'vigeo');
        $include_content = $settings['include_content'] ?? '';
        $exclude_title = $settings['exclude_title'] ?? esc_html__('Not Included In Retreat', 'vigeo');
        $exclude_content = $settings['exclude_content'] ?? '';
        $items_per_column = intval($settings['items_per_column'] ?? 5);
        $view_more_text = $settings['view_more_text'] ?? esc_html__('View More', 'vigeo');
        $view_less_text = $settings['view_less_text'] ?? esc_html__('View Less', 'vigeo');
        $animation_speed = intval($settings['animation_speed'] ?? 400);

        // Extract list items
        $include_items = $this->extract_list_items($include_content);
        $exclude_items = $this->extract_list_items($exclude_content);

        // Determine if we need to show toggle button
        $show_toggle = (count($include_items) > $items_per_column) || (count($exclude_items) > $items_per_column);

        // Split items into visible and hidden
        $include_visible = array_slice($include_items, 0, $items_per_column);
        $include_hidden = array_slice($include_items, $items_per_column);
        $exclude_visible = array_slice($exclude_items, 0, $items_per_column);
        $exclude_hidden = array_slice($exclude_items, $items_per_column);

        // Get list wrapper (ul or ol)
        preg_match('/<(ul|ol)[^>]*>/i', $include_content, $list_tag_match);
        $list_tag = !empty($list_tag_match[0]) ? $list_tag_match[0] : '<ul>';
        $list_close_tag = '</ul>';

        if (strpos($list_tag, 'ol') !== false) {
            $list_close_tag = '</ol>';
        }

        ?>
<section class="retreat-info" id="vigeo-include-exclude-<?php echo esc_attr($widget_id); ?>">
    <div class="retreat-box">
        <!-- Include Column -->
        <div class="retreat-column">
            <h2><?php echo esc_html($include_title); ?></h2>
            <div class="retreat-list-wrapper retreat-list-include">
                <?php if (!empty($include_visible)) : ?>
                <div class="retreat-list-container include-visible">
                    <?php echo wp_kses_post($list_tag); ?>
                    <?php foreach ($include_visible as $item) : ?>
                    <?php echo wp_kses_post($item); ?>
                    <?php endforeach; ?>
                    <?php echo wp_kses_post($list_close_tag); ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($include_hidden)) : ?>
                <div class="retreat-list-container include-hidden" style="display: none; overflow: hidden;">
                    <?php echo wp_kses_post($list_tag); ?>
                    <?php foreach ($include_hidden as $item) : ?>
                    <?php echo wp_kses_post($item); ?>
                    <?php endforeach; ?>
                    <?php echo wp_kses_post($list_close_tag); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Exclude Column -->
        <div class="retreat-column">
            <h2><?php echo esc_html($exclude_title); ?></h2>
            <div class="retreat-list-wrapper retreat-list-exclude">
                <?php if (!empty($exclude_visible)) : ?>
                <div class="retreat-list-container exclude-visible">
                    <?php echo wp_kses_post($list_tag); ?>
                    <?php foreach ($exclude_visible as $item) : ?>
                    <?php echo wp_kses_post($item); ?>
                    <?php endforeach; ?>
                    <?php echo wp_kses_post($list_close_tag); ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($exclude_hidden)) : ?>
                <div class="retreat-list-container exclude-hidden" style="display: none; overflow: hidden;">
                    <?php echo wp_kses_post($list_tag); ?>
                    <?php foreach ($exclude_hidden as $item) : ?>
                    <?php echo wp_kses_post($item); ?>
                    <?php endforeach; ?>
                    <?php echo wp_kses_post($list_close_tag); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($show_toggle) : ?>
    <button class="view-more" data-state="hidden" data-speed="<?php echo esc_attr($animation_speed); ?>">
        <span class="view-more-text"><?php echo esc_html($view_more_text); ?></span>
        <svg width="18" height="10" viewBox="0 0 18 10" fill="none">
            <path d="M1 1L9 9L17 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
    </button>
    <?php endif; ?>
</section>

<style>
.retreat-info {
    margin: 80px auto;
    padding: 0 20px;
    width: 100%;
}

.retreat-box {
    background: #fff;
    border: 0px solid #ece9ff;
    border-radius: 5px;
    padding: 30px 50px;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    position: relative;
    box-shadow: 0px 4px 34px 0px #6C718B45;
}

.retreat-column h2 {
    font-family: Poppins;
    font-weight: 600;
    font-size: 40px;
    line-height: 54px;
    letter-spacing: 0%;
    vertical-align: middle;
    text-transform: capitalize;
    color: #2A153C;
}

.retreat-list-wrapper ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.retreat-list-wrapper ul li {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 28px;
    font-family: Poppins;
    font-weight: 400;
    font-size: 18px;
    line-height: 26px;
    letter-spacing: 0%;
    text-transform: capitalize;
    color: #545555;

}

.retreat-list-include ul li::before,
.retreat-list-exclude ul li::before {
    content: "";
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

/* Include List Styles */
.retreat-list-include ul li::before {
    content: "\f058";
    color: #46b04b;
    font-family: "Font Awesome 5 Pro";
}

/* Exclude List Styles */
.retreat-list-exclude ul li::before {
    content: "\f057";
    color: #ff2e2e;
    font-family: "Font Awesome 5 Pro";
}

/* View More Button */
.view-more {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 25px auto 0;
    background: none;
    border: none;
    color: #545555;
    cursor: pointer;
    transition: 0.3s;
    font-family: Poppins;
    font-weight: 400;
    font-size: 18px;
    line-height: 26px;
    letter-spacing: 0%;
    text-align: center;
    text-transform: capitalize;

}

.view-more:hover {
    color: #2A153C;
}

.view-more svg {
    transition: 0.3s;
}

.view-more:hover svg {
    transform: translateY(2px);
}

.view-more.active svg {
    transform: rotate(180deg);
}

.view-more.active:hover svg {
    transform: rotate(180deg) translateY(2px);
}

/* Responsive */
@media (max-width: 991px) {
    .retreat-box {
        grid-template-columns: 1fr;
        padding: 50px 40px;
        gap: 60px;
    }

    .retreat-column h2 {
        font-size: 38px;
    }

    .retreat-list li {
        font-size: 18px;
    }
}

@media (max-width: 576px) {
    .retreat-info {
        margin: 40px auto;
        padding: 0 15px;
    }

    .retreat-box {
        padding: 30px 20px;
        gap: 40px;
        border-width: 6px;
    }

    .retreat-column h2 {
        font-size: 28px;
        margin-bottom: 25px;
    }

    .retreat-list li {
        font-size: 16px;
        gap: 14px;
        margin-bottom: 18px;
    }

    .retreat-list li::before {
        width: 28px;
        height: 28px;
        font-size: 14px;
    }

    .view-more {
        font-size: 18px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var container = $('#vigeo-include-exclude-' + widgetId);

    if (!container.length) {
        return;
    }

    var toggleBtn = container.find('.view-more');

    if (!toggleBtn.length) {
        return;
    }

    var includeHidden = container.find('.include-hidden');
    var excludeHidden = container.find('.exclude-hidden');
    var btnText = toggleBtn.find('.view-more-text');
    var speed = parseInt(toggleBtn.data('speed')) || 400;
    var isOpen = false;

    // Initial state
    if (includeHidden.length) {
        includeHidden.css({
            'height': '0',
            'display': 'block',
            'overflow': 'hidden'
        });
    }

    if (excludeHidden.length) {
        excludeHidden.css({
            'height': '0',
            'display': 'block',
            'overflow': 'hidden'
        });
    }

    // Toggle button click handler
    toggleBtn.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var hiddenItems = container.find('.include-hidden, .exclude-hidden');
        var visibleItems = container.find('.include-visible, .exclude-visible');

        if (isOpen) {
            // Collapse
            hiddenItems.each(function() {
                var $this = $(this);
                var currentHeight = $this.outerHeight();
                $this.css('height', currentHeight + 'px');

                setTimeout(function() {
                    $this.css('height', '0');
                }, 10);
            });

            btnText.text('<?php echo esc_js($view_more_text); ?>');
            toggleBtn.removeClass('active');
            isOpen = false;
        } else {
            // Expand
            hiddenItems.each(function() {
                var $this = $(this);
                var height = $this[0].scrollHeight;
                $this.css('height', '0');

                setTimeout(function() {
                    $this.css('height', height + 'px');
                }, 10);
            });

            btnText.text('<?php echo esc_js($view_less_text); ?>');
            toggleBtn.addClass('active');
            isOpen = true;
        }
    });

    // Handle transition end to clean up inline styles
    container.find('.include-hidden, .exclude-hidden').on('transitionend', function(e) {
        if (e.propertyName === 'height') {
            var $this = $(this);
            var currentHeight = parseInt($this.css('height'));
            var scrollHeight = $this[0].scrollHeight;

            if (currentHeight === scrollHeight) {
                $this.css('height', 'auto');
            }
        }
    });
});
</script>
<?php
    }
}