<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('cards-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

global $post_types;

$paged = max( 1, get_query_var('paged'), get_query_var('page') );

// default query
$args = array(
	'post_type' => $post_types,
	'posts_per_page' => -1,
	'orderby' => 'date',
	'order' => 'DESC',
	'post_status' => 'publish',
	'post__not_in' => array(get_the_ID()),
	'paged' => $paged
);

$card_content = get_field('card_content') ?: 'posts'; // Enum: posts, pages, hand, manual
$filters = get_field('filters');

if ($card_content === 'posts') {
	global $post_types;
	$post_type = get_field('post_type') ?: 'any';
	if ($post_type === 'any') {
		$post_type = array_diff($post_types, ['page']); // exclude pages
	} else {
		@$parent_id = get_post_type_object(strtolower($post_type))->parent_id;
		$parent_name = strtolower(get_post_type_object(strtolower($post_type))->labels->name);
		$parent_url = $parent_id ? get_permalink($parent_id) : false;
		$post_types = [$post_type];
	}

	// build query
	$args['post_type'] = $post_types;
	$args['posts_per_page'] = get_field('amount') ?: 3;
	switch (get_field('order')) {
		case 'date':
			$args['orderby'] = 'date';
			$args['order'] = 'DESC';
			break;
		case 'date_reverse':
			$args['orderby'] = 'date';
			$args['order'] = 'ASC';
			break;
		case 'title':
			$args['orderby'] = 'title';
			$args['order'] = 'ASC';
			break;
		case 'title_reverse':
			$args['orderby'] = 'title';
			$args['order'] = 'DESC';
			break;
		case 'random':
			$args['orderby'] = 'rand';
			break;
		
		default:
			$args['orderby'] = 'date';
			$args['order'] = 'DESC';
			break;
	}
}

if ($card_content === 'pages') {
	$parent_page = get_field('parent_page');

	// build query
	$args['post_type'] = ['page'];
	$args['post_parent'] = $parent_page;
	$args['orderby'] = 'menu_order';
	$args['order'] = 'ASC';
}

if ($card_content === 'hand') {
	global $post_types;
	$handpicked_cards = get_field('handpicked_cards');
	
	// build query
	$args['post_type'] = $post_types;
	$args['post__in'] = $handpicked_cards;
	$args['orderby'] = 'post__in';
}

$className .= ' align' . (get_field('align') ?: 'center');

$results = true;
$product_category_page = false;

?>

<div class="cards <?= $className; ?>" id="<?= $anchor; ?>">

	<?php 
	if ($card_content == 'posts' && $filters) { 
		$filters = (isset(get_post_type_object($post_type)->filters) && get_post_type_object($post_type)->filters) ? get_post_type_object(strtolower($post_type))->filters : [];
		$current_page_url = get_permalink() . '#' . $anchor;

		if ($post_type === 'product') {

			$product_category_page = is_product_category();

			if (is_product_category()) {
				$queried_object = get_queried_object();

				if ($queried_object && isset($queried_object->term_id)) {
					$current_category_id = $queried_object->term_id;

					// Pre-filter query to only show products in this category
					if (!isset($args['tax_query'])) {
						$args['tax_query'] = array();
					}
					$args['tax_query'][] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $current_category_id,
					);
				}
			}

			// Add WooCommerce product attributes as filters
			if (function_exists('wc_get_attribute_taxonomies')) {
				$attribute_taxonomies = wc_get_attribute_taxonomies();

				foreach ($attribute_taxonomies as $attribute) {
					$filter_name = $attribute->attribute_label;
					$filter_field = 'pa_' . $attribute->attribute_name;
					$filter_type = 'select';
					$filter_default = '';
					$filter_unit = '';
					$terms = get_terms(array(
						'taxonomy' => $filter_field,
						'hide_empty' => false,
					));

					if (!empty($terms) && !is_wp_error($terms)) {
						// console_log($terms);
						$filters[] = array(
							'name' => $attribute->attribute_label,
							'field' => $filter_field,
							'type' => 'select',
							'options' => $terms,
							'default' => '',
							'unit' => '',
						);
					}
				}
			}

			// Add product categories filter
			$product_categories = get_terms(array(
				'taxonomy' => 'product_cat',
				'hide_empty' => false,
			));

			if (!empty($product_categories) && !is_wp_error($product_categories)) {
				$filters[] = array(
				'name' => __('Category', 'switch'),
				'field' => 'product_cat',
				'type' => 'select',
				'options' => $product_categories,
				'default' => '',
				'unit' => '',
				);
			}
		}

		if (!$product_category_page) {
				if (empty($filters)) {
				goto cards_overview;
			}
			?>
			<div class="filters form-container bg-light">
				

				<div class="btn-container">
					<button class="collapse btn active" data-icon="chevron"><h4><?= __('Filters', 'switch'); ?></h4></button>
				</div>
				
				<form action="<?= $current_page_url; ?>">
					<?php

					$query_filters = array(
						'relation' => 'AND',
					);

					foreach ($filters as $filter) {
						$filter_name = isset($filter['name']) ? $filter['name'] : '';
						$filter_field = isset($filter['field']) ? $filter['field'] : '';
						$filter_type = isset($filter['type']) ? $filter['type'] : 'text';
						$filter_default = isset($filter['default']) ? $filter['default'] : '';
						$filter_value = isset($_GET[$filter_name]) ? $_GET[$filter_name] : $filter_default;
						$filter_unit = isset($filter['unit']) ? $filter['unit'] : '';
						?>

						<?php if ($filter_type == 'text' || $filter_type == 'number') { ?>
							<div class="input">
								<label for="<?= $filter_name; ?>"><?= $filter_name; ?></label>
								<input class="submitOnChange" type="<?= $filter_type; ?>" name="<?= $filter_name; ?>" id="<?= $filter_name; ?>" value="<?= esc_attr($filter_value); ?>">
								<span class="unit"><?= $filter_unit; ?></span>
							</div>
						<?php } ?>
						<?php if ($filter_type == 'select') { ?>
							<div class="select">
								<label for="<?= $filter_name; ?>"><?= $filter_name; ?></label>
								<div class="ginput_container_select">
									<select class="submitOnChange" name="<?= $filter_name; ?>" id="<?= $filter_name; ?>">
										<option value=""><?= __('Selecteer', 'switch'); ?></option>
										<?php foreach ($filter['options'] as $option) { ?>
											<option value="<?= esc_attr($option->slug); ?>" <?= selected($filter_value, $option->slug); ?>><?= esc_html($option->name); ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						<?php }

						// add filter to query
						if (isset($_GET[$filter_name]) && $_GET[$filter_name] !== '') {
							if ($filter_type === 'number') {
								array_push($query_filters, array(
									'key'     => $filter_field,
									'value'   => $_GET[$filter_name],
									'compare' => '>=',
									'type'    => 'NUMERIC',
								));
							} else {
								// if the filter is a taxonomy, add a tax_query
								if (taxonomy_exists($filter_field)) {
									$tax_query = array(
										'taxonomy' => $filter_field,
										'field'    => 'slug',
										'terms'    => $_GET[$filter_name],
										'operator' => 'IN',
									);
									if (!isset($args['tax_query'])) {
										$args['tax_query'] = array();
									}
									$args['tax_query'][] = $tax_query;
								}else{
									array_push($query_filters, array(
										'key'     => $filter_field,
										'value'   => $_GET[$filter_name],
										'compare' => 'LIKE',
									));
								}
							}
						}
					}

					if (count($query_filters) > 1) {
						$args['meta_query'] = $query_filters;
					}

					?>
					<div class="btn-container end">
						<a class="btn btn--minimal btn--no-icon" href="<?= $current_page_url; ?>"><?= __('Reset filters', 'switch'); ?></a>
						<button class="btn btn--primary" data-icon="arrow" type="submit"><?= __('Naar zoekresultaten', 'switch'); ?></button>
					</div>
				</form>
				<script>
					const collapseButton = document.querySelector('.filters .collapse');
					const filtersContainer = document.querySelector('.filters');

					collapseButton.addEventListener('click', () => {
						collapseButton.classList.toggle('active');
						filtersContainer.classList.toggle('collapsed');
					});

					// check if the window is small enough to collapse the filters
					// console.log(filtersContainer.offsetWidth);
					if (filtersContainer.offsetWidth < 784) {
						collapseButton.classList.remove('active');
						filtersContainer.classList.add('collapsed');
					}
				</script>


			</div>
			<?php cards_overview: ?>
			<?php 
		}

		// orderby select field
		$orderby_options = array(
			'price' => __('Price (low to high)', 'switch'),
			'price_reverse' => __('Price (high to low)', 'switch'),
			'date' => __('Date', 'switch'),
			'date_reverse' => __('Date (oldest first)', 'switch'),
			'title' => __('Title (A-Z)', 'switch'),
			'title_reverse' => __('Title (Z-A)', 'switch'),
			'random' => __('Random', 'switch'),
		);

		// If not product, remove price options
		if ($post_type !== 'product') {
			unset($orderby_options['price'], $orderby_options['price_reverse']);
		}
		
		
		?>

		<form class="order_by" action="<?= esc_url($current_page_url); ?>" method="get" onchange="this.submit();">
			<div class="select">
				<label for="orderby"><?= __('Order by', 'switch'); ?></label>
				<div class="ginput_container_select">
					<select class="submitOnChange" name="orderby" id="orderby">
						<option value=""><?= __('Selecteer', 'switch'); ?></option>
						<?php foreach ($orderby_options as $value => $label) { ?>
							<option value="<?= esc_attr($value); ?>" <?= (!empty($_GET['orderby']) && $value === $_GET['orderby']) ? 'selected' : ''; ?>><?= esc_html($label); ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
		</form>

		<?php
		// orderby cards
		if (isset($_GET['orderby']) && $_GET['orderby'] !== '') {
			switch ($_GET['orderby']) {
				case 'date':
					$args['orderby'] = 'date';
					$args['order'] = 'DESC';
					break;
				case 'date_reverse':
					$args['orderby'] = 'date';
					$args['order'] = 'ASC';
					break;
				case 'title':
					$args['orderby'] = 'title';
					$args['order'] = 'ASC';
					break;
				case 'title_reverse':
					$args['orderby'] = 'title';
					$args['order'] = 'DESC';
					break;
				case 'random':
					$args['orderby'] = 'rand';
					break;
				case 'price':
					$args['meta_key'] = '_price';
					$args['orderby'] = 'meta_value_num';
					$args['order'] = 'ASC';
					break;
				case 'price_reverse':
					$args['meta_key'] = '_price';
					$args['orderby'] = 'meta_value_num';
					$args['order'] = 'DESC';
					break;
				default:
					$args['orderby'] = 'date';
					$args['order'] = 'DESC';

			}
		}
	} ?>

	<ul class="card-container">

		<?php if ($card_content === 'posts' || $card_content === 'pages' || $card_content === 'hand') {
			$query = new WP_Query($args);

			?>

			<?php if ($card_content == 'posts' && $filters && $query->found_posts) { ?>
				<div class="text-container" style="grid-column: 1 / -1;">
					<p><strong><?= $query->found_posts; ?></strong> <?= $parent_name; ?> <?= __('gevonden', 'switch'); ?>.</p>
				</div>
			<?php } ?>

			<?php

			while($query->have_posts()) : $query->the_post();
				get_template_part('partials/components/card', 'card', [
					'id' => get_the_ID()
				]);
			endwhile;

			wp_reset_postdata();
			if (!$query->have_posts()) { 
				$results = false;
				?>
				<div class="text-container">
					<?= __('Geen resultaten gevonden.', 'switch'); ?>
				</div>
			<?php } ?>
		<?php } ?>

		<?php if ($card_content === 'manual') { ?>
			<?php if ( have_rows('manual_cards') ) : ?>
				<?php while( have_rows('manual_cards') ) : the_row(); 
					$title = get_sub_field('title');
					$excerpt = get_sub_field('excerpt');
					$image = get_sub_field('image');
					if ($image) {
						$image_url = $image['sizes']['640-4-3'];
					} else {
						$image_url = false;
					}
					$button = get_sub_field('button');
					
					get_template_part('partials/components/card', 'card', [
						'id' => get_the_ID(),
						'title' => $title,
						'excerpt' => $excerpt,
						'image' => $image_url,
						'button' => $button,
						'type' => 'manual'
					]);
					
					endwhile; ?>
			<?php endif; ?>
		<?php } ?>
	</ul>

	<!-- More button (only show on posts when amount is 3 and only one post type is selected) -->
	<?php if ($results && $card_content === 'posts' && sizeof($post_types) === 1 && get_field('amount') == '3' && $parent_url) { ?>
		<div class="btn-container end">
			<a class="btn btn--secondary" href="<?= $parent_url; ?>"><?= __('Meer', 'switch'); ?> <?= strtolower($parent_name); ?></a>
		</div>
	<?php } ?>

	<!-- Pagination (only show on posts when amount is 12) -->
	<?php if ($card_content === 'posts' && get_field('amount') == '12' && $query->max_num_pages > 1) { ?>
		<div class="pagination-container">
			<?= paginate_links( array(
				'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
				'total'        => $query->max_num_pages,
				'current'      => $paged,
				'format'       => ( get_option('permalink_structure') ? 'page/%#%/' : '&paged=%#%' ),
				'show_all'     => false,
				'type'         => 'plain',
				'end_size'     => 2,
				'mid_size'     => 1,
				'prev_next'    => true,
				'prev_text'    => sprintf( '<button class="btn btn--secondary btn--reverse" data-icon="back">%1$s</button>', __( 'Vorige', 'switch' ) ),
				'next_text'    => sprintf( '<button class="btn btn--secondary" data-icon="arrow">%1$s</button>', __( 'Volgende', 'switch' ) ),
				'add_args'     => false,
				'add_fragment' => '',
			) ); ?>
		</div>
	<?php } ?>
</div>