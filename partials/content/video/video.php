<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('video-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$type = get_field('type');
$aspect_ratio = get_field('aspect_ratio') ?: '16-9';
$autoplay = get_field('autoplay') ? 'autoplay muted' : '';
$loop = get_field('loop') ? 'loop' : '';
$controls = get_field('controls') ? 'controls' : '';

?>
<?php if ($type === 'embed' && get_field('embed')) { 
	$embed = get_field('embed');
	?>
	<div class="video-container ar-<?= $aspect_ratio; ?> <?= $className; ?>" id="<?= $anchor; ?>">
		<?= $embed; ?>
	</div>
<?php } else if ($type === 'file' && get_field('file')) { 
	$file = get_field('file');
	?>
	<div class="video-container ar-<?= $aspect_ratio; ?> <?= $className; ?>" id="<?= $anchor; ?>">
		<video playsinline <?= $autoplay; ?> <?= $loop; ?> <?= $controls; ?>>
			<source src="<?= $file['url']; ?>" type="<?= $file['mime_type']; ?>">
		</video>
	</div>
<?php } else {
	switch ($aspect_ratio) {
		case '1-1':
			$url = 'https://placehold.co/640x640';
			break;

		case '4-3':
			$url = 'https://placehold.co/640x480';
			break;
		case '16-9':
			$url = 'https://placehold.co/640x360';
			break;

		case '9-16':
			$url = 'https://placehold.co/640x1138';
			break;
		default:
			$url = 'https://placehold.co/640x640';
			break;
	} ?>
	<div class="image-container ar-<?= $aspect_ratio; ?> <?= $className; ?>" id="<?= $anchor; ?>">
		<img class="image" src="<?= $url; ?>" alt="Placeholder">
	</div>
<?php } ?>