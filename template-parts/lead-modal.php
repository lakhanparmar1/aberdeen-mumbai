<?php
/**
 * Lead Form Popup ("Register your interest") matching the exact Figma design
 * and Thank You confirmation alert, powered by @wordpress/interactivity.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lead_terms = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'DESC',
	)
);

$lead_countries = array(
	'India',
	'United Kingdom',
	'United Arab Emirates',
	'United States',
	'Singapore',
	'Other',
);

$lead_roles = array(
	'Student'              => __( 'Student', 'aberdeen-mumbai' ),
	'Parent / Guardian'    => __( 'Parent / Guardian', 'aberdeen-mumbai' ),
	'Education Counsellor' => __( 'Education Counsellor', 'aberdeen-mumbai' ),
	'Other'                => __( 'Other', 'aberdeen-mumbai' ),
);
?>
<div
	id="register-interest"
	class="lead-modal-backdrop"
	role="dialog"
	aria-modal="true"
	aria-labelledby="lead-modal-title"
	data-wp-bind--hidden="!state.isModalOpen"
	data-wp-on--click="actions.handleBackdropClick"
	data-wp-on-document--keydown="actions.handleKeydown"
	hidden
>
	<div class="lead-modal">
		<div class="lead-modal__header">
			<h2 id="lead-modal-title" class="lead-modal__title">
				<?php esc_html_e( 'Register your interest', 'aberdeen-mumbai' ); ?>
			</h2>
			<button
				type="button"
				class="lead-modal__close"
				aria-label="<?php esc_attr_e( 'Close dialog', 'aberdeen-mumbai' ); ?>"
				data-wp-on--click="actions.closeModal"
				<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'close-lead-modal', 'lead-modal', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<line x1="18" y1="6" x2="6" y2="18"/>
					<line x1="6" y1="6" x2="18" y2="18"/>
				</svg>
			</button>
		</div>

		<form
			class="lead-form"
			novalidate
			data-wp-bind--hidden="!state.isFormVisible"
			data-wp-on--submit="actions.submitLeadForm"
		>
			<div class="lead-modal__body">
				<div class="lead-form__field">
					<label class="lead-form__label" for="lead-enquiring-as">
						<?php esc_html_e( 'I am enquiring as', 'aberdeen-mumbai' ); ?>
						<span class="lead-form__req" aria-hidden="true">*</span>
					</label>
					<select
						id="lead-enquiring-as"
						name="enquiringAs"
						class="lead-form__input lead-form__select"
						required
						data-wp-bind--value="state.leadForm.enquiringAs"
						data-wp-class--is-invalid="state.hasEnquiringAsError"
						data-wp-on--change="actions.updateField"
					>
						<option value=""><?php esc_html_e( 'Select an option', 'aberdeen-mumbai' ); ?></option>
						<?php foreach ( $lead_roles as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="lead-form__error" data-wp-bind--hidden="!state.hasEnquiringAsError" data-wp-text="state.leadErrors.enquiringAs" hidden></p>
				</div>

				<div class="lead-form__row">
					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-level">
							<?php esc_html_e( 'Level of interest', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<select
							id="lead-level"
							name="level"
							class="lead-form__input lead-form__select"
							required
							data-wp-bind--value="state.leadForm.level"
							data-wp-class--is-invalid="state.hasLevelError"
							data-wp-on--change="actions.handleLevelChange"
						>
							<option value=""><?php esc_html_e( 'Select an option', 'aberdeen-mumbai' ); ?></option>
							<?php if ( ! is_wp_error( $lead_terms ) && is_array( $lead_terms ) ) : ?>
								<?php foreach ( $lead_terms as $term ) : ?>
									<option value="<?php echo esc_attr( sanitize_title( $term->slug ) ); ?>">
										<?php echo esc_html( $term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasLevelError" data-wp-text="state.leadErrors.level" hidden></p>
					</div>

					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-programme">
							<?php esc_html_e( 'Programme of interest', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<select
							id="lead-programme"
							name="programme"
							class="lead-form__input lead-form__select"
							required
							data-wp-bind--value="state.leadForm.programme"
							data-wp-class--is-invalid="state.hasProgrammeError"
							data-wp-on--change="actions.updateField"
						>
							<option value=""><?php esc_html_e( 'Select an option', 'aberdeen-mumbai' ); ?></option>
							<template data-wp-each="state.filteredLeadProgrammes">
								<option
									data-wp-bind--value="context.item.slug"
									data-wp-text="context.item.title"
									data-wp-bind--selected="state.isProgrammeSelected"
								></option>
							</template>
						</select>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasProgrammeError" data-wp-text="state.leadErrors.programme" hidden></p>
					</div>
				</div>

				<div class="lead-form__row">
					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-first-name">
							<?php esc_html_e( 'First name', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<input
							id="lead-first-name"
							name="firstName"
							type="text"
							class="lead-form__input"
							autocomplete="given-name"
							required
							data-wp-bind--value="state.leadForm.firstName"
							data-wp-class--is-invalid="state.hasFirstNameError"
							data-wp-on--input="actions.updateField"
						>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasFirstNameError" data-wp-text="state.leadErrors.firstName" hidden></p>
					</div>

					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-last-name">
							<?php esc_html_e( 'Last name', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<input
							id="lead-last-name"
							name="lastName"
							type="text"
							class="lead-form__input"
							autocomplete="family-name"
							required
							data-wp-bind--value="state.leadForm.lastName"
							data-wp-class--is-invalid="state.hasLastNameError"
							data-wp-on--input="actions.updateField"
						>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasLastNameError" data-wp-text="state.leadErrors.lastName" hidden></p>
					</div>
				</div>

				<div class="lead-form__row">
					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-country">
							<?php esc_html_e( 'Country', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<select
							id="lead-country"
							name="country"
							class="lead-form__input lead-form__select"
							required
							data-wp-bind--value="state.leadForm.country"
							data-wp-class--is-invalid="state.hasCountryError"
							data-wp-on--change="actions.handleCountryChange"
						>
							<option value=""><?php esc_html_e( 'Select an option', 'aberdeen-mumbai' ); ?></option>
							<?php foreach ( $lead_countries as $country ) : ?>
								<option value="<?php echo esc_attr( $country ); ?>"><?php echo esc_html( $country ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasCountryError" data-wp-text="state.leadErrors.country" hidden></p>
					</div>

					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-city">
							<?php esc_html_e( 'City', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<select
							id="lead-city"
							name="city"
							class="lead-form__input lead-form__select"
							required
							data-wp-bind--value="state.leadForm.city"
							data-wp-class--is-invalid="state.hasCityError"
							data-wp-on--change="actions.updateField"
						>
							<option value=""><?php esc_html_e( 'Select an option', 'aberdeen-mumbai' ); ?></option>
							<template data-wp-each="state.availableCities">
								<option
									data-wp-bind--value="context.item"
									data-wp-text="context.item"
									data-wp-bind--selected="state.isCitySelected"
								></option>
							</template>
						</select>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasCityError" data-wp-text="state.leadErrors.city" hidden></p>
					</div>
				</div>

				<div class="lead-form__row">
					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-phone">
							<?php esc_html_e( 'Phone number', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<input
							id="lead-phone"
							name="phone"
							type="tel"
							class="lead-form__input"
							autocomplete="tel"
							required
							placeholder="+91 98765 43210"
							data-wp-bind--value="state.leadForm.phone"
							data-wp-class--is-invalid="state.hasPhoneError"
							data-wp-on--input="actions.updateField"
						>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasPhoneError" data-wp-text="state.leadErrors.phone" hidden></p>
					</div>

					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-email">
							<?php esc_html_e( 'Email', 'aberdeen-mumbai' ); ?>
							<span class="lead-form__req" aria-hidden="true">*</span>
						</label>
						<input
							id="lead-email"
							name="email"
							type="email"
							class="lead-form__input"
							autocomplete="email"
							required
							data-wp-bind--value="state.leadForm.email"
							data-wp-class--is-invalid="state.hasEmailError"
							data-wp-on--input="actions.updateField"
						>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasEmailError" data-wp-text="state.leadErrors.email" hidden></p>
					</div>
				</div>
			</div>

			<div class="lead-modal__footer">
				<p class="lead-form__consent">
					<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'aberdeen-mumbai' ); ?>
					<a
						class="lead-form__privacy-link"
						href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'lead-form-privacy-policy', 'lead-modal', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'Privacy Policy', 'aberdeen-mumbai' ); ?>
					</a>
				</p>

				<button
					type="submit"
					class="lead-form__submit"
					data-wp-bind--disabled="state.isSubmitting"
					data-wp-text="state.submitButtonLabel"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'submit-lead-form', 'lead-modal', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php esc_html_e( 'Submit', 'aberdeen-mumbai' ); ?>
				</button>
			</div>
		</form>

		<div
			class="lead-modal__body lead-modal__body--thankyou"
			data-wp-bind--hidden="!state.isThankYouVisible"
			hidden
		>
			<div class="thank-you-alert" role="status" aria-live="polite">
				<svg class="thank-you-alert__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<circle cx="12" cy="12" r="10"/>
					<path d="m9 12 2 2 4-4"/>
				</svg>
				<div>
					<p class="thank-you-alert__title">
						<?php esc_html_e( 'Thank you for registering your interest', 'aberdeen-mumbai' ); ?>
					</p>
					<p class="thank-you-alert__text">
						<?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen-mumbai' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
