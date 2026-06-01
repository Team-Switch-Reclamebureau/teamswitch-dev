<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('menu-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$menu = get_field('menu');
$show_menu_title = get_field('show_menu_title');
$show_subitems = get_field('show_subitems');

$menu_object = wp_get_nav_menu_object($menu);

?>

<div class="menu <?= $className; ?> text-container" id="<?= $anchor; ?>">
	<?php if ($show_menu_title) { ?>
		<h3 class="menu__title"><?= esc_html($menu_object->name); ?></h3>
	<?php } ?>
	<?php wp_nav_menu(array(
		'menu' => $menu,
		'menu_class' => 'mobile__menu-list',
		'container' => '',
		'depth' => $show_subitems ? 0 : 1,
	)); ?>
</div>