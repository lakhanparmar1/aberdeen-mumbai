<?php
/**
 * Lead Form Popup ("Register your interest") + Thank You confirmation alert.
 *
 * Driven by the WordPress Interactivity API store ('aberdeen/programmes').
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div
	id="register-interest"
	class="lead-modal-backdrop"
	role="dialog"
	aria-modal="true"
	aria-labelledby="lead-modal-title"
	data-wp-bind--hidden="!state.isModalOpen"
	data-wp-on--click="actions.handleBackdropClick"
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
				<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'close-enquiry-modal', 'lead-modal', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<line x1="18" y1="6" x2="6" y2="18"/>
					<line x1="6" y1="6" x2="18" y2="18"/>
				</svg>
			</button>
		</div>

		<div class="lead-modal__body">
			<form
				class="lead-form"
				novalidate
				data-wp-bind--hidden="!state.isFormVisible"
				data-wp-on--submit="actions.submitLeadForm"
			>
				<div class="lead-form__field">
					<label class="lead-form__label" for="lead-full-name">
						<?php esc_html_e( 'Full Name', 'aberdeen-mumbai' ); ?> <span aria-hidden="true">*</span>
					</label>
					<input
						id="lead-full-name"
						name="fullName"
						type="text"
						class="lead-form__input"
						required
						placeholder="<?php esc_attr_e( 'Enter your full name', 'aberdeen-mumbai' ); ?>"
						data-wp-bind--value="state.leadForm.fullName"
						data-wp-on--input="actions.updateField"
					>
					<p class="lead-form__error" data-wp-bind--hidden="!state.hasFullNameError" data-wp-text="state.leadErrors.fullName" hidden></p>
				</div>

				<div class="lead-form__field">
					<label class="lead-form__label" for="lead-email">
						<?php esc_html_e( 'Email Address', 'aberdeen-mumbai' ); ?> <span aria-hidden="true">*</span>
					</label>
					<input
						id="lead-email"
						name="email"
						type="email"
						class="lead-form__input"
						required
						placeholder="<?php esc_attr_e( 'you@example.com', 'aberdeen-mumbai' ); ?>"
						data-wp-bind--value="state.leadForm.email"
						data-wp-on--input="actions.updateField"
					>
					<p class="lead-form__error" data-wp-bind--hidden="!state.hasEmailError" data-wp-text="state.leadErrors.email" hidden></p>
				</div>

				<div class="lead-form__row">
					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-phone">
							<?php esc_html_e( 'Phone Number', 'aberdeen-mumbai' ); ?>
						</label>
						<input
							id="lead-phone"
							name="phone"
							type="tel"
							class="lead-form__input"
							placeholder="<?php esc_attr_e( '+91 98765 43210', 'aberdeen-mumbai' ); ?>"
							data-wp-bind--value="state.leadForm.phone"
							data-wp-on--input="actions.updateField"
						>
						<p class="lead-form__error" data-wp-bind--hidden="!state.hasPhoneError" data-wp-text="state.leadErrors.phone" hidden></p>
					</div>

					<div class="lead-form__field">
						<label class="lead-form__label" for="lead-programme">
							<?php esc_html_e( 'Programme of Interest', 'aberdeen-mumbai' ); ?>
						</label>
						<select
							id="lead-programme"
							name="programme"
							class="lead-form__input"
							data-wp-bind--value="state.leadForm.programme"
							data-wp-on--change="actions.updateField"
						>
							<option value=""><?php esc_html_e( 'Select a programme', 'aberdeen-mumbai' ); ?></option>
							<option value="Undergraduate"><?php esc_html_e( 'Undergraduate Programmes', 'aberdeen-mumbai' ); ?></option>
							<option value="Postgraduate"><?php esc_html_e( 'Postgraduate Programmes', 'aberdeen-mumbai' ); ?></option>
						</select>
					</div>
				</div>

				<div class="lead-form__field">
					<label class="lead-form__label" for="lead-message">
						<?php esc_html_e( 'Message (Optional)', 'aberdeen-mumbai' ); ?>
					</label>
					<textarea
						id="lead-message"
						name="message"
						class="lead-form__input lead-form__textarea"
						rows="3"
						placeholder="<?php esc_attr_e( 'Tell us what you would like to know…', 'aberdeen-mumbai' ); ?>"
						data-wp-bind--value="state.leadForm.message"
						data-wp-on--input="actions.updateField"
					></textarea>
				</div>

				<div class="lead-form__actions">
					<button
						type="submit"
						class="btn btn--gold btn--full"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'submit-enquiry-form', 'lead-modal', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'Submit Enquiry', 'aberdeen-mumbai' ); ?>
					</button>
				</div>
			</form>

			<div
				class="thank-you-alert"
				role="status"
				aria-live="polite"
				data-wp-bind--hidden="!state.isThankYouVisible"
				hidden
			>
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
