<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('column-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$background_color = get_field( 'background_color') ?: 'bg-transparent';
if ($background_color === 'bg-transparent') {
	$background_color = '';
}

$horizontal_align = get_field( 'horizontal_align' ) ?: 'start';

$width = get_field( 'width' ) ?: '1';

$switch_block_template = 
	array(
		array(
			'switch/wysiwyg',
		),
	);

?>

<div class="column <?= $className; ?> span-<?= $width; ?> <?= $horizontal_align; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
	<InnerBlocks template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>" />
</div>