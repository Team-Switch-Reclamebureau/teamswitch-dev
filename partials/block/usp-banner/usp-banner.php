<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('marquee-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$background_color = get_field('background_color') ?: 'bg-transparent';
$icon_size = get_field('icon_size') ?: '32';

?>

<section class="usp-banner <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
	<div class="wrapper">
		<?php if ( have_rows('usps') ) : ?>
			<ul class="grid-container">
				<?php while( have_rows('usps') ) : the_row(); 
					$usp = get_sub_field('usp');
					$usp_icon = get_sub_field('icon');
					$size = $icon_size;
					?>
					<li>
						<?php get_template_part('partials/components/acf-icon', null, ['icon' => $usp_icon, 'size' => $size]); ?>
						<?= $usp; ?>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>