<?php
/**
 * Programs archive template (/programmes).
 *
 * Displays:
 * - Page banner & context-aware breadcrumbs
 * - Interactivity API filter bar (All / Undergraduate / Postgraduate) with working <a> fallback links
 * - Initial SSR grouped view (Undergraduate Programmes / Postgraduate Programmes)
 * - Dynamic REST-backed grid using <template data-wp-each="state.programs"> with loading & empty states
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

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

$program_types = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'DESC',
	)
);
?>
<main id="primary" class="site-main programmes-page">
	<section class="page-banner">
		<div class="container">
			<h1 class="page-banner__title" data-wp-text="state.activeTypeLabel">
				<?php esc_html_e( 'All Programmes', 'aberdeen-mumbai' ); ?>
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
				$is_all = ( 'all' === $filter['slug'] );
				$active_getter = 'state.isAllActive';
				if ( 'undergraduate' === $filter['slug'] ) {
					$active_getter = 'state.isUndergraduateActive';
				} elseif ( 'postgraduate' === $filter['slug'] ) {
					$active_getter = 'state.isPostgraduateActive';
				}
				?>
				<a
					class="program-filter-bar__item<?php echo $is_all ? ' is-active' : ''; ?>"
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

		<!-- Initial SSR grouped view (shown when All is active and not loading/error). -->
		<div class="program-groups" data-wp-bind--hidden="!state.showGroupedView">
			<?php
			$has_any_program = false;
			if ( ! is_wp_error( $program_types ) && ! empty( $program_types ) ) :
				foreach ( $program_types as $term ) :
					$group_query = new WP_Query(
						array(
							'post_type'      => 'program',
							'post_status'    => 'publish',
							'posts_per_page' => -1,
							'orderby'        => 'title',
							'order'          => 'ASC',
							'no_found_rows'  => true,
							'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Grouped archive rendering.
								array(
									'taxonomy' => 'program-type',
									'field'    => 'term_id',
									'terms'    => $term->term_id,
								),
							),
						)
					);

					if ( $group_query->have_posts() ) :
						$has_any_program = true;
						?>
						<section class="program-group">
							<div class="program-group__header">
								<h2 class="program-group__title">
									<?php
									/* translators: %s: Program type name. */
									echo esc_html( sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $term->name ) );
									?>
								</h2>
								<a
									class="program-group__more"
									href="<?php echo esc_url( aberdeen_get_programmes_url( $term->slug ) ); ?>"
									<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'view-all-' . $term->slug, 'programme-listing', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								>
									<?php esc_html_e( 'View all', 'aberdeen-mumbai' ); ?> &rarr;
								</a>
							</div>

							<div class="programs-grid">
								<?php
								while ( $group_query->have_posts() ) :
									$group_query->the_post();
									aberdeen_render_program_card( get_the_ID() );
								endwhile;
								?>
							</div>
						</section>
						<?php
					endif;
					wp_reset_postdata();
				endforeach;
			endif;

			if ( ! $has_any_program ) :
				?>
				<div class="program-state program-state--empty">
					<p><?php esc_html_e( 'No programmes have been published yet.', 'aberdeen-mumbai' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<!-- Dynamic Interactivity API filtered grid (shown for Undergraduate / Postgraduate). -->
		<div class="programs-grid" data-wp-bind--hidden="!state.showDynamicGrid" hidden>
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
	</div>
</main>

<?php
get_footer();
