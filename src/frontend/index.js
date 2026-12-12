/**
 * WordPress Interactivity API store for Aberdeen Mumbai.
 *
 * Powers:
 * 1. /programmes filter bar (REST API fetch, history.pushState, loading & empty states)
 * 2. Home hero slideshow (prevSlide, nextSlide, goToSlide)
 * 3. Lead form modal (dependent Level->Programme & Country->City dropdowns,
 *    pre-fill from single program CTAs, client-side validation, Thank You alert)
 *
 * Note: Server-hydrated keys (activeType, restUrl, archiveUrls, programs,
 * isLoading, hasError, errorMessage, currentSlide, totalSlides, isModalOpen,
 * isSubmitted, leadLevels, leadAllPrograms, leadCitiesByCountry) are provided
 * via wp_interactivity_state() in header.php and MUST NOT be overwritten here.
 */
import { store, getContext } from '@wordpress/interactivity';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function createEmptyErrors() {
	return {
		enquiringAs: '',
		level: '',
		programme: '',
		firstName: '',
		lastName: '',
		country: '',
		city: '',
		phone: '',
		email: '',
	};
}

function createInitialLeadForm() {
	return {
		enquiringAs: '',
		level: '',
		programme: '',
		firstName: '',
		lastName: '',
		country: '',
		city: '',
		phone: '+91',
		email: '',
	};
}

const { state } = store( 'aberdeen/programmes', {
	state: {
		// Client-only UI flags and form state (not supplied by PHP).
		hasFiltered: false,
		isSubmitting: false,
		leadForm: createInitialLeadForm(),
		leadErrors: createEmptyErrors(),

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
			return state.isAllActive && ! state.isLoading && ! state.hasError;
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

		// Dependent dropdown: Level -> Programme.
		get filteredLeadProgrammes() {
			const all = Array.isArray( state.leadAllPrograms )
				? state.leadAllPrograms
				: [];
			const selectedLevel = state.leadForm.level || '';
			if ( ! selectedLevel ) {
				return all;
			}
			return all.filter( ( item ) => item.type_slug === selectedLevel );
		},

		// Dependent dropdown: Country -> City.
		get availableCities() {
			const map = state.leadCitiesByCountry || {};
			const country = state.leadForm.country || '';
			if ( ! country || ! Array.isArray( map[ country ] ) ) {
				return [];
			}
			return map[ country ];
		},

		get isProgrammeSelected() {
			const context = getContext();
			return Boolean(
				context.item && context.item.slug === state.leadForm.programme
			);
		},

		get isCitySelected() {
			const context = getContext();
			return Boolean( context.item && context.item === state.leadForm.city );
		},

		get hasEnquiringAsError() {
			return Boolean( state.leadErrors.enquiringAs );
		},

		get hasLevelError() {
			return Boolean( state.leadErrors.level );
		},

		get hasProgrammeError() {
			return Boolean( state.leadErrors.programme );
		},

		get hasFirstNameError() {
			return Boolean( state.leadErrors.firstName );
		},

		get hasLastNameError() {
			return Boolean( state.leadErrors.lastName );
		},

		get hasCountryError() {
			return Boolean( state.leadErrors.country );
		},

		get hasCityError() {
			return Boolean( state.leadErrors.city );
		},

		get hasPhoneError() {
			return Boolean( state.leadErrors.phone );
		},

		get hasEmailError() {
			return Boolean( state.leadErrors.email );
		},

		get submitButtonLabel() {
			return state.isSubmitting ? 'Submitting…' : 'Submit';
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
			state.currentSlide =
				( ( state.currentSlide || 0 ) - 1 + total ) % total;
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

			// Reset errors/submission state whenever reopening.
			state.leadErrors = createEmptyErrors();
			state.isSubmitting = false;
			state.isSubmitted = false;

			// Pre-select Level and Programme when opened from a single program page.
			if (
				context &&
				( context.levelSlug || context.programmeSlug )
			) {
				state.leadForm.level = context.levelSlug
					? String( context.levelSlug )
					: '';
				state.leadForm.programme = context.programmeSlug
					? String( context.programmeSlug )
					: '';
			}

			if ( ! state.leadForm.phone ) {
				state.leadForm.phone = '+91';
			}

			state.isModalOpen = true;

			if ( typeof document !== 'undefined' && document.body ) {
				document.body.classList.add( 'am-modal-open' );
			}
		},

		closeModal( event ) {
			if ( event && typeof event.preventDefault === 'function' ) {
				event.preventDefault();
			}

			state.isModalOpen = false;
			state.isSubmitting = false;
			if ( typeof document !== 'undefined' && document.body ) {
				document.body.classList.remove( 'am-modal-open' );
			}
		},

		handleBackdropClick( event ) {
			if ( event && event.target === event.currentTarget ) {
				state.isModalOpen = false;
				state.isSubmitting = false;
				if ( typeof document !== 'undefined' && document.body ) {
					document.body.classList.remove( 'am-modal-open' );
				}
			}
		},

		handleKeydown( event ) {
			if ( state.isModalOpen && event && event.key === 'Escape' ) {
				state.isModalOpen = false;
				state.isSubmitting = false;
				if ( typeof document !== 'undefined' && document.body ) {
					document.body.classList.remove( 'am-modal-open' );
				}
			}
		},

		handleLevelChange( event ) {
			const nextLevel = event && event.target ? event.target.value : '';
			state.leadForm.level = nextLevel;
			state.leadErrors.level = '';

			// Reset programme if the current selection no longer belongs to this level.
			if ( state.leadForm.programme ) {
				const all = Array.isArray( state.leadAllPrograms )
					? state.leadAllPrograms
					: [];
				const match = all.find(
					( item ) => item.slug === state.leadForm.programme
				);
				if ( ! match || ( nextLevel && match.type_slug !== nextLevel ) ) {
					state.leadForm.programme = '';
				}
			}
		},

		handleCountryChange( event ) {
			const nextCountry = event && event.target ? event.target.value : '';
			state.leadForm.country = nextCountry;
			state.leadForm.city = '';
			state.leadErrors.country = '';
			state.leadErrors.city = '';
		},

		updateField( event ) {
			const input = event.target;
			if ( ! input || ! input.name ) {
				return;
			}

			const field = input.name;
			if (
				Object.prototype.hasOwnProperty.call( state.leadForm, field )
			) {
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

			const errors = createEmptyErrors();
			const form = state.leadForm;

			if ( ! String( form.enquiringAs || '' ).trim() ) {
				errors.enquiringAs = 'Please select an option.';
			}

			if ( ! String( form.level || '' ).trim() ) {
				errors.level = 'Please select a level of interest.';
			}

			if ( ! String( form.programme || '' ).trim() ) {
				errors.programme = 'Please select a programme of interest.';
			}

			if ( String( form.firstName || '' ).trim().length < 2 ) {
				errors.firstName = 'Please enter your first name.';
			}

			if ( String( form.lastName || '' ).trim().length < 2 ) {
				errors.lastName = 'Please enter your last name.';
			}

			if ( ! String( form.country || '' ).trim() ) {
				errors.country = 'Please select your country.';
			}

			if ( ! String( form.city || '' ).trim() ) {
				errors.city = 'Please select your city.';
			}

			const phoneDigits = String( form.phone || '' ).replace( /\D/g, '' );
			if ( phoneDigits.length < 7 ) {
				errors.phone = 'Please enter a valid phone number.';
			}

			if ( ! EMAIL_PATTERN.test( String( form.email || '' ).trim() ) ) {
				errors.email = 'Please enter a valid email address.';
			}

			state.leadErrors = errors;

			const hasAnyError = Object.values( errors ).some( Boolean );
			if ( hasAnyError ) {
				return;
			}

			state.isSubmitting = true;
			window.setTimeout( () => {
				state.isSubmitting = false;
				state.isSubmitted = true;
			}, 180 );
		},
	},
} );
