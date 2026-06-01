<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('spacer-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$spacer_size = get_field('spacer_size') ?: 'medium';
$spacer_class = 'spacer--' . $spacer_size;

?>

<div class="spacer <?= $spacer_class; ?> <?= $className; ?>" id="<?= $anchor; ?>" >
	&nbsp;
</div>