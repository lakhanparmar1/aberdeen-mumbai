<?php
/**
 * Custom REST API endpoints for Programs listing (Interactivity API) and Click Tracking.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_TRACK_MAX_BYTES', 2048 );
define( 'ABERDEEN_TRACK_RATE_LIMIT', 60 );
define( 'ABERDEEN_TRACK_RATE_WINDOW', MINUTE_IN_SECONDS );

/**
 * Register custom REST API routes under the programs/v1 namespace.
 *
 * @return void
 */
function aberdeen_register_rest_routes() {
	register_rest_route(
		'programs/v1',
		'/list',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'aberdeen_rest_get_programs_list',
			'permission_callback' => '__return_true',
			'args'                => array(
				'type' => array(
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_title',
					'validate_callback' => static function ( $value ) {
						$allowed = array( 'all', 'undergraduate', 'postgraduate' );
						$slug    = sanitize_title( (string) $value );
						return in_array( $slug, $allowed, true );
					},
				),
			),
		)
	);

	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'aberdeen_rest_track_click',
			// Public endpoint: anonymous frontend visitors must be able to send click events.
			// Protected via per-client transient rate limiting (hashed IP, 60 req/min),
			// strict payload size cap (2048 bytes), JSON validation, schema allowlisting,
			// unknown-key stripping, and non-PII JSONL logging.
			'permission_callback' => 'aberdeen_rest_track_permission_check',
		)
	);
}
add_action( 'rest_api_init', 'aberdeen_register_rest_routes' );

/**
 * Build a serialized program card payload for REST responses.
 *
 * @param WP_Post $post Program post object.
 * @return array<string, mixed>
 */
function aberdeen_format_program_list_item( $post ) {
	$post_id = $post->ID;
	$meta    = function_exists( 'aberdeen_get_program_meta' )
		? aberdeen_get_program_meta( $post_id )
		: array(
			'academic_year' => (string) get_post_meta( $post_id, 'academic_year', true ),
			'duration'      => (string) get_post_meta( $post_id, 'duration', true ),
		);

	$terms     = get_the_terms( $post_id, 'program-type' );
	$term_slug = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->slug : '';
	$term_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';

	$image_id  = get_post_thumbnail_id( $post_id );
	$image_url = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'program-card' ) : '';
	$image_alt = $image_id ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';

	if ( '' === $image_alt ) {
		$image_alt = get_the_title( $post_id );
	}

	$track_payload = function_exists( 'program_track_payload' )
		? program_track_payload( 'link', $post->post_name, 'programme-listing', 'componentCard' )
		: array();

	return array(
		'id'            => $post_id,
		'title'         => html_entity_decode( wp_strip_all_tags( get_the_title( $post_id ) ), ENT_QUOTES, 'UTF-8' ),
		'slug'          => $post->post_name,
		'url'           => (string) get_permalink( $post_id ),
		'image_url'     => esc_url_raw( $image_url ),
		'image_alt'     => sanitize_text_field( html_entity_decode( $image_alt, ENT_QUOTES, 'UTF-8' ) ),
		'academic_year' => sanitize_text_field( $meta['academic_year'] ),
		'duration'      => sanitize_text_field( $meta['duration'] ),
		'type_slug'     => sanitize_title( $term_slug ),
		'type_name'     => sanitize_text_field( $term_name ),
		'track_json'    => wp_json_encode( $track_payload ),
	);
}

/**
 * REST callback: return programs list with transient caching.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response
 */
function aberdeen_rest_get_programs_list( WP_REST_Request $request ) {
	$type = sanitize_title( (string) $request->get_param( 'type' ) );
	if ( '' === $type ) {
		$type = 'all';
	}

	$cache_key = 'aberdeen_programs_list_' . $type;
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) ) {
		$response = rest_ensure_response( $cached );
		$response->header( 'X-Aberdeen-Cache', 'HIT' );
		return $response;
	}

	$query_args = array(
		'post_type'              => 'program',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'orderby'                => 'title',
		'order'                  => 'ASC',
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	);

	if ( 'all' !== $type ) {
		$query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for taxonomy archive filtering and cached via transient.
			array(
				'taxonomy' => 'program-type',
				'field'    => 'slug',
				'terms'    => $type,
			),
		);
	}

	$query = new WP_Query( $query_args );
	$items = array();

	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post ) {
				$items[] = aberdeen_format_program_list_item( $post );
			}
		}
	}

	wp_reset_postdata();

	$result = array(
		'type'  => $type,
		'count' => count( $items ),
		'items' => $items,
	);

	set_transient( $cache_key, $result, 12 * HOUR_IN_SECONDS );

	$response = rest_ensure_response( $result );
	$response->header( 'X-Aberdeen-Cache', 'MISS' );
	return $response;
}

/**
 * Invalidate cached program list transients when programs or program-type terms change.
 *
 * @return void
 */
function aberdeen_invalidate_programs_list_cache() {
	$types = array( 'all', 'undergraduate', 'postgraduate' );

	foreach ( $types as $type ) {
		delete_transient( 'aberdeen_programs_list_' . $type );
	}
}
add_action( 'save_post_program', 'aberdeen_invalidate_programs_list_cache' );
add_action( 'deleted_post', 'aberdeen_invalidate_programs_list_cache' );
add_action( 'edited_program-type', 'aberdeen_invalidate_programs_list_cache' );

/**
 * Permission callback for the public click-tracking endpoint.
 *
 * Applies per-client rate limiting (60 requests per minute) using a salted hash
 * of the client IP address so raw IPs are never stored or written to disk.
 *
 * @return true|WP_Error
 */
function aberdeen_rest_track_permission_check() {
	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$client_hash = substr( wp_hash( $remote_addr, 'nonce' ), 0, 20 );
	$rate_key    = 'aberdeen_track_rl_' . $client_hash;
	$count       = (int) get_transient( $rate_key );

	if ( $count >= ABERDEEN_TRACK_RATE_LIMIT ) {
		return new WP_Error(
			'aberdeen_rate_limited',
			__( 'Too many tracking requests. Please try again shortly.', 'aberdeen-mumbai' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $rate_key, $count + 1, ABERDEEN_TRACK_RATE_WINDOW );

	return true;
}

/**
 * Resolve and filter the path for the click-tracking JSON Lines log file.
 *
 * Default: wp-content/uploads/logs/data-track.log
 *
 * @return string
 */
function aberdeen_get_tracking_log_path() {
	$upload_dir  = wp_upload_dir();
	$default_log = trailingslashit( $upload_dir['basedir'] ) . 'logs/data-track.log';

	return (string) apply_filters( 'aberdeen_tracking_log_path', $default_log );
}

/**
 * Ensure the log directory exists with .htaccess deny rules and index.php.
 *
 * @param string $log_dir Directory path.
 * @return bool True if the directory exists and is writable.
 */
function aberdeen_ensure_protected_log_dir( $log_dir ) {
	if ( ! is_dir( $log_dir ) ) {
		if ( ! wp_mkdir_p( $log_dir ) ) {
			return false;
		}
	}

	$index_file = trailingslashit( $log_dir ) . 'index.php';
	if ( ! file_exists( $index_file ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Creating minimal directory protection file.
		@file_put_contents( $index_file, "<?php\n// Silence is golden.\n" );
	}

	$htaccess_file = trailingslashit( $log_dir ) . '.htaccess';
	if ( ! file_exists( $htaccess_file ) ) {
		$rules = implode(
			"\n",
			array(
				'# Deny direct public access to tracking log files.',
				'<IfModule mod_authz_core.c>',
				'    Require all denied',
				'</IfModule>',
				'<IfModule !mod_authz_core.c>',
				'    Order deny,allow',
				'    Deny from all',
				'</IfModule>',
				'',
			)
		);
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Creating Apache deny rule for log protection.
		@file_put_contents( $htaccess_file, $rules );
	}

	return is_writable( $log_dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable -- Required before appending log file.
}

/**
 * Sanitize and strictly validate a raw tracking payload, dropping all unknown keys.
 *
 * @param array<string, mixed> $raw Raw decoded payload array.
 * @return array<string, mixed>|WP_Error
 */
function aberdeen_validate_tracking_payload( $raw ) {
	if ( ! is_array( $raw ) ) {
		return new WP_Error( 'invalid_payload', __( 'Invalid tracking payload.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	if ( ! isset( $raw['type'] ) || 'click' !== $raw['type'] ) {
		return new WP_Error( 'invalid_type', __( 'Payload type must be "click".', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$allowed_events = array( 'link', 'button' );
	if ( ! isset( $raw['event'] ) || ! in_array( $raw['event'], $allowed_events, true ) ) {
		return new WP_Error( 'invalid_event', __( 'Payload event must be "link" or "button".', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$event = $raw['event'];

	if ( ! isset( $raw[ $event ] ) || ! is_array( $raw[ $event ] ) || ! isset( $raw[ $event ]['label'] ) || ! is_string( $raw[ $event ]['label'] ) ) {
		return new WP_Error( 'invalid_label', __( 'Payload label is required and must be a string.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$label = sanitize_title( substr( $raw[ $event ]['label'], 0, 120 ) );
	if ( '' === $label ) {
		return new WP_Error( 'invalid_label', __( 'Payload label must be a valid non-empty slug.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	$content_data = array();
	if ( isset( $raw['content_data'] ) ) {
		if ( ! is_array( $raw['content_data'] ) ) {
			return new WP_Error( 'invalid_content_data', __( 'content_data must be an object.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
		}

		$allowed_content_keys = array( 'sectionName', 'uiComponent' );
		foreach ( $allowed_content_keys as $key ) {
			if ( isset( $raw['content_data'][ $key ] ) && is_string( $raw['content_data'][ $key ] ) ) {
				$content_data[ $key ] = sanitize_text_field( substr( $raw['content_data'][ $key ], 0, 120 ) );
			}
		}
	}

	// Rebuild clean payload so any unknown keys are strictly dropped.
	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $label,
		),
		'content_data' => $content_data,
	);
}

/**
 * Sanitize page_url to a safe relative path without query strings containing PII.
 *
 * @param string $raw_url Raw URL or path string.
 * @return string
 */
function aberdeen_sanitize_page_path( $raw_url ) {
	if ( ! is_string( $raw_url ) || '' === trim( $raw_url ) ) {
		return '/';
	}

	$parsed_path = wp_parse_url( $raw_url, PHP_URL_PATH );
	if ( ! is_string( $parsed_path ) || '' === $parsed_path ) {
		return '/';
	}

	$clean = sanitize_text_field( substr( $parsed_path, 0, 200 ) );
	return '/' === substr( $clean, 0, 1 ) ? $clean : '/' . ltrim( $clean, '/' );
}

/**
 * REST callback: validate and append click event as JSON Lines.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response|WP_Error
 */
function aberdeen_rest_track_click( WP_REST_Request $request ) {
	$raw_body = (string) $request->get_body();

	if ( '' === trim( $raw_body ) ) {
		return new WP_Error( 'empty_body', __( 'Request body cannot be empty.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	if ( strlen( $raw_body ) > ABERDEEN_TRACK_MAX_BYTES ) {
		return new WP_Error( 'payload_too_large', __( 'Request body exceeds the 2048-byte limit.', 'aberdeen-mumbai' ), array( 'status' => 413 ) );
	}

	$decoded = json_decode( $raw_body, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return new WP_Error( 'invalid_json', __( 'Malformed JSON payload.', 'aberdeen-mumbai' ), array( 'status' => 400 ) );
	}

	// Accept either { page_url, payload } envelope or direct payload object.
	if ( isset( $decoded['payload'] ) && is_array( $decoded['payload'] ) ) {
		$raw_payload = $decoded['payload'];
		$page_url    = isset( $decoded['page_url'] ) ? aberdeen_sanitize_page_path( (string) $decoded['page_url'] ) : '/';
	} else {
		$raw_payload = $decoded;
		$referer     = (string) $request->get_header( 'referer' );
		$page_url    = aberdeen_sanitize_page_path( $referer );
	}

	$clean_payload = aberdeen_validate_tracking_payload( $raw_payload );
	if ( is_wp_error( $clean_payload ) ) {
		return $clean_payload;
	}

	$log_entry = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => $page_url,
		'payload'   => $clean_payload,
	);

	$line = wp_json_encode( $log_entry, JSON_UNESCAPED_SLASHES ) . "\n";

	$log_path = aberdeen_get_tracking_log_path();
	$log_dir  = dirname( $log_path );

	if ( ! aberdeen_ensure_protected_log_dir( $log_dir ) ) {
		return rest_ensure_response(
			array(
				'ok'      => false,
				'message' => __( 'Tracking log directory is not writable.', 'aberdeen-mumbai' ),
			)
		);
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Appending JSONL with LOCK_EX.
	$fp = @fopen( $log_path, 'ab' );
	if ( false === $fp ) {
		return rest_ensure_response(
			array(
				'ok'      => false,
				'message' => __( 'Failed to open tracking log file.', 'aberdeen-mumbai' ),
			)
		);
	}

	$written = false;
	if ( flock( $fp, LOCK_EX ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- Atomic append under LOCK_EX.
		$bytes   = fwrite( $fp, $line );
		$written = ( false !== $bytes );
		fflush( $fp );
		flock( $fp, LOCK_UN );
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closing locked log file handle.
	fclose( $fp );

	return rest_ensure_response(
		array(
			'ok'     => $written,
			'logged' => $written ? $log_entry : null,
		)
	);
}
