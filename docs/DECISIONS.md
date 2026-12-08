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
