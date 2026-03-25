(function () {
	$(document).ready(() => {
		const servicesDescription = $('.services-description:first');

		if (servicesDescription.length) {
			servicesDescription.addClass('static');
			$(window).scroll(function () {
				const scrollPosition = $(this).scrollTop();

				const elementTop = servicesDescription.offset().top;

				if (scrollPosition >= elementTop) {
					servicesDescription.addClass('fix');
					servicesDescription.removeClass('static');
				} else {
					servicesDescription.addClass('static');
					servicesDescription.removeClass('fix');
				}
			});
		}
	});
})();
