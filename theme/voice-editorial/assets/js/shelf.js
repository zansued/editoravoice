// Estante da home: passar o mouse ou o foco numa lombada mostra a capa e os dados da obra.
(() => {
  const shelf = document.getElementById('shelf');
  if (!shelf) return;
  const preview = document.getElementById('shelf-preview');
  const title = document.querySelector('.shelf__title');
  const hint = document.querySelector('.shelf__hint');
  const idle = [title.textContent, hint.textContent, preview.src];
  const clear = () => shelf.querySelectorAll('.is-active').forEach(e => e.classList.remove('is-active'));
  shelf.querySelectorAll('.spine').forEach(li => {
    const show = () => {
      clear();
      li.classList.add('is-active');
      preview.src = li.dataset.cover;
      title.textContent = li.dataset.title;
      hint.textContent = li.dataset.hint;
    };
    li.addEventListener('mouseenter', show);
    li.addEventListener('focusin', show);
    new Image().src = li.dataset.cover; // pré-carrega a capa
  });
  shelf.addEventListener('mouseleave', () => {
    clear();
    [title.textContent, hint.textContent, preview.src] = idle;
  });
})();
