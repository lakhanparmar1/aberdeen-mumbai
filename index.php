<?php
/**
 * Minimal fallback template.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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

<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php if ( is_singular() ) : ?>
						<h1 class="entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
					<?php else : ?>
						<h2 class="entry-title">
							<a href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</h2>
					<?php endif; ?>
				</header>

				<div class="entry-content">
					<?php
					if ( is_singular() ) {
						the_content();
					} else {
						the_excerpt();
					}
					?>
				</div>
			</article>
		<?php endwhile; ?>

		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<section class="no-results not-found">
			<h1><?php esc_html_e( 'Nothing Found', 'aberdeen-mumbai' ); ?></h1>
			<p><?php esc_html_e( 'It seems we cannot find what you are looking for.', 'aberdeen-mumbai' ); ?></p>
		</section>
	<?php endif; ?>
</main>

<?php wp_footer(); ?>
</body>
</html>
