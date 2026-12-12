<?php
/**
 * Idempotent sample program seeder and WP-CLI command.
 *
 * Creates 10 realistic programs (5 Undergraduate, 5 Postgraduate) with
 * featured images imported into the Media Library, academic_year, duration,
 * and structured content_sections repeater data.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import a theme image into the WordPress Media Library idempotently.
 *
 * Reuses an existing attachment if previously imported for the same asset key.
 *
 * @param string $filename Asset filename inside assets/images/.
 * @param string $title    Human-readable attachment title and alt text.
 * @return int Attachment ID, or 0 on failure.
 */
function aberdeen_import_seed_image( $filename, $title ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_aberdeen_seed_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Runs only during manual/CLI seeding.
			'meta_value'     => sanitize_file_name( $filename ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Runs only during manual/CLI seeding.
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$source_path = ABERDEEN_THEME_DIR . '/assets/images/' . sanitize_file_name( $filename );
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$target_name = wp_unique_filename( $upload_dir['path'], 'aberdeen-' . sanitize_file_name( $filename ) );
	$target_path = trailingslashit( $upload_dir['path'] ) . $target_name;

	if ( ! copy( $source_path, $target_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $target_name, null );

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$target_path
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $target_path );
	if ( is_array( $metadata ) ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}

	update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
	update_post_meta( $attachment_id, '_aberdeen_seed_asset', sanitize_file_name( $filename ) );

	return (int) $attachment_id;
}

/**
 * Return the definition list of 10 sample programmes (5 UG, 5 PG).
 *
 * @return array<int, array<string, mixed>>
 */
function aberdeen_get_sample_programs_data() {
	return array(
		// Undergraduate (5).
		array(
			'slug'          => 'bachelor-of-computer-applications-bca',
			'title'         => 'Bachelor of Computer Applications (BCA)',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'program-tech.jpg',
			'excerpt'       => 'Learn programming, software development, and modern technologies through practical, industry-focused education.',
			'content'       => 'The Bachelor of Computer Applications (BCA) equips students with strong foundations in algorithms, full-stack software engineering, databases, and cloud systems designed for global technology careers.',
		),
		array(
			'slug'          => 'bachelor-of-engineering-be',
			'title'         => 'Bachelor of Engineering (B.E.)',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '4 Years',
			'image'         => 'hero-mumbai.jpg',
			'excerpt'       => 'Gain technical knowledge and practical engineering skills to solve real-world infrastructure and technology challenges.',
			'content'       => 'Our Bachelor of Engineering blends rigorous theoretical foundations with hands-on laboratory projects, industry internships, and interdisciplinary design thinking.',
		),
		array(
			'slug'          => 'bsc-hons-data-science-and-ai',
			'title'         => 'BSc (Hons) Data Science & AI',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'program-tech.jpg',
			'excerpt'       => 'Master statistical modelling, machine learning, and ethical artificial intelligence using real-world datasets.',
			'content'       => 'Designed with global analytics employers, this degree builds fluency in Python, applied statistics, machine learning pipelines, and data visualisation.',
		),
		array(
			'slug'          => 'bsc-hons-business-management',
			'title'         => 'BSc (Hons) Business Management',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'careers-campus.jpg',
			'excerpt'       => 'Develop strategic leadership, finance, and international management expertise for dynamic global markets.',
			'content'       => 'Combining Scottish academic heritage with Mumbai commercial insight, students explore strategy, entrepreneurship, marketing, and sustainable operations.',
		),
		array(
			'slug'          => 'ba-hons-economics-and-finance',
			'title'         => 'BA (Hons) Economics & Finance',
			'type'          => 'undergraduate',
			'academic_year' => '2025-26',
			'duration'      => '3 Years',
			'image'         => 'hero-mumbai.jpg',
			'excerpt'       => 'Explore macroeconomic policy, financial markets, and quantitative analysis with global perspective.',
			'content'       => 'Prepare for careers in banking, policy, and consulting through rigorous training in econometrics, corporate finance, and global trade.',
		),

		// Postgraduate (5).
		array(
			'slug'          => 'master-of-computer-applications-mca',
			'title'         => 'Master of Computer Applications (MCA)',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '2 Years',
			'image'         => 'program-tech.jpg',
			'excerpt'       => 'Build advanced skills in software architecture, cloud computing, and emerging technologies through practical learning.',
			'content'       => 'The Master of Computer Applications prepares graduates for senior software engineering, DevOps, and systems architecture roles through applied capstone projects.',
		),
		array(
			'slug'          => 'master-of-engineering-me',
			'title'         => 'Master of Engineering (M.E.)',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '2 Years',
			'image'         => 'hero-mumbai.jpg',
			'excerpt'       => 'Advance your technical expertise through specialized engineering knowledge, innovation, and research.',
			'content'       => 'An intensive postgraduate programme focused on sustainable systems, advanced manufacturing, and applied engineering research supervised by international faculty.',
		),
		array(
			'slug'          => 'msc-artificial-intelligence',
			'title'         => 'MSc Artificial Intelligence',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '1 Year',
			'image'         => 'program-tech.jpg',
			'excerpt'       => 'Specialise in deep learning, natural language processing, and responsible AI deployment.',
			'content'       => 'Taught by active researchers, the MSc in Artificial Intelligence explores modern neural architectures, computer vision, and AI governance for enterprise systems.',
		),
		array(
			'slug'          => 'msc-international-business',
			'title'         => 'MSc International Business',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '1 Year',
			'image'         => 'careers-campus.jpg',
			'excerpt'       => 'Lead cross-border organizations with strong grounding in global strategy, governance, and digital transformation.',
			'content'       => 'Ideal for ambitious graduates and early-career professionals, this programme strengthens analytical decision-making across international supply chains and markets.',
		),
		array(
			'slug'          => 'msc-finance-and-investment',
			'title'         => 'MSc Finance & Investment',
			'type'          => 'postgraduate',
			'academic_year' => '2025-26',
			'duration'      => '1 Year',
			'image'         => 'careers-campus.jpg',
			'excerpt'       => 'Master portfolio management, valuation, fintech analytics, and corporate risk assessment.',
			'content'       => 'Delivered in one of Asia’s premier financial hubs, MSc Finance & Investment bridges quantitative financial theory with real-time market practice.',
		),
	);
}

/**
 * Seed 10 sample programs (5 Undergraduate, 5 Postgraduate) idempotently.
 *
 * @return array{created: int, updated: int, total: int}
 */
function aberdeen_seed_sample_programs() {
	if ( function_exists( 'aberdeen_ensure_default_program_types' ) ) {
		aberdeen_ensure_default_program_types();
	}

	$media_map = array(
		'hero-mumbai.jpg'    => aberdeen_import_seed_image( 'hero-mumbai.jpg', 'University of Aberdeen Mumbai Skyline' ),
		'careers-campus.jpg' => aberdeen_import_seed_image( 'careers-campus.jpg', 'Aberdeen Campus Careers and Employability' ),
		'program-tech.jpg'   => aberdeen_import_seed_image( 'program-tech.jpg', 'Technology and AI Study Environment' ),
	);

	$samples = aberdeen_get_sample_programs_data();
	$created = 0;
	$updated = 0;

	foreach ( $samples as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'program' );

		$post_data = array(
			'post_type'    => 'program',
			'post_name'    => $item['slug'],
			'post_title'   => $item['title'],
			'post_excerpt' => $item['excerpt'],
			'post_content' => $item['content'],
			'post_status'  => 'publish',
		);

		if ( $existing instanceof WP_Post ) {
			$post_data['ID'] = $existing->ID;
			$post_id         = wp_update_post( $post_data, true );
			++$updated;
		} else {
			$post_id = wp_insert_post( $post_data, true );
			++$created;
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		wp_set_object_terms( $post_id, $item['type'], 'program-type', false );

		$thumb_id = isset( $media_map[ $item['image'] ] ) ? (int) $media_map[ $item['image'] ] : 0;
		if ( $thumb_id > 0 ) {
			set_post_thumbnail( $post_id, $thumb_id );
		}

		$section_img_id  = $media_map['careers-campus.jpg'] ? (int) $media_map['careers-campus.jpg'] : $thumb_id;
		$section_img_url = $section_img_id ? (string) wp_get_attachment_image_url( $section_img_id, 'large' ) : '';

		$sections = array(
			array(
				'title'       => 'Programme Overview',
				'description' => $item['content'],
				'image_id'    => $section_img_id,
				'image_url'   => $section_img_url,
			),
			array(
				'title'       => 'Career Pathways',
				'description' => 'Graduates progress into leadership roles across global corporations, research institutions, technology firms, and entrepreneurial ventures.',
				'image_id'    => 0,
				'image_url'   => '',
			),
			array(
				'title'       => 'Entry Requirements',
				'description' => 'undergraduate' === $item['type']
					? 'Successful completion of higher secondary education (or international equivalent) alongside English language proficiency.'
					: 'A recognised bachelor degree in a relevant discipline alongside English language proficiency and a statement of purpose.',
				'image_id'    => 0,
				'image_url'   => '',
			),
		);

		update_post_meta( $post_id, 'academic_year', sanitize_text_field( $item['academic_year'] ) );
		update_post_meta( $post_id, 'duration', sanitize_text_field( $item['duration'] ) );
		update_post_meta( $post_id, 'content_sections', $sections );
	}

	if ( function_exists( 'aberdeen_invalidate_programs_list_cache' ) ) {
		aberdeen_invalidate_programs_list_cache();
	}

	return array(
		'created' => $created,
		'updated' => $updated,
		'total'   => count( $samples ),
	);
}

/**
 * Register WP-CLI command: `wp aberdeen seed-programs`.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'aberdeen seed-programs',
		static function () {
			$result = aberdeen_seed_sample_programs();
			WP_CLI::success(
				sprintf(
					'Seeded %d programmes (%d created, %d updated).',
					$result['total'],
					$result['created'],
					$result['updated']
				)
			);
		}
	);
}
