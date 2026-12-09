<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
?>
<main id="conteudo">
  <section class="vc-page-hero">
    <div class="vc-wrap">
      <span class="vc-eyebrow">Editora Voice · Campo Mourão, PR</span>
      <h1><?php the_title(); ?></h1>
    </div>
  </section>
  <section class="vc-page-body">
    <div class="vc-page-prose">
      <?php the_content(); ?>
    </div>
  </section>
</main>
<?php
endwhile;
get_footer();
