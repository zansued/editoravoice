<?php
defined( 'ABSPATH' ) || exit;
get_header();
$books       = voice_catalog();
$total_pages = array_sum( array_column( $books, 'pages' ) );
$first       = $books[0];
$wa          = 'https://wa.me/5544999920995';
?>
<main id="conteudo">
  <section class="hero">
    <div class="wrap hero__grid">
      <div class="hero__text">
        <h1>Do artigo ao livro publicado.</h1>
        <p class="lede">A Voice edita anais de eventos, coletâneas jurídicas e livros de autores. Cuidamos da revisão, da diagramação, da capa e da publicação, para que o trabalho de alunos, professores e pesquisadores chegue inteiro ao leitor.</p>
        <p class="hero__actions">
          <a class="btn btn--light" href="#instituicoes">Publicar os anais do seu evento</a>
          <a class="link-quiet" href="#catalogo">Ver o catálogo</a>
        </p>
      </div>

      <figure class="shelf" aria-labelledby="shelf-caption">
        <div class="shelf__stage">
          <img class="shelf__preview" id="shelf-preview" src="<?php echo esc_url( voice_cover_url( $first['id'] ) ); ?>" alt="" width="260" height="368">
          <ol class="shelf__books" id="shelf">
            <?php foreach ( $books as $b ) : ?>
              <li class="spine" style="--pages:<?php echo (int) $b['pages']; ?>;--bg:<?php echo esc_attr( $b['bg'] ); ?>;--fg:<?php echo esc_attr( $b['fg'] ); ?>"
                  data-cover="<?php echo esc_url( voice_cover_url( $b['id'] ) ); ?>"
                  data-title="<?php echo esc_attr( $b['title'] ); ?>"
                  data-hint="<?php echo esc_attr( sprintf( '%s, %d. %s páginas.', $b['house'], $b['year'], voice_pages_fmt( $b['pages'] ) ) ); ?>">
                <a href="#obra-<?php echo esc_attr( $b['id'] ); ?>" aria-label="<?php echo esc_attr( sprintf( '%s, %d, %s páginas', $b['title'], $b['year'], voice_pages_fmt( $b['pages'] ) ) ); ?>"><span aria-hidden="true"><?php echo esc_html( $b['spine'] ); ?></span></a>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
        <figcaption id="shelf-caption" class="shelf__caption" aria-live="polite">
          <span class="shelf__title"><?php echo esc_html( sprintf( '%s obras publicadas, %s páginas ao todo.', ucfirst( voice_number_word( count( $books ) ) ), voice_pages_fmt( $total_pages ) ) ); ?></span>
          <span class="shelf__hint">A largura de cada lombada acompanha o número de páginas da obra.</span>
        </figcaption>
      </figure>
    </div>
  </section>

  <section id="catalogo" class="catalog wrap">
    <header class="section-head">
      <h2>Catálogo</h2>
      <p>Obras publicadas pela Voice, com acesso ao texto completo quando a publicação é aberta.</p>
    </header>
    <div id="catalog-list">
      <?php foreach ( array_unique( array_column( $books, 'year' ) ) as $y ) : ?>
        <section class="year" aria-labelledby="ano-<?php echo (int) $y; ?>">
          <h3 class="year__label" id="ano-<?php echo (int) $y; ?>"><?php echo (int) $y; ?></h3>
          <ul class="works">
            <?php foreach ( $books as $b ) : if ( $b['year'] !== $y ) { continue; } ?>
              <li class="work" id="obra-<?php echo esc_attr( $b['id'] ); ?>">
                <img src="<?php echo esc_url( voice_cover_url( $b['id'] ) ); ?>" alt="" width="104" height="147" loading="lazy">
                <div class="work__body">
                  <h4 class="work__title"><?php echo esc_html( $b['title'] ); ?></h4>
                  <p class="work__credit"><?php echo esc_html( $b['credit'] ); ?></p>
                  <p class="work__meta"><?php echo esc_html( $b['house'] ); ?><span><?php echo esc_html( voice_pages_fmt( $b['pages'] ) ); ?> páginas</span><?php if ( ! empty( $b['isbn'] ) ) : ?><span>ISBN <?php echo esc_html( $b['isbn'] ); ?></span><?php endif; ?></p>
                </div>
                <?php if ( $b['pdf'] ) : ?>
                  <a class="work__read" href="<?php echo esc_url( $b['pdf'] ); ?>">Ler o PDF</a>
                <?php else : ?>
                  <a class="work__read" href="#contato">Como adquirir</a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="instituicoes" class="institutions">
    <div class="wrap institutions__grid">
      <div>
        <h2>Para coordenações de curso e organizadores de eventos</h2>
        <p>Seu congresso, simpósio ou jornada acadêmica produziu artigos e resumos que merecem um livro. A Voice acompanha a publicação do começo ao fim, e o resultado é uma obra citável, com registro e identidade visual próprios.</p>
        <p class="partners">Já publicamos com a <strong>OAB Subseção Maringá</strong>, a <strong>Faculdade Maringá</strong> e a <strong>Uningá</strong>.</p>
        <a class="btn btn--ink" href="<?php echo esc_url( $wa . '?text=' . rawurlencode( 'Olá, quero publicar os anais de um evento com a Voice.' ) ); ?>">Conversar sobre o seu evento</a>
      </div>
      <ol class="steps">
        <li><h3>Recebimento dos trabalhos</h3><p>Organizamos os artigos e resumos aprovados pela comissão científica do evento.</p></li>
        <li><h3>Revisão e normalização</h3><p>Revisão textual e padronização de citações e referências.</p></li>
        <li><h3>Projeto gráfico</h3><p>Capa exclusiva e diagramação pensadas para a leitura longa.</p></li>
        <li><h3>Registro</h3><p>ISBN e ficha catalográfica, para que a obra possa ser citada e encontrada.</p></li>
        <li><h3>Publicação</h3><p>Livro digital com acesso aberto no site da editora.</p></li>
      </ol>
    </div>
  </section>

  <section class="journal">
    <div class="wrap journal__grid">
      <div class="journal__plate" aria-hidden="true">
        <span class="journal__plate-name">Voice &amp; Science</span>
        <strong>Vol. 1, n. 1</strong>
        <span>em preparação</span>
      </div>
      <div>
        <h2>Revista Voice &amp; Science</h2>
        <p class="journal__sub">Ciência, Tecnologia e Sociedade</p>
        <p>Periódico anual de acesso aberto da Editora Voice, dedicado a pesquisas em Direito, tecnologia e humanidades. A revista está em formação e recebe artigos para o seu primeiro número.</p>
        <?php $rv = home_url( '/revista/' ); ?>
        <ul class="journal__links">
          <li><a href="<?php echo esc_url( $rv . '#apresentacao' ); ?>">Apresentação</a></li>
          <li><a href="<?php echo esc_url( $rv . '#normas' ); ?>">Normas para autores</a></li>
          <li><a href="<?php echo esc_url( $rv . '#expediente' ); ?>">Expediente</a></li>
          <li><a href="<?php echo esc_url( $rv . '#edicoes' ); ?>">Edições</a></li>
        </ul>
        <a class="btn btn--light" href="<?php echo esc_url( $rv . '#submissao' ); ?>">Enviar um artigo</a>
      </div>
    </div>
  </section>

  <?php
  $posts = new WP_Query( [ 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
  if ( $posts->have_posts() ) :
  ?>
  <section class="blog wrap">
    <header class="section-head">
      <h2>Do blog</h2>
      <p>Textos sobre escrita, publicação e direitos autorais.</p>
    </header>
    <ul class="posts">
      <?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
        <li><a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M. Y' ) ); ?></time><span><?php the_title(); ?></span></a></li>
      <?php endwhile; wp_reset_postdata(); ?>
    </ul>
    <p><a class="link-quiet link-quiet--ink" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>">Todos os textos do blog</a></p>
  </section>
  <?php endif; ?>

  <section id="sobre" class="about">
    <div class="wrap"><div class="about__grid">
      <h2>Sobre a Voice</h2>
      <div class="about__text">
        <p>A Voice é uma editora independente, conduzida por Guilherme Zanini de Sá, escritor e editor. Ela nasceu da vontade de publicar livros próprios e de amigos, e cresceu publicando a produção acadêmica de cursos de Direito e eventos jurídicos do Paraná.</p>
        <p>Trabalhamos em escala pequena de propósito: cada obra passa pelas mãos de quem a edita, do primeiro arquivo recebido ao livro publicado.</p>
      </div>
    </div></div>
  </section>

  <section id="contato" class="contact wrap">
    <h2>Contato</h2>
    <dl class="contact__list">
      <div><dt>E-mail, também para originais e artigos da revista</dt><dd><a href="mailto:contato@editoravoice.com.br">contato@editoravoice.com.br</a></dd></div>
      <div><dt>WhatsApp</dt><dd><a href="<?php echo esc_url( $wa ); ?>">(44) 99992-0995</a>, de segunda a sexta, das 9h às 18h</dd></div>
    </dl>
  </section>
</main>
<?php
get_footer();
