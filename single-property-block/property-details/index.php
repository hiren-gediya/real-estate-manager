<?php
$id = get_the_ID();

// Fetch only the post meta keys we need for better performance.
$meta_keys = [
	'rem_amenities',
	'rem_locations',
	'rem_highlights',
	'rem_amenities_title',
	'rem_locations_title',
	'rem_highlights_title',
	'rem_additional_features_title'
];
$property_meta = [];
foreach ($meta_keys as $key) {
	$property_meta[$key] = get_post_meta($id, $key, true);
}

$content = apply_filters('the_content', get_post_field('post_content', get_the_ID()));
// Get all headings (h1–h6)
preg_match_all('/<h[1-6][^>]*>(.*?)<\/h[1-6]>/', $content, $headingMatches);
$headings = $headingMatches[1] ?? [];
$content_without_headings = preg_replace('/<h[1-6][^>]*>.*?<\/h[1-6]>/', '', $content);

// Helper function to render a list from post meta to reduce repetition.
function rem_render_meta_list($title, $items)
{
	if (empty($items) || !is_array($items)) {
		return;
	}

	// Filter out empty items before checking if the list is empty.
	$filtered_items = array_filter($items);
	if (empty($filtered_items)) {
		return;
	}
	echo '<div class="property-details--list-content">';
	if (!empty($title)) {
		echo '<h4>' . esc_html($title) . '</h4>';
	}

	echo '<ul>';
	foreach ($filtered_items as $item) {
		echo '<li>' . esc_html($item) . '</li>';
	}
	echo '</ul>';
	echo '</div>';
}
?>
<section <?php echo $anchor; ?> class="property-details dark-bg" data-property-details>
	<div class="container">
		<div class="row">
			<?php if (!empty($headings)) { ?>
				<div class="col-md-5 col-12">
					<div class="property-details--title">
						<?php foreach ($headings as $data) : ?>
							<h2><?php echo esc_html($data); ?></h2>
						<?php endforeach; ?>
					</div>
				</div>
			<?php } ?>
			<?php if (!empty($content_without_headings) || !empty($property_meta['rem_amenities']) || !empty($property_meta['rem_locations']) || !empty($property_meta['rem_highlights'])) { ?>
				<div class="col-md-7 col-12">
					<div class="property-details--content">
						<?php echo $content_without_headings; ?>
					</div>
					<div class="property-details--lists">
						<?php
						// Use the helper function to render the lists.
						rem_render_meta_list(
							$property_meta['rem_amenities_title'] ?? '',
							$property_meta['rem_amenities'] ?? []
						);
						rem_render_meta_list(
							$property_meta['rem_locations_title'] ?? '',
							$property_meta['rem_locations'] ?? []
						);
						rem_render_meta_list(
							$property_meta['rem_highlights_title'] ?? '',
							$property_meta['rem_highlights'] ?? []
						);

						// Define the feature groups with labels
						$groups = [
							'Internal' => [
								'property_broadband'          => 'Broadband',
								'property_built_in_robes'     => 'Built In Robes',
								'property_dishwasher'         => 'Dishwasher',
								'property_floor_boards'       => 'Floor Boards',
								'property_gym'                => 'Gym',
								'property_intercom'           => 'Intercom',
								'property_pay_tv'             => 'Pay TV',
								'property_remote_garage'      => 'Remote Garage',
								'property_rumpus_room'        => 'Rumpus Room',
								'property_secure_parking'     => 'Secure Parking',
								'property_spa'                => 'Spa',
								'property_study'              => 'Study',
								'property_vacuum_system'      => 'Vacuum System',
								'property_workshop'           => 'Workshop',
							],
							'External' => [
								'property_balcony'            => 'Balcony',
								'property_courtyard'          => 'Courtyard',
								'property_deck'               => 'Deck',
								'property_outdoor_entertaining' => 'Outdoor Entertaining',
								'property_shed'               => 'Shed',
								'property_tennis_court'       => 'Tennis Court',
							],
							'Heating & Cooling' => [
								'property_ducted_cooling'     => 'Ducted Cooling',
								'property_ducted_heating'     => 'Ducted Heating',
								'property_evaporative_cooling' => 'Evaporative Cooling',
								'property_gas_heating'        => 'Gas Heating',
								'property_hydronic_heating'   => 'Hydronic Heating',
								'property_open_fire_place'    => 'Open Fire Place',
								'property_reverse_cycle_aircon' => 'Reverse Cycle Aircon',
								'property_split_system_aircon' => 'Split System Aircon',
								'property_split_system_heating' => 'Split System Heating',
							],
						];

						// Allow themes or other plugins to modify the feature groups.
						$groups = apply_filters('rem_property_details_feature_groups', $groups);

						$all_selected_features = [];

						foreach ($groups as $group_label => $features) {
							foreach ($features as $meta_key => $label) {
								// Use the correct post ID variable '$id'
								if (get_post_meta($id, $meta_key, true) === 'yes') {
									// Add to the group's list of features
									$all_selected_features[$group_label][] = $label;
								}
							}
						}
						?>

					</div>
					<?php
					// Only display the "Additional Features" section if there are any selected features.
					if (!empty($all_selected_features)) {
						echo '<div class="property-section">';
						echo '<h3>' . esc_html($property_meta['rem_additional_features_title']) . '</h3>';
						echo '<div class="property-features-grid">';

						foreach ($all_selected_features as $group_label => $selected_features) {
							echo '<div class="feature-column">';
							echo '<h4>' . esc_html($group_label) . '</h4>';
							echo '<ul>';
							foreach ($selected_features as $item) {
								echo '<li>' . esc_html($item) . '</li>';
							}
							echo '</ul>';
							echo '</div>';
						}

						echo '</div>'; // .property-features-grid
						echo '</div>'; // .property-section
					}

					?>
				</div>
			<?php } ?>
		</div>
	</div>
	<?php echo do_shortcode('[emi_calculator]'); ?>
</section>