<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('contact-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$image = get_field('image') ?: ['sizes' => ['640-1-1' => 'https://thispersondoesnotexist.com/',],'title' => 'Placeholder Image',];
$name = get_field('name') ?: 'John Doe';
$phone = get_field('phone') ?: '+31 6 12345678';
$email = get_field('email') ?: 'john.doe@example.com';

?>

<div class="contact-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ($image) { ?>
		<div class="image-container">
			<img class="" src="<?= $image['sizes']['640-1-1']; ?>" alt="<?= $image['title']; ?>">
		</div>
	<?php } ?>
	<div class="text-container">
		<?php if ($name) { ?>
			<h3><?= $name; ?></h3>
		<?php } ?>
		<?php if ($phone) { ?>
			<p><a href="tel:<?= $phone; ?>"><?= $phone; ?></a></p>
		<?php } ?>
		<?php if ($email) { ?>
			<p><a href="mailto:<?= $email; ?>"><?= $email; ?></a></p>
		<?php } ?>
	</div>
</div>