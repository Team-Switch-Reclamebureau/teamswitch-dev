<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('faq-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="faq-container <?= $className; ?>" id="<?= $anchor; ?>">
	<?php if ( have_rows('questions') ) : ?>
		<?php while( have_rows('questions') ) : the_row(); 
			$question = get_sub_field('question') ?: 'Lorem ipsum dolor sit amet?';
			$answer = get_sub_field('answer') ?: '<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ducimus corporis fuga rerum aperiam amet perspiciatis neque tenetur doloribus dolore.</p>';
			?>

			<details>
				<summary><?= $question; ?></summary>
				<?= $answer; ?>
			</details>
			
		<?php endwhile; ?>
	<?php else : ?>
		<details>
			<summary>Lorem ipsum dolor sit amet?</summary>
			<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ducimus corporis fuga rerum aperiam amet perspiciatis neque tenetur doloribus dolore.</p>
		</details>
		<details>
			<summary>Lorem ipsum dolor sit?</summary>
			<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ducimus corporis fuga rerum aperiam amet perspiciatis neque tenetur doloribus dolore.</p>
		</details>
		<details>
			<summary>Lorem ipsum dolor sit amet consectetur adipisicing elit?</summary>
			<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ducimus corporis fuga rerum aperiam amet perspiciatis neque tenetur doloribus dolore.</p>
		</details>
	<?php endif; ?>
</div>
	