<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('intro-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$post_id = get_the_ID();

$post = get_post($post_id);
$post_type = get_post_type($post_id);
$post_type_object = get_post_type_object($post_type);

$date = isset($post_type_object->date_relevant) && $post_type_object->date_relevant ? get_the_date('j F Y', $post_id) : false;
$author = isset($post_type_object->author_relevant) && $post_type_object->author_relevant ? get_user_name($post->post_author) : false;
$tags = [];
$categories = get_the_category($post_id);
if (!empty($categories)) {
    foreach ($categories as $category) {
        $tags[] = $category->name;
    }
}

$background = get_field('background_color') ?: 'bg-white';

$switch_block_template = array(
	
	array(
		'switch/media-column',
	),
	array(
		'switch/column',
	),
);

?>

<section class="intro <?= $className; ?> <?= $background ?>" id="<?= $anchor; ?>">
    <div class="wrapper">
        <InnerBlocks 
			template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>"
		 />
    </div>
</section>