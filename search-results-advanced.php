<?php

$search = isset($_GET["s"]) ? trim(preg_replace('/\s+/', ' ', $_GET["s"])) : ""; 
$dropdown_post_type = isset($_GET["post_type"]) ? $_GET["post_type"] : "any";

// Get all available post types, excluding some unnecessary ones
$post_types = get_post_types(['public' => true], 'objects');
$excluded_post_types = ['attachment', 'revision', 'nav_menu_item', 'post']; 

// Get the label for the selected post type or use "Algemeen" for "any"
$post_type_label = $dropdown_post_type === 'any' ? 'Algemeen' : $post_types[$dropdown_post_type]->labels->name;

// Query: Searching for selected post type or all post types if 'any' is selected
$posts_args = array(
    'post_type' => $dropdown_post_type === 'any' ? 'any' : $dropdown_post_type,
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

<section class="main-search bg-white">
    <div class="wrapper">
        <div class="container">
            <h1 class="search-title">Zoekresultaten</h1>

            <!-- Search Form -->
            <form action="<?= esc_url(home_url('/')); ?>" class="search-form">
                <input type="text" name="s" value="<?= esc_attr($search); ?>" placeholder="Typ om te zoeken" tabindex="1" autofocus>
                
                <!-- Dropdown inside input for filtering post types -->
                <!-- <div class="input-dropdown">
                    <div class="dropdown-toggle" type="button">
                        <span class="selected-post-type"></span>
                        <img src="<?= get_template_directory_uri(); ?>/img/icon/feather/filter.svg" alt="Filter Icon">
                    </div>
                    <div class="dropdown-menu">
                        <div class="dropdown-item" data-value="any">Alle</div>
                        <?php foreach ($post_types as $post_type_slug => $post_type_obj) : ?>
                            <?php if (!in_array($post_type_slug, $excluded_post_types)) : ?>
                                <div class="dropdown-item" data-value="<?= esc_attr($post_type_slug); ?>">
                                    <?= esc_html($post_type_obj->labels->name); ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div> -->

                <input type="hidden" name="post_type" id="post_type" value="<?= $dropdown_post_type; ?>"> <!-- Hidden field -->
                <button type="submit" class="btn btn--primary" data-icon="search">Zoeken</button>
            </form>

            <!-- Check if no search term and "All" is selected -->
            <?php if (empty($search) && $dropdown_post_type === 'any'): ?>
                <article> 
                    <p class="no-results-message">Vul een zoekterm in of selecteer een filter optie</p>
                </article>
            <?php elseif (!empty($search) || $dropdown_post_type !== 'any'): ?>
                <span class="search-amount">
                    <?php if ($found): ?>
                        <p>
                            <?= $found === 1 ? $found . ' resultaat' : $found . ' resultaten'; ?> 
                            voor <strong class="highlight"><?= esc_html($search ?: '...'); ?></strong>
                            <?php if ($dropdown_post_type !== 'any'): ?>
                                in <strong><?= esc_html($post_type_label); ?></strong>
                            <?php endif; ?>
                        </p>
                    <?php else: ?>
                        <p>
                            Geen resultaten gevonden voor <strong><?= esc_html($search ?: '...'); ?></strong>
                            <?php if ($dropdown_post_type !== 'any'): ?>
                                in <strong><?= esc_html($post_type_label); ?></strong> 
                            <?php endif; ?>
                        </p>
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
                        <p class="no-results-message">Geen resultaten gevonden voor <strong><?= esc_html($search ?: $post_type_label); ?></strong>. Probeer een andere zoekterm.</p>
                    <?php endif; ?>
                </article>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </div>
</section>
