/* Vida da home (0.5.0): revela ao rolar, conta números, filtra a estante, inclina as capas.
   Sem este arquivo a página continua completa; ele só acrescenta movimento. */
(function () {
  var root = document.documentElement;
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  window.vtVida = true;
  root.classList.add('vt-js');

  // Revelar ao entrar na tela
  var items = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && !still) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-in'); });
  }

  // Contadores: 0 → valor real, quando aparecem
  var fmt = new Intl.NumberFormat('pt-BR');
  function count(el) {
    var end = parseInt(el.getAttribute('data-count'), 10), t0 = null, dur = 1600;
    function step(t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt.format(Math.round(end * eased));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if (!still && 'IntersectionObserver' in window) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { count(e.target); co.unobserve(e.target); } });
    }, { threshold: 0.6 });
    document.querySelectorAll('[data-count]').forEach(function (el) { co.observe(el); });
  }

  // Filtro da estante
  var bar = document.querySelector('.vt-filter');
  if (bar) {
    bar.hidden = false;
    bar.addEventListener('click', function (ev) {
      var b = ev.target.closest('button[data-filter]');
      if (!b) return;
      var f = b.getAttribute('data-filter');
      bar.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      document.querySelectorAll('.vt-book').forEach(function (book) {
        book.hidden = !!f && book.getAttribute('data-type') !== f;
      });
    });
  }

  // Capas da abertura: entram, depois flutuam e seguem o mouse
  var fan = document.querySelector('.vt-fan');
  if (fan && !still) {
    setTimeout(function () { fan.classList.add('is-dealt'); }, 1700);
    var hero = fan.closest('.vt-hero');
    if (hero && window.matchMedia('(pointer: fine)').matches) {
      hero.addEventListener('pointermove', function (ev) {
        var r = hero.getBoundingClientRect();
        fan.style.setProperty('--mx', ((ev.clientX - r.left) / r.width - 0.5).toFixed(3));
        fan.style.setProperty('--my', ((ev.clientY - r.top) / r.height - 0.5).toFixed(3));
      });
      hero.addEventListener('pointerleave', function () { fan.style.setProperty('--mx', 0); fan.style.setProperty('--my', 0); });
    }
  }

  // Linha do tempo: o fio vermelho se enche conforme a seção passa
  var tl = document.querySelector('[data-timeline]');
  if (tl && !still) {
    var tick = false;
    function update() {
      var r = tl.getBoundingClientRect(), vh = window.innerHeight;
      var p = Math.min(Math.max((vh * 0.85 - r.top) / (r.height + vh * 0.3), 0), 1);
      tl.style.setProperty('--progress', p.toFixed(3));
      tick = false;
    }
    window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  }
})();
