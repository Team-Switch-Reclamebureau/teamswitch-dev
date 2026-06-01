<?php

if ( ! wp_script_is( 'tiny-slider', 'enqueued' ) ) {
	wp_enqueue_script('tiny-slider', get_template_directory_uri() . '/js/vendor/tiny-slider/tiny-slider-2.9.3.switch.js', [], '2.9.3');
	wp_enqueue_style('tiny-slider', get_template_directory_uri() . '/js/vendor/tiny-slider/tiny-slider-2.9.4.css', [], '2.9.4');
}

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('card-slider-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$card_type = get_field('cards_type') ?: 'post';
$custom_cards = null;
$placeholder = false;

?>
<div class="card-slider slider <?= $className; ?>">
    <div class="slider" id="<?= $anchor; ?>">

        <!-- posts -->
        <?php if ($card_type === 'post' ) {
            $post_type = get_field('post_type');
            $amount = 6; // TODO: make this variable

            $args = array(
                'post_type' => $post_type,
                'posts_per_page' => $amount,
                'orderby' => 'date',
                'order' => 'DESC',
                'post_status' => 'publish',
                'post__not_in' => [get_the_ID()],
            );
            
            $query = new WP_Query($args);

            if (!$query->have_posts()) {
                $placeholder = true;
                goto placeholder;
            }
            
            while($query->have_posts()) : $query->the_post();
                $id = get_the_ID();
                $title = get_the_title($id);

                ?> <div class="slide"> <?php

                    get_template_part('partials/components/card', 'card', [
                        'id' => $id
                    ]);
                
                ?> </div> <?php
            endwhile;
            wp_reset_postdata();
        } ?>

        <!-- pages -->
        <?php if ($card_type === 'page') { 
            $parent_page = get_field('parent_page');

            $args = array(
                'post_type' => 'page',
                'posts_per_page' => -1,
                'orderby' => 'menu_order',
                'post_status' => 'publish',
                'post_parent' => $parent_page,
                'post__not_in' => [get_the_ID()],
            );
            
            $query = new WP_Query($args);

            if (!$query->have_posts()) {
                $placeholder = true;
                goto placeholder;
            }
            
            while($query->have_posts()) : $query->the_post();
                $id = get_the_ID();

                ?> <div class="slide"> <?php

                    get_template_part('partials/components/card', 'card', [
                        'id' => $id
                    ]);
                
                ?> </div> <?php
            endwhile;
            wp_reset_postdata();
        } ?>

        <!-- custom -->
        <?php if ($card_type === 'custom') : ?>
             <?php if ( have_rows('cards') ) : ?>
                <?php while( have_rows('cards') ) : the_row(); 
                    $image = get_sub_field('image');
                    $image_url = $image ? $image['sizes']['640-0-0'] : false;
                    $title = get_sub_field('title');
                    $excerpt = get_sub_field('excerpt');
                    $link = get_sub_field('link');
                    ?>
                        <div class="slide">
                            <?php get_template_part('partials/components/card', 'card', [
                                'title' => $title,
                                'excerpt' => $excerpt,
                                'image' => $image_url,
                                'button' => $link
                            ]); ?>
                        </div>

                <?php endwhile; ?>
            <?php else :
                $placeholder = true;
                goto placeholder;
            endif;
        endif; ?>
    
        <!-- Placeholder default -->
        <?php
            placeholder:
            if ($placeholder) { ?>
                <div class="slide">
                    <?php get_template_part('partials/components/card', 'placeholder'); ?>
                </div>
                <div class="slide">
                    <?php get_template_part('partials/components/card', 'placeholder'); ?>
                </div>
                <div class="slide">
                    <?php get_template_part('partials/components/card', 'placeholder'); ?>
                </div>
                <div class="slide">
                    <?php get_template_part('partials/components/card', 'placeholder'); ?>
                </div>
            <?php } ?>
    </div>

    <div class="slider-controls btn-container" id="<?= $anchor; ?>-controls">
        <button class="btn btn--overlay btn--no-text" data-icon="back"></button>
        <button class="btn btn--overlay btn--no-text" data-icon="arrow"></button>
    </div>

    <script>
        if (typeof tns === 'function') {
            var teamSlider = tns({
                container: '#<?= $anchor; ?>',
                responsive: {
                    0: {
                        items: 1,
                        gutter: 16,
                        // edgePadding: 32,
                    },
                    480: {
                        // items: 1.5,
                        edgePadding: 32,
                    },
                    800: {
                        items: 2,
                        gutter: 32,
                        edgePadding: 64,
                    },
                    960: {
                        // items: 2,
                    },
                    1280: {
                        items: 3,
                        edgePadding: 128,
                    }
                },
                slideBy: 1,
                mouseDrag: false,
                controls: true,
                controlsText: ['',''],
                controlsPosition: 'bottom',
				controlsContainer: '#<?= $anchor; ?>-controls',
                center: false,
                lazyload: true,
                lazyLoadSelector: '.lazy',
                lazyLoadEager: 3,
                nav: false,
                navPosition: 'bottom',
				// navContainer: '#<?= $anchor; ?>-nav',
                arrowKeys: true,
                loop: false,
                autoHeight: false,
                speed: 600,
                autoplay: false,
                swipeAngle: 35,
                preventScrollOnTouch: 'auto',
            });
        } else {
            const sliders = document.querySelectorAll('#<?= $anchor; ?>');
            sliders.forEach((slider, index) => {
                slider.classList.add('wp-admin');
            });
        }
    </script>
   
</div>