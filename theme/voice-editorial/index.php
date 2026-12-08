<?php
/** Lista do blog e fallback geral. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="conteudo">
  <header class="page-head">
    <div class="wrap">
      <h1><?php echo is_search() ? esc_html( sprintf( 'Resultados para “%s”', get_search_query() ) ) : ( is_archive() ? esc_html( wp_strip_all_tags( get_the_archive_title() ) ) : 'Blog' ); ?></h1>
      <?php if ( is_home() ) : ?><p>Textos sobre escrita, publicação e direitos autorais.</p><?php endif; ?>
    </div>
  </header>
  <section class="post-list wrap">
    <?php if ( have_posts() ) : ?>
      <ul class="posts">
        <?php while ( have_posts() ) : the_post(); ?>
          <li><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php the_title(); ?></span></a></li>
        <?php endwhile; ?>
      </ul>
      <nav class="pagination" aria-label="Paginação">
        <?php previous_posts_link( 'Textos mais recentes' ); ?>
        <?php next_posts_link( 'Textos anteriores' ); ?>
      </nav>
    <?php else : ?>
      <p>Nenhum texto encontrado. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Voltar para o início</a>.</p>
    <?php endif; ?>
  </section>
</main>
<?php
get_footer();
