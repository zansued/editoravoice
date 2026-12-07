<?php
/**
 * Página da Revista Voice & Science (slug "revista").
 * Estrutura exigida pelo CBISSN/IBICT. Pendências: voice_todo(), visível só para editores.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="conteudo" class="rv">
  <section class="rv-hero">
    <div class="wrap rv-hero__grid">
      <div>
        <h1>Revista Voice &amp; Science</h1>
        <p class="rv-hero__sub">Ciência, Tecnologia e Sociedade</p>
        <p class="lede">Periódico de acesso aberto da Editora Voice, dedicado a pesquisas em Direito, tecnologia e humanidades. A revista está em formação: recebe artigos para o seu primeiro número.</p>
        <a class="btn btn--light" href="#submissao">Enviar um artigo</a>
      </div>
    </div>
  </section>

  <div class="wrap rv-body">
    <nav class="rv-toc" aria-label="Seções da revista">
      <ol>
        <li><a href="#apresentacao">Apresentação</a></li>
        <li><a href="#edicao-atual">Edição atual</a></li>
        <li><a href="#edicoes">Edições anteriores</a></li>
        <li><a href="#normas">Normas para autores</a></li>
        <li><a href="#avaliacao">Avaliação e ética</a></li>
        <li><a href="#expediente">Expediente</a></li>
        <li><a href="#submissao">Submissão</a></li>
      </ol>
    </nav>

    <div class="rv-content">
      <section id="apresentacao">
        <h2>Apresentação</h2>
        <p>A Revista Voice &amp; Science publica artigos científicos inéditos sobre as relações entre ciência, tecnologia e sociedade, com atenção especial ao Direito. É editada pela Editora Voice e tem acesso aberto: todo o conteúdo pode ser lido gratuitamente, sem cadastro.</p>
        <dl class="rv-facts">
          <div><dt>Periodicidade</dt><dd>Anual</dd></div>
          <div><dt>Formato</dt><dd>Exclusivamente on-line</dd></div>
          <div><dt>Acesso</dt><dd>Aberto e gratuito, para leitores e autores</dd></div>
          <div><dt>ISSN</dt><dd>Ainda não atribuído. Será solicitado ao IBICT após a publicação do primeiro número completo.</dd></div>
        </dl>
      </section>

      <section id="edicao-atual">
        <h2>Edição atual</h2>
        <p class="rv-empty">O primeiro número, Vol. 1, n. 1, está em preparação. Os artigos aprovados aparecerão aqui, cada um com resumo, autoria e PDF.</p>
      </section>

      <section id="edicoes">
        <h2>Edições anteriores</h2>
        <p class="rv-empty">Ainda não há números anteriores. Esta lista cresce a cada edição publicada.</p>
      </section>

      <section id="normas">
        <h2>Normas para autores</h2>
        <ol class="rv-rules">
          <li>O artigo deve ser inédito e não estar em avaliação em outro periódico.</li>
          <li>Envie o texto em formato .docx, sem identificação de autoria no arquivo. Os dados dos autores vão no corpo do e-mail.</li>
          <li>Extensão entre 15 e 25 páginas, incluindo referências.<?php echo voice_todo( 'confirmar limites' ); ?></li>
          <li>Inclua título em português e em inglês, resumo e abstract de até 250 palavras, e de três a cinco palavras-chave.</li>
          <li>Siga as normas da ABNT: NBR 6022 para a estrutura do artigo, NBR 10520 para citações e NBR 6023 para referências.</li>
          <li>Cada artigo pode ter até três autores. Ao menos um deve ter título de mestre ou estar matriculado em pós-graduação.<?php echo voice_todo( 'confirmar' ); ?></li>
        </ol>
      </section>

      <section id="avaliacao">
        <h2>Avaliação e ética</h2>
        <p>Cada artigo passa por uma triagem editorial e, se aprovado nela, por avaliação de dois pareceristas, sem que autores e pareceristas conheçam a identidade uns dos outros.<?php echo voice_todo( 'confirmar modelo de avaliação' ); ?></p>
        <p>Os autores mantêm os direitos sobre o texto e autorizam sua publicação sob a licença Creative Commons Atribuição 4.0 (CC BY 4.0).<?php echo voice_todo( 'confirmar licença' ); ?> Plágio, autoplágio e fabricação de dados levam à recusa ou à retratação do artigo.</p>
        <p>Leia também a <a href="<?php echo esc_url( home_url( '/politica-de-etica/' ) ); ?>">política de ética</a> e a <a href="<?php echo esc_url( home_url( '/politica-editorial/' ) ); ?>">política editorial</a> da Voice.</p>
      </section>

      <section id="expediente">
        <h2>Expediente</h2>
        <dl class="rv-facts">
          <div><dt>Editora</dt><dd>Editora Voice</dd></div>
          <div><dt>Editor-chefe</dt><dd>Guilherme Zanini de Sá</dd></div>
          <div><dt>Conselho editorial</dt><dd>Em composição.<?php echo voice_todo( 'nomes, titulação e instituição de cada membro, com autorização deles' ); ?></dd></div>
          <div><dt>Contato</dt><dd><a href="mailto:contato@editoravoice.com.br">contato@editoravoice.com.br</a></dd></div>
        </dl>
      </section>

      <section id="submissao">
        <h2>Submissão</h2>
        <p>A revista recebe artigos em fluxo contínuo. A chamada para o Vol. 1, n. 1 (2027) fica aberta até 8 de março de 2027. Envie o arquivo para <a href="mailto:contato@editoravoice.com.br?subject=Submiss%C3%A3o%20de%20artigo">contato@editoravoice.com.br</a> com o assunto “Submissão de artigo: Vol. 1, n. 1” e, no corpo do e-mail, o nome completo, a titulação, a instituição e o ORCID de cada autor.</p>
        <p>Você recebe a confirmação de recebimento e, depois, o resultado da avaliação, sempre pelo mesmo e-mail.</p>
      </section>
    </div>
  </div>
</main>
<?php
get_footer();
