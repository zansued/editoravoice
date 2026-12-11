<?php
/**
 * Funções centrais do tema Voice Cinema (Editora Voice — Campo Mourão, PR).
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/agent-ready.php';
require_once __DIR__ . '/inc/submissao.php';
require_once __DIR__ . '/inc/blog.php';

const VOICE_VERSION = '1.1.3';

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
		echo '<meta name="description" content="Editora Voice (Campo Mourão, PR): coletâneas jurídicas, anais acadêmicos e obras de autor com revisão editorial, diagramação e acesso aberto.">' . "\n";
	} elseif ( is_page( 'revista' ) ) {
		echo '<meta name="description" content="Revista Voice &amp; Science: Ciência, Tecnologia e Sociedade. Periódico científico de acesso aberto da Editora Voice, Campo Mourão, PR.">' . "\n";
	}
}, 1 );

/** Menu principal limpo caso não haja menu customizado no painel. */
function voice_menu_fallback(): void {
	$items = [
		home_url( '/#catalogo' )  => 'Catálogo',
		home_url( '/revista/' )   => 'Revista',
		home_url( '/blog/' )      => 'Blog',
		home_url( '/#publicar' )  => 'Publicar',
		home_url( '/#contato' )   => 'Contato',
	];
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		$current = ( 'Revista' === $label && is_page( 'revista' ) ) || ( 'Blog' === $label && voice_is_blog() );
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
	return $template;
}, PHP_INT_MAX );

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

add_action( 'wp_enqueue_scripts', function () {
	global $wp_styles;
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( preg_match( '/^(elementor-(frontend|post-\d+|gf-local-.+|icons.*)|e-animation.*|base-(desktop|mobile)|dce-.+|font-awesome-.+)$/', $handle ) ) {
			wp_dequeue_style( $handle );
		}
	}
}, 9999 );
