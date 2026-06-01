<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$trigger = get_field('popup_trigger') ?: 'button';

$popup_content = get_field('popup_content');
$popup_form = get_field('popup_form');
$popup_links = [];

if ( have_rows('popup_links') ) {
	while( have_rows('popup_links') ) {
		the_row();
		$popup_link = get_sub_field('popup_link');
		if ($popup_link) {
			$popup_links[] = $popup_link;
		}
	}
}

if ($trigger === 'button') {
	$trigger_button_text = get_field('popup_trigger_button_text');
}

if ($trigger === 'scroll') {

}
?>

<div class="popup <?= $className; ?>">
	<?php if ($trigger === 'button' && $trigger_button_text) { ?>
		<div class="btn-container">
			<a id="button-<?= $anchor; ?>" class="btn btn--primary" data-icon="arrow"><?= $trigger_button_text; ?></a>
		</div>
	<?php } ?>
	<?php if ($trigger === 'scroll') { ?>
		<div id="scroll-trigger-<?= $anchor; ?>" class="scroll-trigger"></div>
		<?php if (current_user_can('edit_posts')) { ?>
			<div title="Je ziet dit alleen omdat je ingelogd bent" class="text-container" style="background: #f9f9f9; border: 1px dashed #ccc; padding: 2rem;">
				Popup trigger
			</div>
		<?php } ?>
	<?php } ?>
	<?php if ($trigger === 'attention') { ?>
		<div id="attention-trigger-<?= $anchor; ?>" class="attention-trigger"></div>
	<?php } ?>

	<?php if (is_admin()) { ?>
		<div class="text-container" style="background: #f9f9f9; border: 1px dashed #ccc; padding: 2rem;">
			<?= $popup_content; ?>
			<kbd>activated with: <?= $trigger; ?></kbd>
		</div>
	<?php } else { ?>
		<?php get_template_part('partials/components/dialog', null, [
			'id' => $anchor,
			'content' => $popup_content,
			'form' => $popup_form,
			'links' => $popup_links,
		]); ?>
	<?php } ?>
</div>