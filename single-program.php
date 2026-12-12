<?php
/**
 * Single Program detail template (/programmes/{program-slug}).
 *
 * Displays featured image, title, linked program type badge, academic year,
 * duration, main content, dynamic repeater content_sections, Back to programmes
 * link, Apply now link, and Enquire now button (opens Lead Form modal).
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id      = get_the_ID();
	$meta         = function_exists( 'aberdeen_get_program_meta' )
		? aberdeen_get_program_meta( $post_id )
		: array(
			'academic_year'    => '',
			'duration'         => '',
			'content_sections' => array(),
		);
	$terms        = get_the_terms( $post_id, 'program-type' );
	$primary_term = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : null;
	$image_id     = get_post_thumbnail_id( $post_id );
	$image_alt    = $image_id ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
	if ( '' === $image_alt ) {
		$image_alt = get_the_title( $post_id );
	}
	?>
	<main id="primary" class="site-main program-detail-page">
		<section class="page-banner page-banner--detail">
			<div class="container">
				<?php if ( $primary_term instanceof WP_Term ) : ?>
					<a
						class="program-badge"
						href="<?php echo esc_url( aberdeen_get_programmes_url( $primary_term->slug ) ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'program-type-' . $primary_term->slug, 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $primary_term->name ); ?>
					</a>
				<?php endif; ?>

				<h1 class="page-banner__title"><?php echo esc_html( get_the_title() ); ?></h1>
				<span class="page-banner__divider" aria-hidden="true"></span>
			</div>
		</section>

		<div class="container program-detail__container">
			<div class="program-detail__topbar">
				<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

				<a
					class="back-link"
					href="<?php echo esc_url( aberdeen_get_programmes_url() ); ?>"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					&larr; <?php esc_html_e( 'Back to programmes', 'aberdeen-mumbai' ); ?>
				</a>
			</div>

			<article id="post-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'program-detail' ); ?>>
				<div class="program-detail__hero">
					<div class="program-detail__media">
						<?php if ( $image_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$image_id,
								'large',
								false,
								array(
									'class' => 'program-detail__img',
									'alt'   => $image_alt,
								)
							);
							?>
						<?php else : ?>
							<img
								class="program-detail__img"
								src="<?php echo esc_url( ABERDEEN_THEME_URI . '/assets/images/program-tech.jpg' ); ?>"
								alt="<?php echo esc_attr( get_the_title() ); ?>"
							>
						<?php endif; ?>
					</div>

					<aside class="program-detail__summary">
						<h2 class="program-detail__summary-title">
							<?php esc_html_e( 'Programme Overview', 'aberdeen-mumbai' ); ?>
						</h2>

						<dl class="program-facts">
							<?php if ( $primary_term instanceof WP_Term ) : ?>
								<div class="program-facts__row">
									<dt><?php esc_html_e( 'Programme Type', 'aberdeen-mumbai' ); ?></dt>
									<dd>
										<a
											href="<?php echo esc_url( aberdeen_get_programmes_url( $primary_term->slug ) ); ?>"
											<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'fact-type-' . $primary_term->slug, 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										>
											<?php echo esc_html( $primary_term->name ); ?>
										</a>
									</dd>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $meta['academic_year'] ) : ?>
								<div class="program-facts__row">
									<dt><?php esc_html_e( 'Academic Year', 'aberdeen-mumbai' ); ?></dt>
									<dd><?php echo esc_html( $meta['academic_year'] ); ?></dd>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $meta['duration'] ) : ?>
								<div class="program-facts__row">
									<dt><?php esc_html_e( 'Duration', 'aberdeen-mumbai' ); ?></dt>
									<dd><?php echo esc_html( $meta['duration'] ); ?></dd>
								</div>
							<?php endif; ?>
						</dl>

						<div class="program-detail__ctas">
							<?php
							$cta_context = wp_json_encode(
								array(
									'levelSlug'     => $primary_term ? sanitize_title( $primary_term->slug ) : '',
									'programmeSlug' => sanitize_title( get_post_field( 'post_name', $post_id ) ),
								)
							);
							?>
							<a
								class="btn btn--gold btn--full"
								href="#register-interest"
								data-wp-context='<?php echo esc_attr( $cta_context ); ?>'
								data-wp-on--click="actions.openModal"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Apply now', 'aberdeen-mumbai' ); ?>
							</a>

							<button
								type="button"
								class="btn btn--outline-light btn--full"
								data-wp-context='<?php echo esc_attr( $cta_context ); ?>'
								data-wp-on--click="actions.openModal"
								<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<?php esc_html_e( 'Enquire now', 'aberdeen-mumbai' ); ?>
							</button>
						</div>
					</aside>
				</div>

				<div class="program-detail__content">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $meta['content_sections'] ) ) : ?>
					<section class="program-sections" aria-label="<?php esc_attr_e( 'Programme Details', 'aberdeen-mumbai' ); ?>">
						<?php foreach ( $meta['content_sections'] as $section_index => $section ) : ?>
							<div class="program-section-card<?php echo empty( $section['image_url'] ) ? ' program-section-card--text-only' : ''; ?>">
								<div class="program-section-card__body">
									<?php if ( '' !== $section['title'] ) : ?>
										<h2 class="program-section-card__title">
											<?php echo esc_html( $section['title'] ); ?>
										</h2>
									<?php endif; ?>
									<?php if ( '' !== $section['description'] ) : ?>
										<p class="program-section-card__text">
											<?php echo nl2br( esc_html( $section['description'] ) ); ?>
										</p>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $section['image_url'] ) ) : ?>
									<div class="program-section-card__media">
										<img
											src="<?php echo esc_url( $section['image_url'] ); ?>"
											alt="<?php echo esc_attr( $section['title'] ? $section['title'] : sprintf( __( 'Section %d visual', 'aberdeen-mumbai' ), $section_index + 1 ) ); ?>"
											loading="lazy"
										>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>
			</article>
		</div>
	</main>
	<?php
endwhile;

get_footer();
