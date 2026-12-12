<?php
/**
 * Theme footer template matching the University of Aberdeen Mumbai Figma design.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer id="footer-contact" class="site-footer">
		<div class="container site-footer__top">
			<div class="site-footer__brand">
				<a
					class="site-brand site-brand--footer"
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'University of Aberdeen Mumbai — Home', 'aberdeen-mumbai' ); ?>"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'footer-logo', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<svg class="site-brand__svg" width="154" height="40" viewBox="0 0 168 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M4 6H26V20C26 27.5 15 32 15 32C15 32 4 27.5 4 20V6Z" stroke="#FFFFFF" stroke-width="1.5"/>
						<path d="M4 17H26M15 6V32" stroke="#FFFFFF" stroke-width="1.2"/>
						<rect x="7" y="9" width="5" height="5" fill="#FFFFFF"/>
						<circle cx="20.5" cy="11.5" r="2.2" fill="#FFFFFF"/>
						<circle cx="9.5" cy="22" r="2" fill="#FFFFFF"/>
						<rect x="18" y="20" width="5" height="5" fill="#FFFFFF"/>
						<text x="34" y="13" fill="#FFFFFF" font-family="Georgia, serif" font-size="8.5" font-weight="700" letter-spacing="0.6">UNIVERSITY OF</text>
						<text x="34" y="26" fill="#FFFFFF" font-family="Georgia, serif" font-size="14" font-weight="700" letter-spacing="0.4">ABERDEEN</text>
						<text x="108" y="38" fill="#FFFFFF" font-family="system-ui, sans-serif" font-size="8" font-weight="600" letter-spacing="1.4">MUMBAI</text>
					</svg>
				</a>

				<address class="site-footer__address">
					<?php esc_html_e( 'The University of Aberdeen', 'aberdeen-mumbai' ); ?><br>
					<?php esc_html_e( 'India Location,', 'aberdeen-mumbai' ); ?><br>
					<?php esc_html_e( 'Mumbai', 'aberdeen-mumbai' ); ?>
				</address>

				<p class="site-footer__phone">
					<?php esc_html_e( 'Tel:', 'aberdeen-mumbai' ); ?>
					<a
						href="tel:+911212121212"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'footer-phone', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>+91-1212121212</a>
				</p>

				<ul class="site-footer__links">
					<li>
						<a
							href="#register-interest"
							data-wp-on--click="actions.openModal"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'footer-contact-us', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Contact Us', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li>
						<a
							href="<?php echo esc_url( aberdeen_get_programmes_url() ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'footer-student-policies', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Student Policies', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
				</ul>
			</div>

			<div class="site-footer__social">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Connect With Us', 'aberdeen-mumbai' ); ?></h2>
				<div class="social-icons">
					<a
						class="social-icons__link"
						href="https://x.com/"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php esc_attr_e( 'Follow us on X', 'aberdeen-mumbai' ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'social-x', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M18.244 2H21.5l-7.11 8.126L22.75 22h-6.54l-5.12-6.695L5.23 22H1.97l7.61-8.7L1.5 2h6.7l4.63 6.12L18.244 2zm-1.14 18h1.8L7.23 3.89H5.3L17.104 20z"/>
						</svg>
					</a>
					<a
						class="social-icons__link"
						href="https://instagram.com/"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php esc_attr_e( 'Follow us on Instagram', 'aberdeen-mumbai' ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'social-instagram', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<rect x="3" y="3" width="18" height="18" rx="5"/>
							<circle cx="12" cy="12" r="4"/>
							<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
						</svg>
					</a>
					<a
						class="social-icons__link"
						href="https://linkedin.com/"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php esc_attr_e( 'Connect on LinkedIn', 'aberdeen-mumbai' ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'social-linkedin', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
							<path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM8.34 18H5.67V9.5h2.67V18zM7 8.33A1.55 1.55 0 1 1 7 5.23a1.55 1.55 0 0 1 0 3.1zM18.33 18h-2.66v-4.3c0-1.03-.02-2.35-1.43-2.35-1.43 0-1.65 1.12-1.65 2.27V18H9.93V9.5h2.55v1.16h.04a2.8 2.8 0 0 1 2.52-1.39c2.7 0 3.2 1.78 3.2 4.09V18z"/>
						</svg>
					</a>
				</div>
			</div>
		</div>

		<div class="site-footer__bottom">
			<div class="container site-footer__bottom-inner">
				<ul class="legal-links">
					<li>
						<a
							href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'legal-privacy', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Privacy', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li>
						<a
							href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'legal-accessibility', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Accessibility', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
					<li>
						<a
							href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'legal-cookies', 'footer', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php esc_html_e( 'Cookies', 'aberdeen-mumbai' ); ?>
						</a>
					</li>
				</ul>
				<p class="site-footer__copyright">
					<?php
					printf(
						/* translators: %s: Current year. */
						esc_html__( '© %s University of Aberdeen', 'aberdeen-mumbai' ),
						esc_html( gmdate( 'Y' ) )
					);
					?>
				</p>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/lead-modal' ); ?>
</div><!-- .site-wrapper -->

<?php wp_footer(); ?>
</body>
</html>
