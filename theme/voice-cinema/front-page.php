<?php
/**
 * Página inicial cinematográfica da Voice Editora (Campo Mourão, PR).
 * Narrativa poética contínua, vídeo 35mm no Hero, 6 portais, scrolltelling com rio de tinta,
 * estante 3D com acervo real, Revista Voice & Science, Blog e Mesa do Editor.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$img_dir     = get_theme_file_uri( 'assets/img/' );
$frames_dir  = get_theme_file_uri( 'assets/frames/' );
$frame_files = glob( get_theme_file_path( 'assets/frames/f*.webp' ) );
$frame_count = is_array( $frame_files ) ? count( $frame_files ) : 0;

$books    = voice_catalog();
$featured = $books[0];

$types = [ 'Todas' ];
foreach ( $books as $b ) {
	if ( ! empty( $b['type'] ) && ! in_array( $b['type'], $types, true ) ) {
		$types[] = $b['type'];
	}
}

$portals = [
	[
		'num'  => '01',
		'name' => 'Acervo Editorial',
		'sub'  => 'Coletâneas, anais e livros',
		'href' => '#catalogo',
		'img'  => $img_dir . 'cena-02-biblioteca.webp',
	],
	[
		'num'  => '02',
		'name' => 'Voice & Science',
		'sub'  => 'Periódico científico',
		'href' => home_url( '/revista/' ),
		'img'  => $img_dir . 'portal-revista.webp',
	],
	[
		'num'  => '03',
		'name' => 'Direito & Pesquisa',
		'sub'  => 'Estudos e ensaios jurídicos',
		'href' => home_url( '/category/direito-e-pesquisa-juridica/' ),
		'img'  => $img_dir . 'portal-direito.webp',
	],
	[
		'num'  => '04',
		'name' => 'Clube de Autores',
		'sub'  => 'Páginas oficiais e obras',
		'href' => 'https://autores.editoravoice.com.br/',
		'img'  => $img_dir . 'portal-escrita.webp',
	],
	[
		'num'  => '05',
		'name' => 'Blog',
		'sub'  => 'Artigos em texto e áudio',
		'href' => home_url( '/blog/' ),
		'img'  => $img_dir . 'cena-03-pena-voz.webp',
	],
	[
		'num'  => '06',
		'name' => 'Publicar',
		'sub'  => 'Traga seu manuscrito',
		'href' => home_url( '/publicar/' ),
		'img'  => $img_dir . 'cena-04-portal-pagina.webp',
	],
];

$story_scenes = [
	[
		'kicker' => '01 · O Rascunho',
		'title'  => 'Primeiro, o silêncio vira traço.',
		'text'   => 'Entre cadernos, arquivos e pesquisas, uma ideia encontra a coragem de aparecer no papel.',
		'img'    => $img_dir . 'cena-01-grafite.webp',
		'cap_l'  => 'O primeiro traço',
		'cap_r'  => 'Do rascunho à clareza',
	],
	[
		'kicker' => '02 · A Curadoria',
		'title'  => 'Depois, o texto encontra forma.',
		'text'   => 'Revisão cuidadosa, arquitetura tipográfica e rigor para que cada argumento permaneça inteiro.',
		'img'    => $img_dir . 'cena-02-biblioteca.webp',
		'cap_l'  => 'Cuidado editorial',
		'cap_r'  => 'Tipografia e revisão',
	],
	[
		'kicker' => '03 · A Voz',
		'title'  => 'A página aprende a falar.',
		'text'   => 'Edições e artigos feitos para serem lidos com calma — ou ouvidos no caminho.',
		'img'    => $img_dir . 'cena-03-pena-voz.webp',
		'cap_l'  => 'Leitura e escuta',
		'cap_r'  => 'Presença em cada frase',
	],
	[
		'kicker' => '04 · O Leitor',
		'title'  => 'E a obra atravessa o portal.',
		'text'   => 'Com registro editorial, acesso aberto e permanência, o trabalho chega às mãos de quem precisa dele.',
		'img'    => $img_dir . 'cena-04-portal-pagina.webp',
		'cap_l'  => 'Acesso aberto',
		'cap_r'  => 'O livro no mundo',
	],
];

$blog_query = new WP_Query( [
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
] );

$mail_href = 'mailto:contato@editoravoice.com.br?subject=' . rawurlencode( 'Proposta editorial — Voice Editora' );
?>
<main id="conteudo">

  <nav class="vc-scrubber" aria-label="Navegação da página inicial">
    <button class="vc-scrub-btn is-active" type="button" data-target="abertura"><span class="lbl">Início</span><span class="vc-scrub-dot"></span></button>
    <button class="vc-scrub-btn" type="button" data-target="portais"><span class="lbl">Caminhos</span><span class="vc-scrub-dot"></span></button>
    <button class="vc-scrub-btn" type="button" data-target="oficio"><span class="lbl">Ofício</span><span class="vc-scrub-dot"></span></button>
    <button class="vc-scrub-btn" type="button" data-target="catalogo"><span class="lbl">Catálogo</span><span class="vc-scrub-dot"></span></button>
    <button class="vc-scrub-btn" type="button" data-target="revista-blog"><span class="lbl">Revista &amp; Blog</span><span class="vc-scrub-dot"></span></button>
    <button class="vc-scrub-btn" type="button" data-target="sobre"><span class="lbl">Contato</span><span class="vc-scrub-dot"></span></button>
  </nav>

  <!-- ABERTURA · MOTION SCROLL 35MM -->
  <section id="abertura" class="vc-hero" data-vc-section data-vc-frames-base="<?php echo esc_url( $frames_dir ); ?>" data-vc-frames-count="<?php echo (int) $frame_count; ?>">
    <div class="vc-hero-sticky">
      <div class="vc-hero-media" id="vcHeroMedia" aria-hidden="true">
        <img class="vc-hero-poster skip-lazy" id="vcHeroPoster" data-no-lazy="1" src="<?php echo esc_url( $img_dir . 'hero-poster.webp' ); ?>" alt="" fetchpriority="high" loading="eager" decoding="sync">
        <?php if ( $frame_count > 1 ) : ?>
          <canvas class="vc-hero-canvas" id="vcHeroCanvas"></canvas>
        <?php endif; ?>
        <div class="vc-hero-vignette"></div>
        <div class="vc-hero-scrim" id="vcHeroScrim"></div>
      </div>

      <div class="vc-hero-dust" id="vcHeroDust" aria-hidden="true"></div>
      <div class="vc-hero-watermark" id="vcHeroWatermark" aria-hidden="true">VOICE</div>

      <div class="vc-wrap vc-hero-stage">
        <div class="vc-hero-beat vc-hero-beat--1" id="vcHeroBeat1">
          <span class="vc-eyebrow">Voice Editora · Campo Mourão, PR</span>
          <h1 class="vc-hero-h1">Todo livro nasce<br>em <em>silêncio.</em></h1>
          <p class="vc-hero-sub">Antes de chegar às mãos do leitor, cada ideia pede tempo, rigor e uma casa que a escute.</p>
          <div class="vc-hero-actions">
            <a class="vc-btn-gold" href="#catalogo">Explorar o catálogo <span aria-hidden="true">&rarr;</span></a>
            <a class="vc-btn-ghost" href="<?php echo esc_url( home_url( '/publicar/' ) ); ?>">Publicar conosco</a>
          </div>
        </div>

        <div class="vc-hero-beat vc-hero-beat--2 is-inactive" id="vcHeroBeat2" aria-hidden="true">
          <span class="vc-eyebrow">A página desperta</span>
          <p class="vc-hero-h2">E ganha luz para <em>atravessar o mundo.</em></p>
          <div class="vc-hero-actions" style="justify-content: center; margin-top: 22px;">
            <a class="vc-btn-ghost" href="#portais">Entrar nos caminhos <span aria-hidden="true">&darr;</span></a>
          </div>
        </div>
      </div>

      <a class="vc-scroll-cue" id="vcScrollCue" href="#portais">
        <span>Role para abrir o livro</span>
        <span class="vc-scroll-line" aria-hidden="true"></span>
      </a>
    </div>
  </section>

  <!-- SEIS PORTAIS -->
  <section id="portais" class="vc-portals" data-vc-section>
    <div class="vc-wrap">
      <header class="vc-sec-head">
        <div>
          <span class="vc-eyebrow">Os caminhos da casa</span>
          <h2 class="vc-sec-title">Cada porta abre um <em>universo.</em></h2>
        </div>
        <p class="vc-sec-desc">Do livro impresso à pesquisa em acesso aberto, seis territórios onde a palavra encontra destino.</p>
      </header>

      <div class="vc-portals-grid">
        <?php foreach ( $portals as $p ) : ?>
          <a class="vc-portal-card" href="<?php echo esc_url( $p['href'] ); ?>">
            <div class="vc-portal-win">
              <span class="vc-portal-num"><?php echo esc_html( $p['num'] ); ?></span>
              <img src="<?php echo esc_url( $p['img'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" loading="lazy" decoding="async">
              <div class="vc-portal-lbl">
                <strong><?php echo esc_html( $p['name'] ); ?></strong>
                <span><?php echo esc_html( $p['sub'] ); ?></span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- OFÍCIO EDITORIAL (SCROLLTELLING) -->
  <section id="oficio" class="vc-story" data-vc-section>
    <div id="publicar" style="position: relative; top: -72px;" aria-hidden="true"></div>
    <div class="vc-story-track" id="vcStoryTrack" aria-label="Como nasce um livro na Voice Editora">
      <div class="vc-story-sticky">
        <div class="vc-wrap vc-story-shell">
          <div class="vc-story-steps">
            <svg class="vc-ink-river" viewBox="0 0 32 500" preserveAspectRatio="none" aria-hidden="true">
              <path d="M16 0 C 6 120, 26 240, 16 360 C 10 430, 20 470, 16 500" fill="none" stroke="rgba(201,164,92,0.18)" stroke-width="1.5"/>
              <path id="vcInkPath" d="M16 0 C 6 120, 26 240, 16 360 C 10 430, 20 470, 16 500" fill="none" stroke="#E5C687" stroke-width="2" stroke-linecap="round"/>
            </svg>

            <?php foreach ( $story_scenes as $idx => $sc ) : ?>
              <button class="vc-story-step<?php echo 0 === $idx ? ' is-active' : ''; ?>" type="button">
                <span class="vc-story-k"><?php echo esc_html( $sc['kicker'] ); ?></span>
                <h3><?php echo esc_html( $sc['title'] ); ?></h3>
                <p><?php echo esc_html( $sc['text'] ); ?></p>
              </button>
            <?php endforeach; ?>
          </div>

          <div>
            <div class="vc-story-stage">
              <?php foreach ( $story_scenes as $idx => $sc ) : ?>
                <figure class="vc-story-frame<?php echo 0 === $idx ? ' is-active' : ''; ?>">
                  <img src="<?php echo esc_url( $sc['img'] ); ?>" alt="<?php echo esc_attr( $sc['title'] ); ?>" loading="lazy" decoding="async">
                  <figcaption class="vc-story-cap">
                    <span><?php echo esc_html( $sc['cap_l'] ); ?></span>
                    <span><?php echo esc_html( $sc['cap_r'] ); ?></span>
                  </figcaption>
                </figure>
              <?php endforeach; ?>
            </div>

            <div class="vc-pillars">
              <div class="vc-pillar">
                <strong>ISBN &amp; Depósito</strong>
                <span>Registro formal em cada obra</span>
              </div>
              <div class="vc-pillar">
                <strong>Acesso Aberto</strong>
                <span>Leitura livre, sem barreiras</span>
              </div>
              <div class="vc-pillar">
                <strong>Texto &amp; Áudio</strong>
                <span>Feito para ler e ouvir</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CATÁLOGO & ESTANTE 3D -->
  <section id="catalogo" class="vc-catalog" data-vc-section>
    <div class="vc-wrap">
      <header class="vc-sec-head">
        <div>
          <span class="vc-eyebrow">Estante da Voice</span>
          <h2 class="vc-sec-title">Obras que já <em>ganharam mundo.</em></h2>
        </div>
        <p class="vc-sec-desc">Coletâneas jurídicas, anais de congressos e livros de autor publicados com cuidado tipográfico e leitura aberta.</p>
      </header>

      <?php
      $has_dflip = shortcode_exists( 'dflip' );
      $feat_json = wp_json_encode( [
        'title'   => $featured['title'],
        'type'    => $featured['type'],
        'year'    => $featured['year'],
        'pages'   => voice_pages_fmt( (int) $featured['pages'] ),
        'credit'  => $featured['credit'],
        'house'   => $featured['house'],
        'isbn'    => $featured['isbn'] ?? '',
        'pdf'     => $featured['pdf'] ?? '',
        'dflipId' => $has_dflip && ! empty( $featured['pdf'] ) ? 'df_vcbook1' : '',
        'cover'   => voice_cover_url( $featured['id'] ),
      ] );
      ?>
      <article class="vc-featured">
        <div>
          <span class="vc-eyebrow">Em destaque · <?php echo esc_html( (string) $featured['year'] ); ?></span>
          <h3 class="vc-sec-title" style="font-size: clamp(2rem, 3.6vw, 3.1rem);"><?php echo esc_html( $featured['title'] ); ?></h3>

          <dl class="vc-credits">
            <div class="vc-credit-row"><dt>Organização</dt><dd><?php echo esc_html( $featured['credit'] ); ?></dd></div>
            <div class="vc-credit-row"><dt>Instituição</dt><dd><?php echo esc_html( $featured['house'] ); ?></dd></div>
            <?php if ( ! empty( $featured['isbn'] ) ) : ?>
              <div class="vc-credit-row"><dt>ISBN</dt><dd class="tabular"><?php echo esc_html( $featured['isbn'] ); ?></dd></div>
            <?php endif; ?>
            <div class="vc-credit-row"><dt>Extensão</dt><dd class="tabular"><?php echo esc_html( voice_pages_fmt( (int) $featured['pages'] ) ); ?> páginas</dd></div>
          </dl>

          <div class="vc-hero-actions" style="margin-top: 24px;">
            <?php if ( ! empty( $featured['pdf'] ) ) : ?>
              <a class="vc-btn-gold" href="<?php echo esc_url( $featured['pdf'] ); ?>" target="_blank" rel="noopener"<?php echo $has_dflip ? ' data-dflip-open="df_vcbook1"' : ''; ?>>Ler obra <span aria-hidden="true">&rarr;</span></a>
            <?php endif; ?>
            <button class="vc-btn-ghost" type="button" data-open-book data-book-json="<?php echo esc_attr( (string) $feat_json ); ?>">Ficha da obra</button>
          </div>
        </div>

        <div class="vc-featured-stage">
          <button class="vc-book3d" type="button" style="--spine: 20px; --spine-bg: <?php echo esc_attr( $featured['bg'] ); ?>;" data-open-book data-book-json="<?php echo esc_attr( (string) $feat_json ); ?>" aria-label="Abrir ficha de <?php echo esc_attr( $featured['title'] ); ?>">
            <span class="vc-book3d-spine" aria-hidden="true"></span>
            <span class="vc-book3d-front">
              <img src="<?php echo esc_url( voice_cover_url( $featured['id'] ) ); ?>" alt="Capa de <?php echo esc_attr( $featured['title'] ); ?>" loading="lazy" decoding="async">
            </span>
          </button>
        </div>
      </article>

      <div class="vc-toolbar">
        <div class="vc-filters" role="group" aria-label="Filtrar catálogo por tipo">
          <?php foreach ( $types as $i => $t ) : ?>
            <button class="vc-pill<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" data-book-filter="<?php echo esc_attr( $t ); ?>"><?php echo esc_html( $t ); ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="vc-books-grid">
        <?php foreach ( $books as $b_idx => $b ) :
          $spine_px  = max( 11, min( 26, (int) round( 10 + ( (int) $b['pages'] / 768 ) * 16 ) ) );
          $df_dom_id = $has_dflip && ! empty( $b['pdf'] ) ? 'df_vcbook' . ( $b_idx + 1 ) : '';
          $b_json    = wp_json_encode( [
            'title'   => $b['title'],
            'type'    => $b['type'],
            'year'    => $b['year'],
            'pages'   => voice_pages_fmt( (int) $b['pages'] ),
            'credit'  => $b['credit'],
            'house'   => $b['house'],
            'isbn'    => $b['isbn'] ?? '',
            'pdf'     => $b['pdf'] ?? '',
            'dflipId' => $df_dom_id,
            'cover'   => voice_cover_url( $b['id'] ),
          ] );
        ?>
          <button class="vc-book-card" type="button" data-book-card data-book-type="<?php echo esc_attr( $b['type'] ); ?>" data-open-book data-book-json="<?php echo esc_attr( (string) $b_json ); ?>">
            <div class="vc-book-thumb">
              <div class="vc-book-mini" style="--spine: <?php echo (int) $spine_px; ?>px; --spine-bg: <?php echo esc_attr( $b['bg'] ); ?>;">
                <img src="<?php echo esc_url( voice_cover_url( $b['id'] ) ); ?>" alt="Capa de <?php echo esc_attr( $b['title'] ); ?>" loading="lazy" decoding="async">
              </div>
            </div>
            <div>
              <span class="vc-book-top"><?php echo esc_html( $b['type'] ); ?> · <?php echo esc_html( (string) $b['year'] ); ?></span>
              <h4><?php echo esc_html( $b['title'] ); ?></h4>
              <p><?php echo esc_html( $b['house'] ); ?></p>
              <div class="vc-book-foot">
                <span class="tabular"><?php echo esc_html( voice_pages_fmt( (int) $b['pages'] ) ); ?> p.</span>
                <strong><?php echo ! empty( $b['pdf'] ) ? 'Abrir obra →' : 'Ver ficha →'; ?></strong>
              </div>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="vc-partners">
        <span class="vc-partners-k">Instituições que publicam com a Voice</span>
        <div class="vc-partners-list">
          <span>OAB Subseção Maringá</span>
          <span>Faculdade Maringá</span>
          <span>Uningá</span>
        </div>
      </div>

      <div class="vc-rev-banner" style="margin-top: 48px; background-image: url('<?php echo esc_url( $img_dir . 'portal-escrita.webp' ); ?>');">
        <div>
          <span class="vc-eyebrow">Vitrine Oficial · Selo Voice Editora</span>
          <h3>Clube de <em>Autores</em></h3>
          <p>Todo autor que publica com a Voice Editora ganha sua página oficial permanente, com biografia, capas, sinopses e links diretos de leitura e compra.</p>
          <div class="vc-rev-tags">
            <span class="vc-rev-tag">Página exclusiva</span>
            <span class="vc-rev-tag">Catálogo autoral</span>
            <span class="vc-rev-tag">Amazon KDP</span>
          </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 12px; align-items: flex-start;">
          <a class="vc-btn-gold" href="https://autores.editoravoice.com.br/">Conhecer o Clube de Autores <span aria-hidden="true">&rarr;</span></a>
          <a class="vc-btn-ghost" href="<?php echo esc_url( home_url( '/publicar/' ) ); ?>">Quero publicar meu livro</a>
        </div>
      </div>
    </div>
  </section>

  <!-- REVISTA & BLOG -->
  <section id="revista-blog" class="vc-journal" data-vc-section>
    <div class="vc-wrap">
      <div class="vc-rev-banner" style="background-image: url('<?php echo esc_url( $img_dir . 'portal-revista.webp' ); ?>');">
        <div>
          <span class="vc-eyebrow">Periódico Científico · Acesso Aberto</span>
          <h3>Revista Voice <em>&amp; Science</em></h3>
          <p>Ciência, tecnologia e sociedade em diálogo aberto. A chamada para o primeiro volume recebe artigos inéditos até 8 de março de 2027.</p>
          <div class="vc-rev-tags">
            <span class="vc-rev-tag">Direito</span>
            <span class="vc-rev-tag">Tecnologia</span>
            <span class="vc-rev-tag">Humanidades</span>
            <span class="vc-rev-tag">Vol. 1 · n. 1</span>
          </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 12px; align-items: flex-start;">
          <a class="vc-btn-gold" href="<?php echo esc_url( home_url( '/revista/#submissao' ) ); ?>">Enviar um artigo <span aria-hidden="true">&rarr;</span></a>
          <a class="vc-btn-ghost" href="<?php echo esc_url( home_url( '/revista/' ) ); ?>">Normas e chamada</a>
        </div>
      </div>

      <header class="vc-sec-head">
        <div>
          <span class="vc-eyebrow">Blog da Voice</span>
          <h2 class="vc-sec-title">Palavras para ler <em>e ouvir.</em></h2>
        </div>
        <a class="vc-btn-ghost" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Todos os artigos <span aria-hidden="true">&rarr;</span></a>
      </header>

      <?php if ( $blog_query->have_posts() ) : ?>
        <div class="vc-blog-grid">
          <?php while ( $blog_query->have_posts() ) : $blog_query->the_post();
            $cat       = voice_post_category();
            $audio_url = voice_post_audio_url();
            $mins      = voice_reading_time();
          ?>
            <article class="vc-post-card">
              <a class="vc-post-thumb" href="<?php the_permalink(); ?>">
                <?php if ( has_post_thumbnail() ) : ?>
                  <?php the_post_thumbnail( 'large', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
                <?php else : ?>
                  <img src="<?php echo esc_url( $img_dir . 'cena-03-pena-voz.webp' ); ?>" alt="" loading="lazy" decoding="async">
                <?php endif; ?>
                <?php if ( $audio_url ) : ?>
                  <span class="vc-audio-chip">&#9654; Ouvir</span>
                <?php endif; ?>
              </a>
              <div class="vc-post-body">
                <?php if ( $cat ) : ?>
                  <span class="vc-book-top"><?php echo esc_html( $cat->name ); ?></span>
                <?php endif; ?>
                <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '…' ) ); ?></p>
                <div class="vc-post-foot">
                  <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
                  <span><?php echo (int) $mins; ?> min</span>
                </div>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- A MESA DO EDITOR (SOBRE & CONTATO) -->
  <section id="sobre" class="vc-desk" data-vc-section>
    <img class="vc-desk-bg" src="<?php echo esc_url( $img_dir . 'mesa-editor.webp' ); ?>" alt="" loading="lazy" decoding="async" aria-hidden="true">
    <div class="vc-desk-vig" aria-hidden="true"></div>

    <div class="vc-wrap vc-desk-grid">
      <div>
        <span class="vc-eyebrow">Da nossa mesa para a sua estante</span>
        <h2 class="vc-sec-title" style="max-width: 14ch;">Publicar é dar permanência ao que <em>merece ficar.</em></h2>
      </div>

      <div id="contato" class="vc-desk-card">
        <span class="vc-eyebrow">Campo Mourão, PR · Voice Editora</span>
        <h2>Toda obra começa com uma <em>conversa.</em></h2>
        <p>Se você organiza uma coletânea, coordena um encontro acadêmico ou guarda um manuscrito pronto para ganhar forma, nossa mesa está aberta.</p>

        <div class="vc-desk-actions">
          <a class="vc-desk-primary" href="<?php echo esc_url( $mail_href ); ?>">
            <span>Enviar proposta por e-mail</span>
            <span aria-hidden="true">&rarr;</span>
          </a>
          <a class="vc-desk-sec" href="<?php echo esc_url( home_url( '/revista/#submissao' ) ); ?>">
            <span>Submeter artigo na Revista</span>
            <span aria-hidden="true">&rarr;</span>
          </a>
          <a class="vc-desk-sec" href="mailto:contato@editoravoice.com.br">
            <span>contato@editoravoice.com.br</span>
            <span aria-hidden="true">&nearr;</span>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<!-- MODAL FICHA DA OBRA -->
<div class="vc-modal" id="vcBookModal" role="dialog" aria-modal="true" aria-labelledby="vcModalTitle" aria-hidden="true">
  <div class="vc-modal-box">
    <button class="vc-modal-close" id="vcModalClose" type="button" aria-label="Fechar ficha">&times;</button>
    <img class="vc-modal-cover" id="vcModalCover" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" decoding="async">
    <div>
      <span class="vc-eyebrow" id="vcModalType"></span>
      <h3 class="vc-modal-title" id="vcModalTitle"></h3>
      <dl class="vc-credits" style="margin: 18px 0 22px;">
        <div class="vc-credit-row"><dt>Créditos</dt><dd id="vcModalCredit"></dd></div>
        <div class="vc-credit-row"><dt>Instituição</dt><dd id="vcModalHouse"></dd></div>
        <div class="vc-credit-row"><dt>Edição</dt><dd id="vcModalPages"></dd></div>
        <div class="vc-credit-row"><dt>ISBN</dt><dd class="tabular" id="vcModalIsbn"></dd></div>
      </dl>
      <div class="vc-hero-actions" style="margin-top: 20px;">
        <a class="vc-btn-gold" id="vcModalFlip" href="#" target="_blank" rel="noopener">Ler obra <span aria-hidden="true">&rarr;</span></a>
        <a class="vc-btn-ghost" id="vcModalPdf" href="#" target="_blank" rel="noopener">Baixar PDF <span aria-hidden="true">&nearr;</span></a>
      </div>
    </div>
  </div>
</div>

<?php if ( $has_dflip ) : ?>
<div class="vc-dflip-pool" aria-hidden="true">
  <?php foreach ( $books as $b_idx => $b ) :
    if ( ! empty( $b['pdf'] ) ) {
      voice_render_dflip_trigger( 'vcbook' . ( $b_idx + 1 ), $b['pdf'], $b['title'], $b['id'] );
    }
  endforeach; ?>
</div>
<?php endif; ?>

<?php get_footer();
