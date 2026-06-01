<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('button-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="btn-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ( have_rows('buttons') ) : ?>
		<?php while( have_rows('buttons') ) : the_row(); 
			$index = get_row_index();
			switch ($index) {
				case '1':
					$class = 'btn--primary';
					break;

				case '2':
					$class = 'btn--minimal';
					break;
				
				default:
					$class = 'btn--minimal';
					break;
			}
			$button = get_sub_field('button');
			?>
			
			<?php if ($button) { ?>
				<a class="btn <?= $class; ?>" data-icon="arrow" href="<?= $button['url']; ?>" target="<?= $button['target']; ?>"><?= $button['title']; ?></a>
			<?php } ?>
			
		<?php endwhile; ?>
	<?php else: ?>
		<a role="button" class="btn btn--primary" data-icon="arrow" href="#">Primary button</a>
		<a role="button" class="btn btn--secondary" data-icon="arrow" href="#">Secondary button</a>
		<a role="button" class="btn btn--minimal" data-icon="arrow" href="#">Minimal button</a>
	<?php endif; ?>
</div>
