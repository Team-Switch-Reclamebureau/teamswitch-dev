<?php

$quote = isset($args['quote']) ? $args['quote'] : '';
$image_url = isset($args['image_url']) ? $args['image_url'] : false;
$name = isset($args['name']) ? $args['name'] : false;
$function = isset($args['function']) ? $args['function'] : false;

?>

<div class="quote">
    <div class="quote-text text-container">
        <p><?= $quote ?></p>
    </div>
    <?php if ($image_url || $name || $function) { ?>
        <div class="author">
            <?php if ($image_url) { ?>
                <div class="image-container">
                    <img class="lazy" src="<?= $image_url; ?>" alt="" />
                </div>
            <?php } ?>
            <div class="">
                <?php if ($name) { ?>
                    <p><strong><?= $name ?></strong></p>
                <?php } ?>
                <?php if ($function) { ?>
                    <p><?= $function ?></p>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>