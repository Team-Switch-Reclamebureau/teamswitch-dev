<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('related-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$post_id = get_the_ID();
$background_color = get_field('background_color') ?: 'bg-white';
$post_type = get_post_type( $post_id );
$introduction = true;

if ($post_type === 'page') {
    $parent_name = "pagina's";
    $parent_url = false;
} elseif ($post_type === 'product') {
    $parent_name = "producten";
    $parent_url = false;
} else {
    $parent_id = get_post_type_object($post_type)->parent_id;
    $parent_name = get_post_type_object($post_type)->labels->name;
    $parent_url = $parent_id ? get_permalink( $parent_id ) : false;
}

?>

<section class="related <?= $className; ?> <?= $background_color; ?>" id="<?= $anchor; ?>">
    <div class="wrapper">
        <?php if ($introduction) { ?>
            <div class="introduction text-container">
                <h2><?= __('Meer', 'switch'); ?> <?= $parent_name; ?></h2>
            </div>
        <?php } ?>

        <?php
        // Get categories of current post
        $categories = wp_get_post_categories($post_id);

        $args = array(
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => 4,
            'orderby' => 'rand',
            'post__not_in' => array($post_id),
        );

        // product filter
        if ($post_type === 'product') {
            $categories = [];

            $product = wc_get_product($post_id);
            $terms = [];
            if ($product) {
                $terms = $product->get_category_ids();
            }

            // filter by product categories
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $terms,
                    'operator' => 'IN',
                ),
            );
        }

        // If categories exist, get posts in those categories first
        if (!empty($categories) || $post_type === 'product') {
            $args['category__in'] = $categories;
            $post_query = new WP_Query($args);

            // If not enough posts, fill up with random posts (excluding already found ones)
            if ($post_query->post_count < 4) {
            $found_ids = wp_list_pluck($post_query->posts, 'ID');
            $remaining = 4 - $post_query->post_count;

            $fallback_args = array(
                'post_type' => $post_type,
                'post_status' => 'publish',
                'posts_per_page' => $remaining,
                'orderby' => 'rand',
                'post__not_in' => array_merge(array($post_id), $found_ids),
            );
            $fallback_query = new WP_Query($fallback_args);

            // Merge posts
            $post_query->posts = array_merge($post_query->posts, $fallback_query->posts);
            $post_query->post_count = count($post_query->posts);
            }
        } else {
            $post_query = new WP_Query($args);
        }

        if ($post_query->have_posts()) :
            ?> <div class="card-container"> <?php
            while ( $post_query->have_posts() ) :
                $post_query->the_post();
                $id = get_the_ID('id');
                $title = get_the_title();
                $image = get_the_post_thumbnail_url($id, '640-4-3');

                get_template_part( 'partials/components/card', 'card', array(
                    'id' => $id,
                    'image' => $image,
                ) );

            endwhile;
            ?> </div> <?php
        else :
            ?>
            <div class="text-container">
                <p><?= __('Er zijn geen gerelateerde items gevonden.', 'switch'); ?></p>
            </div>
        <?php endif;

        wp_reset_postdata();
        ?>

        <?php if ($parent_url) { ?>
            <div class="btn-container end">
                <a href="<?= $parent_url; ?>" class="btn btn--secondary" data-icon="arrow">
                    <?= __('Meer', 'switch'); ?> <?= $parent_name; ?>
                </a>
            </div>
        <?php } ?>
    </div>
</section>