(function () {
	$(window).on('scroll', function () {
		$('.arrow-animation').each(function () {
			if (isScrolledIntoView($(this))) {
				$(this).find('.top-inner').addClass('top-start');
				$(this).find('.bottom-arrow').addClass('bottom-start');
				// console.log('in view');
			}
		});
	});

	function isScrolledIntoView(elem) {
		const docViewTop = $(window).scrollTop();
		const docViewBottom = docViewTop + $(window).height();

		const elemTop = $(elem).offset().top - 100;
		const elemBottom = elemTop + $(elem).height();

		return elemBottom <= docViewBottom && elemTop >= docViewTop;
	}
})();
