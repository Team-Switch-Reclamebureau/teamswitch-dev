<?php

$logo = get_field('option_logo_footer', 'option');
$url = get_home_url();
if (get_post_type() === 'customer') {
// 	$logo = get_field('logo', get_the_ID());
	$url = get_permalink(get_the_ID());
}
$kvk = get_field('option_kvk', 'option');
$btw = get_field('option_btw', 'option');
$company = get_field('option_company', 'option');
$phone = get_field('option_phone', 'option');
$email = get_field('option_email', 'option');
$address = get_field('option_address', 'option');
$postal_code = get_field('option_postal_code', 'option');
$place = get_field('option_place', 'option');
$country = 'Nederland';

$google_maps_link = get_field('option_google_maps_link', 'option');

$slider_id = wp_unique_id( 'footer-' );
$repeater = get_field('option_certificate', 'option');

$social_text = get_field('option_social_text', 'option');

?>

<footer id="goto-footer" class="footer bg-light">

    <div class="container">
        <div class="wrapper">
            <a href="<?= $url; ?>" class="footer__logo" aria-label="Logo">
                <?php if ($logo) { ?>
                    <img src="<?= $logo['url']; ?>" alt="">
                <?php } else { ?>
                    <span class="site-title"><?= get_bloginfo('name'); ?></span>
                    <span class="site-tagline"><?= get_bloginfo('description'); ?></span>
                <?php } ?>
            </a>
            <div class="footer__contact text-container">
                <h3><?= $company; ?></h3>
                <?php if ($address || $postal_code || $place) { ?>
                    <a href="<?= $google_maps_link ? $google_maps_link : ''; ?>" target="_blank">
                        <?= $address; ?><br/>
                        <?= $postal_code; ?> <?= $place; ?><br/>
                    </a>
                <?php } ?>
                
                <?php if ($phone || $email) { ?>
                    <br />
                <?php } ?>

                <?php if ($phone) { ?>
                    <a href="tel:<?= $phone; ?>" target="_blank"><?= $phone; ?></a>
                <?php } ?>
                <?php if ($email) { ?>
                    <a href="mailto:<?= $email; ?>" target="_blank"><?= $email; ?></a>
                <?php } ?>

                <?php if ($kvk || $btw) { ?>
                    <br />
                <?php } ?>

                <?php if ($kvk) { ?>
                    <p><strong><?= __('KvK:', 'switch'); ?></strong> <?= $kvk ?></p>
                <?php } ?>
                <?php if ($btw) { ?>
                    <p><strong><?= __('BTW:', 'switch'); ?></strong> <?= $btw ?></p>
                <?php } ?>
            </div>

            <nav class="footer__links text-container" aria-label="navigatie">
                <?php
                $footer_menu_locations = get_nav_menu_locations();
                $footer_menu_object = isset($footer_menu_locations['footer-menu']) ? wp_get_nav_menu_object($footer_menu_locations['footer-menu']) : null;
                $footer_menu_name = $footer_menu_object ? $footer_menu_object->name : '';
                ?>
                <h3><?= esc_html($footer_menu_name); ?></h3>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer-menu',
                    'container' => '',
                    'container_class' => '',
                    'menu_id' => 'navigation',
                    'menu_class' => '',
                ));
                ?>
            </nav>

            <div class="footer__social">
                <?php if ($social_text) { ?>
                    <h3><?= $social_text ?></h3>
                <?php } ?>
                <div class="social-links">
                    <?php get_template_part( 'partials/components/social'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container bg-white">
        <div class="wrapper">
            <nav class="footer__legal" aria-label="navigatie">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'legal-menu',
                    'container' => '',
                    'container_class' => '',
                    'menu_id' => 'navigation',
                    'menu_class' => '',
                ));
                ?>
            </nav>
            <div class="footer__switch">
                <?= __('Website door', 'switch'); ?>
                <a href="https://teamswitch.nl" target="_blank">
					Team Switch
                </a>
            </div>
        </div>
    </div>

</footer>
