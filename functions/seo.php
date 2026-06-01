<?php

// source: https://developer.yoast.com/customization/yoast-seo-premium/disabling-automatic-redirects-notifications/
if (defined('WPSEO_VERSION')) {
    add_filter('Yoast\WP\SEO\post_redirect_slug_change', '__return_true' );
    add_filter('Yoast\WP\SEO\term_redirect_slug_change', '__return_true' );
    add_filter('Yoast\WP\SEO\enable_notification_post_trash', '__return_false' );
    add_filter('Yoast\WP\SEO\enable_notification_post_slug_change', '__return_false' );
    add_filter('Yoast\WP\SEO\enable_notification_term_delete', '__return_false' );
    add_filter('Yoast\WP\SEO\enable_notification_term_slug_change', '__return_false' );
}

// disable public author archives
add_action( 'init', 'disable_author_archives' );
function disable_author_archives() {
    global $wp_post_types;
    if ( isset( $wp_post_types['author'] ) ) {
        $wp_post_types['author']->public = false;
        $wp_post_types['author']->has_archive = false;
        $wp_post_types['author']->exclude_from_search = true;
    }
}

// remove users from sitemap in wordpress
add_filter('wp_sitemaps_add_provider', 'remove_users_from_sitemap', 10, 2);
function remove_users_from_sitemap( $provider, $name ) {
    if ( 'users' === $name ) return false;
    return $provider;
}