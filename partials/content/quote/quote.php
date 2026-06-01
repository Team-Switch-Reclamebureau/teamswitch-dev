<?php

$image = get_field('employee_image');
$name = get_field('employee') ?: '';
$function = get_field('employee_function') ?: '';
$quote = get_field('quote') ?: 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.';

?>

<?php get_template_part('partials/components/quote', null, [
    'quote' => $quote,
    'image_url' => $image ? $image['sizes']['thumbnail'] : '',
    'name' => $name,
    'function' => $function
]); ?>