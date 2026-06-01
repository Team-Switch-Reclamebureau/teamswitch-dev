<?php

if ( ! wp_script_is( 'maplibre-gl', 'enqueued' ) ) {
	wp_enqueue_script('maplibre-gl', get_template_directory_uri() . '/js/vendor/maplibre-gl/maplibre-gl-4.7.1.js', [], '4.7.1');
	wp_enqueue_script('map', get_template_directory_uri() . '/js/map.js', array('jquery', 'maplibre-gl'), wp_get_theme()->get('Version'));
	wp_enqueue_style('maplibre-gl', get_template_directory_uri() . '/js/vendor/maplibre-gl/maplibre-gl-4.7.1.css', [], '4.7.1');
}

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('map-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$aspect_ratio = get_field('aspect_ratio');
$locations = get_field('locations');
$map_style = get_field('map_style') ?: 'positron';

if ($map_style == 'dark' || $map_style == 'fjord') {
    $background_color = 'bg-dark';
} else {
    $background_color = 'bg-white';
}

?>

<div class="map-container <?= $className; ?> <?= $background_color; ?> ar-<?= $aspect_ratio; ?>" data-style="<?= $map_style; ?>" style="--preview: url('<?= get_template_directory_uri(); ?>/js/mapstyles/<?= $map_style; ?>.png')">
    <div class="mapbox" id="<?= $anchor; ?>" data-style="<?= $map_style; ?>">
        <?php if ( have_rows('locations') ) : ?>
            <?php while( have_rows('locations') ) : the_row(); 
                $location = get_sub_field('location');
                $lat = $location['lat'];
                $lng = $location['lng'];
                $marker_id = wp_unique_id('marker-');
                $content = get_sub_field('content');
                ?>

                <div class="marker" data-id="<?= $marker_id; ?>" data-lat="<?= $lat; ?>" data-lng="<?= $lng; ?>">
                    <?php if ($content) { ?>
                        <div class="popup">
                            <div class="text-container bg-white">
                                <?= $content; ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                
            <?php endwhile; ?>
        <?php elseif ( have_rows('option_location', 'option') ) : ?>
            <?php while( have_rows('option_location', 'option') ) : the_row(); 
                $map = get_sub_field('map');
                $lat = $map['lat'];
                $lng = $map['lng'];
                $marker_id = wp_unique_id('marker-');

                $title = get_field('option_company', 'option');
                $address = get_field('option_address', 'option');
                $postal_code = get_field('option_postal_code', 'option');
                $place = get_field('option_place', 'option');
                $address = $address . ', ' . $postal_code . ' ' . $place;
                $google_maps_link = get_field('option_google_maps_link', 'option');
                $phone = get_field('option_phone', 'option');
                $email = get_field('option_email', 'option');
                ?>
                <div class="marker" data-id="<?= $marker_id; ?>" data-lat="<?= $lat; ?>" data-lng="<?= $lng; ?>">
                    <div class="popup">
                        <div class="text-container bg-white">
                            <h3><?= $title; ?></h3>
                            <p>
                                <a href="<?= $google_maps_link; ?>" target="_blank" rel="noopener noreferrer">
                                    <?= $address; ?>
                                </a>
                            </p>
                            <p><a href="tel:+<?= $phone; ?>"><?= $phone; ?></a></p>
                            <p><a href="mailto:<?= $email; ?>" target="_blank" rel="noopener noreferrer"><?= $email; ?></a></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>