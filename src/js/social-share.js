(function () {
	$(document).ready(() => {
		const a2aConfig = a2a_config || {};
		$('body').on('click', '[data-social-share]', function (e) {
			e.preventDefault();
			$(this).next('.social-share').toggleClass('active');
		});
	});
})();
