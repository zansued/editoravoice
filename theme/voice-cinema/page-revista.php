<?php
/**
 * Página da Revista Voice & Science (slug "revista").
 * Preserva 100% da estrutura CBISSN/IBICT, datas reais da chamada do Vol. 1 n. 1,
 * âncoras existentes (#apresentacao, #edicao-atual, #edicoes, #normas, #avaliacao, #expediente, #submissao)
 * e integração direta com o formulário de submissão Fluent Forms.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$mail     = 'contato@editoravoice.com.br';
$subject  = 'Submissão de artigo: Vol. 1, n. 1';
$mailto   = 'mailto:' . $mail . '?subject=' . rawurlencode( $subject );
$sections = [
	'apresentacao' => 'Apresentação',
	'edicao-atual' => 'Edição atual',
	'edicoes'      => 'Edições anteriores',
	'normas'       => 'Normas para autores',
	'avaliacao'    => 'Avaliação e ética',
	'expediente'   => 'Expediente',
	'submissao'    => 'Submissão',
];
$form_id  = voice_sub_form_id();
$rules    = [
	'O artigo deve ser inédito e não estar em avaliação em outro periódico.',
	$form_id
		? 'Envie o texto em formato .docx, sem identificação de autoria no arquivo. Os dados dos autores vão no formulário de envio, não no arquivo.'
		: 'Envie o texto em formato .docx, sem identificação de autoria no arquivo. Os dados dos autores vão no corpo do e-mail de envio, não no arquivo.',
	'Extensão entre 12 e 25 páginas, incluindo referências.',
	'Inclua título em português e em inglês, resumo e abstract de até 250 palavras, e de três a cinco palavras-chave.',
	'Siga as normas da ABNT: NBR 6022 para a estrutura do artigo, NBR 10520 para citações e NBR 6023 para referências.',
	'Cada artigo pode ter até três autores. Não exigimos titulação: estudantes, profissionais e pesquisadores independentes podem publicar. O que conta é a qualidade do texto.',
];
$calendar = [
	[ '7 dez. 2026', 'Chamada aberta', 'Início do recebimento de artigos.' ],
	[ '8 mar. 2027', 'Fim do prazo', 'Último dia para enviar o artigo.' ],
	[ 'Depois do prazo', 'Avaliação', 'Triagem editorial e pareceres.' ],
	[ '2027', 'Publicação', 'Vol. 1, n. 1, com pelo menos cinco artigos.' ],
];
$allowed       = [ 'mark' => [ 'class' => true ] ];
$template_docx = get_theme_file_uri( 'assets/docs/Revista-Voice-Science-Template-Submissao.docx' );
$modelo_pdf    = get_theme_file_uri( 'assets/docs/Revista-Voice-Science-Modelo-Oficial-Diagramacao.pdf' );
$has_dflip     = shortcode_exists( 'dflip' );
?>
<main id="conteudo">
  <header class="vc-rev-hero">
    <div class="vc-wrap">
      <div class="vc-rev-hero-grid">
        <div>
          <span class="vc-eyebrow">Periódico científico · Editora Voice</span>
          <h1>Revista Voice <em>&amp; Science</em></h1>
          <p class="vc-rev-subtitle">Ciência, Tecnologia e Sociedade</p>
          <p class="vc-rev-lede">Periódico de acesso aberto dedicado a pesquisas em Direito, tecnologia e humanidades. A revista está em formação e recebe artigos inéditos para o seu primeiro número.</p>
          <div class="vc-hero-actions" style="margin-top: 28px;">
            <a class="vc-btn-gold" href="#submissao">Enviar um artigo <span aria-hidden="true">&rarr;</span></a>
            <a class="vc-btn-ghost" href="#normas">Normas para autores</a>
          </div>
        </div>

        <dl class="vc-rev-facts">
          <div><dt>Periodicidade</dt><dd>Anual</dd></div>
          <div><dt>Formato</dt><dd>Só on-line</dd></div>
          <div><dt>Acesso</dt><dd>Aberto e gratuito</dd></div>
          <div><dt>ISSN</dt><dd>Ainda não atribuído</dd></div>
        </dl>
      </div>

      <ol class="vc-rev-cal" aria-label="Calendário do Volume 1, número 1">
        <?php foreach ( $calendar as $c ) : ?>
          <li>
            <span><?php echo esc_html( $c[0] ); ?></span>
            <h3><?php echo esc_html( $c[1] ); ?></h3>
            <p><?php echo esc_html( $c[2] ); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </header>

  <div class="vc-rev-body">
    <div class="vc-wrap vc-rev-layout">
      <nav class="vc-rev-toc" aria-label="Seções da revista">
        <span class="vc-rev-toc-title">Sumário</span>
        <ol>
          <?php $i = 0; foreach ( $sections as $id => $label ) : $i++; ?>
            <li><a href="#<?php echo esc_attr( $id ); ?>"><span aria-hidden="true">0<?php echo (int) $i; ?></span><?php echo esc_html( $label ); ?></a></li>
          <?php endforeach; ?>
        </ol>
      </nav>

      <div>
        <section id="apresentacao" class="vc-rev-sec" aria-labelledby="h-apresentacao">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">01</span><h2 id="h-apresentacao">Apresentação</h2></header>
          <p>A Revista Voice &amp; Science publica artigos científicos inéditos sobre as relações entre ciência, tecnologia e sociedade, com atenção especial ao Direito.</p>
          <p>É editada pela Editora Voice e tem acesso aberto: todo o conteúdo pode ser lido gratuitamente, sem cadastro. O ISSN será solicitado ao IBICT depois da publicação do primeiro número completo.</p>
          <ul class="vc-rev-areas" aria-label="Áreas temáticas">
            <li>Direito</li>
            <li>Tecnologia</li>
            <li>Humanidades</li>
          </ul>
        </section>

        <section id="edicao-atual" class="vc-rev-sec" aria-labelledby="h-edicao">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">02</span><h2 id="h-edicao">Edição atual</h2></header>
          <p><strong>Vol. 1, n. 1 (2027) — Em preparação.</strong> Os artigos aprovados aparecerão aqui, cada um com resumo, autoria e arquivo em PDF aberto à leitura.</p>
          <p>A chamada para este número permanece aberta de <strong>7 de dezembro de 2026</strong> a <strong>8 de março de 2027</strong>.</p>
        </section>

        <section id="edicoes" class="vc-rev-sec" aria-labelledby="h-edicoes">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">03</span><h2 id="h-edicoes">Edições anteriores</h2></header>
          <p>Ainda não há números anteriores. Esta lista cresce a cada edição publicada.</p>
        </section>

        <section id="normas" class="vc-rev-sec" aria-labelledby="h-normas">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">04</span><h2 id="h-normas">Normas para autores</h2></header>
          <p>Leia atentamente antes de enviar seu manuscrito.</p>

          <div class="vc-rev-template">
            <div>
              <span class="vc-eyebrow">Modelo oficial · Vol. 1, n. 1</span>
              <h3>Escreva direto no modelo da revista</h3>
              <p>Arquivo Word (<code>.docx</code>) pronto para avaliação duplo-cega, com estilos configurados, normas ABNT (NBR 6022, 10520:2023 e 6023) e licença CC BY 4.0.</p>
            </div>
            <div class="vc-rev-template-actions">
              <a class="vc-btn-gold" href="<?php echo esc_url( $template_docx ); ?>" download="Revista-Voice-Science-Template-Submissao.docx">Baixar modelo (.docx) <span aria-hidden="true">&darr;</span></a>
              <a class="vc-btn-ghost" href="<?php echo esc_url( $modelo_pdf ); ?>" target="_blank" rel="noopener"<?php echo $has_dflip ? ' data-dflip-open="df_vcrevmodelo"' : ''; ?>>Ver exemplo diagramado <span aria-hidden="true">&rarr;</span></a>
            </div>
          </div>

          <ol class="vc-rev-rules">
            <?php foreach ( $rules as $n => $rule ) : ?>
              <li>
                <span aria-hidden="true">0<?php echo (int) $n + 1; ?></span>
                <p><?php echo wp_kses( $rule, $allowed ); ?></p>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>

        <section id="avaliacao" class="vc-rev-sec" aria-labelledby="h-avaliacao">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">05</span><h2 id="h-avaliacao">Avaliação e ética</h2></header>
          <p>Cada artigo passa primeiro por uma triagem editorial. Nela, uma ferramenta de inteligência artificial ajuda o editor a conferir as normas, a originalidade e a coerência do texto. A ferramenta é configurada para não usar os artigos em treinamento, e a decisão de seguir ou não é sempre do editor.</p>
          <p>Os artigos aprovados na triagem são avaliados por dois pareceristas, sem que autores e pareceristas conheçam a identidade uns dos outros. Nenhum artigo é aceito ou recusado só pela inteligência artificial.</p>
          <p>Os autores mantêm os direitos sobre o texto e autorizam sua publicação sob a licença <a href="https://creativecommons.org/licenses/by/4.0/deed.pt-br" rel="license">Creative Commons Atribuição 4.0 (CC BY 4.0)</a>. Plágio, autoplágio e fabricação de dados levam à recusa ou à retratação do artigo.</p>
          <p>Leia também a <a href="<?php echo esc_url( home_url( '/politica-de-etica/' ) ); ?>">política de ética</a> e a <a href="<?php echo esc_url( home_url( '/politica-editorial/' ) ); ?>">política editorial</a> da Voice.</p>
        </section>

        <section id="expediente" class="vc-rev-sec" aria-labelledby="h-expediente">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">06</span><h2 id="h-expediente">Expediente</h2></header>
          <dl class="vc-rev-dl">
            <div><dt>Editora</dt><dd>Editora Voice · Campo Mourão, PR</dd></div>
            <div><dt>Editor-chefe</dt><dd>Guilherme Zanini de Sá</dd></div>
            <div><dt>Conselho editorial</dt><dd>Em composição<?php echo voice_todo( 'nomes, titulação e instituição de cada membro, com autorização deles' ); ?></dd></div>
            <div><dt>Contato</dt><dd><a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a></dd></div>
          </dl>
        </section>

        <section id="submissao" class="vc-rev-sec" aria-labelledby="h-submissao">
          <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">07</span><h2 id="h-submissao">Submissão</h2></header>
          <p>A revista recebe artigos em fluxo contínuo. A chamada do <strong>Vol. 1, n. 1</strong> fica aberta até <strong>8 de março de 2027</strong>.</p>

          <div class="vc-rev-sub-tip">
            <span><strong>Modelo obrigatório em Word (.docx):</strong> estruturado para avaliação duplo-cega, sem identificação de autoria no arquivo.</span>
            <a href="<?php echo esc_url( $template_docx ); ?>" download="Revista-Voice-Science-Template-Submissao.docx">Baixar modelo (.docx) &darr;</a>
          </div>

          <div class="vc-rev-send">
            <div class="vc-rev-form-box">
              <?php if ( $form_id ) : ?>
                <?php echo do_shortcode( '[fluentform id="' . $form_id . '"]' ); // phpcs:ignore ?>
                <p style="margin-top: 14px; font-size: 0.88rem;">Seus dados são usados apenas para avaliar e publicar o artigo. Consulte a <a href="<?php echo esc_url( home_url( '/politicas-de-privacidade/' ) ); ?>">política de privacidade</a>.</p>
              <?php else : ?>
                <p><strong>Envie o arquivo .docx por e-mail para:</strong></p>
                <p><a href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $mail ); ?></a></p>
                <p>Assunto: “<?php echo esc_html( $subject ); ?>”. No corpo da mensagem, informe nome completo, e-mail e, se houver, formação, instituição e ORCID de cada autor.</p>
              <?php endif; ?>
            </div>

            <aside class="vc-rev-mail-box">
              <span class="vc-eyebrow" style="margin-bottom: 10px;">Depois do envio</span>
              <ul>
                <li>Confirmação de recebimento</li>
                <li>Triagem editorial</li>
                <li>Avaliação por pareceristas</li>
                <li>Retorno ao autor responsável</li>
              </ul>
              <p>Todas as etapas são comunicadas por e-mail.</p>
              <?php if ( $form_id ) : ?>
                <p style="margin-top: 16px; border-top: 1px solid rgba(201,164,92,0.25); padding-top: 14px;">Prefere enviar por e-mail?<br><a href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $mail ); ?></a></p>
              <?php endif; ?>
            </aside>
          </div>
        </section>
      </div>
    </div>
  </div>
</main>
<?php if ( $has_dflip ) : ?>
<div class="vc-dflip-pool" aria-hidden="true">
  <?php voice_render_dflip_trigger( 'vcrevmodelo', $modelo_pdf, 'Revista Voice & Science — Modelo Oficial de Diagramação', 'modelo-revista-voice-science' ); ?>
</div>
<?php endif; ?>
<?php get_footer();
