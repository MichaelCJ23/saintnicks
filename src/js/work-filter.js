(function () {
	$(document).ready(() => {
		$('.select-dropdown__button').on('click', function (e) {
			//e.preventDefault();
			$('.select-dropdown__list').toggleClass('active');
			$('.select-dropdown__button').toggleClass('active');
		});
		$('.select-dropdown__list-item').on('click', function (e) {
			//e.preventDefault();
			const itemValue = $(this).data('category');
			// alert(itemValue);
			$('.select-dropdown__button span')
				.text($(this).text())
				.parent()
				.attr('data-value', itemValue);
			$('.select-dropdown__list').toggleClass('active');
			$('.select-dropdown__button').toggleClass('active');
		});
	});
})();
