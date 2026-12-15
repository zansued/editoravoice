<?php
/**
 * Página "Publicar com a Voice" (slugs "publicar" e "como-funciona").
 * Explica serviços realizados por equipe própria, portas de entrada, análise gratuita,
 * fluxo até o leitor, composição de custos, guia prático de Amazon KDP (Modelo A) e FAQ.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$mail     = 'contato@editoravoice.com.br';
$subject  = 'Análise de original — Voice Editora';
$mailto   = 'mailto:' . $mail . '?subject=' . rawurlencode( $subject );

$sections = [
	'o-que-fazemos' => 'O que fazemos',
	'para-quem'     => 'Para quem é',
	'analise'       => 'Análise inicial',
	'etapas'        => 'Do contrato ao leitor',
	'custos'        => 'Custos e orçamento',
	'amazon-lojas'  => 'Amazon e lojas',
	'perguntas'     => 'Perguntas frequentes',
	'enviar'        => 'Enviar original',
];

$services = [
	'Análise inicial gratuita do original',
	'Revisão de texto (ortografia, gramática e clareza)',
	'Normalização ABNT para obras acadêmicas',
	'Projeto gráfico e diagramação do miolo',
	'Criação de capa',
	'ISBN, ficha catalográfica e depósito legal na Biblioteca Nacional',
	'Edição em ePub e preparação para Amazon e outras lojas',
	'Página oficial permanente no Clube de Autores (autores.editoravoice.com.br)',
	'Edição impressa (sob demanda ou gráfica, com custo gráfico à parte)',
	'Versão em áudio',
	'Acompanhamento de escrita capítulo a capítulo e copidesque',
	'Organização de coletâneas e anais para instituições',
];

$steps = [
	[
		'Contrato',
		'Antes de começar, registramos por escrito o escopo contratado, os prazos, as formas de pagamento, o modelo de distribuição e os direitos sobre a edição.',
	],
	[
		'Revisão',
		'Todo o trabalho é conduzido pela nossa equipe própria. O texto retorna com marcações visíveis e nenhuma alteração vai adiante sem a sua aprovação.',
	],
	[
		'Projeto gráfico e capa',
		'Desenvolvemos a arquitetura tipográfica do miolo e a capa. Você revisa e aprova a prova digital antes do fechamento.',
	],
	[
		'Registro formal',
		'Providenciamos ISBN, ficha catalográfica e, após a publicação, o depósito legal na Biblioteca Nacional.',
	],
	[
		'Publicação e impressão',
		'A obra ganha o destino combinado: PDF em acesso aberto, e-book (ePub), lojas digitais ou edição impressa sob demanda ou em gráfica.',
	],
	[
		'Pós-lançamento e Clube de Autores',
		'Sua obra entra no Clube de Autores da Voice Editora (autores.editoravoice.com.br) com página oficial permanente, e seguimos disponíveis para ajustes de vitrine e futuras atualizações.',
	],
];

$faqs = voice_publish_faqs();
?>
<main id="conteudo">
  <header class="vc-rev-hero">
    <div class="vc-wrap">
      <div class="vc-rev-hero-grid">
        <div>
          <span class="vc-eyebrow">Guia de publicação · Voice Editora</span>
          <h1>Publicar com a <em>Voice.</em></h1>
          <p class="vc-rev-subtitle">Obra pronta · Acompanhamento de escrita · Coletâneas e anais</p>
          <p class="vc-rev-lede">Toda obra começa com uma conversa. Esta página explica, sem rodeios, o que fazemos pela nossa equipe própria, como funciona a análise gratuita do seu original e quais caminhos existem entre o rascunho e o leitor.</p>
          <div class="vc-hero-actions" style="margin-top: 28px;">
            <a class="vc-btn-gold" href="<?php echo esc_url( $mailto ); ?>">Enviar original para análise <span aria-hidden="true">&rarr;</span></a>
            <a class="vc-btn-ghost" href="#amazon-lojas">Dúvidas sobre Amazon KDP</a>
          </div>
        </div>

        <dl class="vc-rev-facts">
          <div><dt>Análise inicial</dt><dd>Gratuita</dd></div>
          <div><dt>Execução</dt><dd>Equipe própria</dd></div>
          <div><dt>Modelos</dt><dd>Aberto ou venda</dd></div>
          <div><dt>Amazon KDP</dt><dd>Na sua conta</dd></div>
        </dl>
      </div>
    </div>
  </header>

  <div class="vc-rev-body">
    <div class="vc-wrap">
      <div class="vc-rev-layout">
        <aside class="vc-rev-toc" aria-label="Índice de publicação">
          <span class="vc-rev-toc-title">Nesta página</span>
          <ol>
            <?php $i = 1; foreach ( $sections as $id => $label ) : ?>
              <li><a href="#<?php echo esc_attr( $id ); ?>"><span>0<?php echo (int) $i++; ?></span><?php echo esc_html( $label ); ?></a></li>
            <?php endforeach; ?>
          </ol>
        </aside>

        <div>
          <section id="o-que-fazemos" class="vc-rev-sec" aria-labelledby="h-o-que-fazemos">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">01</span><h2 id="h-o-que-fazemos">O que fazemos</h2></header>
            <p>Transformamos um texto em livro registrado, bem acabado e pronto para chegar ao leitor — seja em PDF em acesso aberto, em e-book (ePub), em loja digital ou em edição impressa.</p>
            <p>Todas as etapas editoriais — da análise à revisão, diagramação e capa — são realizadas pela nossa equipe própria, sem repassar seu livro a terceirizados.</p>
            <ul class="vc-pub-services">
              <?php foreach ( $services as $service ) : ?>
                <li><?php echo esc_html( $service ); ?></li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section id="para-quem" class="vc-rev-sec" aria-labelledby="h-para-quem">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">02</span><h2 id="h-para-quem">Para quem é: três portas de entrada</h2></header>
            <div class="vc-pub-doors">
              <article class="vc-pub-door">
                <span class="vc-pub-door-tag">Porta 01 · Original pronto</span>
                <h3>Tenho a obra pronta</h3>
                <p>Você envia o manuscrito, nós lemos e dizemos com franqueza o que ele precisa para virar livro: às vezes só diagramação e registro, às vezes uma revisão mais funda. Você escolhe o que contratar.</p>
              </article>

              <article class="vc-pub-door">
                <span class="vc-pub-door-tag">Porta 02 · Livro em construção</span>
                <h3>Quero escrever, mas ainda não terminei</h3>
                <p>Para quem tem uma história, pesquisa ou experiência de vida que ainda está ganhando forma. Fazemos revisão capítulo a capítulo conforme você escreve e escrita conjunta ou copidesque para organizar o texto sem apagar a sua voz.</p>
              </article>

              <article class="vc-pub-door">
                <span class="vc-pub-door-tag">Porta 03 · Acadêmico e coletivo</span>
                <h3>Represento uma instituição</h3>
                <p>Faculdades, cursos e entidades que desejam registrar a produção de um semestre, congresso ou jornada. Cuidamos da organização dos artigos, revisão, normalização, registro em ISBN e publicação em acesso aberto.</p>
              </article>
            </div>
          </section>

          <section id="analise" class="vc-rev-sec" aria-labelledby="h-analise">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">03</span><h2 id="h-analise">Antes de começar: a análise gratuita</h2></header>
            <p>Antes de qualquer orçamento ou contrato, lemos o material que você já tem. A análise é gratuita e serve para os dois lados: você descobre do que o livro precisa, e nós confirmamos se a Voice Editora é a casa certa para ele.</p>
            <ol class="vc-rev-rules">
              <li>
                <span aria-hidden="true">01</span>
                <p>Você envia o original completo — ou uma apresentação de uma página sobre a ideia, caso ainda não haja texto — para <a href="<?php echo esc_url( $mailto ); ?>"><?php echo esc_html( $mail ); ?></a>.</p>
              </li>
              <li>
                <span aria-hidden="true">02</span>
                <p>Nossa equipe lê e avalia o estado atual do texto, a extensão aproximada, o público leitor e o objetivo da edição (vender em lojas, registrar produção acadêmica, uso institucional ou acesso aberto).</p>
              </li>
              <li>
                <span aria-hidden="true">03</span>
                <p>Você recebe um parecer por escrito com o caminho editorial recomendado, as etapas necessárias e o orçamento detalhado para decidir sem compromisso.</p>
              </li>
            </ol>
          </section>

          <section id="etapas" class="vc-rev-sec" aria-labelledby="h-etapas">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">04</span><h2 id="h-etapas">Depois da escolha: do contrato ao leitor</h2></header>
            <p>Cada livro avança com aprovações claras entre autor e editora, mantendo o cronograma combinado na proposta:</p>
            <ol class="vc-rev-rules">
              <?php foreach ( $steps as $idx => $step ) : ?>
                <li>
                  <span aria-hidden="true">0<?php echo (int) $idx + 1; ?></span>
                  <p><strong><?php echo esc_html( $step[0] ); ?>.</strong> <?php echo esc_html( $step[1] ); ?></p>
                </li>
              <?php endforeach; ?>
            </ol>
          </section>

          <section id="custos" class="vc-rev-sec" aria-labelledby="h-custos">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">05</span><h2 id="h-custos">Quanto custa</h2></header>
            <p>Preferimos explicar como a conta é feita a colocar valores genéricos que não refletem a realidade do seu livro. Todo orçamento é montado após a análise gratuita e dividido em três blocos transparentes:</p>
            <div class="vc-pub-costs">
              <div class="vc-pub-cost">
                <strong>Fixos por obra</strong>
                <p>Serviços cujo esforço não muda com o número de páginas, como geração de ISBN, ficha catalográfica, criação de capa e configuração de publicação na loja.</p>
              </div>
              <div class="vc-pub-cost">
                <strong>Variáveis pelo livro</strong>
                <p>Etapas que variam conforme o volume de texto e a complexidade do material, como revisão, normalização ABNT, diagramação, tabelas e imagens.</p>
              </div>
              <div class="vc-pub-cost">
                <strong>De terceiros</strong>
                <p>Despesas externas de gráfica (quando houver impresso), frete ou taxas de órgãos oficiais, sempre informadas à parte na proposta.</p>
              </div>
            </div>
            <p>As condições de pagamento e o prazo estimado de entrega são apresentados junto com o orçamento após a leitura do original. Publicar na Amazon pelo KDP não tem taxa de cadastro: a plataforma retém apenas a porcentagem prevista em contrato sobre cada venda realizada.</p>
          </section>

          <section id="amazon-lojas" class="vc-rev-sec" aria-labelledby="h-amazon-lojas">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">06</span><h2 id="h-amazon-lojas">Amazon e lojas digitais</h2></header>
            <p><strong>Já tenho conta na Amazon — ou já publiquei antes. Vocês usam o meu cadastro?</strong></p>
            <p>Sua conta na Amazon KDP é pessoal: fica vinculada ao seu nome legal, aos seus dados fiscais e à sua conta bancária, e a verificação em duas etapas chega no seu telefone. Por isso, nosso padrão é preparar tudo para você — miolo, capa, descrição, categorias e sugestão de preço — e acompanhar a publicação na sua própria conta, sem que você precise compartilhar senha nem dados bancários.</p>
            <p>Se o livro já saiu por outra editora, analisamos primeiro o contrato anterior para verificar quem detém os direitos da edição e se é preciso retirar a versão antiga de venda. Como o ISBN pertence a quem registrou a edição anterior, uma nova edição pela Voice Editora recebe um ISBN novo.</p>
            <p><strong>Posso receber como pessoa física (CPF)? E por Pix?</strong></p>
            <p>Sim, a Amazon aceita pessoa física com CPF — não exige CNPJ — desde que o perfil tributário e a conta bancária estejam no mesmo titular. Os royalties são pagos por depósito ou transferência bancária (não por Pix) cerca de 60 dias após o encerramento do mês da venda: na Amazon.com.br em reais e sem valor mínimo; nas lojas do exterior em dólar ou euro, sujeito ao valor mínimo de transferência e às retenções fiscais cabíveis.</p>
            <div class="vc-pub-note">
              <p><strong>Nota sobre tributos:</strong> a Amazon aplica retenções na fonte conforme o perfil tributário informado (no Brasil e para vendas nos EUA). Para o enquadramento fiscal adequado na sua declaração, recomendamos confirmar com um contador.</p>
            </div>
          </section>

          <section id="perguntas" class="vc-rev-sec" aria-labelledby="h-perguntas">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">07</span><h2 id="h-perguntas">Perguntas frequentes</h2></header>
            <div class="vc-pub-faq">
              <?php foreach ( $faqs as $idx => $item ) : ?>
                <details<?php echo 0 === $idx ? ' open' : ''; ?>>
                  <summary><?php echo esc_html( $item['q'] ); ?></summary>
                  <p><?php echo esc_html( $item['a'] ); ?></p>
                </details>
              <?php endforeach; ?>
            </div>
          </section>

          <section id="enviar" class="vc-rev-sec" aria-labelledby="h-enviar">
            <header class="vc-rev-sec-head"><span class="vc-rev-sec-n" aria-hidden="true">08</span><h2 id="h-enviar">Enviar original ou ideia</h2></header>
            <div class="vc-pub-cta-card">
              <div>
                <span class="vc-eyebrow">Análise gratuita · Voice Editora</span>
                <h3>Tem um original na gaveta — ou uma ideia pedindo forma?</h3>
                <p>Envie o arquivo ou uma apresentação curta do projeto para nossa mesa. Lemos, avaliamos o momento do texto e respondemos por escrito com os próximos passos possíveis.</p>
              </div>
              <div class="vc-pub-cta-actions">
                <a class="vc-btn-gold" href="<?php echo esc_url( $mailto ); ?>">Enviar por e-mail <span aria-hidden="true">&rarr;</span></a>
                <a class="vc-btn-ghost" href="<?php echo esc_url( home_url( '/revista/#submissao' ) ); ?>">Submeter artigo à Revista</a>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</main>
<?php get_footer();
