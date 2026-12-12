<?php
/**
 * Automated verification script for the Aberdeen Mumbai Programs module.
 *
 * Run via CLI:
 *   php wp-content/themes/aberdeen-mumbai/tests/verify-programs.php
 *
 * @package Aberdeen_Mumbai
 */

$wp_load = dirname( __DIR__, 4 ) . '/wp-load.php';
if ( ! file_exists( $wp_load ) ) {
	fwrite( STDERR, "ERROR: Could not locate wp-load.php at {$wp_load}\n" );
	exit( 1 );
}

require_once $wp_load;

$passed = 0;
$failed = 0;

/**
 * Assert a condition and print PASS/FAIL.
 *
 * @param string $name      Test label.
 * @param bool   $condition Assertion result.
 * @param string $detail    Optional detail on failure.
 * @return void
 */
function aberdeen_assert( $name, $condition, $detail = '' ) {
	global $passed, $failed;

	if ( $condition ) {
		++$passed;
		echo "[PASS] {$name}\n";
	} else {
		++$failed;
		echo "[FAIL] {$name}" . ( '' !== $detail ? " — {$detail}" : '' ) . "\n";
	}
}

// 1. program_track_attr() generates escaped data-track JSON.
$attr_exists = function_exists( 'program_track_attr' );
aberdeen_assert( 'program_track_attr() helper exists', $attr_exists );

if ( $attr_exists ) {
	$attr_html = program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' );
	$matches   = array();
	$has_attr  = (bool) preg_match( '/^data-track="(.+)"$/', $attr_html, $matches );
	$decoded   = $has_attr ? json_decode( html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' ), true ) : null;

	aberdeen_assert(
		'program_track_attr() outputs escaped data-track JSON matching schema',
		is_array( $decoded )
			&& ( 'click' === ( $decoded['type'] ?? '' ) )
			&& ( 'link' === ( $decoded['event'] ?? '' ) )
			&& ( 'apply-now' === ( $decoded['link']['label'] ?? '' ) )
			&& ( 'programme-overview' === ( $decoded['content_data']['sectionName'] ?? '' ) )
			&& ( 'componentLink' === ( $decoded['content_data']['uiComponent'] ?? '' ) ),
		'Got: ' . $attr_html
	);
}

// 2. Tracking validation rejects non-click type and unknown event.
$validator_exists = function_exists( 'aberdeen_validate_tracking_payload' );
aberdeen_assert( 'aberdeen_validate_tracking_payload() exists', $validator_exists );

if ( $validator_exists ) {
	$bad_type = aberdeen_validate_tracking_payload(
		array(
			'type'         => 'hover',
			'event'        => 'link',
			'link'         => array( 'label' => 'apply-now' ),
			'content_data' => array(),
		)
	);
	aberdeen_assert( 'Validator rejects non-click type', is_wp_error( $bad_type ) );

	$bad_event = aberdeen_validate_tracking_payload(
		array(
			'type'         => 'click',
			'event'        => 'submit',
			'submit'       => array( 'label' => 'send-form' ),
			'content_data' => array(),
		)
	);
	aberdeen_assert( 'Validator rejects unknown event type', is_wp_error( $bad_event ) );

	// 3. Tracking validation sanitizes slug labels and drops unknown root/content_data keys.
	$dirty_result = aberdeen_validate_tracking_payload(
		array(
			'type'         => 'click',
			'event'        => 'button',
			'button'       => array(
				'label'     => 'Open Enquiry Form!!!',
				'extra_btn' => 'drop-me',
			),
			'content_data' => array(
				'sectionName' => 'programme-overview',
				'uiComponent' => 'componentButton',
				'secretCookie' => 'should-be-dropped',
			),
			'rawIp'        => '192.168.1.1',
			'email'        => 'user@example.com',
		)
	);

	aberdeen_assert(
		'Validator sanitizes slug label and drops unknown root/content_data keys',
		is_array( $dirty_result )
			&& ( 'open-enquiry-form' === ( $dirty_result['button']['label'] ?? '' ) )
			&& ! array_key_exists( 'rawIp', $dirty_result )
			&& ! array_key_exists( 'email', $dirty_result )
			&& ! array_key_exists( 'extra_btn', $dirty_result['button'] )
			&& ! array_key_exists( 'secretCookie', $dirty_result['content_data'] )
			&& ( 'programme-overview' === ( $dirty_result['content_data']['sectionName'] ?? '' ) )
			&& ( 'componentButton' === ( $dirty_result['content_data']['uiComponent'] ?? '' ) ),
		'Got: ' . wp_json_encode( $dirty_result )
	);
}

// 4. At least 10 total programs exist (>= 5 Undergraduate, >= 5 Postgraduate).
$total_query = new WP_Query(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
$ug_query    = new WP_Query(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'program-type',
				'field'    => 'slug',
				'terms'    => 'undergraduate',
			),
		),
	)
);
$pg_query    = new WP_Query(
	array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'program-type',
				'field'    => 'slug',
				'terms'    => 'postgraduate',
			),
		),
	)
);

$total_count = count( $total_query->posts );
$ug_count    = count( $ug_query->posts );
$pg_count    = count( $pg_query->posts );

aberdeen_assert(
	"At least 10 published programs exist (found {$total_count})",
	$total_count >= 10
);
aberdeen_assert(
	"At least 5 Undergraduate programs exist (found {$ug_count})",
	$ug_count >= 5
);
aberdeen_assert(
	"At least 5 Postgraduate programs exist (found {$pg_count})",
	$pg_count >= 5
);

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit( $failed > 0 ? 1 : 0 );
