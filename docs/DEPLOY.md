# Plano de instalação do tema Voice Editorial

**Situação:** o tema foi testado só localmente. Nada foi alterado em produção.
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
- Ativar de novo o Hello Elementor e voltar o modelo das páginas 1074 e 1510 para `elementor_canvas`.
- Se algo sair do controle, restaurar o backup do passo 1.

## Teste local (reprodutível)
WordPress 7.1.5 com o plugin SQLite Database Integration, PHP 8.3 (`php -S` com um roteador) e conteúdo real importado pela API pública: 4 políticas e 8 posts. Resultado em 2026-12-07:
- `/`, `/revista/`, `/blog/`, as políticas e os posts respondem 200, e `/nao-existe/` responde 404;
- nenhum erro de PHP ou de JavaScript;
- nenhum transbordamento horizontal a 1440 px e a 390 px.
