jQuery(function($) {
	var canBeLoaded = true; // This param allows initiating the AJAX call only if necessary
	var hasMorePosts = true; // Flag to track if there are more posts to load
	var bottomOffset = 2000; // The distance (in px) from the page bottom when you want to load more posts

	function hideLoaders() {
		$('#loader').addClass('d-none');
		$('#loader').removeClass('d-flex');
		$('#pre-loader').css('display', 'none');
		$('#pre-loader').hide();
	}

	function showLoaders() {
		$('#loader').addClass('d-flex');
		$('#loader').removeClass('d-none');
	}

	var initialCheckDone = false; // Track if initial check has been performed

	function checkAndLoad() {
		// Don't proceed if already loading or no more posts
		if (!canBeLoaded || !hasMorePosts) {
			return;
		}

		// Check if we've reached the max page
		if (loadmore_paramsProjects.max_page && loadmore_paramsProjects.current_page >= loadmore_paramsProjects.max_page) {
			hasMorePosts = false;
			canBeLoaded = false;
			return;
		}

		// Check if we're near the bottom
		var scrollTop = $(window).scrollTop();
		var windowHeight = $(window).height();
		var documentHeight = $(document).height();
		var isNearBottom = scrollTop + windowHeight >= documentHeight - bottomOffset;

		if (!isNearBottom) {
			return;
		}

		// Set flag immediately to prevent multiple simultaneous calls
		canBeLoaded = false;
		
		var data = {
			'action': 'loadmoreProjects',
			'query': loadmore_paramsProjects.posts,
			'page': loadmore_paramsProjects.current_page
		};
		
		$.ajax({
			url: loadmore_paramsProjects.ajaxurl,
			data: data,
			type: 'POST',
			beforeSend: function(xhr) {
				showLoaders();
			},
			success: function(response) {
				hideLoaders();

				if (response && response.trim() !== '') {
					var newProjects = $(response).filter('.section--project-preview');
					
					// Only add if we have new projects
					if (newProjects.length > 0) {
						// Check for duplicates by comparing permalinks
						var existingPermalinks = [];
						$('#articles').find('.section--project-preview').each(function() {
							var link = $(this).find('a[href]').first().attr('href');
							if (link) {
								existingPermalinks.push(link);
							}
						});
						
						// Filter out duplicates
						var uniqueProjects = newProjects.filter(function() {
							var link = $(this).find('a[href]').first().attr('href');
							return link && existingPermalinks.indexOf(link) === -1;
						});
						
						if (uniqueProjects.length > 0) {
							var lastSection = $('#articles').find('section:last-of-type');
							lastSection.after(uniqueProjects); // Insert only unique projects

							// Increment page AFTER successfully adding content
							loadmore_paramsProjects.current_page++;
							
							// Check if we've reached the max page
							if (loadmore_paramsProjects.max_page && loadmore_paramsProjects.current_page >= loadmore_paramsProjects.max_page) {
								hasMorePosts = false;
								canBeLoaded = false;
							} else {
								canBeLoaded = true; // The AJAX is completed, now we can run it again
							}

							// Initialize any plugins or functionalities for the newly added projects here
							var observer = lozad();
							observer.observe();

							a2a.init_all();

							AOS.init();
						} else {
							// All projects were duplicates - we've reached the end
							hasMorePosts = false;
							canBeLoaded = false;
						}
					} else {
						// No new projects returned - we've reached the end
						hasMorePosts = false;
						canBeLoaded = false;
					}
				} else {
					// No more posts to load
					hasMorePosts = false;
					canBeLoaded = false;
				}
			},
			error: function() {
				// Hide loaders on error
				hideLoaders();
				canBeLoaded = true; // Allow retry on error
			},
			complete: function() {
				hideLoaders();
			}
		});
	}
  
	// Debounce scroll to prevent too many calls
	var scrollTimeout;
	$(window).scroll(function() {
		clearTimeout(scrollTimeout);
		scrollTimeout = setTimeout(function() {
			checkAndLoad();
		}, 100);
	});

	// Only check on initial page load if user is already near bottom (after a delay)
	// This prevents loading duplicates if the page is short
	setTimeout(function() {
		// Only do initial check once and only if near bottom
		if (!initialCheckDone) {
			var scrollTop = $(window).scrollTop();
			var windowHeight = $(window).height();
			var documentHeight = $(document).height();
			// Only check if user has scrolled or if page is short enough that they're near bottom
			if (scrollTop > 0 || (scrollTop + windowHeight >= documentHeight - bottomOffset)) {
				initialCheckDone = true;
				checkAndLoad();
			}
		}
	}, 1000);

	// Also check after window loads, but only once
	$(window).on('load', function() {
		setTimeout(function() {
			if (!initialCheckDone) {
				var scrollTop = $(window).scrollTop();
				var windowHeight = $(window).height();
				var documentHeight = $(document).height();
				if (scrollTop > 0 || (scrollTop + windowHeight >= documentHeight - bottomOffset)) {
					initialCheckDone = true;
					checkAndLoad();
				}
			}
		}, 1000);
	});
  });
  