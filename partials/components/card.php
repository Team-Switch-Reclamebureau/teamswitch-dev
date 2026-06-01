<?php

$post_id = isset($args['id']) ? $args['id'] : null;

$type = isset($args['type']) ? $args['type'] : 'post_type';
$post_type = get_post_type($post_id);
$post_type_object = get_post_type_object($post_type);

$image = isset($args['image']) ? $args['image'] : get_the_post_thumbnail_url($post_id, '640-4-3');

$title = isset($args['title']) ? $args['title'] : get_the_title($post_id);
$excerpt = isset($args['excerpt']) ? $args['excerpt'] : get_the_excerpt($post_id);
$permalink = isset($args['button']['url']) ? $args['button']['url'] : get_permalink($post_id);
$button_text = isset($args['button']['text']) ? $args['button']['text'] : ucfirst(__('Bekijk', 'switch')) . ' '. strtolower($post_type_object->labels->singular_name);
$button_icon = isset($args['button']['icon']) ? $args['button']['icon'] : 'arrow';
$button_class = 'btn--minimal';

// button text
$read_more_text = __('Lees meer', 'switch');
if ($post_type !== 'page') {
    $read_more_text = __('Bekijk', 'switch') . ' '. strtolower($post_type_object->labels->singular_name);
}

// accessibility: aria-labelledby https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Attributes/aria-labelledby
$button_id = wp_unique_id('button-');
$title_id = wp_unique_id('title-');

// product
if ($post_type === 'product') {
    $button_text = __('Bekijk ', 'teamswitch') . $title;
    $button_class = 'btn--no-text btn--primary';
    $button_icon = 'cart';
    $excerpt = '';
}
?>

<?php if ($permalink) { ?>
    <a role="button" href="<?= $permalink; ?>" class="card <?= $post_type ?>" id="button-<?= $post_id; ?>">
<?php } else { ?>
    <div class="card" id="button-<?= $post_id; ?>">
<?php } ?>
        <?php if ($image) { ?>
            <div class="image-container" style="view-transition-name: image-<?= $post_id; ?>;">
                <img loading="lazy" src="<?= $image; ?>" alt="photo of <?= $title; ?>">
            </div>
        <?php } ?>
        <div class="text-container" style="view-transition-name: text-<?= $post_id; ?>;">
            <h3 id="<?= $title_id;?>"><?= $title; ?></h3>
            <?php if ($excerpt) { ?>
                <p class="dotdotdot--3">
                    <?= $excerpt; ?>
                </p>
            <?php } ?>
            <?php get_template_part('partials/components/info', 'info', [
                'id' => get_the_ID()
            ]); ?>
        </div>
        <div class="btn-container end">
            <span role="button" tabindex="-1" class="btn <?= $button_class; ?>" data-icon="<?= $button_icon; ?>"><?= $button_text; ?></span>
        </div>
<?php if ($permalink) { ?>
    </a>
<?php } else { ?>
    </div>
<?php } ?>

