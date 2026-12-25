<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
/**
 *
 * Team Widget .
 *
 */
class Vigeo_Team_Member extends Widget_Base {

	public function get_name() {
		return 'vigeoteammember';
	}

	public function get_title() {
		return __( 'Vigeo Team Member', 'vigeo' );
	}

	public function get_icon() {
		return 'eicon-person';
    }

	public function get_categories() {
		return [ 'vigeo' ];
	}


	protected function register_controls() {

// Content Section
        $this->start_controls_section(
            'main_content_section',
            [
                'label' => esc_html__( 'Main Content', 'vigeo' ),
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

		$this->start_controls_section(
			'content_section',
			[
				'label'     => __( 'Team Member Content', 'vigeo' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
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

		// Posts Per Page
		$this->add_control(
			'posts_per_page',
			[
				'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 6,
				'min' => -1,
				'max' => 50,
				'description' => esc_html__( 'Use -1 to show all team members.', 'vigeo' ),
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
				'default' => 'title',
				'options' => [
					'title' => esc_html__( 'Title', 'vigeo' ),
					'date' => esc_html__( 'Date', 'vigeo' ),
					'rand' => esc_html__( 'Random', 'vigeo' ),
					'menu_order' => esc_html__( 'Menu Order', 'vigeo' ),
				],
			]
		);

		// Team Version
		$this->add_control(
			'team_version',
			[
				'label' 		=> __( 'Team Version', 'vigeo' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options' 		=> [
					'1'  			=> __( 'Version One', 'vigeo' ),
					'2' 			=> __( 'Version Two', 'vigeo' ),
					'3' 			=> __( 'Version Three', 'vigeo' ),
				],
			]
		);

		$this->add_control(
			'team_style',
			[
				'label' 		=> __( 'Team Style', 'vigeo' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options' 		=> [
					'1'  			=> __( 'Slider', 'vigeo' ),
					'2' 			=> __( 'Grid', 'vigeo' )
				],
			]
		);

		$this->add_responsive_control(
			'per_line',
			[
				'label'              => __( 'Columns per row', 'vigeo' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '3',
				'tablet_default'     => '6',
				'mobile_default'     => '12',
				'options'            => [
					'12' => 'Full Width',
					'6'  => '2 Column',
					'4'  => '3 Column',
					'3'  => '4 Column',
				],
				'frontend_available' => true,
				'condition'		=> [ 'team_style' => '2' ],
			]
		);

        $this->end_controls_section();

		// Slider Settings Section
		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'vigeo' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				'condition'		=> [ 'team_style' => '1' ],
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
					'size' 		=> 4,
				],
			]
		);

		$this->add_control(
			'slider_arrows',
			[
				'label' 		=> __( 'Arrows', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'vigeo' ),
				'label_off' 	=> __( 'No', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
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
				'default' 		=> 'no',
			]
		);

        $this->end_controls_section();

		// Style Section - Section Title
		$this->start_controls_section(
			'style_section_title',
			[
				'label' => esc_html__( 'Section Title', 'vigeo' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'section_title_color',
			[
				'label' => esc_html__( 'Color', 'vigeo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'section_title_typography',
				'label' => esc_html__( 'Typography', 'vigeo' ),
				'selector' => '{{WRAPPER}} .vigeo-team-title',
			]
		);

		$this->add_responsive_control(
			'section_title_margin',
			[
				'label' => esc_html__( 'Margin', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-title-wrap' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Section - Team Member
		$this->start_controls_section(
			'team_member_style_option',
			[
				'label' 	=> __( 'Team Member', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		// Image Style
		$this->add_control(
			'image_heading',
			[
				'label' => esc_html__( 'Image', 'vigeo' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'image_box_shadow',
				'label' => esc_html__( 'Box Shadow', 'vigeo' ),
				'selector' => '{{WRAPPER}} .vigeo-team-img img',
			]
		);

		$this->add_control(
			'person_name_heading',
			[
				'label' => esc_html__( 'Name', 'vigeo' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'person_name_color',
			[
				'label' 		=> __( 'Name Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-name, {{WRAPPER}} .vigeo-team-name a' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'person_name_color_hover',
			[
				'label' 		=> __( 'Name Color Hover', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-name a:hover' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'person_name_typography',
				'label'         => __( 'Name Typography', 'vigeo' ),
                'selector'      => '{{WRAPPER}} .vigeo-team-name',
			]
		);

        $this->add_responsive_control(
			'person_name_margin',
			[
				'label'         => __( 'Name Margin', 'vigeo' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .vigeo-team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

		$this->add_control(
			'person_designation_heading',
			[
				'label' => esc_html__( 'Designation', 'vigeo' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'person_designation_color',
			[
				'label' 		=> __( 'Designation Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-degi' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'person_designation_typography',
				'label'         => __( 'Designation Typography', 'vigeo' ),
                'selector'      => '{{WRAPPER}} .vigeo-team-degi',
			]
		);

        $this->add_responsive_control(
			'person_designation_margin',
			[
				'label'         => __( 'Designation Margin', 'vigeo' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .vigeo-team-degi' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

		$this->end_controls_section();

		// Style Section - Social Profile
		$this->start_controls_section(
			'team_member_profile_style',
			[
				'label' 	=> __( 'Social Profile', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'profile_color',
			[
				'label' 		=> __( 'Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-social a' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'profile_color_hover',
			[
				'label' 		=> __( 'Hover Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-social a:hover' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'profile_bg_color',
			[
				'label' 		=> __( 'Background Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-social a' => 'background-color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'profile_bg_color_hover',
			[
				'label' 		=> __( 'Background Hover Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vigeo-team-social a:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'profile_size',
			[
				'label' => esc_html__( 'Icon Size', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 30,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-social a i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'profile_spacing',
			[
				'label' => esc_html__( 'Spacing Between Icons', 'vigeo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-social a:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Section - Container
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( 'Container', 'vigeo' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'team_background',
			[
				'label' => esc_html__( 'Background Color', 'vigeo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-item' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'team_padding',
			[
				'label' => esc_html__( 'Padding', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'team_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'vigeo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .vigeo-team-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'team_box_shadow',
				'label' => esc_html__( 'Box Shadow', 'vigeo' ),
				'selector' => '{{WRAPPER}} .vigeo-team-item',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
$widget_id = $this->get_id();
		// Query team members
		$args = array(
			'post_type' => 'team-member',
			'posts_per_page' => $settings['posts_per_page'] ?? 6,
			'order' => $settings['order'] ?? 'ASC',
			'orderby' => $settings['order_by'] ?? 'title',
			'ignore_sticky_posts' => true,
		);

		$team_query = new \WP_Query($args);

		if( $settings['team_style'] == '1' ){
			$this->add_render_attribute( 'wrapper', 'class', 'row vigeo-team-carousel' );
		}else{
			$this->add_render_attribute( 'wrapper', 'class', 'row vigeo-team-grid' );
		}
		
		// Grid class
		$column_class = '';
		$grid_classes = [];
		$grid_classes[] = 'col-xl-' . $settings['per_line'];
		$grid_classes[] = 'col-md-' . $settings['per_line_tablet'];
		$grid_classes[] = 'col-sm-' . $settings['per_line_mobile'];
		$grid_classes = implode(' ', $grid_classes);
		$this->add_render_attribute( 'team_gride_classes', 'class', [$grid_classes] );
		

		if( $settings['slider_arrows'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-arrows', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-arrows', 'false' );
		}
		
		if( $settings['slider_autoplay'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'false' );
		}

		if( !empty( $settings['slider_autoplay_speed'] ) ){
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay-speed', $settings['slider_autoplay_speed'] );
		}
		
		if( $settings['slider_infinite'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-infinite', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-infinite', 'false' );
		}

		if( $settings['slider_dots'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-dots', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-dots', 'false' );
		}
		
		if( !empty( $settings['slide_to_show'] ) ){
			$this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
		}

		// Section Title
		$section_title = $settings['section_title'] ?? '';

		// Get widget settings
$title = $settings['title'] ?? '';
$subtitle = $settings['subtitle'] ?? '';
$description = $settings['description'] ?? '';

$title_tag = $settings['title_tag'] ?? 'h2';
$subtitle_tag = $settings['subtitle_tag'] ?? 'h4';
$description_tag = $settings['description_tag'] ?? 'p';

// Add custom classes or data attributes if needed
$wrapper_class = 'vigeo-section-title-wrapper';
$title_class = 'vigeo-section-title';
$subtitle_class = 'vigeo-section-subtitle';
$description_class = 'vigeo-section-description';

if( !empty( $section_title ) ) {
	$column_class='col-lg-6 col-md-6 col-sm-12';
}else{
	$column_class='col-lg-12 col-md-12 col-sm-12';
}


		if( $team_query->have_posts() ){
?>
<section class="vigeo-team-section" id="vigeo-team-section-<?php echo esc_attr($widget_id); ?>">
    <div class="container">
        <div class="row">

            <?php if ( ! empty( $section_title ) ) : ?>
            <div class="<?php echo esc_attr( $column_class ); ?>">

                <div class="team-section-title-default <?php echo esc_attr( $wrapper_class ); ?>">

                    <?php if ( ! empty( $title ) ) : ?>
                    <<?php echo esc_attr( $title_tag ); ?> class="<?php echo esc_attr( $title_class ); ?>">
                        <?php echo wp_kses_post( $title ); ?>
                    </<?php echo esc_attr( $title_tag ); ?>>
                    <?php endif; ?>

                    <?php if ( ! empty( $subtitle ) ) : ?>
                    <<?php echo esc_attr( $subtitle_tag ); ?> class="<?php echo esc_attr( $subtitle_class ); ?>">
                        <?php echo wp_kses_post( $subtitle ); ?>
                    </<?php echo esc_attr( $subtitle_tag ); ?>>
                    <?php endif; ?>

                    <?php if ( ! empty( $description ) ) : ?>
                    <<?php echo esc_attr( $description_tag ); ?> class="<?php echo esc_attr( $description_class ); ?>">
                        <?php echo wp_kses_post( $description ); ?>
                    </<?php echo esc_attr( $description_tag ); ?>>
                    <?php endif; ?>

                </div>
                <div id="teamContent" class="vigeo-team-content">

                </div>

            </div>
            <?php endif; ?>

            <div class="<?php echo esc_attr( $column_class ); ?> ">
                <div class="team-member-bg">
                    <div class="col-lg-9 col-md-9 col-sm-12 mx-auto">

                        <?php if ( ! empty( $section_title ) ) : ?>
                        <div class="vigeo-team-title-wrap">
                            <h2 class="vigeo-team-title">
                                <?php echo esc_html( $section_title ); ?>
                            </h2>
                        </div>
                        <?php endif; ?>

                        <?php $version = $settings['team_version'] ?? '1'; ?>

                        <?php if ( '1' == $version ) : ?>

                        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>

                            <?php while ( $team_query->have_posts() ) : $team_query->the_post();

                                $team_id          = get_the_ID();
                                $team_name        = get_the_title();
                                $team_permalink   = get_the_permalink();
                                $team_image       = get_the_post_thumbnail_url( $team_id, 'blog-sidebar-image' );
                                $team_designation = get_field( 'designation', $team_id );
								$team_quote = get_field('quote', $team_id);

                            ?>

                            <div <?php echo $this->get_render_attribute_string( 'team_gride_classes' ); ?>>

                                <div class="vigeo-team-item vigeo-team-style1"
                                    data-name="<?php echo esc_html( $team_name ); ?>"
                                    data-designation="<?php echo esc_html( $team_designation ); ?>"
                                    data-quote="<?php echo esc_html( $team_quote ); ?>"
                                    data-description="<?php echo get_the_content(); ?>">

                                    <div class="vigeo-team-img">
                                        <?php if ( ! empty( $team_image ) ) : ?>
                                        <a href="javascript:void(0);">
                                            <img src="<?php echo esc_url( $team_image ); ?>"
                                                alt="<?php echo esc_attr( $team_name ); ?>" loading="lazy">
                                        </a>
                                        <?php endif; ?>
                                    </div>

                                    <div class="vigeo-team-content">

                                        <?php if ( ! empty( $team_name ) ) : ?>
                                        <h3 class="vigeo-team-name h4">
                                            <a href="javascript:void(0);">
                                                <?php echo esc_html( $team_name ); ?>
                                            </a>
                                        </h3>
                                        <?php endif; ?>

                                        <?php if ( ! empty( $team_designation ) ) : ?>
                                        <p class="vigeo-team-degi">
                                            <?php echo esc_html( $team_designation ); ?>
                                        </p>
                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                            <?php endwhile; wp_reset_postdata(); ?>

                        </div>

                        <?php elseif ( '2' == $version ) : ?>

                        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>

                            <?php while ( $team_query->have_posts() ) : $team_query->the_post();

                                $team_id          = get_the_ID();
                                $team_name        = get_the_title();
                                $team_permalink   = get_the_permalink();
                                $team_image       = get_the_post_thumbnail_url( $team_id, 'blog-sidebar-image' );
                                $team_designation = get_field( 'designation', $team_id );

                            ?>

                            <div <?php echo $this->get_render_attribute_string( 'team_gride_classes' ); ?>>

                                <div class="vigeo-team-item vigeo-team-style2">

                                    <div class="vigeo-team-img">
                                        <?php if ( ! empty( $team_image ) ) : ?>
                                        <a href="<?php echo esc_url( $team_permalink ); ?>">
                                            <img src="<?php echo esc_url( $team_image ); ?>"
                                                alt="<?php echo esc_attr( $team_name ); ?>" loading="lazy">
                                        </a>
                                        <?php endif; ?>
                                    </div>

                                    <div class="vigeo-team-content">

                                        <?php if ( ! empty( $team_name ) ) : ?>
                                        <h3 class="vigeo-team-name h4">
                                            <a href="<?php echo esc_url( $team_permalink ); ?>">
                                                <?php echo esc_html( $team_name ); ?>
                                            </a>
                                        </h3>
                                        <?php endif; ?>

                                        <?php if ( ! empty( $team_designation ) ) : ?>
                                        <p class="vigeo-team-degi">
                                            <?php echo esc_html( $team_designation ); ?>
                                        </p>
                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                            <?php endwhile; wp_reset_postdata(); ?>

                        </div>

                        <?php elseif ( '3' == $version ) : ?>

                        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>

                            <?php while ( $team_query->have_posts() ) : $team_query->the_post();

                                $team_id          = get_the_ID();
                                $team_name        = get_the_title();
                                $team_permalink   = get_the_permalink();
                                $team_image       = get_the_post_thumbnail_url( $team_id, 'blog-sidebar-image' );
                                $team_designation = get_field( 'designation', $team_id );

                            ?>

                            <div <?php echo $this->get_render_attribute_string( 'team_gride_classes' ); ?>>

                                <div class="vigeo-team-item vigeo-team-style3">

                                    <div class="vigeo-team-img">
                                        <?php if ( ! empty( $team_image ) ) : ?>
                                        <a href="<?php echo esc_url( $team_permalink ); ?>">
                                            <img src="<?php echo esc_url( $team_image ); ?>"
                                                alt="<?php echo esc_attr( $team_name ); ?>" loading="lazy">
                                        </a>
                                        <?php endif; ?>
                                    </div>

                                    <div class="vigeo-team-content">

                                        <?php if ( ! empty( $team_name ) ) : ?>
                                        <h3 class="vigeo-team-name h4">
                                            <a href="<?php echo esc_url( $team_permalink ); ?>">
                                                <?php echo esc_html( $team_name ); ?>
                                            </a>
                                        </h3>
                                        <?php endif; ?>

                                        <?php if ( ! empty( $team_designation ) ) : ?>
                                        <p class="vigeo-team-degi">
                                            <?php echo esc_html( $team_designation ); ?>
                                        </p>
                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                            <?php endwhile; wp_reset_postdata(); ?>

                        </div>

                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
(function($) {
    $(document).ready(function() {

        var container = $('#vigeo-team-section-<?php echo esc_js($widget_id); ?>');
        var defaultSection = container.find('.team-section-title-default');
        var members = container.find('.vigeo-team-item');
        var content = container.find('#teamContent');

        defaultSection.show();
        content.hide();

        function loadMember(member) {

            var name = member.data('name');
            var position = member.data('designation');
            var quote = member.data('quote');
            var about = member.data('description');

            content.html(
                '<h3 class="member-name">' +
                name + ' <span class="member-position">' + position + '</span>' +
                '</h3>' +
                '<em class="member-quote">"' + quote + '"</em>' +
                '<h4 class="about-label">About ' + name + '</h4>' +
                '<div class="about-text">' + about + '</div>'
            );
        }

        members.on('click', function() {

            var member = $(this);

            // Click same member again
            if (member.hasClass('active')) {

                member.removeClass('active');

                content.stop(true, true).fadeOut(250, function() {
                    $(this).empty();

                    defaultSection
                        .hide()
                        .removeClass('fade-up')
                        .fadeIn(250)
                        .addClass('fade-up');
                });

                return;
            }

            members.removeClass('active');
            member.addClass('active');

            loadMember(member);

            defaultSection.stop(true, true).fadeOut(200, function() {

                content
                    .hide()
                    .removeClass('fade-up')
                    .fadeIn(250)
                    .addClass('fade-up');

            });

        });

    });
})(jQuery);
</script>
<?php
}
}
}