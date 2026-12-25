<?php
/**
 * Vigeo Teacher Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Teacher Widget Class
 */
class Vigeo_Teacher_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_teacher';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Teacher', 'vigeo');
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
        return ['teacher', 'instructor', 'staff', 'slick', 'slider', 'vigeo'];
    }

    /**
     * Get script dependencies.
     *
     * @return array Script dependencies.
     */
    public function get_script_depends()
    {
        return ['jquery', 'slick'];
    }

    /**
     * Get style dependencies.
     *
     * @return array Style dependencies.
     */
    public function get_style_depends()
    {
        return ['slick', 'slick-theme'];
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
        //Section Title
        $this->add_control(
            'sec_title',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Experts Leading Your Journey', 'vigeo'),
                'label_block' => true,
            ]
        );
        //section sub title
        $this->add_control(
            'sec_sub_title',
            [
                'label' => esc_html__('Sub Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('About Your Facilitator', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Select Teachers (Multi Select)
        $this->add_control(
            'select_teachers',
            [
                'label' => esc_html__('Select Teachers', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_teacher_options(),
                'default' => [],
                'label_block' => true,
                'description' => esc_html__('Select teachers to display. Leave empty to show all.', 'vigeo'),
            ]
        );

        // Order By
        $this->add_control(
            'order_by',
            [
                'label' => esc_html__('Order By', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => esc_html__('Date', 'vigeo'),
                    'title' => esc_html__('Title', 'vigeo'),
                    'menu_order' => esc_html__('Menu Order', 'vigeo'),
                    'rand' => esc_html__('Random', 'vigeo'),
                ],
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ASC',
                'options' => [
                    'ASC' => esc_html__('Ascending', 'vigeo'),
                    'DESC' => esc_html__('Descending', 'vigeo'),
                ],
            ]
        );

        $this->end_controls_section();

        // Slider Settings Section
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => esc_html__('Slider Settings', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Slides to Show
        $this->add_control(
            'slides_to_show',
            [
                'label' => esc_html__('Slides to Show', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Slides to Scroll
        $this->add_control(
            'slides_to_scroll',
            [
                'label' => esc_html__('Slides to Scroll', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1,
                'min' => 1,
                'max' => 6,
            ]
        );

        // Show Arrows
        $this->add_control(
            'show_arrows',
            [
                'label' => esc_html__('Show Arrows', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Show Dots
        $this->add_control(
            'show_dots',
            [
                'label' => esc_html__('Show Dots', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Autoplay
        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__('Autoplay', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Autoplay Speed
        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        // Infinite Loop
        $this->add_control(
            'infinite_loop',
            [
                'label' => esc_html__('Infinite Loop', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
            ]
        );

        // Pause on Hover
        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__('Pause on Hover', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'vigeo'),
                'label_off' => esc_html__('No', 'vigeo'),
                'default' => 'yes',
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        // Speed
        $this->add_control(
            'speed',
            [
                'label' => esc_html__('Speed (ms)', 'vigeo'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 500,
                'min' => 100,
                'max' => 2000,
                'step' => 100,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get teacher options for select control.
     *
     * @return array Teacher options.
     */
    protected function get_teacher_options()
    {
        $args = [
            'post_type' => 'teacher',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        $teachers = get_posts($args);
        $options = [];

        if (!empty($teachers)) {
            foreach ($teachers as $teacher) {
                $options[$teacher->ID] = $teacher->post_title;
            }
        }

        return $options;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $select_teachers = $settings['select_teachers'] ?? [];
        $order_by = $settings['order_by'] ?? 'date';
        $order = $settings['order'] ?? 'ASC';

        //Section Content
        $sec_title = $settings['sec_title'] ?? '';
        $sec_sub_title = $settings['sec_sub_title'] ?? '';

        // Slider settings
        $slides_to_show = intval($settings['slides_to_show'] ?? 1);
        $slides_to_scroll = intval($settings['slides_to_scroll'] ?? 1);
        $show_arrows = $settings['show_arrows'] ?? 'yes';
        $show_dots = $settings['show_dots'] ?? 'yes';
        $autoplay = $settings['autoplay'] ?? 'yes';
        $autoplay_speed = intval($settings['autoplay_speed'] ?? 3000);
        $infinite_loop = $settings['infinite_loop'] ?? 'yes';
        $pause_on_hover = $settings['pause_on_hover'] ?? 'yes';
        $speed = intval($settings['speed'] ?? 500);

        // Build query args
        $args = [
            'post_type' => 'teacher',
            'posts_per_page' => -1,
            'orderby' => $order_by,
            'order' => $order,
            'post_status' => 'publish',
        ];

        // Add selected teachers filter
        if (!empty($select_teachers)) {
            $args['post__in'] = $select_teachers;
        }

        $query = new \WP_Query($args);

        if (!$query->have_posts()) {
            echo '<p>' . esc_html__('No teachers found.', 'vigeo') . '</p>';
            return;
        }

        // Unique slider ID
        $slider_id = 'vigeo-teacher-slider-' . $widget_id;

        ?>
<div class="vigeo-teacher-content-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-6">
                <?php if(!empty($sec_sub_title)) : ?>
                <h6><?php echo esc_html($sec_sub_title); ?></h6>
                <?php endif; ?>
                <?php if(!empty($sec_title)) : ?>
                <h3><?php echo esc_html($sec_title); ?></h3>
                <?php endif; ?>
            </div>
            <div class="col-md-12 col-lg-6"></div>
        </div>
    </div>
</div>
<div class="vigeo-teacher-wrapper" id="vigeo-teacher-<?php echo esc_attr($widget_id); ?>">
    <div class="vigeo-teacher-slider-container">
        <div class="vigeo-teacher-main-slider" id="<?php echo esc_attr($slider_id); ?>"
            data-slides-to-show="<?php echo esc_attr($slides_to_show); ?>"
            data-slides-to-scroll="<?php echo esc_attr($slides_to_scroll); ?>"
            data-arrows="<?php echo esc_attr($show_arrows === 'yes' ? 'true' : 'false'); ?>"
            data-dots="<?php echo esc_attr($show_dots === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay="<?php echo esc_attr($autoplay === 'yes' ? 'true' : 'false'); ?>"
            data-autoplay-speed="<?php echo esc_attr($autoplay_speed); ?>"
            data-infinite="<?php echo esc_attr($infinite_loop === 'yes' ? 'true' : 'false'); ?>"
            data-pause-on-hover="<?php echo esc_attr($pause_on_hover === 'yes' ? 'true' : 'false'); ?>"
            data-speed="<?php echo esc_attr($speed); ?>">

            <?php while ($query->have_posts()) : $query->the_post();
                        $post_id = get_the_ID();
                        $teacher_name = get_the_title();
                        $teacher_content = get_the_content();
                        
                        // Get designation from ACF field
                        $designation = get_field('designation', $post_id) ?: '';
                        
                        // Get featured image
                        $image_url = '';
                        if (has_post_thumbnail($post_id)) {
                            $image_url = get_the_post_thumbnail_url($post_id, 'full');
                        }
                    ?>
            <div class="vigeo-teacher-slide">
                <div class="vigeo-teacher-row">
                    <!-- Left Side - Image -->
                    <div class="vigeo-teacher-left"
                        style="background-image: url('<?php echo esc_url(get_stylesheet_directory_uri());  ?>/assets/images/facilitator-bg.svg');">
                        <div class="vigeo-teacher-image">
                            <?php if ($image_url) : ?>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($teacher_name); ?>">
                            <?php else : ?>
                            <img src="https://via.placeholder.com/400x400/9F92BF/FFFFFF?text=<?php echo urlencode($teacher_name); ?>"
                                alt="<?php echo esc_attr($teacher_name); ?>">
                            <?php endif; ?>

                            <div class="vigeo-teacher-left-info">
                                <h3 class="vigeo-teacher-name"><?php echo esc_html($teacher_name); ?></h3>
                                <?php if (!empty($designation)) : ?>
                                <p class="vigeo-teacher-designation"><?php echo esc_html($designation); ?></p>
                                <?php endif; ?>
                            </div>

                        </div>

                    </div>

                    <!-- Right Side - Content -->
                    <div class="vigeo-teacher-right">
                        <div class="vigeo-teacher-right-info">
                            <h3 class="vigeo-teacher-name"><?php echo esc_html($teacher_name); ?></h3>
                            <?php if (!empty($designation)) : ?>
                            <p class="vigeo-teacher-designation"><?php echo esc_html($designation); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($teacher_content)) : ?>
                            <div class="vigeo-teacher-content"><?php echo wp_kses_post(the_content()); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
</div>

<style>
/* ========================================
   VIGEO TEACHER / FACILITATOR
======================================== */

.vigeo-teacher-wrapper {
    width: 100%;
    max-width: 100%;
    position: relative;
    z-index: 2;
    overflow: visible;
}

.vigeo-teacher-content-wrapper {
    position: relative;
    z-index: 1;
}


/* ========================================
   SECTION TITLE
======================================== */

.vigeo-teacher-content-wrapper h3 {
    font-family: Poppins, sans-serif;
    font-weight: 600;
    font-size: 40px;
    line-height: 54px;
    letter-spacing: 0;
    text-align: center;
    color: #2A153C;
}

.vigeo-teacher-content-wrapper h6 {
    font-family: Poppins, sans-serif;
    font-weight: 600;
    font-size: 18px;
    line-height: 100%;
    letter-spacing: 0;
    text-align: center;
    text-transform: capitalize;
    color: #9F92BF;
}


/* ========================================
   SLIDER
======================================== */

.vigeo-teacher-slider-container {
    width: 100%;
}

.vigeo-teacher-main-slider {
    position: relative;
    z-index: 3;
}

.vigeo-teacher-main-slider .slick-list {
    overflow: visible;
}

.vigeo-teacher-main-slider .slick-track {
    overflow: visible;
}

.vigeo-teacher-slide {
    padding: 0;
}


/* ========================================
   TEACHER ROW
   Desktop / Tablet = 50% + 50%
======================================== */

.vigeo-teacher-row {
    display: flex;
    align-items: flex-start;
    column-gap: 0;
    width: 100%;
}


/* ========================================
   LEFT COLUMN
======================================== */

.vigeo-teacher-left {
    flex: 0 0 50%;
    max-width: 50%;
    width: 50%;

    text-align: center;

    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;

    z-index: 5;

    margin-bottom: 25px;
}


/* ========================================
   TEACHER IMAGE
======================================== */

.vigeo-teacher-image {
    max-width: 60%;
    margin: 0 auto 20px;

    box-shadow: 0px 4px 34px 0px #6C718B45;

    border-radius: 5px;
    overflow: hidden;
}

.vigeo-teacher-image img {
    width: 100%;
    max-width: 400px;
    height: auto;

    border-radius: 0;

    display: inline-block;
}


/* ========================================
   LEFT INFO
======================================== */

.vigeo-teacher-left-info {
    padding: 10px 15px;
}

.vigeo-teacher-left-info .vigeo-teacher-name {
    /* Desktop:
       name is normally shown on right side */
}

.vigeo-teacher-left-info .vigeo-teacher-designation {
    /* Desktop:
       designation is normally shown on right side */
}


/* ========================================
   RIGHT COLUMN
======================================== */

.vigeo-teacher-right {
    flex: 0 0 50%;
    max-width: 50%;
    width: 50%;

    margin-top: -100px;

    position: relative;
    z-index: 999;
}


/* ========================================
   RIGHT CONTENT
======================================== */

.vigeo-teacher-right-info {
    padding: 0;
}


/* ========================================
   TEACHER NAME
======================================== */

.vigeo-teacher-name {
    font-family: Poppins, sans-serif;
    font-weight: 600;
    font-style: normal;

    font-size: 40px;
    line-height: 54px;

    letter-spacing: 0;

    text-align: center;

    color: #2A153C;

    margin: 0 0 5px 0;
}


/* ========================================
   DESIGNATION
======================================== */

.vigeo-teacher-designation {
    font-family: Poppins, sans-serif;
    font-weight: 500;
    font-style: normal;

    font-size: 18px;
    line-height: 28px;

    letter-spacing: 0;

    text-align: center;

    color: #9F92BF;

    margin: 0 0 15px 0;
}


/* ========================================
   CONTENT
======================================== */

.vigeo-teacher-content {
    font-family: Poppins, sans-serif;
    font-weight: 400;
    font-style: normal;

    font-size: 16px;
    line-height: 28px;

    letter-spacing: 0;

    color: #545555;

    text-align: justify;

    padding: 0 15px;
}

.vigeo-teacher-content p:last-child {
    margin-bottom: 0;
}


/* ========================================
   DESKTOP / TABLET VISIBILITY
======================================== */

/* Hide duplicate teacher information under image
   on desktop/tablet */

.vigeo-teacher-left-info .vigeo-teacher-name,
.vigeo-teacher-left-info .vigeo-teacher-designation {
    display: block;
}


/* ========================================
   SLICK DOTS
======================================== */

.vigeo-teacher-main-slider .slick-dots {
    position: absolute;
    left: 17%;
    bottom: -1%;
}


/* ========================================
   SLICK ARROWS
======================================== */

.vigeo-teacher-main-slider .slick-prev,
.vigeo-teacher-main-slider .slick-next {
    z-index: 10;

    width: 40px;
    height: 40px;

    background: #FFFFFF;

    border-radius: 50%;

    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);

    transition: all 0.3s ease;
}

.vigeo-teacher-main-slider .slick-prev {
    left: -20px;
}

.vigeo-teacher-main-slider .slick-next {
    right: -20px;
}

.vigeo-teacher-main-slider .slick-prev:hover,
.vigeo-teacher-main-slider .slick-next:hover {
    background: #9F92BF;
}

.vigeo-teacher-main-slider .slick-prev:before,
.vigeo-teacher-main-slider .slick-next:before {
    font-family: 'slick';

    font-size: 20px;
    line-height: 1;

    opacity: 1;

    color: #2A153C;

    transition: color 0.3s ease;
}

.vigeo-teacher-main-slider .slick-prev:hover:before,
.vigeo-teacher-main-slider .slick-next:hover:before {
    color: #FFFFFF;
}


/* ========================================
   TABLET
   768px AND BELOW = STACKED
======================================== */

@media (max-width: 768px) {

    .vigeo-teacher-row {
        flex-direction: column;
        gap: 30px;
    }

    .vigeo-teacher-left,
    .vigeo-teacher-right {
        flex: 0 0 100%;
        max-width: 100%;
        width: 100%;
    }

    /*
     * Remove the desktop negative margin
     * when layout becomes vertical
     */
    .vigeo-teacher-right {
        margin-top: 0;
        z-index: auto;
    }


    /* Show name/designation below image */

    .vigeo-teacher-left-info .vigeo-teacher-name {
        display: block;
    }

    .vigeo-teacher-left-info .vigeo-teacher-designation {
        display: block;
    }


    /* Hide duplicate name/designation on right */

    .vigeo-teacher-right-info .vigeo-teacher-name {
        display: none;
    }

    .vigeo-teacher-right-info .vigeo-teacher-designation {
        display: none;
    }


    /* Image */

    .vigeo-teacher-image img {
        max-width: 300px;
    }


    /* Typography */

    .vigeo-teacher-name {
        font-size: 32px;
        line-height: 42px;
    }
}


/* ========================================
   MOBILE
   576px AND BELOW
======================================== */

@media (max-width: 576px) {

    .vigeo-teacher-slide {
        padding: 10px 0;
    }


    /* Image */

    .vigeo-teacher-image {
        max-width: 80%;
    }

    .vigeo-teacher-image img {
        max-width: 200px;
    }


    /* Name */

    .vigeo-teacher-name {
        font-size: 28px;
        line-height: 36px;
    }


    /* Designation */

    .vigeo-teacher-designation {
        font-size: 16px;
        line-height: 24px;
    }


    /* Content */

    .vigeo-teacher-content {
        font-size: 14px;
        line-height: 24px;
        padding: 0 10px;
    }


    /* Arrows */

    .vigeo-teacher-main-slider .slick-prev {
        left: 0;
    }

    .vigeo-teacher-main-slider .slick-next {
        right: 0;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    var widgetId = '<?php echo esc_js($widget_id); ?>';
    var sliderId = '<?php echo esc_js($slider_id); ?>';
    var slider = $('#' + sliderId);

    if (slider.length && typeof $.fn.slick !== 'undefined') {
        var slidesToShow = parseInt(slider.data('slides-to-show'));
        var slidesToScroll = parseInt(slider.data('slides-to-scroll'));
        var arrows = slider.data('arrows');
        var dots = slider.data('dots');
        var autoplay = slider.data('autoplay');
        var autoplaySpeed = parseInt(slider.data('autoplay-speed'));
        var infinite = slider.data('infinite');
        var pauseOnHover = slider.data('pause-on-hover');
        var speed = parseInt(slider.data('speed'));

        slider.slick({
            slidesToShow: slidesToShow,
            slidesToScroll: slidesToScroll,
            arrows: arrows,
            dots: dots,
            autoplay: autoplay,
            autoplaySpeed: autoplaySpeed,
            infinite: infinite,
            pauseOnHover: pauseOnHover,
            prevArrow: '<i class="fas angle-left slick-prev"></i>',
            nextArrow: '<i class="fas angle-right slick-next"></i>',
            speed: speed,
            responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: Math.min(slidesToShow, 1)
                }
            }, {
                breakpoint: 576,
                settings: {
                    slidesToShow: 1,
                    dots: true,
                    arrows: false
                }
            }]
        });

        // Custom dots position - move to left side
        var dotsContainer = slider.find('.slick-dots');
        if (dotsContainer.length) {
            dotsContainer.css({
                'position': 'relative',
                'bottom': 'auto',
                'margin-top': '20px'
            });
        }
    }
});
</script>
<?php
    }
}