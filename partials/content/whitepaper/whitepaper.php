<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('whitepaper-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$preview_image = get_field('preview_image');
$file = get_field('file');
$file_title = $file['title'];
$file_url = $file['url'];
$alternative_link = get_field('alternative_link');
$background_color = get_field('background_color');
$button_text = __('Download', 'switch');

if ($alternative_link) {
	$file_url = $alternative_link['url'];
	$button_text = $alternative_link['title'];
}

?>

<a href="<?= $file_url; ?>" download target="_blank" class="whitepaper <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="text-container">
		<h3><?= $file_title; ?></h3>
	</div>
	<div class="preview">
		<div class="preview-image">
			<img class="" src="<?= $preview_image['sizes']['640-0-0']; ?>" alt="<?= $preview_image['title']; ?>">
		</div>
	</div>
	<div class="button-container">
		<span class="btn btn--primary" data-icon="download"><?= $button_text; ?></span>
	</div>

</a>