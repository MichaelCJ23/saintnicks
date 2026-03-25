(function () {
	$(document).ready(function () {
		$('#newsletter-sign-up-modal').on('show.bs.modal', function (e) {
			$('#newsletter-sign-up-modal').addClass('d-flex');
		});

		$('#newsletter-sign-up-modal').on('hidden.bs.modal', function (e) {
			$('#newsletter-sign-up-modal').removeClass('d-flex');
		});

		$('#newsletter-sign-up-modal.close').on('click', function (e) {
			$('#newsletter-sign-up-modal').modal('hide');
			console.log('close');
		});

		// Function to set a cookie
		function setCookie(name, value, days) {
			const date = new Date();
			date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
			const expires = 'expires=' + date.toUTCString();
			document.cookie = name + '=' + value + ';' + expires + ';path=/';
		}

		// Function to get a cookie
		function getCookie(name) {
			const nameEQ = name + '=';
			const ca = document.cookie.split(';');
			for (let i = 0; i < ca.length; i++) {
				let c = ca[i];
				while (c.charAt(0) == ' ') c = c.substring(1, c.length);
				if (c.indexOf(nameEQ) == 0)
					return c.substring(nameEQ.length, c.length);
			}
			return null;
		}

		// Function to check if the modal should be shown
		function shouldShowModal() {
			const lastClosed = getCookie('modalClosed');
			if (!lastClosed) return true; // No cookie set, show modal
			const now = new Date();
			const lastClosedDate = new Date(lastClosed);
			const diffTime = Math.abs(now - lastClosedDate);
			const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
			return diffDays >= 7; // Show modal if 7 days have passed
		}

		// Debounce function to limit the rate at which the scroll event handler is called
		function debounce(func, wait) {
			let timeout;
			return function (...args) {
				const later = () => {
					clearTimeout(timeout);
					func.apply(this, args);
				};
				clearTimeout(timeout);
				timeout = setTimeout(later, wait);
			};
		}

		// Show the modal if conditions are met
		const handleScroll = debounce(function () {
			const scrollPosition = window.scrollY;

			if (
				scrollPosition >= 400 && // Trigger when scrolled 200px from the top
				shouldShowModal()
			) {
				$('#newsletter-sign-up-modal.showOnScroll').modal('show');
				window.removeEventListener('scroll', handleScroll); // Remove listener to prevent multiple triggers
				console.log('scrolled 200px from the top');
			}
		}, 100); // Adjust debounce delay as needed

		// Add the scroll event listener
		window.addEventListener('scroll', handleScroll);

		// Set a cookie when the modal is closed
		$('#newsletter-sign-up-modal.showOnScroll').on(
			'hidden.bs.modal',
			function () {
				setCookie('modalClosed', new Date().toUTCString(), 7);
			}
		);

		$('#newsletter-sign-up-modal .close').on('click', function () {
			$('#newsletter-sign-up-modal').modal('hide');
			console.log('close');
		});
	});
})();
