<!doctype html>
<html lang="nl">
<head>
	
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php 
    // Check if an SEO plugin is active
    $yoast_active = is_plugin_active('wordpress-seo/wp-seo.php') || is_plugin_active('wordpress-seo-premium/wp-seo-premium.php');
    $leo_active = is_plugin_active('switch-leo/switch-leo.php');

    if (!($yoast_active || $leo_active)) { 
        // Fallback: Use hardcoded values when no SEO plugin is active
        $fallback_title = is_singular() ? get_the_title() . ' | ' . get_bloginfo('name') : get_bloginfo('name');
        $fallback_description = is_singular() ? get_the_excerpt() : get_bloginfo('description');
        $fallback_image = get_the_post_thumbnail_url() ?: get_site_icon_url();
        $fallback_url = is_singular() ? get_permalink() : home_url();

        // filter title tag
        add_filter('pre_get_document_title', function() use ($fallback_title) {
            return $fallback_title;
        });

        add_action('wp_head', function() use ($fallback_description, $fallback_url, $fallback_title, $fallback_image) {
            ?>
            <meta name="description" content="<?php echo esc_attr($fallback_description); ?>">
            <meta property="og:title" content="<?php echo esc_attr($fallback_title); ?>">
            <meta property="og:description" content="<?php echo esc_attr($fallback_description); ?>">
            <meta property="og:type" content="website">
            <meta property="og:url" content="<?php echo esc_url($fallback_url); ?>">
            <meta property="og:image" content="<?php echo esc_url($fallback_image); ?>">
            <meta property="og:locale" content="<?php echo esc_attr(get_locale()); ?>">
            <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <meta property="article:modified_time" content="<?php echo esc_attr(get_the_modified_time('c')); ?>">
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="<?php echo esc_attr($fallback_title); ?>">
            <meta name="twitter:description" content="<?php echo esc_attr($fallback_description); ?>">
            <meta name="twitter:image" content="<?php echo esc_url($fallback_image); ?>">
            <?php
        }, 1);
    } ?>

    <!-- TODO: change color -->
	<meta name="theme-color" content="#eee"> 

    <!-- add page id to cookies -->
    <script>
        // Get existing cookie value and parse it as an array
        var recentlyViewed = [];
        var cookieMatch = document.cookie.match(/(?:^|; )recently_viewed=([^;]*)/);
        if (cookieMatch) {
            try {
                recentlyViewed = JSON.parse(decodeURIComponent(cookieMatch[1]));
            } catch (e) {
                recentlyViewed = [];
            }
        }

        var current = <?php echo json_encode(get_the_ID() . ':' . get_post_type()); ?>;
        if (!recentlyViewed.includes(current)) {
            recentlyViewed.push(current);
        }else {
            recentlyViewed = recentlyViewed.filter(item => item !== current);
            recentlyViewed.push(current);
        }

        // Limit to last 10 items
        if (recentlyViewed.length > 10) {
            recentlyViewed = recentlyViewed.slice(-10);
        }

        // Set cookie
        document.cookie = "recently_viewed=" + encodeURIComponent(JSON.stringify(recentlyViewed)) + ";path=/";
    </script>

	<?php 
	wp_head(); 
	?>

	<script>
		const template = '<?= get_template_directory_uri(); ?>';
		const url = '<?= get_site_url(); ?>';
	</script>

	<?= get_field('option_tag_header', 'option'); ?>

</head>
  
<body <?php body_class(); ?>>
	<?= get_field('option_tag_body', 'option'); ?>

	<div class="screen-reader bg-dark">
		<p>
			<?= __('Ga direct naar: ', 'switch'); ?>
			<a tabindex="0" href="<?= get_permalink(); ?>#goto-header" class="navigation"><span class="visually-hidden"><?= __('Ga direct naar: ', 'switch'); ?></span>navigatie</a>, 
			<a tabindex="0" href="<?= get_permalink(); ?>#goto-content" class="content"><span class="visually-hidden"><?= __('Ga direct naar: ', 'switch'); ?></span>inhoud</a>, 
			<a tabindex="0" href="<?= get_permalink(); ?>#goto-footer" class="footer"><span class="visually-hidden"><?= __('Ga direct naar: ', 'switch'); ?></span>footer</a>
		</p>
    </div>
	
	<?php get_template_part('partials/header'); ?>
