<?php
/**
 * Vigeo Venue Recommend Package For Single Travel Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Venue Recommend Package For Single Travel Widget Class
 */
class Vigeo_Venue_Recommand_Package_For_Single_Travel extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_venue_recommand_package_single_travel';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Venue Recommend Package For Single Travel', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-posts-grid';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return [ 'vigeo', 'basic' ];
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return [ 'retreat', 'venue', 'package', 'single', 'travel', 'vigeo', 'grid' ];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__( 'Section Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => esc_html__( 'Enter section title', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => -1,
                'max' => 50,
                'description' => esc_html__( 'Use -1 to show all venues.', 'vigeo' ),
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => esc_html__( 'Order', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => esc_html__( 'Ascending', 'vigeo' ),
                    'DESC' => esc_html__( 'Descending', 'vigeo' ),
                ],
            ]
        );

        // Order By
        $this->add_control(
            'order_by',
            [
                'label' => esc_html__( 'Order By', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'title' => esc_html__( 'Title', 'vigeo' ),
                    'date' => esc_html__( 'Date', 'vigeo' ),
                    'rand' => esc_html__( 'Random', 'vigeo' ),
                    'menu_order' => esc_html__( 'Menu Order', 'vigeo' ),
                ],
            ]
        );

        // Column Settings
        $this->add_control(
            'column_settings',
            [
                'label' => esc_html__( 'Column Settings', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'desktop_columns',
            [
                'label' => esc_html__( 'Desktop Columns (lg)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'col-lg-4',
                'options' => [
                    'col-lg-12' => esc_html__( '1 Column', 'vigeo' ),
                    'col-lg-6' => esc_html__( '2 Columns', 'vigeo' ),
                    'col-lg-4' => esc_html__( '3 Columns', 'vigeo' ),
                    'col-lg-3' => esc_html__( '4 Columns', 'vigeo' ),
                ],
            ]
        );

        $this->add_control(
            'tablet_columns',
            [
                'label' => esc_html__( 'Tablet Columns (md)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'col-md-4',
                'options' => [
                    'col-md-12' => esc_html__( '1 Column', 'vigeo' ),
                    'col-md-6' => esc_html__( '2 Columns', 'vigeo' ),
                    'col-md-4' => esc_html__( '3 Columns', 'vigeo' ),
                ],
            ]
        );

        $this->add_control(
            'mobile_columns',
            [
                'label' => esc_html__( 'Mobile Columns (sm)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'col-sm-12',
                'options' => [
                    'col-sm-12' => esc_html__( '1 Column', 'vigeo' ),
                    'col-sm-6' => esc_html__( '2 Columns', 'vigeo' ),
                ],
            ]
        );

        // Explore More
        $this->add_control(
            'explore_more_heading',
            [
                'label' => esc_html__( 'Explore More', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'explore_more_label',
            [
                'label' => esc_html__( 'Explore More Label', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'View More',
                'placeholder' => esc_html__( 'Enter explore more label', 'vigeo' ),
            ]
        );

        $this->add_control(
            'explore_more_link',
            [
                'label' => esc_html__( 'Explore More Link', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        // Button Settings
        $this->add_control(
            'button_heading',
            [
                'label' => esc_html__( 'Button Settings', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'enquire_button_text',
            [
                'label' => esc_html__( 'Enquire Button Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Enquire this package',
                'placeholder' => esc_html__( 'Enter enquire button text', 'vigeo' ),
            ]
        );

        $this->add_control(
            'enquire_button_link',
            [
                'label' => esc_html__( 'Enquire Button Link', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'download_button_text',
            [
                'label' => esc_html__( 'Download Button Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Download Package PDF',
                'placeholder' => esc_html__( 'Enter download button text', 'vigeo' ),
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $section_title = $settings['section_title'] ?? 'Recommended Packages For Single Traveler';
        $posts_per_page = $settings['posts_per_page'] ?? 6;
        $order = $settings['order'] ?? 'DESC';
        $order_by = $settings['order_by'] ?? 'date';
        $desktop_col = $settings['desktop_columns'] ?? 'col-lg-4';
        $tablet_col = $settings['tablet_columns'] ?? 'col-md-4';
        $mobile_col = $settings['mobile_columns'] ?? 'col-sm-12';
        $explore_label = $settings['explore_more_label'] ?? 'Explore More';
        $explore_link = $settings['explore_more_link']['url'] ?? '#';
        $enquire_text = $settings['enquire_button_text'] ?? 'Enquire this package';
        $enquire_link = $settings['enquire_button_link']['url'] ?? '#';
        $download_text = $settings['download_button_text'] ?? 'Download Package PDF';

        // Get current page for pagination
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        if (isset($_GET['paged'])) {
            $paged = intval($_GET['paged']);
        }

        // Build query args - filter by package-for-single-traveler category
        $args = array(
            'post_type' => 'venue',
            'posts_per_page' => $posts_per_page,
            'order' => $order,
            'orderby' => $order_by,
            'paged' => $paged,
            'ignore_sticky_posts' => true,
            'tax_query' => array(
                array(
                    'taxonomy' => 'venue-category',
                    'field'    => 'slug',
                    'terms'    => array('package-for-single-traveler'),
                    'operator' => 'IN',
                )
            )
        );

        $venues = new \WP_Query($args);

        // Custom CSS
        ?>
        <style>
            .vigeo-package-single-travel {
                font-family: 'Poppins', sans-serif;
            }
            /* Duration */
            .vigeo-package-duration {
                font-family: 'Poppins', sans-serif;
                font-weight: 400;
                font-style: normal;
                font-size: 16px;
                line-height: 24px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #545555;
                margin-bottom: 8px;
            }
            /* Title */
            .vigeo-package-title {
                font-family: 'Poppins', sans-serif;
                font-weight: 400;
                font-style: normal;
                font-size: 16px;
                line-height: 24px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #2A153C;
                margin-bottom: 8px;
            }
            .vigeo-package-title a {
                color: #2A153C;
                text-decoration: none;
                 font-family: 'Poppins', sans-serif;
                font-weight: 600;
                font-style: normal;
                font-size: 32px;
                line-height: 32px;
                letter-spacing: 0%;
                vertical-align: middle;
            }
            .vigeo-package-title a:hover {
                color: #9F92BF;
            }
            /* Description */
            .vigeo-package-description {
                font-family: 'Poppins', sans-serif;
                font-weight: 400;
                font-style: normal;
                font-size: 16px;
                line-height: 24px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #545555;
                margin-bottom: 12px;
            }
        .vigeo-package-description ul{
            margin-bottom:0px;
        }
            /* Price */
        .package-lab p{
            font-family: 'Poppins', sans-serif;
                font-weight: 400;
                font-style: normal;
                font-size: 16px;
                line-height: 24px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #545555;
            margin-bottom:15px;
        }
            .vigeo-package-price {
                font-family: 'Poppins', sans-serif;
                font-weight: 700;
                font-style: normal;
                font-size: 48px;
                line-height: 28px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #9F92BF;
                margin-bottom: 12px;
            }
            .vigeo-package-price .vigeo-price-currency {
                font-size: 48px;
                font-weight: 700;
            }
            .vigeo-package-price .vigeo-price-per-person {
                font-family: 'Poppins', sans-serif;
                font-weight: 700;
                font-style: normal;
                font-size: 24px;
                line-height: 28px;
                letter-spacing: 0%;
                vertical-align: middle;
                color: #2A153C;
            }
            /* Button 1 - Enquire */
            .vigeo-package-btn-enquire {
                background: #9F92BF;
                font-family: 'Poppins', sans-serif;
                font-weight: 500;
                font-style: normal;
                font-size: 16px;
                line-height: 100%;
                letter-spacing: 0%;
                vertical-align: middle;
                text-transform: capitalize;
                color: #fefefe;
                padding: 12px 20px;
                border: none;
                border-radius: 4px;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s ease;
                flex: 1;
                text-align: center;
                margin-right: 8px;
            }
            .vigeo-package-btn-enquire:hover {
                background: #2A153C;
                color: #fefefe;
                text-decoration: none;
            }
            /* Button 2 - Download */
            .vigeo-package-btn-download {
                border: 1px solid #2A153C;
                font-family: 'Poppins', sans-serif;
                font-weight: 500;
                font-style: normal;
                font-size: 16px;
                line-height: 100%;
                letter-spacing: 0%;
                vertical-align: middle;
                text-transform: capitalize;
                color: #2A153C;
                padding: 12px 20px;
                border-radius: 4px;
                background: transparent;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s ease;
                flex: 1;
                text-align: center;
            }
            .vigeo-package-btn-download:hover {
                background: #2A153C;
                color: #fefefe;
                text-decoration: none;
                border-color: #2A153C;
            }
            /* Package Card */
            .vigeo-package-card {
    background: #FFFFFF;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
            .vigeo-package-card:hover {
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                transform: translateY(-1px);
            }
            .vigeo-package-image {
                overflow: hidden;
                position: relative;
            }
            .vigeo-package-image img {
                width: 100%;
                height: auto;
                transition: transform 0.3s ease;
                aspect-ratio: 16/10;
                object-fit: cover;
            }
            .vigeo-package-card:hover .vigeo-package-image img {
                transform: scale(1.01);
            }
            .vigeo-package-body {
                padding: 20px;
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            .vigeo-package-meta {
                margin-top: auto;
            }
            .vigeo-package-buttons {
                display: flex;
                flex-wrap: wrap;
                margin-top: 12px;
                gap: 8px;
            }
            .vigeo-package-buttons .vigeo-package-btn-enquire,
            .vigeo-package-buttons .vigeo-package-btn-download {
                flex: 1;
                min-width: 120px;
            }
            /* Explore More */
            .vigeo-package-explore-more {
                display: flex;
                justify-content: center;
                margin-top: 30px;
            }
            .vigeo-package-explore-more a {
                font-family: 'Poppins', sans-serif;
                font-weight: 500;
                font-size: 16px;
                color: #2A153C;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                transition: all 0.3s ease;
            }
            .vigeo-package-explore-more a:hover {
                color: #9F92BF;
            }
            .vigeo-package-explore-more a .vigeo-icon-angle-down {
                display: inline-block;
                transition: transform 0.3s ease;
            }
            .vigeo-package-explore-more a:hover .vigeo-icon-angle-down {
                transform: translateY(4px);
            }
            .vigeo-package-explore-more .vigeo-icon-angle-down svg {
                width: 16px;
                height: 16px;
                fill: rgb(42 21 60 / 0%);
            }
            /* Responsive */
            @media (max-width: 991px) {
                .vigeo-package-price {
                    font-size: 36px;
                }
                .vigeo-package-price .vigeo-price-currency,
                .vigeo-package-price .vigeo-price-per-person {
                    font-size: 30px;
                }
            }
            @media (max-width: 767px) {
                .vigeo-package-buttons {
                    flex-direction: column;
                }
                .vigeo-package-buttons .vigeo-package-btn-enquire,
                .vigeo-package-buttons .vigeo-package-btn-download {
                    flex: none;
                    width: 100%;
                    margin-right: 0;
                }
                .vigeo-package-price {
                    font-size: 32px;
                }
                .vigeo-package-price .vigeo-price-currency,
                .vigeo-package-price .vigeo-price-per-person {
                    font-size: 26px;
                }
            }
        </style>

        <div class="vigeo-package-single-travel">
            <div class="container">
                
                <?php if (!empty($section_title)) : ?>
                <div class="vigeo-package-section-title-wrap" style="text-align:center; margin-bottom:30px;">
                    <h2 style="font-family:'Poppins',sans-serif; font-weight:600; font-size:32px; color:#2A153C;">
                        <?php echo esc_html($section_title); ?>
                    </h2>
                </div>
                <?php endif; ?>

                <?php if ($venues->have_posts()) : ?>
                <div class="row">
                    <?php while ($venues->have_posts()) : $venues->the_post(); 
                        $venue_id = get_the_ID();
                        
                        // Get custom fields
                        $duration = get_field('duration', $venue_id);
                        $short_description = get_field('short_description', $venue_id);
                        $price_original = get_field('price', $venue_id);

 
    
    // FOX Currency Switcher နဲ့ ပြောင်းမယ်
    $price = $price_original;
    
    if (class_exists('WOOCS') && is_numeric($price_original)) {
        global $WOOCS;
        
        // လက်ရှိငွေကြေးရဲ့ rate ကိုယူမယ်
        $current_currency = $WOOCS->current_currency;
        $currencies = $WOOCS->get_currencies();
        
        // rate ရှိရင် ပြောင်းမယ်
        if (isset($currencies[$current_currency]) && isset($currencies[$current_currency]['rate'])) {
            $rate = floatval($currencies[$current_currency]['rate']);
            $price = floatval($price_original) * $rate;
        }
        
        // Decimal places ကိုလည်း ချိန်ညှိပေးမယ်
        if (isset($currencies[$current_currency]['decimals'])) {
            $decimals = intval($currencies[$current_currency]['decimals']);
            $price = number_format($price, $decimals, '.', '');
        }
    }


                        $package_pdf = get_field('package_pdf', $venue_id);
                        
                        // Get PDF URL or use #
                        $pdf_url = !empty($package_pdf) ? $package_pdf : '#';
                        
                        // Format price with currency
                        $formatted_price = !empty($price) ? number_format($price) : '0';
                    ?>
                    <div class="<?php echo esc_attr($desktop_col . ' ' . $tablet_col . ' ' . $mobile_col); ?> mb-4">
                        <div class="vigeo-package-card">
                            
                            <?php if (has_post_thumbnail()) : ?>
                            <div class="vigeo-package-image">
                                <a href="#">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            </div>
                            <?php endif; ?>

                            <div class="vigeo-package-body">
                                
                                <!-- Duration -->
                                <?php if (!empty($duration)) : ?>
                                <div class="vigeo-package-duration">
                                    <?php echo esc_html($duration); ?>
                                </div>
                                <?php endif; ?>

                                <!-- Title -->
                                <h3 class="vigeo-package-title">
                                    <a href="#">
                                        <?php echo esc_html(get_the_title()); ?>
                                    </a>
                                </h3>

                                <!-- Short Description -->
                                <?php if (!empty($short_description)) : ?>
                                <div class="vigeo-package-description vigeo-default-list">
                                    <?php echo wp_kses_post($short_description); ?>
                                </div>
                                <?php endif; ?>

                                <!-- Price -->
                                <?php if (!empty($price)) : ?>

                                    <div class="package-lab"><p>From</p></div>
                                    
                                <div class="vigeo-package-price">
                                    
                                    <?php echo wc_price($price); ?>
                                    <span class="vigeo-price-per-person">/Person</span>
                                </div>
                                <?php endif; ?>

                                <!-- Buttons -->
                                <div class="vigeo-package-meta">
                                    <div class="vigeo-package-buttons">
                                        <a href="<?php echo esc_url($enquire_link); ?>" class="vigeo-package-btn-enquire">
                                            <?php echo esc_html($enquire_text); ?>
                                        </a>
                                        <a href="<?php echo esc_url($pdf_url); ?>" class="vigeo-package-btn-download" target="_blank">
                                            <?php echo esc_html($download_text); ?>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
                <?php else : ?>
                <p style="text-align:center; font-family:'Poppins',sans-serif; font-size:16px; color:#545555;">
                    <?php esc_html_e('No packages found for single travelers.', 'vigeo'); ?>
                </p>
                <?php endif; ?>

                <!-- Explore More -->
                <?php if (!empty($explore_label)) : ?>
                <div class="vigeo-package-explore-more">
                    <a href="<?php echo esc_url($explore_link); ?>">
                        <?php echo esc_html($explore_label); ?>
                        <span class="vigeo-icon-angle-down">
                            <svg width="19" height="10" viewBox="0 0 19 10" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1.11133 1.11133L8.70727 8.70727C8.93042 8.93042 9.29223 8.93042 9.51539 8.70727L17.1113 1.11133" stroke="#545555" stroke-width="2.22222" stroke-linecap="round"/>
</svg>

                        </span>
                    </a>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <?php
    }
}