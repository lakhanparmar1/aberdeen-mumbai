<?php
/**
 * Program Type taxonomy archive template (/programmes/undergraduate & /programmes/postgraduate).
 *
 * Matches the Figma P2 design with banner, intro text, breadcrumbs, filter bar,
 * SSR program cards, and Interactivity API dynamic filtering.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$current_term = get_queried_object();
$current_slug = ( $current_term instanceof WP_Term ) ? sanitize_title( $current_term->slug ) : '';
$banner_title = ( $current_term instanceof WP_Term )
	/* translators: %s: Program type name. */
	? sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $current_term->name )
	: __( 'Programmes', 'aberdeen-mumbai' );

$filter_items = array(
	array(
		'slug'  => 'all',
		'label' => __( 'All', 'aberdeen-mumbai' ),
		'url'   => aberdeen_get_programmes_url(),
	),
	array(
		'slug'  => 'undergraduate',
		'label' => __( 'Undergraduate', 'aberdeen-mumbai' ),
		'url'   => aberdeen_get_programmes_url( 'undergraduate' ),
	),
	array(
		'slug'  => 'postgraduate',
		'label' => __( 'Postgraduate', 'aberdeen-mumbai' ),
		'url'   => aberdeen_get_programmes_url( 'postgraduate' ),
	),
);
?>
<main id="primary" class="site-main programmes-page">
	<section class="page-banner">
		<div class="container">
			<h1 class="page-banner__title" data-wp-text="state.activeTypeLabel">
				<?php echo esc_html( $banner_title ); ?>
			</h1>
			<span class="page-banner__divider" aria-hidden="true"></span>
		</div>
	</section>

	<div class="container programmes-page__content">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<p class="programmes-page__intro">
			<?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'aberdeen-mumbai' ); ?>
		</p>

		<nav class="program-filter-bar" aria-label="<?php esc_attr_e( 'Filter programmes by type', 'aberdeen-mumbai' ); ?>">
			<?php foreach ( $filter_items as $filter ) : ?>
				<?php
				$is_active     = ( $current_slug === $filter['slug'] );
				$active_getter = 'state.isAllActive';
				if ( 'undergraduate' === $filter['slug'] ) {
					$active_getter = 'state.isUndergraduateActive';
				} elseif ( 'postgraduate' === $filter['slug'] ) {
					$active_getter = 'state.isPostgraduateActive';
				}
				?>
				<a
					class="program-filter-bar__item<?php echo $is_active ? ' is-active' : ''; ?>"
					href="<?php echo esc_url( $filter['url'] ); ?>"
					data-wp-context='<?php echo esc_attr( wp_json_encode( array( 'type' => $filter['slug'] ) ) ); ?>'
					data-wp-on--click="actions.filterByType"
					data-wp-class--is-active="<?php echo esc_attr( $active_getter ); ?>"
					data-wp-bind--aria-current="<?php echo esc_attr( $active_getter ); ?>"
					<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'filter-' . $filter['slug'], 'programme-filter', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php echo esc_html( $filter['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="program-state program-state--loading" role="status" aria-live="polite" data-wp-bind--hidden="!state.isLoading" hidden>
			<span class="program-spinner" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Loading programmes…', 'aberdeen-mumbai' ); ?></span>
		</div>

		<div class="program-state program-state--error" role="alert" data-wp-bind--hidden="!state.hasError" hidden>
			<p data-wp-text="state.errorMessage"></p>
		</div>

		<div class="program-state program-state--empty" data-wp-bind--hidden="!state.isEmpty" hidden>
			<p><?php esc_html_e( 'No programmes found for this category yet.', 'aberdeen-mumbai' ); ?></p>
		</div>

		<!-- Initial SSR grid for the requested term archive. -->
		<div class="programs-grid" data-wp-bind--hidden="!state.showSsrGrid">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					aberdeen_render_program_card( get_the_ID() );
				endwhile;
				?>
			<?php else : ?>
				<div class="program-state program-state--empty">
					<p><?php esc_html_e( 'No programmes found for this category yet.', 'aberdeen-mumbai' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<!-- Dynamic Interactivity API grid shown after switching filter tabs. -->
		<div class="programs-grid" data-wp-bind--hidden="!state.showDynamicTaxGrid" hidden>
			<template data-wp-each="state.programs">
				<article class="program-card">
					<a
						class="program-card__link"
						data-wp-bind--href="context.item.url"
						data-wp-bind--data-track="context.item.track_json"
					>
						<div class="program-card__media">
							<img
								class="program-card__img"
								data-wp-bind--src="context.item.image_url"
								data-wp-bind--alt="context.item.image_alt"
								loading="lazy"
							>
						</div>
						<div class="program-card__body">
							<h3 class="program-card__title" data-wp-text="context.item.title"></h3>
							<div class="program-card__meta">
								<span class="program-card__meta-item" data-wp-bind--hidden="!state.hasAcademicYear" data-wp-text="context.item.academic_year"></span>
								<span class="program-card__meta-item" data-wp-bind--hidden="!state.hasDuration" data-wp-text="context.item.duration"></span>
							</div>
						</div>
					</a>
				</article>
			</template>
		</div>

		<?php the_posts_pagination(); ?>
	</div>
</main>

<?php
get_footer();
