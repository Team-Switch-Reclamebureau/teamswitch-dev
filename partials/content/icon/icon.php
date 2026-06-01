<?php

$icon = get_field('icon');
$size = get_field('size') ?: '32';

?>

<?php get_template_part('partials/components/acf-icon', 
	null, 
	array(
		'icon' => $icon,
		'size' => $size,
	)); ?>
