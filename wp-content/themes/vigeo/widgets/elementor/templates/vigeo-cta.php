<?php
/**
 * Vigeo CTA Widget Template
 *
 * This template can be overridden by copying it to your child theme.
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Get widget settings
$button_text = $settings['button_text'] ?? '';
$button_link = $settings['button_link'] ?? [];
$icon = $settings['button_icon'] ?? '';
$icon_position = $settings['icon_position'] ?? 'right';
$button_size = $settings['button_size'] ?? 'default';

// Check if button text exists
if ( empty( $button_text ) ) {
    return;
}

// Link attributes
$this->add_link_attributes( 'button_link', $button_link );

// Size class
$size_class = 'vigeo-cta-size-' . $button_size;

// Icon HTML
$icon_html = '';
if ( ! empty( $icon['value'] ) ) {
    $icon_html = '<span class="vigeo-cta-icon vigeo-cta-icon-' . esc_attr( $icon_position ) . '">' . \Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] ) . '</span>';
}

// Button classes
$button_classes = 'vigeo-cta-button ' . $size_class;
?>

<div class="vigeo-cta-wrapper">
    <a <?php echo $this->get_render_attribute_string( 'button_link' ); ?>
        class="<?php echo esc_attr( $button_classes ); ?> vs-btn style7">
        <?php if ( 'left' === $icon_position && ! empty( $icon['value'] ) ) : ?>
        <?php echo $icon_html; ?>
        <?php endif; ?>

        <span class="vigeo-cta-text"><?php echo wp_kses_post( $button_text ); ?></span>

        <?php if ( 'right' === $icon_position && ! empty( $icon['value'] ) ) : ?>
        <?php echo $icon_html; ?>
        <?php endif; ?>
    </a>
</div>