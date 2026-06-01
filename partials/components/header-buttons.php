<a href="<?= home_url('?s='); ?>" class="btn btn--minimal btn--no-text" data-icon="search" aria-label="Search"></a>

<!-- Shopping Cart (if applicable) -->
<?php if (class_exists('WooCommerce') && function_exists('teamswitch_cart_button')) { 
    echo teamswitch_cart_button('btn btn--minimal btn--no-text');
} ?>

<!-- Woocommerce my account (if applicable) -->
<?php if (class_exists('WooCommerce') && function_exists('teamswitch_account_button')) { 
    echo teamswitch_account_button('btn btn--minimal btn--no-text');
} ?>

<!-- Language Switcher (if applicable) -->
<?php
if (defined('ICL_SITEPRESS_VERSION')) {
    $active_languages = apply_filters( 'wpml_active_languages', NULL, 'skip_missing=1' );
    
    if (sizeof($active_languages) > 1) { ?>
        
        <div class="dropdown header__language-switcher">
            <button class="btn btn--menu btn--minimal" data-icon="chevron" aria-label="Language menu">
                <?php if (!empty($active_languages)) {
                    $current_lang = apply_filters('wpml_current_language', NULL);
                    $flag_url = isset($active_languages[$current_lang]['country_flag_url']) ? $active_languages[$current_lang]['country_flag_url'] : '';
                    $lang_name = isset($active_languages[$current_lang]['native_name']) ? $active_languages[$current_lang]['native_name'] : strtoupper($current_lang);
                    if ($flag_url) {
                        echo '<img src="' . esc_url($flag_url) . '" alt="' . esc_attr($lang_name) . '">';
                    }
                } ?>
            </button>
            <div class="dropdown-content below">
                <ul>
                    <?php foreach ($active_languages as $i => $lang) {
                        $classes = 'wpml-ls-slot-shortcode_actions wpml-ls-item wpml-ls-item-' . esc_attr($lang['language_code']);
                        if (!empty($lang['active'])) {
                            $classes .= ' wpml-ls-current-language';
                        }
                        ?>
                        <li class="<?= esc_attr($classes); ?>">
                            <a href="<?= esc_url($lang['url']); ?>">
                                <img src="<?= esc_url($lang['country_flag_url']); ?>" alt="<?= esc_attr($lang['language_code']); ?>" title="<?= esc_attr($lang['native_name']); ?>">
                                <?= esc_html($lang['native_name']); ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    <?php }
} ?>

<!-- User Login/WordPress Admin Links -->
<?php if (is_user_logged_in() && (current_user_can('edit_posts') || current_user_can('edit_pages'))) {
    $edit_post_link = get_edit_post_link();
    $dashboard_link = esc_url(admin_url());
    $logout_link = esc_url(wp_logout_url());
    $theme_name = wp_get_theme()->get('Name');
    $theme_version = wp_get_theme()->get('Version');
    ?>
    <div class="dropdown">
        <button class="btn btn--menu btn--minimal btn--no-text" data-icon="kebab" aria-label="User menu"></button>
        <ul class="dropdown-content">
            <li>
                <a href="<?= $dashboard_link; ?>"><?= __('Wordpress', 'switch'); ?></a>
            </li>
            <?php if ($edit_post_link) { ?>
                <li>
                    <a href="<?= esc_url($edit_post_link); ?>"><?= __('Pagina aanpassen', 'switch'); ?></a>
                </li>
            <?php } ?>
            <li>
                <a href="<?= $logout_link; ?>"><?= __('Uitloggen', 'switch'); ?></a>
            </li>
            <hr>
            <li>
                <span><?= $theme_name; ?> <?= $theme_version; ?></span>
            </li>
        </ul>
    </div>
<?php } ?>