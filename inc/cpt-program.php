<?php
/**
 * Programs Custom Post Type, Program Type taxonomy, rewrite rules, and URL helpers.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'program' custom post type.
 *
 * @return void
 */
function aberdeen_register_program_cpt() {
	$labels = array(
		'name'                  => _x( 'Programs', 'Post type general name', 'aberdeen-mumbai' ),
		'singular_name'         => _x( 'Program', 'Post type singular name', 'aberdeen-mumbai' ),
		'menu_name'             => _x( 'Programs', 'Admin Menu text', 'aberdeen-mumbai' ),
		'name_admin_bar'        => _x( 'Program', 'Add New on Toolbar', 'aberdeen-mumbai' ),
		'add_new'               => __( 'Add New', 'aberdeen-mumbai' ),
		'add_new_item'          => __( 'Add New Program', 'aberdeen-mumbai' ),
		'new_item'              => __( 'New Program', 'aberdeen-mumbai' ),
		'edit_item'             => __( 'Edit Program', 'aberdeen-mumbai' ),
		'view_item'             => __( 'View Program', 'aberdeen-mumbai' ),
		'all_items'             => __( 'All Programs', 'aberdeen-mumbai' ),
		'search_items'          => __( 'Search Programs', 'aberdeen-mumbai' ),
		'parent_item_colon'     => __( 'Parent Programs:', 'aberdeen-mumbai' ),
		'not_found'             => __( 'No programs found.', 'aberdeen-mumbai' ),
		'not_found_in_trash'    => __( 'No programs found in Trash.', 'aberdeen-mumbai' ),
		'featured_image'        => _x( 'Program Image', 'Overrides the "Featured Image" phrase', 'aberdeen-mumbai' ),
		'set_featured_image'    => _x( 'Set program image', 'Overrides the "Set featured image" phrase', 'aberdeen-mumbai' ),
		'remove_featured_image' => _x( 'Remove program image', 'Overrides the "Remove featured image" phrase', 'aberdeen-mumbai' ),
		'use_featured_image'    => _x( 'Use as program image', 'Overrides the "Use as featured image" phrase', 'aberdeen-mumbai' ),
		'archives'              => __( 'Program Archives', 'aberdeen-mumbai' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array(
			'slug'       => 'programmes',
			'with_front' => false,
		),
		'capability_type'    => 'post',
		'has_archive'        => 'programmes',
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-welcome-learn-more',
		'supports'           => array(
			'title',
			'editor',
			'thumbnail',
			'excerpt',
			'custom-fields',
		),
		'show_in_rest'       => true,
		'rest_base'          => 'programs',
	);

	register_post_type( 'program', $args );
}
add_action( 'init', 'aberdeen_register_program_cpt', 10 );

/**
 * Register the hierarchical 'program-type' taxonomy.
 *
 * @return void
 */
function aberdeen_register_program_type_taxonomy() {
	$labels = array(
		'name'              => _x( 'Program Types', 'taxonomy general name', 'aberdeen-mumbai' ),
		'singular_name'     => _x( 'Program Type', 'taxonomy singular name', 'aberdeen-mumbai' ),
		'search_items'      => __( 'Search Program Types', 'aberdeen-mumbai' ),
		'all_items'         => __( 'All Program Types', 'aberdeen-mumbai' ),
		'parent_item'       => __( 'Parent Program Type', 'aberdeen-mumbai' ),
		'parent_item_colon' => __( 'Parent Program Type:', 'aberdeen-mumbai' ),
		'edit_item'         => __( 'Edit Program Type', 'aberdeen-mumbai' ),
		'update_item'       => __( 'Update Program Type', 'aberdeen-mumbai' ),
		'add_new_item'      => __( 'Add New Program Type', 'aberdeen-mumbai' ),
		'new_item_name'     => __( 'New Program Type Name', 'aberdeen-mumbai' ),
		'menu_name'         => __( 'Program Types', 'aberdeen-mumbai' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array(
			'slug'       => 'programmes',
			'with_front' => false,
		),
	);

	register_taxonomy( 'program-type', array( 'program' ), $args );
}
add_action( 'init', 'aberdeen_register_program_type_taxonomy', 11 );

/**
 * Ensure default 'Undergraduate' and 'Postgraduate' terms exist.
 *
 * @return void
 */
function aberdeen_ensure_default_program_types() {
	$default_terms = array(
		'undergraduate' => __( 'Undergraduate', 'aberdeen-mumbai' ),
		'postgraduate'  => __( 'Postgraduate', 'aberdeen-mumbai' ),
	);

	foreach ( $default_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term(
				$name,
				'program-type',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}
add_action( 'init', 'aberdeen_ensure_default_program_types', 15 );

/**
 * Return all reserved program-type term slugs used for rewrite priority and slug safety.
 *
 * @return array<int, string>
 */
function aberdeen_get_program_type_slugs() {
	$slugs = array( 'undergraduate', 'postgraduate' );

	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'fields'     => 'slugs',
		)
	);

	if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
		foreach ( $terms as $term_slug ) {
			$sanitized = sanitize_title( $term_slug );
			if ( '' !== $sanitized && ! in_array( $sanitized, $slugs, true ) ) {
				$slugs[] = $sanitized;
			}
		}
	}

	return $slugs;
}

/**
 * Add top-priority rewrite rules so /programmes/{term} never collides with /programmes/{program-slug}.
 *
 * @return void
 */
function aberdeen_register_program_rewrite_rules() {
	$term_slugs = aberdeen_get_program_type_slugs();
	$pattern    = implode( '|', array_map( static function ( $slug ) {
		return preg_quote( $slug, '/' );
	}, $term_slugs ) );

	add_rewrite_rule(
		'^programmes/(' . $pattern . ')/page/([0-9]{1,})/?$',
		'index.php?program-type=$matches[1]&paged=$matches[2]',
		'top'
	);

	add_rewrite_rule(
		'^programmes/(' . $pattern . ')/?$',
		'index.php?program-type=$matches[1]',
		'top'
	);
}
add_action( 'init', 'aberdeen_register_program_rewrite_rules', 20 );

/**
 * Prevent a program post slug from colliding with a program-type term slug.
 *
 * @param string $slug          The desired post slug.
 * @param int    $post_id       Post ID.
 * @param string $post_status   Post status.
 * @param string $post_type     Post type.
 * @param int    $post_parent   Post parent ID.
 * @param string $original_slug Original post slug.
 * @return string
 */
function aberdeen_prevent_program_term_slug_collision( $slug, $post_id, $post_status, $post_type, $post_parent, $original_slug ) {
	unset( $post_id, $post_status, $post_parent, $original_slug );

	if ( 'program' !== $post_type ) {
		return $slug;
	}

	$reserved_slugs = aberdeen_get_program_type_slugs();
	if ( in_array( $slug, $reserved_slugs, true ) ) {
		return $slug . '-programme';
	}

	return $slug;
}
add_filter( 'wp_unique_post_slug', 'aberdeen_prevent_program_term_slug_collision', 10, 6 );

/**
 * Get the canonical URL for the /programmes archive or a specific program-type archive.
 *
 * @param string $term_slug Optional program-type term slug (e.g. 'undergraduate', 'postgraduate').
 * @return string
 */
function aberdeen_get_programmes_url( $term_slug = '' ) {
	$term_slug = sanitize_title( $term_slug );

	if ( '' !== $term_slug ) {
		$term = get_term_by( 'slug', $term_slug, 'program-type' );
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				return $term_link;
			}
		}

		return home_url( user_trailingslashit( 'programmes/' . $term_slug ) );
	}

	$archive_link = get_post_type_archive_link( 'program' );
	if ( $archive_link ) {
		return $archive_link;
	}

	return home_url( user_trailingslashit( 'programmes' ) );
}

/**
 * Build context-aware breadcrumb items for the current request.
 *
 * Each item is an associative array with keys: 'label', 'url', 'current'.
 *
 * @return array<int, array{label: string, url: string, current: bool}>
 */
function aberdeen_get_breadcrumbs() {
	$items = array(
		array(
			'label'   => __( 'Home', 'aberdeen-mumbai' ),
			'url'     => home_url( '/' ),
			'current' => is_front_page(),
		),
	);

	if ( is_front_page() ) {
		return $items;
	}

	if ( is_post_type_archive( 'program' ) ) {
		$items[] = array(
			'label'   => __( 'Programmes', 'aberdeen-mumbai' ),
			'url'     => aberdeen_get_programmes_url(),
			'current' => true,
		);
		return $items;
	}

	if ( is_tax( 'program-type' ) ) {
		$items[] = array(
			'label'   => __( 'Programmes', 'aberdeen-mumbai' ),
			'url'     => aberdeen_get_programmes_url(),
			'current' => false,
		);

		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			$items[]   = array(
				'label'   => $term->name,
				'url'     => ! is_wp_error( $term_link ) ? $term_link : aberdeen_get_programmes_url( $term->slug ),
				'current' => true,
			);
		}
		return $items;
	}

	if ( is_singular( 'program' ) ) {
		$post_id = get_queried_object_id();

		$items[] = array(
			'label'   => __( 'Programmes', 'aberdeen-mumbai' ),
			'url'     => aberdeen_get_programmes_url(),
			'current' => false,
		);

		$terms = get_the_terms( $post_id, 'program-type' );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$primary_term = $terms[0];
			$term_link    = get_term_link( $primary_term );
			$items[]      = array(
				'label'   => $primary_term->name,
				'url'     => ! is_wp_error( $term_link ) ? $term_link : aberdeen_get_programmes_url( $primary_term->slug ),
				'current' => false,
			);
		}

		$items[] = array(
			'label'   => get_the_title( $post_id ),
			'url'     => (string) get_permalink( $post_id ),
			'current' => true,
		);
		return $items;
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$items[] = array(
			'label'   => get_the_title( $post_id ),
			'url'     => (string) get_permalink( $post_id ),
			'current' => true,
		);
		return $items;
	}

	if ( is_404() ) {
		$items[] = array(
			'label'   => __( 'Not Found', 'aberdeen-mumbai' ),
			'url'     => '',
			'current' => true,
		);
	}

	return $items;
}
