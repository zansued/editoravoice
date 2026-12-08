<?php
/**
 * Dados para buscadores e agentes de IA: JSON-LD, lastmod no sitemap,
 * Content-Signal no robots.txt e links de Sobre/Contato no rodapé.
 * Só dados que já aparecem no site (ver docs/DECISIONS.md, D1).
 */
defined( 'ABSPATH' ) || exit;

/**
 * Perfis oficiais da Voice Editora em redes e diretórios (sameAs).
 * Preencher só com endereços confirmados pelo Guilherme. Vazio = não publica sameAs.
 */
function voice_same_as(): array {
	return [];
}

/**
 * Como o conteúdo pode ser usado por sistemas automatizados (contentsignals.org).
 * search: aparecer em buscadores; ai-input: ser usado em respostas de IA com o site como fonte;
 * ai-train: treinar modelos. Confirmado pelo Guilherme em 2026-12-08.
 */
const VOICE_CONTENT_SIGNAL = 'search=yes, ai-input=yes, ai-train=no';

function voice_org_id(): string {
	return home_url( '/#organizacao' );
}

function voice_org_node(): array {
	$org = [
		'@type'        => 'Organization',
		'@id'          => voice_org_id(),
		'name'         => 'Voice Editora',
		'url'          => home_url( '/' ),
		'logo'         => get_theme_file_uri( 'assets/img/logo-voice.png' ),
		'description'  => 'Editora independente que publica anais de eventos, coletâneas jurídicas e livros de autores, com revisão, diagramação e publicação digital de acesso aberto.',
		'email'        => 'contato@editoravoice.com.br',
		'telephone'    => '+55-44-99992-0995',
		'founder'      => [ '@type' => 'Person', 'name' => 'Guilherme Zanini de Sá' ],
		'contactPoint' => [
			'@type'             => 'ContactPoint',
			'contactType'       => 'customer support',
			'email'             => 'contato@editoravoice.com.br',
			'telephone'         => '+55-44-99992-0995',
			'availableLanguage' => 'pt-BR',
			'hoursAvailable'    => [
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ],
				'opens'     => '09:00',
				'closes'    => '18:00',
			],
		],
	];
	$same = voice_same_as();
	if ( $same ) {
		$org['sameAs'] = array_values( $same );
	}
	return $org;
}

function voice_book_node( array $b ): array {
	$node = [
		'@type'         => 'Book',
		'@id'           => home_url( '/#obra-' . $b['id'] ),
		'name'          => $b['title'],
		'url'           => $b['pdf'] ?: home_url( '/#obra-' . $b['id'] ),
		'image'         => voice_cover_url( $b['id'] ),
		'numberOfPages' => (int) $b['pages'],
		'datePublished' => (string) $b['year'],
		'inLanguage'    => 'pt-BR',
		'publisher'     => [ '@id' => voice_org_id() ],
		'description'   => $b['credit'] . '. ' . $b['house'] . '.',
	];
	if ( ! empty( $b['isbn'] ) ) {
		$node['isbn'] = $b['isbn'];
	}
	if ( $b['pdf'] ) {
		$node['bookFormat']          = 'https://schema.org/EBook';
		$node['isAccessibleForFree'] = true;
	}
	return $node;
}

function voice_jsonld_graph(): array {
	$graph = [
		voice_org_node(),
		[
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#site' ),
			'name'       => 'Voice Editora',
			'url'        => home_url( '/' ),
			'inLanguage' => 'pt-BR',
			'publisher'  => [ '@id' => voice_org_id() ],
		],
	];

	if ( is_front_page() ) {
		$books = voice_catalog();
		foreach ( $books as $b ) {
			$graph[] = voice_book_node( $b );
		}
		$graph[] = [
			'@type'           => 'ItemList',
			'@id'             => home_url( '/#catalogo' ),
			'name'            => 'Catálogo da Voice Editora',
			'numberOfItems'   => count( $books ),
			'itemListElement' => array_map(
				fn( $b, $i ) => [ '@type' => 'ListItem', 'position' => $i + 1, 'item' => [ '@id' => home_url( '/#obra-' . $b['id'] ) ] ],
				$books,
				array_keys( $books )
			),
		];
	} elseif ( is_page( 'revista' ) ) {
		$graph[] = [
			'@type'               => 'Periodical',
			'@id'                 => home_url( '/revista/#periodico' ),
			'name'                => 'Revista Voice & Science: Ciência, Tecnologia e Sociedade',
			'url'                 => home_url( '/revista/' ),
			'inLanguage'          => 'pt-BR',
			'isAccessibleForFree' => true,
			'publisher'           => [ '@id' => voice_org_id() ],
		];
	} elseif ( is_singular( 'post' ) ) {
		$graph[] = [
			'@type'         => 'BlogPosting',
			'@id'           => get_permalink() . '#artigo',
			'headline'      => wp_strip_all_tags( get_the_title() ),
			'url'           => get_permalink(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'inLanguage'    => 'pt-BR',
			'publisher'     => [ '@id' => voice_org_id() ],
			'isPartOf'      => [ '@id' => home_url( '/#site' ) ],
		];
	}

	return [ '@context' => 'https://schema.org', '@graph' => $graph ];
}

add_action( 'wp_head', function () {
	if ( is_admin() || is_404() ) {
		return;
	}
	$json = wp_json_encode( voice_jsonld_graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG );
	if ( $json ) {
		echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
	}
}, 5 );

/** Data da última alteração de cada página e post no sitemap do WordPress. */
add_filter( 'wp_sitemaps_posts_entry', function ( $entry, $post ) {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

/** Content-Signal no robots.txt virtual do WordPress, dentro do grupo "User-agent: *". */
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public || false !== stripos( $output, 'Content-Signal:' ) ) {
		return $output;
	}
	$line = 'Content-Signal: ' . VOICE_CONTENT_SIGNAL;
	if ( preg_match( '/^User-agent:\s*\*\s*$/mi', $output ) ) {
		return preg_replace( '/^(User-agent:\s*\*\s*)$/mi', "$1\n" . $line, $output, 1 );
	}
	return "User-agent: *\n" . $line . "\n\n" . $output;
}, 20, 2 );

/** Sobre e Contato no rodapé, também quando houver menu atribuído no painel. */
function voice_footer_extra_links(): array {
	return [
		home_url( '/#sobre' )   => 'Sobre a Voice',
		home_url( '/#contato' ) => 'Contato',
	];
}

add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( 'rodape' !== ( $args->theme_location ?? '' ) ) {
		return $items;
	}
	foreach ( voice_footer_extra_links() as $url => $label ) {
		$items .= sprintf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	return $items;
}, 10, 2 );
