(function () {
	const counterElements = document.getElementsByClassName('counter');

	if (counterElements.length > 0) {
		const options = {
			useEasing: true,
			useGrouping: true,
			separator: ',',
			decimal: '.',
			prefix: '',
			suffix: '',
			enableScrollSpy: false,
			scrollSpyOnce: true,
		};

		const counts = [];

		$('.statvalue').each(function () {
			const numStr = $(this).attr('numx'); //end count
			const startStr = $(this).attr('data-start'); //start count
			const currentText = $(this).text(); //current text content

			// Convert strings to numbers for proper handling
			const num = parseFloat(numStr);
			const startValue = parseFloat(startStr) || 0;

			// Debug logging for troubleshooting
			// console.log('Counter element:', this);
			// console.log('numStr (end):', numStr);
			// console.log('startStr:', startStr);
			// console.log('currentText:', currentText);
			// console.log('parsed end num:', num);
			// console.log('parsed start num:', startValue);

			let decimalPlaces = 0; // Default to 0 decimal places

			// Check if the value has fractional parts (i.e., contains a decimal point)
			// Handle both string and number formats
			if (numStr && (numStr.includes('.') || num % 1 !== 0)) {
				const decimalPart = numStr.split('.')[1];
				decimalPlaces = decimalPart ? decimalPart.length : 0;
			}

			// Use the parsed values
			const endValue = num;

			// Validate that we have valid numbers
			if (isNaN(startValue) || isNaN(endValue)) {
				// console.error('Invalid numbers for counter:', {
				// 	startValue,
				// 	endValue,
				// 	numStr,
				// 	startStr,
				// 	currentText,
				// });
				return;
			}

			// console.log('Creating CountUp with:', {
			// 	startValue,
			// 	endValue,
			// 	decimalPlaces,
			// });

			// CountUp will now only animate the number span, not the entire text
			counts.push(
				new CountUp(
					this,
					startValue,
					endValue,
					decimalPlaces,
					8,
					options
				)
			);
		});

		const waypoint1 = new Waypoint({
			element: document.getElementsByClassName('counter'),
			handler(direction) {
				console.log('waypoint');
				// console.log(counts);
				for (let i = 0; i < counts.length; i++) {
					counts[i].start();
				}
			},
			offset: '90%',
		});
	}
})();
