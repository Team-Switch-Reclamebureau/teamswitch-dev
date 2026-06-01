<?php

add_action('wp_ajax_get_posts', 'switch_get_posts');
add_action('wp_ajax_nopriv_get_posts', 'switch_get_posts');
function switch_get_posts() {
    global $post_types;
    $post_type = isset($_POST['post_type']) ? $_POST['post_type'] : $post_types;
    $post_current_page = isset($_POST['post_current_page']) ? $_POST['post_current_page'] : 1;
    $post_per_page = isset($_POST['post_per_page']) ? $_POST['post_per_page'] : 6;
    $author_id = isset($_POST['author_id']) ? $_POST['author_id'] : null;
    $search_term = isset($_POST['search']) ? $_POST['search'] : null;
    $date_now = date('Ymd');
    $search_terms = isset($_POST['search']) ? $_POST['search'] : '';
    $view = isset($_POST['view']) ? $_POST['view'] : 'small';
    $link = isset($_POST['link']) ? $_POST['link'] : false;
    $static = isset($_POST['static']) ? $_POST['static'] : false;
    $title = isset($_POST['title']) ? $_POST['title'] : false;
    $parent_url = isset($_POST['parent_url']) ? $_POST['parent_url'] : false;

    $body = '';

    // wait for a second
    sleep(1);

    $args = array(
        'post_type' => $post_type,
        'post_status' => 'publish',
        'posts_per_page' => $post_per_page,
        'paged' => $post_current_page,
        'orderby' => 'title',
        'order' => 'ASC'
    );
    
    $post_query = new WP_Query($args);
    if ($post_query->have_posts()) :
        while ( $post_query->have_posts() ) :
            $post_query->the_post();
            $post_id = get_the_ID('id');
            $post_title = get_the_title();
    
            ob_start();
            get_template_part('partials/components/card', 'card', [
                'id' => $post_id
            ]);
            $body .= ob_get_contents();
            ob_end_clean();

        endwhile;
    endif;
    
    wp_reset_postdata();

    // if static is true and there are more posts available, show a button
    if ($static && $post_query->max_num_pages > $post_current_page) {
        $body .= '<div class="btn-container end">
            <a class="btn btn--secondary" href="'.$parent_url.'">
                            Meer '.$title.'
                        </a>
        </div>';
    }

    $response['amount'] = $post_query->found_posts;
    $response['has_more'] = $post_query->max_num_pages > $post_current_page;
    $response['body'] = $body;
    echo json_encode($response);

    exit; // leave ajax call
}