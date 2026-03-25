(function () {
	$(document).ready(() => {
		$('input').change(function () {
			if ($(this).val()) {
				$(this).addClass('hasText');
			} else {
				$(this).removeClass('hasText');
			}
		});
	});
})();
