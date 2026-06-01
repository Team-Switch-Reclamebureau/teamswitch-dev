<?php

// Function to get ACF field value from any block in the page content, excluding certain fields
function search_acf_blocks($needle, $page_id) {
    if (empty($needle)) {
        // console_log("No search term provided.");
        return ''; 
    }

    $page = get_post($page_id);
    $blocks = parse_blocks($page->post_content); 

    if (!$blocks) {
        // console_log("No blocks found for post ID: $page_id.");
        return '';
    }

    $needle = strtolower($needle);

    // Fields to exclude from the search (like 'image' fields)
    $excluded_fields = ['image', 'background_image', 'logo', 'thumbnail'];

    // Loop through all blocks to search for the field
    foreach ($blocks as $block) {
        // console_log("Block data: " . print_r($block, true));

        // Check if this block has attributes and data
        if (isset($block['attrs']) && isset($block['attrs']['data'])) {
            // Loop through all data fields to see if any contains the search term
            foreach ($block['attrs']['data'] as $key => $value) {
                // Skip excluded fields
                if (in_array($key, $excluded_fields)) {
                    continue;
                }

                // Only search through textual content, skip arrays and non-string values
                if (is_string($value) && stripos($value, $needle) !== false) {
                    // console_log("Search term '$needle' found in block field: $key with value: $value.");
                    return $value; 
                }
            }
        }
    }

    // console_log("Search term '$needle' not found in any block in post ID $page_id.");
    return ''; 
}

function limit_output($output, $needle) {
    if (empty($output)) {
        // console_log("Output is empty, nothing to limit.");
        return '';
    }

    // Strip unnecessary HTML tags but keep headings and paragraph tags
    $output = strip_tags($output, '<h1><h2><h3><h4><h5><h6><p>');

    // Find the position of the search term (needle)
    $needle_pos = stripos($output, $needle);
    $length = strlen($output);

    $limit = 250; 
    $half_limit = floor($limit / 2);

    // Trim the output to center the search term if possible
    if ($length > $limit) {
        if ($needle_pos > $half_limit) {
            // Center the search term in the output
            $output = '...' . substr($output, $needle_pos - $half_limit, $limit) . '...';
        } else {
            // If the search term is near the start, display the first 250 characters
            $output = substr($output, 0, $limit) . '...';
        }
    }

    // Replace any heading tags (h1 to h6) with a plain text version followed by a dot
    $output = preg_replace_callback('/<h[1-6][^>]*>(.*?)<\/h[1-6]>/', function ($matches) {
        return $matches[1] . '. ';
    }, $output);

    // Finally, highlight the search term in the remaining content
    $highlighted_output = preg_replace('/(' . preg_quote($needle, '/') . ')/i', '<span class="highlight">$1</span>', $output);

    return '<div class="search-result-text">' . $highlighted_output . '</div>';
}


// Function to search through ACF fields and Gutenberg blocks for the search term
function search_preview($needle, $post_id) {
    if (empty($needle) || empty($post_id)) {
        // console_log("Search term or post ID is empty.");
        return '';
    }
    
    $needle = strtolower($needle);

    // Perform search in Gutenberg blocks and ACF fields
    $preview = search_acf_blocks($needle, $post_id);

    // If nothing was found, log it
    if (empty($preview)) {
        // console_log("No matching ACF fields or block content found for search term '$needle' in post ID $post_id.");
    }

    // Limit and return the output
    return limit_output($preview, $needle);
}

// Example function to handle the block structure without specifying block names
function get_field_from_any_block($field_name, $page_id) {
    $page = get_post($page_id);
    $blocks = parse_blocks($page->post_content); 

    if (!$blocks) {
        // console_log("No blocks found for post ID: $page_id.");
        return false;
    }

    // Loop through all blocks
    foreach ($blocks as $block) {
        // Check if this block has attributes and the specific field in the attributes data
        if (isset($block['attrs']) && isset($block['attrs']['data']) && isset($block['attrs']['data'][$field_name])) {
            $output = $block['attrs']['data'][$field_name];
            // console_log("Field '$field_name' found with value: " . print_r($output, true));
            return $output;
        }
    }

    // console_log("Field '$field_name' not found in any block.");
    return false; 
}

?>