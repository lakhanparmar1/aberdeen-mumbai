<?php
/**
 * Reusable click-tracking payload and HTML attribute helpers.
 *
 * @package Aberdeen_Mumbai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a standardized click-tracking payload array.
 *
 * Matches the required data-track schema:
 * - For links:   { type: "click", event: "link",   link:   { label }, content_data: { sectionName, uiComponent } }
 * - For buttons: { type: "click", event: "button", button: { label }, content_data: { sectionName, uiComponent } }
 *
 * @param string $event     Event type ('link' or 'button').
 * @param string $label     Short slug label describing the element.
 * @param string $section   Section name identifier (e.g. 'programme-overview').
 * @param string $component UI component identifier (e.g. 'componentLink', 'componentButton', 'componentCard').
 * @return array<string, mixed>
 */
function program_track_payload( $event, $label, $section, $component ) {
	$event     = ( 'button' === $event ) ? 'button' : 'link';
	$label     = sanitize_title( (string) $label );
	$section   = sanitize_text_field( (string) $section );
	$component = sanitize_text_field( (string) $component );

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $label,
		),
		'content_data' => array(
			'sectionName' => $section,
			'uiComponent' => $component,
		),
	);
}

/**
 * Build an escaped data-track HTML attribute string.
 *
 * Use directly inside an opening HTML tag:
 * `<a href="..." <?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>>`
 *
 * @param string $event     Event type ('link' or 'button').
 * @param string $label     Short slug label describing the element.
 * @param string $section   Section name identifier.
 * @param string $component UI component identifier.
 * @return string Escaped data-track="..." attribute string.
 */
function program_track_attr( $event, $label, $section, $component ) {
	$payload = program_track_payload( $event, $label, $section, $component );
	return 'data-track="' . esc_attr( wp_json_encode( $payload ) ) . '"';
}
