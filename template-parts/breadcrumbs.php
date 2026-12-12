<?php
/**
 * Context-aware breadcrumbs with click tracking attributes.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aberdeen_get_breadcrumbs' ) ) {
	return;
}

$crumbs = aberdeen_get_breadcrumbs();
if ( count( $crumbs ) <= 1 ) {
	return;
}
?>
<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aberdeen-mumbai' ); ?>">
	<ol class="breadcrumbs__list">
		<?php foreach ( $crumbs as $crumb ) : ?>
			<li class="breadcrumbs__item">
				<?php if ( ! empty( $crumb['current'] ) || empty( $crumb['url'] ) ) : ?>
					<span class="breadcrumbs__current" aria-current="page">
						<?php echo esc_html( $crumb['label'] ); ?>
					</span>
				<?php else : ?>
					<a
						class="breadcrumbs__link"
						href="<?php echo esc_url( $crumb['url'] ); ?>"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', 'breadcrumb-' . sanitize_title( $crumb['label'] ), 'breadcrumbs', 'componentLink' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $crumb['label'] ); ?>
					</a>
					<span class="breadcrumbs__sep" aria-hidden="true">/</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
