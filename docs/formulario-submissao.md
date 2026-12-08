# Formulário de submissão da revista (Fluent Forms Pro)

Decisão D11. O tema procura um formulário **publicado** com o título exato abaixo e o mostra em `/revista/#submissao`. Enquanto ele não existir, a página mostra o envio por e-mail.

**Título exato:** `Submissão de artigo: Revista Voice & Science`

## 1. Instalar o Pro
1. Compre a licença **Single Site** em https://fluentforms.com/pricing/ (site oficial, não o Ultrapack: o formulário vai receber artigos inéditos e dados pessoais).
2. Baixe o zip do **Fluent Forms Pro**. No WordPress, vá em Plugins > Adicionar novo > Enviar plugin, ative-o e cole a licença em Fluent Forms > Settings > License.
3. O Fluent Forms gratuito continua instalado: o Pro é um complemento dele.

## 2. Criar o formulário
Fluent Forms > New Form > Blank Form. Use o título exato acima.

| # | Campo do Fluent Forms | Rótulo | Obrigatório | Observação |
|---|---|---|---|---|
| 1 | Section Break | O artigo | | |
| 2 | Simple Text | Título em português | sim | máx. 300 caracteres |
| 3 | Dropdown | Área | sim | Direito, Tecnologia, Humanidades, Outra |
| 4 | **File Upload** | Arquivo do artigo (.docx) | sim | ver configuração abaixo |
| 5 | Simple Text | Se for versão ampliada de trabalho apresentado em evento, qual evento? | não | |
| 6 | Section Break | Autor responsável | | |
| 7 | Name Fields | Nome completo | sim | só First Name, rótulo "Nome completo" |
| 8 | Email | E-mail | sim | |
| 9 | Simple Text | Formação | não | placeholder "Ex.: graduando em Direito" |
| 10 | Simple Text | Instituição | não | |
| 11 | Simple Text | ORCID | não | placeholder "0000-0000-0000-0000" |
| 12 | Repeat Field (ou Text Area) | Coautores (até dois): nome, e-mail, formação, instituição, ORCID | não | limite de 2 linhas |
| 13 | Section Break | Declarações | | |
| 14 | 4 campos **Terms & Conditions**, um por declaração | ver textos abaixo | sim | um Checkbox com várias opções não obriga a marcar todas |
| 15 | GDPR Agreement | ver texto abaixo | sim | |
| 16 | Text Area | Observações | não | máx. 2000 caracteres |

Botão de envio: "Enviar artigo".

### Configuração do upload (campo 4)
- Tipos permitidos: só **.docx** (Document > docx).
- Tamanho máximo: **10 MB**. Máximo de arquivos: 1.
- File Location Type: **Fluent Forms Default**. Nunca "Media Library": a biblioteca de mídia é pública.

### Declarações (campo 14), uma por item
1. O artigo é inédito e não está em avaliação em outro periódico.
2. O arquivo não traz o nome dos autores nem outra identificação de autoria.
3. Se o artigo for publicado, concordo com a licença CC BY 4.0. Os autores mantêm os direitos sobre o texto.
4. Estou ciente de que a triagem usa uma ferramenta de inteligência artificial como apoio, e que as decisões são tomadas por pessoas.

### GDPR Agreement (campo 15)
"Autorizo o uso dos meus dados e dos dados dos coautores apenas para a avaliação e a publicação do artigo."

## 3. Configurações do formulário (Settings & Integrations)
- **Confirmation:** mensagem na mesma página: "Artigo recebido. Seu protocolo é VS-{submission.id}. Enviamos a confirmação para o seu e-mail."
- **Email Notifications:**
  - Para o editor: para contato@editoravoice.com.br, assunto "[Revista] Nova submissão VS-{submission.id}: {título do artigo, escolhido em Add Shortcodes}", corpo {all_data}, **anexar o arquivo** (Attach uploaded files), Reply-To = e-mail do autor.
  - Para o autor: para o campo E-mail, assunto "Recebemos seu artigo: protocolo VS-{submission.id}", corpo explicando que o próximo passo é a triagem e que o resultado chega por este e-mail. Sem anexo.
- **Spam:** em Global Settings, ligue o Honeypot. Se o spam aparecer, ative o Turnstile da Cloudflare (sem cookies de rastreamento).
- **Entradas:** guarde as entradas até a decisão final de cada artigo. Depois disso, apague as entradas recusadas (há a opção Auto Delete Entries).

## 4. E-mail confiável (recomendado)
E-mails com anexo enviados pelo WordPress costumam cair no spam. Instale o **FluentSMTP** (gratuito) e envie pela caixa contato@editoravoice.com.br da Hostinger.

## 5. Depois de publicar
- Abra `/revista/#submissao`: o formulário aparece sozinho no lugar do e-mail.
- Limpe o cache do LiteSpeed se ainda aparecer o e-mail.
- Faça um envio de teste com um .docx qualquer e confira os dois e-mails.
- Confira que a pasta `wp-content/uploads/fluentform/` não lista arquivos pela web.
