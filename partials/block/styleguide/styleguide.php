<!-- This block has no styling and code on purpose, this is just for checking contrast and styling of headings -->

<?php

$styles = [
	'white',
	'light',
	'primary',
	'dark',
	'black',
	'secondary',
	'transparent'
];

// Loop through each style and create a section for it
foreach ($styles as $style) { ?>
	<section class="styleguide bg-<?= $style; ?>">
		<div class="wrapper">
			<div class="text-container">
				<h1>Style Guide heading for bg-<?= $style; ?></h1>
				<p>The title above is an example of an <strong>H1</strong> heading.</p>
				<h2>This is the second heading</h2>
				<p>This is an example of a paragraph. It can contain <a href="#">links</a>, <strong>bold text</strong>, and <em>italic text</em>.</p>
				<h3>This is the third heading lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi, modi.</h3>
				<p>Here is a list of items:</p>
				<ul>
					<li>First item</li>
					<li>Second item</li>
					<li>Third item</li>
				</ul>
				<h4>This is the fourth heading lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi, modi.</h4>
				<p>And here is a numbered list:</p>
				<ol>
					<li>First item</li>
					<li>Second item</li>
					<li>Third item</li>
				</ol>
				<h5>This is the fifth heading lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi, modi.</h5>
				<p>Finally, here is a blockquote:</p>
				<blockquote>
					<p>"This is a quote from someone important."</p>
				</blockquote>
			</div>
			<div class="btn-container">
				<a href="#" class="btn btn--primary" data-icon="arrow">Primary Button</a>
				<a href="#" class="btn btn--secondary" data-icon="arrow">Secondary Button</a>
				<a href="#" class="btn btn--minimal" data-icon="arrow">Tertiary Button</a>
			</div>
			<div class="text-container">
				<h2>Lorem, ipsum dolor sit amet consectetur adipisicing elit.</h2>
			</div>
			<div class="card-container">
				<?php
				for ($i = 0; $i < 3; $i++) {
					$button = [
						'text' => 'Lees meer',
						'url' => '#',
						'icon' => 'arrow',
					];
					get_template_part('partials/components/card', 'card', [
						'title' => 'Lorem ipsum dolor sit amet',
						'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nisi, modi.',
						'image' => 'https://placehold.co/640x480',
						'button' => $button,
						'type' => 'manual'
					]);
				}
				?>
			</div>
		</div>
	</section>
<?php } ?>