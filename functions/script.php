<?php

add_action( 'wp_enqueue_scripts', 'teamswitch_adding_scripts', 999 );
function teamswitch_adding_scripts() {
	
	wp_enqueue_script('toast', get_template_directory_uri() . '/js/toast.js', array(), wp_get_theme()->get('Version'));
	wp_enqueue_script('ajax', get_template_directory_uri() . '/js/ajax.js', array('jquery'), wp_get_theme()->get('Version'));
	wp_enqueue_script('nav', get_template_directory_uri() . '/js/nav.js', array(), wp_get_theme()->get('Version'));

	wp_enqueue_script('gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), false , true);
	wp_enqueue_script('scrollTrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array('gsap'), false , true);
	wp_enqueue_script('scrollSmoother', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollSmoother.min.js', array('gsap'), false , true);
	wp_enqueue_script('splittext', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/SplitText.min.js', array('gsap'), false , true);
	wp_enqueue_script('animation', get_template_directory_uri() . '/js/animation.js', array('gsap', 'scrollTrigger', 'splittext', 'scrollSmoother'), wp_get_theme()->get('Version'));
}

// add_action('admin_enqueue_scripts', 'teamswitch_admin_scripts');
function teamswitch_admin_scripts() {
	wp_enqueue_script('admin-script', get_template_directory_uri() . '/js/admin.js', array('jquery', 'jquery-ui-resizable'), wp_get_theme()->get('Version'));
    wp_enqueue_style('admin-styles', get_template_directory_uri() . '/css/admin.css', array(), wp_get_theme()->get('Version'));
}
?>