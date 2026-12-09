<?php
/**
 * Funções do Blog, categorias, tempo de leitura e áudio nativo.
 */
defined( 'ABSPATH' ) || exit;

/** Minutos de leitura, a 200 palavras por minuto. */
function voice_reading_time( ?int $post_id = null ): int {
	$raw   = (string) get_post_field( 'post_content', $post_id ?? get_the_ID() );
	// Remove eventual player HTML antigo antes de contar palavras.
	$raw   = preg_replace( '/<div class="vb-audio-player"[\s\S]*?<\/script>\s*<\/div>/i', '', $raw );
	$text  = wp_strip_all_tags( (string) $raw );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) round( $words / 200 ) );
}

/**
 * Primeira categoria editorial do post.
 * Corrigido: inclui Escrita e Autoria (mesmo sendo a default_category do WP),
 * ignorando apenas a slug legada "featured".
 */
function voice_post_category( ?int $post_id = null ): ?WP_Term {
	$cats = get_the_category( $post_id ?? get_the_ID() );
	if ( empty( $cats ) ) {
		return null;
	}
	$fallback = null;
	foreach ( $cats as $cat ) {
		if ( 'featured' === $cat->slug ) {
			continue;
		}
		if ( (int) $cat->term_id !== (int) get_option( 'default_category' ) ) {
			return $cat;
		}
		if ( null === $fallback ) {
			$fallback = $cat;
		}
	}
	return $fallback;
}

/** Categorias com posts publicados, ordenadas por volume. */
function voice_blog_categories(): array {
	return array_values( array_filter(
		get_categories( [ 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ] ),
		fn( $c ) => 'featured' !== $c->slug
	) );
}

/** Obra do catálogo relacionada ao tema do post ("Da estante da Voice"). */
function voice_book_for_post( int $post_id ): array {
	$books = voice_catalog();
	$cat   = voice_post_category( $post_id );
	if ( $cat && preg_match( '/direito|legisla|autora|jurid/i', $cat->slug . ' ' . $cat->name ) ) {
		$books = array_values( array_filter( $books, fn( $b ) => 'Obra de autor' !== ( $b['type'] ?? '' ) ) );
	}
	return $books[ $post_id % count( $books ) ];
}

/** Etiqueta com a categoria e o link. */
function voice_cat_tag( ?WP_Term $cat, string $class = 'vc-cat-pill' ): string {
	if ( ! $cat ) {
		return '';
	}
	return sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( get_category_link( $cat ) ), esc_html( $cat->name ) );
}

/**
 * Retorna a URL do áudio MP3 do post (prioriza post meta `voice_audio_url`
 * e faz fallback seguro se houver um `<audio src="...mp3">` legado no conteúdo).
 */
function voice_post_audio_url( ?int $post_id = null ): string {
	$id  = $post_id ?? (int) get_the_ID();
	$url = trim( (string) get_post_meta( $id, 'voice_audio_url', true ) );
	if ( $url && preg_match( '/\.mp3(\?|$)/i', $url ) ) {
		return $url;
	}
	$raw = (string) get_post_field( 'post_content', $id );
	if ( preg_match( '/<audio[^>]+src=["\']([^"\']+\.mp3(?:\?[^"\']*)?)["\']/i', $raw, $m ) ) {
		return html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
	}
	return '';
}

/** Remove o bloco HTML legado do player no conteúdo se o tema renderizar o player nativo. */
add_filter( 'the_content', function ( string $content ): string {
	if ( ! is_singular( 'post' ) || ! voice_post_audio_url() ) {
		return $content;
	}
	return (string) preg_replace( '/<div class="vb-audio-player"[\s\S]*?<\/script>\s*<\/div>/i', '', $content );
}, 5 );

/** Usa a página /blog/ como página de posts caso a opção do painel esteja vazia. */
function voice_blog_page_id(): int {
	static $id = null;
	if ( null === $id ) {
		$page = get_page_by_path( 'blog' );
		$id   = $page ? (int) $page->ID : 0;
	}
	return $id;
}
add_filter( 'option_page_for_posts', fn( $v ) => (int) $v ?: voice_blog_page_id() );
add_filter( 'default_option_page_for_posts', fn( $v ) => (int) $v ?: voice_blog_page_id() );
