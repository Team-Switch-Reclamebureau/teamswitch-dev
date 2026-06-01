<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('image-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$image = get_field('image');
$image_size = get_field('image_size') ?: '640';
@$is_svg = $image['mime_type'] === 'image/svg+xml';
$aspect_ratio = get_field('aspect_ratio') ?: '16-9';
$align_vertical = get_field('align_vertical') ?: '0';
$align_horizontal = get_field('align_horizontal') ?: '0';

?>

<div class="image-container <?= $className; ?> ar-<?= $aspect_ratio; ?>" style="--_valign: <?= $align_vertical; ?>%; --_halign: <?= $align_horizontal; ?>%;" id="<?= $anchor; ?>">
	<?php if ($is_svg) { ?>
		<?= @file_get_contents($image['url']); ?>
	<?php } else if ($image) { ?>
		
		<img
			class="image"
			srcset="<?= srcset($image, $image_size, '0-0'); ?>"
			loading="lazy"
			src="<?= $image['sizes'][$image_size . '-0-0']; ?>" 
			alt="<?= $image['title']; ?>">
			
	<?php } else {
		switch ($aspect_ratio) {
			case '1-1':
				$url = 'https://placehold.co/' . $image_size . 'x' . $image_size;
				break;

			case '4-3':
				$url = 'https://placehold.co/' . $image_size . 'x' . ($image_size * 3 / 4);
				break;

			case '16-9':
				$url = 'https://placehold.co/' . $image_size . 'x' . ($image_size * 9 / 16);
				break;

			case '9-16':
				$url = 'https://placehold.co/' . ($image_size * 9 / 16) . 'x' . $image_size;
				break;
			default:
				$url = 'https://placehold.co/' . $image_size . 'x' . $image_size;
				break;
		} ?>
		<img class="image" src="<?= $url; ?>" alt="Placeholder">

	<?php } ?>
</div>