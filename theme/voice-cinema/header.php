<?php
defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<div class="vc-progress" id="vcProgress" aria-hidden="true"></div>

<header class="vc-header" id="vcHeader">
  <a class="vc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Voice <em>Editora</em></a>

  <nav class="vc-nav" id="vcNav" aria-label="Navegação principal">
    <?php
    if ( has_nav_menu( 'principal' ) ) {
      wp_nav_menu( [
        'theme_location' => 'principal',
        'container'      => false,
        'fallback_cb'    => 'voice_menu_fallback',
      ] );
    } else {
      voice_menu_fallback();
    }
    ?>
  </nav>

  <a class="vc-header-cta" href="<?php echo esc_url( home_url( '/#contato' ) ); ?>">Fale conosco</a>

  <button class="vc-menu-toggle" id="vcMenuToggle" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="vcNav">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
  </button>
</header>
