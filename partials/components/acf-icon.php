<?php

$icon = isset($args['icon']) ? $args['icon'] : null;
$size = isset($args['size']) ? $args['size'] : '32';

console_log(print_r($icon, true));

if (!$icon) {
    return;
}
    
// Handle if the return type is a string (for backward compatibility with previous versions of the field).
if (is_string($icon)) {
    if (strpos($icon, 'dashicons-') === 0) {
        $icon_contents = '<span class="dashicons ' . $icon . '"></span>';
    } elseif (strpos($icon, 'http') === 0 && strpos($icon, '.svg') !== false) {
        $svg = @file_get_contents($icon);
        $icon_contents = $svg;
    } elseif (strpos($icon, 'http') === 0) {
        $icon_contents = '<img loading="lazy" src="'.$icon.'" alt="" />';
    } else {
        $icon_contents = null;
    }
    $icon = '<div class="acf-icon" style="--_icon-size: '.$size.';">'.$icon_contents.'</div>';
} elseif (is_array($icon)) {
    // Handle if the return type is an array.

    switch ($icon['type']) {
        case 'dashicons':
            $icon_contents = '<span class="dashicons ' . $icon['value'] . '"></span>';
            break;

        case 'media_library':
            $icon_contents = '<img loading="lazy" src="'.$icon['value']['sizes']['thumbnail'].'" alt="" />';
            break;

        case 'url':
            $icon_contents = '<img loading="lazy" src="'.$icon['value'].'" alt="" />';
            break;

        default:
            $icon_contents = '';
            break;
    }
    $icon = '<div class="acf-icon" style="--_icon-size: '.$size.';">'.$icon_contents.'</div>';
}

echo $icon;
