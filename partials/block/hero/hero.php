<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('hero-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$background_color = get_field('background_color') ?: 'bg-transparent';

$switch_block_template = array(
	array(
		'switch/media-column',
	),

	array(
		'switch/column',
	),
);

?>

<section class="hero <?= $className; ?> columns <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="wrapper width-full">
		<InnerBlocks 
			template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>"
		 />
	</div>
</section>

