<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="footer">
  <div class="wrap footer__grid">
    <div>
      <p class="brand"><span class="brand__voice">Voice</span><span class="brand__editora">Editora</span></p>
      <p class="footer__motto">Se você pode sonhar, podemos realizar.</p>
    </div>
    <?php
    wp_nav_menu( [
        'theme_location' => 'rodape',
        'container'      => false,
        'menu_class'     => 'footer__links',
        'depth'          => 1,
        'fallback_cb'    => 'voice_footer_fallback',
    ] );
    ?>
    <p class="footer__legal">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Voice Editora</p>
  </div>
</footer>
</div><!-- .site-frame -->
<?php wp_footer(); ?>
</body>
</html>
