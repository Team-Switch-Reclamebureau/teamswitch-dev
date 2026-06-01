<?php

$logo = get_field('option_logo_header', 'option');
$url = get_option('home');

$user = wp_get_current_user();
$user_logged_in = is_user_logged_in();
$user_login_url = wp_login_url();
$user_avatar = $user ? get_avatar_url($user->ID) : '';
$user_name = $user_logged_in ? $user->first_name . ' ' . $user->last_name : 'Login';
$user_admin = $user ?  current_user_can('administrator') : false;
$wordpress_dashboard_url = site_url() . '/wp-admin/';
$edit_post_link = get_edit_post_link();
$search_enabled = get_field('option_toggle_search', 'option');

?>

<header class="header bg-white">
    <div class="wrapper">
		<a tabindex="-1" href="<?= $url; ?>" class="header__logo" aria-label="Logo" style="view-transition-name: logo-<?= get_the_ID(); ?>;">
			<?php if ($logo) { ?>
				<img src="<?= $logo['url']; ?>" alt="">
			<?php } else { ?>
				<span class="site-title"><?= get_bloginfo('name'); ?></span>
				<span class="site-tagline"><?= get_bloginfo('description'); ?></span>
			<?php } ?>
		</a>
		
		<nav id="goto-header" class="header__menu" aria-label="navigatie">
			<?php
			wp_nav_menu(array(
				'theme_location' => 'desktop-menu',
				'container' => '',
				'container_class' => '',
				'menu_id' => 'navigation',
				'menu_class' => '',
			));
			?>
		</nav>

		<div class="header__buttons">
			<div class="btn-container tight">
				<?php get_template_part('partials/components/header-buttons'); ?>
			</div>
		</div>
		
		<div class="header__hamburger">
			<div class="btn-container">
				<button id="mobile-menu-toggle" class="btn btn--menu btn--minimal btn--no-text" data-icon="hamburger" aria-label="Hamburger menu"></button>
			</div>
		</div>

    </div>
</header>
<nav class="mobile__menu bg-white" aria-label="navigatie">
	<div class="btn-container tight end">
		<?php get_template_part('partials/components/header-buttons'); ?>
	</div>
	<?php wp_nav_menu(array(
		'theme_location' => 'mobile-menu',
		'menu_class' => 'mobile__menu-list',
		'container' => '',
	)); ?>
</nav>
<div class="mobile__menu-shadow"></div>
