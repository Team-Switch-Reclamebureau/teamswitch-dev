gsap.utils.toArray('section.portal').forEach((portalSection) => {
	let portal = portalSection.querySelector('.portal');
	let portalImage = portalSection.querySelector('.portal img');
	let portalContent = portalSection.querySelector(
		'.portal .acf-innerblocks-container',
	);
	gsap.fromTo(
		portal,
		{
			maskSize: '100% 30%',
		},
		{
			maskSize: '250% 250%',
			ease: 'none',
			scrollTrigger: {
				trigger: portal,
				start: 'middle middle',
				end: '+=1000',
				scrub: 1,
				pin: true,
				pinSpacing: true,
			},
		},
	);
	gsap.fromTo(
		portalImage,
		{
			scale: 1,
		},
		{
			scale: 1.1,
			ease: 'none',
			scrollTrigger: {
				trigger: portal,
				start: 'top middle',
				end: '+=1000',
				scrub: 1,
				// markers: true,
				// pin: true,
			},
		},
	);
	gsap.fromTo(
		portalContent,
		{
			y: '100%',
		},
		{
			y: '0',
			ease: 'none',
			scrollTrigger: {
				trigger: portal,
				start: 'top middle',
				end: '+=1000',
				scrub: 1,
				// pin: true,
			},
		},
	);
});
