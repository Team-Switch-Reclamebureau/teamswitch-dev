<?php

global $post_types;

// create custom post type

add_action( 'init', 'teamswitch_custom_post_types' );
function teamswitch_custom_post_types() {
	function create_post_type($name, $args) {

		// Grab this array and customize it to your needs when creating a new post type, none of these are required, default values are set
		// create_post_type(
		// 	'Vacatures', 
		// 	[
		// 		'parent_id' => 1,
		// 		'public' => true,
		// 		'rewrite' => ['slug' => ''],
		// 		'template' => [],
		// 		'translations' => [],
		// 	]
		// );

		$default_translations = [
			'nl' => [
				'name' => $name,
				'singular_name' => $name,
			],
			'en' => [
				'name' => $name,
				'singular_name' => $name,
			]
		];
		if (isset($args['translations'])) {
			$default_translations = array_merge($default_translations, $args['translations']);
		}

		// Set rewrite defaults so CPT URLs avoid the front prefix and native pagination.
		$rewrite_args = [
			'slug'       => strtolower($name),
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

		$default_args = [
			'labels'                => [
				'name'                => 'posts',
				'singular_name'       => 'post',
				'menu_name'           => $args['labels']['name'],
				'add_new'             => 'New '.$args['labels']['singular_name'],
				'add_new_item'        => 'New '.$args['labels']['singular_name'],
				'new_item'            => 'New '.$args['labels']['singular_name'],
				'edit'                => 'Edit '.$args['labels']['singular_name'],
				'edit_item'           => 'Edit '.$args['labels']['singular_name'],
				'view'                => 'View '.$args['labels']['singular_name'],
				'view_item'           => 'View '.$args['labels']['singular_name'],
				'search_items'        => 'Search '.$args['labels']['name'],
				'not_found'           => 'Not found '.$args['labels']['name'],
				'not_found_in_trash'  => 'Not found in trash',
			],
			'public'                => true,
			'capability_type'       => 'post',
			'menu_position'         => 10,
			'taxonomies'			=> ['category'],
			'supports'           	=> ['title', 'editor', 'revisions', 'thumbnail', 'page-attributes', 'excerpt'],
			'show_in_rest' 			=> true,
			'rewrite'               => $rewrite_args,
			'template'				=> [],
			'parent_id'				=> 0,
			'translations'          => 0,
			'show_ui'          		=> true,
			'date_relevant'			=> false,
			'author_relevant'		=> false,
		];
		$args = array_merge($default_args, $args);
		$default_args['rewrite'] = $rewrite_args;
		register_post_type( $name, $args);

		// When a page shares the slug, map /slug/page/{n} back to that page and keep the paged var.
		if ( $rewrite_args && is_array( $rewrite_args ) && isset( $rewrite_args['slug'] ) ) {
			$rewrite_slug = trim( $rewrite_args['slug'], '/' );
			if ( ! empty( $rewrite_slug ) ) {
				$page = get_page_by_path( $rewrite_slug );
				if ( $page ) {
					add_rewrite_rule( $rewrite_slug . '/page/([0-9]+)/?$', 'index.php?pagename=' . $rewrite_slug . '&paged=$matches[1]', 'top' );
				}
			}
		}

		// if the post type is public, add it to the array of post types
		if ($default_args['public']) {
			global $post_types;
			$post_types[] = $name;
		}
	}
	
	function teamswitch_default_page_blocks( $content, $post ) {
		// Only modify the content for new pages
		if ( $post->post_type == 'page' && $post->post_status == 'auto-draft' ) {
			$content = '
				<!-- wp:switch/section {"name":"switch/section","mode":"preview"} /-->
			';
		}
		return $content;
	}
	add_filter( 'default_content', 'teamswitch_default_page_blocks', 10, 2 );	

	create_post_type(
		'News', 
		[
			// 'parent_id' => 246, // TODO: set parent ID to the correct page
			'date_relevant' => true,
			'author_relevant' => false,
			'rewrite' => ['slug' => 'nieuws'],
			'template' => [
				['switch/section'],
				['switch/related']
			],
			'labels' => [
				'name' => __('Nieuws', 'switch'),
				'singular_name' => __('Nieuws', 'switch'),
			],
		]
	);

	create_post_type(
		'Projects', 
		[
			// 'parent_id' => 646, // TODO: set parent ID to the correct page
			'date_relevant' => true,
			'author_relevant' => false,
			'rewrite' => ['slug' => 'projecten'],
			'template' => [
				['switch/section'],
				['switch/related']
			],
			'labels' => [
				'name' => __('Projecten', 'switch'),
				'singular_name' => __('Project', 'switch'),
			],
		]
	);
	
	create_post_type(
		'Vacancies',
		[
			// 'parent_id' => 338, // TODO: set parent ID to the correct page
			'date_relevant' => true,
			'author_relevant' => false,
			'rewrite' => ['slug' => 'vacatures'],
			'template' => [
				['switch/section'],
				['switch/related']
			],
			'labels' => [
				'name' => __('Vacatures', 'switch'),
				'singular_name' => __('Vacature', 'switch'),
			],
			'filters' => [
				[
					'name' => __('Uren per week', 'switch'),
					'field' => 'filter_uren_per_week',
					'type' => 'number',
					'unit' => 'Uur',
					'default' => 32,
				]
			]
		]
	);

	create_post_type(
		'Review', 
		[
			// 'parent_id' => 843, // TODO: set parent ID to the correct page
			'public' => false,
			'rewrite' => ['slug' => 'review'],
			'template' => [
				['switch/hero'],
				['switch/section'],
				['switch/related']
			],
			'labels' => [
				'name' => __('Reviews', 'switch'),
				'singular_name' => __('Review', 'switch'),
			],
		]
	);

}

// remove default post type
add_action( 'admin_menu', 'teamswitch_remove_post_type' );
function teamswitch_remove_post_type(){
	remove_menu_page( 'edit.php' );
}
add_action( 'admin_bar_menu', 'teamswitch_remove_post_from_admin_bar', 999 );
function teamswitch_remove_post_from_admin_bar( $wp_admin_bar ) {
	$wp_admin_bar->remove_node( 'new-post' );
}

// add excerpt to pages
add_action( 'init', 'teamswitch_add_excerpts_to_pages' );
function teamswitch_add_excerpts_to_pages() {
	add_post_type_support( 'page', 'excerpt' );
}