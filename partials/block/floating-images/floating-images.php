<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('floating-images-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$background_color = get_field('background_color') ?: 'bg-white';

$switch_block_template = 
	array(
		array(
			'switch/column',
		),
	);
?>

<section class="floating-images <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="wrapper width-large <?= is_admin() ? '' : 'preview' ?>">
		<?php if ( have_rows('images') ) : ?>
			<?php while( have_rows('images') ) : the_row(); 
				$image = get_sub_field('image');
				?>
				<div class="image-container ar-4-3"><img src="<?= $image['sizes']['640-0-0'] ?>" alt="<?= $image['alt'] ?>"></div>
			<?php endwhile; ?>
		<?php endif; ?>
		<InnerBlocks template="<?= esc_attr( wp_json_encode( $switch_block_template ) ); ?>" />
	</div>
</section>