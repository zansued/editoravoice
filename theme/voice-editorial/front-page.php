<?php
/**
 * Home "Vanguarda tipográfica" (B1), escolhida pelo Guilherme em 2026-12-08.
 * Protótipo: Magic Patterns, projeto "Voice Editora — Home". Ver docs/DECISIONS.md, D7.
 * Todos os números saem de inc/catalog.php (D1): nada é digitado à mão aqui.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$books       = voice_catalog();
$total_pages = array_sum( array_column( $books, 'pages' ) );
$wa          = 'https://wa.me/5544999920995';
$rv          = home_url( '/revista/' );
$partners    = [ 'OAB Subseção Maringá', 'Faculdade Maringá', 'Uningá' ];
$steps       = [
	[ 'Recebimento dos trabalhos', 'Organizamos os artigos e resumos aprovados pela comissão científica do evento.' ],
	[ 'Revisão e normalização', 'Revisão textual e padronização de citações e referências.' ],
	[ 'Projeto gráfico', 'Capa exclusiva e diagramação pensadas para a leitura longa.' ],
	[ 'Registro', 'ISBN e ficha catalográfica, para que a obra possa ser citada e encontrada.' ],
	[ 'Publicação', 'Livro digital com acesso aberto no site da editora.' ],
];
$arrow = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6"/></svg>';
$arrow_up = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 17 17 7M8 7h9v9"/></svg>';
?>
<main id="conteudo" class="vt">
  <div class="vt-wrap">

    <section class="vt-open" aria-labelledby="vt-title">
      <div class="vt-panel vt-hero">
        <p class="vt-kicker">Anais · Coletâneas jurídicas · Obras de autor</p>
        <h1 id="vt-title" class="vt-hero__title">
          <span class="vt-hero__serif">Do artigo</span>
          <span class="vt-hero__block">ao livro</span>
          <span class="vt-hero__block vt-hero__red"><span>publicado.</span></span>
        </h1>
      </div>

      <div class="vt-panel vt-letter">
        <span class="vt-letter__v" aria-hidden="true">V</span>
        <p>A Voice Editora edita anais de eventos, coletâneas jurídicas e livros de autores. Cuidamos da revisão, da diagramação, da capa e da publicação.</p>
      </div>

      <div class="vt-pair">
        <div class="vt-panel vt-count">
          <span class="vt-count__n"><?php echo (int) count( $books ); ?></span>
          <span class="vt-count__l">obras publicadas</span>
        </div>
        <a class="vt-panel vt-cta" href="#catalogo">
          <?php echo $arrow; // phpcs:ignore -- SVG estático. ?>
          <span>Conhecer o catálogo</span>
        </a>
      </div>
    </section>

    <div class="vt-row">
      <div class="vt-panel vt-pages">
        <span class="vt-pages__n"><?php echo esc_html( voice_pages_fmt( $total_pages ) ); ?></span>
        <span class="vt-pages__l">páginas ao todo</span>
      </div>
      <div class="vt-panel vt-partners">
        <span class="vt-label">Em parceria com</span>
        <?php foreach ( $partners as $p ) : ?>
          <span class="vt-partners__name"><?php echo esc_html( $p ); ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <figure class="vt-panel vt-quote">
      <blockquote><p><span class="vt-red" aria-hidden="true">“</span>Para que o trabalho de alunos, professores e pesquisadores <strong>chegue inteiro ao leitor.</strong><span class="vt-red" aria-hidden="true">”</span></p></blockquote>
    </figure>

    <section id="catalogo" class="vt-section" aria-labelledby="h-catalogo">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">1</span>
        <h2 id="h-catalogo">Catálogo</h2>
        <p>A largura de cada painel acompanha o número de páginas da obra.</p>
      </header>
      <ul class="vt-covers">
        <?php foreach ( $books as $b ) :
          $type  = $b['type'] ?? 'Coletânea';
          $tone  = 'Anais' === $type ? 'is-anais' : ( 'Obra de autor' === $type ? 'is-autor' : 'is-coletanea' );
          $parts = explode( ':', $b['title'], 2 );
          $href  = $b['pdf'] ?: '#contato';
          $label = sprintf( '%s, %d, %s páginas. %s', $b['title'], $b['year'], voice_pages_fmt( $b['pages'] ), $b['pdf'] ? 'Ler o PDF' : 'Como adquirir' );
        ?>
          <li id="obra-<?php echo esc_attr( $b['id'] ); ?>" class="vt-cover <?php echo esc_attr( $tone ); ?>" style="--pages:<?php echo (int) $b['pages']; ?>">
            <a href="<?php echo esc_url( $href ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
              <span class="vt-cover__top"><span><?php echo esc_html( $type ); ?></span><span><?php echo (int) $b['year']; ?></span></span>
              <span class="vt-cover__title"><?php echo esc_html( trim( $parts[0] ) ); ?></span>
              <?php if ( isset( $parts[1] ) ) : ?><span class="vt-cover__sub"><?php echo esc_html( trim( $parts[1] ) ); ?></span><?php endif; ?>
              <span class="vt-cover__credit"><?php echo esc_html( $b['credit'] ); ?><?php if ( ! empty( $b['isbn'] ) ) : ?> · ISBN <?php echo esc_html( $b['isbn'] ); ?><?php endif; ?></span>
              <span class="vt-cover__foot">
                <span><span class="vt-cover__pages"><?php echo esc_html( voice_pages_fmt( $b['pages'] ) ); ?></span><span class="vt-cover__house">páginas · <?php echo esc_html( $b['house'] ); ?></span></span>
                <span class="vt-cover__go"><?php echo $b['pdf'] ? 'PDF' : 'Adquirir'; ?><?php echo $arrow_up; // phpcs:ignore ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="vt-legend">
        <span><i class="is-anais"></i>Anais</span>
        <span><i class="is-coletanea"></i>Coletânea</span>
        <span><i class="is-autor"></i>Obra de autor</span>
      </p>
    </section>

    <section id="instituicoes" class="vt-section" aria-labelledby="h-publicar">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">2</span>
        <h2 id="h-publicar">Publicar</h2>
        <p>Para coordenações de curso e organizadores de eventos.</p>
      </header>
      <div class="vt-publish">
        <div class="vt-panel vt-publish__pitch">
          <h3><span class="vt-serif">Seu evento</span><span class="vt-block">merece um livro.</span></h3>
          <p>Seu congresso, simpósio ou jornada acadêmica produziu artigos e resumos que merecem um livro. A Voice Editora acompanha a publicação do começo ao fim, e o resultado é uma obra citável, com registro e identidade visual próprios.</p>
        </div>
        <a class="vt-panel vt-cta vt-cta--big" href="<?php echo esc_url( $wa . '?text=' . rawurlencode( 'Olá, quero publicar os anais de um evento com a Voice Editora.' ) ); ?>">
          <?php echo $arrow; // phpcs:ignore ?>
          <span>Conversar sobre o seu evento</span>
        </a>
        <ol class="vt-steps">
          <?php foreach ( $steps as $i => $s ) : ?>
            <li class="vt-panel"><span class="vt-steps__n" aria-hidden="true"><?php echo (int) $i + 1; ?></span><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

    <section id="revista" class="vt-journal" aria-labelledby="h-revista">
      <div class="vt-panel vt-journal__main">
        <span class="vt-serif vt-journal__soon">em breve,</span>
        <h2 id="h-revista">Revista Voice &amp; Science</h2>
        <p>Ciência, Tecnologia e Sociedade. Periódico anual de acesso aberto, em formação. A revista recebe artigos para o seu primeiro número, o Vol. 1, n. 1.</p>
        <ul class="vt-journal__links">
          <li><a href="<?php echo esc_url( $rv . '#apresentacao' ); ?>">Apresentação</a></li>
          <li><a href="<?php echo esc_url( $rv . '#normas' ); ?>">Normas para autores</a></li>
          <li><a href="<?php echo esc_url( $rv . '#expediente' ); ?>">Expediente</a></li>
          <li><a href="<?php echo esc_url( $rv . '#submissao' ); ?>">Enviar um artigo</a></li>
        </ul>
      </div>
      <div class="vt-panel vt-journal__amp" aria-hidden="true">&amp;</div>
    </section>

    <?php
    $posts = new WP_Query( [ 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
    if ( $posts->have_posts() ) :
    ?>
    <section class="vt-section" aria-labelledby="h-blog">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">3</span>
        <h2 id="h-blog">Do blog</h2>
        <p>Textos sobre escrita, publicação e direitos autorais.</p>
      </header>
      <ul class="vt-posts">
        <?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
          <li class="vt-panel"><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php the_title(); ?></span></a></li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul>
      <p class="vt-more"><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>">Todos os textos do blog <?php echo $arrow; // phpcs:ignore ?></a></p>
    </section>
    <?php endif; ?>

    <section id="sobre" class="vt-panel vt-about" aria-labelledby="h-sobre">
      <h2 id="h-sobre"><span class="vt-serif">Sobre a</span> <span class="vt-block">Voice Editora</span></h2>
      <div>
        <p>A Voice Editora é uma editora independente, conduzida por Guilherme Zanini de Sá, escritor e editor. Ela nasceu da vontade de publicar livros próprios e de amigos, e cresceu publicando a produção acadêmica de cursos de Direito e eventos jurídicos do Paraná.</p>
        <p>Trabalhamos em escala pequena de propósito: cada obra passa pelas mãos de quem a edita, do primeiro arquivo recebido ao livro publicado.</p>
      </div>
    </section>

    <section id="contato" class="vt-section" aria-labelledby="h-contato">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">4</span>
        <h2 id="h-contato">Contato</h2>
        <p>Para originais, eventos e artigos da revista.</p>
      </header>
      <div class="vt-contact">
        <div class="vt-panel vt-contact__mail">
          <span class="vt-label">E-mail</span>
          <a href="mailto:contato@editoravoice.com.br">contato@editoravoice.com.br</a>
        </div>
        <div class="vt-panel vt-contact__wa">
          <span class="vt-label">WhatsApp</span>
          <a href="<?php echo esc_url( $wa ); ?>">(44) 99992-0995</a>
          <span>de segunda a sexta, das 9h às 18h</span>
        </div>
      </div>
    </section>

  </div>
</main>
<?php
get_footer();
