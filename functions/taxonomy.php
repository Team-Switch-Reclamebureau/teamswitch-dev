<?php 

// create custom taxonomy

add_action( 'init', 'teamswitch_custom_taxonomies', 0 );
function teamswitch_custom_taxonomies() {

	function create_taxonomy($name, $post_type, $args) { //$slug, $en, $nl, $type, $hidden = false, $vac = false, $blog = false) {

		// Grab this array and customize it to your needs when creating a new post type, none of these are required, default values are set
		// create_taxonomy(
		// 	'TaxonomyName',
		// 	'News',
		// 	[
		// 		'public' => false,
		// 		'publicly_queryable' => false,
		// 		'show_ui' => true,
		// 		'show_in_menu' => true,
		// 		'show_in_nav_menus' => true,
		// 		'show_admin_column' => true,
		// 		'query_var' => true,
		// 		'hierarchical' => true,
		// 	]
		// );

		$default_args = [
			'label' => $name,
			'public' => false,
			'publicly_queryable' => false,
			'show_ui' => true,
			'show_in_menu' => true,
			'show_in_nav_menus' => true,
			'show_admin_column' => true,
			'query_var' => true,
			'rewrite' => ['slug' => ''],
			'hierarchical' => true,
		];

		// Set rewrite defaults so CPT URLs avoid the front prefix and native pagination.
		$rewrite_args = [
			'slug'       => sanitize_key($name),
			'with_front' => false,
			'pages'      => false,
		];

		if (array_key_exists('rewrite', $args)) {
			if ($args['rewrite'] === false) {
				$rewrite_args = false;
			} else {
				$rewrite_args = array_merge($rewrite_args, $args['rewrite']);
			}
			unset($args['rewrite']);
		}

		$args = array_merge($default_args, $args);
		$default_args['rewrite'] = $rewrite_args;
		register_taxonomy( sanitize_key($name), strtolower($post_type), $args);
	}
}

function get_vacancy_terms($id, $taxonomy) {
	$terms = get_the_terms($id, $taxonomy);
	if (!$terms) {
		return false;
	}
	$terms = array_map(function($term) {
		return $term->name;
	}, $terms);
	$terms = implode(', ', $terms);
	return $terms;
}

function get_vacancy_terms_array($id, $taxonomy) {
	$terms = get_the_terms($id, $taxonomy);
	if (!$terms) {
		return false;
	}
	$terms = array_map(function($term) {
		// return term id
		return $term->term_id;
	}, $terms);
	return $terms;
}

?>