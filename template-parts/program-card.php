<?php
/**
 * Reusable Program Card component.
 *
 * Strictly displays ONLY:
 * - Image (with alt text)
 * - Program name (title)
 * - Academic year (meta)
 * - Duration (meta)
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
if ( ! $post_id ) {
	return;
}

$title     = get_the_title( $post_id );
$permalink = get_permalink( $post_id );
$slug      = get_post_field( 'post_name', $post_id );
$meta      = function_exists( 'aberdeen_get_program_meta' )
	? aberdeen_get_program_meta( $post_id )
	: array(
		'academic_year' => (string) get_post_meta( $post_id, 'academic_year', true ),
		'duration'      => (string) get_post_meta( $post_id, 'duration', true ),
	);

$image_id  = get_post_thumbnail_id( $post_id );
$image_alt = $image_id ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
if ( '' === $image_alt ) {
	$image_alt = $title;
}
?>
<article class="program-card">
	<a
		class="program-card__link"
		href="<?php echo esc_url( $permalink ); ?>"
		<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'link', $slug, 'programme-listing', 'componentCard' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	>
		<div class="program-card__media">
			<?php if ( $image_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'program-card',
					false,
					array(
						'class'   => 'program-card__img',
						'alt'     => $image_alt,
						'loading' => 'lazy',
					)
				);
				?>
			<?php else : ?>
				<img
					class="program-card__img"
					src="<?php echo esc_url( ABERDEEN_THEME_URI . '/assets/images/program-tech.jpg' ); ?>"
					alt="<?php echo esc_attr( $title ); ?>"
					loading="lazy"
				>
			<?php endif; ?>
		</div>

		<div class="program-card__body">
			<h3 class="program-card__title"><?php echo esc_html( $title ); ?></h3>
			<div class="program-card__meta">
				<?php if ( '' !== $meta['academic_year'] ) : ?>
					<span class="program-card__meta-item"><?php echo esc_html( $meta['academic_year'] ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $meta['duration'] ) : ?>
					<span class="program-card__meta-item"><?php echo esc_html( $meta['duration'] ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</a>
</article>
