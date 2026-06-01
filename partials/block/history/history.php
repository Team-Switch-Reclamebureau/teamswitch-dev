<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('history-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$post_id = get_the_ID();
$background_color = get_field('background_color') ?: 'bg-light';
$post_type = get_field('post_type') ?: get_post_type( $post_id );
$introduction = true;
$admin = false;

if ($post_type === 'page') {
    $parent_name = "pagina's";
} elseif ($post_type === 'product') {
    $parent_name = "producten";
} else {
    $parent_name = get_post_type_object($post_type)->labels->name;
}

// get page id's from cookies
$recently_viewed = isset($_COOKIE['recently_viewed']) ? json_decode(stripslashes($_COOKIE['recently_viewed']), true) : array();
$recently_viewed = array_reverse($recently_viewed);
// $recently_viewed = array_slice($recently_viewed, 0, 4);

// if there is no recently viewed items from the same post type, do not show the section
if (empty($recently_viewed) || !array_filter($recently_viewed, 
    function($item) use ($post_type) {
        $item_type = explode(':', $item)[1];
        return $item_type === $post_type;
    })) {

    return; // Exit if no items of the current post type
}

// if wp-admin, do also show the section
if (is_admin()) {
    $recently_viewed = array(
        $post_id . ':' . get_post_type($post_id),
        $post_id . ':' . get_post_type($post_id),
        $post_id . ':' . get_post_type($post_id),
    );

    $admin = true;
}
?>

<section class="history <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
    <div class="wrapper">
        <?php if ($introduction) { ?>
            <div class="introduction text-container">
                <h2><?= __('Recent bekeken', 'switch'); ?> <?= $parent_name; ?></h2>
            </div>
        <?php } ?>

        <div class="card-container">
            <?php 
                $i = 0;
                foreach ($recently_viewed as $item) {
                    
                    $item_id = explode(':', $item)[0];
                    $item_type = explode(':', $item)[1];

                    if ($item_type !== $post_type || $item_id == $post_id) {
                        continue; // Skip items that are not of the current post type
                    }

                    if ($i >= 4) {
                        break; // Limit to 4 items
                    }

                    $item_title = get_the_title($item_id);
                    $item_url = get_permalink($item_id);
                    $item_thumbnail = get_the_post_thumbnail($item_id, 'thumbnail');
                    $title = get_the_title($item_id);
                    $image = get_the_post_thumbnail_url($item_id, '640-4-3');
                    $i++;

                    get_template_part( 'partials/components/card', 'card', array(
                        'id' => $item_id,
                        'image' => $image,
                    ) );
                } ?>
        </div>
    </div>
</section>