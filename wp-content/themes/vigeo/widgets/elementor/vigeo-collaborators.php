<?php
/**
 * Vigeo Collaborators Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Collaborators Widget Class
 */
class Vigeo_Collaborators_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_collaborators';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Collaborators', 'vigeo');
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-person';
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
        return ['collaborators', 'partners', 'team', 'vigeo', 'grid'];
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

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 2,
                'min' => 1,
                'max' => 20,
                'description' => esc_html__('Number of posts to display per page.', 'vigeo'),
            ]
        );

        // Include Categories (Select2 with multiple)
        $this->add_control(
            'include_categories',
            [
                'label' => esc_html__('Include Categories', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_partner_categories(),
                'default' => [],
                'label_block' => true,
                'description' => esc_html__('Select categories to include. Leave empty to show all.', 'vigeo'),
            ]
        );

        // Column
        $this->add_control(
            'column',
            [
                'label' => esc_html__('Column', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '2',
                'options' => [
                    '1' => esc_html__('1 Column', 'vigeo'),
                    '2' => esc_html__('2 Columns', 'vigeo'),
                    '3' => esc_html__('3 Columns', 'vigeo'),
                    '4' => esc_html__('4 Columns', 'vigeo'),
                ],
            ]
        );

        // Show Load More
        $this->add_control(
            'show_load_more',
            [
                'label' => esc_html__('Show Load More', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Load More Label
        $this->add_control(
            'load_more_label',
            [
                'label' => esc_html__('Load More Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('See More', 'vigeo'),
                'label_block' => true,
                'condition' => [
                    'show_load_more' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get partner categories for select2
     */
    protected function get_partner_categories()
    {
        $categories = [];
        $terms = get_terms([
            'taxonomy' => 'partner-category',
            'hide_empty' => false,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[$term->slug] = $term->name;
            }
        }

        return $categories;
    }

    /**
     * Get column class based on setting
     */
    protected function get_column_class($column)
    {
        $classes = [
            '1' => 'col-lg-12',
            '2' => 'col-lg-6',
            '3' => 'col-lg-4',
            '4' => 'col-lg-3',
        ];

        return isset($classes[$column]) ? $classes[$column] : 'col-lg-6';
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $posts_per_page = $settings['posts_per_page'] ?? 2;
        $include_categories = $settings['include_categories'] ?? [];
        $column = $settings['column'] ?? '2';
        $show_load_more = $settings['show_load_more'] ?? 'yes';
        $load_more_label = $settings['load_more_label'] ?? esc_html__('See More', 'vigeo');

        // Get current page
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        if (isset($_POST['page'])) {
            $paged = intval($_POST['page']);
        }

        // Build query args
        $args = [
            'post_type' => 'partner',
            'posts_per_page' => $posts_per_page,
            'paged' => $paged,
            'ignore_sticky_posts' => true,
        ];

        // Add category filter if categories are selected
        if (!empty($include_categories)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'partner-category',
                    'field' => 'slug',
                    'terms' => $include_categories,
                ],
            ];
        }

        $query = new \WP_Query($args);
        $column_class = $this->get_column_class($column);

        ?>
<div class="vigeo-collaborators-wrapper" id="vigeo-collaborators-<?php echo esc_attr($widget_id); ?>">
    <div class="container">
        <div class="row g-4" id="collaborators-container-<?php echo esc_attr($widget_id); ?>">
            <?php if ($query->have_posts()) : ?>
            <?php while ($query->have_posts()) : $query->the_post(); 
                    // Get partner types
                    $partner_types = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'names'));
                    $partner_types_links = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'slugs'));
                    
                    // Get logo
                    $logo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    
                    // Get content
                    $content = get_the_content();
                    
                    // Get view details URL
                    $view_details_url = get_permalink();
                ?>
            <div class="<?php echo esc_attr($column_class); ?> collaborator-item">
                <div class="collaborator-card">
                    <?php if (!empty($partner_types)) : ?>
                    <div class="collaborator-type">
                        <?php foreach ($partner_types as $index => $type) : ?>
                        <a href="<?php echo esc_url(get_term_link($partner_types_links[$index], 'partner-type')); ?>">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-collaborators-badge.svg"
                                alt="Badge" class="badge-icon" />
                            <?php echo esc_html($type); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($logo_url) : ?>
                    <div class="collaborator-logo">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php the_title(); ?>" />
                    </div>
                    <?php endif; ?>

                    <h3 class="collaborator-title"><?php the_title(); ?></h3>

                    <div class="collaborator-content">
                        <?php the_content(); ?>
                    </div>

                    <?php if ($view_details_url) : ?>
                    <div class="collaborator-footer">
                        <a href="<?php echo esc_url($view_details_url); ?>" class="collaborator-btn">
                            View Details
                            <span>&#8599;</span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
            <?php else : ?>
            <div class="col-12">
                <p><?php echo esc_html__('No collaborators found.', 'vigeo'); ?></p>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($show_load_more === 'yes' && $query->max_num_pages > 1) : ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="collaborator-btn-wrapper">
                    <button class="vigeo-default-btn load-more-collaborators"
                        id="load-more-collaborators-<?php echo esc_attr($widget_id); ?>"
                        data-page="<?php echo esc_attr($paged); ?>"
                        data-maxpages="<?php echo esc_attr($query->max_num_pages); ?>"
                        data-post-per-page="<?php echo esc_attr($posts_per_page); ?>"
                        data-category="<?php echo esc_attr(implode(',', $include_categories)); ?>"
                        data-widget-id="<?php echo esc_attr($widget_id); ?>"
                        data-column="<?php echo esc_attr($column); ?>"
                        data-nonce="<?php echo wp_create_nonce('vigeo_collaborators_nonce_' . $widget_id); ?>">
                        <?php echo esc_html($load_more_label); ?>
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
    var container = $('#vigeo-collaborators-<?php echo esc_js($widget_id); ?>');
    var button = container.find('.load-more-collaborators');

    button.on('click', function(e) {
        e.preventDefault();

        var $button = $(this);
        var currentPage = parseInt($button.data('page'));
        var maxPages = parseInt($button.data('maxpages'));
        var postPerPage = parseInt($button.data('post-per-page'));
        var category = $button.data('category');
        var column = $button.data('column');
        var widgetId = $button.data('widget-id');
        var nonce = $button.data('nonce');
        var nextPage = currentPage + 1;

        console.log('currentPage:', currentPage);
        console.log('post per page:', postPerPage);
        console.log('maxPages:', maxPages);
        console.log('nextPage:', nextPage);

        // Disable button and show loading state
        $button.text('Loading...').prop('disabled', true);

        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'vigeo_load_more_collaborators',
                page: currentPage,
                posts_per_page: postPerPage,
                category: category,
                column: column,
                widget_id: widgetId,
                nonce: nonce
            },
            success: function(response) {
                if (response && response.trim() !== '') {
                    // Append new items to the specific container
                    var container = $('#collaborators-container-' + widgetId);
                    container.append(response);

                    // Update button
                    $button.data('page', nextPage);

                    // Check if we've reached max pages
                    if (nextPage >= maxPages) {
                        $button.remove();
                    } else {
                        $button.text('<?php echo esc_js($load_more_label); ?>').prop(
                            'disabled', false);
                    }
                } else {
                    $button.remove();
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
                $button.text('Error loading').prop('disabled', true);
            }
        });
    });
});
</script>
<?php
    }
}