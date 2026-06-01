<?php

add_action('wp_enqueue_scripts', 'teamswitch_adding_styles', 999 );	
function teamswitch_adding_styles() {
	// wp_enqueue_style('font-primary', 'https://use.typekit.net/uer0wfx.css');
	wp_enqueue_style('font-secondary', 'https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap');
	wp_enqueue_style('font-tertiary', 'https://fonts.googleapis.com/css2?family=Vujahday+Script&display=swap');
	wp_enqueue_style('dashicons');

	// Enqueue parent and child theme styles
	if (is_child_theme()) {
        wp_enqueue_style('style', get_template_directory_uri() . '/css/style.min.css', array(), wp_get_theme()->parent()->get('Version') );
        wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/css/style.min.css' , array('style'), wp_get_theme()->get('Version') );
    } else {
        wp_enqueue_style('style', get_template_directory_uri() . '/css/style.min.css', array(), wp_get_theme()->get('Version') );
    }
}

?>