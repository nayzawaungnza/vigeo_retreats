<?php
/**
 * Vigeo Section Title Widget Template
 *
 * This template can be overridden by copying it to your child theme.
 *
 * @package Vigeo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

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

// Check if any content exists
if ( empty( $title ) && empty( $subtitle ) && empty( $description ) ) {
    return;
}
?>

<div class="<?php echo esc_attr( $wrapper_class ); ?>">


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