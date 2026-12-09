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
$by_id = array_column( $books, null, 'id' );
// Capas da abertura: três obras reais, de parceiros diferentes.
$hero_covers = array_values( array_filter( array_map( fn( $id ) => $by_id[ $id ] ?? null, [ 'conjuri-2024-congresso', 'direito-em-perspectiva-2026', 'coletanea-faculdade-maringa-2024' ] ) ) );
// Exemplo real de cada etapa, tirado do catálogo (D1: nada inventado).
$ex = [
	[ 'XVI Conjuri, 2024', voice_pages_fmt( $by_id['conjuri-2024-congresso']['pages'] ) . ' páginas de trabalhos do congresso.' ],
	[ 'Coletânea Jurídica I, 2023', voice_pages_fmt( $by_id['coletanea-civil-2023']['pages'] ) . ' páginas de Direito Civil e Processual Civil.' ],
	[ 'Capas reais do catálogo', '' ],
	[ 'Direito em Perspectiva, 2026', 'ISBN ' . $by_id['direito-em-perspectiva-2026']['isbn'] ],
	[ 'Anais do XVI Conjuri', 'PDF de acesso aberto, para ler agora.' ],
];
$arrow = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6"/></svg>';
$arrow_up = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 17 17 7M8 7h9v9"/></svg>';
?>
<main id="conteudo" class="vt">
  <div class="vt-wrap">

    <section class="vt-open" aria-labelledby="vt-title">
      <div class="vt-panel vt-hero">
        <div class="vt-hero__text">
          <p class="vt-kicker" data-rise>Anais · Coletâneas jurídicas · Obras de autor</p>
          <h1 id="vt-title" class="vt-hero__title">
            <span class="vt-hero__serif" data-rise style="--d:1">Do artigo</span>
            <span class="vt-hero__block" data-rise style="--d:2">ao livro</span>
            <span class="vt-hero__block vt-hero__red" data-rise style="--d:3"><span>publicado.</span></span>
          </h1>
        </div>
        <div class="vt-fan" aria-hidden="true">
          <?php foreach ( $hero_covers as $i => $b ) : ?>
            <img class="vt-fan__book" style="--i:<?php echo (int) $i; ?>" src="<?php echo esc_url( voice_cover_url( $b['id'] ) ); ?>" alt="" width="520" height="735" decoding="async" fetchpriority="<?php echo 0 === $i ? 'high' : 'auto'; ?>">
          <?php endforeach; ?>
        </div>
      </div>

      <div class="vt-panel vt-letter">
        <span class="vt-letter__v" aria-hidden="true">V</span>
        <p>A Voice Editora edita anais de eventos, coletâneas jurídicas e livros de autores. Cuidamos da revisão, da diagramação, da capa e da publicação.</p>
      </div>

      <div class="vt-pair">
        <div class="vt-panel vt-count">
          <span class="vt-count__n" data-count="<?php echo (int) count( $books ); ?>"><?php echo (int) count( $books ); ?></span>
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
        <span class="vt-pages__n" data-count="<?php echo (int) $total_pages; ?>"><?php echo esc_html( voice_pages_fmt( $total_pages ) ); ?></span>
        <span class="vt-pages__l">páginas ao todo</span>
      </div>
      <div class="vt-panel vt-partners">
        <span class="vt-label">Em parceria com</span>
        <?php foreach ( $partners as $p ) : ?>
          <span class="vt-partners__name"><?php echo esc_html( $p ); ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="vt-ribbon" aria-hidden="true">
      <div class="vt-ribbon__track">
        <?php for ( $k = 0; $k < 2; $k++ ) : foreach ( $books as $b ) : ?>
          <span><?php echo esc_html( $b['spine'] ); ?></span><i>✦</i>
        <?php endforeach; endfor; ?>
      </div>
    </div>

    <figure class="vt-panel vt-quote" data-reveal>
      <blockquote><p><span class="vt-red" aria-hidden="true">“</span>Para que o trabalho de alunos, professores e pesquisadores <strong>chegue inteiro ao leitor.</strong><span class="vt-red" aria-hidden="true">”</span></p></blockquote>
    </figure>

    <section id="catalogo" class="vt-section" aria-labelledby="h-catalogo">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">1</span>
        <h2 id="h-catalogo">Catálogo</h2>
        <p>A espessura de cada lombada acompanha o número de páginas da obra.</p>
      </header>
      <div class="vt-filter" role="group" aria-label="Filtrar o catálogo" hidden>
        <?php foreach ( [ '' => 'Todas', 'Anais' => 'Anais', 'Coletânea' => 'Coletâneas', 'Obra de autor' => 'Obras de autor' ] as $k => $l ) : ?>
          <button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo '' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $l ); ?></button>
        <?php endforeach; ?>
      </div>
      <ul class="vt-shelf">
        <?php foreach ( $books as $i => $b ) :
          $type  = $b['type'] ?? 'Coletânea';
          $parts = explode( ':', $b['title'], 2 );
          $href  = $b['pdf'] ?: '#contato';
          // Lombada: a espessura do livro acompanha o número de páginas.
          $depth = round( 0.55 + $b['pages'] * 0.0042, 2 );
        ?>
          <li id="obra-<?php echo esc_attr( $b['id'] ); ?>" class="vt-book" data-type="<?php echo esc_attr( $type ); ?>" data-reveal style="--depth:<?php echo esc_attr( $depth ); ?>rem;--spine-bg:<?php echo esc_attr( $b['bg'] ); ?>;--spine-fg:<?php echo esc_attr( $b['fg'] ); ?>;--d:<?php echo (int) $i % 4; ?>">
            <a href="<?php echo esc_url( $href ); ?>"<?php echo $b['pdf'] ? ' target="_blank" rel="noopener"' : ''; ?>>
              <span class="vt-book__stage" aria-hidden="true">
                <span class="vt-book__3d">
                  <img class="vt-book__front" src="<?php echo esc_url( voice_cover_url( $b['id'] ) ); ?>" alt="" width="520" height="735" loading="lazy" decoding="async">
                  <span class="vt-book__spine"><span><?php echo esc_html( $b['spine'] ); ?></span></span>
                  <span class="vt-book__edge"></span>
                </span>
              </span>
              <span class="vt-book__info">
                <span class="vt-book__meta"><span><?php echo esc_html( $type ); ?></span><span><?php echo (int) $b['year']; ?></span></span>
                <span class="vt-book__title"><?php echo esc_html( trim( $parts[0] ) ); ?></span>
                <?php if ( isset( $parts[1] ) ) : ?><span class="vt-book__sub"><?php echo esc_html( trim( $parts[1] ) ); ?></span><?php endif; ?>
                <span class="vt-book__credit"><?php echo esc_html( $b['credit'] ); ?></span>
                <span class="vt-book__foot">
                  <span><strong><?php echo esc_html( voice_pages_fmt( $b['pages'] ) ); ?></strong> páginas · <?php echo esc_html( $b['house'] ); ?><?php if ( ! empty( $b['isbn'] ) ) : ?><br>ISBN <?php echo esc_html( $b['isbn'] ); ?><?php endif; ?></span>
                  <span class="vt-book__go"><?php echo $b['pdf'] ? 'Ler o PDF' : 'Como adquirir'; ?><?php echo $arrow_up; // phpcs:ignore ?></span>
                </span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section id="instituicoes" class="vt-section" aria-labelledby="h-publicar">
      <header class="vt-head">
        <span class="vt-head__n" aria-hidden="true">2</span>
        <h2 id="h-publicar">Publicar</h2>
        <p>Para coordenações de curso e organizadores de eventos.</p>
      </header>
      <div class="vt-publish">
        <div class="vt-panel vt-publish__pitch" data-reveal>
          <h3><span class="vt-serif">Seu evento</span><span class="vt-block">merece um livro.</span></h3>
          <p>Seu congresso, simpósio ou jornada acadêmica produziu artigos e resumos que merecem um livro. A Voice Editora acompanha a publicação do começo ao fim, e o resultado é uma obra citável, com registro e identidade visual próprios.</p>
        </div>
        <a class="vt-panel vt-cta vt-cta--big" href="<?php echo esc_url( $wa . '?text=' . rawurlencode( 'Olá, quero publicar os anais de um evento com a Voice Editora.' ) ); ?>">
          <?php echo $arrow; // phpcs:ignore ?>
          <span>Conversar sobre o seu evento</span>
        </a>
        <ol class="vt-steps" data-timeline>
          <?php foreach ( $steps as $i => $st ) : ?>
            <li class="vt-panel" data-reveal style="--d:<?php echo (int) $i; ?>">
              <span class="vt-steps__n" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
              <h3><?php echo esc_html( $st[0] ); ?></h3>
              <p><?php echo esc_html( $st[1] ); ?></p>
              <p class="vt-steps__ex"><span class="vt-label">Na prática</span>
                <?php if ( 2 === $i ) : ?>
                  <span class="vt-steps__covers" aria-hidden="true"><?php foreach ( array_slice( $books, 0, 4 ) as $c ) : ?><img src="<?php echo esc_url( voice_cover_url( $c['id'] ) ); ?>" alt="" width="520" height="735" loading="lazy" decoding="async"><?php endforeach; ?></span>
                  <span>Cada obra do catálogo tem capa própria.</span>
                <?php elseif ( 4 === $i ) : ?>
                  <a href="<?php echo esc_url( $by_id['conjuri-2024-anais']['pdf'] ); ?>" target="_blank" rel="noopener"><strong><?php echo esc_html( $ex[ $i ][0] ); ?></strong> <?php echo esc_html( $ex[ $i ][1] ); ?></a>
                <?php else : ?>
                  <strong><?php echo esc_html( $ex[ $i ][0] ); ?></strong> <?php echo esc_html( $ex[ $i ][1] ); ?>
                <?php endif; ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

    <section id="revista" class="vt-journal" aria-labelledby="h-revista">
      <div class="vt-panel vt-journal__main" data-reveal>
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
      <div class="vt-panel vt-journal__amp" aria-hidden="true"><span>&amp;</span></div>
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
          <li class="vt-panel" data-reveal><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php the_title(); ?></span></a></li>
        <?php endwhile; wp_reset_postdata(); ?>
      </ul>
      <p class="vt-more"><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>">Todos os textos do blog <?php echo $arrow; // phpcs:ignore ?></a></p>
    </section>
    <?php endif; ?>

    <section id="sobre" class="vt-panel vt-about" data-reveal aria-labelledby="h-sobre">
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
        <div class="vt-panel vt-contact__mail" data-reveal>
          <span class="vt-label">E-mail</span>
          <a href="mailto:contato@editoravoice.com.br">contato@editoravoice.com.br</a>
        </div>
        <div class="vt-panel vt-contact__wa" data-reveal>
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
