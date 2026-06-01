<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('post-grid-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$post_type = get_field('post_type');

?>

<div class="post-grid <?= $className; ?>" id="<?= $anchor; ?>">

	<?php
	$args = array(
		'post_type' => $post_type,
		'posts_per_page' => 4,
		'orderby' => 'date',
		'order' => 'DESC',
		'post_status' => 'publish',
		'post__not_in' => array(get_the_ID()),
	);

	$query = new WP_Query($args);

	while($query->have_posts()) : $query->the_post();
		$id = get_the_ID();
		$title = get_the_title();
		$permalink = get_permalink();
		$thumbnail = get_the_post_thumbnail_url($id, '640-0-0');
		$thumbnail_alt = get_post_meta(get_post_thumbnail_id($id), '_wp_attachment_image_alt', true);
		$excerpt = get_the_excerpt();
		?>

		<a href="<?= $permalink; ?>" class="post">
			<?php if ($thumbnail) { ?>
				<div class="image-container" style="view-transition-name: image-<?= $id; ?>;">
					<img loading="lazy" src="<?= $thumbnail; ?>" alt="<?= $thumbnail_alt; ?>">
				</div>
			<?php } ?>
			<div class="text-container" style="view-transition-name: text-<?= $id; ?>;">
				<h3 class="dotdotdot--2"><?= $title; ?></h3>
				<p class="dotdotdot--2"><?= $excerpt; ?></p>
			</div>
			<div class="btn-container end">
				<div class="btn btn--minimal"><?= __('Lees meer', 'switch'); ?></div>
			</div>
		</a>

		<?php
	endwhile;
	wp_reset_postdata();
	if (!$query->have_posts()) { ?>
		<div class="text-container">
			<?= __('Geen resultaten gevonden.', 'switch'); ?>
		</div>
	<?php } ?>

</div>