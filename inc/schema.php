<?php
/**
 * Bonus: Schema.org EducationalOccupationalProgram JSON-LD for single program pages.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print EducationalOccupationalProgram JSON-LD structured data in wp_head on single program views.
 *
 * @return void
 */
function aberdeen_output_program_schema_jsonld() {
	if ( ! is_singular( 'program' ) ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return;
	}

	$meta = function_exists( 'aberdeen_get_program_meta' )
		? aberdeen_get_program_meta( $post_id )
		: array(
			'academic_year' => (string) get_post_meta( $post_id, 'academic_year', true ),
			'duration'      => (string) get_post_meta( $post_id, 'duration', true ),
		);

	$description = get_the_excerpt( $post_id );
	if ( '' === trim( $description ) ) {
		$description = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 30 );
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'EducationalOccupationalProgram',
		'name'        => get_the_title( $post_id ),
		'url'         => get_permalink( $post_id ),
		'description' => wp_strip_all_tags( $description ),
		'provider'    => array(
			'@type' => 'CollegeOrUniversity',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( has_post_thumbnail( $post_id ) ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $image_url ) {
			$schema['image'] = $image_url;
		}
	}

	$terms = get_the_terms( $post_id, 'program-type' );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$schema['educationalCredentialAwarded'] = $terms[0]->name;
	}

	if ( ! empty( $meta['duration'] ) ) {
		$schema['timeToComplete'] = $meta['duration'];
	}

	if ( ! empty( $meta['academic_year'] ) ) {
		$schema['termDuration'] = $meta['academic_year'];
	}

	printf(
		"<script type=\"application/ld+json\">%s</script>\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'aberdeen_output_program_schema_jsonld', 20 );
