<?php
/**
 * Theme header template matching the University of Aberdeen Mumbai Figma design.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$active_type = 'all';
if ( is_tax( 'program-type' ) ) {
	$queried_term = get_queried_object();
	if ( $queried_term instanceof WP_Term ) {
		$active_type = sanitize_title( $queried_term->slug );
	}
}

$initial_programs = array();
if ( ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) && function_exists( 'aberdeen_format_program_list_item' ) ) {
	global $wp_query;
	if ( isset( $wp_query->posts ) && is_array( $wp_query->posts ) ) {
		foreach ( $wp_query->posts as $program_post ) {
			if ( $program_post instanceof WP_Post && 'program' === $program_post->post_type ) {
				$initial_programs[] = aberdeen_format_program_list_item( $program_post );
			}
		}
	}
}

$lead_levels = array();
$lead_terms  = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'DESC',
	)
);
if ( ! is_wp_error( $lead_terms ) && is_array( $lead_terms ) ) {
	foreach ( $lead_terms as $lead_term ) {
		$lead_levels[] = array(
			'slug' => sanitize_title( $lead_term->slug ),
			'name' => sanitize_text_field( $lead_term->name ),
		);
	}
}

$lead_all_programs = array();
$lead_prog_query   = new WP_Query(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
if ( $lead_prog_query->have_posts() ) {
	foreach ( $lead_prog_query->posts as $lp ) {
		if ( ! ( $lp instanceof WP_Post ) ) {
			continue;
		}
		$lp_terms     = get_the_terms( $lp->ID, 'program-type' );
		$lp_type_slug = ( ! is_wp_error( $lp_terms ) && ! empty( $lp_terms ) ) ? sanitize_title( $lp_terms[0]->slug ) : '';
		$lead_all_programs[] = array(
			'slug'      => $lp->post_name,
			'title'     => html_entity_decode( wp_strip_all_tags( get_the_title( $lp->ID ) ), ENT_QUOTES, 'UTF-8' ),
			'type_slug' => $lp_type_slug,
		);
	}
}
wp_reset_postdata();

$lead_cities_by_country = array(
	'India'                => array( 'Mumbai', 'Delhi', 'Bengaluru', 'Pune', 'Hyderabad', 'Chennai', 'Kolkata', 'Ahmedabad' ),
	'United Kingdom'       => array( 'Aberdeen', 'London', 'Edinburgh', 'Glasgow', 'Manchester', 'Birmingham' ),
	'United Arab Emirates' => array( 'Dubai', 'Abu Dhabi', 'Sharjah' ),
	'United States'        => array( 'New York', 'San Francisco', 'Boston', 'Chicago', 'Seattle' ),
	'Singapore'            => array( 'Singapore' ),
	'Other'                => array( 'Other' ),
);

if ( function_exists( 'wp_interactivity_state' ) ) {
	wp_interactivity_state(
		'aberdeen/programmes',
		array(
			'activeType'          => $active_type,
			'isLoading'           => false,
			'hasError'            => false,
			'errorMessage'        => '',
			'programs'            => $initial_programs,
			'restUrl'             => esc_url_raw( rest_url( 'programs/v1/list' ) ),
			'archiveUrls'         => array(
				'all'           => esc_url_raw( aberdeen_get_programmes_url() ),
				'undergraduate' => esc_url_raw( aberdeen_get_programmes_url( 'undergraduate' ) ),
				'postgraduate'  => esc_url_raw( aberdeen_get_programmes_url( 'postgraduate' ) ),
			),
			'currentSlide'        => 0,
			'totalSlides'         => 3,
			'isModalOpen'         => false,
			'isSubmitted'         => false,
			'leadLevels'          => $lead_levels,
			'leadAllPrograms'     => $lead_all_programs,
			'leadCitiesByCountry' => $lead_cities_by_country,
		)
	);
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper" data-wp-interactive="aberdeen/programmes">
	<a class="skip-link screen-reader-text" href="#primary">
		<?php esc_html_e( 'Skip to content', 'aberdeen-mumbai' ); ?>
	</a>

	<header class="site-header">
		<div class="site-header__main">
			<div class="container site-header__inner">
				<a
					class="site-brand"
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'University of Aberdeen Mumbai — Home', 'aberdeen-mumbai' ); ?>"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'header-logo', 'header', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<svg class="site-brand__svg" width="168" height="44" viewBox="0 0 168 44" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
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

				<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'aberdeen-mumbai' ); ?>">
					<?php
					if ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'site-nav__list',
								'depth'          => 1,
							)
						);
					} else {
						$nav_links = array(
							array(
								'label' => __( 'Study', 'aberdeen-mumbai' ),
								'url'   => aberdeen_get_programmes_url(),
								'slug'  => 'nav-study',
							),
							array(
								'label' => __( 'Admission', 'aberdeen-mumbai' ),
								'url'   => aberdeen_get_programmes_url( 'undergraduate' ),
								'slug'  => 'nav-admission',
							),
							array(
								'label' => __( 'About Us', 'aberdeen-mumbai' ),
								'url'   => home_url( '/#careers' ),
								'slug'  => 'nav-about-us',
							),
							array(
								'label' => __( 'Alumni', 'aberdeen-mumbai' ),
								'url'   => home_url( '/#our-programmes' ),
								'slug'  => 'nav-alumni',
							),
							array(
								'label' => __( 'Contact Us', 'aberdeen-mumbai' ),
								'url'   => home_url( '/#footer-contact' ),
								'slug'  => 'nav-contact-us',
							),
						);
						echo '<ul class="site-nav__list">';
						foreach ( $nav_links as $nav_item ) {
							printf(
								'<li><a class="site-nav__link" href="%1$s" %2$s>%3$s</a></li>',
								esc_url( $nav_item['url'] ),
								function_exists( 'program_track_attr' ) ? program_track_attr( 'link', $nav_item['slug'], 'header', 'componentLink' ) : '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								esc_html( $nav_item['label'] )
							);
						}
						echo '</ul>';
					}
					?>

					<button
						type="button"
						class="btn btn--gold btn--pill header-apply-btn"
						data-wp-on--click="actions.openModal"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'apply-now-header', 'header', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'Apply Now', 'aberdeen-mumbai' ); ?>
					</button>
				</nav>
			</div>
		</div>

		<div class="site-header__subbar">
			<div class="container site-header__subbar-inner">
				<a
					class="site-header__uk-link"
					href="https://www.abdn.ac.uk/"
					target="_blank"
					rel="noopener noreferrer"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'university-of-aberdeen-uk', 'header', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php esc_html_e( 'University of Aberdeen UK', 'aberdeen-mumbai' ); ?>
				</a>
			</div>
		</div>
	</header>
