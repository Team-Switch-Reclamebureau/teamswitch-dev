<?php 

add_action('acf/init', 'teamswitch_acf_init');
function teamswitch_acf_init() {

	function switch_acf_json_save_paths( $paths, $post ) {
		$title = $post['title'];
		if (strpos($title, ':') !== false) {
			$category = substr($title, 0, strpos($title, ':'));
			$title = substr($title, strpos($title, ':') + 1);
		}
		$category = sanitize_title($category);
		$title = sanitize_title($title);
		if ($category !== 'block' && $category !== 'layout' && $category !== 'content') {
			return array( get_stylesheet_directory() . '/acf-json' );
		}
		$paths = array( get_stylesheet_directory() . '/partials/' . $category . '/' . $title );

		return $paths;
	}
	add_filter( 'acf/json/save_paths', 'switch_acf_json_save_paths', 10, 2 );

	function switch_acf_json_filename( $filename, $post, $load_path ) {
		$title = $post['title'];
		if (strpos($title, ':') !== false) {
			$title = substr($title, strpos($title, ':') + 1);
		}
		$filename = str_replace(
			array(
				' ',
				'_',
			),
			array(
				'-',
				'-'
			),
			$title
		);

		$filename = strtolower( $filename ) . '_fields.json';

		return $filename;
	}
	add_filter( 'acf/json/save_file_name', 'switch_acf_json_filename', 10, 3 );


	// basic wysiwyg - https://www.tiny.cloud/docs-3x/reference/buttons/

	add_filter("mce_buttons", "base_extended_editor_mce_buttons", 0);
	function base_extended_editor_mce_buttons($buttons) {
		return array('formatselect', 'bold', 'italic', 'strikethrough', 'bullist', 'link', 'unlink', 'blockquote');
	}

	add_filter('tiny_mce_before_init', 'base_custom_mce_format');
	function base_custom_mce_format($init) {
		$init['block_formats'] = '<H1> Page Title=h1;<h2> Title=h2;<h3> Subtitle=h3;<p> Paragraph=p;';
		return $init;
	}
	
	// google maps

	global $google_maps_key;
	acf_update_setting('google_api_key', $google_maps_key);

	// options page

	if( function_exists('acf_add_options_page') ) {				
		acf_add_options_page(array(
			'page_title' 	=> 'Options',
			'menu_title'	=> 'Options',
			'menu_slug' 	=> 'theme-general-settings',
			'capability'	=> 'edit_posts',
			'redirect'		=> false
		));
	}

	// use options globally from default language	

	// add_filter( 'acf/validate_post_id', function( $post_id, $original_post_id ){
	// 	if( strpos($post_id, 'options_') === 0 ){ // postfix detection
	// 		$post_id = 'options';
	// 	}
	// 	return $post_id; // filter must return
	// }, 10, 2 );

	// return acf data in rest api

	add_filter( 'acf/settings/rest_api_format', function () {
		return 'standard';
	});


    // populate select fields

		// populate dropdown with all color options

		function acf_load_color_field_choices( $field ) {     
			// reset choices
			$field['choices'] = array(
				'bg-transparent' => 'Transparent',
				'bg-white' => 'White',
				'bg-light' => 'Light',
				'bg-primary' => 'Primary',
				'bg-dark' => 'Dark',
				'bg-black' => 'Black',
				'bg-secondary' => 'Secondary',
			);
			
			
			return $field;
		}
		add_filter('acf/load_field/name=background_color', 'acf_load_color_field_choices');
		
		// populate dropdown with all aspect ration options

		function acf_load_aspect_ration_field_choices( $field ) {     
			// reset choices
			$field['choices'] = array(
				'16-9' => '16 / 9',
				'4-3' => '4 / 3',
				'1-1' => '1 / 1',
				'9-16' => '9 / 16',
				'0-0' => 'Full image',
			);
			
			
			return $field;
		}
		add_filter('acf/load_field/name=aspect_ratio', 'acf_load_aspect_ration_field_choices');

        // populate dropdown with all custom post types
		function acf_load_post_field_choices( $field ) {
                
			// reset choices
			$field['choices'] = array(
				'any' => 'All',
			);
			global $post_types;
			
			foreach ( $post_types as $post_type ) {
				$field['choices'][ $post_type ] = ucfirst($post_type);
			}
			return $field;
		}
		add_filter('acf/load_field/name=post_type', 'acf_load_post_field_choices');
		// add_filter('acf/load_field/name=cards_post_type', 'acf_load_post_field_choices');

		// populate dropdown with custom posts
		function acf_load_employee_choices( $field ) {

			// reset choices
			$field['choices'] = array();
			// $field['choices'][ 0 ] = 'Default';

			$args = array(
				'post_type' => 'employee',
				'post_status' => 'publish',
				'posts_per_page' => -1,
				'orderby' => 'title',
				'order' => 'ASC'
			);

			$post_query = new WP_Query($args);

			while ( $post_query->have_posts() ) {
				$post_query->the_post();
				$id = get_the_ID('id');
				$title = esc_html__( get_the_title($id) );
				$field['choices'][ $id ] = $title;
			} 
			return $field;
		}
		add_filter('acf/load_field/name=employee', 'acf_load_employee_choices');

		// populate dropdown with all created forms
		function acf_load_form_field_choices( $field ) {

			// check if gravity forms is installed
			if ( ! class_exists( 'GFAPI' ) ) {
				return $field;
			}
		
			// reset choices
			$field['choices'] = array();

			// add none option
			$field['choices'][ 0 ] = 'No form';

			// get all gravity forms
			$forms = GFAPI::get_forms();
		
			$blacklist = array();
			foreach ($forms as $key => $form) {
				if ( ! in_array( $form['id'], $blacklist ) ) {
					$field['choices'][ $form['id'] ] = $form['title'];
				}
			}
			return $field;
		}
		add_filter('acf/load_field/name=form_id', 'acf_load_form_field_choices');
		add_filter('acf/load_field/name=popup_form', 'acf_load_form_field_choices');

		// populate dropdown with all available menus
		function acf_load_menu_field_choices( $field ) {

			// reset choices
			$field['choices'] = array();

			// get all menus
			$menus = wp_get_nav_menus();
		
			foreach ( $menus as $menu ) {
				$field['choices'][ $menu->slug ] = $menu->name;
			}
			return $field;
		}
		add_filter('acf/load_field/name=menu', 'acf_load_menu_field_choices');

		// populate dropdown with all available roles
		function acf_load_user_role_field_choices( $field ) {

			// reset choices
			$field['choices'] = array();
			
			if(!is_admin()) return $field; // if not in admin area, return default field
			$roles = get_editable_roles();

			foreach ($roles as $key => $role) {
				$field['choices'][ strtolower($role['name']) ] = $role['name'];
			}
			return $field;
		}
		add_filter('acf/load_field/name=user_roles', 'acf_load_user_role_field_choices');
		
		// populate dropdown with customers
		function acf_load_client_choices( $field ) {
			// reset choices
			$field['choices'] = array();

			// if has rows
			$args = array(
				'post_type' => 'Client',
				'post_status' => 'publish',
				'posts_per_page' => -1,
				'orderby' => 'title',
				'order' => 'ASC'
			);

			$post_query = new WP_Query($args);

			while ( $post_query->have_posts() ) {
				$post_query->the_post();
				$id = get_the_ID('id');
				$title = get_the_title();
				$field['choices'][ $id ] = $title;
			} 
			return $field;
		}
		// add_filter('acf/load_field/name=project_client', 'acf_load_client_choices');

		// populate dropdown with team members
		function acf_load_team_choices( $field ) {
			// reset choices
			$field['choices'] = array();
			$field['choices'][ 0 ] = 'No member';

			// if has rows
			$args = array(
				'post_type' => 'Team',
				'post_status' => 'publish',
				'posts_per_page' => -1,
				'orderby' => 'title',
				'order' => 'ASC'
			);

			$post_query = new WP_Query($args);

			while ( $post_query->have_posts() ) {
				$post_query->the_post();
				$id = get_the_ID('id');
				$title = get_the_title();
				$field['choices'][ $id ] = $title;
			} 
			return $field;
		}
		// add_filter('acf/load_field/name=author', 'acf_load_team_choices');
		// add_filter('acf/load_field/name=form_contact', 'acf_load_team_choices');

		// populate dropdown with products
		function acf_load_product_choices( $field ) {
			// reset choices
			$field['choices'] = array();
			if ($field['name'] === 'cards_post_type_product') {
				$field['choices'][0] = 'Show all available products';
			}

			// if has rows
			$args = array(
				'post_type' => 'Product',
				'post_status' => 'publish',
				'posts_per_page' => -1,
				'orderby' => 'title',
				'order' => 'ASC'
			);

			$post_query = new WP_Query($args);

			while ( $post_query->have_posts() ) {
				$post_query->the_post();
				$id = get_the_ID('id');
				$title = get_the_title();
				$field['choices'][ $id ] = $title;
			}
			wp_reset_postdata();
			return $field;

		}
		// add_filter('acf/load_field/name=project_product', 'acf_load_product_choices');
		// add_filter('acf/load_field/name=cards_post_type_product', 'acf_load_product_choices');

}

?>