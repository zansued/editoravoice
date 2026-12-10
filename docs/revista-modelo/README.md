# Revista Voice & Science — Pacote Oficial de Modelos (Vol. 1, n. 1, 2027)

Este diretório contém os arquivos oficiais de submissão e diagramação da **Revista Voice & Science: Ciência, Tecnologia e Sociedade**, editada pela **Voice Editora**.

## Arquivos incluídos

1. **`Revista-Voice-Science-Template-Submissao.docx`** *(para os autores)*
   - Arquivo Microsoft Word pronto para download em `/revista/#normas`.
   - Estruturado para **avaliação duplo-cega**: não contém blocos de autoria (os dados dos autores vão exclusivamente no formulário de submissão ou no corpo do e-mail para `contato@editoravoice.com.br`).
   - Possui estilos nativos configurados (`Normal`, `Título 1`, `Título 2`, `Título 3`, `VS Parágrafo Inicial`, `VS Citação Longa`, `VS Referências`), cabeçalho/rodapé automáticos, licença **CC BY 4.0** e exemplos atualizados da **ABNT NBR 6022**, **NBR 10520:2023** e **NBR 6023**.

2. **`modelo-diagramacao-voice-science.html`** *(matriz editorial para diagramação final)*
   - Fonte HTML/CSS em folha A4 (`210 mm × 297 mm`, coluna única de leitura longa) utilizada pela editoria para diagramar cada artigo aprovado em **PDF individual**.
   - Reúne a identidade visual oficial (azul-petróleo profundo `#083939`, petróleo médio `#0F4C5C` e filete dourado `#B8924A`), tipografia editorial (`Source Serif 4`, `Instrument Serif` e `Plus Jakarta Sans`), painel de autoria com ORCID e histórico (`Recebido / Aprovado / Publicado`), Resumo/Abstract lado a lado, box *Como citar este artigo* e selo **CC BY 4.0**.

3. **`Revista-Voice-Science-Modelo-Oficial-Diagramacao.pdf`** *(vitrine oficial em PDF)*
   - Renderização oficial em alta definição do arquivo HTML acima (4 páginas A4), demonstrando o resultado final que o leitor baixa no site e servindo simultaneamente como guia visual das normas da revista.

## Como gerar o PDF de um novo artigo aprovado

1. Duplique `modelo-diagramacao-voice-science.html` com o slug do artigo (ex.: `v1n1-01-sobrenome-titulo.html`).
2. Preencha os metadados da página 1 (datas `Recebido / Aprovado / Publicado`, autoria, e-mail, ORCID, minibio, título PT/EN, Resumo/Abstract e *Como citar*) e distribua o texto nas seções `<section class="sheet">`.
3. Exporte para PDF pelo Google Chrome (`Ctrl + P` → *Salvar como PDF*, papel **A4**, margens **Nenhum**, marcar **Gráficos de segundo plano** e desmarcar **Cabeçalhos e rodapés**) ou por linha de comando:

```powershell
& "C:\Program Files\Google\Chrome\Application\chrome.exe" `
  --headless=new --no-pdf-header-footer `
  --print-to-pdf="artigo-final.pdf" "file:///caminho/do/artigo.html"
```

## Conformidade normativa e editorial

- **Numeração:** `Vol. 1, n. 1 (2027)` — sem números retroativos e sem ISBN (conforme `docs/DECISIONS.md` D1 e D4).
- **ISSN:** mantido como *em processo de atribuição (IBICT)* até a emissão oficial pelo CBISSN após a publicação do Vol. 1, n. 1 com 5 ou mais artigos.
- **Normas:** 12 a 25 páginas, até 3 autores, sem exigência de titulação, avaliação híbrida (triagem editorial assistida por IA sem treinamento com originais + revisão duplo-cega por 2 pareceristas humanos) e licença **CC BY 4.0** (D10).
