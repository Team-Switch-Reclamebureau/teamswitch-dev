jQuery(document).ready(function ($) {
	// some options
	const CLUSTER = true; // cluster markers when zoomed out
	const ZOOM_DEFAULT = 10; // zoom level when loading the map
	const ZOOM_FEATURE = 15; // zoom level when clicking on a marker
	const ZOOM_CLUSTER = 14; // zoom level when clicking on a cluster

	const mapElements = document.querySelectorAll('.map-container > .mapbox');

	if (!mapElements || mapElements.length === 0) {
		return;
	}

	let popup;

	mapElements.forEach((mapElement) => {
		let mapId = mapElement.id;
		let data = loadMarkers(`#${mapId} .marker`);

		// colors
		let rootStyles = window.getComputedStyle(mapElement);
		const primaryColor = rootStyles.getPropertyValue('--accent').trim();
		const primaryColorText = rootStyles
			.getPropertyValue('--accent-text')
			.trim();

		// styles available in acf select field
		// /js/mapstyles/bright.json
		// /js/mapstyles/dark.json
		// /js/mapstyles/fjord.json
		// /js/mapstyles/liberty.json
		// /js/mapstyles/positron.json

		// new based on bright: https://maputnik.github.io/editor?style=https://tiles.openfreemap.org/styles/bright
		// new based on liberty: https://maputnik.github.io/editor?style=https://tiles.openfreemap.org/styles/liberty
		// new based on positron: https://maputnik.github.io/editor?style=https://tiles.openfreemap.org/styles/positron
		
		let mapStyle = mapElement.dataset.style || 'positron';

		const map = new maplibregl.Map({
			container: mapId, // container ID
			style: template + '/js/mapstyles/' + mapStyle + '.json',
			center: [4.8835154, 52.2105526], // starting position [lng, lat]
			zoom: ZOOM_DEFAULT, // starting zoom
			width: mapElement.innerWidth,
			height: mapElement.innerHeight,
		});

		// disable map zoom when using scroll
		map.scrollZoom.disable();
		map.touchZoomRotate.enable();

		map.on('idle', function () {
			map.resize();
		});

		map.on('style.load', () => {
			// map.setFog({}); // Set the default atmosphere style
		});

		// Add zoom and rotation controls to the map.
		map.addControl(
			new maplibregl.NavigationControl({
				visualizePitch: true,
				visualizeRoll: true,
				showZoom: true,
				showCompass: true,
			})
		);

		map.on('load', () => {
			map.addSource('pois', {
				type: 'geojson',
				data: data,
				cluster: CLUSTER,
				clusterMaxZoom: ZOOM_CLUSTER, // Max zoom to cluster points on
				clusterRadius: 50, // Radius of each cluster when clustering points (defaults to 50)
			});

			map.addLayer({
				id: 'clusters',
				type: 'circle',
				source: 'pois',
				filter: ['has', 'point_count'],
				paint: {
					'circle-color': primaryColor,
					'circle-radius': 20,
					'circle-stroke-width': 2,
					'circle-stroke-color': primaryColor,
				},
			});

			map.addLayer({
				id: 'cluster-count',
				type: 'symbol',
				source: 'pois',
				filter: ['has', 'point_count'],
				layout: {
					'text-field': '{point_count_abbreviated}',
					'text-font': ['Noto Sans Regular'],
					'text-size': 14,
				},
				paint: {
					'text-color': primaryColorText,
				},
			});

			map.addLayer({
				id: 'unclustered-point',
				type: 'circle',
				source: 'pois',
				filter: ['!', ['has', 'point_count']],
				paint: {
					'circle-color': primaryColor,
					'circle-radius': 12,
					'circle-stroke-width': 0,
					'circle-stroke-color': primaryColor,
				},
			});

			// inspect a cluster on click
			map.on('click', 'clusters', async (e) => {
				const features = map.queryRenderedFeatures(e.point, {
					layers: ['clusters'],
				});
				const clusterId = features[0].properties.cluster_id;
				const zoom = await map
					.getSource('pois')
					.getClusterExpansionZoom(clusterId);
				map.easeTo({
					center: features[0].geometry.coordinates,
					zoom,
				});
			});

			function getPopupHTML(e) {
				return e.properties.popup;
			}

			// create custom markers
			// data.features.forEach((e) => {
			// 	const el = document.createElement('div');
			// 	el.className = 'custom-marker';

			// 	new mapboxgl.Marker(el, { anchor: 'bottom' })
			// 		.setLngLat(e.geometry.coordinates)
			// 		.addTo(map);
			// });

			// create all popups at once
			// data.features.forEach((e) => {
			// 	const coordinates = e.geometry.coordinates.slice();
			// 	const id = e.properties.id;

			// 	let popupHTML = getPopupHTML(e);
			// 	if (popupHTML) {
			// 		popup = new maplibregl.Popup({
			// 			closeOnClick: false,
			// 		})
			// 			.setLngLat(coordinates)
			// 			.setHTML(popupHTML);
			// 	}
			// });

			map.on('click', 'unclustered-point', (e) => {
				const coordinates = e.features[0].geometry.coordinates.slice();
				while (Math.abs(e.lngLat.lng - coordinates[0]) > 180) {
					coordinates[0] +=
						e.lngLat.lng > coordinates[0] ? 360 : -360;
				}

				let popupHTML = getPopupHTML(e.features[0]);

				// offset map center to show popup
				var xOffset = map.getCanvas().offsetHeight / 1.6 - 128;
				if (xOffset > 180) xOffset = 180;
				if (!popupHTML) xOffset = 0; // don't offset if there is no popup

				var yOffset = 0;

				map.flyTo({
					center: coordinates,
					offset: [yOffset, xOffset],
					zoom: ZOOM_FEATURE,
				});
				if (popupHTML) {
					popup = new maplibregl.Popup()
						.setLngLat(coordinates)
						.setHTML(popupHTML)
						.addTo(map);
				}
			});

			map.on('mouseenter', 'clusters', () => {
				map.getCanvas().style.cursor = 'pointer';
			});
			map.on('mouseleave', 'clusters', () => {
				map.getCanvas().style.cursor = '';
			});
			map.on('mouseenter', 'unclustered-point', () => {
				map.getCanvas().style.cursor = 'pointer';
			});
			map.on('mouseleave', 'unclustered-point', () => {
				map.getCanvas().style.cursor = '';
			});

			fit();
		});

		window.addEventListener('resize', () => {
			fit();
		});

		function fit() {
			//fit gl map to a geojson file bounds
			try {
				if (data.features.length > 1) {
					map.fitBounds(buildBounds(data), {
						padding: { top: 64, left: 64, right: 64, bottom: 128 },
					});
				} else if (data.features.length == 1) {
					map.fitBounds(buildBounds(data), {
						padding: { top: 64, left: 64, right: 64, bottom: 128 },
						zoom: ZOOM_DEFAULT,
					});
				} else {
					console.log('no markers found');
				}
			} catch (err) {
				console.error(err);
			}
		}

		function buildBounds(data) {
			const allLats = [];
			const allLngs = [];
			data.features.forEach((cord) => {
				allLats.push(cord.geometry.coordinates[1]);
				allLngs.push(cord.geometry.coordinates[0]);
			});
			const ne = [Math.max(...allLngs), Math.max(...allLats)];
			const sw = [Math.min(...allLngs), Math.min(...allLats)];
			return [sw, ne];
		}

		function loadMarkers(selector) {
			let data = {
				type: 'FeatureCollection',
				features: [],
			};

			// loop through all markers and add them to the geojson
			const markers = document.querySelectorAll(selector);
			if (markers) {
				markers.forEach((marker) => {
					data['features'] = [
						...data['features'],
						{
							type: 'Feature',
							properties: {
								title: marker.dataset.title,
								permalink: marker.dataset.permalink,
								image_url: marker.dataset.imageurl,
								id: marker.dataset.id,
								popup: marker.innerHTML,
							},
							geometry: {
								type: 'Point',
								coordinates: [
									marker.dataset.lng,
									marker.dataset.lat,
								],
							},
						},
					];
					marker.style.display = 'none';
				});
			}

			return data;
		}
	});
});
