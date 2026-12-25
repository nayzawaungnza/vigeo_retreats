<?php
/**
 * Vigeo Charity Showcase Widget
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Vigeo Charity Showcase Widget Class
 */
class Vigeo_Charity_Showcase extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'vigeo_charity_showcase';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Vigeo Charity Showcase', 'vigeo' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-gallery-grid';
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
        return [ 'charity', 'showcase', 'vigeo', 'retreat', 'gallery' ];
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

        // Title
        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__( 'Enter your title', 'vigeo' ),
                'label_block' => true,
                'description' => esc_html__( 'Use &lt;span&gt; and &lt;strong&gt; tags for styling.', 'vigeo' ),
            ]
        );

        // Description Text
        $this->add_control(
            'description_text',
            [
                'label' => esc_html__( 'Description Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__( 'Enter description text', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Button Text
        $this->add_control(
            'button_text',
            [
                'label' => esc_html__( 'Button Text', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => esc_html__( 'Enter button text', 'vigeo' ),
                'label_block' => true,
            ]
        );

        // Button URL
        $this->add_control(
            'button_url',
            [
                'label' => esc_html__( 'Button URL', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'vigeo' ),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        // Gallery Image - Single Image (Changed from GALLERY to MEDIA)
        $this->add_control(
            'gallery_image',
            [
                'label' => esc_html__( 'Gallery Image', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload 1 image for the charity gallery.', 'vigeo' ),
            ]
        );

        // Logo 1
        $this->add_control(
            'logo_1',
            [
                'label' => esc_html__( 'Logo 1', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload logo 1 (e.g., BraveHearts logo).', 'vigeo' ),
            ]
        );

        // Logo 2
        $this->add_control(
            'logo_2',
            [
                'label' => esc_html__( 'Logo 2', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => esc_html__( 'Upload logo 2 (e.g., TUI logo).', 'vigeo' ),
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
            'left_content_bg',
            [
                'label' => esc_html__( 'Content Background Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-content' => 'background-color: {{VALUE}};',
                ],
                'description' => esc_html__( 'Choose background color for the left content area.', 'vigeo' ),
            ]
        );

        $this->add_control(
            'container_padding',
            [
                'label' => esc_html__( 'Content Padding', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'content_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'container_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-content',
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
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_span_color',
            [
                'label' => esc_html__( 'Span Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-title span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_strong_color',
            [
                'label' => esc_html__( 'Strong Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-title strong' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-title',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_span_typography',
                'label' => esc_html__( 'Span Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-title span',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-text',
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Button
        $this->start_controls_section(
            'style_button_section',
            [
                'label' => esc_html__( 'Button', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_color',
            [
                'label' => esc_html__( 'Text Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_color',
            [
                'label' => esc_html__( 'Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => esc_html__( 'Typography', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-btn',
            ]
        );

        $this->add_control(
            'button_arrow_color',
            [
                'label' => esc_html__( 'Arrow Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-btn span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_arrow_hover_color',
            [
                'label' => esc_html__( 'Arrow Hover Color', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-btn:hover span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_arrow_animation',
            [
                'label' => esc_html__( 'Arrow Hover Animation', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
                'return_value' => 'yes',
            ]
        );

        $this->add_responsive_control(
            'button_margin',
            [
                'label' => esc_html__( 'Margin', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Logos
        $this->start_controls_section(
            'style_logos_section',
            [
                'label' => esc_html__( 'Logos', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'logo_max_width',
            [
                'label' => esc_html__( 'Logo Max Width', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-logos img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_gap',
            [
                'label' => esc_html__( 'Logo Gap', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-logos img:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'logo_opacity',
            [
                'label' => esc_html__( 'Logo Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-logos img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'logo_hover_opacity',
            [
                'label' => esc_html__( 'Logo Hover Opacity', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-logos img:hover' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Gallery Image
        $this->start_controls_section(
            'style_gallery_section',
            [
                'label' => esc_html__( 'Gallery Image', 'vigeo' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'gallery_item_height',
            [
                'label' => esc_html__( 'Image Height', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 500,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-item img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'gallery_image_object_fit',
            [
                'label' => esc_html__( 'Image Fit', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'cover' => esc_html__( 'Cover', 'vigeo' ),
                    'contain' => esc_html__( 'Contain', 'vigeo' ),
                    'fill' => esc_html__( 'Fill', 'vigeo' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-item img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'gallery_image_hover_scale',
            [
                'label' => esc_html__( 'Image Hover Scale', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'vigeo' ),
                'label_off' => esc_html__( 'Off', 'vigeo' ),
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'gallery_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'vigeo' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .vigeo-charity-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'gallery_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'vigeo' ),
                'selector' => '{{WRAPPER}} .vigeo-charity-item img',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $title = $settings['title'] ?? '';
        $description = $settings['description_text'] ?? '';
        $button_text = $settings['button_text'] ?? '';
        $button_url = $settings['button_url']['url'] ?? '#';
        $gallery_image = $settings['gallery_image'] ?? '';
        $logo_1 = $settings['logo_1']['url'] ?? '';
        $logo_2 = $settings['logo_2']['url'] ?? '';
        
        // Get arrow animation setting
        $arrow_animation = isset($settings['button_arrow_animation']) && $settings['button_arrow_animation'] === 'yes' ? 'has-animation' : '';
        
        // Get gallery hover scale setting
        $gallery_hover = isset($settings['gallery_image_hover_scale']) && $settings['gallery_image_hover_scale'] === 'yes' ? 'has-hover-scale' : '';
        ?>
<section class="vigeo-charity">
    <div class="container-fluid px-0">
        <div class="row g-0 align-items-stretch">

            <!-- Left Content -->
            <div class="col-lg-6 pr-0">
                <div class="vigeo-charity-content">

                    <?php if ( ! empty( $title ) ) : ?>
                    <h2 class="vigeo-charity-title">
                        <?php echo wp_kses_post( $title ); ?>
                    </h2>
                    <?php endif; ?>

                    <?php if ( ! empty( $description ) ) : ?>
                    <p class="vigeo-charity-text">
                        <?php echo wp_kses_post( $description ); ?>
                    </p>
                    <?php endif; ?>

                    <div class="vigeo-charity-bottom">

                        <?php if ( ! empty( $button_text ) ) : ?>
                        <a href="<?php echo esc_url( $button_url ); ?>"
                            class="vigeo-charity-btn <?php echo esc_attr( $arrow_animation ); ?>">
                            <?php echo esc_html( $button_text ); ?>
                            <span>→</span>
                        </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $logo_1 ) || ! empty( $logo_2 ) ) : ?>
                        <div class="vigeo-charity-logos">
                            <?php if ( ! empty( $logo_1 ) ) : ?>
                            <img src="<?php echo esc_url( $logo_1 ); ?>" alt="<?php esc_attr_e( 'Logo 1', 'vigeo' ); ?>"
                                loading="lazy" />
                            <?php endif; ?>
                            <?php if ( ! empty( $logo_2 ) ) : ?>
                            <img src="<?php echo esc_url( $logo_2 ); ?>" alt="<?php esc_attr_e( 'Logo 2', 'vigeo' ); ?>"
                                loading="lazy" />
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                    </div>

                </div>
            </div>

            <!-- Right Gallery -->
            <div class="col-lg-6  px-0">
                <div class="vigeo-charity-gallery ">

                    <?php if ( ! empty( $gallery_image ) && isset( $gallery_image['url'] ) ) : ?>
                    <div class="vigeo-charity-item">
                        <img src="<?php echo esc_url( $gallery_image['url'] ); ?>"
                            alt="<?php esc_attr_e( 'Charity image', 'vigeo' ); ?>" loading="lazy" />
                    </div>
                    <?php else : ?>
                    <!-- Placeholder image if no gallery image is uploaded -->
                    <div class="vigeo-charity-item">
                        <img src="<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>"
                            alt="<?php esc_attr_e( 'Placeholder', 'vigeo' ); ?>" loading="lazy" />
                    </div>
                    <?php endif; ?>

                </div>
            </div>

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
<# var title=settings.title || '' ; var description=settings.description_text || '' ; var
    button_text=settings.button_text || '' ; var button_url=settings.button_url.url || '#' ; var
    gallery_image=settings.gallery_image || '' ; var logo_1=settings.logo_1.url || '' ; var logo_2=settings.logo_2.url
    || '' ; var arrow_animation=settings.button_arrow_animation==='yes' ? 'has-animation' : '' ; var
    gallery_hover=settings.gallery_image_hover_scale==='yes' ? 'has-hover-scale' : '' ; #>
    <section class="vigeo-charity">
        <div class="container-fluid px-0">
            <div class="row g-0 align-items-stretch">

                <!-- Left Content -->
                <div class="col-lg-6">
                    <div class="vigeo-charity-content">

                        <# if ( title ) { #>
                            <h2 class="vigeo-charity-title">
                                {{{ title }}}
                            </h2>
                            <# } #>

                                <# if ( description ) { #>
                                    <p class="vigeo-charity-text">
                                        {{{ description }}}
                                    </p>
                                    <# } #>

                                        <div class="vigeo-charity-bottom">

                                            <# if ( button_text ) { #>
                                                <a href="{{ button_url }}"
                                                    class="vigeo-charity-btn {{ arrow_animation }}">
                                                    {{ button_text }}
                                                    <span>→</span>
                                                </a>
                                                <# } #>

                                                    <# if ( logo_1 || logo_2 ) { #>
                                                        <div class="vigeo-charity-logos">
                                                            <# if ( logo_1 ) { #>
                                                                <img src="{{ logo_1 }}"
                                                                    alt="<?php esc_attr_e( 'Logo 1', 'vigeo' ); ?>"
                                                                    loading="lazy" />
                                                                <# } #>
                                                                    <# if ( logo_2 ) { #>
                                                                        <img src="{{ logo_2 }}"
                                                                            alt="<?php esc_attr_e( 'Logo 2', 'vigeo' ); ?>"
                                                                            loading="lazy" />
                                                                        <# } #>
                                                        </div>
                                                        <# } #>

                                        </div>

                    </div>
                </div>

                <!-- Right Gallery -->
                <div class="col-lg-6">
                    <div class="vigeo-charity-gallery ">

                        <# if ( gallery_image && gallery_image.url ) { #>
                            <div class="vigeo-charity-item">
                                <img src="{{ gallery_image.url }}"
                                    alt="<?php esc_attr_e( 'Charity image', 'vigeo' ); ?>" loading="lazy" />
                            </div>
                            <# } else { #>
                                <!-- Placeholder image -->
                                <div class="vigeo-charity-item">
                                    <img src="<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>"
                                        alt="<?php esc_attr_e( 'Placeholder', 'vigeo' ); ?>" loading="lazy" />
                                </div>
                                <# } #>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <?php
    }
}