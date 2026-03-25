(function () {
	$(document).ready(() => {
		gsap.registerPlugin(ScrollTrigger);

		function initStacking() {
			// Kill existing ScrollTriggers to prevent duplicates on resize
			ScrollTrigger.getAll().forEach((st) => st.kill());

			const modules = gsap.utils.toArray('.content-stack__item');
			const lastModule = modules[modules.length - 1];

			// Calculate pin positions dynamically (handles responsive height changes)
			let accumulatedHeight = 0;
			let lastModulePinPosition = 0;

			// Calculate where last module will pin (sum of all previous headers)
			modules.forEach((panel, index) => {
				if (index < modules.length - 1) {
					const header = panel.querySelector(
						'.content-stack__module-header'
					);
					lastModulePinPosition += header ? header.offsetHeight : 60;
				}
			});

			// Create ScrollTriggers for each module
			modules.forEach((panel, index) => {
				const header = panel.querySelector(
					'.content-stack__module-header'
				);
				const headerHeight = header ? header.offsetHeight : 60;

				// Calculate initial height including all content
				const getInitialHeight = () => {
					const tempMinHeight = panel.style.minHeight;
					const tempHeight = panel.style.height;
					panel.style.minHeight = '';
					panel.style.height = '';
					void panel.offsetHeight;
					const height = panel.offsetHeight;
					panel.style.minHeight = tempMinHeight;
					panel.style.height = tempHeight;
					return height;
				};

				const initialHeight = getInitialHeight();
				panel.setAttribute('data-initial-height', initialHeight);
				panel.style.minHeight = initialHeight + 'px';

				ScrollTrigger.create({
					trigger: panel,
					start: 'top top+=' + accumulatedHeight,
					endTrigger: lastModule,
					end: 'top top+=' + lastModulePinPosition,
					pin: true,
					pinSpacing: false,
					anticipatePin: 0,
					onUpdate: (self) => {
						if (self.isActive) {
							panel.style.minHeight = initialHeight + 'px';
						}
					},
				});

				// For items without headers (like first item), use full height
				// For items with headers, use header height
				if (!header) {
					accumulatedHeight += initialHeight;
				} else {
					accumulatedHeight += headerHeight;
				}
			});
		}

		// Initialize on load
		window.addEventListener('load', initStacking);

		// Recalculate on resize (debounced for performance)
		let resizeTimer;
		window.addEventListener('resize', () => {
			clearTimeout(resizeTimer);
			resizeTimer = setTimeout(initStacking, 150);
		});
	});
})();
