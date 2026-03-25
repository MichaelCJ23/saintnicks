jQuery(function($) {

	// $('#loader').rempveClass('d-flex');
	// $('#loader').addClass('d-none');
	console.log('ajaxfilter.ajaxurl', ajaxfilter.ajaxurl);
	
	// Function to get URL parameter
	function getParameterByName(name) {
		name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
		var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
			results = regex.exec(location.search);
		return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
	}
	
	// Initialize active state based on URL parameter
	function initializeActiveState() {
		var serviceParam = getParameterByName('service');
		$('.service-filter').removeClass('active');
		
		if (serviceParam) {
			$('.service-filter').each(function() {
				if ($(this).data('category') === serviceParam) {
					$(this).addClass('active');
				}
			});
		} else {
			// If no service parameter, activate "ALL WORK" (empty category)
			$('.service-filter').each(function() {
				if ($(this).data('category') === '') {
					$(this).addClass('active');
				}
			});
		}
	}
	
	// Run initialization
	initializeActiveState();
	
	$('.service-filter,.select-dropdown__list-item').on('click', function(e) {
		e.preventDefault();
		const filter = $(this).data('category');
		// alert(filter);

		if ($(this).hasClass('service-filter')) {
			
			$('.service-filter').removeClass('active');
			$(this).addClass('active');
			
			$('.select-dropdown__button span')
				.text($(this).text())
				.parent()
				.attr('data-value', filter);

		} else if ($(this).hasClass('select-dropdown__list-item')) {
			
			$('.service-filter').removeClass('active');

			$('.service-filter').each(function() {
				if ($(this).data('category') === filter) {
					$(this).addClass('active');
				}
			});	
		}

		$.ajax({
			url: ajaxfilter.ajaxurl,
			data: 'services=' + filter + '&action=my_filter', // add action
			type: 'POST', // POST
			beforeSend: function(xhr) {
				$('#loader').addClass('d-flex');
				$('#loader').removeClass('d-none');

				$('#articles section').empty();
			},
			success:function(data){
				// insert data
				$('#articles').html(data);

				$('#loader').removeClass('d-flex');
				$('#loader').addClass('d-none');

				// Initialize any plugins or functionalities for the newly added projects here
				var observer = lozad();
				observer.observe();
	
				a2a.init_all();
	
				AOS.init();
			}
		});
		return false;
	});
});
  