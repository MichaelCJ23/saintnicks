(function () {
	function applyTextFit() {
		// Only apply to visible .textFit elements
		const $visibleTextFit = $('.textFit:visible');
		$visibleTextFit.each(function () {
			const parentWidth = $(this).parent().width(); // Get parent width
			$(this).css('width', parentWidth + 'px'); // Set explicit width
		});

		// Only pass visible elements to textFit
		textFit($visibleTextFit.get(), {
			widthOnly: true,
			// minFontSize: 60,
			maxFontSize: 600,
			multiLine: true,
		});
	}

	// Run textFit on page load
	$(window).on('load', function () {
		applyTextFit();
	});

	// Run textFit on browser resize
	$(window).on('resize', function () {
		applyTextFit();
	});

	let lastScrollTop = 0;
	const nav = document.querySelector('.navigation-header .wrapper');

	window.addEventListener('scroll', () => {
		const scrollTop = window.scrollY || document.documentElement.scrollTop;

		if (scrollTop === 0) {
			nav.classList.remove('blurred');
			nav.style.transform = 'translateY(0)';
		} else if (scrollTop < 0) {
			nav.classList.remove('blurred');
			nav.style.transform = 'translateY(0)';
		} else if (scrollTop > lastScrollTop) {
			nav.style.transform = 'translateY(-100%)';
		} else {
			nav.style.transform = 'translateY(0)';
			nav.classList.add('blurred');
		}

		lastScrollTop = scrollTop;
	});
})();
