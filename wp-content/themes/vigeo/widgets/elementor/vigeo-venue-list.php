<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Venue List Widget .
 *
 */
class Vigeo_Venue_List extends Widget_Base {

	public function get_name() {
		return 'vigeovenuelist';
	}

	public function get_title() {
		return __( 'Venue List', 'vigeo' );
	}

	public function get_icon() {
		return 'fa fa-map-marker';
    }

	public function get_categories() {
		return [ 'vigeo' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'venue_list_section',
			[
				'label' => __( 'Venue List', 'vigeo' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
        );

        $this->add_control(
			'venue_count',
			[
				'label' 		=> __( 'No of Venues to show', 'vigeo' ),
                'type' 			=> Controls_Manager::TEXT,
                'default'  		=> __( '3', 'vigeo' )
			]
        );

		$this->add_control(
			'title_count',
			[
				'label' 	=> __( 'Title Length', 'vigeo' ),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __( '6', 'vigeo' ),
			]
		);

		$this->add_control(
			'enable_excerpt',
			[
				'label' 		=> __( 'Enable Excerpt?', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'vigeo' ),
				'label_off' 	=> __( 'Hide', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'excerpt_count',
			[
				'label' 		=> __( 'Excerpt Length', 'vigeo' ),
                'type' 			=> Controls_Manager::TEXT,
                'default'  		=> __( '16', 'vigeo' ),
				'condition' 	=> [ 'enable_excerpt' => 'yes' ],
			]
        );

        $this->add_control(
			'venue_order',
			[
				'label' 		=> __( 'Order', 'vigeo' ),
                'type' 			=> Controls_Manager::SELECT,
                'options'   	=> [
                    'ASC'   		=> __( 'ASC', 'vigeo' ),
                    'DESC'   		=> __( 'DESC', 'vigeo' ),
                ],
                'default'  		=> 'DESC'
			]
        );

        $this->add_control(
			'venue_order_by',
			[
				'label' 	=> __( 'Order By', 'vigeo' ),
                'type' 		=> Controls_Manager::SELECT,
                'options'   => [
                    'ID'    	=> __( 'ID', 'vigeo' ),
                    'author'    => __( 'Author', 'vigeo' ),
                    'title'    	=> __( 'Title', 'vigeo' ),
                    'date'    	=> __( 'Date', 'vigeo' ),
                    'rand'    	=> __( 'Random', 'vigeo' ),
                ],
                'default'  	=> 'ID'
			]
        );

        $this->add_control(
			'view_more_btn_text',
			[
				'label' 		=> __( 'View Details Button Text', 'vigeo' ),
                'type' 			=> Controls_Manager::TEXT,
                'default'   	=> __('View Details','vigeo'),
                'label_block'   => true,
			]
        );

        $this->add_control(
			'exclude_cats',
			[
				'label' 		=> __( 'Exclude Categories', 'vigeo' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
				'options' 		=> $this->vigeo_get_categories(),
			]
        );

        $this->add_control(
			'exclude_tags',
			[
				'label' 		=> __( 'Exclude Tags', 'vigeo' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
				'options' 		=> $this->vigeo_get_tags(),
			]
        );

        $this->add_control(
			'exclude_venue_id',
			[
				'label'         => __( 'Exclude Venue', 'vigeo' ),
                'type'          => Controls_Manager::SELECT2,
                'multiple'      => true,
				'options'       => $this->vigeo_venue_id(),
			]
        );

        $this->end_controls_section();

		$this->start_controls_section(
			'venue_slider_control',
			[
				'label' 	=> __( 'Slider Control', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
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
						'step' 			=> 1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 3,
				],
			]
		);

		$this->add_control(
			'show_navigation',
			[
				'label' 		=> __( 'Show Navigation', 'vigeo' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'vigeo' ),
				'label_off' 	=> __( 'Hide', 'vigeo' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'general_style',
			[
				'label' 	=> __( 'General', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' 			=> 'background',
				'label' 		=> __( 'Background', 'vigeo' ),
				'types' 		=> [ 'classic', 'gradient', 'video' ],
				'selector' 		=> '{{WRAPPER}} .vs-venue-layout2 .venue-content',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' 			=> 'box_shadow',
				'label' 		=> __( 'Box Shadow', 'vigeo' ),
				'selector' 		=> '{{WRAPPER}} .vs-venue-layout2 .venue-content',
			]
		);

		$this->end_controls_section();

        $this->start_controls_section(
			'venue_title_style_section',
			[
				'label' 	=> __( 'Title', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'venue_title_color',
			[
				'label' 		=> __( 'Title Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-title a' => 'color: {{VALUE}}',
				],
			]
        );

        $this->add_control(
			'venue_title_hover_color',
			[
				'label' 		=> __( 'Title Hover Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-title a:hover' => 'color: {{VALUE}}',
				],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'venue_title_typography',
				'label' 	=> __( 'Title Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vs-venue .venue-content .venue-title',
			]
        );

        $this->add_responsive_control(
			'venue_title_margin',
			[
				'label' 		=> __( 'Title Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->add_responsive_control(
			'venue_title_padding',
			[
				'label' 		=> __( 'Title Padding', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
			'venue_desc_style_section',
			[
				'label' 		=> __( 'Excerpt', 'vigeo' ),
				'tab' 			=> Controls_Manager::TAB_STYLE,
				'condition' 	=> [ 'enable_excerpt' => 'yes' ],
			]
        );

        $this->add_control(
			'venue_desc_color',
			[
				'label' 		=> __( 'Excerpt Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-text' => 'color: {{VALUE}}',
                ],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'venue_desc_typography',
				'label' 	=> __( 'Excerpt Typography', 'vigeo' ),
                'selector' 	=> '{{WRAPPER}} .vs-venue .venue-content .venue-text',
			]
        );

        $this->add_responsive_control(
			'venue_desc_margin',
			[
				'label' 		=> __( 'Excerpt Margin', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->add_responsive_control(
			'venue_desc_padding',
			[
				'label' 		=> __( 'Excerpt Padding', 'vigeo' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
		);

        $this->end_controls_section();

		$this->start_controls_section(
			'meta_style',
			[
				'label' 	=> __( 'Meta', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label' 		=> __( 'Meta Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-meta a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'meta_hover_color',
			[
				'label' 		=> __( 'Meta Hover Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'meta_icon_color',
			[
				'label' 		=> __( 'Meta Icon Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-venue .venue-content .venue-meta a i' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'meta_typography',
				'label' 	=> __( 'Meta Typography', 'vigeo' ),
				'selector' 	=> '{{WRAPPER}} .vs-venue .venue-content .venue-meta a',
			]
		);
		
		$this->end_controls_section();

		// Navigation Style Section
		$this->start_controls_section(
			'navigation_style',
			[
				'label' 	=> __( 'Navigation', 'vigeo' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_navigation' => 'yes' ],
			]
		);

		$this->add_control(
			'nav_arrow_color',
			[
				'label' 		=> __( 'Arrow Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'nav_arrow_bg_color',
			[
				'label' 		=> __( 'Arrow Background Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'nav_arrow_hover_color',
			[
				'label' 		=> __( 'Arrow Hover Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'nav_arrow_hover_bg_color',
			[
				'label' 		=> __( 'Arrow Hover Background Color', 'vigeo' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
    }

    public function vigeo_get_categories() {
        $cats = get_terms(array(
            'taxonomy' => 'venue-category',
            'hide_empty' => true,
        ));

        $catarr = [];

        foreach( $cats as $singlecat ) {
            $catarr[$singlecat->term_id] = __($singlecat->name,'vigeo');
        }

        return $catarr;
    }

    public function vigeo_get_tags() {
        $cats = get_terms(array(
            'taxonomy' => 'post_tag',
            'hide_empty' => true,
        ));

        $catarr = [];

        foreach( $cats as $singlecat ) {
            $catarr[$singlecat->term_id] = __($singlecat->name,'vigeo');
        }

        return $catarr;
    }

    // Get Specific Venue
    public function vigeo_venue_id(){
        $args = array(
            'post_type'         => 'venue',
            'posts_per_page'    => -1,
        );

        $vigeo_venue = new WP_Query( $args );

        $postarray = [];

        while( $vigeo_venue->have_posts() ){
            $vigeo_venue->the_post();
            $postarray[get_the_Id()] = get_the_title();
        }
        wp_reset_postdata();
        return $postarray;
    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $exclude_venue = $settings['exclude_venue_id'];

     

$exclude_venue = !empty($settings['exclude_venue_id'])
    ? array_map('intval', (array) $settings['exclude_venue_id'])
    : array();

$args = array(
    'post_type'           => 'venue',
    'posts_per_page'      => intval($settings['venue_count']),
    'order'               => sanitize_text_field($settings['venue_order']),
    'orderby'              => sanitize_text_field($settings['venue_order_by']),
    'ignore_sticky_posts' => true,
);


/*
|--------------------------------------------------------------------------
| Exclude Venue Categories
|--------------------------------------------------------------------------
*/
if (!empty($settings['exclude_cats'])) {

    $exclude_cats = array_map(
        'intval',
        (array) $settings['exclude_cats']
    );

    $args['tax_query'] = array(
        array(
            'taxonomy' => 'venue-category',
            'field'    => 'term_id',
            'terms'    => $exclude_cats,
            'operator' => 'NOT IN',
        ),
    );
}


/*
|--------------------------------------------------------------------------
| Exclude Tags
|--------------------------------------------------------------------------
*/
if (!empty($settings['exclude_tags'])) {

    $args['tag__not_in'] = array_map(
        'intval',
        (array) $settings['exclude_tags']
    );
}


/*
|--------------------------------------------------------------------------
| Exclude Venue IDs
|--------------------------------------------------------------------------
*/
if (!empty($exclude_venue)) {

    $args['post__not_in'] = $exclude_venue;
}


/*
|--------------------------------------------------------------------------
| Query
|--------------------------------------------------------------------------
*/


        $venuelist = new WP_Query( $args );
        if( $venuelist->have_posts() ) {
			$show_nav = ( $settings['show_navigation'] == 'yes' ) ? 'true' : 'false';
			
			?>
<!-- Venue Area -->
<section class="vs-venue-wrapper vs-venue-layout2 link-inherit">
    <div class="container">
        <div class="row vs-carousel vigeo-carousel"
            data-slide-to-show="<?php echo esc_attr($settings['slide_to_show']['size']); ?>"
            data-arrows="<?php echo esc_attr($show_nav); ?>">

            <?php
            while ($venuelist->have_posts()) :
                $venuelist->the_post();

                $venue_id = get_the_ID();

                $countries = wp_get_post_terms($venue_id, 'country');
                $cities    = wp_get_post_terms($venue_id, 'city');

                $country_names = !is_wp_error($countries) ? wp_list_pluck($countries, 'name') : [];
                $city_names    = !is_wp_error($cities) ? wp_list_pluck($cities, 'name') : [];

                $short_description = get_field('short_description', $venue_id);
                $is_featured       = get_field('is_featured', $venue_id);
                $venue_rating = (int) get_field('venue_rating', $venue_id);
				$venue_rating = max(0, min(5, $venue_rating));
            ?>

            <div class="col-lg-4">
                <div class="vs-venue">

                    <?php if (has_post_thumbnail()) : ?>
                    <!-- Venue Image -->
                    <div class="vigeo-image">
                        <a href="<?php echo esc_url(get_permalink()); ?>">
                            <?php the_post_thumbnail('vigeo-image-one', ['class' => 'w-100']); ?>
                        </a>
                        <?php if ($is_featured) : ?>
                        <span class="vigeo-featured">
                            <img src=" <?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/icon-featured.svg"
                                alt="Featured">
                            Featured
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="vigeo-content">
                        <?php if ($venue_rating > 0) : ?>
                        <a href="javascript:void(0);" class="vigeo-rate">
                            <?php for ($i = 1; $i <= $venue_rating; $i++) : ?>
                            <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </a>
                        <?php endif; ?>
                        <?php
                            if (get_the_title()) :
                                $vigeo_title_length = !empty($settings['title_count']) ? $settings['title_count'] : 6;
                            ?>
                        <h3 class="venue-title vigeo-blog-title h4 mb-10">
                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php echo wp_kses_post(wp_trim_words(get_the_title(), $vigeo_title_length, '')); ?>
                            </a>
                        </h3>
                        <?php endif; ?>

                        <?php
                            if ($settings['enable_excerpt'] === 'yes') :
                            ?>
                        <p class="venue-text vigeo-blog-text">
                            <?php echo wp_kses_post($short_description); ?>
                        </p>
                        <?php endif; ?>



                        <div class="venue-meta">

                            <a href="javascript:void(0);" class="vigeo-a-text">
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icon-map-pin.svg'); ?>"
                                    alt="Location" class="meta-icon">

                                <?php
                                    echo esc_html(
                                        implode(', ', $city_names) .
                                        (!empty($city_names) && !empty($country_names) ? ', ' : '') .
                                        implode(', ', $country_names)
                                    );
                                    ?>
                            </a>
                            <?php if (!empty($settings['view_more_btn_text'])) : ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="vigeo-outline-btn">
                                <?php echo esc_html($settings['view_more_btn_text']); ?>

                            </a>
                            <?php endif; ?>



                        </div>

                    </div>

                </div>
            </div>

            <?php
            endwhile;
            wp_reset_postdata();
            ?>

        </div>
    </div>
</section>
<!-- Venue Area End -->
<?php
}
}
}