jQuery(document).ready(function () {
	const searchButton = document.querySelector('.btn--search');
	const searchContainer = document.querySelector('.search__box');
	const searchInput = searchContainer.querySelector('input');
	const menu = document.querySelector('.header__menu');
	const searchForm = searchContainer.querySelector('form');
	const searchSuggestions = document.querySelector('.search__suggestions');
	const body = document.querySelector('body');

	let searchOpen = false;

	// Utility function to clean the search input
	function cleanInput(input) {
		return input
			.trim()
			.replace(/[^a-zA-Z0-9 ]/g, '')
			.replace(/\s+/g, ' ');
	}

	// Toggle search visibility
	function toggleSearch(open = true) {
		searchContainer.classList.toggle('active', open);
		menu.classList.toggle('hidden', open);
		searchSuggestions.classList.toggle('active', open);
		searchButton.classList.toggle('active', open);
		searchOpen = open;
		if (open) searchInput.focus();
		else searchInput.blur();
	}

	// Close search when the header is scrolled out
	function handleScroll() {
		if (body.classList.contains('scrolled')) {
			toggleSearch(false);
		}
	}

	// Close search on scroll down
	document.addEventListener('scroll', handleScroll);

	// Open search with "/" or Command/Ctrl + K, close with Escape
	document.addEventListener('keydown', function (e) {
		if ((e.metaKey || e.ctrlKey) && e.key === 'k' && !searchOpen) {
			e.preventDefault();
			toggleSearch(true);
		}
		if (e.key === 'Escape' && searchOpen) {
			toggleSearch(false);
		}
	});

	// Handle Arrow key navigation for search suggestions
	document.addEventListener('keydown', (e) => {
		if (!searchOpen) return;
		const activeItem = document.querySelector('.search__suggestion.active');
		const visibleItems = Array.from(
			document.querySelectorAll('.search__suggestion:not(.hidden)')
		);

		if (e.key === 'ArrowDown') {
			e.preventDefault();
			if (!activeItem && visibleItems.length > 0) {
				visibleItems[0].classList.add('active');
			} else if (activeItem) {
				let currentIndex = visibleItems.indexOf(activeItem);
				if (currentIndex < visibleItems.length - 1) {
					activeItem.classList.remove('active');
					visibleItems[currentIndex + 1].classList.add('active');
					scrollToItem(visibleItems[currentIndex + 1]);
				}
			}
		}

		if (e.key === 'ArrowUp') {
			e.preventDefault();
			if (activeItem) {
				let currentIndex = visibleItems.indexOf(activeItem);
				if (currentIndex > 0) {
					activeItem.classList.remove('active');
					visibleItems[currentIndex - 1].classList.add('active');
					scrollToItem(visibleItems[currentIndex - 1]);
				} else {
					activeItem.classList.remove('active');
					searchInput.focus();
				}
			}
		}

		if (e.key === 'Enter') {
			e.preventDefault();
			if (activeItem) {
				activeItem.click();
			} else {
				searchInput.value = cleanInput(searchInput.value);
				searchForm.submit();
			}
		}
	});

	// Show search suggestions based on input
	searchInput.addEventListener('input', function () {
		const searchValue = searchInput.value.toLowerCase();
		const searchItems = document.querySelectorAll('.search__suggestion');
		const noSuggestionsMessage = document.querySelector(
			'.no-suggestions-message'
		);

		let matches = 0;
		searchItems.forEach((item) => {
			const itemText = item.innerText.toLowerCase();
			item.classList.toggle(
				'hidden',
				itemText.indexOf(searchValue) === -1
			);
			if (!item.classList.contains('hidden')) matches++;
		});

		// Show or hide the no-suggestions-message based on whether there are matches
		if (matches === 0) {
			noSuggestionsMessage.classList.remove('hidden');
		} else {
			noSuggestionsMessage.classList.add('hidden');
		}

		searchSuggestions.classList.toggle('hidden', matches === 0);
	});

	// Add event listener to the no-suggestions-message to submit the form on click
	const noSuggestionsMessage = document.querySelector(
		'.no-suggestions-message'
	);
	noSuggestionsMessage.addEventListener('click', function () {
		searchForm.submit();
	});

	// Remove active suggestion when typing
	searchInput.addEventListener('input', function () {
		const activeItem = document.querySelector('.search__suggestion.active');
		if (activeItem) {
			activeItem.classList.remove('active');
			searchInput.focus();
		}
	});

	// Remove active suggestion on backspace
	searchInput.addEventListener('keydown', function (e) {
		if (
			e.key === 'Backspace' &&
			document.querySelector('.search__suggestion.active')
		) {
			document
				.querySelector('.search__suggestion.active')
				.classList.remove('active');
			searchInput.focus();
		}
	});

	// Open search on button click, trim and submit on second click
	searchButton.addEventListener('click', function (e) {
		e.preventDefault();
		if (!searchOpen) {
			toggleSearch(true);
		} else {
			searchInput.value = cleanInput(searchInput.value);
			searchForm.submit();
		}
	});

	// Close search on clicking outside the search box
	document.addEventListener('click', function (e) {
		const searchSuggestions = document.querySelector(
			'.search__suggestions'
		);
		if (
			searchOpen &&
			!searchContainer.contains(e.target) &&
			!searchButton.contains(e.target) &&
			!searchSuggestions.contains(e.target)
		) {
			// Close the search only if the click is outside the search container, button, and suggestions area
			toggleSearch(false);
		}
	});

	// Scroll to active suggestion
	function scrollToItem(item) {
		const padding = 48;
		const extraActiveItemPadding = 8;
		const itemTop = item.offsetTop;
		const itemHeight = item.offsetHeight;
		const suggestionsTop = searchSuggestions.scrollTop;
		const suggestionsHeight = searchSuggestions.offsetHeight;
		const itemBottom = itemTop + itemHeight;
		const suggestionsBottom = suggestionsTop + suggestionsHeight;

		// Scroll down if the item is below the visible area
		if (itemBottom + padding > suggestionsBottom) {
			searchSuggestions.scrollTop =
				itemBottom -
				suggestionsHeight +
				padding +
				extraActiveItemPadding;
		}

		// Scroll up if the item is above the visible area
		if (itemTop - padding < suggestionsTop) {
			searchSuggestions.scrollTop = itemTop - padding;
		}
	}

	// Search results page

	// Trim search input before submitting on search-results page
	const searchResultsForm = document.querySelector('.search-form');
	if (searchResultsForm) {
		const searchResultsInput =
			searchResultsForm.querySelector('input[name="s"]');

		searchResultsInput.addEventListener('keydown', function (e) {
			if (e.key === 'Enter') {
				e.preventDefault();
				searchResultsInput.value = cleanInput(searchResultsInput.value);
				searchResultsForm.submit();
			}
		});

		searchResultsForm.addEventListener('submit', function () {
			searchResultsInput.value = cleanInput(searchResultsInput.value);
		});
	}

	// Custom dropdown
	const dropdown = document.querySelector('.input-dropdown');
	const dropdownToggle = dropdown.querySelector('.dropdown-toggle');
	const dropdownMenu = dropdown.querySelector('.dropdown-menu');
	const dropdownItems = dropdown.querySelectorAll('.dropdown-item');
	const hiddenInput = document.querySelector('input[name="post_type"]');
	const selectedPostTypeLabel = dropdownToggle.querySelector(
		'.selected-post-type'
	);

	// Set initial state for the dropdown based on the selected post type
	const selectedPostType = hiddenInput.value;
	dropdownItems.forEach((item) => {
		if (item.dataset.value === selectedPostType) {
			item.classList.add('selected');
			selectedPostTypeLabel.textContent = item.textContent;
		}
	});

	// Toggle dropdown visibility
	dropdownToggle.addEventListener('click', (e) => {
		e.stopPropagation();
		dropdownMenu.classList.toggle('open');
	});

	// Close dropdown when clicking outside
	document.addEventListener('click', (e) => {
		if (!dropdown.contains(e.target)) {
			dropdownMenu.classList.remove('open');
		}
	});

	// Handle item selection
	dropdownItems.forEach((item) => {
		item.addEventListener('click', () => {
			dropdownItems.forEach((i) => i.classList.remove('selected'));
			item.classList.add('selected');
			hiddenInput.value = item.dataset.value;
			selectedPostTypeLabel.textContent = item.textContent;
			dropdownMenu.classList.remove('open');
		});
	});
});
