(function () {
	$(document).ready(() => {
		// Only initialize lozad if slick.js hasn't already done it
		if (!window.lozadInitialized) {
			const observer = lozad('.lozad', {
				rootMargin: '50px 0px', // Start loading 50px before element enters viewport
				threshold: 0.1, // Trigger when 10% of element is visible
				enableAutoReload: false, // it will reload the new image when validating attributes changes
			});
			observer.observe();
			window.lozadInitialized = true;
		}
	});
})();
