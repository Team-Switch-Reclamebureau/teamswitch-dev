<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('partners-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<?php if ( have_rows('partners') ) : ?>
	<div class="partners <?= $className; ?> flex-container flex-container--small center logos" id="<?= $anchor; ?>">
		<?php while( have_rows('partners') ) : the_row(); 
			$logo = get_sub_field('logo');
			$link = get_sub_field('link');
			?>
			<?php if ($link) { ?>
				<a href="<?= $link['url']; ?>" target="<?= $link['target']; ?>">
					<img class="logo" src="<?= $logo['sizes']['640-0-0']; ?>" alt="<?= $logo['title']; ?>">
				</a>
			<?php } else { ?>
				<div>
					<img class="logo" src="<?= $logo['sizes']['640-0-0']; ?>" alt="<?= $logo['title']; ?>">
				</div>
			<?php } ?>
		<?php endwhile; ?>
	</div>
<?php else: ?>
	<div class="partners flex-container flex-container--small center logos">
		<div>
			<img class="logo" src="https://placehold.co/150x150" alt="Logo">
		</div>
		<div>
			<img class="logo" src="https://placehold.co/150x150" alt="Logo">
		</div>
		<div>
			<img class="logo" src="https://placehold.co/150x150" alt="Logo">
		</div>
		<div>
			<img class="logo" src="https://placehold.co/150x150" alt="Logo">
		</div>
	</div>
<?php endif; ?>