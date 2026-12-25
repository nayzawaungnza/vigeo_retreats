<?php
/**
 * Vigeo How It Works Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo How It Works Widget Class
 */
class Vigeo_How_It_Works extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_how_it_works';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo How It Works', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-numbered-list';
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
        return [ 'how it works', 'steps', 'process', 'vigeo', 'retreat' ];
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
        

        // Columns Select
        $this->add_control(
            'columns',
            [
                'label' => esc_html__( 'Columns', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => esc_html__( '1 Column', 'vigeo' ),
                    '2' => esc_html__( '2 Columns', 'vigeo' ),
                    '3' => esc_html__( '3 Columns', 'vigeo' ),
                    '4' => esc_html__( '4 Columns', 'vigeo' ),
                ],
            ]
        );

        // Repeater for Steps
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'step_image',
            [
                'label' => esc_html__( 'Step Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload image for this step.', 'vigeo' ),
            ]
        );

        $repeater->add_control(
            'step_number',
            [
                'label' => esc_html__( 'Step Number', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '01',
                'placeholder' => esc_html__( 'Enter step number', 'vigeo' ),
            ]
        );

        $repeater->add_control(
            'step_title',
            [
                'label' => esc_html__( 'Step Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Tell us your retreat goals',
                'placeholder' => esc_html__( 'Enter step title', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'step_description',
            [
                'label' => esc_html__( 'Step Description', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Share your dates, group size, budget range, and retreat style.',
                'placeholder' => esc_html__( 'Enter step description', 'vigeo' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'steps',
            [
                'label' => esc_html__( 'Steps', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'step_number' => '01',
                        'step_title' => 'Tell us your retreat goals',
                        'step_description' => 'Share your dates, group size, budget range, and retreat style.',
                    ],
                    [
                        'step_number' => '02',
                        'step_title' => 'Venue Selection & Plan',
                        'step_description' => 'You receive venue options, inclusions, and a clear next-step plan.',
                    ],
                    [
                        'step_number' => '03',
                        'step_title' => 'Bookings & Operations',
                        'step_description' => 'We coordinate booking workflows, guest communication, and suppliers.',
                    ],
                ],
                'title_field' => '{{{ step_title }}}',
            ]
        );

        $this->end_controls_section();

        // Style Section - Section Title
        

        // Style Section - Step Container
        $this->start_controls_section(
            'style_step_container',
            [
                'label' => esc_html__( 'Step Container', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'step_gap',
            [
                'label' => esc_html__( 'Gap Between Steps', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item' => 'padding: 0 {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_background',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-inner' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'step_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'step_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-how-item-inner',
            ]
        );

        $this->add_control(
            'step_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_hover_animation',
            [
                'label' => esc_html__( 'Hover Animation', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section - Step Number
        $this->start_controls_section(
            'style_step_number',
            [
                'label' => esc_html__( 'Step Number', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'step_number_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'step_number_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'step_number_border_color',
            [
                'label' => esc_html__( 'Border Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'step_number_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-how-step',
            ]
        );

        $this->add_control(
            'step_number_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_number_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_number_position_top',
            [
                'label' => esc_html__( 'Position Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_number_position_left',
            [
                'label' => esc_html__( 'Position Left', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-step' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Step Title
        $this->start_controls_section(
            'style_step_title',
            [
                'label' => esc_html__( 'Step Title', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'step_title_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'step_title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-how-item-title',
            ]
        );

        $this->add_responsive_control(
            'step_title_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'step_title_alignment',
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
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Step Description
        $this->start_controls_section(
            'style_step_description',
            [
                'label' => esc_html__( 'Step Description', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'step_description_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'step_description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-how-item-desc',
            ]
        );

        $this->add_responsive_control(
            'step_description_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'step_description_alignment',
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
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-desc' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Step Image
        $this->start_controls_section(
            'style_step_image',
            [
                'label' => esc_html__( 'Step Image', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'step_image_height',
            [
                'label' => esc_html__( 'Image Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-image img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_image_object_fit',
            [
                'label' => esc_html__( 'Image Fit', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                    'fill' => esc_html__( 'Fill', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-image img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'step_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'step_image_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-how-item-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get column class based on columns setting
     */
    protected function get_column_class($columns) {
        $classes = [
            '1' => 'col-lg-12 col-md-12 col-sm-12',
            '2' => 'col-lg-6 col-md-6 col-sm-12',
            '3' => 'col-lg-4 col-md-6 col-sm-12',
            '4' => 'col-lg-3 col-md-6 col-sm-12',
        ];
        return isset($classes[$columns]) ? $classes[$columns] : 'col-lg-4 col-md-6 col-sm-12';
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $section_title = $settings['section_title'] ?? '';
        $columns = $settings['columns'] ?? '3';
        $steps = $settings['steps'] ?? [];
        $hover_animation = isset($settings['step_hover_animation']) && $settings['step_hover_animation'] === 'yes' ? 'has-hover' : '';

        $column_class = $this->get_column_class($columns);

        ?>
<section class="vigeo-how-works <?php echo esc_attr($hover_animation); ?>">
    <div class="container">


        <div class="row vigeo-how-grid">

            <?php if ( ! empty( $steps ) ) : ?>
            <?php foreach ( $steps as $step ) : 
                            $step_image = $step['step_image']['url'] ?? '';
                            $step_number = $step['step_number'] ?? '';
                            $step_title = $step['step_title'] ?? '';
                            $step_description = $step['step_description'] ?? '';
                        ?>
            <div class="<?php echo esc_attr($column_class); ?> vigeo-how-item">
                <div class="vigeo-how-item-inner">
                    <div class="vigeo-how-item-image">
                        <?php if ( ! empty( $step_image ) ) : ?>
                        <img src="<?php echo esc_url( $step_image ); ?>" alt="<?php echo esc_attr( $step_title ); ?>"
                            loading="lazy" />
                        <?php else : ?>
                        <img src="<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>"
                            alt="<?php esc_attr_e( 'Placeholder', 'vigeo' ); ?>" loading="lazy" />
                        <?php endif; ?>
                    </div>
                    <?php if ( ! empty( $step_number ) ) : ?>
                    <span class="vigeo-how-step"><?php echo esc_html( $step_number ); ?></span>
                    <?php endif; ?>
                    <?php if ( ! empty( $step_title ) ) : ?>
                    <h3 class="vigeo-how-item-title"><?php echo esc_html( $step_title ); ?></h3>
                    <?php endif; ?>
                    <?php if ( ! empty( $step_description ) ) : ?>
                    <p class="vigeo-how-item-desc"><?php echo esc_html( $step_description ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<# var section_title=settings.section_title || '' ; var columns=settings.columns || '3' ; var steps=settings.steps ||
    []; var hover_animation=settings.step_hover_animation==='yes' ? 'has-hover' : '' ; // Column classes var
    columnClasses={ '1' : 'col-lg-12 col-md-12 col-sm-12' , '2' : 'col-lg-6 col-md-6 col-sm-12' , '3'
    : 'col-lg-4 col-md-6 col-sm-12' , '4' : 'col-lg-3 col-md-6 col-sm-12' }; var columnClass=columnClasses[columns]
    || 'col-lg-4 col-md-6 col-sm-12' ; #>
    <section class="vigeo-how-works {{ hover_animation }}">
        <div class="container">


            <div class="row vigeo-how-grid">

                <# if ( steps.length ) { #>
                    <# _.each( steps, function( step ) { var step_image=step.step_image.url || '' ; var
                        step_number=step.step_number || '' ; var step_title=step.step_title || '' ; var
                        step_description=step.step_description || '' ; #>
                        <div class="{{ columnClass }} vigeo-how-item">
                            <div class="vigeo-how-item-inner">
                                <div class="vigeo-how-item-image">
                                    <# if ( step_image ) { #>
                                        <img src="{{ step_image }}" alt="{{ step_title }}" loading="lazy" />
                                        <# } else { #>
                                            <img src="<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>"
                                                alt="<?php esc_attr_e( 'Placeholder', 'vigeo' ); ?>" loading="lazy" />
                                            <# } #>
                                </div>
                                <# if ( step_number ) { #>
                                    <span class="vigeo-how-step">{{ step_number }}</span>
                                    <# } #>
                                        <# if ( step_title ) { #>
                                            <h3 class="vigeo-how-item-title">{{ step_title }}</h3>
                                            <# } #>
                                                <# if ( step_description ) { #>
                                                    <p class="vigeo-how-item-desc">{{ step_description }}</p>
                                                    <# } #>
                            </div>
                        </div>
                        <# }); #>
                            <# } #>

            </div>
        </div>
    </section>
    <?php
    }
}