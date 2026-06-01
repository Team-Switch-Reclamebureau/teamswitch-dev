<?php get_header(); ?>

<main id="goto-content" class="<?= get_post_type(); ?>">
	<article>
		
		<?php while ( have_posts() ) : the_post(); ?>
			<?php the_content(); ?>
		<?php endwhile; ?>

		<?php wp_reset_query(); ?>

		<?php get_footer(); ?>
	</article>
</main>

