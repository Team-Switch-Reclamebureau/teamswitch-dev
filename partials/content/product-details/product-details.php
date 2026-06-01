<?php
$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('product-details-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$product_image = get_field('product_image');
$product_details_repeater = get_field('product_details');
$product_details_amount = is_array($product_details_repeater) ? count($product_details_repeater) : 0; 

?>

<div class="product-details <?= $className; ?>" id="<?= $anchor; ?>" data-amount="<?= $product_details_amount; ?>">
	<div class="image-container ar-0-0">
		<?php if ($product_image): ?>
			<img loading="lazy" srcset="<?= srcset($product_image, '960', '0-0'); ?>" sizes="100vw" src="<?= $product_image['sizes']['960-0-0']; ?>" alt="<?= $product_image['alt']; ?>">
		<?php endif; ?>
	</div>
	<?php if ( have_rows('product_details') ) : ?>
		<?php while( have_rows('product_details') ) : the_row(); 
			$icon = get_sub_field('icon');
			$details = get_sub_field('details');
			?>
			<div class="product-detail text-container center">
				<?php get_template_part('partials/components/acf-icon', null, array('icon' => $icon)); ?>
				<?= $details; ?>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>
</div>