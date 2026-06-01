<?php


$post_id = isset($args['id']) ? $args['id'] : get_the_ID();
$post = get_post($post_id);
$post_type = get_post_type($post_id);
$post_type_object = get_post_type_object($post_type);
$filters = isset($post_type_object->filters) ? $post_type_object->filters : [];
$date = isset($post_type_object->date_relevant) && $post_type_object->date_relevant ? get_the_date('j F Y', $post_id) : false;
$author = isset($post_type_object->author_relevant) && $post_type_object->author_relevant ? get_user_name($post->post_author) : false;
$tags = [];
$categories = get_the_category($post_id);
if (!empty($categories)) {
    foreach ($categories as $category) {
        $tags[] = $category->name;
    }
}

$price = false;
$rating = false;

if ($post_type === 'product') {
    $product = wc_get_product($post_id);

    if ($product) {
        $rating = $product->get_average_rating();
        $amount_reviews = $product->get_review_count();
        if ($amount_reviews < 0) {
            $rating = false;
        }
        $price = $product->get_price_html();
        
        // get categories
        $categories = $product->get_category_ids();
        $tags = [];
        foreach ($categories as $category_id) {
            $category = get_term($category_id, 'product_cat');
            if ($category) {
                $tags[] = $category->name;
            }
        }
    }
}

if (!$date && !$author && !$tags && !$filters && !is_admin()) goto end; 

if (is_admin()) {
    $tags = ['Tag 1', 'Tag 2']; // Example tags for admin
    $date = '1 januari 2023';
    $author = 'John Doe';
    $filters = [
        ['name' => 'Filter 1', 'field' => 'filter_1'],
        ['name' => 'Filter 2', 'field' => 'filter_2'],
    ];
}
?>

<div class="info-container">
    <?php if ($price) { ?>
        <span class="product-price">
            <?= $price; ?>
        </span>
    <?php } ?>
    
    <?php if ($tags) { ?>
        <div class="tags">
        <?php foreach ($tags as $tag) { ?>
            <span class="tag">
                <?= esc_html($tag); ?>
            </span>
        <?php } ?>
        </div>
    <?php } ?>

    <?php if ($date) { ?>
        <span class="date">
            <?= $date; ?>
        </span>
    <?php } ?>

    <?php if ($author) { ?>
        <span class="author">
            <?= $author; ?>
        </span>
    <?php } ?>

    <?php if ($filters) {
        foreach ($filters as $filter) { 
            $filter_name = $filter['name'];
            $filter_value = get_field($filter['field'], $post_id);
            if (!$filter_value) {
                continue;
            }
            ?>
            <span class="<?= strtolower(str_replace(' ', '-', $filter['name'])); ?>">
                <strong><?= $filter_name; ?>: </strong><?= $filter_value; ?>
            </span>
        <?php }
    } ?>

    <?php if (isset($rating) && $rating > 0) { ?>
        <span class="rating rating--<?= number_format($rating, 1, '', ''); ?>">
            (<?= $amount_reviews ?>)
            <div>
                <i></i>
            </div>
        </span>
    <?php } ?>
</div>

<?php 
end: