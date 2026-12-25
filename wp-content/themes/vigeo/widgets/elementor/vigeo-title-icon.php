<?php
/**
 * Vigeo Section Title with Icon Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Section Title Widget Class
 */
class Vigeo_Section_Title_Icon extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_section_title_icon';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Section Title with Icon', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-heading';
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
        return [ 'section', 'title', 'heading', 'vigeo', 'icon' ];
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

        // Left Icon
        $this->add_control(
            'left_icon',
            [
                'label' => esc_html__( 'Left Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload left icon image.', 'vigeo' ),
            ]
        );

        // Title Text
        $this->add_control(
            'title_text',
            [
                'label' => esc_html__( 'Title Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Trusted by venue partners across Thailand and beyond',
                'placeholder' => esc_html__( 'Enter your title', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Right Icon
        $this->add_control(
            'right_icon',
            [
                'label' => esc_html__( 'Right Icon', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload right icon image.', 'vigeo' ),
            ]
        );

        // Layout
        $this->add_control(
            'layout',
            [
                'label' => esc_html__( 'Layout', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon-left',
                'options' => [
                    'icon-left' => esc_html__( 'Icon Left', 'vigeo' ),
                    'icon-right' => esc_html__( 'Icon Right', 'vigeo' ),
                    'icon-both' => esc_html__( 'Both Icons', 'vigeo' ),
                    'icon-only-left' => esc_html__( 'Icon Only Left', 'vigeo' ),
                    'icon-only-right' => esc_html__( 'Icon Only Right', 'vigeo' ),
                    'no-icon' => esc_html__( 'No Icon', 'vigeo' ),
                ],
                'description' => esc_html__( 'Choose the layout for the section title.', 'vigeo' ),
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
                'default' => '#545555',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-icon-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-icon-title',
                'fields_options' => [
                    'font_family' => [
                        'default' => 'Oooh Baby',
                    ],
                    'font_weight' => [
                        'default' => '400',
                    ],
                    'font_size' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 30,
                        ],
                    ],
                    'line_height' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 42,
                        ],
                    ],
                    'letter_spacing' => [
                        'default' => [
                            'unit' => 'px',
                            'size' => 0,
                        ],
                    ],
                    'font_style' => [
                        'default' => 'normal',
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'title_alignment',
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
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .vigeo-icon-title-wrap' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};',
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
                    '{{WRAPPER}} .vigeo-icon-title-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => esc_html__( 'Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-icon-title-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Icons
        $this->start_controls_section(
            'style_icons_section',
            [
                'label' => esc_html__( 'Icons', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_width',
            [
                'label' => esc_html__( 'Icon Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 200,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-icon' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-section-icon img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_height',
            [
                'label' => esc_html__( 'Icon Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-icon' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-section-icon img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
            [
                'label' => esc_html__( 'Icon Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .vigeo-section-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_object_fit',
            [
                'label' => esc_html__( 'Image Fit', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'contain',
                'options' => [
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                    'fill' => esc_html__( 'Fill', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-section-icon img' => 'object-fit: {{VALUE}};',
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

        $title_text = $settings['title_text'] ?? 'Trusted by venue partners across Thailand and beyond';
        $left_icon = $settings['left_icon']['url'] ?? '';
        $right_icon = $settings['right_icon']['url'] ?? '';
        $layout = $settings['layout'] ?? 'icon-left';

        // Determine which icons to show based on layout
        $show_left = false;
        $show_right = false;

        switch ( $layout ) {
            case 'icon-left':
                $show_left = true;
                break;
            case 'icon-right':
                $show_right = true;
                break;
            case 'icon-both':
                $show_left = true;
                $show_right = true;
                break;
            case 'icon-only-left':
                $show_left = true;
                break;
            case 'icon-only-right':
                $show_right = true;
                break;
            case 'no-icon':
            default:
                break;
        }

        ?>
<div class="vigeo-icon-title-wrap">
    <?php if ( $show_left && ! empty( $left_icon ) ) : ?>
    <span class="vigeo-section-icon vigeo-section-icon-left">
        <img src="<?php echo esc_url( $left_icon ); ?>" alt="<?php esc_attr_e( 'Left Icon', 'vigeo' ); ?>"
            loading="lazy" />
    </span>
    <?php endif; ?>

    <span class="vigeo-icon-title"><?php echo esc_html( $title_text ); ?></span>

    <?php if ( $show_right && ! empty( $right_icon ) ) : ?>
    <span class="vigeo-section-icon vigeo-section-icon-right">
        <img src="<?php echo esc_url( $right_icon ); ?>" alt="<?php esc_attr_e( 'Right Icon', 'vigeo' ); ?>"
            loading="lazy" />
    </span>
    <?php endif; ?>
</div>
<?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
<# var title_text=settings.title_text || 'Trusted by venue partners across Thailand and beyond' ; var
    left_icon=settings.left_icon.url || '' ; var right_icon=settings.right_icon.url || '' ; var layout=settings.layout
    || 'icon-left' ; var show_left=false; var show_right=false; switch ( layout ) { case 'icon-left' : show_left=true;
    break; case 'icon-right' : show_right=true; break; case 'icon-both' : show_left=true; show_right=true; break;
    case 'icon-only-left' : show_left=true; break; case 'icon-only-right' : show_right=true; break; case 'no-icon' :
    default: break; } #>
    <div class="vigeo-icon-title-wrap">
        <# if ( show_left && left_icon ) { #>
            <span class="vigeo-section-icon vigeo-section-icon-left">
                <img src="{{ left_icon }}" alt="<?php esc_attr_e( 'Left Icon', 'vigeo' ); ?>" loading="lazy" />
            </span>
            <# } #>

                <span class="vigeo-icon-title">{{{ title_text }}}</span>

                <# if ( show_right && right_icon ) { #>
                    <span class="vigeo-section-icon vigeo-section-icon-right">
                        <img src="{{ right_icon }}" alt="<?php esc_attr_e( 'Right Icon', 'vigeo' ); ?>"
                            loading="lazy" />
                    </span>
                    <# } #>
    </div>
    <?php
    }
}