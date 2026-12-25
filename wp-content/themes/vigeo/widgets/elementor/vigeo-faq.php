<?php
/**
 * Vigeo FAQ Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo FAQ Widget Class
 */
class Vigeo_FAQ_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_faq';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo FAQ', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-help-o';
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
        return [ 'faq', 'questions', 'answers', 'accordion', 'vigeo' ];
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

        // FAQ Style
        $this->add_control(
            'faq_style',
            [
                'label' => esc_html__( 'FAQ Style', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => esc_html__( 'Style 1', 'vigeo' ),
                    '2' => esc_html__( 'Style 2', 'vigeo' ),
                ],
            ]
        );

        // Category Filter
        $this->add_control(
            'faq_category',
            [
                'label' => esc_html__( 'Category', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => $this->get_faq_categories(),
                'default' => '',
                'description' => esc_html__( 'Select a category to filter FAQs. Leave empty to show all.', 'vigeo' ),
            ]
        );

        // Posts Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__( 'Posts Per Page', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => -1,
                'min' => -1,
                'max' => 100,
                'description' => esc_html__( 'Set -1 for all posts.', 'vigeo' ),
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
                    'date' => esc_html__( 'Date', 'vigeo' ),
                    'title' => esc_html__( 'Title', 'vigeo' ),
                    'menu_order' => esc_html__( 'Menu Order', 'vigeo' ),
                    'rand' => esc_html__( 'Random', 'vigeo' ),
                    'ID' => esc_html__( 'ID', 'vigeo' ),
                    'modified' => esc_html__( 'Modified', 'vigeo' ),
                ],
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

        $this->end_controls_section();

        // Style Section - FAQ Container
        $this->start_controls_section(
            'style_container_section',
            [
                'label' => esc_html__( 'Container', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'container_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '20',
                    'right' => '20',
                    'bottom' => '20',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Question
        $this->start_controls_section(
            'style_question_section',
            [
                'label' => esc_html__( 'Question', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'question_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f7f7f7',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-question' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'question_bg_color_active',
            [
                'label' => esc_html__( 'Background Color Active', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#e8e8e8',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-item.active .vigeo-faq-question' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'question_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-question' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'question_text_color_active',
            [
                'label' => esc_html__( 'Text Color Active', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-item.active .vigeo-faq-question' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'question_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-faq-question',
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
                            'size' => 18,
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'question_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '15',
                    'right' => '20',
                    'bottom' => '15',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-question' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'question_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '5',
                    'right' => '5',
                    'bottom' => '5',
                    'left' => '5',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-question' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'question_margin_bottom',
            [
                'label' => esc_html__( 'Margin Bottom', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Answer
        $this->start_controls_section(
            'style_answer_section',
            [
                'label' => esc_html__( 'Answer', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'answer_bg_color',
            [
                'label' => esc_html__( 'Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-answer' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'answer_text_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#666666',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-answer' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'answer_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-faq-answer',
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
                ],
            ]
        );

        $this->add_control(
            'answer_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '15',
                    'right' => '20',
                    'bottom' => '15',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-answer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'answer_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => '0',
                    'right' => '0',
                    'bottom' => '5',
                    'left' => '5',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-answer' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Toggle Icon
        $this->start_controls_section(
            'style_icon_section',
            [
                'label' => esc_html__( 'Toggle Icon', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color_active',
            [
                'label' => esc_html__( 'Icon Color Active', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-item.active .vigeo-faq-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => esc_html__( 'Icon Size', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-faq-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get FAQ categories for select2
     */
    protected function get_faq_categories() {
        $categories = [];
        $terms = get_terms([
            'taxonomy' => 'faq-category',
            'hide_empty' => false,
        ]);

        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                $categories[$term->slug] = $term->name;
            }
        }

        return $categories;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        // FAQ Style
        if( $settings['faq_style'] == '1' ){
            $class = "accordion-style1 layout2";
        }else{
            $class = "accordion accordion-style2";
        }

        // Query args for FAQ custom post type
        $args = [
            'post_type' => 'faq',
            'posts_per_page' => $settings['posts_per_page'] ?? -1,
            'orderby' => $settings['order_by'] ?? 'date',
            'order' => $settings['order'] ?? 'DESC',
            'post_status' => 'publish',
        ];

        // Add category filter if selected
        if (!empty($settings['faq_category'])) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'faq-category',
                    'field' => 'slug',
                    'terms' => $settings['faq_category'],
                ],
            ];
        }

        $faq_query = new \WP_Query($args);

        if( $faq_query->have_posts() ){
            echo '<div class="vigeo-accordion accordion '.esc_attr( $class ).'" id="accordionLayout1">';
                $x = 1;
                while( $faq_query->have_posts() ) {
                    $faq_query->the_post();
                    
                    if( $x == '1' ){
                        $ariaexpanded 	= 'true';
                        $class 			= 'show';
                        $collesed 		= '';
                    }else{
                        $ariaexpanded 	= 'false';
                        $class 			= '';
                        $collesed 		= 'collapsed';
                    }
                    
                    echo '<div class="accordion-item accordion-box">';
                        echo '<h2 class="accordion-header" id="accHead'.esc_attr( $x ).'">';
                            echo '<button class="accordion-button '.esc_attr( $collesed ).'" type="button" data-bs-toggle="collapse" data-bs-target="#accBody'.esc_attr( $x ).'" aria-expanded="'.esc_attr( $ariaexpanded ).'" aria-controls="accBody'.esc_attr( $x ).'">';
                                echo 'Q'.esc_attr( $x ).': '. esc_html( get_the_title() );
                            echo '</button>';
                        echo '</h2>';
                        
                        echo '<div id="accBody'.esc_attr( $x ).'" class="accordion-collapse collapse '.esc_attr( $class ).'" aria-labelledby="accHead'.esc_attr( $x ).'" data-bs-parent="#accordionLayout1">';
                            echo '<div class="accordion-body">';
                                echo '<p class="mb-0">'.esc_html( get_the_content() ).'</p>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                    $x++;
                }
            echo '</div>';
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__('No FAQs found.', 'vigeo') . '</p>';
        }
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<div class="vigeo-faq-wrapper">
    <div class="vigeo-faq-item">
        <div class="vigeo-faq-question">
            <span class="vigeo-faq-question-text">Sample FAQ Question</span>
            <span class="vigeo-faq-icon">+</span>
        </div>
        <div class="vigeo-faq-answer">
            <p>This is a sample answer for the FAQ question. In the live view, this will display the actual FAQ content
                from your custom post type.</p>
        </div>
    </div>

    <div class="vigeo-faq-item active">
        <div class="vigeo-faq-question">
            <span class="vigeo-faq-question-text">Another FAQ Question (Active)</span>
            <span class="vigeo-faq-icon">+</span>
        </div>
        <div class="vigeo-faq-answer">
            <p>This FAQ item is active by default in the editor preview. The toggle functionality works in the live
                view.</p>
        </div>
    </div>
</div>

<style>
.vigeo-faq-wrapper {
    width: 100%;
    max-width: 100%;
}

.vigeo-faq-item {
    margin-bottom: 5px;
    border-radius: 5px;
    overflow: hidden;
}

.vigeo-faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background-color: #f7f7f7;
    color: #333333;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 18px;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s ease;
    user-select: none;
}

.vigeo-faq-item.active .vigeo-faq-question {
    background-color: #e8e8e8;
    color: #000000;
    border-radius: 5px 5px 0 0;
}

.vigeo-faq-question-text {
    flex: 1;
}

.vigeo-faq-icon {
    font-size: 20px;
    color: #333333;
    transition: transform 0.3s ease;
    margin-left: 15px;
    flex-shrink: 0;
}

.vigeo-faq-item.active .vigeo-faq-icon {
    color: #000000;
    transform: rotate(45deg);
}

.vigeo-faq-answer {
    padding: 15px 20px;
    background-color: #ffffff;
    color: #666666;
    font-family: 'Poppins', sans-serif;
    font-weight: 400;
    font-size: 16px;
    line-height: 1.6;
    display: none;
    border-radius: 0 0 5px 5px;
}

.vigeo-faq-item.active .vigeo-faq-answer {
    display: block;
}

.vigeo-faq-answer p:last-child {
    margin-bottom: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.vigeo-faq-item');

    faqItems.forEach(function(item) {
        const question = item.querySelector('.vigeo-faq-question');

        question.addEventListener('click', function() {
            // Toggle active class on clicked item
            item.classList.toggle('active');

            // Optional: Close other items (uncomment if you want only one open at a time)
            // faqItems.forEach(function(otherItem) {
            //     if (otherItem !== item && otherItem.classList.contains('active')) {
            //         otherItem.classList.remove('active');
            //     }
            // });
        });
    });
});
</script>
<?php
    }
}