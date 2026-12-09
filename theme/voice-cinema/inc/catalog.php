<?php
/**
 * Catálogo real da Editora Voice.
 * Fonte única das obras publicadas, com PDFs, ISBNs e capas locais (.webp).
 */
defined( 'ABSPATH' ) || exit;

function voice_catalog(): array {
	$up = 'https://editoravoice.com.br/wp-content/uploads/';
	return [
		[
			'id'     => 'direito-em-perspectiva-2026',
			'type'   => 'Coletânea',
			'spine'  => 'Direito em Perspectiva',
			'bg'     => '#13263b',
			'fg'     => '#d4a95a',
			'year'   => 2026,
			'pages'  => 135,
			'title'  => 'Direito em Perspectiva: estudos jurídicos contemporâneos',
			'credit' => 'Organização de Angélica Ferreira Rosa e Tais Zanini de Sá',
			'house'  => 'Uningá',
			'isbn'   => '978-65-02-43978-4',
			'pdf'    => $up . '2026/12/Direito-em-Perspectiva-2026-Uninga.pdf',
		],
		[
			'id'     => 'conjuri-2024-congresso',
			'type'   => 'Anais',
			'spine'  => 'XVI Conjuri',
			'bg'     => '#141414',
			'fg'     => '#c9a45c',
			'year'   => 2024,
			'pages'  => 768,
			'title'  => 'XVI Conjuri: Congresso Jurídico Integrado',
			'credit' => 'Coordenação de Ezequiel Anderson Junior, Joaquim Pedro de Oliveira Volante e Marice Taques Pereira',
			'house'  => 'OAB Subseção Maringá',
			'isbn'   => '978-85-68016-29-9',
			'pdf'    => $up . '2024/12/XVI-Conjuri-2024-OAB-Maringa.pdf',
		],
		[
			'id'     => 'conjuri-2024-anais',
			'type'   => 'Anais',
			'spine'  => 'Anais do XVI Conjuri',
			'bg'     => '#1c1c1b',
			'fg'     => '#c9a45c',
			'year'   => 2024,
			'pages'  => 206,
			'title'  => 'Anais do XVI Conjuri',
			'credit' => 'Coordenação de Ezequiel Anderson Junior',
			'house'  => 'OAB Subseção Maringá',
			'pdf'    => $up . '2024/11/XVI-CONJURI-OAB-2024.pdf',
		],
		[
			'id'     => 'coletanea-faculdade-maringa-2024',
			'type'   => 'Coletânea',
			'spine'  => 'Coletânea Jurídica',
			'bg'     => '#1e5b42',
			'fg'     => '#e8f3ec',
			'year'   => 2024,
			'pages'  => 355,
			'title'  => 'Coletânea Jurídica',
			'credit' => 'Organização de Débora Goeldner Pereira Oliveira e Tais Zanini de Sá',
			'house'  => 'Faculdade Maringá',
			'isbn'   => '978-65-01-09467-0',
			'pdf'    => $up . '2024/11/COLETANEA-Juridica-Faculdade-Maringa-2024.pdf',
		],
		[
			'id'     => 'coletanea-tcc-uninga-2024',
			'type'   => 'Coletânea',
			'spine'  => 'Coletânea de Conclusão de Curso',
			'bg'     => '#16140a',
			'fg'     => '#c8a46a',
			'year'   => 2024,
			'pages'  => 185,
			'title'  => 'Coletânea Jurídica de Conclusão de Curso',
			'credit' => 'Organização de Angélica Ferreira Rosa e outros nove docentes',
			'house'  => 'Uningá',
			'pdf'    => $up . '2024/11/Coletanea-Juridica-de-Conclusao-de-Curso-Uninga-2024.pdf',
		],
		[
			'id'     => 'simposio-faculdade-maringa-2023',
			'type'   => 'Anais',
			'spine'  => 'XXV Simpósio Jurídico',
			'bg'     => '#54514e',
			'fg'     => '#9be27a',
			'year'   => 2023,
			'pages'  => 321,
			'title'  => 'Anais do XXV Simpósio Jurídico: entre reformas e desafios',
			'credit' => 'Coordenação de Fernando Rodrigues de Almeida',
			'house'  => 'Faculdade Maringá',
			'pdf'    => $up . '2024/11/Anais-do-XXV-Simposio-Juridico-Faculdade-Maringa-2023.pdf',
		],
		[
			'id'     => 'coletanea-civil-2023',
			'type'   => 'Coletânea',
			'spine'  => 'Coletânea Jurídica I',
			'bg'     => '#1a4638',
			'fg'     => '#e8f3ec',
			'year'   => 2023,
			'pages'  => 378,
			'title'  => 'Coletânea Jurídica I: Direito Civil e Processual Civil',
			'credit' => 'Organização de Amaury Antônio Meller Filho, Debora Goeldner Pereira Oliveira e Tais Zanini de Sá',
			'house'  => 'Faculdade Maringá',
			'pdf'    => $up . '2024/11/COLETANEA-JURIDICA-I-DIREITO-CIVIL-E-PROCESSUAL-CIVIL-2023.pdf',
		],
		[
			'id'     => 'jornada-uninga-2023',
			'type'   => 'Anais',
			'spine'  => 'Jornada de Direito',
			'bg'     => '#22234a',
			'fg'     => '#e6e7ff',
			'year'   => 2023,
			'pages'  => 148,
			'title'  => 'Anais da Jornada Acadêmica do Curso de Direito',
			'credit' => 'Artigos e resumos expandidos',
			'house'  => 'Uningá',
			'isbn'   => '978-65-00-85897-6',
			'pdf'    => $up . '2024/11/ANAIS-DA-JORNADA-DE-DIREITO-UNINGA-2023.pdf',
		],
		[
			'id'     => 'pnl-2023',
			'type'   => 'Obra de autor',
			'spine'  => 'PNL',
			'bg'     => '#016231',
			'fg'     => '#f3f7ee',
			'year'   => 2023,
			'pages'  => 34,
			'title'  => 'Programação Neurolinguística: 20 scripts para a autoestima e o amor-próprio',
			'credit' => 'Guilherme Zanini de Sá',
			'house'  => 'Obra de autor',
			'pdf'    => $up . '2024/11/Ebook-Programacao-Neurolinguistica-1-1.pdf',
		],
	];
}

function voice_cover_url( string $id ): string {
	return get_theme_file_uri( "assets/covers/{$id}.webp" );
}

function voice_pages_fmt( int $n ): string {
	return number_format_i18n( $n );
}

/**
 * Emite um gatilho oculto do plugin dFlip Pro (3D Flipbook Lightbox) para um PDF do catálogo.
 * Usa IDs puramente alfanuméricos (sem hífen) porque o dFlip gera `window.df_option_<id>`.
 */
function voice_render_dflip_trigger( string $short_id, string $pdf_url, string $title, string $slug = '' ): void {
	if ( ! $pdf_url || ! shortcode_exists( 'dflip' ) ) {
		return;
	}
	$clean_id = preg_replace( '/[^a-z0-9]/', '', strtolower( $short_id ) );
	$sc       = sprintf(
		'[dflip id="%s" source="%s" type="link" webgl="true" slug="%s"]%s[/dflip]',
		esc_attr( $clean_id ),
		esc_url( $pdf_url ),
		esc_attr( $slug ?: $clean_id ),
		esc_html( $title )
	);
	echo do_shortcode( $sc ); // phpcs:ignore
}
