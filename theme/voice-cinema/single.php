<?php
/**
 * Artigo individual do Blog da Editora Voice.
 * Abertura escura cinematográfica -> Player de áudio nativo -> Leitura em papel editorial -> Estante e relacionados.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$cat       = voice_post_category( $post_id );
	$mins      = voice_reading_time( $post_id );
	$audio_url = voice_post_audio_url( $post_id );
	$book      = voice_book_for_post( $post_id );
	$prev      = get_previous_post();
	$next      = get_next_post();

	$rel_args = [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => [ $post_id ],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	];
	if ( $cat ) {
		$rel_args['cat'] = $cat->term_id;
	}
	$related = new WP_Query( $rel_args );
	if ( ! $related->have_posts() && $cat ) {
		unset( $rel_args['cat'] );
		$related = new WP_Query( $rel_args );
	}
?>
<main id="conteudo">
  <article>
    <header class="vc-article-hero">
      <div class="vc-wrap">
        <div class="vc-meta">
          <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
          <?php if ( $cat ) : ?>
            <span aria-hidden="true">/</span>
            <?php echo voice_cat_tag( $cat ); // phpcs:ignore ?>
          <?php endif; ?>
          <span aria-hidden="true">&middot;</span>
          <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time>
          <span aria-hidden="true">&middot;</span>
          <span><?php echo (int) $mins; ?> min de leitura</span>
        </div>

        <h1><?php the_title(); ?></h1>

        <?php if ( has_post_thumbnail() ) : ?>
          <figure class="vc-article-cover">
            <?php the_post_thumbnail( 'full', [ 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'sync', 'data-no-lazy' => '1', 'class' => 'skip-lazy' ] ); ?>
          </figure>
        <?php endif; ?>
      </div>
    </header>

    <div class="vc-paper-stage">
      <?php
      if ( $audio_url ) {
        voice_render_audio_player( $audio_url, get_the_title() );
      }
      ?>

      <div class="vc-prose">
        <?php the_content(); ?>
      </div>
    </div>
  </article>

  <aside class="vc-after-stage" aria-label="Continue explorando a Editora Voice">
    <div class="vc-wrap">
      <?php $has_book_flip = ! empty( $book['pdf'] ) && shortcode_exists( 'dflip' ); ?>
      <div class="vc-after-grid">
        <a class="vc-after-book" href="<?php echo esc_url( ! empty( $book['pdf'] ) ? $book['pdf'] : home_url( '/#catalogo' ) ); ?>"<?php echo ! empty( $book['pdf'] ) ? ' target="_blank" rel="noopener"' : ''; ?><?php echo $has_book_flip ? ' data-dflip-open="df_vcsidebook"' : ''; ?>>
          <img src="<?php echo esc_url( voice_cover_url( $book['id'] ) ); ?>" alt="Capa de <?php echo esc_attr( $book['title'] ); ?>" loading="lazy" decoding="async">
          <div>
            <span class="vc-eyebrow">Da estante da Voice</span>
            <strong class="vc-after-title"><?php echo esc_html( $book['title'] ); ?></strong>
            <span class="vc-after-meta"><?php echo esc_html( $book['house'] . ' · ' . $book['year'] ); ?></span>
            <span class="vc-after-link"><?php echo $has_book_flip ? 'Folhear edição em 3D →' : ( ! empty( $book['pdf'] ) ? 'Ler edição em PDF ↗' : 'Ver no catálogo →' ); ?></span>
          </div>
        </a>

        <a class="vc-after-rev" href="<?php echo esc_url( home_url( '/revista/#submissao' ) ); ?>">
          <span class="vc-eyebrow">Revista Voice &amp; Science</span>
          <strong class="vc-after-title">Chamada aberta para o primeiro número.</strong>
          <span class="vc-after-meta">Periódico científico de acesso aberto em Direito, Tecnologia e Humanidades. Submissões até 8 de março de 2027.</span>
          <span class="vc-after-link">Conhecer normas e enviar artigo &rarr;</span>
        </a>
      </div>

      <?php if ( $related->have_posts() ) : ?>
        <div class="vc-related-head">
          <h2>Mais leituras</h2>
          <a class="vc-after-link" style="margin: 0;" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Ver todo o blog &rarr;</a>
        </div>
        <div class="vc-archive-grid">
          <?php while ( $related->have_posts() ) : $related->the_post();
            $rcat   = voice_post_category();
            $raudio = voice_post_audio_url();
            $rmins  = voice_reading_time();
          ?>
            <article class="vc-card">
              <a class="vc-card-img" href="<?php the_permalink(); ?>">
                <?php if ( has_post_thumbnail() ) : ?>
                  <?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
                <?php else : ?>
                  <div class="vc-card-noimg" aria-hidden="true">V</div>
                <?php endif; ?>
                <?php if ( $raudio ) : ?>
                  <span class="vc-card-audio">&#9654; Ouvir</span>
                <?php endif; ?>
              </a>
              <div class="vc-card-body">
                <div class="vc-meta">
                  <?php echo voice_cat_tag( $rcat ); // phpcs:ignore ?>
                  <span><?php echo (int) $rmins; ?> min</span>
                </div>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      <?php endif; ?>

      <?php if ( $prev || $next ) : ?>
        <nav class="vc-post-nav" aria-label="Artigos vizinhos">
          <div>
            <?php if ( $prev ) : ?>
              <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
                <small>&larr; Artigo anterior</small>
                <?php echo esc_html( get_the_title( $prev ) ); ?>
              </a>
            <?php endif; ?>
          </div>
          <div>
            <?php if ( $next ) : ?>
              <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" style="text-align: right;">
                <small>Próximo artigo &rarr;</small>
                <?php echo esc_html( get_the_title( $next ) ); ?>
              </a>
            <?php endif; ?>
          </div>
        </nav>
      <?php endif; ?>
    </div>
  </aside>
</main>
<?php if ( ! empty( $has_book_flip ) ) : ?>
<div class="vc-dflip-pool" aria-hidden="true">
  <?php voice_render_dflip_trigger( 'vcsidebook', $book['pdf'], $book['title'], $book['id'] ); ?>
</div>
<?php endif; ?>
<?php
endwhile;
get_footer();
