<?php
if (!defined('ABSPATH')) {
    exit;
}
define('REM_PLUGIN_URL', plugin_dir_url(__DIR__));
// Add options page for Real Estate Manager

function rem_add_options_page()
{
    add_submenu_page(
        'edit.php?post_type=property', // Parent slug
        'Settings',
        'Settings',
        'manage_options',
        'real-estate-manager',
        'rem_render_options_page'
    );
}
add_action('admin_menu', 'rem_add_options_page');
function rem_render_options_page()
{
    ?>
    <div class="wrap">
        <div class="rem-settings-wrapper">
            <h1>
                <?php esc_html_e('Real Estate Manager Settings', 'real-estate-manager'); ?>
            </h1>
            <?php settings_errors(); ?>
            <form method="post" action="options.php">
                <?php
                settings_fields('rem_options_group');
                do_settings_sections('rem_options_group');
                ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Rent Label', 'real-estate-manager'); ?></th>
                        <td><input type="text" name="rem_rent_label"
                                value="<?php echo esc_attr(get_option('rem_rent_label', 'For Rent')); ?>" /></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Sale Label', 'real-estate-manager'); ?></th>
                        <td><input type="text" name="rem_sale_label"
                                value="<?php echo esc_attr(get_option('rem_sale_label', 'For Sale')); ?>" /></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Sold Label', 'real-estate-manager'); ?></th>
                        <td><input type="text" name="rem_sold_label"
                                value="<?php echo esc_attr(get_option('rem_sold_label', 'Sold')); ?>" /></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Featured Label', 'real-estate-manager'); ?></th>
                        <td><input type="text" name="rem_featured_label"
                                value="<?php echo esc_attr(get_option('rem_featured_label', '⭐ Featured')); ?>" /></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('New Launch Label', 'real-estate-manager'); ?></th>
                        <td><input type="text" name="rem_new_launch_label"
                                value="<?php echo esc_attr(get_option('rem_new_launch_label', 'New Launch')); ?>" /></td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('New Launch Days', 'real-estate-manager'); ?></th>
                        <td>
                            <?php
                            $new_launch_days = intval(get_option('rem_new_launch_days')); ?>
                            <input type="number" name="rem_new_launch_days" id="rem_new_launch_days"
                                value="<?php echo esc_attr($new_launch_days); ?>" />
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Label Color', 'real-estate-manager'); ?></th>
                        <td>
                            <?php $label_color = get_option('rem_label_color', '#ff0000'); ?>
                            <input type="text" name="rem_label_color" value="<?php echo esc_attr($label_color); ?>"
                                class="rem-color-field" />
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Label Display Locations', 'real-estate-manager'); ?></th>
                        <td>
                            <?php
                            $locations = (array) get_option('rem_display_locations', []);
                            ?>
                            <label>
                                <input type="checkbox" name="rem_display_locations[]" value="home" <?php checked(in_array('home', $locations)); ?> />
                                <?php echo esc_html_e('Home Page', 'real-estate-manager'); ?>
                            </label><br>
                            <label>
                                <input type="checkbox" name="rem_display_locations[]" value="single" <?php checked(in_array('single', $locations)); ?> />
                                <?php echo esc_html_e('Single Page', 'real-estate-manager'); ?>
                            </label>
                        </td>
                    </tr>

                    <tr valign="top">
                        <th scope="row"><?php echo esc_html_e('Default Layout', 'real-estate-manager'); ?></th>
                        <td>
                            <?php
                            $default_layout = get_option('rem_default_single_page', 'no'); // default "no"
                            ?>
                            <label>
                                <input type="checkbox" name="rem_default_single_page" value="yes" <?php checked($default_layout === 'yes'); ?> />
                                <?php echo esc_html_e('Do you want to use the default single page layout?', 'real-estate-manager'); ?>
                            </label>
                        </td>
                    </tr>

                </table>
                <?php submit_button('Save'); ?>
            </form>
            <p class="rem-shortcode-box">
                <?php echo esc_html_e('Use this Shortcode For Emi Calculator', 'real-estate-manager'); ?>
                <code id="emi-shortcode"><?php echo esc_html('[emi_calculator]'); ?></code>
                <button id="copy-btn"><?php echo esc_html_e('Copy', 'real-estate-manager'); ?></button>
            </p>
        </div>
    </div>
    <script>
        document.getElementById("copy-btn").addEventListener("click", function () {
            const shortcode = document.getElementById("emi-shortcode").innerText;
            navigator.clipboard.writeText(shortcode).then(() => {
                this.innerText = "Copied!";
                setTimeout(() => (this.innerText = "Copy"), 2000);
            });
        });
    </script>
    <?php
}

add_action('admin_init', function () {
    $options = [
        'rem_rent_label',
        'rem_sold_label',
        'rem_featured_label',
        'rem_new_launch_label',
        'rem_display_locations',
        'rem_new_launch_days',
        'rem_label_color',
        'rem_default_single_page'
    ];

    foreach ($options as $option) {
        register_setting('rem_options_group', $option, ['sanitize_callback' => 'sanitize_text_field']);
    }
});


// Register Property CPT
function rem_register_property_cpt()
{
    register_post_type('property', array(
        'label' => 'Properties',
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'menu_icon' => 'dashicons-building',
    ));

    register_taxonomy('property_type', 'property', array(
        'label' => 'Property Types',
        'hierarchical' => true,
    ));
    register_taxonomy('property_status', 'property', array(
        'label' => 'Property Status',
        'hierarchical' => true,
    ));
}
add_action('init', 'rem_register_property_cpt');
add_action('add_meta_boxes', function () {
    add_meta_box(
        'rem_gallery',
        'Property Gallery',
        'rem_gallery_callback',
        'property',
        'normal',
        'default'
    );
});
// Register Agent CPT
function rem_register_agent_cpt()
{
    register_post_type('agent', array(
        'label' => 'Agents',
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-businessperson',
        'show_in_menu' => 'edit.php?post_type=property',
    ));
}
add_action('init', 'rem_register_agent_cpt');

// Add admin notice for location management
add_action('admin_notices', 'rem_location_admin_notice');
function rem_location_admin_notice()
{
    if (get_current_screen()->taxonomy === 'property_location') {
        echo '<div class="notice notice-info"><p>';
        echo 'Use this taxonomy to create a hierarchical location structure: Countries → States → Cities';
        echo '</p></div>';
    }
}

// Add featured column
add_filter('manage_property_posts_columns', function ($columns) {
    $columns['featured'] = __('Featured', 'real-estate-manager');
    return $columns;
});

// Show star in the column
add_action('manage_property_posts_custom_column', function ($column, $post_id) {
    if ($column === 'featured') {
        $is_featured = get_post_meta($post_id, 'rem_featured', true);
        $icon = $is_featured ? '⭐' : '☆';
        echo '<a href="#" class="toggle-featured" data-id="' . esc_attr($post_id) . '">' . esc_html($icon) . '</a>';
    }
}, 10, 2);


function rem_add_labels_on_post_thumbnail($html, $post_id, $post_thumbnail_id, $size, $attr)
{
    $locations = (array) get_option('rem_display_locations', []);
    $is_home = is_front_page() || is_home();
    $is_single = is_singular('property');
    // Get labels from options with defaults
    $sale_label = get_option('rem_sale_label', 'For Sale');
    $rent_label = get_option('rem_rent_label', 'For Rent');
    $sold_label = get_option('rem_sold_label', 'Sold');
    $featured_label = get_option('rem_featured_label', '⭐ Featured');
    $new_launch_label = get_option('rem_new_launch_label', 'New Launch');
    $label_color = get_option('rem_label_color', '#ff0000');
    $final_html = $html;
    $labels = [];

    $status = get_the_terms($post_id, 'property_status');
    if (!empty($status) && !is_wp_error($status)) {
        $status = array_shift($status);
        if ($status->slug === 'rent') {
            $labels[] = $rent_label;
        } elseif ($status->slug === 'sale') {
            $labels[] = $sale_label;
        } else {
            if ($status->slug === 'sold') {
                $labels[] = $sold_label;
            }
        }

        $is_featured = get_post_meta($post_id, 'rem_featured', true);
        if ($is_featured == '1' || $is_featured === 'yes') {
            $labels[] = $featured_label;
        }

        $new_launch_days = intval(get_option('rem_new_launch_days')); // default 7 days
        $post_date = get_the_date('U', $post_id);

        if ((time() - $post_date) <= $new_launch_days * DAY_IN_SECONDS) {
            $labels[] = $new_launch_label;
        }
    }

    if (in_array('home', $locations) && $is_home || in_array('single', $locations) && $is_single) {
        if (!empty($labels)) {
            $new_html = '<div class="rem-thumbnail-wrapper" style="position:relative; display:inline-block;">';
            $new_html .= $html; // keep your main HTML intact
            $new_html .= '<div class="rem-labels-wrapper" style="position:absolute; top:10px; left:10px;">';

            foreach ($labels as $label) {
                $new_html .= '<span class="rem-label" style="background:' . esc_attr($label_color) . '; color:#fff; padding:3px 8px; margin:2px; border-radius:3px; font-size:12px; display:inline-block;">'
                    . esc_html($label) .
                    '</span>';
            }
            $new_html .= '</div></div>';
            $final_html = $new_html;
        }
    }


    return $final_html;
}
add_filter('post_thumbnail_html', 'rem_add_labels_on_post_thumbnail', 10, 5);

/**
 * Make taxonomy checklists single-select (like radio).
 */
function property_taxonomy_single_select_js()
{
    global $current_screen;

    if ($current_screen && $current_screen->post_type === 'property') { ?>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                // For Property Status
                $('#property_statuschecklist input[type="checkbox"]').on('click', function () {
                    $('#property_statuschecklist input[type="checkbox"]').not(this).prop('checked', false);
                });

                // For Property Types
                $('#property_typechecklist input[type="checkbox"]').on('click', function () {
                    $('#property_typechecklist input[type="checkbox"]').not(this).prop('checked', false);
                });
            });
        </script>
    <?php }
}
add_action('admin_footer', 'property_taxonomy_single_select_js');



/**
 * Admin filters for Property Type & Property Status (using slugs)
 */

// 1. Add the dropdowns
add_action('restrict_manage_posts', function () {
    global $typenow;
    if ($typenow !== 'property') {
        return;
    }

    $taxonomies = ['property_type', 'property_status'];

    foreach ($taxonomies as $taxonomy) {
        if (!taxonomy_exists($taxonomy)) {
            continue;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_GET[$taxonomy])) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $selected = sanitize_text_field(wp_unslash($_GET[$taxonomy]));
        } else {
            $selected = '';
        }

        wp_dropdown_categories([
            /* translators: %s: Taxonomy Label */
            'show_option_all' => sprintf(__('All %s', 'real-estate-manager'), get_taxonomy($taxonomy)->labels->name),
            'taxonomy' => $taxonomy,
            'name' => $taxonomy,
            'orderby' => 'name',
            'selected' => $selected,
            'hierarchical' => true,
            'show_count' => true,
            'hide_empty' => false,
            'value_field' => 'slug', // ✅ use slug instead of term_id
        ]);
    }
});

// 2. Modify the query
add_action('pre_get_posts', function ($query) {
    global $pagenow;

    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ($pagenow !== 'edit.php') {
        return;
    }

    if ($query->get('post_type') !== 'property') {
        return;
    }

    $taxonomies = ['property_type', 'property_status'];
    $tax_query = [];

    foreach ($taxonomies as $taxonomy) {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (!empty($_GET[$taxonomy]) && $_GET[$taxonomy] !== '0') {
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field' => 'slug', // ✅ match by slug
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                'terms' => sanitize_text_field(wp_unslash($_GET[$taxonomy])),
            ];
        }
    }

    if (!empty($tax_query)) {
        if (count($tax_query) > 1) {
            $tax_query['relation'] = 'AND';
        }

        $query->set('tax_query', $tax_query);
    }
});


/**
 * Add Property Type & Property Status columns in admin list
 */

// 1. Register new columns
add_filter('manage_property_posts_columns', function ($columns) {
    // Insert after Title column
    $new = [];

    foreach ($columns as $key => $label) {
        $new[$key] = $label;

        if ($key === 'title') {
            $new['property_type'] = __('Property Type', 'real-estate-manager');
            $new['property_status'] = __('Property Status', 'real-estate-manager');
        }
    }

    return $new;
});

// 2. Render column content
add_action('manage_property_posts_custom_column', function ($column, $post_id) {
    if ($column === 'property_type') {
        $terms = get_the_terms($post_id, 'property_type');
        if (!empty($terms) && !is_wp_error($terms)) {
            $links = [];
            foreach ($terms as $term) {
                $url = add_query_arg(['post_type' => 'property', 'property_type' => $term->slug], 'edit.php');
                $links[] = '<a href="' . esc_url($url) . '">' . esc_html($term->name) . '</a>';
            }
            echo implode(', ', array_map('wp_kses_post', $links));
        } else {
            echo '—';
        }
    }

    if ($column === 'property_status') {
        $terms = get_the_terms($post_id, 'property_status');
        if (!empty($terms) && !is_wp_error($terms)) {
            $links = [];
            foreach ($terms as $term) {
                $url = add_query_arg(['post_type' => 'property', 'property_status' => $term->slug], 'edit.php');
                $links[] = '<a href="' . esc_url($url) . '">' . esc_html($term->name) . '</a>';
            }
            echo implode(', ', array_map('wp_kses_post', $links));
        } else {
            echo '—';
        }
    }
}, 10, 2);

// 3. Make them sortable
add_filter('manage_edit-property_sortable_columns', function ($columns) {
    $columns['property_type'] = 'property_type';
    $columns['property_status'] = 'property_status';
    return $columns;
});


function rem_icon_url($icon)
{
    return esc_url(REM_PLUGIN_URL . 'assets/icon/' . $icon);
}
