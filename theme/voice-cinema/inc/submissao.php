<?php
/**
 * Formulário de submissão da Revista Voice & Science (Fluent Forms Pro).
 */
defined( 'ABSPATH' ) || exit;

const VOICE_SUB_FORM_TITLE = 'Submissão de artigo: Revista Voice & Science';

function voice_sub_form_id(): int {
	if ( ! shortcode_exists( 'fluentform' ) ) {
		return 0;
	}
	global $wpdb;
	$table = $wpdb->prefix . 'fluentform_forms';
	$id    = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE title = %s AND status = 'published' ORDER BY id DESC LIMIT 1", VOICE_SUB_FORM_TITLE ) ); // phpcs:ignore
	return (int) apply_filters( 'voice_sub_form_id', (int) $id );
}
