gsap.utils
	.toArray('section.floating-images')
	.forEach((floatingImagesSection) => {
		let floatingImages =
			floatingImagesSection.querySelectorAll('.image-container');
		floatingImages.forEach((floatingImage, i) => {
			let direction = [
				{ x: -100, y: '-100%', rotate: -10, scale: 0.6, blur: 5 },
				{ x: 125, y: '-50%', rotate: 5, scale: 0.7, blur: 2 },
				{ x: -150, y: '-40%', rotate: 6, scale: 0.4, blur: 4 },
				{ x: 175, y: '-10%', rotate: -8, scale: 0.9, blur: 3 },
			];
			gsap.from(floatingImage, {
				y: direction[i].y,
				x: direction[i].x,
				rotate: direction[i].rotate,
				scale: direction[i].scale,
				filter: `blur(${direction[i].blur}px)`,
				ease: 'none',
				scrollTrigger: {
					trigger: floatingImagesSection,
					start: 'top 100%',
					end: 'top 20%',
					scrub: 2,
				},
			});
		});
	});
