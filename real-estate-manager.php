<?php
/*
Plugin Name: Real Estate Manager
Description: A plugin for managing properties, agents, and real estate listings.
Version: 1.0
Author: Hiren Gediya
Text Domain: real-estate-manager
License: GPLv2 or later
*/

if (!defined('ABSPATH'))
    exit;

// Define a constant for the plugin directory path
define('REM_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * Enqueue scripts and styles for the admin area.
 */
function rem_admin_enqueue_scripts($hook)
{
    // General admin styles and scripts
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'property' || $screen->post_type === 'agent') {
        wp_enqueue_style('rem-admin-css', plugin_dir_url(__FILE__) . 'assets/css/admin.css', [], '1.0');

        wp_enqueue_style('bootstrap-css', plugin_dir_url(__FILE__) . 'assets/vendors/bootstrap/bootstrap.min.css', [], '5.3.3');
        wp_enqueue_script('bootstrap-js', plugin_dir_url(__FILE__) . 'assets/vendors/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

        // Scripts for post edit screens
        wp_enqueue_media();
        wp_enqueue_script('rem-admin-gallery', plugin_dir_url(__FILE__) . 'assets/js/admin-gallery.js', ['jquery'], '1.0', true);

        // Scripts for the featured property toggle
        wp_enqueue_script('property-featured', plugin_dir_url(__FILE__) . 'assets/js/property-featured.js', ['jquery'], '1.0', true);
        wp_localize_script('property-featured', 'propertyFeatured', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('toggle_featured_nonce')
        ]);
    }

    // Scripts for a specific plugin page
    if ('property_page_real-estate-manager' === $hook) {
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('rem-settings-js', plugin_dir_url(__FILE__) . 'assets/js/settings.js', ['jquery', 'wp-color-picker'], '1.0', true);
    }
}
add_action('admin_enqueue_scripts', 'rem_admin_enqueue_scripts');

/**
 * AJAX handler to toggle the featured status of a property.
 */
function rem_toggle_featured_property()
{
    check_ajax_referer('toggle_featured_nonce', 'nonce');

    if (!isset($_POST['post_id']) || !current_user_can('edit_post', intval($_POST['post_id']))) {
        wp_send_json_error('Permission denied.', 403);
    }

    $post_id = intval(wp_unslash($_POST['post_id']));
    $is_featured = get_post_meta($post_id, 'rem_featured', true);

    if ($is_featured) {
        delete_post_meta($post_id, 'rem_featured');
        wp_send_json_success(['featured' => false]);
    } else {
        update_post_meta($post_id, 'rem_featured', 'yes');
        wp_send_json_success(['featured' => true]);
    }
}
add_action('wp_ajax_toggle_featured', 'rem_toggle_featured_property');

/**
 * Enqueue scripts and styles for the front-end.
 */
function rem_public_enqueue_scripts()
{
    wp_enqueue_script('chart-js', plugin_dir_url(__FILE__) . 'assets/vendors/chartjs/chart.min.js', array(), '3.9.1', true);
    wp_enqueue_style('emi-calculator-css', plugin_dir_url(__FILE__) . 'assets/css/emi-calculator.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'rem_public_enqueue_scripts');

// Include files
include_once REM_PLUGIN_PATH . 'includes/functions.php';
include_once REM_PLUGIN_PATH . 'includes/meta-boxes.php';
include_once REM_PLUGIN_PATH . 'includes/emi-calculator.php';

$default_layout = get_option('rem_default_single_page', 'no');

if ($default_layout == 'yes') {
    // if(!is_single()){
    //     return;
    // }
    function rem_enqueue_single_property_assets()
    {
        if (!is_singular('property')) {
            return;
        }
        wp_enqueue_style(
            'rem-property-gallery-style',
            plugin_dir_url(__FILE__) . 'single-property-block/property-gallery/style.css',
            array(),
            '1.0'
        );

        wp_enqueue_style(
            'rem-property-gallery-editor-style',
            plugin_dir_url(__FILE__) . 'single-property-block/property-gallery/editor-style.css',
            array(),
            '1.0'
        );

        wp_enqueue_style(
            'rem-property-details-style',
            plugin_dir_url(__FILE__) . 'single-property-block/property-details/style.css',
            array(),
            '1.0'
        );

        wp_enqueue_script(
            'rem-property-gallery-script',
            plugin_dir_url(__FILE__) . 'single-property-block/property-gallery/index.js',
            ['jquery'],
            '1.0',
            true
        );

        wp_enqueue_script(
            'rem-property-details-script',
            plugin_dir_url(__FILE__) . 'single-property-block/property-details/index.js',
            ['jquery'],
            '1.0',
            true
        );
        wp_enqueue_style(
            'glightbox-style',
            plugin_dir_url(__FILE__) . 'assets/vendors/glightbox/glightbox.min.css',
            [],
            '3.1.0'
        );

        wp_enqueue_script(
            'glightbox-script',
            plugin_dir_url(__FILE__) . 'assets/vendors/glightbox/glightbox.min.js',
            [],
            '3.1.0',
            true
        );
    }
    add_action('wp_enqueue_scripts', 'rem_enqueue_single_property_assets');
}

add_filter('single_template', 'rem_load_single_property_template');
function rem_load_single_property_template($single)
{
    global $post;
    $default_layout = get_option('rem_default_single_page', 'no');

    if ($default_layout == 'yes') {
        if ($post->post_type === 'property') {
            $theme_file = get_stylesheet_directory() . '/single-property.php';
            if (file_exists($theme_file)) {
                return $theme_file;
            }
            // fallback to plugin template if theme file not found
            return plugin_dir_path(__FILE__) . 'templates/single-property.php';
        }
    }
    return $single;
}
