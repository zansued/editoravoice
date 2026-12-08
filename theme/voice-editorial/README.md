# Tema Voice Editorial

Tema WordPress clássico da Voice Editora. Ele não depende do Elementor nem de nenhum construtor de páginas.

| Arquivo | Para quê |
| :--- | :--- |
| `front-page.php` | Home tipográfica (D7): abertura, números, catálogo proporcional, publicar, revista, blog (3 últimos posts), sobre e contato |
| `assets/css/home.css` | Estilos da home, carregados só na página inicial |
| `assets/fonts/` | Archivo e Instrument Serif (OFL), servidas pelo próprio tema |
| `page-revista.php` | Página com slug `revista`, na estrutura exigida pelo CBISSN/IBICT |
| `inc/catalog.php` | **Fonte única do catálogo.** Para adicionar uma obra, edite o array (inclusive `type`: Anais, Coletânea ou Obra de autor) e coloque a capa (520 px, .webp) em `assets/covers/{id}.webp` |
| `index.php` / `single.php` | Lista do blog e post |
| `page.php` | Páginas comuns, como as políticas |
| `404.php` | Página não encontrada |
| `assets/js/shelf.js` | Estante da home antiga (0.1.x). Não é mais carregado |

## Regras
- Só entram obras e dados reais, conferidos na publicação (ver `docs/DECISIONS.md`, D1).
- `voice_todo('...')` marca uma pendência editorial. Ela aparece só para quem está logado como editor, nunca para o público. Remova a chamada quando o dado for confirmado.
- Os menus podem ser definidos em Aparência > Menus ("Menu principal" e "Links do rodapé"). Sem menu atribuído, o tema usa os links padrão de `functions.php`.

## Testar localmente
Veja `docs/DEPLOY.md`, seção "Teste local".
