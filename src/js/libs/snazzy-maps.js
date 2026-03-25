// When the window has finished loading create our google map below
//google.maps.event.addDomListener(window, 'load', init);

(function ($) {
	// console.log(passed_object);
	$(window).on("load", function () {

		var lat1 = $('.map-coordinates-1').data("lat-1");
		var lang1 = $('.map-coordinates-1').data("lng-1");

		var lat2 =	$('.map-coordinates-2').data("lat-2");
		var lang2 =	$('.map-coordinates-2').data("lng-2");

		// console.log(lat1);
		// console.log(lang1);

		// console.log(lat2);
		// console.log(lang2);

		function initMap() {
			// Basic options for a simple Google Map
			// For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
			const mapOptions = {
				// How zoomed in you want the map to start at (always required)
				zoom: 17,

				// The latitude and longitude to center the map (always required)
				center: new google.maps.LatLng(lat1, lang1), // New York
				styles: [
					{
						featureType: 'administrative',
						elementType: 'all',
						stylers: [
							{
								saturation: '-100',
							},
						],
					},
					{
						featureType: 'administrative.province',
						elementType: 'all',
						stylers: [
							{
								visibility: 'off',
							},
						],
					},
					{
						featureType: 'landscape',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								lightness: 65,
							},
							{
								visibility: 'on',
							},
						],
					},
					{
						featureType: 'poi',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								lightness: '50',
							},
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'road',
						elementType: 'all',
						stylers: [
							{
								saturation: '-100',
							},
						],
					},
					{
						featureType: 'road.highway',
						elementType: 'all',
						stylers: [
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'road.arterial',
						elementType: 'all',
						stylers: [
							{
								lightness: '30',
							},
						],
					},
					{
						featureType: 'road.local',
						elementType: 'all',
						stylers: [
							{
								lightness: '40',
							},
						],
					},
					{
						featureType: 'transit',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'water',
						elementType: 'geometry',
						stylers: [
							{
								hue: '#ffff00',
							},
							{
								lightness: -25,
							},
							{
								saturation: -97,
							},
						],
					},
					{
						featureType: 'water',
						elementType: 'labels',
						stylers: [
							{
								lightness: -25,
							},
							{
								saturation: -100,
							},
						],
					},
				],
			};

			const mapOptions2 = {
				// How zoomed in you want the map to start at (always required)
				zoom: 17,

				// The latitude and longitude to center the map (always required)
				center: new google.maps.LatLng(lat2, lang2), // New York

				// How you would like to style the map.
				// This is where you would paste any style found on Snazzy Maps.
				styles: [
					{
						featureType: 'administrative',
						elementType: 'all',
						stylers: [
							{
								saturation: '-100',
							},
						],
					},
					{
						featureType: 'administrative.province',
						elementType: 'all',
						stylers: [
							{
								visibility: 'off',
							},
						],
					},
					{
						featureType: 'landscape',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								lightness: 65,
							},
							{
								visibility: 'on',
							},
						],
					},
					{
						featureType: 'poi',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								lightness: '50',
							},
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'road',
						elementType: 'all',
						stylers: [
							{
								saturation: '-100',
							},
						],
					},
					{
						featureType: 'road.highway',
						elementType: 'all',
						stylers: [
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'road.arterial',
						elementType: 'all',
						stylers: [
							{
								lightness: '30',
							},
						],
					},
					{
						featureType: 'road.local',
						elementType: 'all',
						stylers: [
							{
								lightness: '40',
							},
						],
					},
					{
						featureType: 'transit',
						elementType: 'all',
						stylers: [
							{
								saturation: -100,
							},
							{
								visibility: 'simplified',
							},
						],
					},
					{
						featureType: 'water',
						elementType: 'geometry',
						stylers: [
							{
								hue: '#ffff00',
							},
							{
								lightness: -25,
							},
							{
								saturation: -97,
							},
						],
					},
					{
						featureType: 'water',
						elementType: 'labels',
						stylers: [
							{
								lightness: -25,
							},
							{
								saturation: -100,
							},
						],
					},
				],
			};

			// Get the HTML DOM element that will contain your map
			// We are using a div with id="map" seen below in the <body>
			const mapElement1 = document.getElementById('map1');
			const mapElement2 = document.getElementById('map2');

			// Create the Google Map using our element and options defined above
			const map1 = new google.maps.Map(mapElement1, mapOptions);
			const map2 = new google.maps.Map(mapElement2, mapOptions2);

			const marker1 = new google.maps.Marker({
				map: map1,
				position: new google.maps.LatLng(lat1, lang1),
			});

			const marker2 = new google.maps.Marker({
				map: map2,
				position: new google.maps.LatLng(
					lat2, lang2
				),
			});
		}
		initMap();

	});
})(jQuery);