# Editora Voice: estado atual

Atualizado em 2026-12-09.

## Tema 0.6.0 (branch `redesign/blog`)
Blog e posts na identidade tipográfica (D13). Conferido no harness PHP + Chrome em 1440 e 390 px com 10 posts reais (imagens trocadas por marcadores, porque o ambiente de teste não baixa arquivos do site). O filtro que faz /blog/ virar página de posts não pôde ser testado em WordPress real.

## Tema 0.5.0 (branch `redesign/home-com-vida`)
Home com capas reais, estante 3D, linha do tempo e animação (D12). Conferida no harness PHP + Chrome em 1440 e 390 px, com e sem "reduzir movimento", sem erros de JavaScript. Não testada em WordPress real. Entra no ar sozinha quando a branch for mesclada na main.

## Tema 0.4.0 (branch `claude/revista-formulario`)
Seção Submissão pronta para o formulário do Fluent Forms Pro (D11). Pro instalado no site em 2026-12-08. Falta montar o formulário seguindo docs/formulario-submissao.md; até lá a página mostra o envio por e-mail.

## Tema 0.3.0 (branch `claude/revista-tipografica`)
Página da revista no visual da home (D9). Conferida no harness em 1440, 1280, 1024, 768, 600, 390, 360 e 320 px, sem estouro. Não testada em WordPress real. Entra no ar sozinha quando a branch for mesclada na main.

## Tema 0.2.1 (mesma branch, ainda não instalado)
Moldura em volta do site, CSS da home em rem/em/cqi, títulos sem quebra no meio da palavra (ver D8). Conferido no harness em 1440, 1280, 1024, 768, 600, 390, 360 e 320 px, sem estouro de painel. Não testado em WordPress real.

## Tema 0.2.0 (branch `redesign/home-tipografica`, ainda não instalado)
- Home nova "Vanguarda tipográfica" (D7), cabeçalho e rodapé tipográficos, fontes servidas pelo tema.
- O site no ar continua no 0.1.x até o Guilherme instalar o zip `voice-editorial-0.2.0.zip`.
- `assets/js/shelf.js` deixou de ser carregado (a home não tem mais a estante animada); o arquivo ficou no tema e pode sair numa limpeza.
- Os estilos antigos da home (`.hero`, `.shelf`, `.work` etc.) continuam em `style.css` e podem sair quando as páginas internas forem redesenhadas.

## O que está no ar (editoravoice.com.br)
- **Desde 2026-12-07: tema próprio voice-editorial** (ver DEPLOY.md). A descrição abaixo é do estado anterior, mantida como histórico.
- WordPress 7.1.5 com Elementor 4.4.2, hospedado na Hostinger.
- As páginas foram editadas com HTML gerado por IA (Tailwind via CDN, colado sem o `<head>`). Por isso o layout quebrou: ícones aparecem como texto (ARROW_FORWARD) e o "logo" é a capa inteira da revista.
- **Conteúdo inventado no site atual. Remover antes de qualquer pedido de ISSN:**
  - livros com preço que a Voice nunca publicou;
  - "Qualis Capes A1" e "Fator de Impacto";
  - os ISSNs 2984-182X, 2984-1811 e 2965-0127 (a Voice não tem ISSN);
  - o DOI 10.5842/voice.v14i28;
  - "Universidade de Coimbra" no conselho;
  - "Editora Voice S.A.";
  - o acervo "2012–2025" e o "Desde 2010".
- O blog tem mais de 100 posts automáticos diários. O último é de 2025-12-11, então a automação parou.

## Redesign (branch `redesign/editorial-2026`, pasta `redesign/`)
- `index.html`: home com hero de estante. A largura de cada lombada é proporcional ao número de páginas. Depois vêm o catálogo por ano, a seção "Para instituições", a revista, o blog, o "Sobre" e o contato.
- `catalog.js`: a fonte única do catálogo. Só entram obras reais, conferidas nos PDFs publicados.
- `revista.html`: estrutura exigida pelo CBISSN/IBICT (Apresentação, Edição atual, Edições anteriores, Normas, Expediente, Submissão). O texto é honesto: a revista está em formação e não tem ISSN.
- Os marcadores amarelos `mark.todo` são pendências do protótipo. **Remover todos antes de publicar.**

## Catálogo
- 2026-12-07: entrou *Direito em Perspectiva* (Uningá, 2026, 135 p., ISBN 978-65-02-43978-4). O PDF está em `wp-content/uploads/2026/12/`, fora da biblioteca de mídia do WordPress.
- Pontos a conferir nesta obra:
  - a ficha CIP grafa o título como "**Direto** em perspectiva";
  - a ficha CIP diz "Ed. dos Autores";
  - a Apresentação assina "Voice Editora, **Campo Mourão**", mas a capa diz Maringá.

## Pendências que dependem do Guilherme
1. ~~Vol. 2, n. 2 (2024)~~: respondido em 2026-12-07. Era um rascunho de números retroativos que nunca foi publicado. Foi descartado (ver D4).
2. ~~Periodicidade~~: anual (2026-12-07). ~~Extensão~~ 12 a 25 páginas, ~~titulação~~ não exigida (missão: dar voz a quem pesquisa fora da academia), ~~licença~~ CC BY 4.0 (respondidos em 2026-12-08). ~~Avaliação~~ híbrida (D10).
3. O conselho editorial: nomes reais, com autorização de cada pessoa. Candidatos citados por ele em 2026-12-08 (sem nomes ainda): uma mestre em Direito, uma pós-doutora em Direito, uma engenheira, um teólogo e um contador.
4. O PDF do ebook de PNL está público, mas a licença dele diz "uso pessoal do comprador". Ele deve ser vendido ou distribuído livremente?
5. ~~A cidade da editora~~: **Campo Mourão, PR** confirmada pelo Guilherme em 2026-12-13 (D14). Alguns CIPs antigos trazem "Ed. dos Autores" ou Maringá na capa.
6. ~~Arquitetura~~: tema WordPress próprio (decidido em 2026-12-07). O tema está em `theme/voice-editorial/` e o plano de instalação em `docs/DEPLOY.md`.
7. Autorização para limpar o conteúdo inventado no site em produção, depois de um backup.

## Contato
- O único e-mail ativo é contato@editoravoice.com.br. Os endereços submissao@ e revista@ apareceram no site gerado por IA e não foram confirmados, por isso o redesign não os usa.

## Chamada Vol. 1, n. 1 (2027)
- O texto está em docs/chamada-vol1-n1.md. O prazo é de 90 dias, até 8 de março de 2027, contando a partir de 7 de dezembro de 2026.

## Caminho para o ISSN (CBISSN/IBICT, gratuito, análise de cerca de 10 dias)
- Publicar pelo menos 1 número completo, com 5 artigos ou mais.
- A página principal da revista deve ter links para Apresentação, Expediente, Edição atual, Edições anteriores e Normas.
- Numerar como Vol./n./ano, nunca como "edição".
