// Catálogo real da Editora Voice. Fonte: PDFs publicados em editoravoice.com.br (auditados em 2026-12-07).
// Não adicionar obras, ISBNs ou números que não estejam na própria publicação.
const UP = 'https://editoravoice.com.br/wp-content/uploads/';
const BOOKS = [
  { id: 'conjuri-2024-congresso', spine: 'XVI Conjuri', bg: '#141414', fg: '#c9a45c', year: 2024, pages: 768,
    title: 'XVI Conjuri: Congresso Jurídico Integrado',
    credit: 'Coordenação de Ezequiel Anderson Junior, Joaquim Pedro de Oliveira Volante e Marice Taques Pereira',
    house: 'OAB Subseção Maringá', isbn: '978-85-68016-29-9', pdf: UP + '2024/12/XVI-Conjuri-2024-OAB-Maringa.pdf' },
  { id: 'conjuri-2024-anais', spine: 'Anais do XVI Conjuri', bg: '#1c1c1b', fg: '#c9a45c', year: 2024, pages: 206,
    title: 'Anais do XVI Conjuri',
    credit: 'Coordenação de Ezequiel Anderson Junior',
    house: 'OAB Subseção Maringá', pdf: UP + '2024/11/XVI-CONJURI-OAB-2024.pdf' },
  { id: 'coletanea-faculdade-maringa-2024', spine: 'Coletânea Jurídica', bg: '#1e5b42', fg: '#e8f3ec', year: 2024, pages: 355,
    title: 'Coletânea Jurídica',
    credit: 'Organização de Débora Goeldner Pereira Oliveira e Tais Zanini de Sá',
    house: 'Faculdade Maringá', isbn: '978-65-01-09467-0', pdf: UP + '2024/11/COLETANEA-Juridica-Faculdade-Maringa-2024.pdf' },
  { id: 'coletanea-tcc-uninga-2024', spine: 'Coletânea de Conclusão de Curso', bg: '#16140a', fg: '#c8a46a', year: 2024, pages: 185,
    title: 'Coletânea Jurídica de Conclusão de Curso',
    credit: 'Organização de Angélica Ferreira Rosa e outros nove docentes',
    house: 'Uningá', pdf: UP + '2024/11/Coletanea-Juridica-de-Conclusao-de-Curso-Uninga-2024.pdf' },
  { id: 'simposio-faculdade-maringa-2023', spine: 'XXV Simpósio Jurídico', bg: '#54514e', fg: '#9be27a', year: 2023, pages: 321,
    title: 'Anais do XXV Simpósio Jurídico: entre reformas e desafios',
    credit: 'Coordenação de Fernando Rodrigues de Almeida',
    house: 'Faculdade Maringá', pdf: UP + '2024/11/Anais-do-XXV-Simposio-Juridico-Faculdade-Maringa-2023.pdf' },
  { id: 'coletanea-civil-2023', spine: 'Coletânea Jurídica I', bg: '#1a4638', fg: '#e8f3ec', year: 2023, pages: 378,
    title: 'Coletânea Jurídica I: Direito Civil e Processual Civil',
    credit: 'Organização de Amaury Antônio Meller Filho, Debora Goeldner Pereira Oliveira e Tais Zanini de Sá',
    house: 'Faculdade Maringá', pdf: UP + '2024/11/COLETANEA-JURIDICA-I-DIREITO-CIVIL-E-PROCESSUAL-CIVIL-2023.pdf' },
  { id: 'jornada-uninga-2023', spine: 'Jornada de Direito', bg: '#22234a', fg: '#e6e7ff', year: 2023, pages: 148,
    title: 'Anais da Jornada Acadêmica do Curso de Direito',
    credit: 'Artigos e resumos expandidos',
    house: 'Uningá', isbn: '978-65-00-85897-6', pdf: UP + '2024/11/ANAIS-DA-JORNADA-DE-DIREITO-UNINGA-2023.pdf' },
  { id: 'pnl-2023', spine: 'PNL', bg: '#016231', fg: '#f3f7ee', year: 2023, pages: 34,
    title: 'Programação Neurolinguística: 20 scripts para a autoestima e o amor-próprio',
    credit: 'Guilherme Zanini de Sá',
    house: 'Obra de autor', pdf: null },
];

const fmt = n => n.toLocaleString('pt-BR');

function renderShelf() {
  const shelf = document.getElementById('shelf');
  const preview = document.getElementById('shelf-preview');
  const caption = document.querySelector('.shelf__title');
  const hint = document.querySelector('.shelf__hint');
  const idle = [caption.textContent, hint.textContent, preview.src];
  BOOKS.forEach(b => {
    const li = document.createElement('li');
    li.className = 'spine';
    li.style.setProperty('--pages', b.pages);
    li.style.setProperty('--bg', b.bg);
    li.style.setProperty('--fg', b.fg);
    li.innerHTML = `<a href="#obra-${b.id}" aria-label="${b.title}, ${b.year}, ${fmt(b.pages)} páginas"><span aria-hidden="true">${b.spine}</span></a>`;
    const show = () => {
      shelf.querySelectorAll('.is-active').forEach(e => e.classList.remove('is-active'));
      li.classList.add('is-active');
      preview.src = `assets/covers/${b.id}.webp`;
      caption.textContent = b.title;
      hint.textContent = `${b.house}, ${b.year}. ${fmt(b.pages)} páginas.`;
    };
    li.addEventListener('mouseenter', show);
    li.addEventListener('focusin', show);
    shelf.appendChild(li);
  });
  shelf.addEventListener('mouseleave', () => {
    shelf.querySelectorAll('.is-active').forEach(e => e.classList.remove('is-active'));
    [caption.textContent, hint.textContent, preview.src] = idle;
  });
  // pré-carrega as capas para a troca ser imediata
  BOOKS.forEach(b => { const i = new Image(); i.src = `assets/covers/${b.id}.webp`; });
}

function renderCatalog() {
  const root = document.getElementById('catalog-list');
  const years = [...new Set(BOOKS.map(b => b.year))];
  root.innerHTML = years.map(y => `
    <section class="year" aria-labelledby="ano-${y}">
      <h3 class="year__label" id="ano-${y}">${y}</h3>
      <ul class="works">
        ${BOOKS.filter(b => b.year === y).map(b => `
          <li class="work" id="obra-${b.id}">
            <img src="assets/covers/${b.id}.webp" alt="" width="104" height="147" loading="lazy">
            <div class="work__body">
              <h4 class="work__title">${b.title}</h4>
              <p class="work__credit">${b.credit}</p>
              <p class="work__meta">${b.house}<span>${fmt(b.pages)} páginas</span>${b.isbn ? `<span>ISBN ${b.isbn}</span>` : ''}</p>
            </div>
            ${b.pdf ? `<a class="work__read" href="${b.pdf}">Ler o PDF</a>` : `<a class="work__read" href="#contato">Como adquirir</a>`}
          </li>`).join('')}
      </ul>
    </section>`).join('');
}

renderShelf();
renderCatalog();
