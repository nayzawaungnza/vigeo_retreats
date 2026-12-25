<?php
/**
 * Vigeo Destinations Search Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Destinations Search Widget Class
 */
class Vigeo_Destinations_Search_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_destinations_search';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Destinations Search', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-search';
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
        return ['destinations', 'search', 'select', 'dropdown', 'vigeo'];
    }

    /**
     * Get script dependencies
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
        $this->add_control(
            'search_title',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Search Destination',
                'placeholder' => esc_html__( 'Enter title', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'You can use HTML tags like &lt;span&gt;, &lt;br&gt;, &lt;strong&gt;, etc.', 'vigeo' ),
            ]
        );

        // View All Link
        $this->add_control(
            'view_all_link',
            [
                'label' => esc_html__('View All Link', 'vigeo'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'vigeo'),
                'default' => [
                    'url' => '',
                ],
                'label_block' => true,
                'description' => esc_html__('Enter the URL for the "View All" option.', 'vigeo'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // View All Label
        $this->add_control(
            'view_all_label',
            [
                'label' => esc_html__('View All Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('View All', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Filter Submit Text
        $this->add_control(
            'filter_submit_text',
            [
                'label' => esc_html__('Search Button Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Search', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Placeholder Text
        $this->add_control(
            'placeholder_text',
            [
                'label' => esc_html__('Placeholder Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Select Destination', 'vigeo'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get destination posts
     */
    protected function get_destination_posts()
    {
        $args = [
            'post_type' => 'destination',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        $posts = get_posts($args);
        return $posts;
    }

    /**
     * Get destination title by ID
     */
    protected function get_destination_title($post_id)
    {
        $post = get_post($post_id);
        if ($post && $post->post_type === 'destination') {
            return $post->post_title;
        }
        return '';
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $current_post_id = get_the_ID();

        $search_title = $settings['search_title'] ?? '';
        $view_all_link = $settings['view_all_link'] ?? '';
        $view_all_label = $settings['view_all_label'] ?? esc_html__('View All', 'vigeo');
        $filter_submit_text = $settings['filter_submit_text'] ?? esc_html__('Search', 'vigeo');
        $placeholder_text = $settings['placeholder_text'] ?? esc_html__('Select Destination', 'vigeo');

        $destinations = $this->get_destination_posts();
        $view_all_url = isset($view_all_link['url']) ? $view_all_link['url'] : '';

        // Check if current page is a destination post and get its title
        $current_destination_title = '';
        $is_destination_page = false;
        
        if ($current_post_id) {
            $post = get_post($current_post_id);
            if ($post && $post->post_type === 'destination') {
                $is_destination_page = true;
                $current_destination_title = $post->post_title;
            }
        }

        // Determine the text to display on the button
        $selected_text = $placeholder_text;
        if ($is_destination_page && !empty($current_destination_title)) {
            $selected_text = $current_destination_title;
        }

        // Check if View All is selected via URL parameter
        if (isset($_GET['view']) && $_GET['view'] === 'all') {
            $selected_text = $view_all_label;
        }
        ?>
<div class="vigeo-destinations-search-wrapper">
    <?php if ( ! empty( $search_title ) ) : ?>
    <h3 class="vigeo-search-title "><?php echo wp_kses_post( $search_title ); ?></h3>
    <?php endif; ?>
    <div class="vigeo-destinations-filter">
        <div class="vigeo-filter-group">
            <div class="vigeo-select-field-group">
                <div class="vigeo-select-field">
                    <button type="button" class="vigeo-select-btn"
                        id="vigeo-select-btn-<?php echo esc_attr($widget_id); ?>">
                        <span class="vigeo-text" id="vigeo-selected-text-<?php echo esc_attr($widget_id); ?>">
                            <?php echo esc_html($selected_text); ?>
                        </span>
                        <span>
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-arrow-down.svg"
                                alt="arrow-down">
                        </span>
                    </button>
                    <div class="vigeo-select-dropdown" id="vigeo-select-dropdown-<?php echo esc_attr($widget_id); ?>">
                        <?php if (!empty($view_all_url)) : ?>
                        <label class="vigeo-option">
                            <input type="radio" name="destination_<?php echo esc_attr($widget_id); ?>"
                                class="vigeo-destination-radio" value="view-all"
                                <?php echo (isset($_GET['view']) && $_GET['view'] === 'all') ? 'checked' : ''; ?> hidden>
                            <span><?php echo esc_html($view_all_label); ?></span>
                        </label>
                        <?php endif; ?>

                        <?php if (!empty($destinations)) : ?>
                        <?php foreach ($destinations as $destination) : 
                                    $selected = ($current_post_id == $destination->ID) ? 'checked' : '';
                                ?>
                        <label class="vigeo-option">
                            <input type="radio" name="destination_<?php echo esc_attr($widget_id); ?>"
                                class="vigeo-destination-radio" value="<?php echo esc_attr($destination->ID); ?>"
                                <?php echo $selected; ?> hidden>
                            <span><?php echo esc_html($destination->post_title); ?></span>
                        </label>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="vigeo-filter-group vigeo-filter-submit-wrap">
            <button type="submit" class="vigeo-filter-submit"
                id="vigeo-destination-search-btn-<?php echo esc_attr($widget_id); ?>">
                <?php echo esc_html($filter_submit_text); ?>
                <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-search-magnify-glass.svg"
                    alt="icon-search-magnify-glass">
            </button>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var selectBtn = $('#vigeo-select-btn-' + widgetId);
    var selectDropdown = $('#vigeo-select-dropdown-' + widgetId);
    var selectedText = $('#vigeo-selected-text-' + widgetId);
    var searchBtn = $('#vigeo-destination-search-btn-' + widgetId);
    var radioButtons = selectDropdown.find('.vigeo-destination-radio');
    var viewAllUrl = '<?php echo esc_js($view_all_url); ?>';
    var placeholderText = '<?php echo esc_js($placeholder_text); ?>';
    var viewAllLabel = '<?php echo esc_js($view_all_label); ?>';
    var currentPostId = '<?php echo esc_js($current_post_id); ?>';
    var isDestinationPage = <?php echo $is_destination_page ? 'true' : 'false'; ?>;
    var currentDestinationTitle = '<?php echo esc_js($current_destination_title); ?>';

    // Set initial text based on current page
    if (isDestinationPage && currentDestinationTitle) {
        selectedText.text(currentDestinationTitle);
        // Check the corresponding radio button
        radioButtons.each(function() {
            if ($(this).val() == currentPostId) {
                $(this).prop('checked', true);
            }
        });
    } else if (window.location.href.indexOf('view=all') !== -1) {
        selectedText.text(viewAllLabel);
        radioButtons.each(function() {
            if ($(this).val() === 'view-all') {
                $(this).prop('checked', true);
            }
        });
    }

    // Toggle dropdown
    selectBtn.on('click', function(e) {
        e.stopPropagation();
        selectDropdown.toggleClass('open');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.vigeo-select-field').length) {
            selectDropdown.removeClass('open');
        }
    });

    // Handle radio button selection
    radioButtons.on('change', function() {
        var selectedValue = $(this).val();
        var selectedLabel = $(this).siblings('span').text();

        if (selectedValue === 'view-all') {
            selectedText.text(viewAllLabel);
        } else {
            selectedText.text(selectedLabel);
        }

        selectDropdown.removeClass('open');
    });

    // Search button click
    searchBtn.on('click', function(e) {
        e.preventDefault();
        handleSelection();
    });

    // Enter key on dropdown
    selectDropdown.on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            handleSelection();
        }
    });

    function handleSelection() {
        var selectedRadio = radioButtons.filter(':checked');

        if (!selectedRadio.length) {
            // Highlight the button to show error
            selectBtn.css('border-color', '#dc3545');
            setTimeout(function() {
                selectBtn.css('border-color', '');
            }, 2000);
            return false;
        }

        var selectedValue = selectedRadio.val();

        if (selectedValue === 'view-all') {
            if (viewAllUrl) {
                // Add view=all parameter to URL
                var url = viewAllUrl;
                if (url.indexOf('?') !== -1) {
                    url += '&view=all';
                } else {
                    url += '?view=all';
                }
                window.location.href = url;
            }
            return false;
        }

        // Redirect to the selected destination post
        var destinationUrl = '<?php echo esc_url(home_url('/')); ?>?p=' + selectedValue;
        window.location.href = destinationUrl;
        return false;
    }
});
</script>
<?php
    }
}