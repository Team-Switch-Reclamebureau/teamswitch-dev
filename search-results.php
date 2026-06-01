<?php

$search = isset($_GET["s"]) ? trim(preg_replace('/\s+/', ' ', $_GET["s"])) : ""; 
$search_title = get_field('search_title', 'option') ?: 'Zoeken';
$search_placeholder = get_field('search_placeholder', 'option') ?: 'Typ om te zoeken';
$search_button_text = get_field('search_button_text', 'option') ?: 'Zoeken';

$search_result_text = get_field('search_result_text', 'option', true, true) ?: 'resultaat voor <strong>[param=s]</strong>';
$search_results_text = get_field('search_results_text', 'option', true, true) ?: 'resultaten voor <strong>[param=s]</strong>';
$search_no_results_text = get_field('search_no_results_text', 'option', true, true) ?: 'Geen resultaten voor <strong>[param=s]</strong>. Probeer een andere zoekterm';

global $post_types;
$posts_args = array(
    'post_type' => $post_types,
    'posts_per_page' => -1,
    'post_status' => 'publish',
    's' => $search, 
    'orderby' => 'title',
    'order' => 'ASC'
);
$posts = new WP_Query($posts_args);

// Arrays to separate results
$acf_title_results = [];
$excerpt_results = [];

// Loop through posts to categorize results
if ($posts->have_posts()) {
    while ($posts->have_posts()) {
        $posts->the_post();
        $id = get_the_ID();
        $title = get_the_title($id);
        $post_type = get_post_type($id);

        // Perform search in any ACF field inside any Gutenberg block
        $text = search_acf_blocks($search, $id);

        // Fallback to excerpt if no ACF fields or title matches the search term
        $excerpt = has_excerpt($id) ? get_the_excerpt($id) : wp_trim_words(get_the_content(), 55);

        // If the title or ACF fields contain the search term
        if (!empty($text) || stripos($title, $search) !== false) {
            // Apply limit_output and highlight search term in the ACF/title content
            if ($text) {
                $text = limit_output($text, $search);
                $text = preg_replace('/(' . preg_quote($search, '/') . ')/i', '<span class="highlight">$1</span>', $text);
            }

            $acf_title_results[] = [
                'id' => $id,
                'title' => $title,
                'permalink' => get_permalink($id),
                'post_type_label' => get_post_type_object($post_type)->labels->singular_name,
                // Ensure the content is filled either with the search result or the excerpt
                'content' => !empty($text) ? $text : $excerpt,
            ];
        } else {
            // Fallback to excerpt if no text is found
            if ($excerpt) {
                $excerpt = limit_output($excerpt, $search);
                $excerpt = preg_replace('/(' . preg_quote($search, '/') . ')/i', '<span class="highlight">$1</span>', $excerpt);
            }

            // If the excerpt contains the search term or is empty
            $excerpt_results[] = [
                'id' => $id,
                'title' => $title,
                'permalink' => get_permalink($id),
                'post_type_label' => get_post_type_object($post_type)->labels->singular_name,
                'content' => $excerpt, 
            ];
        }
    }
}

// Total number of found posts
$found = count($acf_title_results) + count($excerpt_results);

?>

<section class="search-results bg-white">
    <div class="wrapper">
        <div class="container">
            <h1 class="search-title"><?= $search_title; ?></h1>

            <!-- Search Form -->
            <form action="<?= esc_url(home_url('/')); ?>" class="search-form">
                <input type="text" name="s" value="<?= esc_attr($search); ?>" placeholder="<?= $search_placeholder; ?>" tabindex="1" autofocus>
                <button type="submit" class="btn btn--primary" data-icon="search"><?= $search_button_text; ?></button>
            </form>

            <?php if (empty($search)): ?>
                <article> 
                    <!-- <p class="no-results-message">Vul een zoekterm in</p> -->
                </article>
            <?php else : ?>
                <span class="search-amount">
                    <?php if ($found === 1): ?>
                        <p><?= $search_result_text; ?></p>
                    <?php elseif ($found > 0): ?>
                        <p><?= $search_results_text; ?></p>
                    <?php endif; ?>
                </span>

                <article class="search-results">
                    <?php if ($found > 0): ?>

                        <!-- Display ACF or Title Results First -->
                        <?php if (count($acf_title_results) > 0): ?>
                            <?php foreach ($acf_title_results as $result): ?>
                                <a href="<?= esc_url($result['permalink']); ?>" class="search-result">
                                    <div class="heading">
                                        <h2><?= esc_html($result['title']); ?></h2>
                                        <span class="post-type-label"><?= esc_html($result['post_type_label']); ?></span> 
                                    </div>
                                    <div class="content">
                                        <?= $result['content']; ?> 
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Display Excerpt Results Last -->
                        <?php if (count($excerpt_results) > 0): ?>
                            <?php foreach ($excerpt_results as $result): ?>
                                <a href="<?= esc_url($result['permalink']); ?>" class="search-result">
                                    <div class="heading">
                                        <h2><?= esc_html($result['title']); ?></h2>
                                        <span class="post-type-label"><?= esc_html($result['post_type_label']); ?></span> 
                                    </div>
                                    <div class="content">
                                        <?= $result['content']; ?> 
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <div class="no-results-message"><?= $search_no_results_text; ?></div>
                    <?php endif; ?>
                </article>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </div>
</section>
