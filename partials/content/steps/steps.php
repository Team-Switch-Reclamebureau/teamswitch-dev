<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('steps-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="step-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ( have_rows('steps') ) : ?>
		<?php while( have_rows('steps') ) : the_row(); 
			$step = get_sub_field('step') ?: '
				<h3>This is a step</h3>
				<p>Consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
			';
			?>
			<div class="step">
				<div class="text-container">
					<?= $step; ?>
				</div>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>
</div>