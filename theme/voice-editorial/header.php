<?php defined( 'ABSPATH' ) || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#conteudo">Pular para o conteúdo</a>

<header class="masthead">
  <div class="wrap masthead__inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-voice.png' ) ); ?>" alt="Voice Editora" width="106" height="60"></a>
    <nav aria-label="Principal">
      <?php
      wp_nav_menu( [
          'theme_location' => 'principal',
          'container'      => false,
          'menu_class'     => 'nav',
          'depth'          => 1,
          'fallback_cb'    => 'voice_menu_fallback',
      ] );
      ?>
    </nav>
  </div>
</header>
