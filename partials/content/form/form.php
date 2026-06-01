<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('form-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$form_id = get_field('form_id') ?: 1;
$horizontal = get_field('horizontal') ? 'horizontal' : '';

?>

<div class="form-container <?= $className; ?> <?= $horizontal; ?>" id="<?= $anchor; ?>">
    <?= do_shortcode('[gravityform id="' . $form_id . '" title="false" description="false" ajax="true"]'); ?>
</div>