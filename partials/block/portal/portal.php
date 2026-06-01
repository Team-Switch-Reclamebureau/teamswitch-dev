<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('portal-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$portal_image = get_field('portal_image');
$background_color = get_field('background_color') ?: 'bg-white';

$switch_block_template = 
	array(
		array(
			'switch/column',
		),
	);

?> 

<section class="portal <?= $className; ?> width-full <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="wrapper width-full">
		<div class="<?= is_admin() ? '' : 'portal' ?>">
			<img src="<?= $portal_image['url'] ?>" alt="demo image">
			<InnerBlocks template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>" />
		</div>
	</div>
</section>