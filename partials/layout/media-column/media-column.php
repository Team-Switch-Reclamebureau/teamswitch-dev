<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('related-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$switch_allowed_blocks = array(
	'switch/image',
	'switch/video',
);

$switch_block_template = 
	array(
		array(
			'switch/image',
		),
	);

?>

<div class="media-column column <?= $className; ?>" id="<?= $anchor; ?>">
	<InnerBlocks 
		template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>" 
		allowedBlocks="<?= esc_attr( wp_json_encode( array('switch/image','switch/video') ) ); ?>"
	/>
</div> 