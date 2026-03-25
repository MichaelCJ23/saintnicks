(function () {
	$(document).ready(function () {
		$('.video-container').each(function () {
			const videoContainer = $(this);

			const videoControls = videoContainer.find('.customControls');
			const videoId = videoControls.data('video-id');

			const videoElement = videoContainer.find(
				'video[data-video-id="' + videoId + '"]'
			);

			// Find the corresponding video using the same data-video-id
			const video = videoElement[0]; // Get the raw DOM element inside the videoContainer

			const $playPauseBtn = videoControls.find('.playPauseBtn');
			const $playBtn = videoControls.find('.play');
			const $pauseBtn = videoControls.find('.pause');
			const $openFullscreen = videoControls.find('.open-fullscreen');

			const $volumeWrapper = videoControls.find('.button-wrapper.volume');
			const $muteBtn = videoControls.find('.mute');
			const $unmuteBtn = videoControls.find('.unmute');

			// const $mobilePlay = videoControls.find('.mobile-play');

			const $muteBtnWrapper = videoControls.find('.muteBtn');
			const $volumeSlider = videoControls.find('.volumeSlider');
			const $progressBar = videoControls.find('.progressBar');
			const $progressContainer = videoControls.find('.progressContainer');
			const $currentTimeDisplay = videoControls.find('.currentTime');
			const $totalTimeDisplay = videoControls.find('.totalTime');

			// const mouseMoved = false;
			let fadeTimeout;

			let storeVolume = 0.5;
			let isDragging = false;
			let isTouch = false; // Track if the user is interacting via touch

			// Show controls immediately
			videoControls.show();

			function toggleControls() {
				if ($(window).width() < 768) {
					$volumeSlider.remove(); // Hide controls for small screens
				}
			}

			toggleControls();

			// Optional: Add a resize event listener to toggle controls on window resize
			$(window).resize(function () {
				toggleControls();
			});

			// Format time helper function
			function formatTime(seconds) {
				const minutes = Math.floor(seconds / 60);
				const secs = Math.floor(seconds % 60);
				return `${
					minutes < 10 ? '0' : ''
				}${minutes}:${secs < 10 ? '0' : ''}${secs}`;
			}

			function showControls() {
				videoControls.stop(true, true).fadeIn(200).css('opacity', 1);
			}

			function hideControls() {
				videoControls.stop(true, true).fadeOut(200);
			}

			// Update the progress bar width based on video progress
			function updateProgressBar() {
				const progressPercent =
					(video.currentTime / video.duration) * 100;
				$progressBar.css('width', `${progressPercent}%`);
				$currentTimeDisplay.text(formatTime(video.currentTime));

				if (video.currentTime === video.duration) {
					video.currentTime = 0;
					showControls();
					video.pause();
					$playBtn.show();
					$pauseBtn.hide();
				}
			}

			// Normalize event position (mouse/touch)
			function getEventPosition(e) {
				const rect = $progressContainer[0].getBoundingClientRect();
				let offsetX;

				if (e.type.startsWith('touch')) {
					offsetX = e.touches[0].clientX - rect.left; // Touch position
				} else {
					offsetX = e.clientX - rect.left; // Mouse position
				}

				return offsetX;
			}

			// Seek to a specific time based on the event position
			function seek(e) {
				const totalWidth =
					$progressContainer[0].getBoundingClientRect().width;
				const offsetX = getEventPosition(e);
				const percentage = offsetX / totalWidth;
				const newTime = percentage * video.duration;
				video.currentTime = newTime; // Immediately seek to the new time
			}

			function disappearingControls() {
				videoContainer.removeClass('cursor-hidden');
				clearTimeout(fadeTimeout);

				if (!video.paused) {
					showControls();
					fadeTimeout = setTimeout(function () {
						if (!video.paused) {
							hideControls();
							videoContainer.addClass('cursor-hidden');
						}
					}, 1500);
				}
			}

			// Detect fullscreen change event (exiting fullscreen)
			document.addEventListener(
				'fullscreenchange',
				handleFullscreenChange
			);
			document.addEventListener(
				'webkitfullscreenchange',
				handleFullscreenChange
			); // Safari and iOS Safari
			document.addEventListener(
				'mozfullscreenchange',
				handleFullscreenChange
			); // Firefox
			document.addEventListener(
				'MSFullscreenChange',
				handleFullscreenChange
			); // IE/Edge

			// Handle fullscreen change events
			function handleFullscreenChange() {
				// Check if fullscreen has been exited
				if (
					!document.fullscreenElement &&
					!document.webkitFullscreenElement &&
					!document.mozFullScreenElement &&
					!document.msFullscreenElement
				) {
					console.log('Fullscreen mode exited');

					// Check if the video is paused (it usually pauses automatically on iOS)
					if (!video.paused) {
						console.log('Resuming playback after fullscreen exit');
						video.pause(); // Resume playback if paused
					}
				}
			}

			// Play or pause the video
			function playPause() {
				if (video.paused) {
					video.play();
					$playBtn.hide();
					$pauseBtn.show();
					video.volume = storeVolume;
					videoElement.prop('muted', false);
					$volumeSlider.css('--volume-fill', storeVolume * 100 + '%');
					if (storeVolume > 0) {
						unmute();
					}
					disappearingControls();
				} else {
					video.pause();
					$playBtn.show();
					$pauseBtn.hide();
					videoElement.prop('muted', true);
				}
			}

			function mute() {
				video.muted = true;
				$muteBtn.hide();
				$unmuteBtn.show();
				$volumeSlider.css('--volume-fill', 0 + '%');
				video.volume = 0;
			}

			function unmute() {
				video.muted = false;
				$muteBtn.show();
				$unmuteBtn.hide();
				$volumeSlider.css('--volume-fill', storeVolume * 100 + '%');
				videoElement.prop('muted', false);
				video.volume = storeVolume;
			}

			// Function to update the volume bar fill
			function updateVolumeFill(slider) {
				const value = $(slider).val();
				const percentage = value * 100;
				$(slider).css('--volume-fill', `${percentage}%`);
			}

			// Add event listeners for both mouse and touch
			function addSeekEventListeners() {
				$progressContainer.on('mousedown touchstart', function (e) {
					isDragging = true;
					seek(e);
					e.preventDefault(); // Prevent default scrolling on touch
				});

				$(window).on('mousemove touchmove', function (e) {
					if (isDragging) {
						seek(e);
					}
				});

				$(window).on('mouseup touchend', function () {
					isDragging = false;
				});
			}

			function toggleFullscreen(e) {
				// Play the video if it's paused, then request fullscreen
				if (video.paused) {
					video.play();

					setTimeout(function () {
						// Enter fullscreen after the video starts playing
						enterFullscreen();
					}, 500); // Adjust delay as needed (200ms should be enough)
				} else {
					// If the video is already playing, enter fullscreen directly
					enterFullscreen();
				}
			}

			function enterFullscreen() {
				// Adding a slight delay to ensure the video is in the correct state
				// Safari and iOS Safari specific fullscreen handling
				if (video.webkitEnterFullscreen) {
					video.webkitEnterFullscreen(); // iOS native fullscreen
					console.log('iOS native fullscreen');
				} else if (video.webkitRequestFullscreen) {
					video.webkitRequestFullscreen(); // Safari
					console.log('Safari fullscreen');
				} else if (video.requestFullscreen) {
					video.requestFullscreen(); // Standard Fullscreen API
					console.log('Standard fullscreen');
				} else {
					console.error(
						'Fullscreen API is not supported by this browser.'
					);
				}
				// Update play/pause button states
				$playBtn.show();
				$pauseBtn.hide();
			}

			// Play or pause the video (handle both click and touch)
			$playPauseBtn.on('click touchstart', function (e) {
				// Prevent both events from triggering the function twice
				if (!isTouch || e.type === 'touchstart') {
					playPause();
					isTouch = e.type === 'touchstart'; // Set the touch flag
				}
				e.preventDefault(); // Prevent default on touch
			});

			// Mute or unmute the video
			$muteBtnWrapper.on('click', function () {
				if (!video.muted) {
					mute();
				} else {
					unmute();
				}
			});

			// // Play or pause the video (handle both click and touch)
			// // Attach event listener
			$openFullscreen.on('click touchend', toggleFullscreen);

			// Show the volume slider when hovering over the mute button or the slider itself
			$volumeWrapper.on('mouseenter touchstart', function () {
				$volumeSlider.stop(true, true).fadeIn(200);
			});

			$volumeWrapper.on('mouseleave touchend', function () {
				$volumeSlider.stop(true, true).fadeOut(200);
			});

			// Adjust the video volume
			$volumeSlider.on('input', function () {
				video.volume = $(this).val();
				storeVolume = video.volume;
				if (video.volume > 0) {
					unmute();
				} else {
					mute();
				}
			});

			// Update the progress bar as the video plays
			$(video).on('timeupdate', updateProgressBar);

			// Debounce controls hiding on mobile and desktop
			videoContainer.on('mousemove touchmove', function () {
				videoContainer.removeClass('cursor-hidden');
				clearTimeout(fadeTimeout);

				if (!video.paused) {
					showControls();
					fadeTimeout = setTimeout(function () {
						if (!video.paused) {
							// hideControls();
							videoContainer.addClass('cursor-hidden');
						}
					}, 1500);
				}
			});

			// When the volume slider is adjusted, update the fill
			$volumeSlider.on('input', function () {
				updateVolumeFill(this);
			});

			// Initialize the volume bar fill
			updateVolumeFill($volumeSlider[0]);

			// Add seeking event listeners for both mouse and touch
			addSeekEventListeners();
		});
	});
})();
