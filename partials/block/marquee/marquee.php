<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('marquee-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$background_color = get_field('background_color') ?: 'bg-transparent';
$direction = get_field('direction') ?: 'left';
$speed = get_field('speed') ?: 20;
$text = get_field('text') ?: 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Deserunt iusto molestiae quae nulla vero fuga perferendis molestias magni veritatis asperiores?';

?>

<section class="marquee <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="wrapper">
		<div class="marquee-text-track" style="--direction: <?= $direction; ?>; --speed: <?= $speed; ?>s;">
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
			<p aria-hidden="true"><?= $text; ?></p>
		</div>
	</div>
</section>