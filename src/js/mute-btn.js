(function () {
	function showSoundbar() {
		$('.bar-c').show();
		$('#muteSvg').hide();
		headerVideo.prop('muted', false);
	}

	function hideSoundbar() {
		$('.bar-c').hide();
		$('#muteSvg').show();
		headerVideo.prop('muted', true);
	}

	function showSoundbarMob() {
		$('.bar-c-mob').show();
		$('#muteSvgMob').hide();
		headerVideoMob.prop('muted', false);
	}

	function hideSoundbarMob() {
		$('.bar-c-mob').hide();
		$('#muteSvgMob').show();
		headerVideoMob.prop('muted', true);
	}

	$('.header-video').prop('muted', true);
	const headerVideo = $('.header-video');
	const headerVideoMob = $('.header-video-mob');

	//MUTE VIDEO ON CLICK
	$('#videoMuteDesktop').click(function () {
		if ($('.header-video').prop('muted')) {
			showSoundbar();
		} else {
			hideSoundbar();
		}
	});

	$('#videoMuteMob').click(function () {
		if ($('.header-video-mob').prop('muted')) {
			showSoundbarMob();
		} else {
			hideSoundbarMob();
		}
	});

	//MUTE VIDEO WHEN VIEWPORT IS RESIZing IS FINISHED
	// let timeout1;
	// let timeout2;
	// let timeout3;
	// let timeout4;

	// $(window).resize(function () {
	// 	if ($(window).width() < 768) {
	// 		console.log('Less than 768');
	// 		clearTimeout(timeout1);
	// 		timeout1 = setTimeout(hideSoundbar, 100);
	// 		clearTimeout(timeout2);
	// 		timeout2 = setTimeout(hideSoundbarMob, 100);
	// 	} else {
	// 		console.log('More than 768');
	// 		clearTimeout(timeout3);
	// 		timeout3 = setTimeout(hideSoundbarMob, 100);
	// 		clearTimeout(timeout4);
	// 		timeout4 = setTimeout(hideSoundbar, 100);
	// 	}
	// });

	//MUTE VIDEO WHEN RESIZING STARTS
	$(window).resize(function () {
		if ($(window).width() < 768) {
			hideSoundbar();
			hideSoundbarMob();
		} else {
			hideSoundbarMob();
			hideSoundbar();
		}
	});

	//MUTE VIDEO WHEN ELEMENT IS OUT OF VIEW
	$.fn.isInViewport = function () {
		const elementTop = $(this).offset().top;
		const elementBottom = elementTop + $(this).outerHeight();

		const viewportTop = $(window).scrollTop();
		const viewportBottom = viewportTop + $(window).height();

		return elementBottom > viewportTop && elementTop < viewportBottom;
	};

	if (headerVideo.length > 0 || headerVideoMob.length > 0) {
		// console.log('header video exists');
		$(window).on('resize scroll', function () {
			if (headerVideo.isInViewport()) {
			} else {
				hideSoundbar();
			}

			if (!headerVideoMob.length == 0) {
				if (headerVideoMob.isInViewport()) {
				} else {
					hideSoundbarMob();
				}
			}
		});
	} else {
		// console.log('header video DOES NOT exists');
	}

	// IF MOBILE VIDEO DOES NOT EXIST, HIDE MOB PLAY CONTROL
	if (headerVideoMob.length == 0) {
		$('#videoMuteMob').hide();
		$('#videoMuteDesktop').show();
	}
})();
