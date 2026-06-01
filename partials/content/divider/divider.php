<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('divider-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="divider <?= $className; ?>" id="<?= $anchor; ?>"></div>