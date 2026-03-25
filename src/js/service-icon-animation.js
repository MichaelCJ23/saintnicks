(function () {
	$(document).ready(function () {
		if ($('#heroIcon').length > 0) {
			$('#heroIcon')[0].play();
			$('#heroIcon')[0].setLooping(true);
		}

		const observerCallback = function (entries) {
			entries.forEach((entry) => {
				if (entry.isIntersecting === true) {
					const player = $(entry.target).find('lottie-player');
					player[0].play();
					player[0].setLooping(true);
					// console.log('CLASS ADDED');
				} else {
					// console.log('CLASS REMOVED');
					const player = $(entry.target).find('lottie-player');
					player[0].setDirection(-1);
					player[0].stop();
				}
			});
		};

		const observerOptions = { threshold: [0.3] };

		const triggerElements = document.querySelectorAll('.trigger');

		triggerElements.forEach((triggerElement) => {
			const observer = new IntersectionObserver(
				observerCallback,
				observerOptions
			);
			observer.observe(triggerElement);
		});
	});
})();
