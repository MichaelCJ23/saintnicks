(function () {
	$(document).ready(() => {
		// hero carousel
		// const xs = 420 - 1;
		const sm = 576 - 1;
		const md = 768 - 1;
		const lg = 992 - 1;
		// const xl = 1200 - 1;

		// SLICK CAROUSEL - TESTOMONIALS
		$('.slick-testimonials').slick({
			arrows: false,
			dots: true,
			infinite: true,
			draggable: true,
			touchMove: true,
			speed: 500,
			slidesToShow: 1,
			slidesToScroll: 1,
			rows: 1,
			autoplay: true,
			mobileFirst: false,
			adaptiveHeight: true,
		});

		// SLICK CAROUSEL - TEAM VIDEOS
		$('.slick-team-video').slick({
			arrows: true,
			dots: false,
			draggable: true,
			touchMove: false,
			infinite: true,
			speed: 300,
			slidesToShow: 1,
			slidesToScroll: 1,
			rows: 1,
			autoplay: false,
			mobileFirst: true,
			adaptiveHeight: false,
			asNavFor: '.slick-team-info',
			nextArrow:
				'<img width="30" height="40" src="https://saintnicks.uk.com/wp-content/themes/saintnicks/images/right-arrow.svg" alt="Right arrow" class="slick-arrow slick-arrow-right" aria-hidden="true">',
			prevArrow:
				'<img width="30" height="40" src="https://saintnicks.uk.com/wp-content/themes/saintnicks/images/left-arrow.svg" alt="Left arrow" class="slick-arrow slick-arrow-left" aria-hidden="true">',
			responsive: [
				{
					breakpoint: sm,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 2,
					},
				},
				{
					breakpoint: md,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 3,
					},
				},
				{
					breakpoint: lg,
					settings: {
						slidesToShow: 5,
						slidesToScroll: 5,
					},
				},
			],
		});

		// SLICK CAROUSEL - TEAM INFO
		$('.slick-team-info').slick({
			arrows: false,
			dots: false,
			infinite: true,
			draggable: true,
			touchMove: false,
			speed: 300,
			slidesToShow: 1,
			slidesToScroll: 1,
			rows: 1,
			autoplay: false,
			mobileFirst: true,
			adaptiveHeight: true,
			asNavFor: '.slick-team-video',
			responsive: [
				{
					breakpoint: sm,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 2,
					},
				},
				{
					breakpoint: md,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 3,
					},
				},
				{
					breakpoint: lg,
					settings: {
						slidesToShow: 5,
						slidesToScroll: 5,
					},
				},
			],
		});

		// Initialize lozad observer for background images (excluding carousel items)
		window.lozadInitialized = true;
		const observer = lozad('.lozad:not(.slick-more-insights .lozad)', {
			rootMargin: '50px 0px', // Start loading 50px before element enters viewport
			threshold: 0.1, // Trigger when 10% of element is visible
			loaded(el) {
				const bg = el.getAttribute('data-background-image-set');
				if (bg) el.style.backgroundImage = `url('${bg}')`;
			},
		});
		observer.observe();

		// Helper function to load lozad background images
		function loadLozadBackground(el) {
			const bg = el.getAttribute('data-background-image-set');
			if (bg && !el.style.backgroundImage) {
				el.style.backgroundImage = `url('${bg}')`;
				el.classList.add('lozad-loaded');
			}
		}

		// MORE INSIGHTS
		$('.slick-more-insights').slick({
			arrows: true,
			dots: false,
			infinite: true,
			speed: 300,
			slidesToShow: 1,
			slidesToScroll: 1,
			rows: 1,
			autoplay: false,
			autoplaySpeed: 2000,
			mobileFirst: true,
			adaptiveHeight: true,
			touchMove: true,
			draggable: true,
			fade: false,
			touchThreshold: 10,
			lazyLoad: 'ondemand',
			appendArrows: $('.slick-arrows'),
			nextArrow:
				'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/uploads/2022/11/right-arrow3.svg" class="slick-arrow slick-arrow-right" alt="Right arrow" aria-hidden="true">',
			prevArrow:
				'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/uploads/2022/11/left-arrow3.svg" class="slick-arrow slick-arrow-left" alt="Left arrow" aria-hidden="true">',
			responsive: [
				// {
				//   breakpoint: 1200,
				//   settings: {
				//     slidesToShow: 6,
				//     slidesToScroll: 6,
				//     infinite: true
				//   }
				// },
				{
					breakpoint: sm,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 2,
					},
				},
				{
					breakpoint: md,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 3,
					},
				},
				{
					breakpoint: lg,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 4,
					},
				},
			],
			onInit(slick) {
				// Get number of visible slides based on current breakpoint
				const currentSlides = slick.options.slidesToShow || 1;

				// Immediately load images for initially visible slides (no delay)
				const visibleSlides = $(slick.$slides)
					.not('.slick-cloned')
					.slice(0, currentSlides);
				visibleSlides.find('.lozad').each(function () {
					loadLozadBackground(this);
				});

				// Initialize lozad observer for remaining slides
				const carouselObserver = lozad(
					'.slick-more-insights .slick-slide:not(.slick-cloned) .lozad:not(.lozad-loaded)',
					{
						rootMargin: '100px 0px', // Load before entering viewport
						threshold: 0.1,
						loaded(el) {
							loadLozadBackground(el);
						},
					}
				);
				carouselObserver.observe();
			},
			onAfterChange(slick, currentSlide) {
				// Load images for newly visible slides immediately
				const currentSlides = slick.options.slidesToShow || 1;
				const startIndex = currentSlide;
				const endIndex = startIndex + currentSlides;

				// Get visible slides (excluding clones)
				const allSlides = $(slick.$slides).not('.slick-cloned');
				const visibleSlides = allSlides.slice(startIndex, endIndex);

				visibleSlides
					.find('.lozad:not(.lozad-loaded)')
					.each(function () {
						loadLozadBackground(this);
					});
			},
			onReInit(slick) {
				// Re-initialize when responsive breakpoint changes
				const currentSlides = slick.options.slidesToShow || 1;
				const visibleSlides = $(slick.$slides)
					.not('.slick-cloned')
					.slice(0, currentSlides);
				visibleSlides.find('.lozad').each(function () {
					loadLozadBackground(this);
				});
			},
		});

		// SERVICE INSIGHTS
		$('.slick-services-insights').slick({
			arrows: true,
			dots: false,
			infinite: true,
			speed: 300,
			slidesToShow: 1,
			slidesToScroll: 1,
			rows: 1,
			autoplay: false,
			autoplaySpeed: 2000,
			mobileFirst: true,
			adaptiveHeight: true,
			touchThreshold: 10,
			draggable: true,
			touchMove: true,
			appendArrows: $('.slick-arrows'),
			nextArrow:
				'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/uploads/2022/11/right-arrow3.svg" class="slick-arrow slick-arrow-right" alt="Right arrow" aria-hidden="true">',
			prevArrow:
				'<img width="20" height="40" src="https://saintnicks.uk.com/wp-content/uploads/2022/11/left-arrow3.svg" class="slick-arrow slick-arrow-left" alt="Left arrow" aria-hidden="true">',
			responsive: [
				{
					breakpoint: sm,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 2,
					},
				},
				{
					breakpoint: md,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 3,
					},
				},
				{
					breakpoint: lg,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 4,
					},
				},
			],
		});

		// SLICK CAROUSEL - AWARDS LOGOS
		$('.slick-awards').slick({
			arrows: false,
			dots: false,
			infinite: true,
			draggable: false,
			touchMove: false,
			autoplaySpeed: 0,
			speed: 2500,
			slidesToShow: 2,
			slidesToScroll: 1,
			rows: 1,
			autoplay: true,
			mobileFirst: true,
			adaptiveHeight: true,
			pauseOnHover: false,
			cssEase: 'linear',
			pauseOnFocus: false,
			responsive: [
				{
					breakpoint: md,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1,
					},
				},
				{
					breakpoint: lg,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 1,
					},
				},
			],
		});

		// SLICK CAROUSEL - CLIENT LOGOS
		$('.slick-clients').each(function () {
			const $clients = $(this);
			const slideCount = $clients.hasClass('slick-initialized')
				? $clients.find('.slick-slide').not('.slick-cloned').length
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

		// SLICK CAROUSEL - HOMEPAGE WORK
		$('.slick-homepage-work').each(function () {
			const $slider = $(this);
			const $module = $slider.closest('.homepage-work');
			const $clientName = $module.find('.homepage-work__client');
			const $clientSlogan = $module.find('.homepage-work__slogan');

			function updateMeta() {
				const $candidate = $slider
					.find('.slick-center')
					.first()
					.add($slider.find('.slick-current').first())
					.first();
				const $slide = $candidate.is('[data-client-name]')
					? $candidate
					: $candidate.find('[data-client-name]').first();
				if (!$slide.length) return;
				const clientName = $slide.data('client-name') || '';
				const clientSlogan = $slide.data('client-slogan') || '';
				$clientName.text(clientName);
				$clientSlogan.text(clientSlogan);
			}

			$slider.on('init', function (event, slick) {
				updateMeta();
			});

			$slider.on('afterChange', function (event, slick, currentSlide) {
				updateMeta();
			});

			$slider.slick({
				arrows: true,
				dots: false,
				infinite: true,
				draggable: true,
				touchMove: true,
				speed: 400,
				slidesToShow: 1,
				slidesToScroll: 1,
				rows: 1,
				autoplay: false,
				mobileFirst: true,
				centerMode: true,
				centerPadding: '5%',
				appendArrows: $module.find('.homepage-work__arrows'),
				nextArrow:
					'<button type="button" class="homepage-work__arrow homepage-work__arrow--next" aria-label="Next slide"><svg class="homepage-work__arrow-icon" width="20" height="40" viewBox="0 0 178.106 332.306" aria-hidden="true" focusable="false"><g transform="translate(-563.745 -1212.649)"><line x2="167.5" y2="164.5" transform="translate(569 1218)" fill="none" stroke="currentColor" stroke-width="15" /><line x2="167.5" y2="164.5" transform="translate(736.5 1372.2) rotate(90)" fill="none" stroke="currentColor" stroke-width="15" /></g></svg></button>',
				prevArrow:
					'<button type="button" class="homepage-work__arrow homepage-work__arrow--prev" aria-label="Previous slide"><svg class="homepage-work__arrow-icon" width="20" height="40" viewBox="0 0 178.106 332.306" aria-hidden="true" focusable="false"><g transform="translate(741.851 1544.955) rotate(180)"><line x2="167.5" y2="164.5" transform="translate(569 1218)" fill="none" stroke="currentColor" stroke-width="15" /><line x2="167.5" y2="164.5" transform="translate(736.5 1372.2) rotate(90)" fill="none" stroke="currentColor" stroke-width="15" /></g></svg></button>',
				// responsive: [
				// 	{
				// 		breakpoint: md,
				// 		settings: {
				// 			centerPadding: '5%',
				// 		},
				// 	},
				// ],
			});
		});
	});
})();
