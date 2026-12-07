<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
?>
<main id="conteudo">
  <header class="page-head"><div class="wrap"><h1><?php the_title(); ?></h1></div></header>
  <div class="wrap"><div class="prose"><?php the_content(); ?></div></div>
</main>
<?php
endwhile;
get_footer();
