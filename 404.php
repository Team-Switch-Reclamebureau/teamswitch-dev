<?php

get_header();

// vars
$not_found_id = get_field('404_page', 'option');

if ($not_found_id) :

$args = array(
    'p' => $not_found_id,
    'post_type' => 'page',
    'post_status' => 'publish',
    'posts_per_page' => 1
);
$the_query = new WP_Query( $args );

?>

<main>
	<article>

		<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
			<?php the_content(); ?>
		<?php endwhile; ?>
		
		<?php wp_reset_query(); ?>

	</article>
</main>

<?php else : ?> 

<main>
    <article>
        <section>
            <div class="wrapper bg-white">
                <div class="text-container">
                    <h1><?= __('404 - pagina niet gevonden', 'switch'); ?></h1>
                    <p><?= __('Please select a "page not found" page in the options. If not there, make one with the name "404_page" that returns an ID.', 'switch'); ?></p>
                </div>
            </div>
        </section>
    </article>
</main>
<?php endif;

get_footer(); ?>

?>