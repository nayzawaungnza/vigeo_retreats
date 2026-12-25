<?php
// Add this to your theme's functions.php or create a custom plugin

function vigeo_collaborators_shortcode($atts) {
    // Shortcode attributes
    $atts = shortcode_atts(array(
        'posts_per_page' => 2,
        'category' => 'collaborators'
    ), $atts);
    
    // Get current page number for AJAX
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    if (isset($_POST['page'])) {
        $paged = intval($_POST['page']);
    }
    
    // Query arguments
    $args = array(
        'post_type' => 'partner',
        'posts_per_page' => $atts['posts_per_page'],
        'paged' => $paged,
        'tax_query' => array(
            array(
                'taxonomy' => 'partner-category',
                'field' => 'slug',
                'terms' => $atts['category']
            )
        )
    );
    
    $query = new WP_Query($args);
    
    // Start output buffering
    ob_start();
    
    if ($query->have_posts()) : ?>
<div class="container py-5">
    <div class="row g-4" id="collaborators-container">
        <?php 
                while ($query->have_posts()) : $query->the_post();
                    // Get partner types (partner-type taxonomy)
                    $partner_types = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'names'));
                    $partner_types_links = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'slugs'));
                    
                    // Get logo (ACF field or featured image)
                    $logo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    
                    // If you're using ACF for logo
                    // $logo_url = get_field('partner_logo');
                    
                    // Get content
                    
                    // Get custom fields if needed
                    $view_details_url = get_permalink();
                    // If using ACF for custom link
                    // $view_details_url = get_field('partner_url');
                ?>
        <div class="col-lg-6 collaborator-item">
            <div class="collaborator-card">
                <?php if (!empty($partner_types)) : ?>
                <div class="collaborator-type">
                    <?php foreach ($partner_types as $index => $type) : ?>
                    <a href="<?php echo esc_url(get_term_link($partner_types_links[$index], 'partner-type')); ?>">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icon-collaborators-badge.svg"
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
        <?php 
                endwhile; 
                wp_reset_postdata();
                ?>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="collaborator-btn-wrapper">
                <?php if ($query->max_num_pages > $paged) : ?>
                <button class="vigeo-default-btn" id="load-more-collaborators" data-page="<?php echo $paged; ?>"
                    data-maxpages="<?php echo $query->max_num_pages; ?>" data-post-per-page="2"
                    data-category="collaborators">
                    See More
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php else : ?>
<p>No collaborators found.</p>
<?php endif;
    
    return ob_get_clean();
}
add_shortcode('Vigeo_Collaborators', 'vigeo_collaborators_shortcode');

// AJAX handler for load more
function vigeo_load_more_collaborators() {
    $page = isset($_POST['page']) ? intval($_POST['page']) + 1 : 2;
    $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 4;
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'collaborator';
    
    $args = array(
        'post_type' => 'partner',
        'posts_per_page' => $posts_per_page,
        'paged' => $page,
        'tax_query' => array(
            array(
                'taxonomy' => 'partner-category',
                'field' => 'slug',
                'terms' => $category
            )
        )
    );
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $partner_types = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'names'));
            $partner_types_links = wp_get_post_terms(get_the_ID(), 'partner-type', array('fields' => 'slugs'));
            $logo_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
            $content = get_the_content();
            $view_details_url = get_permalink();
            ?>
<div class="col-lg-6 collaborator-item">
    <div class="collaborator-card">
        <?php if (!empty($partner_types)) : ?>
        <div class="collaborator-type">
            <?php foreach ($partner_types as $index => $type) : ?>
            <a href="<?php echo esc_url(get_term_link($partner_types_links[$index], 'partner-type')); ?>">
                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/icon-collaborators-badge.svg"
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
<?php 
        endwhile;
        wp_reset_postdata();
    endif;
    
    wp_die();
}
add_action('wp_ajax_vigeo_load_more_collaborators', 'vigeo_load_more_collaborators');
add_action('wp_ajax_nopriv_vigeo_load_more_collaborators', 'vigeo_load_more_collaborators');



?>