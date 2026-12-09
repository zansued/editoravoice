<?php
/**
 * Listagem do Blog e arquivos de categoria/busca da Editora Voice.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$cats        = voice_blog_categories();
$blog_url    = home_url( '/blog/' );
$current_cat = is_category() ? get_queried_object_id() : 0;
$show_lead   = is_home() && ! is_paged();

if ( is_category() ) {
	$eyebrow = 'Blog · Categoria';
	$heading = single_cat_title( '', false );
} elseif ( is_search() ) {
	$eyebrow = 'Blog · Busca';
	$heading = 'Resultados para “' . get_search_query() . '”';
} elseif ( is_archive() ) {
	$eyebrow = 'Blog · Arquivo';
	$heading = wp_strip_all_tags( get_the_archive_title() );
} else {
	$eyebrow = 'Blog da Voice';
	$heading = '';
}
?>
<main id="conteudo">
  <header class="vc-blog-hero">
    <div class="vc-wrap">
      <span class="vc-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
      <?php if ( $heading ) : ?>
        <h1><?php echo esc_html( $heading ); ?></h1>
      <?php else : ?>
        <h1>Palavras para ler <em>e ouvir.</em></h1>
      <?php endif; ?>

      <?php if ( ! empty( $cats ) ) : ?>
        <nav class="vc-cats-bar" aria-label="Filtrar artigos por categoria">
          <a href="<?php echo esc_url( $blog_url ); ?>"<?php echo ! $current_cat && is_home() ? ' aria-current="page"' : ''; ?>>Todos</a>
          <?php foreach ( $cats as $c ) : ?>
            <a href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo (int) $c->term_id === (int) $current_cat ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
    </div>
  </header>

  <section class="vc-blog-main">
    <div class="vc-wrap">
      <?php if ( have_posts() ) : $index = 0; ?>

        <?php if ( $show_lead ) :
          the_post();
          $index++;
          $lead_cat   = voice_post_category();
          $lead_audio = voice_post_audio_url();
          $lead_mins  = voice_reading_time();
        ?>
          <article class="vc-blog-lead">
            <a class="vc-blog-lead-img" href="<?php the_permalink(); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', [ 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'sync', 'data-no-lazy' => '1', 'class' => 'skip-lazy' ] ); ?>
              <?php else : ?>
                <div class="vc-card-noimg" aria-hidden="true">V</div>
              <?php endif; ?>
              <?php if ( $lead_audio ) : ?>
                <span class="vc-card-audio">&#9654; Ouvir</span>
              <?php endif; ?>
            </a>
            <div class="vc-blog-lead-body">
              <div class="vc-meta">
                <?php echo voice_cat_tag( $lead_cat ); // phpcs:ignore ?>
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
                <span><?php echo (int) $lead_mins; ?> min de leitura</span>
              </div>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '…' ) ); ?></p>
              <div style="margin-top: 8px;">
                <a class="vc-btn-gold" href="<?php the_permalink(); ?>">Ler artigo <span aria-hidden="true">&rarr;</span></a>
              </div>
            </div>
          </article>
        <?php endif; ?>

        <?php if ( have_posts() ) : ?>
          <div class="vc-archive-grid">
            <?php while ( have_posts() ) : the_post();
              $cat       = voice_post_category();
              $audio_url = voice_post_audio_url();
              $mins      = voice_reading_time();
            ?>
              <article class="vc-card">
                <a class="vc-card-img" href="<?php the_permalink(); ?>">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
                  <?php else : ?>
                    <div class="vc-card-noimg" aria-hidden="true">V</div>
                  <?php endif; ?>
                  <?php if ( $audio_url ) : ?>
                    <span class="vc-card-audio">&#9654; Ouvir</span>
                  <?php endif; ?>
                </a>
                <div class="vc-card-body">
                  <div class="vc-meta">
                    <?php echo voice_cat_tag( $cat ); // phpcs:ignore ?>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
                  </div>
                  <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                  <div class="vc-meta" style="margin-top: auto; padding-top: 8px;">
                    <span><?php echo (int) $mins; ?> min de leitura</span>
                  </div>
                </div>
              </article>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>

        <?php
        $links = paginate_links( [
          'type'      => 'list',
          'prev_text' => '&larr; Anteriores',
          'next_text' => 'Próximos &rarr;',
        ] );
        if ( $links ) : ?>
          <nav class="vc-pagination" aria-label="Paginação do blog">
            <?php echo wp_kses_post( str_replace( [ '<ul class=\'page-numbers\'>', '</ul>', '<li>', '</li>' ], '', $links ) ); ?>
          </nav>
        <?php endif; ?>

      <?php else : ?>
        <p style="color: var(--vc-muted); text-align: center; padding: 48px 0;">Nenhum artigo encontrado nesta seleção.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer();
