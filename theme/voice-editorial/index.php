<?php
/**
 * Blog (lista, categorias, busca) na identidade tipográfica (D13).
 * O primeiro texto da primeira página vira destaque; o resto vai em grade com imagem.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$paged     = max( 1, (int) get_query_var( 'paged' ) );
$blog_url  = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' );
$current   = is_category() ? get_queried_object_id() : 0;
$featured  = is_home() && 1 === $paged;
$arrow     = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6"/></svg>';
?>
<main id="conteudo" class="vt vb">
  <div class="vt-wrap">

    <header class="vt-panel vb-head">
      <p class="vt-kicker">Blog da Voice Editora</p>
      <?php if ( is_category() ) : ?>
        <h1><span class="vt-serif">Textos sobre</span> <span class="vt-block"><?php single_cat_title(); ?></span></h1>
        <?php if ( category_description() ) : ?><div class="vb-head__desc"><?php echo wp_kses_post( category_description() ); ?></div><?php endif; ?>
      <?php elseif ( is_search() ) : ?>
        <h1><span class="vt-serif">Resultados para</span> <span class="vt-block">“<?php echo esc_html( get_search_query() ); ?>”</span></h1>
      <?php elseif ( is_archive() ) : ?>
        <h1><span class="vt-block"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></span></h1>
      <?php else : ?>
        <h1><span class="vt-serif">Escrita, publicação</span> <span class="vt-block">e direito autoral.</span></h1>
        <p class="vb-head__desc">Textos para quem escreve, organiza e publica: do primeiro rascunho ao livro com ISBN.</p>
      <?php endif; ?>

      <?php $cats = voice_blog_categories(); if ( $cats ) : ?>
        <nav class="vb-cats" aria-label="Categorias do blog">
          <a href="<?php echo esc_url( $blog_url ); ?>"<?php echo ( is_home() ) ? ' aria-current="page"' : ''; ?>>Todos</a>
          <?php foreach ( $cats as $c ) : ?>
            <a href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo $current === (int) $c->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?> <small><?php echo (int) $c->count; ?></small></a>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
    </header>

    <?php if ( have_posts() ) : ?>

      <?php if ( $featured ) : the_post(); ?>
        <article class="vt-panel vb-lead">
          <a class="vb-lead__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
            <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', [ 'alt' => '', 'fetchpriority' => 'high' ] ); } ?>
          </a>
          <div class="vb-lead__body">
            <p class="vb-meta"><?php echo voice_cat_tag( voice_post_category() ); // phpcs:ignore ?><span>Mais recente</span></p>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p class="vb-lead__ex"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 38 ) ); ?></p>
            <p class="vb-meta vb-meta--foot"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php echo (int) voice_reading_time(); ?> min de leitura</span></p>
            <a class="vb-read" href="<?php the_permalink(); ?>">Ler o texto <?php echo $arrow; // phpcs:ignore ?></a>
          </div>
        </article>
      <?php endif; ?>

      <ul class="vb-grid">
        <?php $i = 0; while ( have_posts() ) : the_post(); $i++; ?>
          <li class="vt-panel vb-card">
            <a class="vb-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
              <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', [ 'alt' => '', 'loading' => 'lazy' ] ); } else { echo '<span class="vb-card__noimg">V</span>'; } ?>
            </a>
            <div class="vb-card__body">
              <p class="vb-meta"><?php echo voice_cat_tag( voice_post_category() ); // phpcs:ignore ?></p>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <p class="vb-meta vb-meta--foot"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php echo (int) voice_reading_time(); ?> min</span></p>
            </div>
          </li>
          <?php if ( 5 === $i && is_home() ) : ?>
            <li class="vt-panel vb-card vb-card--journal">
              <a href="<?php echo esc_url( home_url( '/revista/#submissao' ) ); ?>">
                <span class="vt-serif">Escreveu um artigo?</span>
                <span class="vt-block">A revista Voice &amp; Science recebe textos para o Vol. 1, n. 1.</span>
                <span class="vb-read">Ver as normas <?php echo $arrow; // phpcs:ignore ?></span>
              </a>
            </li>
          <?php endif; ?>
        <?php endwhile; ?>
      </ul>

      <?php
      $links = paginate_links( [ 'type' => 'array', 'mid_size' => 1, 'prev_text' => '← Anteriores', 'next_text' => 'Mais antigos →' ] );
      if ( $links ) :
      ?>
        <nav class="vb-pages" aria-label="Páginas do blog"><?php echo implode( '', $links ); // phpcs:ignore -- HTML do WordPress. ?></nav>
      <?php endif; ?>

    <?php else : ?>
      <div class="vt-panel vb-empty">
        <p>Nenhum texto encontrado.</p>
        <a class="vb-read" href="<?php echo esc_url( $blog_url ); ?>">Ver todos os textos <?php echo $arrow; // phpcs:ignore ?></a>
      </div>
    <?php endif; ?>

  </div>
</main>
<?php
get_footer();
