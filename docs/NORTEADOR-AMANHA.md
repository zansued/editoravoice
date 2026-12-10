# Norteador de Trabalho — 10 de dezembro de 2026

> **Resumo do que já ficou pronto nesta madrugada (você acorda com a mesa montada):**
> 1. **Revista Voice & Science (Vol. 1, n. 1, 2027):** pacote oficial refinado criado e validado visualmente página por página em `docs/revista-modelo/`:
>    - `Revista-Voice-Science-Template-Submissao.docx` (3 páginas A4, estilos nativos do Word, duplo-cego sem autoria, CC BY 4.0, ABNT 2023).
>    - `Revista-Voice-Science-Modelo-Oficial-Diagramacao.pdf` + matriz `modelo-diagramacao-voice-science.html` (4 páginas A4, coluna única, petróleo `#083939` + dourado `#B8924A`, ORCID, Resumo/Abstract lado a lado, CC BY 4.0).
> 2. **Mesa Editorial instalada (3 skills ativas):** `editor-de-abertura`, `editor-de-corte-e-ritmo` e `auditor-etico-kdp` instaladas globalmente em `C:\Users\zan_s\.agents\skills\` e espelhadas em `docs/skills-mesa-editorial/` para sincronização com o PC do serviço.
> 3. **Metatron + Pesquisas de Escrita/GraphRAG:** arquitetura fechada (`Neo4j 5.20` + `neo4j-graphrag` + `HybridCypherRetriever` + `FastAPI` + `n8n`), 18 técnicas (`T01–T18`) em `seed-tecnicas.cypher` e plano unificado de 30 dias.

---

## Bloco 1 — Primeiros 15 minutos (destravar o Metatron)

Responda ao Metatron as **3 decisões que só você pode fechar**:

1. **Origem dos 5 estudos de caso (LGPD / CFP / APA):**
   - Definir explicitamente se cada um dos 5 casos (Brasil, EUA, Índia, África do Sul, Austrália) é `real_anonimizado`, `composto`, `fictício` ou `caso_publicado`.
   - *Ação editorial:* se forem compostos/fictícios, registrar `case_origin` no Neo4j e colocar nota curta de transparência na abertura do livro.
2. **Chaves de API:**
   - Fornecer as chaves da **OpenAI** (`text-embedding-3-small`, custo estimado de centavos para o acervo inteiro) e da **DeepSeek** — confirmando no painel da API da DeepSeek o nome exato do modelo ativo na sua conta (`deepseek-flash` / `deepseek-v4-pro`).
3. **Aprovação do plano (estratégia 80/20):**
   - Aprovar o plano de 30 dias **com *Pavio Curto* rodando em paralelo**: rodar a auditoria Cypher do grafo atual **esta semana** para já guiar a reescrita dos 3 primeiros capítulos e da vitrine KDP, sem esperar 30 dias de engenharia para ver o livro avançar.

---

## Bloco 2 — Vitrine & Caixa Rápido na Amazon KDP (1 a 2 horas)

Antes mesmo de mexer em infraestrutura ou reescrever o miolo inteiro, fazer a auditoria rápida do catálogo já publicado no painel da KDP (*Rights & Pricing*):

- [ ] **Impressos (capa comum/dura):** checar títulos precificados abaixo de **US$ 9,99** (faixa que caiu para 50% de royalty) e avaliar ajuste para **US$ 12,99–14,99** (faixa de 60%).
- [ ] **eBooks em português (Amazon.com.br):** conferir inscrição no **KDP Select** para destravar **70% de royalty** em vendas diretas no Brasil (e verificar a faixa de preços vigente no painel).
- [ ] **eBooks/coletâneas entre US$ 10,00 e US$ 12,99:** checar ativação manual (*opt-in*) de 70% em *Rights & Pricing*.
- [ ] **Conformidade rápida:** limpar descrições que contenham resenhas/elogios, URLs, emojis ou urgência promocional (proibidos na Descrição da KDP; mover prova social para **Conteúdo A+**).

---

## Bloco 3 — Livro-Piloto: *Pavio Curto* (foco da semana)

Ordem enxuta usando o que já está pronto:

1. **Diagnóstico no Neo4j (1 tarde, Cypher puro):**
   - Rodar o `seed-tecnicas.cypher` no Neo4j Browser.
   - Executar as 4 consultas de diagnóstico em *Pavio Curto*:
     1. Conceitos/ideias repetidos em 3+ capítulos;
     2. Capítulos sem estudo de caso ou com poucas referências;
     3. Ranking das 136 referências (identificar pontos frágeis e estudos antigos);
     4. Pontes de conceitos/autores entre *Pavio Curto* e *No Divã, com Deus*.
2. **Pesquisa de mercado de 30 min (antes de reescrever):**
   - Abrir os Top 10 da Amazon na categoria de controle emocional/raiva (instalar a extensão gratuita **DS Amazon Quick View** no Chrome).
   - Ler as **resenhas de 1, 2 e 3 estrelas** dos concorrentes e anotar 5 reclamações recorrentes que *Pavio Curto* vai resolver melhor.
3. **Passar os 3 primeiros capítulos na Mesa Editorial (novas skills):**
   - Rodar **`editor-de-abertura`** sobre os capítulos 1–3 de *Pavio Curto* (dor na pág. 1, cena concreta antes de 500 palavras, promessa ética e 3 ganchos alternativos).
   - Depois da reescrita, rodar **`editor-de-corte-e-ritmo`** (parágrafos de até 5 linhas visuais no Kindle, alternância cena → conceito → prática, leitura em voz alta).
   - Antes de subir na Amazon, passar no portão final **`auditor-etico-kdp`** (CFP Art. 20, APA 4.04/5.01–5.05, LGPD + metadados KDP e declaração de IA assistida vs. gerada).
4. **Formatação profissional (acima do Kindle Create):**
   - Avaliar **Reedsy Book Editor** (gratuito) ou **Atticus** (Windows/Web) para ePub + PDF de impressão.
5. **Grupo de lançamento (ARCs):**
   - Começar uma lista simples de 20–30 leitores antecipados para receber o eBook 2 semanas antes do relançamento e publicar resenhas honestas na primeira semana.

---

## Bloco 4 — Voice Editora & *Revista Voice & Science* (próximos passos)

Quando quiser avançar na editora:

- [ ] Abrir e revisar os dois arquivos oficiais em `docs/revista-modelo/`:
  - `Revista-Voice-Science-Template-Submissao.docx`
  - `Revista-Voice-Science-Modelo-Oficial-Diagramacao.pdf`
- [ ] **Opcional:** conectar o link de download do `.docx` diretamente na seção `#normas` de `theme/voice-cinema/page-revista.php` (e `theme/voice-editorial/page-revista.php`) para os autores já baixarem o template oficial pelo site.
- [ ] Pendências editoriais já mapeadas em `docs/CURRENT_STATE.md`:
  - Montar o formulário do **Fluent Forms Pro** em `/revista/#submissao` (`docs/formulario-submissao.md`);
  - Confirmar nomes autorizados do **Conselho Editorial**;
  - Confirmar a cidade oficial da editora (**Maringá** ou **Campo Mourão**).

---

## Nota rápida: sincronizar as 3 skills no PC do serviço

As 3 skills já foram versionadas em `docs/skills-mesa-editorial/`. No PC do serviço, depois de rodar `git pull`, basta executar no PowerShell para ativá-las globalmente lá também:

```powershell
Copy-Item -Recurse -Force ".\docs\skills-mesa-editorial\*" "$env:USERPROFILE\.agents\skills\"
```
