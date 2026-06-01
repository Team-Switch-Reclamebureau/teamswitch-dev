<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('cta-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$title = get_field('title') ?: 'Call to Action';
$button = get_field('button') ?: [
	'url' => '#',
	'title' => 'Primary button',
	'target' => '_self'
];

?>

<section class="cta <?= $className; ?> bg-primary" id="<?= $anchor; ?>">
	<div class="wrapper">
		<div class="text-container center bg-primary">
			<?php if ($title) { ?>
				<h2><?= $title; ?></h2>
			<?php } ?>
		</div>
		<div class="btn-container center bg-white">
			<?php if ($button) { ?>
				<a class="btn btn--secondary" href="<?= esc_url($button['url']); ?>" target="<?= esc_attr($button['target']); ?>">
					<?= esc_html($button['title']); ?>
				</a>
			<?php } ?>
		</div>
	</div>
</section>