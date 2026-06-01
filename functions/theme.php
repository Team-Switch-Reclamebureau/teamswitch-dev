<?php 

// theme support
add_action( 'after_setup_theme', 'teamswitch_theme_setup');
function teamswitch_theme_setup() {
	add_theme_support( 'post-thumbnails' ); // enable featured images for default post type
	add_theme_support( 'title-tag' ); // dynamic title tag in head, probably needed with yoast seo
	add_theme_support( 'menus' );
	add_theme_support( 'editor-styles' );

	// add_theme_support( 'align-wide' );
	add_theme_support( 'appearance-tools' );
	// add_theme_support( 'custom-spacing' );

	add_editor_style( 'css/style.css' );
}

// theme login logo
add_action('login_head', 'teamswitch_loginlogo');
function teamswitch_loginlogo() {
	echo '<style type="text/css"> h1 a { margin: 0px !important; background-size: 100% !important; width: 280px !important; height: 120px !important; position: relative !important; left: 50% !important; margin-left: -140px !important; margin-bottom: 40px !important; background-image: url('.get_bloginfo('template_directory').'/img/teamswitch-logo.png) !important; } </style>';
}

// theme login page logo url
add_filter('login_headerurl', 'teamswitch_loginlogo_url');
function teamswitch_loginlogo_url() {
	return get_bloginfo('url');
}

// theme admin footer message
add_filter('admin_footer_text', 'switch_change_footer_admin');
function switch_change_footer_admin () {
	echo 'Created by <a href="http://www.teamswitch.nl" target="_blank">Team Switch</a> - running on PHP version ' . phpversion() . '</p>';
}

// create menu locations for the theme
add_action( 'init', 'teamswitch_register_menus' );
function teamswitch_register_menus() {
	register_nav_menus(
		array(
			'desktop-menu' => __( 'Desktop Menu' ),
			'mobile-menu' => __( 'Mobile Menu' ),
			'footer-menu' => __( 'Footer Menu' ),
			'legal-menu' => __( 'Legal Menu' )
		)
	);
}

// Fix for ACF icon picker field
function teamswitch_icon_picker_fix( $field ) {
	if ( is_string( $field['value'] ) ) {
		$maybe = maybe_unserialize( $field['value'] );
		if ( is_array( $maybe ) ) {
			$field['value'] = $maybe;
		} else {
			$field['value'] = array(
				'type'  => null,
				'value' => null,
			);
		}
	}
	return $field;
}
add_filter('acf/prepare_field/type=icon_picker', 'teamswitch_icon_picker_fix', 5);

function teamswitch_nav_description( $item_output, $item, $depth, $args ) {
	// check for the menu location
	if (isset($args->theme_location) && ($args->theme_location == 'desktop-menu' || $args->theme_location == 'mobile-menu')) {
		// icon
		if (get_field('icon', $item) && is_string(get_field('icon', $item))) {
			$icon = get_field('icon', $item);
			// echo $icon;

			// dashicon
			if (strpos($icon, 'dashicons-') === 0) {
				$icon_contents = '<span class="dashicons ' . $icon . '"></span>';
			} elseif (strpos($icon, 'http') === 0 && strpos($icon, '.svg') !== false) {
				$svg = @file_get_contents($icon);
				$icon_contents = $svg;
			} elseif (strpos($icon, 'http') === 0) {
				$icon_contents = '<img src="'.$icon.'" alt="'.$item->title.'" />';
			} else {
				$icon_contents = null;
			}
			$icon = '<div class="menu-item-icon">'.$icon_contents.'</div>';
		} else {
			$icon = '<div class="menu-item-icon"></div>';
		};

		// description
		if ($item->description) {
			$description = '<span class="menu-item-description">' . $item->description . '</span>';
		} else {
			// $description = '<span class="menu-item-description"></span>';
			$description = '';
		}

		if ($item_output != null) {
			$item_output = str_replace( $args->link_after . '</a>', $icon . $description . $args->link_after . '</a>', $item_output );
		}
		
		$item_output = str_replace( '<a', '<a data-title="' . $item->title . '"', $item_output );
	
		// add a button next to the a tag, to open or close the sub-menu
		$item_output .= '<button class="btn btn--minimal btn--no-text btn--menu-toggle" data-icon="chevron" aria-label="Toggle submenu"></button>';
		if (isset($args->button) && $args->button) {
		}
	}

 
	return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'teamswitch_nav_description', 10, 4 );

// show team switch news in dashboard
function teamswitch_dashboard_news() {
	wp_add_dashboard_widget('teamswitch_dashboard_news', 'Team Switch nieuws', 'teamswitch_dashboard_news_content');
}
function teamswitch_dashboard_news_content() {
	$maxitems = 0;
	$rss_items = null;
	$rss = fetch_feed('https://teamswitch.nl/feed/?post_type=blog');
	
	if (!is_wp_error($rss)) {
		$maxitems = $rss->get_item_quantity(10);
		$rss_items = $rss->get_items(0, $maxitems);
	}
	if ($maxitems == 0) {
		echo '<p>Geen nieuws gevonden.</p>';
	} else {
		echo '<ul>';
		foreach ($rss_items as $item) {
			$title = $item->get_title();
			$link = $item->get_permalink();
			$date = $item->get_date('j F Y');
			echo '<li style="margin-bottom: 1rem" ><a style="font-size: 16px" href="'.$link.'" target="_blank">'.$title.'</a><br/><span class="rss-date">'.$date.'</span></li>';
		}
		echo '</ul>';
	}

}
add_action('wp_dashboard_setup', 'teamswitch_dashboard_news');

// disable all dashboard widgets by default, except for team switch news
function teamswitch_disable_default_dashboard_widgets() {
	global $wp_meta_boxes;
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']); // right now
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity']); // activity
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']); // comments
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']); // incoming links
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']); // plugins
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']); // quick press
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts']); // recent drafts
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']); // wordpress blog
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']); // other wordpress news
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_welcome_panel']); // welcome panel
	// duplicator
	unset($wp_meta_boxes['dashboard']['normal']['core']['duplicator_dashboard_widget']); // duplicator
	// gravity forms
	unset($wp_meta_boxes['dashboard']['normal']['core']['rg_forms_dashboard']); // gravity forms
	// yoast seo
	unset($wp_meta_boxes['dashboard']['normal']['core']['yoast_db_widget']); // yoast seo
	// wpml
	unset($wp_meta_boxes['dashboard']['normal']['core']['icl_dashboard_widget']); // wpml
}
add_action('wp_dashboard_setup', 'teamswitch_disable_default_dashboard_widgets', 999);

// disable comments menu in admin
add_action( 'admin_menu', 'teamswitch_remove_comments_menu' );
function teamswitch_remove_comments_menu() {
	remove_menu_page( 'edit-comments.php' );
}


// Support for hash links in menu, without adding current-menu-item class
add_filter( 'nav_menu_css_class', 'teamswitch_remove_current_class_for_hash_links', 10, 2 );
function teamswitch_remove_current_class_for_hash_links( $classes, $item ) {
	if ( strpos( $item->url, '#' ) !== false ) {
		$classes = array_diff( $classes, array(
			'current-menu-item',
			'current_page_item',
			'current-menu-parent',
			'current-menu-ancestor',
			'current_page_parent',
			'current_page_ancestor',
		) );
	}
	return $classes;
}

?>