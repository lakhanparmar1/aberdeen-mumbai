<?php
/**
 * Home page template matching the University of Aberdeen Mumbai Figma design.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$slides = array(
	array(
		'image'    => ABERDEEN_THEME_URI . '/assets/images/hero-mumbai.jpg',
		'alt'      => __( 'Modern Mumbai skyline representing the University of Aberdeen India campus', 'aberdeen-mumbai' ),
		'title'    => __( 'Join the University of Aberdeen in India', 'aberdeen-mumbai' ),
		'subtitle' => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'aberdeen-mumbai' ),
		'url'      => aberdeen_get_programmes_url(),
		'label'    => 'hero-slide-1',
	),
	array(
		'image'    => ABERDEEN_THEME_URI . '/assets/images/careers-campus.jpg',
		'alt'      => __( 'Students collaborating outdoors near historic sandstone university architecture', 'aberdeen-mumbai' ),
		'title'    => __( 'Scottish Heritage Meets Indian Innovation', 'aberdeen-mumbai' ),
		'subtitle' => __( 'Experience over 500 years of academic excellence paired with industry-focused learning in the heart of Mumbai', 'aberdeen-mumbai' ),
		'url'      => aberdeen_get_programmes_url( 'undergraduate' ),
		'label'    => 'hero-slide-2',
	),
	array(
		'image'    => ABERDEEN_THEME_URI . '/assets/images/program-tech.jpg',
		'alt'      => __( 'Modern technology and AI programme research environment', 'aberdeen-mumbai' ),
		'title'    => __( 'Shape the Future With Postgraduate Study', 'aberdeen-mumbai' ),
		'subtitle' => __( 'Advance your career through specialised master programmes designed for global impact', 'aberdeen-mumbai' ),
		'url'      => aberdeen_get_programmes_url( 'postgraduate' ),
		'label'    => 'hero-slide-3',
	),
);
?>
<main id="primary" class="site-main">
	<section class="hero-slider" aria-label="<?php esc_attr_e( 'Featured Highlights', 'aberdeen-mumbai' ); ?>">
		<div class="hero-slider__viewport">
			<div class="hero-slider__track" data-wp-style--transform="state.slideTransform">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<div class="hero-slide" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $index + 1, count( $slides ) ) ); ?>">
						<div class="hero-slide__media">
							<img
								class="hero-slide__img"
								src="<?php echo esc_url( $slide['image'] ); ?>"
								alt="<?php echo esc_attr( $slide['alt'] ); ?>"
								loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"
							>
							<div class="hero-slide__gradient" aria-hidden="true"></div>
						</div>
						<div class="hero-slide__content">
							<div class="container">
								<h1 class="hero-slide__title"><?php echo esc_html( $slide['title'] ); ?></h1>
								<p class="hero-slide__subtitle">
									<?php echo esc_html( $slide['subtitle'] ); ?>
									<a
										class="hero-slide__cta-arrow"
										href="<?php echo esc_url( $slide['url'] ); ?>"
										aria-label="<?php esc_attr_e( 'Explore programmes', 'aberdeen-mumbai' ); ?>"
										<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', $slide['label'], 'hero-slideshow', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
										<span aria-hidden="true">&rarr;</span>
									</a>
								</p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<button
				type="button"
				class="hero-slider__arrow hero-slider__arrow--prev"
				aria-label="<?php esc_attr_e( 'Previous slide', 'aberdeen-mumbai' ); ?>"
				data-wp-on--click="actions.prevSlide"
				<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'hero-prev-slide', 'hero-slideshow', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<polyline points="15 18 9 12 15 6"/>
				</svg>
			</button>

			<button
				type="button"
				class="hero-slider__arrow hero-slider__arrow--next"
				aria-label="<?php esc_attr_e( 'Next slide', 'aberdeen-mumbai' ); ?>"
				data-wp-on--click="actions.nextSlide"
				<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'hero-next-slide', 'hero-slideshow', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<polyline points="9 18 15 12 9 6"/>
				</svg>
			</button>
		</div>

		<div class="hero-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide indicators', 'aberdeen-mumbai' ); ?>">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<button
					type="button"
					class="hero-slider__dot"
					role="tab"
					aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'aberdeen-mumbai' ), $index + 1 ) ); ?>"
					data-wp-context='<?php echo esc_attr( wp_json_encode( array( 'slideIndex' => $index ) ) ); ?>'
					data-wp-on--click="actions.goToSlide"
					data-wp-class--is-active="state.isSlideActive"
					data-wp-bind--aria-selected="state.isSlideActive"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'hero-dot-' . ( $index + 1 ), 'hero-slideshow', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				></button>
			<?php endforeach; ?>
		</div>
	</section>

	<section id="careers" class="careers-section">
		<div class="container">
			<h2 class="section-heading section-heading--dark">
				<?php esc_html_e( 'Careers and Employability', 'aberdeen-mumbai' ); ?>
			</h2>

			<div class="careers-grid">
				<div class="careers-grid__media">
					<img
						class="careers-grid__img"
						src="<?php echo esc_url( ABERDEEN_THEME_URI . '/assets/images/careers-campus.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Students discussing career opportunities on campus', 'aberdeen-mumbai' ); ?>"
						loading="lazy"
					>
				</div>

				<div class="careers-grid__content">
					<p>
						<?php esc_html_e( 'Graduates of the University of Aberdeen Mumbai combine world-class Scottish academic foundations with strong industry readiness across technology, business, engineering, and global leadership.', 'aberdeen-mumbai' ); ?>
					</p>
					<p>
						<?php esc_html_e( 'Dedicated employability advisors, live project modules, and employer partnerships prepare you for meaningful international careers from day one.', 'aberdeen-mumbai' ); ?>
					</p>
					<a
						class="btn btn--gold btn--pill"
						href="<?php echo esc_url( aberdeen_get_programmes_url() ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'careers-see-more', 'careers-employability', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<section id="our-programmes" class="home-programmes-section">
		<div class="container">
			<h2 class="section-heading section-heading--gold section-heading--centered">
				<?php esc_html_e( 'Our Programmes', 'aberdeen-mumbai' ); ?>
			</h2>

			<div class="type-cards-grid">
				<article class="type-card">
					<div class="type-card__media">
						<img
							class="type-card__img"
							src="<?php echo esc_url( ABERDEEN_THEME_URI . '/assets/images/program-tech.jpg' ); ?>"
							alt="<?php esc_attr_e( 'Undergraduate Programmes at University of Aberdeen Mumbai', 'aberdeen-mumbai' ); ?>"
							loading="lazy"
						>
					</div>
					<div class="type-card__body">
						<h3 class="type-card__title"><?php esc_html_e( 'Undergraduate Programmes', 'aberdeen-mumbai' ); ?></h3>
						<span class="type-card__divider" aria-hidden="true"></span>
						<p class="type-card__text">
							<?php esc_html_e( 'Build strong foundational knowledge, practical skills, and global perspective across our undergraduate degrees.', 'aberdeen-mumbai' ); ?>
						</p>
						<a
							class="type-card__link"
							href="<?php echo esc_url( aberdeen_get_programmes_url( 'undergraduate' ) ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'home-undergraduate-programmes', 'our-programmes', 'componentCard' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<span><?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</article>

				<article class="type-card">
					<div class="type-card__media">
						<img
							class="type-card__img"
							src="<?php echo esc_url( ABERDEEN_THEME_URI . '/assets/images/careers-campus.jpg' ); ?>"
							alt="<?php esc_attr_e( 'Postgraduate Programmes at University of Aberdeen Mumbai', 'aberdeen-mumbai' ); ?>"
							loading="lazy"
						>
					</div>
					<div class="type-card__body">
						<h3 class="type-card__title"><?php esc_html_e( 'Postgraduate Programmes', 'aberdeen-mumbai' ); ?></h3>
						<span class="type-card__divider" aria-hidden="true"></span>
						<p class="type-card__text">
							<?php esc_html_e( 'Deepen your expertise and accelerate career progression with research-informed master programmes.', 'aberdeen-mumbai' ); ?>
						</p>
						<a
							class="type-card__link"
							href="<?php echo esc_url( aberdeen_get_programmes_url( 'postgraduate' ) ); ?>"
							<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'home-postgraduate-programmes', 'our-programmes', 'componentCard' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<span><?php esc_html_e( 'See More', 'aberdeen-mumbai' ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</article>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
