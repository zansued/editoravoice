<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="conteudo" class="wrap notfound">
  <h1>Página não encontrada.</h1>
  <p>O endereço pode ter mudado. Comece pelo <a href="<?php echo esc_url( home_url( '/#catalogo' ) ); ?>">catálogo</a>, pela <a href="<?php echo esc_url( home_url( '/revista/' ) ); ?>">revista</a> ou pelo <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">blog</a>.</p>
</main>
<?php
get_footer();
