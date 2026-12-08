<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
?>
<main id="conteudo">
  <article>
    <header class="page-head">
      <div class="wrap">
        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time>
        <h1><?php the_title(); ?></h1>
      </div>
    </header>
    <div class="wrap">
      <div class="prose">
        <?php the_content(); ?>
        <nav class="post-nav" aria-label="Outros textos">
          <span><?php previous_post_link( '%link', 'Anterior: %title' ); ?></span>
          <span><?php next_post_link( '%link', 'Próximo: %title' ); ?></span>
        </nav>
      </div>
    </div>
  </article>
</main>
<?php
endwhile;
get_footer();
