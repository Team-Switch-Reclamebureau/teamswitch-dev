<?php
    $theme_uri = get_stylesheet_directory_uri();
    $linkedin = get_field('option_linkedin', 'option');
    $facebook = get_field('option_facebook', 'option');
    $instagram = get_field('option_instagram', 'option');
    $twitter = get_field('option_twitter', 'option');
    $youtube = get_field('option_youtube', 'option');
    $pinterest = get_field('option_pinterest', 'option');
    $whatsapp = get_field('option_whatsapp', 'option');
    $spotify = get_field('option_spotify', 'option');
    $snapchat = get_field('option_snapchat', 'option');
?>

<?php if ($linkedin) { ?>
    <a href="<?= $linkedin; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="linkedin"></a>
<?php } ?>
<?php if ($facebook) { ?>
    <a href="<?= $facebook; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="facebook"></a>
<?php } ?>
<?php if ($twitter) { ?>
    <a href="<?= $twitter; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="twitter"></a>
<?php } ?>
<?php if ($whatsapp) { ?>
    <a href="<?= $whatsapp; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="whatsapp"></a>
<?php } ?>
<?php if ($youtube) { ?>
    <a href="<?= $youtube; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="youtube"></a>
<?php } ?>
<?php if ($instagram) { ?>
    <a href="<?= $instagram; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="instagram"></a>
<?php } ?>
<?php if ($spotify) { ?>
    <a href="<?= $spotify; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="spotify"></a>
    </a>
<?php } ?>
<?php if ($snapchat) { ?>
    <a href="<?= $snapchat; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="snapchat"></a>
<?php } ?>
<?php if ($pinterest) { ?>
    <a href="<?= $pinterest; ?>" target="_blank" class="btn btn--secondary btn--no-text" data-icon="pinterest"></a>
<?php } ?>