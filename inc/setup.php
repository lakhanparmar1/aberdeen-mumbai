<?php
/**
 * Theme setup, asset enqueueing, document title filtering, and activation hooks.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports, navigation menus, and image sizes.
 *
 * @return void
 */
function aberdeen_theme_setup() {
	load_theme_textdomain( 'aberdeen-mumbai', ABERDEEN_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'aberdeen-mumbai' ),
			'footer'  => esc_html__( 'Footer Navigation', 'aberdeen-mumbai' ),
			'legal'   => esc_html__( 'Legal Links', 'aberdeen-mumbai' ),
		)
	);

	add_image_size( 'program-card', 600, 400, true );
	add_image_size( 'program-hero', 1440, 640, true );
}
add_action( 'after_setup_theme', 'aberdeen_theme_setup' );

/**
 * Enqueue frontend styles and scripts.
 *
 * Asset placeholders are conditionally loaded so subsequent feature branches
 * (design system, Interactivity API, tracking) plug in cleanly without errors.
 *
 * @return void
 */
function aberdeen_enqueue_frontend_assets() {
	wp_enqueue_style(
		'aberdeen-style',
		get_stylesheet_uri(),
		array(),
		ABERDEEN_THEME_VERSION
	);

	$main_css = ABERDEEN_THEME_DIR . '/assets/css/main.css';
	if ( file_exists( $main_css ) ) {
		wp_enqueue_style(
			'aberdeen-main',
			ABERDEEN_THEME_URI . '/assets/css/main.css',
			array( 'aberdeen-style' ),
			(string) filemtime( $main_css )
		);
	}

	// Event-delegated click tracking (vanilla JS, zero jQuery).
	$tracking_js = ABERDEEN_THEME_DIR . '/build/tracking/tracking.js';
	if ( file_exists( $tracking_js ) ) {
		$tracking_asset_file = ABERDEEN_THEME_DIR . '/build/tracking/tracking.asset.php';
		$tracking_asset      = file_exists( $tracking_asset_file )
			? require $tracking_asset_file
			: array(
				'dependencies' => array(),
				'version'      => (string) filemtime( $tracking_js ),
			);

		wp_enqueue_script(
			'aberdeen-tracking',
			ABERDEEN_THEME_URI . '/build/tracking/tracking.js',
			$tracking_asset['dependencies'],
			$tracking_asset['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			'aberdeen-tracking',
			'aberdeenTracking',
			array(
				'trackUrl' => esc_url_raw( rest_url( 'programs/v1/track' ) ),
			)
		);
	}

	// WordPress Interactivity API module (filter bar, hero slideshow, lead modal).
	$frontend_js = ABERDEEN_THEME_DIR . '/build/frontend/index.js';
	if ( file_exists( $frontend_js ) && function_exists( 'wp_enqueue_script_module' ) ) {
		$frontend_asset_file = ABERDEEN_THEME_DIR . '/build/frontend/index.asset.php';
		$frontend_asset      = file_exists( $frontend_asset_file )
			? require $frontend_asset_file
			: array(
				'dependencies' => array(
					array(
						'id'     => '@wordpress/interactivity',
						'import' => 'static',
					),
				),
				'version'      => (string) filemtime( $frontend_js ),
			);

		wp_enqueue_script_module(
			'aberdeen-programmes',
			ABERDEEN_THEME_URI . '/build/frontend/index.js',
			$frontend_asset['dependencies'],
			$frontend_asset['version']
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aberdeen_enqueue_frontend_assets' );

/**
 * Customize document title parts for Programs archive, term archives, and singles.
 *
 * @param array<string, string> $title_parts Document title parts.
 * @return array<string, string>
 */
function aberdeen_document_title_parts( $title_parts ) {
	if ( is_post_type_archive( 'program' ) ) {
		$title_parts['title'] = __( 'Programmes', 'aberdeen-mumbai' );
	} elseif ( is_tax( 'program-type' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			/* translators: %s: Program type name (e.g. Undergraduate). */
			$title_parts['title'] = sprintf( __( '%s Programmes', 'aberdeen-mumbai' ), $term->name );
		}
	} elseif ( is_singular( 'program' ) ) {
		$terms = get_the_terms( get_queried_object_id(), 'program-type' );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$title_parts['title'] = sprintf(
				'%s | %s',
				get_the_title( get_queried_object_id() ),
				$terms[0]->name
			);
		}
	}

	return $title_parts;
}
add_filter( 'document_title_parts', 'aberdeen_document_title_parts' );

/**
 * Flush rewrite rules when the theme is activated.
 *
 * Ensures CPT, taxonomy, default terms, and custom rewrite rules are registered
 * before flushing so /programmes routes work immediately without 404s.
 *
 * @return void
 */
function aberdeen_theme_activate() {
	if ( function_exists( 'aberdeen_register_program_cpt' ) ) {
		aberdeen_register_program_cpt();
	}

	if ( function_exists( 'aberdeen_register_program_type_taxonomy' ) ) {
		aberdeen_register_program_type_taxonomy();
	}

	if ( function_exists( 'aberdeen_ensure_default_program_types' ) ) {
		aberdeen_ensure_default_program_types();
	}

	if ( function_exists( 'aberdeen_register_program_rewrite_rules' ) ) {
		aberdeen_register_program_rewrite_rules();
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'aberdeen_theme_activate' );

/**
 * Shortcode-free helper to render the reusable Program Card component on any page.
 *
 * @param int|WP_Post $post Post ID or WP_Post object.
 * @return void
 */
function aberdeen_render_program_card( $post ) {
	$post_id = $post instanceof WP_Post ? $post->ID : absint( $post );
	if ( ! $post_id ) {
		return;
	}

	get_template_part(
		'template-parts/program-card',
		null,
		array(
			'post_id' => $post_id,
		)
	);
}
