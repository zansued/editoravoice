# Decisões

## D1. Só conteúdo verificável (2026-12-07)
Nenhuma obra, ISBN, ISSN, indexador, parceiro ou número entra no site sem estar na própria publicação ou sem a confirmação do editor. Motivo: o pedido de ISSN e a credibilidade com instituições dependem disso. Conteúdo inventado pode levar à recusa do ISSN.

## D2. Identidade visual "estante editorial" (2026-12-07)
- Paleta tirada do próprio logo: petróleo #083939, folha #194a00, broto #d2ffba e papel #f7f8f5.
- Tipografia: Literata (serifa de leitura longa) com Public Sans.
- O elemento memorável é a estante, em que a lombada de cada livro tem largura proporcional ao número de páginas.
- O movimento fica num só momento: a entrada da estante. Ele respeita `prefers-reduced-motion`.

## D3. Arquitetura: tema WordPress próprio (decidido em 2026-12-07)
Recomendação: um tema WordPress próprio, versionado neste repositório. Ele preserva o blog, os formulários, as URLs (SEO) e as páginas de política, e troca o Elementor e o HTML colado por templates controlados. A alternativa, um site estático, é mais simples, mas perde o blog e as automações.

## D4. A revista começa no Vol. 1, n. 1, sem números retroativos (2026-12-07)
Houve um rascunho, nunca publicado, que republicava artigos de anais e coletâneas como se fossem números de 2023 e 2024. Ele foi descartado por três motivos:
- o IBICT exige só um número completo, com 5 artigos ou mais, e não exige histórico;
- republicar um artigo como inédito é publicação redundante (COPE) e exige nova autorização dos autores e das instituições;
- datas retroativas põem em risco a concessão ou a manutenção do ISSN.

Caminho adotado: o Vol. 1, n. 1 terá artigos novos ou versões ampliadas de trabalhos de eventos, com nota de origem e autorização do autor. A capa `revista-vol2-n2-2024.webp` não deve ser usada no site.

## D5. O nome da marca é "Voice Editora" (2026-12-08)
O Guilherme confirmou que o nome é **Voice Editora**, não "Editora Voice". O tema 0.1.3 usa esse nome em todo texto visível e nas meta descriptions. O título do site no WordPress (Configurações > Geral) deve ser "Voice Editora", sem o ponto inicial. O domínio continua editoravoice.com.br.

Plugins: o Guilherme decidiu manter ativos o Ultrapack Auto Updater e o Wordfence Security Activator (2026-12-08). Não desativá-los sem novo pedido dele.

## D6. Site legível por agentes, sem declarar o que não existe (2026-12-08)
Tema 0.1.4 (`inc/agent-ready.php`): JSON-LD (Organization, WebSite, Book para cada obra do catálogo, ItemList, Periodical na revista, BlogPosting nos posts), `lastmod` no sitemap do WordPress, `Content-Signal` no robots.txt e links de Sobre e Contato no rodapé.
- **Não publicar MCP Server Card** (`/.well-known/mcp/server-card.json`) enquanto não houver um servidor MCP real: o card declara um endpoint e capacidades, e declarar algo inexistente fere D1.
- **Markdown por `Accept: text/markdown`: adiado.** O LiteSpeed e a CDN guardam cache por URL; sem `Vary: Accept` confiável, um navegador poderia receber Markdown (ou o agente, HTML). O `llms.txt` na raiz cumpre papel parecido, mas está desatualizado (título ".Voice Editora", resumos de posts automáticos).
- `sameAs` só com perfis confirmados pelo Guilherme (`voice_same_as()`); endereço fora do JSON-LD enquanto a cidade (Maringá ou Campo Mourão) não for confirmada.
- `VOICE_CONTENT_SIGNAL`: `search=yes, ai-input=yes, ai-train=no`, confirmado pelo Guilherme em 2026-12-08.

## D7. Home "Vanguarda tipográfica" (2026-12-08)
O Guilherme comparou 9 direções no Magic Patterns (projeto "Voice Editora — Home") e escolheu a **B1 · Vanguarda tipográfica**. Ele descartou a estante editorial (D2) e as paletas dela por serem "contidas demais".
- **A letra é a imagem:** sem ilustração e sem foto. Painéis com borda preta de 4 px, títulos em Archivo estreita e pesada (900, largura 62%) com Instrument Serif itálica.
- **Cores:** papel #F3F0E9, tinta #0E0E0E, cobalto #1B34C8 e vermelho de ação #D61E16. O vermelho fica só nas chamadas e nos números de seção. Contraste: papel sobre cobalto 7,8:1; papel sobre vermelho 4,55:1 (passa no AA no limite, então não usar texto pequeno e fino sobre o vermelho).
- **Catálogo:** a largura de cada painel acompanha o número de páginas (a ideia da estante continua). A cor indica o tipo (`type` em `inc/catalog.php`): Anais em cobalto, Coletânea em preto, Obra de autor em papel.
- **Fontes servidas pelo tema** (`assets/fonts/`, licença OFL), não pelo Google Fonts: melhor desempenho e nenhum IP de visitante enviado ao Google (LGPD). Literata e Public Sans continuam vindo do Google nas páginas internas até elas serem redesenhadas.
- **Escopo do 0.2.0:** a home, o cabeçalho e o rodapé. As páginas internas (revista, blog, políticas) ainda usam a identidade D2 no corpo. Redesenhá-las é o próximo passo.
- A cidade (Maringá ou Campo Mourão) ficou fora do rodapé, porque ainda não foi confirmada.

## D8. Moldura e unidades (0.2.1, 2026-12-08)
- **Moldura:** todo o site fica dentro de `.site-frame` (aberta em header.php, fechada em footer.php), com cantos arredondados, anel claro, sombra profunda e brilho cobalto sobre um fundo escuro com dois brilhos (cobalto e vermelho). Pedido do Guilherme.
- **Unidades:** rem para tamanhos e espaços, em para ícones, `cqi` (largura do painel, com `container-type:inline-size`) dentro de `clamp()` para títulos grandes. px só em bordas e sombras duras, que devem ficar nítidas.
- **Quebra de palavras:** a causa das palavras partidas era tamanho fixo + `hyphens:auto`/`overflow-wrap:anywhere`, não o px em si. Títulos agora usam `overflow-wrap:break-word` sem hifenização. Não reativar `hyphens:auto` nos títulos.

## D9. Revista na identidade tipográfica (0.3.0, 2026-12-08)
- A página `/revista/` (`page-revista.php`) passou para a identidade D7, a pedido do Guilherme. CSS em `assets/css/revista.css`, carregado só nela, sobre os tokens e painéis de `home.css` (que agora também carrega na revista).
- Classe `is-vt` no `<body>` das páginas já redesenhadas (`voice_is_typographic()`): elas recebem a folha #F3F0E9 na moldura e o preload das fontes do tema.
- Conteúdo igual ao da versão anterior (D1): nada novo foi inventado. Única novidade é o calendário da chamada, com as datas de `docs/chamada-vol1-n1.md` (7 dez. 2026 e 8 mar. 2027); avaliação e publicação ficam sem data.
- Os ids das seções (`#apresentacao`, `#edicao-atual`, `#edicoes`, `#normas`, `#avaliacao`, `#expediente`, `#submissao`) são usados pela home e pelos redirecionamentos: não renomear.
- As pendências `voice_todo()` continuam (extensão, titulação, avaliação, licença, conselho) e só aparecem para quem edita páginas.
- As regras antigas `.rv-*` saíram de `style.css`.

## D10. Normas e avaliação da revista (2026-12-08)
- Extensão de 12 a 25 páginas; até três autores; **sem exigência de titulação**. Motivo, nas palavras do Guilherme: dar voz às pessoas e quebrar o monopólio do conhecimento ("Voice & Science").
- Licença CC BY 4.0.
- **Avaliação híbrida:** a IA apoia a triagem (normas, originalidade, coerência), o editor decide quem passa, e dois pareceristas humanos avaliam às cegas. Nenhum artigo é aceito ou recusado só pela IA. Sem titulação exigida, é a revisão por pares que sustenta a qualidade e a credibilidade para indexação.
- Compromisso publicado na página: a ferramenta de IA não usa os artigos em treinamento. Os originais são inéditos e confidenciais; usar só ferramenta/plano com essa garantia.

## D11. Formulário de submissão no Fluent Forms Pro (2026-12-08)
- O Fluent Forms gratuito não tem upload de arquivo. O Guilherme escolheu comprar o **Pro oficial**, entre três opções: formulário próprio no tema, formulário grátis com o arquivo enviado à parte por e-mail, ou o Pro.
- O tema não guarda o id do formulário. `inc/submissao.php` acha o formulário publicado pelo título exato (`VOICE_SUB_FORM_TITLE`) e o mostra em `/revista/#submissao`. Sem o formulário, a página mostra o envio por e-mail. Assim, nada quebra antes ou durante a instalação.
- Como montar o formulário: `docs/formulario-submissao.md`. Arquivos ficam em "Fluent Forms Default", nunca na Media Library, que é pública.
- Dados mínimos: só o nome e o e-mail do autor responsável são obrigatórios. Formação, instituição e ORCID são opcionais, em linha com D10, que não exige titulação.
- Uma versão própria no tema chegou a ser escrita e foi descartada antes de entrar na main.

## D12. Home com vida (0.5.0, 2026-12-09)
- Pedido do Guilherme: a home 0.4.0 estava "sem vida, sem imagem, sem animação". As capas reais já estavam no tema (`assets/covers/`) desde o 0.1.x, mas a home B1 não as mostrava.
- **Mantida a identidade B1** (D7: cobalto, vermelho, Archivo + Instrument Serif, painéis de borda grossa). O que entrou por cima:
  - abertura em largura total, com três capas reais em leque que entram, flutuam e seguem o mouse;
  - contadores (9 obras, 2.530 páginas) que sobem de 0 ao valor real ao aparecer;
  - faixa vermelha correndo com os títulos das obras;
  - **estante 3D**: cada obra é um livro com a capa real; a espessura da lombada sai de `pages` em `inc/catalog.php` e a cor da lombada sai de `bg`/`fg`. Ao passar o mouse o livro gira de frente. Filtro Anais / Coletâneas / Obras de autor;
  - linha do tempo "do artigo ao livro" com um fio vermelho que se enche ao rolar e um exemplo real do catálogo em cada etapa ("Na prática");
  - grão de papel sutil no fundo; o "&" da revista respira.
- **Regras do movimento:** tudo em `assets/css/vida.css` e `assets/js/vida.js`, só na home. Sem JavaScript, ou com "reduzir movimento" ligado no sistema, a página aparece completa e parada. Se `vida.js` não carregar em 4 s, um script no `<head>` desliga as animações para nada ficar invisível.
- Os exemplos da linha do tempo saem de `inc/catalog.php` (D1). Não escrever números à mão em `front-page.php`.

## D13. Blog na identidade tipográfica (0.6.0, 2026-12-09)
- Pedido do Guilherme: "estruturar o blog". `index.php` (lista, categorias, busca) e `single.php` (post) passaram para a identidade D7. CSS em `assets/css/blog.css`, sobre `home.css`. Funções em `inc/blog.php`.
- **Lista:** cabeçalho cobalto com filtros por categoria (as que tiverem posts, sem "Featured"), o texto mais recente em destaque, grade com imagem de destaque, cartão da revista no meio da grade, paginação numerada.
- **Post:** título em Instrument Serif, texto em Literata (leitura longa), capitular vermelha, listas e citações no estilo dos painéis, barra de progresso de leitura (CSS puro, `animation-timeline`; navegadores sem suporte só não mostram). No fim: uma obra real do catálogo ("Da estante da Voice": posts de direito recebem obra jurídica), a revista, três textos da mesma categoria e anterior/próximo.
- **Categorias:** o tema não fixa nomes. Ele mostra as que existirem no painel. A escolha das categorias é do Guilherme.
- **/blog/ estava em branco:** a página "Blog Voice" existe, mas Configurações > Leitura > Página de posts está vazia. O tema passa a usar a página de slug `blog` como página de posts enquanto a opção estiver vazia (filtro `option_page_for_posts`). Nada é gravado no banco; se a opção for preenchida no painel, ela vale.
- Posts automáticos (automação do blog) aparecem sem ajuste nenhum, desde que tenham imagem de destaque e categoria. Sem categoria, o cartão fica sem etiqueta.

## D14. Página `/publicar/`, sede em Campo Mourão e padronização no `voice-cinema` (2026-12-13)
- **Sede oficial:** Guilherme confirmou **Campo Mourão, PR** para exibição no tema e nos metadados JSON-LD.
- **Marca:** Todo o tema `voice-cinema` passa a exibir **Voice Editora** (conforme D5), substituindo ocorrências residuais de "Editora Voice". O título do site no WordPress deve perder o ponto inicial de `.Voice Editora`.
- **Página `/publicar/` (`page-publicar.php` + `assets/css/publicar.css`):**
  - Serviços executados exclusivamente por **equipe própria** (sem terceirizados de revisão/capa/diagramação), cobrindo análise gratuita, revisão, ABNT, projeto gráfico, capa, ISBN/ficha/depósito legal, ePub/lojas, impressão (sob demanda ou gráfica, com custo gráfico à parte), áudio, acompanhamento de escrita (revisão capítulo a capítulo e escrita conjunta/copidesque) e coletâneas/anais institucionais.
  - **Análise e preços:** análise gratuita sem prometer prazo fixo em dias na tela; página explica a composição transparente (*fixos + variáveis + terceiros*) e entrega orçamento, prazos e condições de pagamento após a leitura.
  - **Amazon KDP (Modelo A):** conta própria do autor, sem compartilhamento de senha; pagamentos em conta bancária (sem Pix) ~60 dias após o fim do mês da venda; KDP Select tem exclusividade digital de 90 dias (incompatível com PDF aberto simultâneo do e-book).
  - **Política de IA e acesso:** mesma política transparente de `/revista/` (apoio técnico sem treinar modelos com originais, decisão sempre humana) e sem exigência de titulação acadêmica para livros ou artigos.
