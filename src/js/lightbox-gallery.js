(function () {
	$('.modal').on($.modal.AFTER_CLOSE, function () {
		const video = $(this).children('video')[0];
		video.pause();
		$('.menu-btn').fadeIn('slow', function () {
			// Animation complete.
		});
	});

	$('.modal').on($.modal.BEFORE_BLOCK, function () {
		$('.menu-btn').fadeOut('slow', function () {
			// Animation complete.
		});
	});

	$('a.thumbnail').click(function () {
		$(this).modal({
			fadeDuration: 500,
		});
		return false;
	});
})();
