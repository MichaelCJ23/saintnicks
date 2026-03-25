(function () {
	$(document).ready(() => {
		const rellax = new Rellax('.rellax', {
			speed: 0,
			center: true,
			vertical: true,
			horizontal: false,
			breakpoints: [576, 768, 992, 1200],
		});
	});
})();
