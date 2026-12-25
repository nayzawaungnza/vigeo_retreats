<?php
/**
 * Vigeo Team Member Widget
 *
 * @package Vigeo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Team Member Widget Class
 */
class Vigeo_Team_Member_Style extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'vigeo_team_member_style';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Vigeo Team Member Style 2', 'vigeo');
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
        return ['team', 'member', 'vigeo', 'profile', 'grid'];
    }

    /**
     * Get script dependencies
     */
    public function get_script_depends()
    {
        return ['jquery'];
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

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => esc_html__('Section Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'The Dream Team',
                'placeholder' => esc_html__('Enter section title', 'vigeo'),
                'label_block' => true,
            ]
        );
        
        // Section Description
        $this->add_control(
            'section_description',
            [
                'label' => esc_html__('Section Description', 'vigeo'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '',
                'placeholder' => esc_html__('Enter section description (allow HTML)', 'vigeo'),
                'label_block' => true,
            ]
        );

        // Select Team Members
        $this->add_control(
            'team_members',
            [
                'label' => esc_html__('Select Team Members', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_team_members_options(),
                'default' => [],
                'label_block' => true,
                'description' => esc_html__('Select team members to display. Leave empty to show all.', 'vigeo'),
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
                    'rand' => esc_html__('Random', 'vigeo'),
                    'menu_order' => esc_html__('Menu Order', 'vigeo'),
                ],
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => esc_html__('Ascending', 'vigeo'),
                    'DESC' => esc_html__('Descending', 'vigeo'),
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Left Content
        $this->start_controls_section(
            'style_left_section',
            [
                'label' => esc_html__('Left Content', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Title Style
        $this->add_control(
            'heading_title_style',
            [
                'label' => esc_html__('Title', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .team-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .team-title',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin Bottom', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .team-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Member Name Style
        $this->add_control(
            'heading_name_style',
            [
                'label' => esc_html__('Member Name', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .member-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .member-name',
            ]
        );

        $this->add_responsive_control(
            'name_margin',
            [
                'label' => esc_html__('Margin Bottom', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
               
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .member-name' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Position Style
        $this->add_control(
            'heading_position_style',
            [
                'label' => esc_html__('Position', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'position_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .member-position' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'position_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .member-position',
            ]
        );

        // Quote Style
        $this->add_control(
            'heading_quote_style',
            [
                'label' => esc_html__('Quote', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'quote_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .member-quote' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'quote_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .member-quote',
            ]
        );

        // About Label Style
        $this->add_control(
            'heading_about_label_style',
            [
                'label' => esc_html__('About Label', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'about_label_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .about-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'about_label_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .about-label',
            ]
        );

        // About Text Style
        $this->add_control(
            'heading_about_text_style',
            [
                'label' => esc_html__('About Text', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'about_text_color',
            [
                'label' => esc_html__('Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-left .about-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'about_text_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .vigeo-team-left .about-text',
            ]
        );

        $this->end_controls_section();

        // Style Section - Grid
        $this->start_controls_section(
            'style_grid_section',
            [
                'label' => esc_html__('Grid', 'vigeo'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'grid_gap',
            [
                'label' => esc_html__('Grid Gap', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-team-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Member Item Style
        $this->add_control(
            'heading_member_item_style',
            [
                'label' => esc_html__('Member Item', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'member_border_radius',
            [
                'label' => esc_html__('Border Radius', 'vigeo'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '8',
                    'right' => '8',
                    'bottom' => '8',
                    'left' => '8',
                ],
                'selectors' => [
                    '{{WRAPPER}} .member' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'active_border_color',
            [
                'label' => esc_html__('Active Border Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#9F92BF',
                'selectors' => [
                    '{{WRAPPER}} .member.active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'active_border_width',
            [
                'label' => esc_html__('Active Border Width', 'vigeo'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 4,
                ],
                'selectors' => [
                    '{{WRAPPER}} .member.active' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Member Name Tag Style
        $this->add_control(
            'heading_member_tag_style',
            [
                'label' => esc_html__('Member Name Tag', 'vigeo'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'tag_background',
            [
                'label' => esc_html__('Background Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#F9F6FF',
                'selectors' => [
                    '{{WRAPPER}} .member span' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tag_color',
            [
                'label' => esc_html__('Text Color', 'vigeo'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#2A153C',
                'selectors' => [
                    '{{WRAPPER}} .member span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'tag_typography',
                'label' => esc_html__('Typography', 'vigeo'),
                'selector' => '{{WRAPPER}} .member span',
            ]
        );

        $this->add_control(
            'tag_border_radius',
            [
                'label' => esc_html__('Tag Border Radius', 'vigeo'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => '9',
                    'right' => '9',
                    'bottom' => '9',
                    'left' => '9',
                ],
                'selectors' => [
                    '{{WRAPPER}} .member span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Get team members options for select control
     */
    protected function get_team_members_options()
    {
        $args = [
            'post_type' => 'team-member',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC',
        ];

        $members = get_posts($args);
        $options = [];

        foreach ($members as $member) {
            $options[$member->ID] = $member->post_title;
        }

        return $options;
    }

    /**
     * Get team member data
     */
    protected function get_team_member_data($post_id)
    {
        $data = [
            'name' => get_the_title($post_id),
            'position' => get_field('designation', $post_id) ?: '',
            'quote' => get_field('quote', $post_id) ?: '',
            'about' => apply_filters('the_content', get_post_field('post_content', $post_id)),
            'image' => '',
        ];

        // Get featured image
        if (has_post_thumbnail($post_id)) {
            $image_id = get_post_thumbnail_id($post_id);
            $image_url = wp_get_attachment_image_url($image_id, 'medium');
            $data['image'] = $image_url;
        }

        return $data;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $section_title = $settings['section_title'] ?? 'The Dream Team';
        $section_description = $settings['section_description'] ?? '';
        $selected_members = $settings['team_members'] ?? [];
        $order_by = $settings['order_by'] ?? 'date';
        $order = $settings['order'] ?? 'ASC';

        // Build query args
        $args = [
            'post_type' => 'team-member',
            'posts_per_page' => -1,
            'orderby' => $order_by,
            'order' => $order,
            'ignore_sticky_posts' => true,
        ];

        // If specific members are selected
        if (!empty($selected_members)) {
            $args['post__in'] = $selected_members;
            $args['orderby'] = 'post__in';
        }

        $team_query = new \WP_Query($args);
        $members_data = [];

        if ($team_query->have_posts()) {
            while ($team_query->have_posts()) {
                $team_query->the_post();
                $post_id = get_the_ID();
                $members_data[] = $this->get_team_member_data($post_id);
            }
            wp_reset_postdata();
        }

        // If no members found, use default data
        if (empty($members_data)) {
            $members_data = [
                [
                    'name' => 'Alexandra',
                    'position' => 'Founder & Director',
                    'quote' => 'Two Decades In The Game...',
                    'about' => 'Meet Alexandra — A Two-Decade Veteran in the wellness industry...',
                    'image' => 'https://via.placeholder.com/300x210',
                ],
                [
                    'name' => 'John',
                    'position' => 'Business Director',
                    'quote' => 'Business Is About People.',
                    'about' => 'John manages all international partnerships and business development.',
                    'image' => 'https://via.placeholder.com/300x210',
                ],
                [
                    'name' => 'Emma',
                    'position' => 'Marketing',
                    'quote' => 'Creativity Wins.',
                    'about' => 'Emma leads marketing and creative strategy.',
                    'image' => 'https://via.placeholder.com/200x175',
                ],
                [
                    'name' => 'Lisa',
                    'position' => 'Operations',
                    'quote' => 'Details Matter.',
                    'about' => 'Lisa handles operations and logistics.',
                    'image' => 'https://via.placeholder.com/200x175',
                ],
                [
                    'name' => 'Jane',
                    'position' => 'Support',
                    'quote' => 'Always Here.',
                    'about' => 'Jane supports customers and ensures satisfaction.',
                    'image' => 'https://via.placeholder.com/200x175',
                ],
                [
                    'name' => 'Amy',
                    'position' => 'Sales',
                    'quote' => 'Connections First.',
                    'about' => 'Amy manages sales and client relationships.',
                    'image' => 'https://via.placeholder.com/200x175',
                ],
                [
                    'name' => 'Kim',
                    'position' => 'Finance',
                    'quote' => 'Numbers Tell Stories.',
                    'about' => 'Kim handles finance and budgeting.',
                    'image' => 'https://via.placeholder.com/200x175',
                ],
            ];
        }

        // Get the first member as active
        $active_member = !empty($members_data) ? $members_data[0] : null;

        ?>
<div class="vigeo-team-wrapper" id="vigeo-team-<?php echo esc_attr($widget_id); ?>">
    <div class="vigeo-team">
        <div class="vigeo-team-left">
            <?php if (!empty($section_title)): ?>
            <h2 class="team-title"><?php echo esc_html($section_title); ?></h2>
            <?php endif; ?>

            <?php if (!empty($section_description)) : ?>
            <div class="team-description">
                <?php echo wp_kses_post($section_description); ?>
            </div>
            <?php endif; ?>

            <div id="teamContent">
                <?php if ($active_member): ?>
                <h3 class="member-name"><?php echo esc_html($active_member['name']); ?> <span
                        class="member-position"><?php echo esc_html($active_member['position']); ?></span></h3>

                <em class="member-quote">"<?php echo esc_html($active_member['quote']); ?>"</em>
                <h4 class="about-label" style="margin-top:40px;">About <?php echo esc_html($active_member['name']); ?>
                </h4>
                <div class="about-text"><?php echo wp_kses_post($active_member['about']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="vigeo-team-right">
            <div class="vigeo-team-grid">
                <?php foreach ($members_data as $index => $member): ?>
                <div class="member <?php echo $index === 0 ? 'active' : ''; ?>"
                    data-name="<?php echo esc_attr($member['name']); ?>"
                    data-position="<?php echo esc_attr($member['position']); ?>"
                    data-quote="<?php echo esc_attr($member['quote']); ?>"
                    data-about="<?php echo esc_attr($member['about']); ?>">
                    <?php if (!empty($member['image'])): ?>
                    <img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/300x210" alt="<?php echo esc_attr($member['name']); ?>">
                    <?php endif; ?>
                    <span><?php echo esc_html($member['name']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.team-title {
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 40px;
    line-height: 54px;
    letter-spacing: 0%;
    vertical-align: middle;
}

.team-description {
    margin-bottom: 30px;
}

.vigeo-team-wrapper .vigeo-team {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: start;
}

.vigeo-team-wrapper .vigeo-team-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 18px;
}

.vigeo-team-wrapper .member {
    position: relative;
    cursor: pointer;
    overflow: hidden;
    border-radius: 8px;
    border: 4px solid transparent;
    transition: all 0.3s ease;
}

.vigeo-team-wrapper .member.active {
    border-color: #9F92BF;
    box-shadow: 1px 1px 15.9px 2px rgba(159, 146, 191, 0.4);
}

.member-quote {
    font-family: Poppins;
    font-weight: 400;
    font-style: italic;
    font-size: 16px;
    color: #545555;
    line-height: 28px;
    letter-spacing: 0%;
    text-transform: capitalize;
}

.about-label {
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 28px;
    line-height: 54px;
    letter-spacing: 0%;
    text-transform: capitalize;
}

.about-text {
    font-family: Poppins;
    font-weight: 400;
    color: #545555;
    font-size: 16px;
    line-height: 28px;
    letter-spacing: 0%;
    text-transform: capitalize;
}

.vigeo-team-wrapper .member img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.vigeo-team-wrapper .member:nth-child(1) {
    grid-column: span 3;
    height: 210px;
}

.vigeo-team-wrapper .member:nth-child(2) {
    grid-column: span 3;
    height: 210px;
}

.vigeo-team-wrapper .member:nth-child(3),
.vigeo-team-wrapper .member:nth-child(4),
.vigeo-team-wrapper .member:nth-child(5) {
    grid-column: span 2;
    height: 175px;
}

.vigeo-team-wrapper .member:nth-child(6),
.vigeo-team-wrapper .member:nth-child(7),
.vigeo-team-wrapper .member:nth-child(8) {
    grid-column: span 2;
    height: 175px;
}


.vigeo-team-wrapper .member.active {
    outline-offset: -1px;
    box-shadow: 1px 1px 15.9px 2px #9F92BF;
    border: 4px solid #F9F6FF;
}


.vigeo-team-wrapper .member span {
    position: absolute;
    left: -4px;
    bottom: -4px;
    background: #F9F6FF;
    padding: 11px 25px;
    border-radius: 9px;
    font-family: Poppins;
    color: #2A153C;
    font-size: 20px;
    letter-spacing: 0%;
    font-weight: 600;
    display: none;
}

.vigeo-team-wrapper .member.active span {
    display: block;
}

.vigeo-team-wrapper .vigeo-team-left .member-name {
    margin-bottom: 10px;
    font-family: Poppins;
    font-weight: 600;
    color: #2A153C;
    font-size: 28px;
    line-height: 54px;
    letter-spacing: 0%;
    text-transform: capitalize;
}

.vigeo-team-wrapper .vigeo-team-left .member-position {
    margin-bottom: 5px;
    font-family: Poppins;
    font-weight: 400;
    color: #6B5B7B;
    font-size: 18px;
    line-height: 28px;
}

.vigeo-team-wrapper .vigeo-team-left p {
    line-height: 1.8;
}

@media (max-width: 991px) {
    .vigeo-team-wrapper .vigeo-team {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .vigeo-team-wrapper .vigeo-team-grid {
        grid-template-columns: repeat(4, 1fr);
    }

    .vigeo-team-wrapper .member:nth-child(1),
    .vigeo-team-wrapper .member:nth-child(2) {
        grid-column: span 2;
        height: 180px;
    }

    .vigeo-team-wrapper .member:nth-child(3),
    .vigeo-team-wrapper .member:nth-child(4),
    .vigeo-team-wrapper .member:nth-child(5),
    .vigeo-team-wrapper .member:nth-child(6),
    .vigeo-team-wrapper .member:nth-child(7),
    .vigeo-team-wrapper .member:nth-child(8) {
        grid-column: span 2;
        height: 150px;
    }
}

@media (max-width: 576px) {
    .vigeo-team-wrapper .vigeo-team-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .vigeo-team-wrapper .member:nth-child(1),
    .vigeo-team-wrapper .member:nth-child(2) {
        grid-column: span 1;
        height: 150px;
    }

    .vigeo-team-wrapper .member:nth-child(3),
    .vigeo-team-wrapper .member:nth-child(4),
    .vigeo-team-wrapper .member:nth-child(5),
    .vigeo-team-wrapper .member:nth-child(6),
    .vigeo-team-wrapper .member:nth-child(7),
    .vigeo-team-wrapper .member:nth-child(8) {
        grid-column: span 1;
        height: 130px;
    }

    .vigeo-team-wrapper .member span {
        font-size: 12px;
        padding: 6px 12px;
        left: -2px;
        bottom: -2px;
    }
}
</style>

<script>
(function($) {
    $(document).ready(function() {
        var container = $('#vigeo-team-<?php echo esc_js($widget_id); ?>');
        var members = container.find('.member');
        var content = container.find('#teamContent');

        function loadMember(member) {
            var name = member.data('name');
            var position = member.data('position');
            var quote = member.data('quote');
            var about = member.data('about');

            content.html(
                '<h3 class="member-name">' + name + '</h3>' +
                '<h4 class="member-position">' + position + '</h4>' +
                '<em class="member-quote">"' + quote + '"</em>' +
                '<h4 class="about-label" style="margin-top:40px;">About ' + name + '</h4>' +
                '<div class="about-text">' + about + '</div>'
            );
        }

        // Load first member (active)
        var activeMember = container.find('.member.active');
        if (activeMember.length) {
            loadMember(activeMember);
        } else if (members.length) {
            $(members[0]).addClass('active');
            loadMember($(members[0]));
        }

        members.on('click', function() {
            members.removeClass('active');
            $(this).addClass('active');
            loadMember($(this));
        });
    });
})(jQuery);
</script>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template()
    {
        ?>
<# var section_title=settings.section_title || 'The Dream Team' ; var section_description=settings.section_description
    || '' ; var widget_id=view.getID(); // Sample data for editor preview var members_data=[ { name: 'Alexandra' ,
    position: 'Founder & Director' , quote: 'Two Decades In The Game...' ,
    about: 'Meet Alexandra — A Two-Decade Veteran in the wellness industry...' ,
    image: 'https://via.placeholder.com/300x210' }, { name: 'John' , position: 'Business Director' ,
    quote: 'Business Is About People.' , about: 'John manages all international partnerships and business development.'
    , image: 'https://via.placeholder.com/300x210' }, { name: 'Emma' , position: 'Marketing' , quote: 'Creativity Wins.'
    , about: 'Emma leads marketing and creative strategy.' , image: 'https://via.placeholder.com/200x175' }, {
    name: 'Lisa' , position: 'Operations' , quote: 'Details Matter.' , about: 'Lisa handles operations and logistics.' ,
    image: 'https://via.placeholder.com/200x175' }, { name: 'Jane' , position: 'Support' , quote: 'Always Here.' ,
    about: 'Jane supports customers and ensures satisfaction.' , image: 'https://via.placeholder.com/200x175' }, {
    name: 'Amy' , position: 'Sales' , quote: 'Connections First.' , about: 'Amy manages sales and client relationships.'
    , image: 'https://via.placeholder.com/200x175' }, { name: 'Kim' , position: 'Finance' ,
    quote: 'Numbers Tell Stories.' , about: 'Kim handles finance and budgeting.' ,
    image: 'https://via.placeholder.com/200x175' } ]; var active_member=members_data[0]; #>

    <div class="vigeo-team-wrapper" id="vigeo-team-{{ widget_id }}">
        <div class="vigeo-team">
            <div class="vigeo-team-left">
                <# if (section_title) { #>
                    <h2 class="team-title">{{{ section_title }}}</h2>
                    <# } #>

                        <# if (section_description) { #>
                            <div class="team-description">{{{ section_description }}}</div>
                            <# } #>

                                <div id="teamContent">
                                    <h3 class="member-name">{{ active_member.name }} <span
                                            class="member-position">{{ active_member.position }}</span></h3>

                                    <em class="member-quote">"{{ active_member.quote }}"</em>
                                    <h4 class="about-label" style="margin-top:40px;">About {{ active_member.name }}</h4>
                                    <div class="about-text">{{{ active_member.about }}}</div>
                                </div>
            </div>

            <div class="vigeo-team-right">
                <div class="vigeo-team-grid">
                    <# _.each(members_data, function(member, index) { #>
                        <div class="member {{ index === 0 ? 'active' : '' }}" data-name="{{ member.name }}"
                            data-position="{{ member.position }}" data-quote="{{ member.quote }}"
                            data-about="{{{ member.about }}}">
                            <img src="{{ member.image }}" alt="{{ member.name }}">
                            <span>{{ member.name }}</span>
                        </div>
                        <# }); #>
                </div>
            </div>
        </div>
    </div>

    <style>
    .vigeo-team-wrapper .vigeo-team {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 70px;
        align-items: start;
    }

    .vigeo-team-wrapper .vigeo-team-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 18px;
    }

    .vigeo-team-wrapper .member {
        position: relative;
        cursor: pointer;
        overflow: hidden;
        border-radius: 8px;
        border: 4px solid transparent;
    }

    .vigeo-team-wrapper .member img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .vigeo-team-wrapper .member:nth-child(1) {
        grid-column: span 3;
        height: 210px;
    }

    .vigeo-team-wrapper .member:nth-child(2) {
        grid-column: span 3;
        height: 210px;
    }

    .vigeo-team-wrapper .member:nth-child(3),
    .vigeo-team-wrapper .member:nth-child(4),
    .vigeo-team-wrapper .member:nth-child(5) {
        grid-column: span 2;
        height: 175px;
    }

    .vigeo-team-wrapper .member:nth-child(6),
    .vigeo-team-wrapper .member:nth-child(7),
    .vigeo-team-wrapper .member:nth-child(8) {
        grid-column: span 2;
        height: 175px;
    }

    .vigeo-team-wrapper .member.active {
        border-color: #9F92BF;
        box-shadow: 1px 1px 15.9px 2px rgba(159, 146, 191, 0.4);
    }

    .vigeo-team-wrapper .member span {
        position: absolute;
        left: -4px;
        bottom: -4px;
        background: #F9F6FF;
        padding: 11px 25px;
        border-radius: 9px;
        font-family: Poppins;
        color: #2A153C;
        font-size: 20px;
        font-weight: 600;
        display: none;
    }

    .vigeo-team-wrapper .member.active span {
        display: block;
    }

    .vigeo-team-wrapper .vigeo-team-left h3 {
        margin-bottom: 10px;
    }

    .vigeo-team-wrapper .vigeo-team-left h4 {
        margin-bottom: 5px;
    }

    .vigeo-team-wrapper .vigeo-team-left p {
        line-height: 1.8;
    }

    @media (max-width: 991px) {
        .vigeo-team-wrapper .vigeo-team {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .vigeo-team-wrapper .vigeo-team-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .vigeo-team-wrapper .member:nth-child(1),
        .vigeo-team-wrapper .member:nth-child(2) {
            grid-column: span 2;
            height: 180px;
        }

        .vigeo-team-wrapper .member:nth-child(3),
        .vigeo-team-wrapper .member:nth-child(4),
        .vigeo-team-wrapper .member:nth-child(5),
        .vigeo-team-wrapper .member:nth-child(6),
        .vigeo-team-wrapper .member:nth-child(7),
        .vigeo-team-wrapper .member:nth-child(8) {
            grid-column: span 2;
            height: 150px;
        }
    }

    @media (max-width: 576px) {
        .vigeo-team-wrapper .vigeo-team-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .vigeo-team-wrapper .member:nth-child(1),
        .vigeo-team-wrapper .member:nth-child(2) {
            grid-column: span 1;
            height: 150px;
        }

        .vigeo-team-wrapper .member:nth-child(3),
        .vigeo-team-wrapper .member:nth-child(4),
        .vigeo-team-wrapper .member:nth-child(5),
        .vigeo-team-wrapper .member:nth-child(6),
        .vigeo-team-wrapper .member:nth-child(7),
        .vigeo-team-wrapper .member:nth-child(8) {
            grid-column: span 1;
            height: 130px;
        }

        .vigeo-team-wrapper .member span {
            font-size: 12px;
            padding: 6px 12px;
            left: -2px;
            bottom: -2px;
        }
    }
    </style>

    <script>
    (function($) {
        $(document).ready(function() {
            var container = $('#vigeo-team-{{ widget_id }}');
            var members = container.find('.member');
            var content = container.find('#teamContent');

            function loadMember(member) {
                var name = member.data('name');
                var position = member.data('position');
                var quote = member.data('quote');
                var about = member.data('about');

                content.html(
                    '<h3 class="member-name">' + name + '</h3>' +
                    '<h4 class="member-position">' + position + '</h4>' +
                    '<em class="member-quote">"' + quote + '"</em>' +
                    '<h4 class="about-label" style="margin-top:40px;">About ' + name + '</h4>' +
                    '<div class="about-text">' + about + '</div>'
                );
            }

            // Load first member (active)
            var activeMember = container.find('.member.active');
            if (activeMember.length) {
                loadMember(activeMember);
            } else if (members.length) {
                $(members[0]).addClass('active');
                loadMember($(members[0]));
            }

            members.on('click', function() {
                members.removeClass('active');
                $(this).addClass('active');
                loadMember($(this));
            });
        });
    })(jQuery);
    </script>
    <?php
    }
}