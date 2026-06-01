<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('section-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';
// background image is loaded via native background support

// $className .= ' ' . (get_field('background_style') ?: 'full');
$className .= ' ' . (get_field('background_color') ?: 'bg-white');
$className .= ' ' . (get_field('floating') ? 'floating' : '');
$className .= ' v-align--' . (get_field('vertical_align') ?: 'top');
$className .= ' h-align--' . (get_field('horizontal_align') ?: 'center');
$className .= ' column-size--' . (get_field('column_size') ?: '50-50');
$className .= ' ' . (get_field('same_height_columns') ?: 'same-height');
$className .= ' ' . (get_field('reverse_mobile_order') ? 'reverse' : '');

$width = get_field('width') ?: 'large';
$height = get_field('height') ?: 'height-auto';

$switch_block_template = 
	array(
		array(
			'switch/column',
		),
		array(
			'switch/column',
		),
	);

?>

<section class="section <?= $className; ?>" id="<?= $anchor; ?>">
	<div class="wrapper width-<?= $width; ?> <?= $height; ?>">
		<InnerBlocks template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>" />
	</div>
</section>