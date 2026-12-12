<?php
/**
 * Program custom post meta, REST registration, and React metabox loader.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_PROGRAM_META_NONCE_ACTION', 'aberdeen_save_program_meta' );
define( 'ABERDEEN_PROGRAM_META_NONCE_NAME', 'aberdeen_program_meta_nonce' );

/**
 * Sanitize the content_sections repeater array.
 *
 * Accepts either an array of section objects or a JSON-encoded string
 * (from the hidden metabox input) and returns a clean indexed array.
 *
 * @param mixed $value Raw meta value.
 * @return array<int, array{title: string, description: string, image_id: int, image_url: string}>
 */
function aberdeen_sanitize_content_sections( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		if ( ! is_array( $decoded ) ) {
			return array();
		}
		$value = $decoded;
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$sanitized = array();

	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$title       = isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '';
		$description = isset( $row['description'] ) ? sanitize_textarea_field( (string) $row['description'] ) : '';
		$image_id    = isset( $row['image_id'] ) ? absint( $row['image_id'] ) : 0;
		$image_url   = isset( $row['image_url'] ) ? esc_url_raw( (string) $row['image_url'] ) : '';

		// Skip rows that have no meaningful content.
		if ( '' === $title && '' === $description && 0 === $image_id && '' === $image_url ) {
			continue;
		}

		// Backfill URL from attachment ID if missing.
		if ( $image_id > 0 && '' === $image_url ) {
			$attachment_url = wp_get_attachment_image_url( $image_id, 'medium' );
			if ( $attachment_url ) {
				$image_url = esc_url_raw( $attachment_url );
			}
		}

		$sanitized[] = array(
			'title'       => $title,
			'description' => $description,
			'image_id'    => $image_id,
			'image_url'   => $image_url,
		);
	}

	return $sanitized;
}

/**
 * Authorization callback for program post meta.
 *
 * @param bool   $allowed   Whether the user can add the post meta.
 * @param string $meta_key  The meta key.
 * @param int    $post_id   Post ID.
 * @return bool
 */
function aberdeen_program_meta_auth_callback( $allowed, $meta_key, $post_id ) {
	unset( $allowed, $meta_key );
	return current_user_can( 'edit_post', $post_id );
}

/**
 * Register custom post meta for the 'program' CPT with REST API exposure.
 *
 * @return void
 */
function aberdeen_register_program_meta() {
	register_post_meta(
		'program',
		'academic_year',
		array(
			'type'              => 'string',
			'description'       => __( 'Academic year for the program (e.g. 2025-26).', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'duration',
		array(
			'type'              => 'string',
			'description'       => __( 'Program duration (e.g. 3 Years).', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'content_sections',
		array(
			'type'              => 'array',
			'description'       => __( 'Ordered content sections repeater for the program detail page.', 'aberdeen-mumbai' ),
			'single'            => true,
			'default'           => array(),
			'sanitize_callback' => 'aberdeen_sanitize_content_sections',
			'auth_callback'     => 'aberdeen_program_meta_auth_callback',
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'title'       => array(
								'type' => 'string',
							),
							'description' => array(
								'type' => 'string',
							),
							'image_id'    => array(
								'type' => 'integer',
							),
							'image_url'   => array(
								'type'   => 'string',
								'format' => 'uri',
							),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'aberdeen_register_program_meta' );

/**
 * Retrieve structured program meta values for a post ID.
 *
 * @param int $post_id Program post ID.
 * @return array{academic_year: string, duration: string, content_sections: array<int, array{title: string, description: string, image_id: int, image_url: string}>}
 */
function aberdeen_get_program_meta( $post_id ) {
	$post_id          = absint( $post_id );
	$academic_year    = (string) get_post_meta( $post_id, 'academic_year', true );
	$duration         = (string) get_post_meta( $post_id, 'duration', true );
	$content_sections = get_post_meta( $post_id, 'content_sections', true );

	return array(
		'academic_year'    => sanitize_text_field( $academic_year ),
		'duration'         => sanitize_text_field( $duration ),
		'content_sections' => aberdeen_sanitize_content_sections( $content_sections ),
	);
}

/**
 * Register the React-powered Program Details metabox.
 *
 * @return void
 */
function aberdeen_add_program_meta_box() {
	add_meta_box(
		'aberdeen_program_details',
		__( 'Program Details & Content Sections', 'aberdeen-mumbai' ),
		'aberdeen_render_program_meta_box',
		'program',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aberdeen_add_program_meta_box' );

/**
 * Render the metabox nonce field and React mount container.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function aberdeen_render_program_meta_box( $post ) {
	wp_nonce_field( ABERDEEN_PROGRAM_META_NONCE_ACTION, ABERDEEN_PROGRAM_META_NONCE_NAME );

	$meta = aberdeen_get_program_meta( $post->ID );
	?>
	<div
		id="aberdeen-program-meta-root"
		class="aberdeen-meta-root"
		data-initial="<?php echo esc_attr( wp_json_encode( $meta ) ); ?>"
	>
		<p class="aberdeen-meta-loading">
			<?php esc_html_e( 'Loading Program Details editor…', 'aberdeen-mumbai' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Enqueue React admin assets and Media Library only on 'program' edit screens.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 * @return void
 */
function aberdeen_enqueue_program_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	$asset_file = ABERDEEN_THEME_DIR . '/build/admin/index.asset.php';
	$script_js  = ABERDEEN_THEME_DIR . '/build/admin/index.js';
	$style_css  = ABERDEEN_THEME_DIR . '/build/admin/index.css';

	if ( ! file_exists( $script_js ) ) {
		return;
	}

	$asset = file_exists( $asset_file )
		? require $asset_file
		: array(
			'dependencies' => array( 'wp-element' ),
			'version'      => (string) filemtime( $script_js ),
		);

	wp_enqueue_script(
		'aberdeen-program-admin',
		ABERDEEN_THEME_URI . '/build/admin/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);

	if ( file_exists( $style_css ) ) {
		wp_enqueue_style(
			'aberdeen-program-admin',
			ABERDEEN_THEME_URI . '/build/admin/index.css',
			array(),
			$asset['version']
		);
	}
}
add_action( 'admin_enqueue_scripts', 'aberdeen_enqueue_program_admin_assets' );

/**
 * Persist Program custom meta on save with nonce, autosave, revision, and capability checks.
 *
 * @param int     $post_id Post ID being saved.
 * @param WP_Post $post    Post object.
 * @return void
 */
function aberdeen_save_program_meta( $post_id, $post ) {
	unset( $post );

	if ( ! isset( $_POST[ ABERDEEN_PROGRAM_META_NONCE_NAME ] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST[ ABERDEEN_PROGRAM_META_NONCE_NAME ] ) );
	if ( ! wp_verify_nonce( $nonce, ABERDEEN_PROGRAM_META_NONCE_ACTION ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['aberdeen_academic_year'] ) ) {
		$academic_year = sanitize_text_field( wp_unslash( $_POST['aberdeen_academic_year'] ) );
		update_post_meta( $post_id, 'academic_year', $academic_year );
	}

	if ( isset( $_POST['aberdeen_duration'] ) ) {
		$duration = sanitize_text_field( wp_unslash( $_POST['aberdeen_duration'] ) );
		update_post_meta( $post_id, 'duration', $duration );
	}

	if ( isset( $_POST['aberdeen_content_sections'] ) ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized inside aberdeen_sanitize_content_sections() after JSON decoding.
		$raw_sections = wp_unslash( $_POST['aberdeen_content_sections'] );
		$sections     = aberdeen_sanitize_content_sections( $raw_sections );
		update_post_meta( $post_id, 'content_sections', $sections );
	}
}
add_action( 'save_post_program', 'aberdeen_save_program_meta', 10, 2 );
