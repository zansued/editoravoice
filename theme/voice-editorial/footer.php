<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="footer">
  <div class="wrap footer__grid">
    <div>
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-voice.png' ) ); ?>" alt="Voice Editora" width="106" height="60" loading="lazy">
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
    <p class="footer__legal">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Editora Voice</p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
