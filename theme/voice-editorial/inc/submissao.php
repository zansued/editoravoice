<?php
/**
 * Formulário de submissão da revista (D11): feito no Fluent Forms Pro, que tem campo de upload.
 * O tema só encontra o formulário pelo título e o mostra em /revista/#submissao.
 * Enquanto ele não existir (ou o Fluent Forms estiver desativado), a página mostra o envio por e-mail.
 * Receita do formulário: docs/formulario-submissao.md.
 */
defined( 'ABSPATH' ) || exit;

const VOICE_SUB_FORM_TITLE = 'Submissão de artigo: Revista Voice & Science';

/** Id do formulário publicado com o título acima, ou 0. */
function voice_sub_form_id(): int {
	if ( ! shortcode_exists( 'fluentform' ) ) {
		return 0;
	}
	global $wpdb;
	$table = $wpdb->prefix . 'fluentform_forms';
	$id    = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE title = %s AND status = 'published' ORDER BY id DESC LIMIT 1", VOICE_SUB_FORM_TITLE ) ); // phpcs:ignore
	return (int) apply_filters( 'voice_sub_form_id', (int) $id );
}
