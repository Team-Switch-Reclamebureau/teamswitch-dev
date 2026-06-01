jQuery(document).ready(function () {
	// dropdown menus
	const dropdowns = document.querySelectorAll('.dropdown');
	dropdowns.forEach(function (dropdown) {
		const buttons = dropdown.querySelectorAll(
			'button, li.menu-item-has-children',
		);

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function (event) {
				event.stopPropagation();
				btn.classList.toggle('active');

				// deactivate other buttons in the same dropdown, but only the siblings, not parents
				// this is to prevent closing the dropdown when clicking on the same button
				// and to prevent closing the dropdown when clicking on a child element
				const siblings = Array.prototype.filter.call(
					btn.parentNode.children,
					function (sibling) {
						return sibling !== btn;
					},
				);
				siblings.forEach(function (sibling) {
					sibling.classList.remove('active');
				});

				// deactivate other buttons in other dropdowns
				dropdowns.forEach(function (d) {
					if (d !== dropdown) {
						const activeButtons = d.querySelectorAll(
							'button.active, li.menu-item-has-children.active',
						);
						activeButtons.forEach(function (activeBtn) {
							activeBtn.classList.remove('active');
						});
					}
				});
			});
		});

		window.addEventListener('click', function (event) {
			if (!dropdown.contains(event.target)) {
				deactivateButtons();
			}
		});

		window.addEventListener('scroll', function () {
			// deactivateButtons();
		});

		function deactivateButtons() {
			dropdowns.forEach(function (d) {
				if (d !== dropdown) {
					const activeButtons = d.querySelectorAll(
						'button.active, li.menu-item-has-children.active',
					);
					activeButtons.forEach(function (activeBtn) {
						activeBtn.classList.remove('active');
					});
				}
			});
			buttons.forEach(function (btn) {
				btn.classList.remove('active');
			});
		}
	});

	// add scrolled class to body
	var currentY,
		previousY,
		bottom,
		top = 0;

	function addScrolledClass() {
		const body = document.querySelector('body');
		currentY = window.scrollY;

		if (currentY > 16) {
			body.classList.add('scrolled');
		} else {
			body.classList.remove('scrolled');
		}

		// user is scrolling down
		if (previousY < currentY) {
			bottom = currentY; // update the bottom position

			if (currentY > top + 264) {
				body.classList.add('scrolled-down');
				body.classList.remove('scrolled-up');
			}
		}

		// user is scrolling up
		if (previousY > currentY) {
			top = currentY; // update the top position

			if (currentY < bottom - 32) {
				body.classList.add('scrolled-up');
				body.classList.remove('scrolled-down');
			}
		}

		// update previous scroll position to current one
		previousY = currentY;

		const sections = document.querySelectorAll('section');
		const sectionsReversed = Array.prototype.slice.call(sections).reverse();
		const header = document.querySelector('header');

		sectionsReversed.forEach(function (section) {
			if (isTopElement(section)) {
				section.classList.add('in-view');
				var isLight = section.classList.contains('background-light');
				if (isLight) {
					header.classList.add('invert');
				} else {
					header.classList.remove('invert');
				}
			} else {
				section.classList.remove('in-view');
			}
		});

		function isTopElement(el) {
			var rect = el.getBoundingClientRect();
			return rect.bottom > 32;
		}
	}

	document.addEventListener('scroll', addScrolledClass);
	addScrolledClass();

	// add mobile menu toggle
	const mobileMenuToggle = document.querySelector('#mobile-menu-toggle');
	const mobileMenu = document.querySelector('.mobile__menu');
	const mobileMenuShadow = document.querySelector('.mobile__menu-shadow');
	if (mobileMenuToggle && mobileMenu) {
		mobileMenuToggle.addEventListener('click', function () {
			mobileMenu.classList.toggle('active');
			mobileMenuShadow.classList.toggle('active');
			document.body.classList.toggle('mobile-menu-open');
			mobileMenuToggle.classList.toggle('active');
		});
	}

	// close mobile menu on click outside
	window.addEventListener('click', function (event) {
		if (
			mobileMenu &&
			mobileMenuToggle &&
			mobileMenu.classList.contains('active') &&
			!mobileMenu.contains(event.target) &&
			!mobileMenuToggle.contains(event.target)
		) {
			mobileMenu.classList.remove('active');
			mobileMenuShadow.classList.remove('active');
			document.body.classList.remove('mobile-menu-open');
			mobileMenuToggle.classList.remove('active');
		}
	});

	// mobile sub-menu toggle
	const mobileSubMenuToggles = document.querySelectorAll('.btn--menu-toggle');
	if (mobileSubMenuToggles) {
		mobileSubMenuToggles.forEach(function (toggle) {
			toggle.addEventListener('click', function (event) {
				event.preventDefault();
				event.stopPropagation();

				const parentLi = toggle.closest('li');
				const subMenu = parentLi && parentLi.querySelector('.sub-menu');

				if (!subMenu || !parentLi) return;

				// toggle only classes (menu opens/closes via CSS)
				parentLi.classList.toggle('active');
				toggle.classList.toggle('active');
				subMenu.classList.toggle('active');
			});
		});
	}

	// activate hash-based menu items based on window.location.hash
	function updateHashMenuItems() {
		const hash = window.location.hash;
		const hashMenuItems = document.querySelectorAll(
			'#navigation a[href*="#"], .mobile__menu-list a[href*="#"]',
		);
		hashMenuItems.forEach(function (link) {
			const li = link.closest('li');
			if (!li) return;
			const linkUrl = new URL(link.href, window.location.origin);
			const currentUrl = new URL(window.location.href);
			const sameBase =
				linkUrl.pathname === currentUrl.pathname &&
				linkUrl.origin === currentUrl.origin;
			const hashMatches = hash && linkUrl.hash === hash;
			if (sameBase && hashMatches) {
				li.classList.add('current-menu-item');
			} else {
				li.classList.remove('current-menu-item');
			}
		});
	}
	updateHashMenuItems();
	window.addEventListener('hashchange', updateHashMenuItems);
});
