<?php
/**
 * Vigeo Destinations List Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Destinations List Widget Class
 */
class Vigeo_Destinations_List_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_destinations_list';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Destinations List', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-post-list';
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
        return ['destinations', 'list', 'filter', 'ajax', 'vigeo', 'service'];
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

        // Heading
        $this->add_control(
            'heading',
            [
                'label' => esc_html__('Heading', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Our Destinations', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Subheading
        $this->add_control(
            'subheading',
            [
                'label' => esc_html__('Subheading', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Find Your Perfect Retreat', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Description
        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Explore our curated selection of retreat destinations around the world.', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Filter Submit Text
        $this->add_control(
            'filter_submit_text',
            [
                'label' => esc_html__('Filter Submit Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Search', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Enable AJAX
        $this->add_control(
            'enable_ajax',
            [
                'label' => esc_html__('Enable AJAX Filter', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 50,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get destination terms from 'destinations' taxonomy
     */
    protected function get_destination_terms()
    {
        $terms = get_terms([
            'taxonomy' => 'destinations',
            'hide_empty' => false,
        ]);

        return !empty($terms) && !is_wp_error($terms) ? $terms : [];
    }

    /**
     * Get current post's related destinations (service posts)
     */
    protected function get_related_destinations($post_id)
    {
        $related = get_field('destinaions', $post_id);
        if (empty($related)) {
            return [];
        }

        if (!is_array($related)) {
            $related = [$related];
        }

        return $related;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $current_post_id = get_the_ID();

        $heading = $settings['heading'] ?? esc_html__('Our Destinations', 'vigeo');
        $subheading = $settings['subheading'] ?? esc_html__('Find Your Perfect Retreat', 'vigeo');
        $description = $settings['description'] ?? '';
        $filter_submit_text = $settings['filter_submit_text'] ?? esc_html__('Search', 'vigeo');
        $enable_ajax = $settings['enable_ajax'] ?? 'yes';
        $posts_per_page = $settings['posts_per_page'] ?? 6;

        // Get all destination terms for filter
        $all_terms = $this->get_destination_terms();

        // Get related destinations from current post (service post type)
        $related_destinations = $this->get_related_destinations($current_post_id);
        $related_post_ids = [];
        foreach ($related_destinations as $dest) {
            if (is_object($dest) && isset($dest->ID)) {
                $related_post_ids[] = $dest->ID;
            }
        }

        // Get selected filters from URL or POST
        $selected_types = [];
        if (isset($_POST['retreat_type']) && is_array($_POST['retreat_type'])) {
            $selected_types = array_map('sanitize_text_field', $_POST['retreat_type']);
        } elseif (isset($_GET['retreat_type']) && is_array($_GET['retreat_type'])) {
            $selected_types = array_map('sanitize_text_field', $_GET['retreat_type']);
        }

        // Build query args for service post type
        $args = [
            'post_type' => 'service',
            'posts_per_page' => $posts_per_page,
            'paged' => 1,
            'post_status' => 'publish',
        ];

        // If no filters selected, use related destinations
        if (empty($selected_types)) {
            if (!empty($related_post_ids)) {
                $args['post__in'] = $related_post_ids;
            }
        } else {
            // Filter by destinations taxonomy
            $args['tax_query'] = [
                [
                    'taxonomy' => 'destinations',
                    'field' => 'slug',
                    'terms' => $selected_types,
                ],
            ];
        }

        $query = new \WP_Query($args);
        ?>
<div class="vigeo-destinations-wrapper" id="vigeo-destinations-<?php echo esc_attr($widget_id); ?>">
    <div class="container">
        <!-- First Row: 50% Heading + 50% Filter -->
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <?php if (!empty($heading)): ?>
                <h2 class="vigeo-destinations-heading"><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if (!empty($subheading)): ?>
                <h3 class="vigeo-destinations-subheading"><?php echo esc_html($subheading); ?></h3>
                <?php endif; ?>
                <?php if (!empty($description)): ?>
                <p class="vigeo-destinations-description"><?php echo esc_html($description); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <form class="vigeo-destinations-filter" method="post" id="destinations-filter-form">
                    <div class="vigeo-filter-group">
                        <div class="vigeo-multiselect">
                            <button type="button" class="vigeo-multiselect-btn">
                                <span class="vigeo-text"><?php echo esc_html__('Select Destination', 'vigeo'); ?></span>
                                <span>
                                    <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-arrow-down.svg"
                                        alt="arrow-down">
                                </span>
                            </button>
                            <div class="vigeo-multiselect-dropdown">
                                <label class="vigeo-option">
                                    <input type="checkbox" class="vigeo-all" value="all">
                                    <span><?php echo esc_html__('View All', 'vigeo'); ?></span>
                                </label>
                                <?php foreach ($all_terms as $term) : ?>
                                <label class="vigeo-option">
                                    <input type="checkbox" name="retreat_type[]"
                                        value="<?php echo esc_attr($term->slug); ?>"
                                        <?php echo in_array($term->slug, $selected_types) ? 'checked' : ''; ?>>
                                    <span><?php echo esc_html($term->name); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="vigeo-filter-group vigeo-filter-submit-wrap">
                        <button type="submit" name="retreat_filter" value="1" class="vigeo-filter-submit">
                            <?php echo esc_html($filter_submit_text); ?>
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-search-magnify-glass.svg"
                                alt="icon-search-magnify-glass">
                        </button>
                        <?php if ($enable_ajax === 'yes') : ?>
                        <button type="reset" class="vigeo-filter-reset" style="display:none;">
                            <i class="fas fa-times"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Second Row: Destinations List -->
        <div class="row g-4" id="destinations-list-container">
            <?php if ($query->have_posts()) : ?>
            <?php while ($query->have_posts()) : $query->the_post(); 
                        $post_id = get_the_ID();
                        $image_url = get_the_post_thumbnail_url($post_id, 'large');
                        $excerpt = get_the_excerpt();
                        $destination_terms = wp_get_post_terms($post_id, 'destinations', array('fields' => 'names'));
                    ?>
            <div class="col-lg-4 col-md-6 destination-item">
                <div class="destination-card">
                    <?php if ($image_url) : ?>
                    <div class="destination-image">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <?php endif; ?>
                    <div class="destination-content">
                        <h3 class="destination-title">
                            <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
                        </h3>
                        <?php if (!empty($destination_terms)) : ?>
                        <div class="destination-tags">
                            <?php foreach ($destination_terms as $term) : ?>
                            <span class="destination-tag"><?php echo esc_html($term); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($excerpt)) : ?>
                        <p class="destination-excerpt"><?php echo esc_html($excerpt); ?></p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="destination-view-btn">
                            <?php echo esc_html__('View Details', 'vigeo'); ?>
                            <span>&#8594;</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
            <?php else : ?>
            <div class="col-12 text-center">
                <p class="no-destinations"><?php echo esc_html__('No destinations found.', 'vigeo'); ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Load More Button -->
        <?php if ($query->max_num_pages > 1) : ?>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <button class="vigeo-load-more-btn" id="load-more-destinations" data-page="1"
                    data-maxpages="<?php echo esc_attr($query->max_num_pages); ?>"
                    data-post-per-page="<?php echo esc_attr($posts_per_page); ?>"
                    data-widget-id="<?php echo esc_attr($widget_id); ?>">
                    <?php echo esc_html__('Load More', 'vigeo'); ?>
                </button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Destinations Styles */
.vigeo-destinations-heading {
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 40px;
    line-height: 1.2;
    margin-bottom: 10px;
}

.vigeo-destinations-subheading {
    font-family: Poppins;
    font-weight: 500;
    color: #9F92BF;
    font-size: 18px;
    margin-bottom: 15px;
}

.vigeo-destinations-description {
    font-family: Poppins;
    font-weight: 400;
    color: #545555;
    font-size: 16px;
    line-height: 1.6;
}

/* Filter Styles */
.vigeo-destinations-filter {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    flex-wrap: wrap;
}

.vigeo-filter-group {
    flex: 1;
    min-width: 200px;
}

.vigeo-multiselect {
    position: relative;
    width: 100%;
}

.vigeo-multiselect-btn {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 12px 18px;
    background: #F9F7FC;
    border: 1px solid #EBE9F0;
    border-radius: 10px;
    font-family: Poppins;
    font-weight: 400;
    color: #2A153C;
    cursor: pointer;
    transition: all 0.3s ease;
}

.vigeo-multiselect-btn:hover {
    border-color: #9F92BF;
}

.vigeo-multiselect-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #FFFFFF;
    border: 1px solid #EBE9F0;
    border-radius: 10px;
    margin-top: 5px;
    padding: 10px;
    max-height: 200px;
    overflow-y: auto;
    display: none;
    z-index: 1000;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.vigeo-multiselect-dropdown.open {
    display: block;
}

.vigeo-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.vigeo-option:hover {
    background: #F9F7FC;
}

.vigeo-option input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.vigeo-option span {
    font-family: Poppins;
    font-weight: 400;
    color: #2A153C;
    font-size: 14px;
}

.vigeo-filter-submit-wrap {
    display: flex;
    gap: 10px;
    flex: 0 0 auto;
}

.vigeo-filter-submit {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: #2A153C;
    color: #FFFFFF;
    border: none;
    border-radius: 10px;
    font-family: Poppins;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.vigeo-filter-submit:hover {
    background: #9F92BF;
    transform: translateY(-2px);
}

.vigeo-filter-submit img {
    width: 18px;
    height: 18px;
}

.vigeo-filter-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    background: #f8d7da;
    color: #dc3545;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.vigeo-filter-reset:hover {
    background: #dc3545;
    color: #ffffff;
}

/* Destination Card Styles */
.destination-card {
    background: #FFFFFF;
    border: 1px solid #EBE9F0;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
}

.destination-card:hover {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    transform: translateY(-5px);
}

.destination-image {
    height: 200px;
    overflow: hidden;
}

.destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.destination-card:hover .destination-image img {
    transform: scale(1.05);
}

.destination-content {
    padding: 20px;
}

.destination-title {
    font-family: Poppins;
    font-weight: 600;
    font-size: 20px;
    color: #2A153C;
    margin-bottom: 10px;
}

.destination-title a {
    color: #2A153C;
    text-decoration: none;
    transition: color 0.3s ease;
}

.destination-title a:hover {
    color: #9F92BF;
}

.destination-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 12px;
}

.destination-tag {
    display: inline-block;
    padding: 4px 12px;
    background: #F9F7FC;
    color: #6B5B7B;
    font-family: Poppins;
    font-weight: 400;
    font-size: 12px;
    border-radius: 20px;
}

.destination-excerpt {
    font-family: Poppins;
    font-weight: 400;
    color: #545555;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.destination-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: Poppins;
    font-weight: 500;
    color: #2A153C;
    text-decoration: none;
    transition: all 0.3s ease;
}

.destination-view-btn:hover {
    color: #9F92BF;
    gap: 12px;
}

.destination-view-btn span {
    font-size: 18px;
}

/* Load More Button */
.vigeo-load-more-btn {
    padding: 14px 40px;
    background: #2A153C;
    color: #FFFFFF;
    border: none;
    border-radius: 50px;
    font-family: Poppins;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.vigeo-load-more-btn:hover {
    background: #9F92BF;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(159, 146, 191, 0.3);
}

.vigeo-load-more-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* No Results */
.no-destinations {
    font-family: Poppins;
    font-weight: 400;
    color: #545555;
    font-size: 18px;
    padding: 40px 0;
}

/* Responsive */
@media (max-width: 991px) {
    .vigeo-destinations-filter {
        flex-direction: column;
    }

    .vigeo-filter-group {
        min-width: 100%;
    }

    .vigeo-filter-submit-wrap {
        width: 100%;
    }

    .vigeo-filter-submit {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .vigeo-destinations-heading {
        font-size: 32px;
    }

    .destination-image {
        height: 160px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var container = $('#vigeo-destinations-' + widgetId);
    var filterForm = container.find('#destinations-filter-form');
    var destinationsContainer = container.find('#destinations-list-container');
    var loadMoreBtn = container.find('#load-more-destinations');
    var resetBtn = container.find('.vigeo-filter-reset');

    // Multi-select dropdown toggle
    container.find('.vigeo-multiselect-btn').on('click', function(e) {
        e.stopPropagation();
        var dropdown = $(this).next('.vigeo-multiselect-dropdown');
        dropdown.toggleClass('open');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.vigeo-multiselect').length) {
            container.find('.vigeo-multiselect-dropdown').removeClass('open');
        }
    });

    // Select All / Deselect All
    container.find('.vigeo-all').on('change', function() {
        var isChecked = $(this).is(':checked');
        container.find('.vigeo-option input[type="checkbox"]').not('.vigeo-all').prop('checked',
            isChecked);

        if (isChecked) {
            container.find('.vigeo-multiselect-btn .vigeo-text').text(
                '<?php echo esc_js(__('All Destinations', 'vigeo')); ?>');
        } else {
            container.find('.vigeo-multiselect-btn .vigeo-text').text(
                '<?php echo esc_js(__('Select Destination', 'vigeo')); ?>');
        }
    });

    // Update button text when checkboxes change
    container.find('.vigeo-option input[type="checkbox"]').not('.vigeo-all').on('change', function() {
        var checked = container.find('.vigeo-option input[type="checkbox"]:checked').not('.vigeo-all');
        var allCheckbox = container.find('.vigeo-all');

        if (checked.length === 0) {
            container.find('.vigeo-multiselect-btn .vigeo-text').text(
                '<?php echo esc_js(__('Select Destination', 'vigeo')); ?>');
            allCheckbox.prop('checked', false);
        } else if (checked.length === container.find('.vigeo-option input[type="checkbox"]').not(
                '.vigeo-all').length) {
            container.find('.vigeo-multiselect-btn .vigeo-text').text(
                '<?php echo esc_js(__('All Destinations', 'vigeo')); ?>');
            allCheckbox.prop('checked', true);
        } else {
            var names = [];
            checked.each(function() {
                names.push($(this).next('span').text());
            });
            container.find('.vigeo-multiselect-btn .vigeo-text').text(names.join(', '));
            allCheckbox.prop('checked', false);
        }
    });

    // Show reset button when filters are applied
    if (container.find('.vigeo-option input[type="checkbox"]:checked').not('.vigeo-all').length > 0) {
        resetBtn.show();
    }

    // Reset filters
    resetBtn.on('click', function() {
        container.find('.vigeo-option input[type="checkbox"]').prop('checked', false);
        container.find('.vigeo-multiselect-btn .vigeo-text').text(
            '<?php echo esc_js(__('Select Destination', 'vigeo')); ?>');
        $(this).hide();

        <?php if ($enable_ajax === 'yes') : ?>
        submitFilterAjax(1);
        <?php endif; ?>
    });

    // Form submit handler
    filterForm.on('submit', function(e) {
        e.preventDefault();

        <?php if ($enable_ajax === 'yes') : ?>
        submitFilterAjax(1);
        <?php else : ?>
        this.submit();
        <?php endif; ?>
    });

    <?php if ($enable_ajax === 'yes') : ?>

    function submitFilterAjax(page) {
        var formData = filterForm.serialize();
        var postPerPage = loadMoreBtn.data('post-per-page') || <?php echo esc_js($posts_per_page); ?>;

        destinationsContainer.html('<div class="col-12 text-center"><p>Loading...</p></div>');

        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'vigeo_filter_destinations',
                form_data: formData,
                page: page,
                posts_per_page: postPerPage,
                widget_id: widgetId,
                nonce: '<?php echo wp_create_nonce('vigeo_destinations_nonce'); ?>'
            },
            success: function(response) {
                if (response) {
                    destinationsContainer.html(response);

                    var checked = container.find('.vigeo-option input[type="checkbox"]:checked')
                        .not('.vigeo-all');
                    if (checked.length > 0) {
                        resetBtn.show();
                    } else {
                        resetBtn.hide();
                    }

                    var newMaxPages = parseInt($(response).filter('#max-pages').data('maxpages')) ||
                        1;
                    if (newMaxPages > 1) {
                        loadMoreBtn.show().data('page', page).data('maxpages', newMaxPages);
                    } else {
                        loadMoreBtn.hide();
                    }
                }
            },
            error: function() {
                destinationsContainer.html(
                    '<div class="col-12 text-center"><p>Error loading destinations.</p></div>');
            }
        });
    }

    loadMoreBtn.on('click', function() {
        var $button = $(this);
        var currentPage = parseInt($button.data('page'));
        var maxPages = parseInt($button.data('maxpages'));
        var postPerPage = parseInt($button.data('post-per-page'));
        var nextPage = currentPage + 1;

        $button.text('Loading...').prop('disabled', true);

        var formData = filterForm.serialize();

        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'vigeo_load_more_destinations',
                form_data: formData,
                page: nextPage,
                posts_per_page: postPerPage,
                widget_id: widgetId,
                nonce: '<?php echo wp_create_nonce('vigeo_destinations_nonce'); ?>'
            },
            success: function(response) {
                if (response) {
                    destinationsContainer.append(response);
                    $button.data('page', nextPage);

                    if (nextPage >= maxPages) {
                        $button.hide();
                    } else {
                        $button.text('<?php echo esc_js(__('Load More', 'vigeo')); ?>')
                            .prop('disabled', false);
                    }
                }
            },
            error: function() {
                $button.text('Error loading').prop('disabled', true);
            }
        });
    });
    <?php endif; ?>
});
</script>
<?php
    }
}

// AJAX handler for filtering destinations
function vigeo_filter_destinations() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vigeo_destinations_nonce')) {
        wp_die('Invalid nonce');
    }

    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 6;
    $widget_id = isset($_POST['widget_id']) ? sanitize_text_field($_POST['widget_id']) : '';

    $args = [
        'post_type' => 'service',
        'posts_per_page' => $posts_per_page,
        'paged' => $page,
        'post_status' => 'publish',
    ];

    if (isset($_POST['form_data'])) {
        parse_str($_POST['form_data'], $form_data);
        
        if (!empty($form_data['retreat_type']) && is_array($form_data['retreat_type'])) {
            $selected_types = array_map('sanitize_text_field', $form_data['retreat_type']);
            $args['tax_query'] = [
                [
                    'taxonomy' => 'destinations',
                    'field' => 'slug',
                    'terms' => $selected_types,
                ],
            ];
        }
    }

    $query = new \WP_Query($args);

    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $post_id = get_the_ID();
            $image_url = get_the_post_thumbnail_url($post_id, 'large');
            $excerpt = get_the_excerpt();
            $destination_terms = wp_get_post_terms($post_id, 'destinations', array('fields' => 'names'));
            ?>
<div class="col-lg-4 col-md-6 destination-item">
    <div class="destination-card">
        <?php if ($image_url) : ?>
        <div class="destination-image">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title(); ?>">
        </div>
        <?php endif; ?>
        <div class="destination-content">
            <h3 class="destination-title">
                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
            </h3>
            <?php if (!empty($destination_terms)) : ?>
            <div class="destination-tags">
                <?php foreach ($destination_terms as $term) : ?>
                <span class="destination-tag"><?php echo esc_html($term); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($excerpt)) : ?>
            <p class="destination-excerpt"><?php echo esc_html($excerpt); ?></p>
            <?php endif; ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="destination-view-btn">
                <?php echo esc_html__('View Details', 'vigeo'); ?>
                <span>&#8594;</span>
            </a>
        </div>
    </div>
</div>
<?php
        endwhile;
        wp_reset_postdata();
    else :
        ?>
<div class="col-12 text-center">
    <p class="no-destinations"><?php echo esc_html__('No destinations found.', 'vigeo'); ?></p>
</div>
<?php
    endif;

    echo '<div id="max-pages" data-maxpages="' . esc_attr($query->max_num_pages) . '" style="display:none;"></div>';

    $output = ob_get_clean();
    echo $output;
    wp_die();
}
add_action('wp_ajax_vigeo_filter_destinations', 'vigeo_filter_destinations');
add_action('wp_ajax_nopriv_vigeo_filter_destinations', 'vigeo_filter_destinations');

// AJAX handler for load more destinations
function vigeo_load_more_destinations() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'vigeo_destinations_nonce')) {
        wp_die('Invalid nonce');
    }

    $page = isset($_POST['page']) ? intval($_POST['page']) : 2;
    $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 6;
    $widget_id = isset($_POST['widget_id']) ? sanitize_text_field($_POST['widget_id']) : '';

    $args = [
        'post_type' => 'service',
        'posts_per_page' => $posts_per_page,
        'paged' => $page,
        'post_status' => 'publish',
    ];

    if (isset($_POST['form_data'])) {
        parse_str($_POST['form_data'], $form_data);
        
        if (!empty($form_data['retreat_type']) && is_array($form_data['retreat_type'])) {
            $selected_types = array_map('sanitize_text_field', $form_data['retreat_type']);
            $args['tax_query'] = [
                [
                    'taxonomy' => 'destinations',
                    'field' => 'slug',
                    'terms' => $selected_types,
                ],
            ];
        }
    }

    $query = new \WP_Query($args);

    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $post_id = get_the_ID();
            $image_url = get_the_post_thumbnail_url($post_id, 'large');
            $excerpt = get_the_excerpt();
            $destination_terms = wp_get_post_terms($post_id, 'destinations', array('fields' => 'names'));
            ?>
<div class="col-lg-4 col-md-6 destination-item">
    <div class="destination-card">
        <?php if ($image_url) : ?>
        <div class="destination-image">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title(); ?>">
        </div>
        <?php endif; ?>
        <div class="destination-content">
            <h3 class="destination-title">
                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
            </h3>
            <?php if (!empty($destination_terms)) : ?>
            <div class="destination-tags">
                <?php foreach ($destination_terms as $term) : ?>
                <span class="destination-tag"><?php echo esc_html($term); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($excerpt)) : ?>
            <p class="destination-excerpt"><?php echo esc_html($excerpt); ?></p>
            <?php endif; ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="destination-view-btn">
                <?php echo esc_html__('View Details', 'vigeo'); ?>
                <span>&#8594;</span>
            </a>
        </div>
    </div>
</div>
<?php
        endwhile;
        wp_reset_postdata();
    endif;

    $output = ob_get_clean();
    echo $output;
    wp_die();
}
add_action('wp_ajax_vigeo_load_more_destinations', 'vigeo_load_more_destinations');
add_action('wp_ajax_nopriv_vigeo_load_more_destinations', 'vigeo_load_more_destinations');