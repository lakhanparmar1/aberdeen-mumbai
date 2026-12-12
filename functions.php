<?php
/**
 * Theme bootstrap and modular loader for Aberdeen Mumbai.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_THEME_VERSION', '1.0.0' );
define( 'ABERDEEN_THEME_DIR', get_template_directory() );
define( 'ABERDEEN_THEME_URI', get_template_directory_uri() );

/**
 * Load theme modules from inc/.
 *
 * Ordered explicitly so dependencies (setup, CPT/taxonomy, helpers)
 * are available before modules added in subsequent feature branches.
 */
$aberdeen_modules = array(
	'inc/setup.php',
	'inc/cpt-program.php',
	'inc/post-meta.php',
	'inc/tracking.php',
	'inc/rest-api.php',
	'inc/schema.php',
	'inc/seeder.php',
);

foreach ( $aberdeen_modules as $aberdeen_module ) {
	$aberdeen_path = ABERDEEN_THEME_DIR . '/' . $aberdeen_module;
	if ( file_exists( $aberdeen_path ) ) {
		require_once $aberdeen_path;
	}
}
