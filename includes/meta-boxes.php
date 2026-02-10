<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Real Estate Management Plugin
 * Complete implementation with property details and gallery management
 */

// Add meta boxes for property details and gallery
function rem_add_property_metaboxes()
{
    add_meta_box('rem_details', 'Property Details', 'rem_property_details_callback', 'property', 'normal', 'high');
    add_meta_box('rem_gallery', 'Property Gallery', 'rem_gallery_callback', 'property', 'normal', 'high');
}
add_action('add_meta_boxes', 'rem_add_property_metaboxes');



function rem_property_details_callback($post)
{
    $post_meta = get_post_meta($post->ID, '', true);
    $amenities = get_post_meta($post->ID, 'rem_amenities', true);
    $rem_locations = get_post_meta($post->ID, 'rem_locations', true);
    $highlights = get_post_meta($post->ID, 'rem_highlights', true);

    $arg = array(
        'post_type' => 'agent',
        'posts_per_page' => -1,
        'post_status' => 'publish'
    );
    $results = new WP_Query($arg);

    wp_nonce_field('rem_property_details_nonce', 'rem_property_details_nonce_field');

    // property details
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Price:</label><input type="text" name="rem_price" id="rem_price" value="' . esc_attr($post_meta['rem_price'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Bedrooms:</label><input type="number" name="rem_bedrooms" id="rem_bedrooms" value="' . esc_attr($post_meta['rem_bedrooms'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Bathrooms:</label><input type="number" name="rem_bathrooms" id="rem_bathrooms" value="' . esc_attr($post_meta['rem_bathrooms'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Toilets:</label><input type="number" name="rem_toilets" id="rem_toilets" value="' . esc_attr($post_meta['rem_toilets'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Pool:</label><input type="text" name="rem_pool" id="rem_pool" value="' . esc_attr($post_meta['rem_pool'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Garage:</label><input type="text" name="rem_garage" id="rem_garage" value="' . esc_attr($post_meta['rem_garage'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Address:</label><input type="text" name="rem_address" id="rem_address" value="' . esc_attr($post_meta['rem_address'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>City:</label><input type="text" name="rem_city" id="rem_city" value="' . esc_attr($post_meta['rem_city'][0] ?? '') . '" placeholder="Enter City" /></div>';
    echo '<div class="form-row"><label>State:</label><input type="text" name="rem_state" id="rem_state" value="' . esc_attr($post_meta['rem_state'][0] ?? '') . '" placeholder="Enter State" /></div>';
    echo '<div class="form-row"><label>Country:</label><input type="text" name="rem_country" id="rem_country" value="' . esc_attr($post_meta['rem_country'][0] ?? '') . '" placeholder="Enter Country" /></div>';


    echo '<div class="form-row"><label>Agent:</label><select name="rem_agent" id="rem_agent">';
    echo '<option value="">Select Agent</option>';
    if ($results->have_posts()) {
        while ($results->have_posts()) {
            $results->the_post();
            $selected_agent = $post_meta['rem_agent'][0] ?? '';
            echo '<option value="' . esc_attr(get_the_ID()) . '"' . selected($selected_agent, get_the_ID(), false) . '>' . esc_html(get_the_title()) . '</option>';
        }
    }
    wp_reset_postdata();
    echo '</select></div>';
    echo '</div>'; // close property-section

    // area, land unit, floor plan
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Area:</label><input type="text" name="rem_area" id="rem_area" value="' . esc_attr($post_meta['rem_area'][0] ?? '') . '" /></div>';
    echo '<div class="form-row"><label>Land Unit:</label>
      <select name="rem_land_unit" id="rem_land_unit">
        <option value="sq" ' . selected($post_meta['rem_land_unit'][0] ?? '', 'sq', false) . '>Square</option>
        <option value="sqft" ' . selected($post_meta['rem_land_unit'][0] ?? '', 'sqft', false) . '>Square Feet</option>
        <option value="sqm" ' . selected($post_meta['rem_land_unit'][0] ?? '', 'sqm', false) . '>Square Meter</option>
        <option value="acres" ' . selected($post_meta['rem_land_unit'][0] ?? '', 'acres', false) . '>Acres</option>
        <option value="hectares" ' . selected($post_meta['rem_land_unit'][0] ?? '', 'hectares', false) . '>Hectares</option>
      </select></div>';

    echo '<div class="form-row"><label>Floor Plan:</label>';
    echo '<input type="file" name="rem_floor_plan" id="rem_floor_plan" accept="image/*,.pdf" />';
    if ($post_meta['rem_floor_plan'][0]) {
        $url = wp_get_attachment_url($post_meta['rem_floor_plan'][0]);
        echo '<div style="position:relative;display:inline-block;margin-top:10px;">';
        echo '<a href="' . esc_url($url) . '" target="_blank">View Plan</a>';
        echo '<button type="button" class="button" style="margin-left:10px; " onclick="remRemoveFloorPlan(this)">Remove </button>';
        echo '<input type="hidden" name="rem_remove_floor_plan" class="rem-remove-floor-plan" value="0" />';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';

    // address map
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Address Map Link:</label><input type="text" name="rem_map_area" id="rem_map_area" style="width: 450px;" value="' . esc_attr($post_meta['rem_map_area'][0] ?? '') . '" /></div>';
    echo '</div>';

    // highlights
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Highlights Title:</label><input type="text" name="rem_highlights_title" id="rem_highlights_title" value="' . esc_attr($post_meta['rem_highlights_title'][0] ?? '') . '" /></div>';
    echo '<div class="form-row" style="grid-column:1/-1;">'; // span full width
    $saved_highlights = is_array($highlights) ? $highlights : [''];
    echo '<div id="rem-highlights-wrapper">';
    foreach ($saved_highlights as $highlight) {
        if (!empty($highlight)) {
            echo '<p><input type="text" name="rem_highlights[]" value="' . esc_attr($highlight) . '" style="width: 450px;"> 
              <button type="button" class="button remove-highlights" style="margin-top:5px;">Remove</button></p>';
        }
    }
    echo '</div>';
    echo '<button type="button" class="button" id="add-highlights">+ Add Highlights</button>';
    echo '</div></div>';

    // amenities
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Amenities Title:</label><input type="text" name="rem_amenities_title" id="rem_amenities_title" value="' . esc_attr($post_meta['rem_amenities_title'][0] ?? '') . '" /></div>';
    echo '<div class="form-row" style="grid-column:1/-1;">';
    $saved_amenities = is_array($amenities) ? $amenities : [''];
    echo '<div id="rem-amenities-wrapper">';
    foreach ($saved_amenities as $amenity) {
        if (!empty($amenity)) {
            echo '<p><input type="text" name="rem_amenities[]" value="' . esc_attr($amenity) . '" style="width: 450px;"> 
              <button type="button" class="button remove-amenity" style="margin-top:5px;">Remove</button></p>';
        }
    }
    echo '</div>';
    echo '<button type="button" class="button" id="add-amenity">+ Add Amenity</button>';
    echo '</div></div>';

    // locations
    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Locations Title:</label><input type="text" name="rem_locations_title" id="rem_locations_title" value="' . esc_attr($post_meta['rem_locations_title'][0] ?? '') . '" /></div>';
    echo '<div class="form-row" style="grid-column:1/-1;">';
    $saved_locations = is_array($rem_locations) ? $rem_locations : [''];
    echo '<div id="rem-locations-wrapper">';
    foreach ($saved_locations as $location) {
        if (!empty($location)) {
            echo '<p>
        <input type="text" name="rem_locations[]" value="' . esc_attr($location) . '" style="width: 450px;"> 
              <button type="button" class="button remove-location" style="margin-top:5px;">Remove</button></p>';
        }
    }
    echo '</div>';
    echo '<button type="button" class="button" id="add-location">+ Add Location</button>';
    echo '</div></div>';




    // Define the feature groups
    $groups = [
        'Internal' => [
            'property_broadband' => 'Broadband',
            'property_built_in_robes' => 'Built In Robes',
            'property_dishwasher' => 'Dishwasher',
            'property_floor_boards' => 'Floor Boards',
            'property_gym' => 'Gym',
            'property_intercom' => 'Intercom',
            'property_pay_tv' => 'Pay TV',
            'property_remote_garage' => 'Remote Garage',
            'property_rumpus_room' => 'Rumpus Room',
            'property_secure_parking' => 'Secure Parking',
            'property_spa' => 'Spa',
            'property_study' => 'Study',
            'property_vacuum_system' => 'Vacuum System',
            'property_workshop' => 'Workshop',
        ],
        'External' => [
            'property_balcony' => 'Balcony',
            'property_courtyard' => 'Courtyard',
            'property_deck' => 'Deck',
            'property_outdoor_entertaining' => 'Outdoor Entertaining',
            'property_shed' => 'Shed',
            'property_tennis_court' => 'Tennis Court',
        ],
        'Heating & Cooling' => [
            'property_ducted_cooling' => 'Ducted Cooling',
            'property_ducted_heating' => 'Ducted Heating',
            'property_evaporative_cooling' => 'Evaporative Cooling',
            'property_gas_heating' => 'Gas Heating',
            'property_hydronic_heating' => 'Hydronic Heating',
            'property_open_fire_place' => 'Open Fire Place',
            'property_reverse_cycle_aircon' => 'Reverse Cycle Aircon',
            'property_split_system_aircon' => 'Split System Aircon',
            'property_split_system_heating' => 'Split System Heating',
        ],
    ];

    echo '<div class="property-section">';
    echo '<div class="form-row" style="grid-column:1/-1; width:17%;">';
    echo '<div class="form-row"><label>Additional Features:</label><input type="text" name="rem_additional_features_title" id="rem_additional_features_title" value="' . esc_attr($post_meta['rem_additional_features_title'][0] ?? '') . '" /></div>';
    echo '</div>';

    // Feature Groups Wrapper
    echo '<div class="feature-groups-wrapper">';

    foreach ($groups as $group_label => $features) {
        echo '<div class="feature-group">';
        echo '<strong>' . esc_html($group_label) . '</strong>';

        foreach ($features as $meta_key => $label) {
            $saved = get_post_meta($post->ID, $meta_key, true);
            echo '<label>';
            echo '<input type="checkbox" name="' . esc_attr($meta_key) . '" value="yes" ' . checked($saved, 'yes', false) . '>';
            echo esc_html($label);
            echo '</label>';
        }

        echo '</div>';
    }
    echo '</div>'; // close feature-groups-wrapper
    echo '</div>';
}

// save post additional features
add_action('save_post_property', 'save_property_additional_features');
function save_property_additional_features($post_id)
{

    // Security check
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        return;

    // Check nonce
    if (
        !isset($_POST['rem_property_details_nonce_field']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rem_property_details_nonce_field'])), 'rem_property_details_nonce')
    ) {
        return;
    }

    if (!current_user_can('edit_post', $post_id))
        return;

    // Define features
    $features = [
        // Internal
        'property_broadband',
        'property_built_in_robes',
        'property_dishwasher',
        'property_floor_boards',
        'property_gym',
        'property_intercom',
        'property_pay_tv',
        'property_remote_garage',
        'property_rumpus_room',
        'property_secure_parking',
        'property_spa',
        'property_study',
        'property_vacuum_system',
        'property_workshop',

        // External
        'property_balcony',
        'property_courtyard',
        'property_deck',
        'property_outdoor_entertaining',
        'property_shed',
        'property_tennis_court',

        // Heating & Cooling
        'property_ducted_cooling',
        'property_ducted_heating',
        'property_evaporative_cooling',
        'property_gas_heating',
        'property_hydronic_heating',
        'property_open_fire_place',
        'property_reverse_cycle_aircon',
        'property_split_system_aircon',
        'property_split_system_heating',
    ];

    // Loop through features
    foreach ($features as $feature) {
        if (isset($_POST[$feature]) && sanitize_text_field(wp_unslash($_POST[$feature])) === 'yes') {
            update_post_meta($post_id, $feature, 'yes');
        } else {
            update_post_meta($post_id, $feature, ''); // clear if not checked
        }
    }
}

// Gallery meta box callback
function rem_gallery_callback($post)
{
    $gallery_ids = get_post_meta($post->ID, 'rem_gallery', true);
    $gallery_ids = is_array($gallery_ids) ? $gallery_ids : [];

    // Add nonce for security
    wp_nonce_field('rem_gallery_nonce', 'rem_gallery_nonce_field');

    echo '<div id="rem-gallery-container" style="margin-bottom: 15px;">';

    if (!empty($gallery_ids)) {
        foreach ($gallery_ids as $id) {
            $img_url = wp_get_attachment_image_url($id, 'thumbnail');
            echo '<div class="rem-gallery-item" style="display:inline-block;margin:5px;position:relative;">';
            echo '<img src="' . esc_url($img_url) . '" width="80" />';
            echo '<input type="hidden" name="rem_gallery[]" value="' . esc_attr($id) . '" />';
            echo '<button type="button" class="button" style="position:absolute;top:0;right:0;padding:2px 5px;min-width:auto;" onclick="remRemoveGalleryItem(this)">×</button>';
            echo '</div>';
        }
    }

    echo '</div>';

    echo '<button type="button" class="button" id="rem-gallery-upload">Add Images</button>';
    echo '<button type="button" class="button" id="rem-gallery-clear">Clear All</button>';
}

// Save all property details
function rem_save_property_details($post_id)
{
    // Check nonce for security
    if (
        !isset($_POST['rem_property_details_nonce_field']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rem_property_details_nonce_field'])), 'rem_property_details_nonce')
    ) {
        return;
    }

    // Check gallery nonce
    if (
        !isset($_POST['rem_gallery_nonce_field']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rem_gallery_nonce_field'])), 'rem_gallery_nonce')
    ) {
        return;
    }

    // Check if this is an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save regular fields
    $fields = array('rem_price', 'rem_bedrooms', 'rem_bathrooms', 'rem_toilets', 'rem_pool', 'rem_garage', 'rem_area', 'rem_land_unit', 'rem_address', 'rem_city', 'rem_state', 'rem_country', 'rem_agent', 'rem_map_area', 'rem_highlights_title', 'rem_amenities_title', 'rem_locations_title', 'rem_additional_features_title');

    foreach ($fields as $field) {
        if (array_key_exists($field, $_POST)) {
            update_post_meta($post_id, $field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }

    // Save amenities & locations
    foreach (['rem_amenities', 'rem_locations', 'rem_highlights'] as $f) {
        if (!empty($_POST[$f])) {
            $clean = array_filter(array_map('sanitize_text_field', wp_unslash($_POST[$f])));
            update_post_meta($post_id, $f, $clean);
        } else {
            delete_post_meta($post_id, $f);
        }
    }
    // Handle floor plan removal
    if (isset($_POST['rem_remove_floor_plan']) && $_POST['rem_remove_floor_plan'] == 1) {
        delete_post_meta($post_id, 'rem_floor_plan');
    }

    // Handle floor plan upload
    if (!empty($_FILES['rem_floor_plan']['name'])) {
        $file_name = sanitize_file_name($_FILES['rem_floor_plan']['name']); // Sanitizing input
        $file_type = wp_check_filetype($file_name);

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

        if (in_array($file_type['ext'], $allowed_types)) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            // Upload the file
            $override = array('test_form' => false);
            $attachment_id = media_handle_upload('rem_floor_plan', $post_id, $override);

            if (!is_wp_error($attachment_id)) {
                // Save attachment ID to post meta
                update_post_meta($post_id, 'rem_floor_plan', $attachment_id);
            }
        }
    }

    // Save gallery images
    if (isset($_POST['rem_gallery'])) {
        $gallery_ids = array_map('intval', $_POST['rem_gallery']);
        update_post_meta($post_id, 'rem_gallery', $gallery_ids);
    } else {
        delete_post_meta($post_id, 'rem_gallery');
    }
}
add_action('save_post_property', 'rem_save_property_details');

// Add enctype for file uploads
function rem_add_post_enctype()
{
    echo ' enctype="multipart/form-data"';
}
add_action('post_edit_form_tag', 'rem_add_post_enctype');


// Register the Agent Details metabox
function rem_add_agent_metaboxes()
{
    add_meta_box('rem_details', 'Agent Details', 'rem_agent_details_callback', 'agent', 'normal', 'high');
}
add_action('add_meta_boxes', 'rem_add_agent_metaboxes');

// Render the metabox
function rem_agent_details_callback($post)
{
    // Retrieve saved meta
    wp_nonce_field('rem_agent_details_nonce', 'rem_agent_details_nonce_field');
    $contact_data = get_post_meta($post->ID, 'rem_agent_number', true);
    $saved_contact = is_array($contact_data) ? $contact_data : [''];
    $agent_email = get_post_meta($post->ID, 'rem_agent_email', true);


    echo '<div class="property-section">';
    echo '<div class="form-row" style="grid-column:1/-1;">';
    echo '<label>Contact Number:</label>';
    echo '<div id="rem-agent-number-wrapper">';
    foreach ($saved_contact as $contact) {
        if (!empty($contact)) {
            echo '<p><input type="text" name="rem_agent_number[]" value="' . esc_attr($contact) . '" style="width: 150px;"> 
              <button type="button" class="button remove-agent-number" style="margin-top:5px;">Remove</button></p>';
        }
    }
    echo '</div>';
    echo '<button type="button" class="button" id="add-agent-number" style="width: 150px;">+ Add Contact Number</button>';
    echo '</div></div>';

    echo '<div class="property-section">';
    echo '<div class="form-row"><label>Email:</label><input type="email" name="rem_agent_email" style="width: 200px;" id="rem_agent_email" value="' . esc_attr($agent_email) . '" /></div>';
    echo '</div>';
}

// Save the metabox data
function rem_save_agent_meta($post_id)
{
    // check nonce
    if (
        !isset($_POST['rem_agent_details_nonce_field']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rem_agent_details_nonce_field'])), 'rem_agent_details_nonce')
    ) {
        return;
    }

    if (isset($_POST['rem_agent_number']) && is_array($_POST['rem_agent_number'])) {
        $cleaned = array_map('sanitize_text_field', wp_unslash($_POST['rem_agent_number']));
        update_post_meta($post_id, 'rem_agent_number', $cleaned);
    } else {
        delete_post_meta($post_id, 'rem_agent_number');
    }
    if (isset($_POST['rem_agent_email'])) {
        update_post_meta($post_id, 'rem_agent_email', sanitize_text_field(wp_unslash($_POST['rem_agent_email'])));
    }
}
add_action('save_post_agent', 'rem_save_agent_meta');
