<?php

if ( ! wp_script_is( 'tiny-slider', 'enqueued' ) ) {
	wp_enqueue_script('tiny-slider', get_template_directory_uri() . '/js/vendor/tiny-slider/tiny-slider-2.9.3.switch.js', [], '2.9.3');
	wp_enqueue_style('tiny-slider', get_template_directory_uri() . '/js/vendor/tiny-slider/tiny-slider-2.9.4.css', [], '2.9.4');
}

$block_json = isset($block) ? $block : [];
$anchor = isset($block_json['anchor']) ? esc_attr($block_json['anchor']) : wp_unique_id('image-slider-');
$className = isset($block_json['className']) ? esc_attr($block_json['className']) : '';

$images = get_field('images');
$aspect_ratio = get_field('aspect_ratio') ?: '4-3';
$visible_images = get_field('visible_images') ?: 1;
$center = get_field('center');
$tease = get_field('tease');
$show_dots = get_field('show_dots');
$show_arrows = get_field('show_arrows');
$loop = get_field('loop');
$autoplay = get_field('autoplay');

if ($images) { ?>
	<div class="image-slider slider <?= $className; ?>">
		<div class="slider" id="<?= $anchor; ?>"> 
			<?php foreach ($images as $image) { ?>
				<div class="slide">
					<div class="image-container ar-<?= $aspect_ratio; ?>">
						<!-- <img class="tns-lazy-img" data-src="<?= $image['sizes']['640-0-0']; ?>" alt="<?= $image['alt']; ?>"> -->
						<img loading="lazy" src="<?= $image['sizes']['640-0-0']; ?>" alt="<?= $image['alt']; ?>">
					</div>
				</div>
			<?php } ?>
		</div>
		<?php if ($show_dots) { ?>
			<div class="slider-nav" id="<?= $anchor; ?>-nav">
				<?php foreach ($images as $index => $image) { ?>
					<button class="dot" data-slide-to="<?= $index; ?>"></button>
				<?php } ?>
			</div>
		<?php } ?>
		<?php if ($show_arrows) { ?>
			<div class="slider-controls btn-container" id="<?= $anchor; ?>-controls">
				<button class="btn btn--overlay btn--no-text" data-icon="back"></button>
				<button class="btn btn--overlay btn--no-text" data-icon="arrow"></button>
			</div>
		<?php } ?>
	</div>
	<script>
		if (typeof tns === 'function') {
			var slider = tns({
				container: '#<?= $anchor; ?>',
				responsive: {
					1: {
						items: 1,
						edgePadding: <?= $tease ? 32 : 0; ?>,
						gutter: 16,
					},
					640: {
						items: <?= $visible_images; ?>,
						edgePadding: <?= $tease ? 32 : 0; ?>,
					},
					// 960: {
					// 	edgePadding: <?= $tease ? 64 : 0; ?>,
					// 	gutter: 32,
					// },
					// 1280: {
					// 	// edgePadding: 0,
					// },
				},
				slideBy: 1,
				mouseDrag: false,
				controls: <?= $show_arrows ? 'true' : 'false'; ?>,
				controlsText: ['',''],
				controlsPosition: 'bottom',
				controlsContainer: '#<?= $anchor; ?>-controls',
				nav: <?= $show_dots ? 'true' : 'false'; ?>,
				navPosition: 'bottom',
				navContainer: '#<?= $anchor; ?>-nav',
				center: <?= $center ? 'true' : 'false'; ?>,
				lazyload: true,
				loop: <?= $loop ? 'true' : 'false'; ?>,
				autoplay : <?= $autoplay ? 'true' : 'false'; ?>,
				autoplayButtonOutput: false,
				autoHeight: false,
				speed: 600,
				swipeAngle: 35,
				preventScrollOnTouch: 'auto',
			});
		}
	</script>
<?php } else { ?>
	<div class="text-container">
		<h3>Image slider</h3>
		<p>Select images to display in the slider.</p>
	</div>
<?php } ?>