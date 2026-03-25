(function () {
	$(document).ready(function () {
		$('.slick-team-video').on('init', function () {
			$('.client-video').hover(
				function () {
					$(this).get(0).play();
				},
				function () {
					$(this).get(0).pause();
					$(this).get(0).load();
				}
			);
		});
	});

	// $(window).resize(function () {
	// 	const height = $('.client-video').height();
	// 	console.log(height);
	// });
})();
