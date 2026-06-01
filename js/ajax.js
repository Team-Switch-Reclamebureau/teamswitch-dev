jQuery(document).ready(function ($) {
	// get site url

	let skeleton = `
	<div class="card skeleton">
		<div class="image-container shimmer"></div>
		<div class="text-container">
			<h3 class="shimmer"></h3>
			<p class="shimmer"></p>
		</div>
	</div>
	`;

	function fetchAjax() {
		const ajaxContainers = document.querySelectorAll('[data-ajaxaction]');
		ajaxContainers.forEach((container) => {
			if (!container.dataset.ajaxurl) return;
			if (!container.dataset.ajaxaction) return;

			switch (container.dataset.ajaxaction) {
				case 'get_courses':
					getCourses(container);
					break;

				case 'get_page_content':
					getContent(container);
					break;

				case 'get_posts':
					getPosts(container);
					break;

				default:
					break;
			}
		});
	}

	function getCourses(container) {
		console.log('getCourses');
		const ajaxUrl = container.dataset.ajaxurl;

		$(container).append(skeleton.repeat(container.dataset.postperpage));

		postData = {
			id: container.dataset.id,
			action: container.dataset.ajaxaction,
		};
		$.ajax({
			type: 'POST',
			url: ajaxUrl,
			dataType: 'html', // add data type
			data: postData,
			success: function (response) {
				let skeletonElements = container.querySelectorAll('.skeleton');
				$(skeletonElements).remove();
				response = JSON.parse(response);
				let body = response['body'];

				// replace container with response
				container.removeAttribute('data-ajaxaction');
				$(container).html(body);
			},
			error: function (response) {
				console.error('error');
			},
		});
	}

	function getContent(container) {
		console.log('getContent');
		const ajaxUrl = container.dataset.ajaxurl;

		postData = {
			id: container.dataset.id,
			action: container.dataset.ajaxaction,
		};
		$.ajax({
			type: 'POST',
			url: ajaxUrl,
			dataType: 'html', // add data type
			data: postData,
			success: function (response) {
				response = JSON.parse(response);
				console.log(response);
				let body = response['body'];

				// replace container with response
				container.removeAttribute('data-ajaxaction');
				$(container).html(body);
			},
			error: function (response) {
				console.error('error');
			},
		});
	}

	function getPosts(container) {
		console.log('getPosts');
		const ajaxUrl = container.dataset.ajaxurl;

		postData = {
			action: container.dataset.ajaxaction,
			post_current_page: container.dataset.postcurrentpage || 0,
			post_per_page: container.dataset.postperpage || 10,
			post_type: container.dataset.posttype || false,
			parent_url: container.dataset.parenturl || false,
			author_id: container.dataset.authorid || 0,
			view: container.dataset.view || 'small',
			link: container.dataset.link || 1,
			static: container.dataset.static || 0,
			skeletonAmount:
				container.dataset.postperpage > 0
					? container.dataset.postperpage
					: 12,
			title: container.dataset.title || postData.post_type,
			search:
				container.dataset.search && container.dataset.search !== ''
					? container.dataset.search
					: null,
			sort: container.dataset.sort || 0,
			postid: container.dataset.postid || 0,
			categories: container.dataset.categories || [],
		};

		function get_more_posts(replace = false) {
			window.removeEventListener('scroll', checkScroll);
			container.classList.add('ajax-loading');
			postData.post_current_page++;

			if (replace) {
				postData.post_current_page = 1;
				$(container).html('');
			}

			// add skeleton to container
			$(container).append(skeleton.repeat(postData.skeletonAmount));

			$.ajax({
				type: 'POST',
				url: ajaxUrl,
				dataType: 'html', // add data type
				data: postData,
				success: function (response) {
					if (replace) {
						postData.post_current_page = 1;
						$(container).html('');
					}
					response = JSON.parse(response);
					let body = response['body'];
					let has_more = response['has_more'];
					let amount = response['amount'];

					// remove skeleton from container
					container.classList.remove('ajax-loading');
					let skeletonElements =
						container.querySelectorAll('.skeleton');
					$(skeletonElements).remove();

					// add response to container
					$(container).append(body);
					if (has_more === false && !postData.static) {
						$(container).append(
							`<div class="message">Geen ${postData.title} meer</div>`
						);
						return;
					}

					if (!postData.static) {
						window.addEventListener('scroll', checkScroll);
					}
					// calculate_relative_time();
					// add_loader_to_links();
					container.removeAttribute('data-ajaxaction');
					fetchAjax();
				},
				error: function (response) {
					console.error('error');
					window.removeEventListener('scroll', checkScroll);
				},
			});
		}

		function checkScroll() {
			if (
				!postData.static &&
				window.innerHeight + window.scrollY + 960 >=
					document.body.offsetHeight
			) {
				get_more_posts(false);
			}
		}

		const searchInput = document.querySelector('#post__search'); // make unique ID
		if (searchInput) {
			let timeoutId = null;
			searchInput.addEventListener('input', (e) => {
				let input = e.target.value;
				console.log(input);

				// Clear the previous timeout
				if (timeoutId) {
					clearTimeout(timeoutId);
				}

				// Set a new timeout
				timeoutId = setTimeout(() => {
					postData.search = input;

					if (input === '') {
						get_more_posts(true);
						return;
					} else {
						get_more_posts(true);
					}
				}, 1000); // 500 milliseconds = 0.5 seconds
			});
			if (searchInput.value !== '') {
				postData.search = searchInput.value;
				get_more_posts(true);
			}
		}

		let allCheckBox = document.querySelectorAll('.messageCheckbox');
		category = {};
		allCheckBox.forEach((checkbox) => {
			checkbox.addEventListener('change', (event) => {
				console.log(event);
				if (event.target.checked) {
					category_name = event.target.name;

					if (!category[category_name]) {
						category[category_name] = [];
					}

					category[category_name].push(event.target.value);

					postData.categories = category;

					get_more_posts(true);
				} else {
					category_name = event.target.name;
					if (!category[category_name]) {
						category[category_name] = [];
					}

					let index = category[category_name].indexOf(
						event.target.value
					);
					if (index > -1) {
						category[category_name].splice(index, 1);
					}

					postData.categories = category;

					get_more_posts(true);
				}
			});
			// if checkbox is already checked
			if (checkbox.checked) {
				category_name = checkbox.name;

				if (!category[category_name]) {
					category[category_name] = [];
				}

				category[category_name].push(checkbox.value);

				postData.categories = category;

				get_more_posts(true);
			}
		});

		get_more_posts(false);

		window.addEventListener('scroll', checkScroll);
	}

	fetchAjax();
});
