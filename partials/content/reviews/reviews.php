<?php

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('reviews-slider-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

?>

<div class="reviews slider <?= $className; ?>>
	<div class="slider" id="<?= $anchor; ?>">
		<?php
		$args = array(
			'post_type' => 'Review',
			'posts_per_page' => -1,
			'orderby' => 'date',
			'order' => 'DESC',
			'post_status' => 'publish',
			'post__not_in' => array(get_the_ID()),
		);
	
		$query = new WP_Query($args);
	
		while($query->have_posts()) : $query->the_post();
			$id = get_the_ID();
			$quote = get_field('quote', $id);
			$image = get_field('image', $id);
			$name = get_field('name', $id);
			$function = get_field('function', $id);
			?>
	
			<div class="slide">
				<?php get_template_part('partials/components/quote', null, [
					'quote' => $quote,
					'image_url' => $image ? $image['sizes']['thumbnail'] : '',
					'name' => $name,
					'function' => $function,
				]); ?>
			</div>
	
			<?php
		endwhile;
		wp_reset_postdata();
		if (!$query->have_posts()) { ?>
			<?php for ($i=0; $i < 3; $i++) { ?>
				<div class="slide">
					<?php get_template_part('partials/components/quote', null, [
						'quote' => 'Consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
						'image_url' => 'https://thispersondoesnotexist.com',
						'name' => 'John Doe',
						'function' => 'Developer',
					]); ?>
				</div>
			<?php } ?>
	
		<?php } ?>
	</div>
	<div class="slider-controls btn-container end" id="<?= $anchor; ?>-controls">
		<button class="btn btn--overlay btn--no-text" data-icon="back" aria-label="Previous slide"></button>
		<button class="btn btn--overlay btn--no-text" data-icon="arrow" aria-label="Next slide"></button>
	</div>
	<script>
		if (typeof tns === 'function') {
			var slider = tns({
				container: '#<?= $anchor; ?>',
				responsive: {
					0: {
						items: 1,
						gutter: 16,
					},
					640: {
						items: 2,
					},
					1280: {
						items: 3,
						gutter: 32,
					}
				},
				slideBy: 1,
				mouseDrag: false,
				controls: true,
				controlsText: ['',''],
				controlsPosition: 'bottom',
				controlsContainer: '#<?= $anchor; ?>-controls',
				nav: false,
				navPosition: 'bottom',
				center: false,
				lazyload: true,
				loop: false,
				autoplay : false,
				autoHeight: false,
				speed: 600,
				swipeAngle: 35,
				preventScrollOnTouch: 'auto',
				autoplayButtonOutput: false,
			});
		} else {
			const slides = document.querySelectorAll('#<?= $anchor; ?> > *');
			// remove all but first slide
			slides.forEach((slide, index) => {
				if (index > 0) {
					slide.remove();
				}
			});
		}
	</script>
</div>