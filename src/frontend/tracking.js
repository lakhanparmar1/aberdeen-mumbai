/**
 * Event-delegated click tracking sender (vanilla JS, zero jQuery).
 *
 * Reads JSON payloads from [data-track] attributes on click, parses safely,
 * and dispatches non-blocking beacons to POST /wp-json/programs/v1/track.
 * Because the listener is attached to document, dynamically rendered cards
 * from the Interactivity API are tracked automatically without re-binding.
 */
( function () {
	'use strict';

	const MAX_BYTES = 2048;

	function getTrackUrl() {
		if (
			window.aberdeenTracking &&
			typeof window.aberdeenTracking.trackUrl === 'string' &&
			window.aberdeenTracking.trackUrl.length > 0
		) {
			return window.aberdeenTracking.trackUrl;
		}
		return '/wp-json/programs/v1/track';
	}

	function sendTrackingEvent( payload ) {
		const url = getTrackUrl();
		const body = JSON.stringify( {
			page_url: window.location.pathname || '/',
			payload,
		} );

		if ( body.length > MAX_BYTES ) {
			return;
		}

		try {
			if (
				typeof navigator !== 'undefined' &&
				typeof navigator.sendBeacon === 'function'
			) {
				const blob = new Blob( [ body ], {
					type: 'application/json',
				} );
				const sent = navigator.sendBeacon( url, blob );
				if ( sent ) {
					return;
				}
			}

			if ( typeof window.fetch === 'function' ) {
				window
					.fetch( url, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
						},
						body,
						keepalive: true,
						credentials: 'same-origin',
					} )
					.catch( () => {
						// Tracking must never break the page.
					} );
			}
		} catch ( error ) {
			// Swallow errors so navigation and UX remain unaffected.
		}
	}

	function handleDocumentClick( event ) {
		const target = event.target;
		if ( ! target || typeof target.closest !== 'function' ) {
			return;
		}

		const trackedEl = target.closest( '[data-track]' );
		if ( ! trackedEl ) {
			return;
		}

		const raw = trackedEl.getAttribute( 'data-track' );
		if ( ! raw ) {
			return;
		}

		let parsed;
		try {
			parsed = JSON.parse( raw );
		} catch ( error ) {
			return;
		}

		if ( ! parsed || typeof parsed !== 'object' ) {
			return;
		}

		sendTrackingEvent( parsed );
	}

	document.addEventListener( 'click', handleDocumentClick, {
		passive: true,
	} );
} )();
