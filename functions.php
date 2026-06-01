<?php

$post_types = ['page']; // the rest of the post types are added dynamically in functions/post.php
$google_maps_key = 'AIzaSyBVuQLAYnl2ISYV-gZ-jmdA4pNZnZ7DZfs';

include_once 'functions/reset.php';
include_once 'functions/script.php'; 
include_once 'functions/search.php';
include_once 'functions/style.php';

include_once 'functions/users.php';
include_once 'functions/acf.php';
include_once 'functions/rest.php';
include_once 'functions/block.php';
include_once 'functions/cron.php';
include_once 'functions/debug.php'; // console log / console_warn / write_log
// include_once 'functions/facebook.php';
include_once 'functions/form.php';
include_once 'functions/image.php';
include_once 'functions/post.php';
include_once 'functions/security.php';
include_once 'functions/shortcode.php';
include_once 'functions/taxonomy.php';
include_once 'functions/theme.php'; // theme support / login logo / admin footer message
include_once 'functions/seo.php';
include_once 'functions/multilanguage.php';

// redirect to page after login
if ( (isset($_GET['action']) && $_GET['action'] != 'logout') || (isset($_POST['login_location']) && !empty($_POST['login_location'])) ) {
	add_filter('login_redirect', 'my_login_redirect', 10, 3);
	function my_login_redirect() {
		$location = $_SERVER['HTTP_REFERER'];
		wp_safe_redirect($location);
		exit();
	}
}

// smart shuffle
function smartShuffle($array, $probability = 0.25) {
	$count = count($array);
	for ($i = $count - 1; $i > 0; $i--) {
		if (mt_rand() / mt_getrandmax() < $probability) {
			$j = mt_rand(0, $i);
			$temp = $array[$i];
			$array[$i] = $array[$j];
			$array[$j] = $temp;
		}
	}
	return $array;
}