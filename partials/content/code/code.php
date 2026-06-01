<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('code-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="code-container <?= $className; ?>" id="<?= $anchor; ?>"><?php if (get_field('code')) { ?><?= get_field('code'); ?><?php } ?></div>