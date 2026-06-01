// wait until DOM is ready
document.addEventListener('DOMContentLoaded', function (event) {
	gsap.registerPlugin(
		ScrollTrigger,
		SplitText,
		ScrollSmoother,
	);

	window.addEventListener('load', () => animate(), false);
	window.addEventListener(
		'resize',
		() => {
			ScrollTrigger.refresh();
			ScrollSmoother.refresh();
		},
		false,
	);

	function animate() {
		const duration = 0.6;
		const stagger = 0.1;

		// Smooth scrolling and parallax effects
		if (document.querySelector('#smooth-wrapper')) {
			ScrollSmoother.create({
				wrapper: '#smooth-wrapper',
				content: '#smooth-content',
				smooth: 0.25,
				effects: true,
			});
		}

		// Animate text
		document.fonts.ready.then(() => {
			// Split text into words and lines
			const main = document.querySelector('main:not(.woocommerce)');
			if (!main) return;
			const splitElements = main.querySelectorAll(
				'.split, h1, h2, blockquote > *',
			);
			splitElements.forEach((el) => {
				// fix for split-text text-wrap: balance not working
				// source: https://gsap.com/docs/v3/Plugins/SplitText/#tips--limitations
				el.classList.add('split-text');

				const splitText = new SplitText(el, {
					type: 'lines, words',
					mask: 'lines',
				});
				gsap.from(splitText.words, {
					yPercent: 100,
					opacity: 0,
					duration,
					stagger,
					scrollTrigger: {
						trigger: el,
						start: 'top 90%',
					},
				});
				// Fix line height clipping for SplitText masks
				if (splitText.masks && splitText.lines) {
					fixMask({
						elements: splitText.lines,
						masks: splitText.masks,
					});
				}
			});
		});

		// animate similar items in containers
		const cardContainers = document.querySelectorAll(
			'.card-container, .grid-container, .step-container, .bento-container',
		);
		cardContainers.forEach((container) => {
			const items = Array.from(container.children);
			gsap.from(items, {
				y: 16,
				opacity: 0,
				duration: 0.3,
				stagger: 0.15,
				scrollTrigger: {
					trigger: container,
					start: 'top 90%',
					end: 'top 60%',
					toggleActions: 'play none none none',
				},
			});
		});

		// animate partner logos
		const partnerLogoSections =
			document.querySelectorAll('section.partners');
		partnerLogoSections.forEach((section) => {
			const logos = section.querySelectorAll('a');
			gsap.from(logos, {
				opacity: 0,
				y: 20,
				stagger: 0.2,
				duration: 0.5,
				scrollTrigger: {
					trigger: section,
					start: 'top 80%',
					end: 'top 50%',
				},
			});
		});
	}

	function fixMask({ elements, masks }, baseLineHeight = 1.3) {
		const [firstElement] = elements;
		const lineHeight = parseFloat(
			gsap.getProperty(firstElement, 'line-height', 'em'),
		);
		const lineHeightDifference = lineHeight - baseLineHeight;

		masks.forEach((mask, i) => {
			const isFirstMask = i === 0;
			const isLastMask = i === masks.length - 1;

			const marginTop = isFirstMask
				? `${0.5 * lineHeightDifference}em`
				: '0';
			const marginBottom = isLastMask
				? `${0.5 * lineHeightDifference}em`
				: `${lineHeightDifference}em`;

			gsap.set(mask, {
				lineHeight: baseLineHeight,
				marginTop,
				marginBottom,
			});
		});
	}
});
