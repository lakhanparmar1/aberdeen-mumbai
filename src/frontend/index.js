/**
 * WordPress Interactivity API store for Aberdeen Mumbai.
 *
 * Powers:
 * 1. /programmes filter bar (REST API fetch, history.pushState, loading & empty states)
 * 2. Home hero slideshow (prevSlide, nextSlide, goToSlide)
 * 3. Lead form modal & Thank You confirmation alert
 */
import { store, getContext } from '@wordpress/interactivity';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const { state } = store( 'aberdeen/programmes', {
	state: {
		// Filter state.
		activeType: 'all',
		isLoading: false,
		hasError: false,
		errorMessage: '',
		programs: [],
		restUrl: '/wp-json/programs/v1/list',
		archiveUrls: {
			all: '/programmes/',
			undergraduate: '/programmes/undergraduate/',
			postgraduate: '/programmes/postgraduate/',
		},

		// Hero slideshow state.
		currentSlide: 0,
		totalSlides: 3,

		// Lead modal state.
		isModalOpen: false,
		isSubmitted: false,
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
			return state.activeType === 'all';
		},

		get isUndergraduateActive() {
			return state.activeType === 'undergraduate';
		},

		get isPostgraduateActive() {
			return state.activeType === 'postgraduate';
		},

		get slideTransform() {
			return `translateX(-${ state.currentSlide * 100 }%)`;
		},

		get isSlideActive() {
			const context = getContext();
			return Number( context.slideIndex ) === state.currentSlide;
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
			return state.isModalOpen && ! state.isSubmitted;
		},

		get isThankYouVisible() {
			return state.isModalOpen && state.isSubmitted;
		},

		get hasImage() {
			const context = getContext();
			return Boolean( context.item && context.item.image_url );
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
			state.isLoading = true;
			state.hasError = false;
			state.errorMessage = '';

			// Update browser URL without full page reload.
			const targetUrl =
				( state.archiveUrls && state.archiveUrls[ nextType ] ) ||
				( nextType === 'all'
					? '/programmes/'
					: `/programmes/${ nextType }/` );

			if (
				typeof window !== 'undefined' &&
				window.history &&
				typeof window.history.pushState === 'function'
			) {
				window.history.pushState( { type: nextType }, '', targetUrl );
			}

			try {
				const separator = state.restUrl.includes( '?' ) ? '&' : '?';
				const requestUrl = `${ state.restUrl }${ separator }type=${ encodeURIComponent(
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
				state.errorMessage =
					'Unable to load programmes right now. Please try again.';
			} finally {
				state.isLoading = false;
			}
		},

		prevSlide() {
			const total = state.totalSlides || 1;
			state.currentSlide = ( state.currentSlide - 1 + total ) % total;
		},

		nextSlide() {
			const total = state.totalSlides || 1;
			state.currentSlide = ( state.currentSlide + 1 ) % total;
		},

		goToSlide() {
			const context = getContext();
			const index = Number( context.slideIndex );
			if (
				Number.isInteger( index ) &&
				index >= 0 &&
				index < state.totalSlides
			) {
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
