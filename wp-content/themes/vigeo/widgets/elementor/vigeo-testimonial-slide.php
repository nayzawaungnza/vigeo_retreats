<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Testimonial Slider Widget .
 *
 */
class Vigeo_Testimonial_Slide extends Widget_Base{

	public function get_name() {
		return 'vigeo_testimonial_slide';
	}

	public function get_title() {
		return __( 'Vigeo Testimonial Slide', 'vigeo' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
    }

	public function get_categories() {
		return [ 'vigeo' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' 	=> __( 'Content', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
		);

		// Section Title
		$this->add_control(
			'section_title',
			[
				'label' => esc_html__( 'Section Title', 'vigeo' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Enter section title', 'vigeo' ),
				'label_block' => true,
			]
		);

		// Section Sub Title
		$this->add_control(
			'section_sub_title',
			[
				'label' => esc_html__( 'Section Sub Title', 'vigeo' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Enter section sub title', 'vigeo' ),
				'label_block' => true,
			]
		);

		// Posts Per Page
		$this->add_control(
			'posts_per_page',
			[
				'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 6,
				'min' => -1,
				'max' => 50,
				'description' => esc_html__( 'Use -1 to show all testimonials.', 'vigeo' ),
			]
		);

		// Order
		$this->add_control(
			'order',
			[
				'label' => esc_html__( 'Order', 'vigeo' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'ASC',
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
				'type' => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'title' => esc_html__( 'Title', 'vigeo' ),
					'date' => esc_html__( 'Date', 'vigeo' ),
					'rand' => esc_html__( 'Random', 'vigeo' ),
				],
			]
		);

		// Show Rating
		$this->add_control(
			'show_rating',
			[
				'label' => esc_html__( 'Show Rating', 'vigeo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'vigeo' ),
				'label_off' => esc_html__( 'No', 'vigeo' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		// Show Navigation Arrows
		$this->add_control(
			'show_navigation',
			[
				'label' => esc_html__( 'Show Navigation Arrows', 'vigeo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'vigeo' ),
				'label_off' => esc_html__( 'No', 'vigeo' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

        $this->end_controls_section();

		// Slider Control Section
		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'vigeo' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'slide_to_show',
			[
				'label' 		=> __( 'Slide To Show', 'vigeo' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px' ],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 10,
						'step'			=> 1,
					],
				],
				'default' 	=> [
					'unit' 		=> 'px',
					'size' 		=> 3,
				],
			]
		);

		$this->add_control(
			'slider_autoplay',
			[
				'label' 		=> __( 'Autoplay', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'vigeo' ),
				'label_off' 	=> __( 'No', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'slider_autoplay_speed',
			[
				'label' => esc_html__( 'Autoplay Speed (ms)', 'vigeo' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 3000,
				'min' => 1000,
				'max' => 10000,
				'step' => 500,
				'condition' => [
					'slider_autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'slider_infinite',
			[
				'label' 		=> __( 'Infinite Loop', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'vigeo' ),
				'label_off' 	=> __( 'No', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'slider_dots',
			[
				'label' 		=> __( 'Dots', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'vigeo' ),
				'label_off' 	=> __( 'No', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

        $this->end_controls_section();

		// Style Section - Section Title
		$this->start_controls_section(
			'style_section_title',
			[
				'label' 	=> __( 'Section Title / Sub Title', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

		// Section Title Style
		$this->add_control(
			'title_heading',
			[
				'label' => esc_html__( 'Title', 'vigeo' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'title_typography',
				'label' 	=> __( 'Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vigeo-testi-title',
			]
        );

        $this->add_responsive_control(
			'title_margin',
			[
				'label' 		=> __( 'Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

		// Section Sub Title Style
		$this->add_control(
			'sub_title_heading',
			[
				'label' => esc_html__( 'Sub Title', 'vigeo' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'sub_title_color',
			[
				'label' 		=> __( 'Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-sub-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'sub_title_typography',
				'label' 	=> __( 'Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vigeo-testi-sub-title',
			]
        );

        $this->add_responsive_control(
			'sub_title_margin',
			[
				'label' 		=> __( 'Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

		$this->add_responsive_control(
			'section_title_alignment',
			[
				'label' => esc_html__( 'Alignment', 'vigeo' ),
				'type' => Controls_Manager::CHOOSE,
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
					'{{WRAPPER}} .vigeo-testi-title-wrap' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Section - General
		$this->start_controls_section(
			'testimonial_general',
			[
				'label' 	=> __( 'General', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

		$this->add_control(
			'testimonial_box_bg_color',
			[
				'label' 		=> __( 'Box Background Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-item' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'testimonial_box_padding',
			[
				'label' => esc_html__( 'Box Padding', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'testimonial_box_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' 		=> 'box_shadow',
				'label' 	=> __( 'Box Shadow', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vigeo-testi-item',
			]
		);

		$this->add_control(
			'testimonial_rating_color',
			[
				'label' 		=> __( 'Rating Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-rating' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'testimonial_rating_size',
			[
				'label' => esc_html__( 'Rating Size', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 30,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-rating i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Section - Client Name
        $this->start_controls_section(
			'testimonial_client_name_style_section',
			[
				'label' 	=> __( 'Client Name', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'testimonial_client_name_color',
			[
				'label' 		=> __( 'Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-name' => 'color: {{VALUE}}',
				],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'testimonial_client_name_typography',
				'label' 	=> __( 'Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vigeo-testi-name',
			]
        );

        $this->add_responsive_control(
			'testimonial_client_name_margin',
			[
				'label' 		=> __( 'Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->end_controls_section();

        // Style Section - Client Feedback
        $this->start_controls_section(
			'testimonial_client_feedback_style_section',
			[
				'label' 	=> __( 'Client Feedback', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'testimonial_client_feedback_color',
			[
				'label' 	=> __( 'Color', 'vigeo' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-text' => 'color: {{VALUE}}',
				],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'testimonial_client_feedback_typography',
				'label' 	=> __( 'Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vigeo-testi-text',
			]
        );

        $this->add_responsive_control(
			'testimonial_client_feedback_margin',
			[
				'label' 		=> __( 'Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-testi-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->end_controls_section();

        // Style Section - Client Image
        $this->start_controls_section(
			'testimonial_client_image_style_section',
			[
				'label' 	=> __( 'Client Image', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'client_image_width',
			[
				'label' => esc_html__( 'Image Width', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 30,
						'max' => 150,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 60,
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-avatar' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .vigeo-testi-avatar img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'client_image_height',
			[
				'label' => esc_html__( 'Image Height', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 30,
						'max' => 150,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 60,
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-avatar' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .vigeo-testi-avatar img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'client_image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => '50',
					'right' => '50',
					'bottom' => '50',
					'left' => '50',
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .vigeo-testi-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'client_image_margin',
			[
				'label' => esc_html__( 'Margin', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-avatar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

        $this->end_controls_section();

        // Style Section - Dots
        $this->start_controls_section(
			'style_dots',
			[
				'label' 	=> __( 'Dots', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'dots_color',
			[
				'label' => esc_html__( 'Dot Color', 'vigeo' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#D1D5DB',
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-slider .slick-dots li button:before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dots_active_color',
			[
				'label' => esc_html__( 'Dot Active Color', 'vigeo' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#E8A87C',
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-slider .slick-dots li.slick-active button:before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dots_size',
			[
				'label' => esc_html__( 'Dot Size', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 5,
						'max' => 20,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-slider .slick-dots li button:before' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'dots_position_top',
			[
				'label' => esc_html__( 'Position Top', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => -50,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-testi-slider .slick-dots' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}
	
	protected function render() {

		$settings = $this->get_settings_for_display();

		// Query testimonials
		$args = array(
			'post_type' => 'testimonial',
			'posts_per_page' => $settings['posts_per_page'] ?? 6,
			'order' => $settings['order'] ?? 'ASC',
			'order_by' => $settings['order_by'] ?? 'date',
			'ignore_sticky_posts' => true,
		);

		$testimonials = new \WP_Query($args);

		$section_title = $settings['section_title'] ?? '';
		$section_sub_title = $settings['section_sub_title'] ?? '';
		$show_rating = isset($settings['show_rating']) && $settings['show_rating'] === 'yes';
		$show_navigation = isset($settings['show_navigation']) && $settings['show_navigation'] === 'yes';
		
		// Slider settings
		$slide_to_show = $settings['slide_to_show']['size'] ?? 3;
		$autoplay = isset($settings['slider_autoplay']) && $settings['slider_autoplay'] === 'yes';
		$autoplay_speed = $settings['slider_autoplay_speed'] ?? 3000;
		$infinite = isset($settings['slider_infinite']) && $settings['slider_infinite'] === 'yes';
		$dots = isset($settings['slider_dots']) && $settings['slider_dots'] === 'yes';

		$this->add_render_attribute( 'wrapper', 'class', 'row vigeo-testi-slider' );
		$this->add_render_attribute( 'wrapper', 'data-slide-to-show', $slide_to_show );
		$this->add_render_attribute( 'wrapper', 'data-autoplay', $autoplay ? 'true' : 'false' );
		$this->add_render_attribute( 'wrapper', 'data-autoplay-speed', $autoplay_speed );
		$this->add_render_attribute( 'wrapper', 'data-infinite', $infinite ? 'true' : 'false' );
		$this->add_render_attribute( 'wrapper', 'data-dots', $dots ? 'true' : 'false' );
		$this->add_render_attribute( 'wrapper', 'data-arrows', $show_navigation ? 'true' : 'false' );

		if( $testimonials->have_posts() ):

		?>
<section class="vigeo-testimonial-section">
    <div class="container">
        <?php if( ! empty( $section_title ) || ! empty( $section_sub_title ) ): ?>
        <div class="vigeo-testi-title-wrap">
            <?php if( ! empty( $section_sub_title ) ): ?>
            <span class="vigeo-testi-sub-title"><?php echo esc_html( $section_sub_title ); ?></span>
            <?php endif; ?>
            <?php if( ! empty( $section_title ) ): ?>
            <h2 class="vigeo-testi-title"><?php echo esc_html( $section_title ); ?></h2>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
            <?php while( $testimonials->have_posts() ): $testimonials->the_post(); 
						$testimonial_id = get_the_ID();
						$client_name = get_the_title();
						$client_feedback = get_the_content();
						$client_image = get_the_post_thumbnail_url( $testimonial_id, 'blog-sidebar-image' );
						$rating = get_field( 'testimonials_rating', $testimonial_id ) ?: 5;
					?>
            <div class="col-lg-4">
                <div class="vigeo-testi-item">
                    <div class="vigeo-testi-content">
                        <div class="vigeo-test-panel">
                            <?php if( $show_rating ): ?>
                            <div class="vigeo-testi-rating">
                                <?php for( $i = 1; $i <= 5; $i++ ): ?>
                                <i class="fas fa-star <?php echo $i <= $rating ? 'active' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <?php endif; ?>
                            <div class="quote">
                                <img class="vigeo-quote"
                                    src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/Vigeo_Quote.svg' ); ?>"
                                    alt="Quote" loading="lazy" />
                                <img class="vigeo-quote-active"
                                    src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/Vigeo_Quote_Active.svg' ); ?>"
                                    alt="Quote" loading="lazy" />
                            </div>
                        </div>


                        <?php if( ! empty( $client_feedback ) ): ?>
                        <div class="vigeo-testi-text"><?php echo wp_kses_post( $client_feedback ); ?></div>
                        <?php endif; ?>

                        <div class="vigeo-testi-author">
                            <?php if( ! empty( $client_image ) ): ?>
                            <div class="vigeo-testi-avatar">
                                <img src="<?php echo esc_url( $client_image ); ?>"
                                    alt="<?php echo esc_attr( $client_name ); ?>" loading="lazy" />
                            </div>
                            <?php endif; ?>
                            <div class="vigeo-testi-author-info">
                                <?php if( ! empty( $client_name ) ): ?>
                                <h3 class="vigeo-testi-name"><?php echo esc_html( $client_name ); ?></h3>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php
		endif;
	}
}