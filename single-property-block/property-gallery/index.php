<?php
if (!defined('ABSPATH')) {
	exit;
}
$id = get_the_ID();
$property_meta = get_post_meta($id, '', true);
$post_title = get_the_title($id);
?>
<section <?php echo esc_attr($anchor); ?> class="property-gallery dark-bg" data-property-gallery>
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="property-gallery--wrapper">
					<div class="property-gallery--details">
						<div class="property-gallery--details-cont">
							<?php if (!empty($post_title)) { ?>
								<h3 class="h2-size"><?php echo esc_html($post_title); ?></h3>
							<?php } ?>
							<div class="property-gallery--details-inner">
								<?php if (is_array($property_meta) && !empty($property_meta) && isset($property_meta)) { ?>
									<ul>
										<?php if (($property_meta['rem_bedrooms'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('bed.svg')); ?>" alt="Bed Icon">
												<span><?php echo esc_html(sprintf('%02d', $property_meta['rem_bedrooms'][0])); ?></span>
											</li>
										<?php } ?>
										<?php if (!empty($property_meta['rem_bathrooms'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('bath.svg')); ?>" alt="Bath Icon">
												<span><?php echo esc_html(sprintf('%02d', $property_meta['rem_bathrooms'][0])); ?></span>
											</li>
										<?php } ?>
										<?php if (!empty($property_meta['rem_garage'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('parking.svg')); ?>" alt="Bath Icon">
												<span><?php echo esc_html(sprintf('%02d', $property_meta['rem_garage'][0])); ?></span>
											</li>
										<?php } ?>
										<?php if (!empty($property_meta['rem_pool'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('pool.svg')); ?>" alt="Pool Icon">
												<span><?php echo esc_html(sprintf('%02d', $property_meta['rem_pool'][0])); ?></span>
											</li>
										<?php } ?>
										<?php if (!empty($property_meta['rem_area'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('land-size.svg')); ?>"
													alt="Land Area Icon">
												<span><?php echo esc_html($property_meta['rem_area'][0]); ?></span>
												<span><?php echo esc_html(ucfirst($property_meta['rem_land_unit'][0])); ?></span>
											</li>
										<?php } ?>
										<?php if (!empty($property_meta['rem_map_area'][0])) {
											$map_url = esc_url($property_meta['rem_map_area'][0]); ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('map.svg')); ?>" alt="Map Icon">
												<span><a href="<?php echo esc_url($map_url); ?>" target="_blank">View on
														Map</a></span>
											</li>
											<?php
										} ?>
									</ul>
								<?php } ?>

								<div class="property-gallery--details-inner-button">
									<ul>
										<?php if (!empty($property_meta['rem_address'][0])) { ?>
											<li>
												<img src="<?php echo esc_url(rem_icon_url('land-size.svg')); ?>"
													alt="Land Area Icon">
												<span><?php echo esc_html($property_meta['rem_address'][0] . ', ' . $property_meta['rem_city'][0] . ', ' . $property_meta['rem_state'][0] . ', ' . $property_meta['rem_country'][0]); ?></span>
											</li>
										<?php } ?>
									</ul>
									<?php if ($property_meta['rem_floor_plan'][0]) {
										$mime = get_post_mime_type($property_meta['rem_floor_plan'][0]);
										$url = wp_get_attachment_url($property_meta['rem_floor_plan'][0]);
										echo '<div class="floor-plan-button">
										<a class="btn has-ripple-light" href="' . esc_url($url) . '" target="_blank">' . esc_html__('View Plan', 'real-estate-manager') . '</a>';
										echo '</div>';
									}
									?>
								</div>

							</div>
						</div>
						<div class="property-gallery--details-contact">
							<div class="owner-cont">
								<?php
								$agent_id = $property_meta['rem_agent'][0] ?? '';
								if ($agent_id):
									$agent = get_post($agent_id);
									$agent_numbers = get_post_meta($agent_id, 'rem_agent_number', true);
									$agent_email = get_post_meta($agent_id, 'rem_agent_email', true);
									?>
									<?php if (has_post_thumbnail($agent_id)): ?>
										<?php echo get_the_post_thumbnail($agent_id, 'thumbnail'); ?>
									<?php endif; ?>

									<div class="number-cont">
										<h3><?php echo esc_html($agent->post_title); ?></h3>
										<span class="number">
											<?php if (!empty($agent_numbers)): ?>
												<ul class="agent-numbers">
													<?php foreach ($agent_numbers as $number): ?>
														<li>
															<?php $clean_number = preg_replace('/[^0-9]/', '', $number); ?>
															<img src="<?php echo esc_url(rem_icon_url('call.svg')); ?>" alt="Call">
															<a href="tel:<?php echo esc_attr($clean_number); ?>">
																<?php echo esc_html($number); ?>
															</a>
														</li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>

											<?php if (!empty($agent_email)): ?>
												<ul>
													<li>
														<img src="<?php echo esc_url(rem_icon_url('mail.svg')); ?>" alt="Mail">
														<a
															href="mailto:<?php echo esc_attr($agent_email); ?>"><?php echo esc_html($agent_email); ?></a>
													</li>
												</ul>
											<?php endif; ?>
										</span>
									</div>
								<?php endif; ?>
							</div>

							<a href="#contact-form" target="_self"
								class="btn has-ripple-light scroll-to-div"><?php esc_html_e('Get in Touch', 'real-estate-manager'); ?></a>
						</div>
					</div>
				</div>


				<div class="property-gallery--media">
					<?php
					if (!empty($property_meta['rem_gallery'])) {
						$gallery_ids = maybe_unserialize($property_meta['rem_gallery'][0]);
						if (!empty($gallery_ids) && is_array($gallery_ids)) {
							$totalImages = count($gallery_ids);
							$maxVisible = 4;
							foreach ($gallery_ids as $index => $id) {
								$img_url = wp_get_attachment_image_url($id, 'large');
								if ($index < $maxVisible) { ?>
									<a href="<?php echo esc_url($img_url); ?>" class="popup-item visible"
										data-gallery="property-gallery">
										<img src="<?php echo esc_url($img_url); ?>" alt="">
									</a>
								<?php }
							}
							// Remaining hidden images
							if ($totalImages > $maxVisible) {
								$remaining_ids = array_slice($gallery_ids, $maxVisible);
								foreach ($remaining_ids as $id) {
									$img_url = wp_get_attachment_image_url($id, 'large');
									?>
									<a href="<?php echo esc_url($img_url); ?>" class="popup-item hidden"
										data-gallery="property-gallery">
										<img src="<?php echo esc_url($img_url); ?>" alt="">
									</a>
								<?php } ?>
								<div class="more" id="open-popup">
									<h2 class="big">+<?php echo esc_html($totalImages - $maxVisible); ?></h2>
								</div>
							<?php }
						}
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>