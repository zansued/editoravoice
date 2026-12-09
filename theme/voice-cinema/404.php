<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="conteudo">
  <section class="vc-page-hero" style="min-height:72vh;display:flex;align-items:center">
    <div class="vc-wrap">
      <span class="vc-eyebrow">Página não encontrada</span>
      <h1>Esta página ainda não foi escrita.</h1>
      <p style="max-width:46ch;margin:20px auto 34px;font-family:var(--vc-body);color:var(--vc-muted)">O endereço que você procurou não está disponível. Volte ao início para explorar o acervo, a Revista Voice &amp; Science e o blog.</p>
      <a class="vc-btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>">Voltar ao início &rarr;</a>
    </div>
  </section>
</main>
<?php
get_footer();
