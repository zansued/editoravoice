<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="vc-footer">
  <div class="vc-wrap">
    <div class="vc-footer-grid">
      <div>
        <a class="vc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Voice <em>Editora</em></a>
        <p class="vc-footer-motto">Para que o trabalho de alunos, professores e pesquisadores chegue inteiro ao leitor.</p>
      </div>

      <div>
        <span class="vc-footer-col-title">Explorar</span>
        <ul class="vc-footer__links">
          <li><a href="<?php echo esc_url( home_url( '/#catalogo' ) ); ?>">Catálogo</a></li>
          <li><a href="https://autores.editoravoice.com.br/">Clube de Autores</a></li>
          <li><a href="<?php echo esc_url( home_url( '/revista/' ) ); ?>">Revista Voice &amp; Science</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
          <li><a href="<?php echo esc_url( home_url( '/publicar/' ) ); ?>">Publicar com a Voice</a></li>
        </ul>
      </div>

      <div>
        <span class="vc-footer-col-title">Institucional</span>
        <?php
        if ( has_nav_menu( 'rodape' ) ) {
          wp_nav_menu( [
            'theme_location' => 'rodape',
            'container'      => false,
            'menu_class'     => 'vc-footer__links',
            'fallback_cb'    => 'voice_footer_fallback',
          ] );
        } else {
          voice_footer_fallback();
        }
        ?>
      </div>
    </div>

    <div class="vc-footer-bottom">
      <span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Voice Editora · Campo Mourão, PR</span>
      <span><a href="mailto:contato@editoravoice.com.br">contato@editoravoice.com.br</a></span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
