<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('wysiwyg-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$wysiwyg = get_field('wysiwyg') ?: '
	<h2>What You See Is What You Get</h2>
	<p>consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
	';
?>

<div class="text-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ($wysiwyg) { ?>
		<?= $wysiwyg; ?>
	<?php } ?>
</div>