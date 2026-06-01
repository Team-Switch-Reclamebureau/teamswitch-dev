<?php

	add_action( 'after_setup_theme', 'teamswitch_image_sizes' );
	function teamswitch_image_sizes() {

		// thumbnail  	150x150
		// medium     	300x300
		// medium_large 768x0
		// large      	1024x1024
		// full       	original size

		add_image_size( '640-16-9', 640, 360, true );
		add_image_size( '640-4-3', 640, 480, true );
		add_image_size( '640-1-1', 640, 640, true );
		add_image_size( '640-0-0', 640 );
		
		add_image_size( '960-16-9', 960, 540, true );
		add_image_size( '960-4-3', 960, 720, true );
		add_image_size( '960-1-1', 960, 960, true );
		add_image_size( '960-0-0', 960 );
		
		add_image_size( '1920-16-9', 1920, 1080, true );
		add_image_size( '1920-0-0', 1920 );
	}

	function srcset($image, $max_size = '640', $ratio = '0-0') {
		$srcset = [];
		$sizes = ['640', '960', '1920'];

		foreach ($sizes as $size) {
			if ($size > $max_size) break;
			if (isset($image['sizes'][$size . '-' . $ratio]) && $image['sizes'][$size . '-' . $ratio]) {
				$adjusted_width = $size * 2; // Multiply by 2 to compensate for high DPI displays
				$srcset[] = "{$image['sizes'][$size . '-' . $ratio]} {$adjusted_width}w";
			}
		}

		return implode(', ', $srcset);
	}

?>