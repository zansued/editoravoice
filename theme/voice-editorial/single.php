<?php
/**
 * Post do blog na identidade tipográfica (D13): leitura longa, obra real do catálogo
 * e a revista no fim, textos relacionados da mesma categoria.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$arrow = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6"/></svg>';
while ( have_posts() ) : the_post();
	$cat  = voice_post_category();
	$book = voice_book_for_post( get_the_ID() );
?>
<div class="vb-progress" aria-hidden="true"></div>
<main id="conteudo" class="vt vb">
  <article class="vt-wrap vb-article">
    <header class="vb-article__head">
      <p class="vb-meta"><?php echo voice_cat_tag( $cat ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time><span><?php echo (int) voice_reading_time(); ?> min de leitura</span></p>
      <h1><?php the_title(); ?></h1>
    </header>

    <?php if ( has_post_thumbnail() ) : ?>
      <figure class="vt-panel vb-article__img"><?php the_post_thumbnail( 'large', [ 'alt' => '', 'fetchpriority' => 'high' ] ); ?></figure>
    <?php endif; ?>

    <div class="vb-prose">
      <?php the_content(); ?>
    </div>

    <aside class="vb-after" aria-label="Da Voice Editora">
      <a class="vt-panel vb-book" href="<?php echo esc_url( home_url( '/#obra-' . $book['id'] ) ); ?>">
        <img src="<?php echo esc_url( voice_cover_url( $book['id'] ) ); ?>" alt="" width="520" height="735" loading="lazy" decoding="async">
        <span class="vb-book__body">
          <span class="vt-label">Da estante da Voice</span>
          <span class="vb-book__title"><?php echo esc_html( $book['title'] ); ?></span>
          <span class="vb-book__meta"><?php echo esc_html( $book['house'] ); ?> · <?php echo (int) $book['year']; ?> · <?php echo esc_html( voice_pages_fmt( $book['pages'] ) ); ?> páginas</span>
          <span class="vb-read">Ver no catálogo <?php echo $arrow; // phpcs:ignore ?></span>
        </span>
      </a>
      <a class="vt-panel vb-journal" href="<?php echo esc_url( home_url( '/revista/' ) ); ?>">
        <span class="vt-serif">Revista</span>
        <span class="vt-block">Voice &amp; Science</span>
        <span>Acesso aberto, sem exigência de titulação. Recebendo artigos para o Vol. 1, n. 1.</span>
        <span class="vb-read">Conhecer a revista <?php echo $arrow; // phpcs:ignore ?></span>
      </a>
    </aside>

    <?php
    $rel = $cat ? new WP_Query( [ 'cat' => $cat->term_id, 'post__not_in' => [ get_the_ID() ], 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ) : null;
    if ( $rel && $rel->have_posts() ) :
    ?>
      <section class="vb-related" aria-labelledby="vb-rel">
        <header class="vt-head"><h2 id="vb-rel">Mais sobre <?php echo esc_html( $cat->name ); ?></h2></header>
        <ul class="vb-grid vb-grid--3">
          <?php while ( $rel->have_posts() ) : $rel->the_post(); ?>
            <li class="vt-panel vb-card">
              <a class="vb-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', [ 'alt' => '', 'loading' => 'lazy' ] ); } ?></a>
              <div class="vb-card__body">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="vb-meta vb-meta--foot"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time></p>
              </div>
            </li>
          <?php endwhile; wp_reset_postdata(); ?>
        </ul>
      </section>
    <?php endif; ?>

    <nav class="vb-nav" aria-label="Outros textos">
      <?php previous_post_link( '<span class="vt-panel vb-nav__item">%link</span>', '<small>Texto anterior</small>%title' ); ?>
      <?php next_post_link( '<span class="vt-panel vb-nav__item vb-nav__item--next">%link</span>', '<small>Próximo texto</small>%title' ); ?>
    </nav>
  </article>
</main>
<?php
endwhile;
get_footer();
