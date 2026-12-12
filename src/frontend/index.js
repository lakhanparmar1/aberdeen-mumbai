/**
 * WordPress Interactivity API store for Aberdeen Mumbai.
 *
 * Powers:
 * 1. /programmes filter bar (REST API fetch, history.pushState, loading & empty states)
 * 2. Home hero slideshow (prevSlide, nextSlide, goToSlide)
 * 3. Lead form modal & Thank You confirmation alert
 *
 * Note: Server-hydrated keys (activeType, restUrl, archiveUrls, programs,
 * isLoading, hasError, errorMessage, currentSlide, totalSlides, isModalOpen,
 * isSubmitted) are provided via wp_interactivity_state() in header.php and
 * MUST NOT be overwritten with hardcoded defaults here.
 */
import { store, getContext } from '@wordpress/interactivity';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const { state } = store( 'aberdeen/programmes', {
	state: {
		// Client-only UI flags and form state (not supplied by PHP).
		hasFiltered: false,
		leadForm: {
			fullName: '',
			email: '',
			phone: '',
			programme: '',
			message: '',
		},
		leadErrors: {
			fullName: '',
			email: '',
			phone: '',
		},

		get isEmpty() {
			return (
				! state.isLoading &&
				! state.hasError &&
				Array.isArray( state.programs ) &&
				state.programs.length === 0
			);
		},

		get isAllActive() {
			return ( state.activeType || 'all' ) === 'all';
		},

		get isUndergraduateActive() {
			return state.activeType === 'undergraduate';
		},

		get isPostgraduateActive() {
			return state.activeType === 'postgraduate';
		},

		get showGroupedView() {
			return (
				state.isAllActive && ! state.isLoading && ! state.hasError
			);
		},

		get showSsrGrid() {
			return ! state.hasFiltered && ! state.isLoading && ! state.hasError;
		},

		get showDynamicGrid() {
			return (
				! state.isAllActive &&
				! state.isLoading &&
				! state.hasError &&
				Array.isArray( state.programs ) &&
				state.programs.length > 0
			);
		},

		get showDynamicTaxGrid() {
			return (
				state.hasFiltered &&
				! state.isLoading &&
				! state.hasError &&
				Array.isArray( state.programs ) &&
				state.programs.length > 0
			);
		},

		get slideTransform() {
			return `translateX(-${ ( state.currentSlide || 0 ) * 100 }%)`;
		},

		get isSlideActive() {
			const context = getContext();
			return Number( context.slideIndex ) === ( state.currentSlide || 0 );
		},

		get hasFullNameError() {
			return Boolean( state.leadErrors.fullName );
		},

		get hasEmailError() {
			return Boolean( state.leadErrors.email );
		},

		get hasPhoneError() {
			return Boolean( state.leadErrors.phone );
		},

		get isFormVisible() {
			return Boolean( state.isModalOpen ) && ! state.isSubmitted;
		},

		get isThankYouVisible() {
			return Boolean( state.isModalOpen ) && Boolean( state.isSubmitted );
		},

		get hasAcademicYear() {
			const context = getContext();
			return Boolean( context.item && context.item.academic_year );
		},

		get hasDuration() {
			const context = getContext();
			return Boolean( context.item && context.item.duration );
		},

		get activeTypeLabel() {
			if ( state.activeType === 'undergraduate' ) {
				return 'Undergraduate Programmes';
			}
			if ( state.activeType === 'postgraduate' ) {
				return 'Postgraduate Programmes';
			}
			return 'All Programmes';
		},
	},

	actions: {
		async filterByType( event ) {
			if ( event && typeof event.preventDefault === 'function' ) {
				event.preventDefault();
			}

			const context = getContext();
			const nextType = ( context.type || 'all' ).toLowerCase();

			if ( state.activeType === nextType && ! state.hasError ) {
				return;
			}

			state.activeType = nextType;
			state.hasFiltered = true;
			state.isLoading = true;
			state.hasError = false;
			state.errorMessage = '';

			// Update browser URL without full page reload using server-provided URLs.
			const targetUrl =
				( state.archiveUrls && state.archiveUrls[ nextType ] ) ||
				( event && event.currentTarget && event.currentTarget.href ) ||
				'';

			if (
				targetUrl &&
				typeof window !== 'undefined' &&
				window.history &&
				typeof window.history.pushState === 'function'
			) {
				window.history.pushState( { type: nextType }, '', targetUrl );
			}

			const baseRestUrl =
				typeof state.restUrl === 'string' && state.restUrl.length > 0
					? state.restUrl
					: '/wp-json/programs/v1/list';

			try {
				const separator = baseRestUrl.includes( '?' ) ? '&' : '?';
				const requestUrl = `${ baseRestUrl }${ separator }type=${ encodeURIComponent(
					nextType
				) }`;

				const response = await window.fetch( requestUrl, {
					headers: {
						Accept: 'application/json',
					},
				} );

				if ( ! response.ok ) {
					throw new Error( `HTTP ${ response.status }` );
				}

				const data = await response.json();
				state.programs = Array.isArray( data.items ) ? data.items : [];
			} catch ( error ) {
				state.hasError = true;
				state.programs = [];
				state.errorMessage =
					'Unable to load programmes right now. Please try again.';
			} finally {
				state.isLoading = false;
			}
		},

		prevSlide() {
			const total = state.totalSlides || 1;
			state.currentSlide = ( ( state.currentSlide || 0 ) - 1 + total ) % total;
		},

		nextSlide() {
			const total = state.totalSlides || 1;
			state.currentSlide = ( ( state.currentSlide || 0 ) + 1 ) % total;
		},

		goToSlide() {
			const context = getContext();
			const index = Number( context.slideIndex );
			const total = state.totalSlides || 3;
			if ( Number.isInteger( index ) && index >= 0 && index < total ) {
				state.currentSlide = index;
			}
		},

		openModal( event ) {
			if ( event && typeof event.preventDefault === 'function' ) {
				event.preventDefault();
			}

			const context = getContext();
			if ( context && context.programme ) {
				state.leadForm.programme = String( context.programme );
			}

			state.isModalOpen = true;
			state.isSubmitted = false;
			state.leadErrors = {
				fullName: '',
				email: '',
				phone: '',
			};

			if ( typeof document !== 'undefined' && document.body ) {
				document.body.classList.add( 'am-modal-open' );
			}
		},

		closeModal( event ) {
			if ( event && typeof event.preventDefault === 'function' ) {
				event.preventDefault();
			}

			state.isModalOpen = false;
			if ( typeof document !== 'undefined' && document.body ) {
				document.body.classList.remove( 'am-modal-open' );
			}
		},

		handleBackdropClick( event ) {
			if ( event && event.target === event.currentTarget ) {
				state.isModalOpen = false;
				if ( typeof document !== 'undefined' && document.body ) {
					document.body.classList.remove( 'am-modal-open' );
				}
			}
		},

		updateField( event ) {
			const input = event.target;
			if ( ! input || ! input.name ) {
				return;
			}

			const field = input.name;
			if ( Object.prototype.hasOwnProperty.call( state.leadForm, field ) ) {
				state.leadForm[ field ] = input.value;
			}
			if (
				Object.prototype.hasOwnProperty.call( state.leadErrors, field )
			) {
				state.leadErrors[ field ] = '';
			}
		},

		submitLeadForm( event ) {
			if ( event && typeof event.preventDefault === 'function' ) {
				event.preventDefault();
			}

			const errors = {
				fullName: '',
				email: '',
				phone: '',
			};

			const fullName = state.leadForm.fullName.trim();
			const email = state.leadForm.email.trim();
			const phone = state.leadForm.phone.trim();

			if ( fullName.length < 2 ) {
				errors.fullName = 'Please enter your full name.';
			}

			if ( ! EMAIL_PATTERN.test( email ) ) {
				errors.email = 'Please enter a valid email address.';
			}

			if ( phone.length > 0 && phone.replace( /\D/g, '' ).length < 7 ) {
				errors.phone = 'Please enter a valid phone number.';
			}

			state.leadErrors = errors;

			if ( errors.fullName || errors.email || errors.phone ) {
				return;
			}

			state.isSubmitted = true;
		},
	},
} );
