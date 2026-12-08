<?php
/**
 * Página da Revista Voice & Science (slug "revista"), na identidade "Vanguarda tipográfica" (D7, D9).
 * Estrutura exigida pelo CBISSN/IBICT: Apresentação, Edição atual, Edições anteriores, Normas, Expediente, Submissão.
 * Só dados reais (D1). Pendências do editor: voice_todo(), visível só para quem edita páginas.
 * Os ids das seções (#apresentacao, #edicoes, #normas, #expediente, #submissao...) são usados pela home
 * e pelos redirecionamentos de voice_legacy_redirects(): não renomear.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$mail     = 'contato@editoravoice.com.br';
$subject  = 'Submissão de artigo: Vol. 1, n. 1';
$mailto   = 'mailto:' . $mail . '?subject=' . rawurlencode( $subject );
$arrow    = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$sections = [
	'apresentacao' => 'Apresentação',
	'edicao-atual' => 'Edição atual',
	'edicoes'      => 'Edições anteriores',
	'normas'       => 'Normas para autores',
	'avaliacao'    => 'Avaliação e ética',
	'expediente'   => 'Expediente',
	'submissao'    => 'Submissão',
];
$rules = [
	'O artigo deve ser inédito e não estar em avaliação em outro periódico.',
	'Envie o texto em formato .docx, sem identificação de autoria no arquivo. Os dados dos autores vão no formulário de envio, não no arquivo.',
	'Extensão entre 12 e 25 páginas, incluindo referências.',
	'Inclua título em português e em inglês, resumo e abstract de até 250 palavras, e de três a cinco palavras-chave.',
	'Siga as normas da ABNT: NBR 6022 para a estrutura do artigo, NBR 10520 para citações e NBR 6023 para referências.',
	'Cada artigo pode ter até três autores. Não exigimos titulação: estudantes, profissionais e pesquisadores independentes podem publicar. O que conta é a qualidade do texto.',
];
// Calendário da chamada do Vol. 1, n. 1 (docs/chamada-vol1-n1.md). Sem data inventada para avaliação e publicação.
$calendar = [
	[ '7 dez. 2026', 'Chamada aberta', 'Início do recebimento de artigos.' ],
	[ '8 mar. 2027', 'Fim do prazo', 'Último dia para enviar o artigo.' ],
	[ 'Depois do prazo', 'Avaliação', 'Triagem editorial e pareceres.' ],
	[ '2027', 'Publicação', 'Vol. 1, n. 1, com pelo menos cinco artigos.' ],
];
$allowed = [ 'mark' => [ 'class' => true ] ];
?>
<main id="conteudo" class="vt jr">
  <div class="vt-wrap">

    <div class="jr-open">
      <header class="vt-panel jr-hero">
        <p class="vt-kicker">Periódico científico · Voice Editora</p>
        <h1 class="jr-hero__title">
          <span class="jr-hero__serif">Revista</span>
          <span class="jr-hero__block">Voice <span class="jr-hero__amp">&amp;</span> Science</span>
        </h1>
        <div class="jr-hero__foot">
          <p class="jr-hero__sub">Ciência, Tecnologia e Sociedade</p>
          <p class="jr-hero__lede">Periódico de acesso aberto, dedicado a pesquisas em Direito, tecnologia e humanidades. A revista está em formação e recebe artigos para o seu primeiro número.</p>
        </div>
      </header>

      <a class="vt-panel vt-cta jr-cta" href="#submissao">
        <small>Chamada aberta · Vol. 1, n. 1</small>
        <span>Enviar um artigo</span>
        <small class="jr-cta__date">até 8 de março de 2027 <?php echo $arrow; // phpcs:ignore ?></small>
      </a>

      <dl class="vt-panel jr-facts">
        <div><dt class="vt-label">Periodicidade</dt><dd>Anual</dd></div>
        <div><dt class="vt-label">Formato</dt><dd>Só on-line</dd></div>
        <div><dt class="vt-label">Acesso</dt><dd>Aberto e gratuito</dd></div>
        <div><dt class="vt-label">ISSN</dt><dd>Ainda não atribuído</dd></div>
      </dl>
    </div>

    <nav class="jr-index" aria-label="Seções da revista">
      <ol>
        <?php $i = 0; foreach ( $sections as $id => $label ) : $i++; ?>
          <li><a href="#<?php echo esc_attr( $id ); ?>"><span aria-hidden="true"><?php echo (int) $i; ?></span><?php echo esc_html( $label ); ?></a></li>
        <?php endforeach; ?>
      </ol>
    </nav>

    <section id="apresentacao" class="vt-section jr-section" aria-labelledby="h-apresentacao">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">1</span><h2 id="h-apresentacao">Apresentação</h2></header>
      <div class="jr-split">
        <div class="vt-panel jr-text">
          <p class="jr-big">A Revista Voice &amp; Science publica artigos científicos inéditos sobre as relações entre ciência, tecnologia e sociedade, com atenção especial ao Direito.</p>
          <p>É editada pela Voice Editora e tem acesso aberto: todo o conteúdo pode ser lido gratuitamente, sem cadastro. O ISSN será solicitado ao IBICT depois da publicação do primeiro número completo.</p>
        </div>
        <ul class="jr-areas" aria-label="Áreas">
          <li class="vt-panel is-cobalt"><span class="vt-label">Área</span><span>Direito</span></li>
          <li class="vt-panel is-ink"><span class="vt-label">Área</span><span>Tecnologia</span></li>
          <li class="vt-panel"><span class="vt-label">Área</span><span>Humanidades</span></li>
        </ul>
      </div>
    </section>

    <section id="edicao-atual" class="vt-section jr-section" aria-labelledby="h-edicao">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">2</span><h2 id="h-edicao">Edição atual</h2><p>Os artigos aprovados aparecerão aqui, cada um com resumo, autoria e PDF.</p></header>
      <div class="jr-issue">
        <div class="vt-panel jr-issue__card">
          <span class="vt-label">Em preparação</span>
          <p class="jr-issue__num"><span>Vol. 1</span> <span>n. 1</span></p>
          <p class="jr-issue__year">2027</p>
        </div>
        <ol class="jr-calendar">
          <?php foreach ( $calendar as $c ) : ?>
            <li class="vt-panel"><span class="jr-calendar__when"><?php echo esc_html( $c[0] ); ?></span><h3><?php echo esc_html( $c[1] ); ?></h3><p><?php echo esc_html( $c[2] ); ?></p></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

    <section id="edicoes" class="vt-section jr-section" aria-labelledby="h-edicoes">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">3</span><h2 id="h-edicoes">Edições anteriores</h2></header>
      <p class="vt-panel jr-empty">Ainda não há números anteriores. Esta lista cresce a cada edição publicada.</p>
    </section>

    <section id="normas" class="vt-section jr-section" aria-labelledby="h-normas">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">4</span><h2 id="h-normas">Normas para autores</h2><p>Leia antes de enviar.</p></header>
      <ol class="jr-rules">
        <?php foreach ( $rules as $n => $rule ) : ?>
          <li class="vt-panel"><span class="jr-rules__n" aria-hidden="true"><?php echo (int) $n + 1; ?></span><p><?php echo wp_kses( $rule, $allowed ); ?></p></li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section id="avaliacao" class="vt-section jr-section" aria-labelledby="h-avaliacao">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">5</span><h2 id="h-avaliacao">Avaliação e ética</h2></header>
      <div class="vt-panel jr-text jr-text--wide">
        <p>Cada artigo passa primeiro por uma triagem editorial. Nela, uma ferramenta de inteligência artificial ajuda o editor a conferir as normas, a originalidade e a coerência do texto. A ferramenta é configurada para não usar os artigos em treinamento, e a decisão de seguir ou não é sempre do editor.</p>
        <p>Os artigos aprovados na triagem são avaliados por dois pareceristas, sem que autores e pareceristas conheçam a identidade uns dos outros. Nenhum artigo é aceito ou recusado só pela inteligência artificial.</p>
        <p>Os autores mantêm os direitos sobre o texto e autorizam sua publicação sob a licença <a href="https://creativecommons.org/licenses/by/4.0/deed.pt-br" rel="license">Creative Commons Atribuição 4.0 (CC BY 4.0)</a>. Plágio, autoplágio e fabricação de dados levam à recusa ou à retratação do artigo.</p>
        <p>Leia também a <a href="<?php echo esc_url( home_url( '/politica-de-etica/' ) ); ?>">política de ética</a> e a <a href="<?php echo esc_url( home_url( '/politica-editorial/' ) ); ?>">política editorial</a> da Voice.</p>
      </div>
    </section>

    <section id="expediente" class="vt-section jr-section" aria-labelledby="h-expediente">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">6</span><h2 id="h-expediente">Expediente</h2></header>
      <dl class="jr-masthead">
        <div class="vt-panel"><dt class="vt-label">Editora</dt><dd>Voice Editora</dd></div>
        <div class="vt-panel"><dt class="vt-label">Editor-chefe</dt><dd>Guilherme Zanini de Sá</dd></div>
        <div class="vt-panel"><dt class="vt-label">Conselho editorial</dt><dd>Em composição<?php echo voice_todo( 'nomes, titulação e instituição de cada membro, com autorização deles' ); ?></dd></div>
        <div class="vt-panel"><dt class="vt-label">Contato</dt><dd><a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a></dd></div>
      </dl>
    </section>

    <section id="submissao" class="vt-section jr-section" aria-labelledby="h-submissao">
      <header class="vt-head"><span class="vt-head__n" aria-hidden="true">7</span><h2 id="h-submissao">Submissão</h2><p>Chamada do Vol. 1, n. 1 aberta até 8 de março de 2027.</p></header>
      <div class="jr-send">
        <?php $form_id = voice_sub_form_id(); if ( $form_id ) : ?>
        <div class="vt-panel jr-form">
          <?php echo do_shortcode( '[fluentform id="' . $form_id . '"]' ); // phpcs:ignore ?>
          <p class="jr-privacy">Seus dados são usados só para avaliar e publicar o artigo. Veja a <a href="<?php echo esc_url( home_url( '/politicas-de-privacidade/' ) ); ?>">política de privacidade</a>.</p>
        </div>
        <?php else : ?>
        <div class="vt-panel jr-send__mail jr-send__mail--main">
          <span class="vt-label">Envie o arquivo .docx para</span>
          <a href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $mail ); ?></a>
          <p>Assunto: “<?php echo esc_html( $subject ); ?>”. No corpo, o nome, o e-mail e, se tiver, a formação, a instituição e o ORCID de cada autor.</p>
        </div>
        <?php endif; ?>
        <aside class="jr-side">
          <div class="vt-panel jr-send__list">
            <span class="vt-label">Depois do envio</span>
            <ul>
              <li>Confirmação</li>
              <li>Triagem</li>
              <li>Pareceres</li>
              <li>Resultado</li>
            </ul>
            <p>Tudo pelo e-mail do autor responsável.</p>
          </div>
          <?php if ( $form_id ) : ?>
          <div class="vt-panel jr-send__mail">
            <span class="vt-label">Prefere e-mail?</span>
            <a href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $mail ); ?></a>
            <p>Assunto: “<?php echo esc_html( $subject ); ?>”. No corpo, o nome, o e-mail e, se tiver, a formação, a instituição e o ORCID de cada autor.</p>
          </div>
          <?php endif; ?>
        </aside>
      </div>
      <p class="jr-note">A revista recebe artigos em fluxo contínuo. A chamada do Vol. 1, n. 1 vai até 8 de março de 2027.</p>
    </section>

  </div>
</main>
<?php
get_footer();
