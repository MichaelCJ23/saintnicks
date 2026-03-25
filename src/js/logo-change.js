(function () {
	$(document).ready(() => {
		// Detect request animation frame
		const scroll =
			window.requestAnimationFrame ||
			window.webkitRequestAnimationFrame ||
			window.mozRequestAnimationFrame ||
			window.msRequestAnimationFrame ||
			window.oRequestAnimationFrame ||
			// IE Fallback, you can even fallback to onscroll
			function (callback) {
				window.setTimeout(callback, 1000 / 60);
			};

		let lastPosition = -1;

		// my Variables
		let lastSection = false;
		let replaceItemTop = -1;
		let replaceItemBottom = -1;
		let replaceItemHeight = -1;

		// admin bar helper
		const getAdminOffset = () => {
			const adminBar = document.getElementById('wpadminbar');
			return adminBar ? adminBar.offsetHeight : 0;
		};

		// The Scroll Function
		function loop() {
			// const top = window.pageYOffset;
			// my variables

			// my sections to calculate stuff
			const sections = document.querySelectorAll('.logo');
			const replaceContainer = document.querySelectorAll('.js-replace');
			const replaceItem = document.querySelectorAll('.js-replace__item');

			if (replaceItem.length > 0) {
				// get top position of item from container, because image might not have loaded
				replaceItemTop = parseInt(
					replaceContainer[0].getBoundingClientRect().top
				);
				replaceItemTop += getAdminOffset();
				replaceItemHeight = replaceItem[0].offsetHeight;
				replaceItemBottom = replaceItemTop + replaceItemHeight;
			}

			let sectionTop = -1;
			let sectionBottom = -1;
			let currentSection = -1;

			// console.log('sectionBottom', sectionBottom);

			// Fire when needed
			if (lastPosition == window.pageYOffset) {
				scroll(loop);
				return false;
			}
			lastPosition = window.pageYOffset;

			// console.log('lastPosition', lastPosition);

			// Your Function
			Array.prototype.forEach.call(sections, function (el) {
				sectionTop = parseInt(el.getBoundingClientRect().top);
				sectionBottom = parseInt(el.getBoundingClientRect().bottom);

				// active section
				if (
					sectionTop <= replaceItemBottom &&
					sectionBottom > replaceItemTop
				) {
					// check if current section has bg
					currentSection = el.classList.contains('logo-light');

					// switch class depending on background image
					if (currentSection) {
						replaceContainer[0].classList.remove(
							'js-replace--reverse'
						);
						document.body.classList.add('theme-dark');
						document.body.classList.remove('theme-light');
					} else {
						replaceContainer[0].classList.add(
							'js-replace--reverse'
						);
						document.body.classList.add('theme-light');
						document.body.classList.remove('theme-dark');
					}
				}
				// end active section

				// if active Section hits replace area
				if (
					replaceItemTop < sectionTop &&
					sectionTop <= replaceItemBottom
				) {
					// animate only, if section background changed
					if (currentSection != lastSection) {
						document.documentElement.style.setProperty(
							'--replace-offset',
							(100 / replaceItemHeight) *
								parseInt(sectionTop - replaceItemTop) +
								'%'
						);
					}
				}
				// end active section in replace area

				// if section above replace area
				if (replaceItemTop >= sectionTop) {
					// set offset to 0 if you scroll too fast
					document.documentElement.style.setProperty(
						'--replace-offset',
						0 + '%'
					);
					// set last section to current section
					lastSection = currentSection;
				}
			});

			// Recall the loop
			scroll(loop);
		}

		// Call the loop for the first time
		loop();

		window.onresize = function () {
			loop();
		};
	});
})();
