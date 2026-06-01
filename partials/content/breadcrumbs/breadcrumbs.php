<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('related-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$page_id = get_the_ID();
$post_type = get_post_type($page_id);
$frontpage = get_option('page_on_front');

?>

<div class="breadcrumbs <?= $className; ?>" id="<?= $anchor; ?>">
	<div class="breadcrumbs-container">
		<a href="<?= get_permalink($frontpage); ?>" class="home">
			<svg class="home" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path fill="currentColor" d="M575.8 255.5c0 18-15 32.1-32 32.1h-32l.7 160.2c0 2.7-.2 5.4-.5 8.1V472c0 22.1-17.9 40-40 40H456c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1H416 392c-22.1 0-40-17.9-40-40V448 384c0-17.7-14.3-32-32-32H256c-17.7 0-32 14.3-32 32v64 24c0 22.1-17.9 40-40 40H160 128.1c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2H104c-22.1 0-40-17.9-40-40V360c0-.9 0-1.9 .1-2.8V287.6H32c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg>
		</a>
		<?php 
			if ($post_type === 'page') {
				$ancestors = get_post_ancestors($page_id);
				$ancestors = array_reverse($ancestors);

				foreach ($ancestors as $parent) {
					if ($parent != $frontpage) {
						$parent_title = get_the_title($parent);
						?>
						<svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
							<path fill="currentColor"
								d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
						</svg>
						<a href="<?= get_permalink($parent); ?>" class="parent"><?= $parent_title; ?></a>
						<?php
					}
				}
			} elseif ($post_type === 'product') {
				$product_id = $page_id;

				$product_cats = get_the_terms($product_id, 'product_cat');
				$product_cats = array_reverse($product_cats);

				if ($product_cats && !is_wp_error($product_cats)) {
					foreach ($product_cats as $term) {
						$cat = get_term($term->term_id, 'product_cat');							
						?>
						<svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
							<path fill="currentColor"
							d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
						</svg>
						<a href="<?= get_term_link($cat); ?>" class="parent"><?= $cat->name; ?></a>
					<?php
					}
				}
			} else {
				@$parent_id = get_post_type_object($post_type)->parent_id;
				$singular_name = get_post_type_object($post_type)->labels->singular_name;
				?>
				<svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
					<path fill="currentColor"
						d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
				</svg>
				<a href="<?= get_permalink($parent_id); ?>" class="parent"><?= $singular_name; ?></a>
				<?php
			}
		if ($page_id != $frontpage) {
			?>
			<svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
				<path fill="currentColor"
					d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
			</svg>
			<p class="child"><?= get_the_title($page_id); ?></p>
			<?php
		} ?>
	</div>
</div>