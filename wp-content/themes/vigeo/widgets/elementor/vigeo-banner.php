<?php
/**
 * Vigeo Banner Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Banner Widget Class
 */
class Vigeo_Banner extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_banner';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Banner', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-page-title';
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
        return [ 'banner', 'breadcrumb', 'page title', 'vigeo', 'hero' ];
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

        // Banner Title
        $this->add_control(
            'banner_title',
            [
                'label' => esc_html__( 'Banner Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Retreats',
                'placeholder' => esc_html__( 'Enter banner title', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'You can use HTML tags like &lt;span&gt;, &lt;br&gt;, &lt;strong&gt;, etc.', 'vigeo' ),
            ]
        );

        // Banner Description
        $this->add_control(
            'banner_description',
            [
                'label' => esc_html__( 'Banner Description', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__( 'Enter banner description', 'vigeo' ),
                'label_block' => true,
                'rows' => 3,
                'description' => esc_html__( 'Optional description text below the title.', 'vigeo' ),
            ]
        );

        // Show Breadcrumb
        $this->add_control(
            'show_breadcrumb',
            [
                'label' => esc_html__( 'Show Breadcrumb', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'vigeo' ),
                'label_off' => esc_html__( 'Hide', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Background Image
        $this->add_control(
            'banner_background_img',
            [
                'label' => esc_html__( 'Background Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => esc_html__( 'Upload a background image for the banner.', 'vigeo' ),
            ]
        );

        // Overlay Color
        $this->add_control(
            'overlay_color',
            [
                'label' => esc_html__( 'Overlay Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'description' => esc_html__( 'Add an overlay color on top of the background image.', 'vigeo' ),
            ]
        );

        
        $this->end_controls_section();

        // Style Section - Banner
        $this->start_controls_section(
            'style_banner_section',
            [
                'label' => esc_html__( 'Banner', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'banner_height',
            [
                'label' => esc_html__( 'Banner Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 800,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 506,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'banner_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '80',
                    'right' => '0',
                    'bottom' => '80',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'banner_bg_color',
            [
                'label' => esc_html__( 'Background Color (Fallback)', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#eff1f5',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'banner_text_align',
            [
                'label' => esc_html__( 'Text Alignment', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'vigeo' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'vigeo' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'vigeo' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-content' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'banner_vertical_align',
            [
                'label' => esc_html__( 'Vertical Alignment', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__( 'Top', 'vigeo' ),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'vigeo' ),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__( 'Bottom', 'vigeo' ),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-content' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Title
        $this->start_controls_section(
            'style_title_section',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-banner-title',
                
            ]
        );

        $this->add_control(
            'title_span_color',
            [
                'label' => esc_html__( 'Span Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_text_shadow',
            [
                'label' => esc_html__( 'Text Shadow', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-title' => 'text-shadow: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Description
        $this->start_controls_section(
            'style_description_section',
            [
                'label' => esc_html__( 'Description', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-banner-description',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '400',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 20,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 26,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '30',
                    'right' => '0',
                    'bottom' => '0',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_max_width',
            [
                'label' => esc_html__( 'Max Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 55,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-description' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Breadcrumb
        $this->start_controls_section(
            'style_breadcrumb_section',
            [
                'label' => esc_html__( 'Breadcrumb', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_breadcrumb' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'breadcrumb_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '10',
                    'right' => '0',
                    'bottom' => '0',
                    'left' => '0',
                ],
                'selectors' => [
                    '{{WRAPPER}} .breadcumb-menu' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Overlay
        $this->start_controls_section(
            'style_overlay_section',
            [
                'label' => esc_html__( 'Overlay', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'overlay_opacity',
            [
                'label' => esc_html__( 'Overlay Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-banner-overlay' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $banner_title = $settings['banner_title'] ?? 'Retreats';
        $banner_description = $settings['banner_description'] ?? '';
        $show_breadcrumb = isset($settings['show_breadcrumb']) && $settings['show_breadcrumb'] === 'yes';
        $banner_background_img = $settings['banner_background_img']['url'] ?? '';
        $overlay_color = $settings['overlay_color'] ?? 'rgba(0, 0, 0, 0.4)';

        // Background style
        $bg_style = '';
        if ( ! empty( $banner_background_img ) ) {
            $bg_style = 'background-image: url(' . esc_url( $banner_background_img ) . ');';
        }

        ?>
<div class="vigeo-banner-wrapper breadcumb-wrapper background-image" style="<?php echo esc_attr( $bg_style ); ?>">
    <div class="vigeo-banner-overlay" style="background-color: <?php echo esc_attr( $overlay_color ); ?>;"></div>
    <div class="container  z-index-common">
        <div class="vigeo-banner-content breadcumb-content">
            <?php if ( ! empty( $banner_title ) ) : ?>
            <h1 class="vigeo-banner-title breadcumb-title"><?php echo wp_kses_post( $banner_title ); ?></h1>
            <?php endif; ?>

            <?php if ( ! empty( $banner_description ) ) : ?>
            <p class="vigeo-banner-description"><?php echo wp_kses_post( $banner_description ); ?></p>
            <?php endif; ?>


        </div>
    </div>

</div>
<?php if ( $show_breadcrumb ) : ?>
<div class="container vigeo-breadcumb a">
    <?php 
                        // Use the theme's breadcrumb function
                        if ( function_exists( 'wellnez_breadcrumbs' ) ) {
                            wellnez_breadcrumbs(
                                array(
                                    'breadcrumbs_classes' => 'breadcumb-menu text-white pt-1 vigeo-',
                                )
                            );
                        } else {
                            // Fallback breadcrumb
                            echo '<ul class="breadcumb-menu text-white pt-1 no">';
                            echo '<li><a href="' . esc_url( home_url('/') ) . '">' . esc_html__( 'Home', 'vigeo' ) . '</a></li>';
                            echo '<li>' . wp_kses_post( $banner_title ) . '</li>';
                            echo '</ul>';
                        }
                        ?>
</div>
<?php endif; ?>

<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<# var banner_title=settings.banner_title || 'Retreats' ; var banner_description=settings.banner_description || '' ; var
    show_breadcrumb=settings.show_breadcrumb==='yes' ; var banner_background_img=settings.banner_background_img.url
    || '' ; var overlay_color=settings.overlay_color || 'rgba(0, 0, 0, 0.4)' ; var bg_style='' ; if (
    banner_background_img ) { bg_style='background-image: url(' + banner_background_img + ');' ; } #>
    <div class="vigeo-banner-wrapper breadcumb-wrapper background-image" style="{{ bg_style }}">
        <div class="vigeo-banner-overlay" style="background-color: {{ overlay_color }};"></div>
        <div class="container  z-index-common">
            <div class="vigeo-banner-content breadcumb-content">
                <# if ( banner_title ) { #>
                    <h1 class="vigeo-banner-title breadcumb-title">{{{ banner_title }}}</h1>
                    <# } #>

                        <# if ( banner_description ) { #>
                            <p class="vigeo-banner-description">{{{ banner_description }}}</p>
                            <# } #>


            </div>
        </div>
    </div>

    <# if ( show_breadcrumb ) { #>
        <div class="container vigeo-breadcumb">
            <ul class="breadcumb-menu text-white pt-1">
                <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e( 'Home', 'vigeo' ); ?></a>
                </li>
                <li>{{{ banner_title }}}</li>
            </ul>
        </div>
        <# } #>
            <?php
    }
}