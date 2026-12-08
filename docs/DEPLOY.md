# Plano de instalação do tema Voice Editorial

**Situação:** o tema **voice-editorial 0.1.1 está ativo em produção desde 2026-12-07**, instalado com a autorização do Guilherme.

## O que foi feito em 2026-12-07
- **Arquivos:** os 22 arquivos do tema foram enviados por TUS para `public_html/wp-content/themes/voice-editorial/` e conferidos por hash. A única diferença é o logo PNG, que a CDN da Hostinger recomprime.
- **Ativação:** pela API da Hostinger. O tema anterior era `hello-elementor` 3.5.2.
- **Banco de dados:** **não foi alterado.** O tema resolve três coisas em código:
  - força os seus templates nas páginas Início e Revista, que usam o Elementor Canvas;
  - redireciona com 301 `sobre-a-revista`, `anteriores`, `sobre-a-editora` e `formulario-de-submissao-de-artigo`;
  - esvazia, na API pública, o conteúdo antigo dessas páginas;
  - também tira os estilos visuais do Elementor das páginas renderizadas pelo tema.
- **Cache:** o do LiteSpeed e o da CDN foram limpos depois de cada envio.
- **Conferência:** todas as rotas responderam 200, a página inexistente respondeu 404 e os redirects 301 funcionaram.
  - Nenhum termo inventado (ISSN, Qualis, Coimbra, S.A., DOI, "Desde 2010") aparece nas páginas públicas.
  - Não houve erros de JavaScript nem transbordamento a 1440 px e a 390 px.
- **Backup:** a API não cria backup em hospedagem compartilhada. O risco foi aceito porque a mudança é só de arquivos de tema, sem tocar no banco.

## Pendências pós-instalação (no painel WordPress)
- Limpar no banco o conteúdo inventado das páginas antigas. Hoje ele está oculto pelo tema, mas continua armazenado.
- Avaliar a desativação do Elementor, do Dynamic Content for Elementor e do tema Newspaper, que está inativo.
- Confirmar os dados que ainda aparecem como pendência só para editores (`voice_todo`).
**Regra:** cada passo abaixo exige a autorização explícita do Guilherme, e o backup vem sempre primeiro.

## O que existe em produção (levantado em 2026-12-07)
- Tema ativo: **Hello Elementor**. Plugins vistos na home: Elementor, Dynamic Content for Elementor, Fluent Forms, dFlip, Footnotation e ARMember.
- As páginas **Início (1510)** e **Revista (1074)** usam o modelo `elementor_canvas`. **Esse modelo passa por cima do tema** e precisa voltar para "Modelo padrão", senão o tema novo não aparece nessas páginas.
- O conteúdo antigo dessas páginas continua no banco e na API pública (`/wp-json/wp/v2/pages/1074`), com ISSN, Qualis e DOI inventados. Trocar o tema não apaga isso: é preciso limpar o conteúdo.
- Páginas com conteúdo inventado: `revista`, `sobre-a-revista`, `anteriores`, `sobre-a-editora`, `formulario-de-submissao-de-artigo` e `home-2`.
- Páginas de plugins (ARMember: login e registro; tagDiv: `tds-*` e `latest-posts-living-pro`): é preciso verificar se ainda são usadas.

## Passo a passo
1. **Backup completo** (arquivos e banco) pelo hPanel da Hostinger: Sites > Backups. Anote a data e a hora.
2. Enviar o tema: zip de `theme/voice-editorial/`, enviado em Aparência > Temas > Adicionar novo. Por enquanto, só instalar, **sem ativar**.
3. Conferir na pré-visualização (Aparência > Temas > Visualizar ao vivo): a home, `/revista/`, `/blog/`, um post e uma política.
4. Na página Revista (1074) e na Início (1510): Atributos da página > Modelo = **Modelo padrão**. Trocar o conteúdo por um parágrafo neutro ("Conteúdo gerado pelo tema.").
5. Ativar o tema.
6. Despublicar (rascunho, sem excluir) as páginas `sobre-a-revista`, `anteriores`, `sobre-a-editora` e `formulario-de-submissao-de-artigo`. Criar redirecionamentos 301 delas para `/revista/` ou para `/#contato`.
7. Conferir em produção: as páginas do passo 3, a 404 e o celular.
8. Desativar o Elementor e os seus complementos só depois de confirmar que nenhuma outra página depende deles. Esse passo pode ser adiado.

## Como desfazer
- Mais rápido: ativar de novo o tema `hello-elementor` (pela API da Hostinger, `wordpress_themes_activate`, ou em Aparência > Temas) e limpar o cache.
- Ativar de novo o Hello Elementor e voltar o modelo das páginas 1074 e 1510 para `elementor_canvas`.
- Se algo sair do controle, restaurar o backup do passo 1.

## Teste local (reprodutível)
WordPress 7.1.5 com o plugin SQLite Database Integration, PHP 8.3 (`php -S` com um roteador) e conteúdo real importado pela API pública: 4 políticas e 8 posts. Resultado em 2026-12-07:
- `/`, `/revista/`, `/blog/`, as políticas e os posts respondem 200, e `/nao-existe/` responde 404;
- nenhum erro de PHP ou de JavaScript;
- nenhum transbordamento horizontal a 1440 px e a 390 px.

## Limpeza de plugins (2026-12-07)
Feita pela API da Hostinger. Os plugins foram **desativados, não excluídos**: para desfazer, basta reativar.

**Desativados:** ultrapack-auto-updater, advanced-custom-fields-pro, becustom, amp, instant-images, show-posts-and-pages-id, footnotation, armember-membership, wordpress-mcp, hostinger-ai-assistant, mailpoet-premium, fluentformpro, dynamic-content-for-elementor.

**Continuam ativos:** dflip (leitor de PDF dos livros), elementor (até as páginas antigas virarem HTML limpo), fluentform (formulário de contato, versão gratuita), hostinger, litespeed-cache, mailpoet.

**Conferência depois de cada leva** (`cmp.sh`, que compara o texto visível de 9 páginas com o retrato anterior):
- todas as páginas respondem 200;
- a única perda é o link "Vá para versão mobile" do AMP (22 caracteres por página);
- o formulário de contato mantém os campos;
- nenhum erro de PHP.

**Para o Guilherme excluir no painel** (Plugins > Excluir), depois de fazer um backup:
- todos os desativados acima;
- Elementor Pro, Link Whisper Premium, tagDiv Composer e o tema Newspaper, que já estavam inativos;
- antes de excluir o MailPoet Premium, exportar os assinantes do MailPoet, se houver;
- depois, as páginas do ARMember (login e registro).

## Incidente: categorias de spam (2026-12-07)
**Achado:** 35 categorias de cassino e apostas (IDs 99 a 134), todas com 0 posts. Não havia post nem página de spam publicados. Os 10.073 arquivos de `uploads` não tinham PHP suspeito: os 17 arquivos .php são os "index.php" padrão, de 27 ou 28 bytes.

**Ação:** com a autorização do Guilherme, as categorias foram apagadas pela API REST, por um fluxo n8n de uso único (já arquivado: "Voice | Limpeza única de categorias spam"). O fluxo só apagava um ID da lista que também tivesse 0 posts. Ficaram 13 categorias legítimas, com a mesma contagem de posts.

Apagadas: 99 ! Без рубрики, 101 1win Turkiye, 102 bbrbet colombia, 103 king johnnie, 104 1win India, 105 casino, 106 casino onlina ca, 107 1WIN Official In Russia, 108 1xbet casino BD, 109 pinco, 110 Ramenbet, 111 crazy time, 112 Kasyno Online PL, 113 casinò online it, 114 online casino au, 115 casino online ar, 116 ricky casino australia, 117 1winRussia, 118 1win uzbekistan, 119 sweet bonanza TR, 120 Basaribet, 121 Masalbet, 122 casibom tr, 123 Slots, 124 1xbet Morocco, 125 888starz bd, 126 sugar rush, 127 Bankobet, 128 slottica, 129 Mostbet Russia, 130 Maribet casino TR, 131 Комета Казино, 132 Gama Casino, 133 bizzo casino, 134 verde casino poland.

**Causa: não determinada.** As hipóteses são um plugin pirata ou vulnerável (há restos de Revolution Slider, LayerSlider e BeTheme em `uploads`, e o Ultrapack era a origem dos premium) ou uma senha comprometida.

**Pendências (painel, Guilherme):**
- rodar o scanner de malware do hPanel;
- revisar os usuários;
- trocar as senhas e ativar a verificação em duas etapas;
- excluir os plugins desativados;
- conferir o `.htaccess` em `uploads/2020/02` e `uploads/2022/10`, e o mu-plugin `wp-recovery-agent`.

## Wordfence (2026-12-07)
Instalado e ativado pela API da Hostinger: `wordfence` 9.2.0, versão gratuita. O site seguiu igual (`cmp.sh`: todas as páginas responderam 200, sem erro de PHP, formulário intacto). O primeiro scan e a configuração do firewall ficam com o Guilherme, no painel.

## Tema 0.1.3 (2026-12-08)
Troca "Editora Voice" por "Voice Editora" no tema (D5). Só arquivos de tema, sem tocar no banco. Pendências no painel, com o Guilherme: título do site sem o ponto inicial e Configurações > Leitura > Página de posts = "Blog Voice" (hoje vazia, por isso o link "Todos os textos do blog" cai na home e /blog/ fica sem posts).

## Tema 0.1.4 (2026-12-08)
Inclui a 0.1.3. Adiciona `inc/agent-ready.php` (D6). Só arquivos de tema. Testado com stubs de PHP: JSON-LD válido com 12 nós na home, robots.txt com a linha Content-Signal dentro de `User-agent: *`, links de Sobre/Contato no rodapé. Conferir em produção depois da instalação: `view-source` da home, `/robots.txt`, `/wp-sitemap-posts-page-1.xml` e o Rich Results Test do Google.
