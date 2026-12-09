<?php
/**
 * Blog na identidade tipográfica (D13). Funções usadas por index.php e single.php.
 * Nada aqui depende de nomes de categorias: o blog mostra as que existirem no painel.
 */
defined( 'ABSPATH' ) || exit;

/** Minutos de leitura, a 200 palavras por minuto. */
function voice_reading_time( ?int $post_id = null ): int {
	$text  = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ?? get_the_ID() ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) round( $words / 200 ) );
}

/** Primeira categoria "de verdade" do post (ignora a padrão e a vazia "Featured"). */
function voice_post_category( ?int $post_id = null ): ?WP_Term {
	foreach ( get_the_category( $post_id ?? get_the_ID() ) as $cat ) {
		if ( 'featured' !== $cat->slug && (int) $cat->term_id !== (int) get_option( 'default_category' ) ) {
			return $cat;
		}
	}
	return null;
}

/** Categorias com posts, para os filtros do blog. */
function voice_blog_categories(): array {
	return array_values( array_filter(
		get_categories( [ 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ] ),
		fn( $c ) => 'featured' !== $c->slug
	) );
}

/**
 * Uma obra real do catálogo para o fim do post ("Da estante da Voice").
 * Posts sobre direito recebem uma obra jurídica; os demais alternam pelo id do post.
 */
function voice_book_for_post( int $post_id ): array {
	$books = voice_catalog();
	$cat   = voice_post_category( $post_id );
	if ( $cat && preg_match( '/direito|legisla|autora/i', $cat->slug . ' ' . $cat->name ) ) {
		$books = array_values( array_filter( $books, fn( $b ) => 'Obra de autor' !== ( $b['type'] ?? '' ) ) );
	}
	return $books[ $post_id % count( $books ) ];
}

/** Etiqueta com a categoria e o link para ela. */
function voice_cat_tag( ?WP_Term $cat, string $class = 'vb-tag' ): string {
	if ( ! $cat ) {
		return '';
	}
	return sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( get_category_link( $cat ) ), esc_html( $cat->name ) );
}

/**
 * A página /blog/ existe ("Blog Voice"), mas Configurações > Leitura > Página de posts está vazia,
 * então o WordPress a mostra como página comum, em branco. Enquanto o painel não for ajustado,
 * o tema usa a página de slug "blog" como página de posts. Sem mexer no banco: se a opção for
 * preenchida no painel, ela vale; se o tema for trocado, isto some junto.
 */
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
