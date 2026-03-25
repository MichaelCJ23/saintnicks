(function () {
	$(document).ready(function () {
		const defaultDescription = $('.hoveritem').data('description');

		// $('.hoveritem'[0]).addClass('active');
		$('.hoveritem').eq(0).addClass('active');

		if (defaultDescription) {
			$('.hoverresult').text(defaultDescription);
		}

		/* Update result text */
		$('.hoveritem').hover(function () {
			const description = $(this).data('description');
			if (description) {
				$('.hoverresult').text(description);
				$('.hoveritem').removeClass('active');
				$(this).addClass('active');
			}
		});
	});
})();
