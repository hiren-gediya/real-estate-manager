<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Single Property Template
 * This is copied to theme on plugin activation
 */
$id = get_the_ID();
$post_title = get_the_title($id);
$image = get_the_post_thumbnail_url($id, 'full');

get_header();

// Check if the constant is defined before using it, for safety.
if (defined('REM_PLUGIN_PATH')) {

    if (!empty($image)) { ?>
        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($post_title); ?>" width="100%">
    <?php }
    include_once REM_PLUGIN_PATH . 'single-property-block/property-gallery/index.php';
    include_once REM_PLUGIN_PATH . 'single-property-block/property-details/index.php';
}

get_footer();
