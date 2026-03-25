(function () {
	document.addEventListener('DOMContentLoaded', function () {
		const formContainer = document.getElementById('form-container');
		const contentPlaceholder = document.getElementById(
			'hidden-content-placeholder'
		);
		const root = location.protocol + '//' + location.host + '/wp-admin/';
		console.log(root);

		// Helper function to display loader
		function showLoader() {
			$('#loaderContainer').addClass('d-flex');
			$('#loaderContainer').removeClass('d-none');
			$('#loader').addClass('d-flex');
			$('#loader').removeClass('d-none');
		}

		// Check if the session cookie exists when the page loads
		if (getCookie('form_submitted') === 'true') {
			// If the cookie exists, hide the form and show the exclusive content
			if (formContainer) {
				formContainer.style.display = 'none'; // Hide the form
			}
			showLoader(); // Display loader on page load
			if (contentPlaceholder) {
				checkForSessionCookie(); // Load the hidden content
			}
		}

		// Handle the form submission
		document.addEventListener('wpcf7mailsent', function (event) {
			// Set the session cookie when the form is successfully submitted
			document.cookie = 'form_submitted=true; path=/; samesite=strict'; // This cookie will last for the session

			// Hide the form with animation after submission
			setTimeout(() => {
				if (formContainer) {
					formContainer.style.transition = 'transform 1s ease-in-out';
					formContainer.style.transform = 'translateY(-100%)'; // Lift the form up
				}

				// Load the content after form submission
			}, 2000);

			if (contentPlaceholder) {
				checkForSessionCookie();
			}
		});

		// Function to get the cookie value
		function getCookie(name) {
			const cookies = document.cookie.split(';');
			for (let i = 0; i < cookies.length; i++) {
				const cookie = cookies[i].trim();
				if (cookie.startsWith(name + '=')) {
					return cookie.substring(name.length + 1);
				}
			}
			return null;
		}

		function checkForSessionCookie() {
			// Early return if contentPlaceholder doesn't exist
			if (!contentPlaceholder) {
				return;
			}

			const xhr = new XMLHttpRequest();
			xhr.open('POST', root + 'admin-ajax.php', true);

			const formData = new FormData();
			formData.append('action', 'load_hidden_content');
			formData.append('form_submitted', true);

			// Dynamically retrieve the post ID from the placeholder
			const postId = contentPlaceholder.getAttribute('data-post-id');
			console.log(postId);
			formData.append('post_id', postId); // Pass the post ID dynamically
			console.log('checking for cookie');
			xhr.onload = function () {
				if (xhr.status === 200 && contentPlaceholder) {
					// Inject the content returned by the AJAX call
					contentPlaceholder.innerHTML = xhr.responseText;
					$('.slick-clients').each(function () {
						const $clients = $(this);
						const slideCount = $clients.hasClass(
							'slick-initialized'
						)
							? $clients.find('.slick-slide').not('.slick-cloned')
									.length
							: $clients.children().length;
						if (slideCount < 5) {
							if ($clients.hasClass('slick-initialized')) {
								$clients.slick('unslick');
							}
							return;
						}
						if ($clients.hasClass('slick-initialized')) return;

						$clients.slick({
							arrows: false,
							dots: false,
							infinite: true,
							draggable: false,
							touchMove: false,
							autoplaySpeed: 0,
							speed: 2500,
							variableWidth: true,
							slidesToShow: 5,
							slidesToScroll: 1,
							rows: 1,
							autoplay: true,
							mobileFirst: true,
							adaptiveHeight: true,
							pauseOnHover: false,
							cssEase: 'linear',
							pauseOnFocus: false,
						});
					});
					// SLICK CAROUSEL - TESTOMONIALS
					$('.slick-full-screen-carousel').slick({
						arrows: true,
						dots: false,
						infinite: true,
						draggable: true,
						touchMove: true,
						speed: 500,
						slidesToShow: 1,
						slidesToScroll: 1,
						rows: 1,
						autoplay: false,
						mobileFirst: true,
						nextArrow:
							'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/themes/saintnicks/images/svg/SN-Industry_Sector-Full_Screen_Carousel-Prev.svg" class="slick-arrow slick-arrow-right" alt="Right arrow" aria-hidden="true">',
						prevArrow:
							'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/themes/saintnicks/images/svg/SN-Industry_Sector-Full_Screen_Carousel-Next.svg" class="slick-arrow slick-arrow-left" alt="Left arrow" aria-hidden="true">',
					});
					AOS.init();
					a2a.init_all();
					const observer = lozad();
					observer.observe();
					$('.trigger-hover').mouseenter(function () {
						const player = $(this).find('lottie-player');
						player[0].setLooping(true);
						player[0].play();
					});

					$('.trigger-hover').mouseleave(function () {
						const player = $(this).find('lottie-player');
						player[0].pause();
					});
					console.log('content loaded');
					if (contentPlaceholder) {
						contentPlaceholder.style.transition =
							'opacity 0.5s ease-in-out';
						contentPlaceholder.style.opacity = 1; // Fade in the content
					}
				} else if (contentPlaceholder) {
					contentPlaceholder.innerHTML = 'Error loading content.';
				}
			};

			xhr.send(formData);
		}
	});
})();
