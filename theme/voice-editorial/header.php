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
<div class="site-frame">

<header class="masthead">
  <div class="wrap masthead__inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="Voice Editora, página inicial"><span class="brand__voice" aria-hidden="true">Voice</span><span class="brand__editora" aria-hidden="true">Editora</span></a>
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
    <a class="masthead__cta" href="<?php echo esc_url( home_url( '/#contato' ) ); ?>">Fale conosco</a>
  </div>
</header>
