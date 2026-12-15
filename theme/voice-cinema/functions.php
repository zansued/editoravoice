<?php
/**
 * Funções centrais do tema Voice Cinema (Voice Editora — Campo Mourão, PR).
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/agent-ready.php';
require_once __DIR__ . '/inc/submissao.php';
require_once __DIR__ . '/inc/blog.php';

const VOICE_VERSION = '1.2.0';

function voice_publish_request_slug(): string {
	$req_path  = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$rel       = trim( (string) preg_replace( '#^' . preg_quote( rtrim( $home_path, '/' ), '#' ) . '#i', '', $req_path ), '/' );
	return in_array( $rel, [ 'publicar', 'como-funciona' ], true ) ? $rel : '';
}

function voice_is_publish_page(): bool {
	return is_page( [ 'publicar', 'como-funciona' ] ) || 'publicar' === voice_publish_request_slug();
}

add_filter( 'option_blogname', function ( $name ) {
	return is_string( $name ) ? ltrim( $name, '.' ) : $name;
} );

/** Perguntas frequentes da página /publicar/, compartilhadas entre o template e o JSON-LD. */
function voice_publish_faqs(): array {
	return [
		[
			'q' => 'Vocês publicam qualquer livro?',
			'a' => 'Cada obra passa primeiro pela nossa análise editorial. Podemos recusar projetos que fujam ao escopo da casa ou apresentem plágio, violação de direitos autorais, conteúdo ilícito ou risco ético.',
		],
		[
			'q' => 'Como funcionam os direitos autorais e o contrato?',
			'a' => 'Todas as condições — escopo, prazos, valores e direitos autorais — são definidas de forma clara em contrato antes de qualquer pagamento ou início de serviço. Quando você publica na Amazon pelo nosso modelo padrão, a conta KDP e os royalties ficam diretamente em seu nome.',
		],
		[
			'q' => 'Preciso ter título acadêmico para publicar um livro ou artigo?',
			'a' => 'Não. Não exigimos titulação acadêmica nem para livros autorais nem para submissões à Revista Voice & Science. O critério é a qualidade, a clareza e a consistência do texto.',
		],
		[
			'q' => 'Vocês usam inteligência artificial?',
			'a' => 'Seguimos o mesmo compromisso publicado na nossa revista: ferramentas digitais podem apoiar a triagem editorial e a conferência técnica de normas, sempre sob decisão humana e sem usar seus originais para treinar modelos. O livro nasce e permanece na sua voz — e, ao publicar na Amazon, orientamos a declaração obrigatória de conteúdo gerado por IA quando aplicável.',
		],
		[
			'q' => 'Quanto custa e quanto tempo leva para publicar?',
			'a' => 'Não trabalhamos com tabela cega na tela porque o esforço varia conforme extensão, estado do texto e formato desejado. Após a análise gratuita, enviamos por escrito o orçamento discriminado (custos fixos, variáveis e de terceiros), as condições de pagamento e o cronograma do seu projeto.',
		],
		[
			'q' => 'Posso ter o livro impresso?',
			'a' => 'Sim. Preparamos os arquivos tanto para impressão sob demanda (como na Amazon KDP) quanto para tiragem em gráfica. O custo gráfico de produção e envio é informado à parte no orçamento.',
		],
		[
			'q' => 'Meu livro fica em acesso aberto ou à venda?',
			'a' => 'Os dois caminhos existem e respondem a objetivos diferentes. Coletâneas institucionais e anais costumam sair em acesso aberto gratuito; obras de autor podem ser comercializadas em loja, disponibilizadas em acesso aberto ou combinar formatos — observando apenas que, se o e-book entrar no programa KDP Select (Kindle Unlimited), a Amazon exige exclusividade digital por ciclos de 90 dias.',
		],
	];
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	register_nav_menus( [
		'principal' => 'Menu principal',
		'rodape'    => 'Links do rodapé',
	] );
} );

/**
 * Registra o campo meta `voice_audio_url` na REST API do WordPress
 * para que a automação editorial salve a URL do MP3 nativamente sem HTML inline.
 */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );

	register_post_meta( 'post', 'voice_audio_url', [
		'show_in_rest'      => true,
		'single'            => true,
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'auth_callback'     => function () {
			return current_user_can( 'edit_posts' );
		},
	] );
} );

add_filter( 'litespeed_media_lazy_img_excludes', function ( $list ) {
	return array_merge( (array) $list, [ 'skip-lazy', 'vc-hero-poster', 'cena-04-portal-pagina', 'hero-poster' ] );
} );

function voice_is_blog(): bool {
	return is_home() || is_category() || is_tag() || is_date() || is_author() || is_search() || is_singular( 'post' );
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'voice-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Literata:ital,opsz,wght@0,7..72,400;0,7..72,600;1,7..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		[],
		null
	);
	wp_enqueue_style( 'voice-cinema', get_stylesheet_uri(), [ 'voice-fonts' ], VOICE_VERSION );

	if ( is_front_page() ) {
		wp_enqueue_style( 'voice-cinema-home', get_theme_file_uri( 'assets/css/home.css' ), [ 'voice-cinema' ], VOICE_VERSION );
	} elseif ( voice_is_blog() ) {
		wp_enqueue_style( 'voice-cinema-blog', get_theme_file_uri( 'assets/css/blog.css' ), [ 'voice-cinema' ], VOICE_VERSION );
	} elseif ( is_page( 'revista' ) ) {
		wp_enqueue_style( 'voice-cinema-revista', get_theme_file_uri( 'assets/css/revista.css' ), [ 'voice-cinema' ], VOICE_VERSION );
	} elseif ( voice_is_publish_page() ) {
		wp_enqueue_style( 'voice-cinema-revista', get_theme_file_uri( 'assets/css/revista.css' ), [ 'voice-cinema' ], VOICE_VERSION );
		wp_enqueue_style( 'voice-cinema-publicar', get_theme_file_uri( 'assets/css/publicar.css' ), [ 'voice-cinema-revista' ], VOICE_VERSION );
	}

	wp_enqueue_script(
		'voice-cinema-js',
		get_theme_file_uri( 'assets/js/cinema.js' ),
		[],
		VOICE_VERSION,
		[ 'strategy' => 'defer', 'in_footer' => true ]
	);
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' ];
	}
	return $urls;
}, 10, 2 );

add_filter( 'site_icon_meta_tags', '__return_empty_array' );

add_action( 'wp_head', function () {
	foreach ( [ 'instrument-serif-latin', 'instrument-serif-italic-latin' ] as $f ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( "assets/fonts/{$f}.woff2" ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	$icon_url = get_theme_file_uri( 'assets/img/logo-voice.png' );
	echo '<link rel="icon" type="image/png" href="' . esc_url( $icon_url ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $icon_url ) . '">' . "\n";
	if ( is_front_page() ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/img/hero-poster.webp' ) ) . '" as="image" type="image/webp" fetchpriority="high">' . "\n";
		echo '<meta name="description" content="Voice Editora (Campo Mourão, PR): coletâneas jurídicas, anais acadêmicos e obras de autor em acesso aberto ou edição comercial, com revisão editorial e diagramação.">' . "\n";
	} elseif ( is_page( 'revista' ) ) {
		echo '<meta name="description" content="Revista Voice &amp; Science: Ciência, Tecnologia e Sociedade. Periódico científico de acesso aberto da Voice Editora, Campo Mourão, PR.">' . "\n";
	} elseif ( voice_is_publish_page() ) {
		echo '<meta name="description" content="Como publicar na Voice Editora (Campo Mourão, PR): análise gratuita do original, revisão por equipe própria, diagramação, ISBN, acesso aberto e publicação na Amazon KDP.">' . "\n";
		if ( ! get_queried_object_id() ) {
			echo '<link rel="canonical" href="' . esc_url( home_url( '/publicar/' ) ) . '">' . "\n";
		}
	}
}, 1 );

/** Menu principal limpo caso não haja menu customizado no painel. */
function voice_menu_fallback(): void {
	$items = [
		home_url( '/#catalogo' )                => 'Catálogo',
		'https://autores.editoravoice.com.br/'  => 'Clube de Autores',
		home_url( '/revista/' )                 => 'Revista',
		home_url( '/blog/' )                    => 'Blog',
		home_url( '/publicar/' )                => 'Publicar',
		home_url( '/#contato' )                 => 'Contato',
	];
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		$current = ( 'Revista' === $label && is_page( 'revista' ) )
			|| ( 'Blog' === $label && voice_is_blog() )
			|| ( 'Publicar' === $label && voice_is_publish_page() );
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul>';
}

function voice_footer_fallback(): void {
	$items = [
		'/politica-editorial/'       => 'Política editorial',
		'/politica-de-etica/'        => 'Política de ética',
		'/politicas-de-privacidade/' => 'Privacidade',
		'/termos-de-uso/'            => 'Termos de uso',
	];
	echo '<ul class="vc-footer__links">';
	foreach ( $items as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
	}
	foreach ( voice_footer_extra_links() as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

function voice_todo( string $text ): string {
	return current_user_can( 'edit_pages' ) ? ' <mark class="todo">' . esc_html( $text ) . '</mark>' : '';
}

/** Renderiza o player nativo de áudio do artigo (sem jargão técnico). */
function voice_render_audio_player( string $audio_url, string $title ): void {
	if ( ! $audio_url ) {
		return;
	}
	?>
	<div class="vc-audio-wrap">
		<div class="vc-audio" data-vc-audio role="region" aria-label="Ouvir este artigo">
			<audio preload="metadata" data-vc-audio-el src="<?php echo esc_url( $audio_url ); ?>"></audio>
			<button class="vc-audio-play" type="button" data-vc-audio-toggle aria-label="Reproduzir ou pausar áudio do artigo" aria-pressed="false">
				<svg class="vc-ico-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
				<svg class="vc-ico-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
			</button>
			<div class="vc-audio-body">
				<div class="vc-audio-top">
					<div class="vc-audio-meta">
						<span class="vc-audio-badge">
							<span class="vc-audio-eq" aria-hidden="true"><span></span><span></span><span></span><span></span></span>
							Ouvir este artigo
						</span>
						<span class="vc-audio-title"><?php echo esc_html( $title ); ?></span>
					</div>
					<div class="vc-audio-time tabular" aria-live="off">
						<span data-vc-audio-cur>0:00</span><span class="vc-audio-sep">/</span><span data-vc-audio-dur>0:00</span>
					</div>
				</div>
				<div class="vc-audio-track">
					<input class="vc-audio-seek" type="range" min="0" max="1000" value="0" step="1" data-vc-audio-seek aria-label="Progresso do áudio">
					<span class="vc-audio-fill" data-vc-audio-fill aria-hidden="true"></span>
				</div>
			</div>
			<div class="vc-audio-controls">
				<button class="vc-audio-btn" type="button" data-vc-audio-skip="-15" aria-label="Voltar 15 segundos">-15s</button>
				<button class="vc-audio-btn" type="button" data-vc-audio-skip="15" aria-label="Avançar 15 segundos">+15s</button>
				<button class="vc-audio-btn" type="button" data-vc-audio-speed aria-label="Alterar velocidade">1.0x</button>
			</div>
		</div>
	</div>
	<?php
}

/* ---------------------------------------------------------------------------
 * Transição limpa do site anterior (Elementor) sem mexer no banco de dados.
 * --------------------------------------------------------------------------- */
function voice_legacy_redirects(): array {
	return [
		'sobre-a-revista'                   => '/revista/',
		'anteriores'                        => '/revista/#edicoes',
		'formulario-de-submissao-de-artigo' => '/revista/#submissao',
		'sobre-a-editora'                   => '/#sobre',
		'home-2'                            => '/',
	];
}

add_action( 'wp', function () {
	if ( ! is_404() ) {
		return;
	}
	$slug = voice_publish_request_slug();
	if ( 'como-funciona' === $slug ) {
		wp_safe_redirect( home_url( '/publicar/' ), 301 );
		exit;
	}
	if ( 'publicar' === $slug ) {
		global $wp_query;
		$wp_query->is_404      = false;
		$wp_query->is_page     = true;
		$wp_query->is_singular = true;
		status_header( 200 );
	}
}, 1 );

add_filter( 'document_title_parts', function ( array $parts ): array {
	if ( voice_is_publish_page() && ! get_queried_object_id() ) {
		$parts['title'] = 'Publicar com a Voice';
	}
	return $parts;
} );

add_action( 'template_redirect', function () {
	if ( ! is_page() ) {
		return;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$map  = voice_legacy_redirects();
	if ( isset( $map[ $slug ] ) && ! is_front_page() ) {
		wp_safe_redirect( home_url( $map[ $slug ] ), 301 );
		exit;
	}
} );

add_filter( 'template_include', function ( $template ) {
	if ( is_front_page() ) {
		return get_theme_file_path( 'front-page.php' );
	}
	if ( is_page( 'revista' ) ) {
		return get_theme_file_path( 'page-revista.php' );
	}
	if ( voice_is_publish_page() ) {
		return get_theme_file_path( 'page-publicar.php' );
	}
	return $template;
}, PHP_INT_MAX );

add_filter( 'rest_prepare_page', function ( $response, $post ) {
	$replaced = array_merge( [ 'revista', 'publicar', 'como-funciona' ], array_keys( voice_legacy_redirects() ) );
	if ( in_array( $post->post_name, $replaced, true ) || (int) $post->ID === (int) get_option( 'page_on_front' ) ) {
		$data = $response->get_data();
		foreach ( [ 'content', 'excerpt' ] as $k ) {
			if ( isset( $data[ $k ] ) ) {
				$data[ $k ]['rendered'] = '';
			}
		}
		$response->set_data( $data );
	}
	return $response;
}, 10, 2 );

add_action( 'wp_enqueue_scripts', function () {
	global $wp_styles;
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( preg_match( '/^(elementor-(frontend|post-\d+|gf-local-.+|icons.*)|e-animation.*|base-(desktop|mobile)|dce-.+|font-awesome-.+)$/', $handle ) ) {
			wp_dequeue_style( $handle );
		}
	}
}, 9999 );
