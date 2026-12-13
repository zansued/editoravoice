<?php
/**
 * Dados estruturados (JSON-LD), lastmod no sitemap e Content-Signal no robots.txt.
 */
defined( 'ABSPATH' ) || exit;

function voice_same_as(): array {
	return [];
}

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
		'description'  => 'Editora independente sediada em Campo Mourão, PR, dedicada a coletâneas jurídicas, anais de eventos acadêmicos e livros autorais em acesso aberto ou publicação comercial.',
		'email'        => 'contato@editoravoice.com.br',
		'telephone'    => '+55-44-99992-0995',
		'founder'      => [ '@type' => 'Person', 'name' => 'Guilherme Zanini de Sá' ],
		'address'      => [
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Campo Mourão',
			'addressRegion'   => 'PR',
			'addressCountry'  => 'BR',
		],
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
	} elseif ( voice_is_publish_page() ) {
		$pub_url = get_permalink() ?: home_url( '/publicar/' );
		$graph[] = [
			'@type'      => 'FAQPage',
			'@id'        => $pub_url . '#faq',
			'url'        => $pub_url,
			'name'       => 'Publicar com a Voice Editora — Perguntas frequentes',
			'inLanguage' => 'pt-BR',
			'isPartOf'   => [ '@id' => home_url( '/#site' ) ],
			'publisher'  => [ '@id' => voice_org_id() ],
			'mainEntity' => array_map(
				fn( $item ) => [
					'@type'          => 'Question',
					'name'           => $item['q'],
					'acceptedAnswer' => [
						'@type' => 'Answer',
						'text'  => $item['a'],
					],
				],
				voice_publish_faqs()
			),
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

add_filter( 'wp_sitemaps_posts_entry', function ( $entry, $post ) {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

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

function voice_footer_extra_links(): array {
	return [
		home_url( '/#sobre' )   => 'Sobre',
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
