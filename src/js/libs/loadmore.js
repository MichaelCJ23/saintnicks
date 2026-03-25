jQuery(function($){

	var canBeLoaded = true, // this param allows to initiate the AJAX call only if necessary
	    hasMorePosts = true, // flag to track if there are more posts to load
	    bottomOffset = 2000, // the distance (in px) from the page bottom when you want to load more posts
	    initialCheckDone = false; // Track if initial check has been performed

	function hideLoader() {
		$('#loader').addClass('d-none');
		$('#loader').removeClass('d-flex');
	}

	function showLoader() {
		$('#loader').addClass('d-flex');
		$('#loader').removeClass('d-none');
	}

	function checkAndLoad() {
		// Don't proceed if already loading or no more posts
		if (!canBeLoaded || !hasMorePosts) {
			return;
		}

		// Check if we've reached the max page
		if (loadmore_params.max_page && loadmore_params.current_page >= loadmore_params.max_page) {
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
			'action': 'loadmore',
			'query': loadmore_params.posts,
			'page': loadmore_params.current_page
		};
		
		$.ajax({
			url: loadmore_params.ajaxurl,
			data: data,
			type: 'POST',
			beforeSend: function(xhr) {
				showLoader();
			},
			success: function(response) {
				hideLoader();

				if (response && response.trim() !== '') {
					var newArticles = $(response).filter('article');
					
					// Only add if we have new articles
					if (newArticles.length > 0) {
						// Check for duplicates by comparing article IDs or permalinks
						var existingIds = [];
						$('#articles').find('article').each(function() {
							var id = $(this).attr('id');
							if (id) {
								existingIds.push(id);
							} else {
								// Fallback to permalink if no ID
								var link = $(this).find('a[href]').first().attr('href');
								if (link) {
									existingIds.push(link);
								}
							}
						});
						
						// Filter out duplicates
						var uniqueArticles = newArticles.filter(function() {
							var id = $(this).attr('id');
							if (id) {
								return existingIds.indexOf(id) === -1;
							} else {
								// Fallback to permalink
								var link = $(this).find('a[href]').first().attr('href');
								return link && existingIds.indexOf(link) === -1;
							}
						});
						
						if (uniqueArticles.length > 0) {
							$('#articles').find('article:last-of-type').after(uniqueArticles); // Insert only unique articles

							// Increment page AFTER successfully adding content
							loadmore_params.current_page++;
							
							// Check if we've reached the max page
							if (loadmore_params.max_page && loadmore_params.current_page >= loadmore_params.max_page) {
								hasMorePosts = false;
								canBeLoaded = false;
							} else {
								canBeLoaded = true; // the ajax is completed, now we can run it again
							}

							// lozad
							var observer = lozad();
							observer.observe();
							// social share
							a2a.init_all();
						} else {
							// All articles were duplicates - we've reached the end
							hasMorePosts = false;
							canBeLoaded = false;
						}
					} else {
						// No new articles returned - we've reached the end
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
				// Hide loader on error
				hideLoader();
				canBeLoaded = true; // Allow retry on error
			},
			complete: function() {
				hideLoader();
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