<?php

if ( ! wp_script_is( 'fancybox', 'enqueued' ) ) {
	wp_enqueue_script('fancybox', get_template_directory_uri() . '/js/vendor/fancybox/jquery.fancybox.min.js', array(), '3.5.7');
	wp_enqueue_style('fancybox', get_template_directory_uri() . '/js/vendor/fancybox/jquery.fancybox.min.css', array(), '3.5.7');
}

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('image-grid-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="image-grid <?= $className; ?>" id="<?= $anchor; ?>">
    <div class="wrapper">
        <div class="grid-container grid-container--small">
        <?php
        $images = get_field('images');
        if ($images) { ?>
            <?php foreach ($images as $image) { ?>
                <div class="image-container">
                    <a class="slide" data-fancybox="<?= $anchor; ?>" data-caption="<?= $image['title']; ?>" href="<?= $image['url']; ?>">
                        <img loading="lazy" src="<?= $image['sizes']['640-4-3']; ?>" alt="<?= $image['alt']; ?>">
                    </a>
                </div>
            <?php } ?>
            <?php }else{ ?>
                <div class="image-container">
                    <a class="slide" data-fancybox="<?= $anchor; ?>" data-caption="No images available" href="https://placehold.co/640x640">
                        <img loading="lazy" src="https://placehold.co/640x640" alt="No images available">
                    </a>
                </div>      
                <div class="image-container">
                    <a class="slide" data-fancybox="<?= $anchor; ?>" data-caption="No images available" href="https://placehold.co/640x640">
                        <img loading="lazy" src="https://placehold.co/640x640" alt="No images available">
                    </a>
                </div>   
                <div class="image-container">
                    <a class="slide" data-fancybox="<?= $anchor; ?>" data-caption="No images available" href="https://placehold.co/640x640">
                        <img loading="lazy" src="https://placehold.co/640x640" alt="No images available">
                    </a>
                </div>   
                <div class="image-container">
                    <a class="slide" data-fancybox="<?= $anchor; ?>" data-caption="No images available" href="https://placehold.co/640x640">
                        <img loading="lazy" src="https://placehold.co/640x640" alt="No images available">
                    </a>
                </div>                 
            <?php } ?>
        </div>
    </div>
</div>