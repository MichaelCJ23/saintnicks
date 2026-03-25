(function () {
	$(document).ready(function () {
		$('.project-full-width-video.scrollyVideo').each(function () {
			const videoWrapper = $(this);
			const scrollyVideoId = videoWrapper
				.find($('.scrolly-video'))
				.data('scrolly-video-id');
			console.log(scrollyVideoId);

			const scrollyVideoSource = $('#video-' + scrollyVideoId).data(
				'scrolly-video'
			);
			console.log(scrollyVideoSource);

			const videoElement = document.createElement('video');
			videoElement.src = scrollyVideoSource;
			videoElement.preload = 'metadata'; // Load metadata to access duration

			// When the video metadata is loaded, adjust the height
			videoElement.addEventListener('loadedmetadata', function () {
				const duration = videoElement.duration; // Duration in seconds
				const heightPerSecond = 50; // Adjust this value to control height per second

				// Calculate new height based on duration
				const newHeight = duration * heightPerSecond;
				document.getElementById(
					'scrolly-video-container-' + scrollyVideoId
				).style.height = newHeight + 'vh'; // Set the new height
			});

			new ScrollyVideo({
				scrollyVideoContainer: 'video-' + scrollyVideoId,
				src: videoElement.src,
				transitionSpeed: 2,
				cover: false,
				full: false,
			});
		});

		// Append video element to the video container
		// document.getElementById('video').appendChild(videoElement);
	});
})();
