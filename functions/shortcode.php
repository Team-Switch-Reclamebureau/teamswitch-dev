<?php 

add_shortcode('param', 'shortcode_url_parameter');
function shortcode_url_parameter($atts){
	$atts = shortcode_atts( array(
		'key' => false,
	), $atts );
	return isset($_GET[$atts['key']]) ? $_GET[$atts['key']] : false;
}

?>