<?php
/**
 * Vigeo About Us Count Box Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo About Us Count Box Widget Class
 */
class Vigeo_About_Us_Count_Box_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_about_us_count_box';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo About Us Count Box', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-counter';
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
        return [ 'about', 'count', 'counter', 'vigeo', 'venues' ];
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

        // Top Image
        $this->add_control(
            'top_image',
            [
                'label' => esc_html__( 'Top Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__( 'Upload the top image (right side).', 'vigeo' ),
            ]
        );

        // Bottom Image
        $this->add_control(
            'bottom_image',
            [
                'label' => esc_html__( 'Bottom Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'description' => esc_html__( 'Upload the bottom image (left side).', 'vigeo' ),
            ]
        );

        // Count Number
        $this->add_control(
            'count_number',
            [
                'label' => esc_html__( 'Count Number', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '40+',
                'placeholder' => esc_html__( 'Enter count number (e.g., 40+)', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'Use + for plus sign (e.g., 40+)', 'vigeo' ),
            ]
        );

        // Counter Text
        $this->add_control(
            'counter_text',
            [
                'label' => esc_html__( 'Counter Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Handpicked<br>Exclusive<br>Venues',
                'placeholder' => esc_html__( 'Enter counter text (use &lt;br&gt; for line breaks)', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'Use &lt;br&gt; for line breaks and &lt;span&gt; for inline styling.', 'vigeo' ),
            ]
        );

        // Background Image
        $this->add_control(
            'background_image',
            [
                'label' => esc_html__( 'Background Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => esc_html__( 'Upload a background image (optional).', 'vigeo' ),
            ]
        );

        $this->end_controls_section();

        // Style Section - Container
        $this->start_controls_section(
            'style_container_section',
            [
                'label' => esc_html__( 'Container', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_width',
            [
                'label' => esc_html__( 'Container Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 300,
                        'max' => 800,
                    ],
                    '%' => [
                        'min' => 50,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-img-left' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_height',
            [
                'label' => esc_html__( 'Container Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 300,
                        'max' => 700,
                    ],
                ],
               
                'selectors' => [
                    '{{WRAPPER}} .vigeo-img-left' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'container_background',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-img-left' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Background Image
        $this->start_controls_section(
            'style_background_section',
            [
                'label' => esc_html__( 'Background Image', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'bg_position_x',
            [
                'label' => esc_html__( 'Background Position X', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
               
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'background-position: {{SIZE}}% 85%;',
                ],
            ]
        );

        $this->add_control(
            'bg_position_y',
            [
                'label' => esc_html__( 'Background Position Y', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
               
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'background-position: {{bg_position_x.SIZE}}% {{SIZE}}%;',
                ],
            ]
        );

        $this->add_control(
            'bg_size',
            [
                'label' => esc_html__( 'Background Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'auto',
                'options' => [
                    'auto' => esc_html__( 'Auto', 'vigeo' ),
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'background-size: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bg_repeat',
            [
                'label' => esc_html__( 'Background Repeat', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'no-repeat',
                'options' => [
                    'no-repeat' => esc_html__( 'No Repeat', 'vigeo' ),
                    'repeat' => esc_html__( 'Repeat', 'vigeo' ),
                    'repeat-x' => esc_html__( 'Repeat X', 'vigeo' ),
                    'repeat-y' => esc_html__( 'Repeat Y', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-about-img-wrapper' => 'background-repeat: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Count Number
        $this->start_controls_section(
            'style_count_section',
            [
                'label' => esc_html__( 'Count Number', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'count_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#7076A4',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-count-box h2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'count_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-count-box h2',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Poppins',
                    ],
                    'font_weight' => [
                        'default' => '300',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 90,
                        ],
                    ],
                    'font_style' => [
                        'default' => 'italic',
                    ],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'count_shadow',
                'label' => esc_html__( 'Text Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-count-box h2',
            ]
        );

        $this->add_control(
            'count_position_left',
            [
                'label' => esc_html__( 'Position Left', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-count-box' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'count_position_top',
            [
                'label' => esc_html__( 'Position Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-count-box' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Counter Text
        $this->start_controls_section(
            'style_text_section',
            [
                'label' => esc_html__( 'Counter Text', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#55668D',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-count-box p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-count-box p',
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
                            'size' => 25,
                        ],
                    ],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'text_shadow',
                'label' => esc_html__( 'Text Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-count-box p',
            ]
        );

        $this->end_controls_section();

        // Style Section - Top Image
        $this->start_controls_section(
            'style_top_image_section',
            [
                'label' => esc_html__( 'Top Image', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'top_image_width',
            [
                'label' => esc_html__( 'Image Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-top-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'top_image_position_right',
            [
                'label' => esc_html__( 'Position Right', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-top-image' => 'right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'top_image_position_top',
            [
                'label' => esc_html__( 'Position Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-top-image' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'top_image_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-top-image',
            ]
        );

        $this->add_control(
            'top_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-top-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-top-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Bottom Image
        $this->start_controls_section(
            'style_bottom_image_section',
            [
                'label' => esc_html__( 'Bottom Image', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'bottom_image_width',
            [
                'label' => esc_html__( 'Image Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 550,
                    ],
                    '%' => [
                        'min' => 40,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-bottom-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_image_position_left',
            [
                'label' => esc_html__( 'Position Left', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-bottom-image' => 'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_image_position_top',
            [
                'label' => esc_html__( 'Position Top', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 300,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 40,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 140,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-bottom-image' => 'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'bottom_image_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-bottom-image',
            ]
        );

        $this->add_control(
            'bottom_image_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-bottom-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-bottom-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        $top_image = $settings['top_image']['url'] ?? '';
        $bottom_image = $settings['bottom_image']['url'] ?? '';
        $background_image = $settings['background_image']['url'] ?? '';
        $count_number = $settings['count_number'] ?? '40+';
        $counter_text = $settings['counter_text'] ?? 'Handpicked<br>Exclusive<br>Venues';

        $wrapper_style = '';
        if ( ! empty( $background_image ) ) {
            $wrapper_style = 'background-image: url(' . esc_url( $background_image ) . ');';
        }
        ?>
<div class="vigeo-about-img-wrapper" style="<?php echo esc_attr( $wrapper_style ); ?>">
    <div class="vigeo-img-left">
        <!-- Top area: count + top image -->
        <div class="top-area">
            <div class="vigeo-count-box">
                <?php if ( ! empty( $count_number ) ) : ?>
                <h2><?php echo wp_kses_post( $count_number ); ?></h2>
                <?php endif; ?>
                <?php if ( ! empty( $counter_text ) ) : ?>
                <p><?php echo wp_kses_post( $counter_text ); ?></p>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $top_image ) ) : ?>
            <div class="vigeo-top-image">
                <img src="<?php echo esc_url( $top_image ); ?>"
                    alt="<?php esc_attr_e( 'Retreat venue top view', 'vigeo' ); ?>" loading="lazy" />
            </div>
            <?php endif; ?>
        </div>

        <?php if ( ! empty( $bottom_image ) ) : ?>
        <div class="vigeo-bottom-image">
            <img src="<?php echo esc_url( $bottom_image ); ?>"
                alt="<?php esc_attr_e( 'Retreat venue bottom view', 'vigeo' ); ?>" loading="lazy" />
        </div>
        <?php endif; ?>
    </div>
</div>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<# var top_image=settings.top_image.url || '' ; var bottom_image=settings.bottom_image.url || '' ; var
    background_image=settings.background_image.url || '' ; var count_number=settings.count_number || '40+' ; var
    counter_text=settings.counter_text || 'Handpicked<br>Exclusive<br>Venues' ; var wrapper_style='' ; if (
    background_image ) { wrapper_style='background-image: url(' + background_image + ');' ; } #>
    <div class="vigeo-about-img-wrapper" style="{{ wrapper_style }}">
        <div class="vigeo-img-left">
            <!-- Top area: count + top image -->
            <div class="top-area">
                <# if ( count_number ) { #>
                    <div class="vigeo-count-box">
                        <# if ( count_number ) { #>
                            <h2>{{{ count_number }}}</h2>
                            <# } #>
                                <# if ( counter_text ) { #>
                                    <p>{{{ counter_text }}}</p>
                                    <# } #>
                    </div>
                    <# } #>
                        <# if ( top_image ) { #>
                            <div class="vigeo-top-image">
                                <img src="{{ top_image }}"
                                    alt="<?php esc_attr_e( 'Retreat venue top view', 'vigeo' ); ?>" loading="lazy" />
                            </div>
                            <# } #>
            </div>

            <# if ( bottom_image ) { #>
                <div class="vigeo-bottom-image">
                    <img src="{{ bottom_image }}" alt="<?php esc_attr_e( 'Retreat venue bottom view', 'vigeo' ); ?>"
                        loading="lazy" />
                </div>
                <# } #>
        </div>
    </div>
    <?php
    }
}