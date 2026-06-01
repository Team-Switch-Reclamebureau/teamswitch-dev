<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('files-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$title = get_field('title');

?>

<div class="text-container file-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ($title) { ?>
		<h4><?= $title; ?></h4>
	<?php } ?>
	<?php if (have_rows('files') ) { ?>
		<ul class="">
			<?php while( have_rows('files') ) : the_row(); 
				$file = get_sub_field('file');
				if ($file) {
					$filename = $file['filename'];
					$name = $file['name'];
					$title = $file['title'];
					$description = $file['description'];
					$permalink = $file['url'];
					$extension = pathinfo($filename, PATHINFO_EXTENSION);
					$edit_attachment_link = get_edit_post_link($file['ID']);
				?>
					<li class="">
						<div class="text-container">
							<p><strong><?= $title ?: $filename; ?></strong></p>
							<?php if ($description) { ?>
								<p><?= $description; ?></p>
							<?php } ?>
						</div>
						<div class="btn-container">
							<a class="btn btn--primary" data-icon="download" download href="<?= $permalink; ?>">download</a>
							<?php if (current_user_can('edit_posts')) { ?>
								<a href="<?= $edit_attachment_link; ?>" class="btn btn--secondary btn--no-text" data-icon="edit"></a>
							<?php } ?>
						</div>
					</li>
				<?php } else { ?>
					<li class="error">
						<p><?= __('bestand niet gevonden', 'switch'); ?></p>
					</li>
				<?php } ?>
			<?php endwhile; ?>
		</ul>
	<?php } else { ?>
		<p><?= __('Geen bestanden beschikbaar', 'switch'); ?></p>
	<?php } ?>
</div>