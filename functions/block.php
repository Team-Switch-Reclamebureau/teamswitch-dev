<?php

// change the path to your blocks folder if needed
$directories = [
    dirname(__FILE__) . '/../partials/block',
    dirname(__FILE__) . '/../partials/content',
    dirname(__FILE__) . '/../partials/layout',
];
$blocks = [];

foreach ($directories as $directory) {
    if (is_dir($directory)) {
        $folderNames = array_diff(scandir($directory), array('..', '.')); // Filter out "." and ".."
        $parentFolder = basename($directory);
        foreach ($folderNames as $folderName) {
            $blocks[] = $parentFolder . '/' . $folderName;
        }
    }
}

function switch_acf_json_load_point( $paths ) {
    // Append the new path and return it.
    global $blocks;
    foreach ($blocks as $block) {
        // $path = get_theme_file_path( 'partials/' . $block );
        // error_log( 'Loading ACF JSON from: ' . $path );
        $paths[] = get_theme_file_path( 'partials/' . $block );
    }
    return $paths;
}
add_filter( 'acf/settings/load_json', 'switch_acf_json_load_point' );


add_action('init', 'register_acf_blocks', 5);

function register_acf_blocks() {

    global $blocks;

    foreach ($blocks as $block) {
        register_block_type( get_theme_file_path( 'partials/' . $block ) );
    }
}

add_filter( 'block_categories_all' , function( $categories ) {

    // Adding a new category.
	$categories[] = array(
		'slug'  => 'switch-layout',
		'title' => 'Layout',
        'icon'  => 'switch'
	);
	$categories[] = array(
		'slug'  => 'switch-content',
		'title' => 'Content'
	);
    $categories[] = array(
		'slug'  => 'switch-block',
		'title' => 'Full Blocks'
	);
	$categories[] = array(
		'slug'  => 'switch-deprecated',
		'title' => 'Deprecated blocks'
	);

	return $categories;
} );

add_action('acf/init', 'my_acf_init');

function my_acf_init() {

    // only allow switch blocks

    add_filter( 'allowed_block_types_all', 'switch_allowed_block_types' );
    function switch_allowed_block_types( $allowed_blocks ) {

        global $blocks;
        $allowed_blocks = array();

        // remove foldername from switch block names
        foreach ($blocks as $key => $block) {
            $parts = explode('/', $block);
            if (count($parts) > 1) {
                $blocks[$key] = $parts[1];
            }
        }
        
        foreach ($blocks as $block) {
            $allowed_blocks[] = 'switch/'.$block;
        }

        return $allowed_blocks;
    }

    // get_field_block('intro_title', $ID, 'switch/intro');
    function get_field_block($field_name, $page_id, $block_name) {
        $page = get_post($page_id);
        $blocks = parse_blocks( $page->post_content );
        if (!$blocks) return false;

        foreach ( $blocks as $block ) {
            // console_log($block);
            if ( $block['blockName'] === $block_name && isset($block['attrs']) && isset($block['attrs']['data']) ) {
                $output =  $block['attrs']['data'][$field_name];
                // console_log($output);
                return $output;
            }
        }
        return false;
    }
}

?>