<?php
/**
 * Vigeo Section Title Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Section Title Widget Class
 */
class Vigeo_Section_Title_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_section_title';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Section Title', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-t-letter';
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
        return [ 'title', 'subtitle', 'description', 'heading', 'vigeo', 'section' ];
    }

    /**
     * Get widget help URL.
     *
     * @return string Widget help URL.
     */
    public function get_help_url() {
        return '#';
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

        // Subtitle Control
        $this->add_control(
            'subtitle',
            [
                'label' => esc_html__( 'Subtitle', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'This is the subtitle', 'vigeo' ),
                'placeholder' => esc_html__( 'Enter your subtitle', 'vigeo' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
                'separator' => 'after',
            ]
        );

        // Title Control
        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'This is the section title', 'vigeo' ),
                'placeholder' => esc_html__( 'Enter your title', 'vigeo' ),
                'rows' => 3,
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
                'separator' => 'after',
            ]
        );

        // Description Control
        $this->add_control(
            'description',
            [
                'label' => esc_html__( 'Description', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'This is the section description. You can add more details about your section here.', 'vigeo' ),
                'placeholder' => esc_html__( 'Enter your description', 'vigeo' ),
                'rows' => 5,
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
                'separator' => 'after',
            ]
        );

        // HTML Tags Control
        $this->add_control(
            'html_tags_heading',
            [
                'label' => esc_html__( 'HTML Tags', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        // HTML Tag Control for Subtitle
        $this->add_control(
            'subtitle_tag',
            [
                'label' => esc_html__( 'Subtitle HTML Tag', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
                'default' => 'h4',
                'label_block' => true,
            ]
        );

        // HTML Tag Control for Title
        $this->add_control(
            'title_tag',
            [
                'label' => esc_html__( 'Title HTML Tag', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
                'default' => 'h2',
                'label_block' => true,
            ]
        );

        // HTML Tag Control for Description
        $this->add_control(
            'description_tag',
            [
                'label' => esc_html__( 'Description HTML Tag', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div' => 'div',
                    'span' => 'span',
                    'p' => 'p',
                ],
                'default' => 'p',
                'label_block' => true,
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
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-section-title',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '600',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 40,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 54,
                        ],
                    ],
                    'letter_spacing' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 0,
                        ],
                    ],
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
                    '{{WRAPPER}} .vigeo-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Subtitle
        $this->start_controls_section(
            'style_subtitle_section',
            [
                'label' => esc_html__( 'Subtitle', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-section-subtitle',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '500',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 18,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 28,
                        ],
                    ],
                    'letter_spacing' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 0,
                        ],
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'subtitle_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'subtitle_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'default' => '#545555',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-section-description',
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
                            'size' => 16,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 28,
                        ],
                    ],
                    'letter_spacing' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 0,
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
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'description_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'description_align',
            [
                'label' => esc_html__( 'Alignment', 'vigeo' ),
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
                    'justify' => [
                        'title' => esc_html__( 'Justified', 'vigeo' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                    
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-description' => 'text-align: {{VALUE}};',
                ],
            ]
        );
       // Close Description Style Section
$this->end_controls_section();


        // Style Section - Container
        $this->start_controls_section(
            'style_container_section',
            [
                'label' => esc_html__( 'Container', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_alignment',
            [
                'label' => esc_html__( 'Alignment', 'vigeo' ),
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
                    '{{WRAPPER}} .vigeo-section-title-wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-title-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-title-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        // Include template file
        $template_path = get_stylesheet_directory() . '/widgets/elementor/templates/vigeo-section-title.php';
        
        if ( file_exists( $template_path ) ) {
            include $template_path;
        } else {
            // Fallback rendering if template doesn't exist
            $this->render_fallback( $settings );
        }
    }

    /**
     * Fallback rendering method (if template file is missing)
     */
    protected function render_fallback( $settings ) {
        $title = $settings['title'] ?? '';
        $subtitle = $settings['subtitle'] ?? '';
        $description = $settings['description'] ?? '';
        
        $title_tag = $settings['title_tag'] ?? 'h2';
        $subtitle_tag = $settings['subtitle_tag'] ?? 'h4';
        $description_tag = $settings['description_tag'] ?? 'p';

        if ( empty( $title ) && empty( $subtitle ) && empty( $description ) ) {
            return;
        }
        ?>
<div class="vigeo-section-title-wrapper">
    <?php if ( ! empty( $subtitle ) ) : ?>
    <<?php echo esc_attr( $subtitle_tag ); ?> class="vigeo-section-subtitle">
        <?php echo wp_kses_post( $subtitle ); ?>
    </<?php echo esc_attr( $subtitle_tag ); ?>>
    <?php endif; ?>

    <?php if ( ! empty( $title ) ) : ?>
    <<?php echo esc_attr( $title_tag ); ?> class="vigeo-section-title">
        <?php echo wp_kses_post( $title ); ?>
    </<?php echo esc_attr( $title_tag ); ?>>
    <?php endif; ?>

    <?php if ( ! empty( $description ) ) : ?>
    <<?php echo esc_attr( $description_tag ); ?> class="vigeo-section-description">
        <?php echo wp_kses_post( $description ); ?>
    </<?php echo esc_attr( $description_tag ); ?>>
    <?php endif; ?>
</div>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<div class="vigeo-section-title-wrapper">



    <# if ( settings.title ) { #>
        <{{{ settings.title_tag }}} class="vigeo-section-title">
            {{{ settings.title }}}
        </{{{ settings.title_tag }}}>
        <# } #>
            <# if ( settings.subtitle ) { #>
                <{{{ settings.subtitle_tag }}} class="vigeo-section-subtitle">
                    {{{ settings.subtitle }}}
                </{{{ settings.subtitle_tag }}}>
                <# } #>
                    <# if ( settings.description ) { #>
                        <{{{ settings.description_tag }}} class="vigeo-section-description">
                            {{{ settings.description }}}
                        </{{{ settings.description_tag }}}>
                        <# } #>

</div>
<?php
    }
}