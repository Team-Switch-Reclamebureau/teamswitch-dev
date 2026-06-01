<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('bento-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="bento-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ( have_rows('boxes') ) : ?>
		<?php while( have_rows('boxes') ) : the_row(); 
			$link = get_sub_field('link');
			$link_url = $link && $link['url'] ? $link['url'] : false;
			$link_target = $link && $link['target'] ? $link['target'] : '';
			$box_background = get_sub_field('background_color') ?: 'bg-white';
			$box_size = get_sub_field('size') ?: 'small';
			$background_image = get_sub_field('background_image');
			$background_image_opacity = get_sub_field('background_image_opacity') ?: '100';
			$image = get_sub_field('image');
			$content = get_sub_field('content');
			$vertical_align = get_sub_field('vertical_align') ?: 'bottom';
			?>
			<<?= $link_url ? 'a href="' . esc_url($link_url) . '" target="' . esc_attr($link_target) . '"' : 'div'; ?> class="box <?= esc_attr($box_background); ?> <?= esc_attr($box_size); ?> <?= esc_attr($vertical_align); ?>">

				<?php if ($background_image) { ?>
					<img style="opacity: <?= esc_attr($background_image_opacity)/100; ?>;" class="background-image" src="<?= $background_image['sizes']['640-0-0']; ?>" alt="<?= $background_image['title']; ?>">
				<?php } ?>
				
				<?php if ($image) { ?>
					<img class="image" src="<?= $image['sizes']['640-0-0']; ?>" alt="<?= $image['title']; ?>">
				<?php } ?>

				<?php if ($content) { ?>
					<div class="text-container">
						<?= $content; ?>
					</div>
				<?php } ?>

			</<?= $link_url ? 'a' : 'div'; ?>>
		<?php endwhile; ?>
	<?php endif; ?>
</div>