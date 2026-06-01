<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('audio-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$audio_file = get_field('audio_file') ?: ['url' => 'https://example.com/audio.mp3', 'title' => 'Placeholder Audio'];

if ($audio_file) { ?>
	<div class="audio <?= $className; ?>" id="<?= $anchor; ?>">
		<audio controls>
			<source src="<?= esc_url($audio_file['url']); ?>" type="audio/mpeg">
			<?= __('Je browser ondersteunt het audio-element niet.', 'switch'); ?>
		</audio>
	</div>
<?php } else { ?>
	<div class="audio">
		<p><?= __('Geen audio bestand beschikbaar.', 'switch'); ?></p>
	</div>
<?php } ?>