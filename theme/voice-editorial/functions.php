<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/agent-ready.php';
require_once __DIR__ . '/inc/submissao.php';
require_once __DIR__ . '/inc/blog.php';

const VOICE_VERSION = '0.6.0';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	register_nav_menus( [
		'principal' => 'Menu principal',
		'rodape'    => 'Links do rodapé',
	] );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'voice-fonts', 'https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,300..700;1,7..72,300..600&family=Public+Sans:wght@400;500;600&display=swap', [], null );
	wp_enqueue_style( 'voice', get_stylesheet_uri(), [ 'voice-fonts' ], VOICE_VERSION );
	if ( is_front_page() ) {
		// Home tipográfica (D7). As fontes Archivo e Instrument Serif são do próprio tema.
		wp_enqueue_style( 'voice-home', get_theme_file_uri( 'assets/css/home.css' ), [ 'voice' ], VOICE_VERSION );
		// Vida (0.5.0): capas reais, estante 3D e movimento. O JS só acrescenta animação; sem ele a página fica completa.
		wp_enqueue_style( 'voice-vida', get_theme_file_uri( 'assets/css/vida.css' ), [ 'voice-home' ], VOICE_VERSION );
		wp_enqueue_script( 'voice-vida', get_theme_file_uri( 'assets/js/vida.js' ), [], VOICE_VERSION, [ 'strategy' => 'defer', 'in_footer' => true ] );
	} elseif ( voice_is_blog() ) {
		// Blog na mesma identidade (D13): tokens e painéis de home.css, mais blog.css.
		wp_enqueue_style( 'voice-home', get_theme_file_uri( 'assets/css/home.css' ), [ 'voice' ], VOICE_VERSION );
		wp_enqueue_style( 'voice-blog', get_theme_file_uri( 'assets/css/blog.css' ), [ 'voice-home' ], VOICE_VERSION );
	} elseif ( is_page( 'revista' ) ) {
		// Revista na mesma identidade (D9): reaproveita os tokens e painéis de home.css.
		wp_enqueue_style( 'voice-home', get_theme_file_uri( 'assets/css/home.css' ), [ 'voice' ], VOICE_VERSION );
		wp_enqueue_style( 'voice-revista', get_theme_file_uri( 'assets/css/revista.css' ), [ 'voice-home' ], VOICE_VERSION );
	}
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' ];
	}
	return $urls;
}, 10, 2 );

add_action( 'wp_head', function () {
	// Pré-carrega as fontes do título da home, para evitar a troca visível de fonte.
	if ( voice_is_typographic() ) {
		foreach ( [ 'archivo-latin', 'instrument-serif-italic-latin' ] as $f ) {
			echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( "assets/fonts/{$f}.woff2" ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	}
	if ( is_front_page() ) {
		// Liga o movimento antes da pintura (evita piscar). Se vida.js não carregar em 4 s, desliga e mostra tudo parado.
		echo "<script>document.documentElement.classList.add('vt-js');setTimeout(function(){if(!window.vtVida)document.documentElement.classList.remove('vt-js')},4000);</script>\n";
	}
	echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/logo-voice.png' ) ) . '">' . "\n";
	if ( is_front_page() ) {
		echo '<meta name="description" content="A Voice Editora publica anais de eventos, coletâneas jurídicas e livros de autores, com revisão, diagramação e publicação digital.">' . "\n";
	} elseif ( is_page( 'revista' ) ) {
		echo '<meta name="description" content="Revista Voice &amp; Science: Ciência, Tecnologia e Sociedade. Periódico anual de acesso aberto da Voice Editora, em formação.">' . "\n";
	}
}, 1 );

/** Páginas já redesenhadas na identidade tipográfica (D7, D9). */
function voice_is_typographic(): bool {
	return is_front_page() || is_page( 'revista' ) || voice_is_blog();
}

/** Páginas do blog: lista, categorias, tags, datas, busca e posts (D13). */
function voice_is_blog(): bool {
	return is_home() || is_category() || is_tag() || is_date() || is_author() || is_search() || is_singular( 'post' );
}

add_filter( 'body_class', function ( array $classes ): array {
	if ( voice_is_typographic() ) {
		$classes[] = 'is-vt';
	}
	return $classes;
} );

/** Menu de fallback enquanto nenhum menu for atribuído no painel. */
function voice_menu_fallback(): void {
	$items = [
		home_url( '/#catalogo' )     => 'Catálogo',
		home_url( '/revista/' )      => 'Revista',
		home_url( '/#instituicoes' ) => 'Para instituições',
		home_url( '/blog/' )         => 'Blog',
		home_url( '/#contato' )      => 'Contato',
	];
	echo '<ul class="nav">';
	foreach ( $items as $url => $label ) {
		$current = ( 'Revista' === $label && is_page( 'revista' ) ) || ( 'Blog' === $label && voice_is_blog() );
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul>';
}

function voice_footer_fallback(): void {
	$items = [
		'/politica-editorial/'    => 'Política editorial',
		'/politica-de-etica/'     => 'Política de ética',
		'/politicas-de-privacidade/' => 'Privacidade',
		'/termos-de-uso/'         => 'Termos de uso',
	];
	echo '<ul class="footer__links">';
	foreach ( $items as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
	}
	foreach ( voice_footer_extra_links() as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Pendência editorial: visível só para quem edita o site, nunca para o público.
 * Remover cada chamada assim que o editor confirmar o dado.
 */
function voice_todo( string $text ): string {
	return current_user_can( 'edit_pages' ) ? ' <mark class="todo">' . esc_html( $text ) . '</mark>' : '';
}

/** Desliga o excesso do Elementor/emoji nas páginas que este tema controla. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );

/*
 * ---------------------------------------------------------------------------
 * Transição do site antigo (Elementor) sem alterar o banco de dados.
 * Tudo abaixo é desfeito automaticamente ao reativar o tema anterior.
 * Ver docs/DEPLOY.md.
 * ---------------------------------------------------------------------------
 */

/** Páginas antigas com conteúdo inventado: redirecionadas, nunca exibidas. */
function voice_legacy_redirects(): array {
	return [
		'sobre-a-revista'                   => '/revista/',
		'anteriores'                        => '/revista/#edicoes',
		'formulario-de-submissao-de-artigo' => '/revista/#submissao',
		'sobre-a-editora'                   => '/#sobre',
		'home-2'                            => '/',
	];
}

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

/**
 * As páginas Início e Revista usam o modelo "Elementor Canvas", que ignora o tema.
 * Este filtro roda por último e garante os templates deste tema nelas.
 */
add_filter( 'template_include', function ( $template ) {
	if ( is_front_page() ) {
		return get_theme_file_path( 'front-page.php' );
	}
	if ( is_page( 'revista' ) ) {
		return get_theme_file_path( 'page-revista.php' );
	}
	return $template;
}, PHP_INT_MAX );

/** Não expõe pela API pública o conteúdo antigo das páginas que o tema substitui. */
add_filter( 'rest_prepare_page', function ( $response, $post ) {
	$replaced = array_merge( [ 'revista' ], array_keys( voice_legacy_redirects() ) );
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

/**
 * O conteúdo antigo (políticas, posts) foi montado no Elementor. O tema renderiza
 * esse HTML com a própria tipografia; os estilos visuais do Elementor e do
 * Dynamic Content saem para não sobrescrever fontes e espaçamentos.
 */
add_action( 'wp_enqueue_scripts', function () {
	global $wp_styles;
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( preg_match( '/^(elementor-(frontend|post-\d+|gf-local-.+|icons.*)|e-animation.*|base-(desktop|mobile)|dce-.+|font-awesome-.+)$/', $handle ) ) {
			wp_dequeue_style( $handle );
		}
	}
}, 9999 );
