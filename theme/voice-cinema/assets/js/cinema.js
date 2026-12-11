/**
 * Voice Cinema — Motor leve 60/120fps (Paralaxe Z-Depth, Rio de Tinta, Estante 3D e Áudio Nativo)
 */
(function () {
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePtr = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* 1. Menu Mobile */
  var header = document.getElementById('vcHeader');
  var menuBtn = document.getElementById('vcMenuToggle');
  if (header && menuBtn) {
    menuBtn.addEventListener('click', function () {
      var open = header.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && header.classList.contains('is-open')) {
        header.classList.remove('is-open');
        menuBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* 2. Motor Apple-grade Canvas Motion Scroll 60/120fps no Hero */
  var heroSec = document.getElementById('abertura');
  var heroCanvas = document.getElementById('vcHeroCanvas');
  var heroPoster = document.getElementById('vcHeroPoster');
  var heroScrim = document.getElementById('vcHeroScrim');
  var heroWatermark = document.getElementById('vcHeroWatermark');
  var heroBeat1 = document.getElementById('vcHeroBeat1');
  var heroBeat2 = document.getElementById('vcHeroBeat2');
  var scrollCue = document.getElementById('vcScrollCue');

  var saveData = navigator.connection && navigator.connection.saveData;
  var motionSeq = null;

  if (heroSec && heroCanvas && !reduced && !saveData) {
    var baseUrl = heroSec.getAttribute('data-vc-frames-base') || '';
    var totalFrames = parseInt(heroSec.getAttribute('data-vc-frames-count') || '0', 10);
    var ctx = heroCanvas.getContext ? heroCanvas.getContext('2d', { alpha: false }) : null;

    if (ctx && baseUrl && totalFrames > 1) {
      var imgs = new Array(totalFrames);
      var loaded = new Array(totalFrames);
      var targetF = 0;
      var currentF = 0;
      var lastDrawn = -1;
      var rafId = 0;
      var cw = 0;
      var ch = 0;

      function pad3(n) {
        var s = String(n);
        return s.length === 1 ? '00' + s : (s.length === 2 ? '0' + s : s);
      }
      function resizeCanvas() {
        var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        var rect = heroCanvas.getBoundingClientRect();
        cw = Math.max(1, Math.round(rect.width * dpr));
        ch = Math.max(1, Math.round(rect.height * dpr));
        if (heroCanvas.width !== cw || heroCanvas.height !== ch) {
          heroCanvas.width = cw;
          heroCanvas.height = ch;
          lastDrawn = -1;
          drawNearest(Math.round(currentF));
        }
      }
      function drawCover(img) {
        if (!img || !img.naturalWidth || !cw || !ch) return;
        var ir = img.naturalWidth / img.naturalHeight;
        var cr = cw / ch;
        var dw, dh, dx, dy;
        if (cr > ir) {
          dw = cw;
          dh = cw / ir;
          dx = 0;
          dy = (ch - dh) * 0.5;
        } else {
          dh = ch;
          dw = ch * ir;
          dx = (cw - dw) * 0.52;
          dy = 0;
        }
        ctx.drawImage(img, dx, dy, dw, dh);
        if (!heroCanvas.classList.contains('is-ready')) {
          heroCanvas.classList.add('is-ready');
        }
      }
      function drawNearest(idx) {
        var clamped = Math.max(0, Math.min(totalFrames - 1, idx));
        var best = -1;
        if (loaded[clamped]) {
          best = clamped;
        } else {
          for (var d = 1; d < totalFrames; d++) {
            if (clamped - d >= 0 && loaded[clamped - d]) { best = clamped - d; break; }
            if (clamped + d < totalFrames && loaded[clamped + d]) { best = clamped + d; break; }
          }
        }
        if (best >= 0 && best !== lastDrawn) {
          drawCover(imgs[best]);
          lastDrawn = best;
        }
      }
      function stepLerp() {
        rafId = 0;
        var diff = targetF - currentF;
        if (Math.abs(diff) < 0.04) {
          currentF = targetF;
          drawNearest(Math.round(currentF));
          return;
        }
        currentF += diff * 0.18;
        drawNearest(Math.round(currentF));
        rafId = requestAnimationFrame(stepLerp);
      }
      function setProgress(p) {
        targetF = Math.max(0, Math.min(1, p)) * (totalFrames - 1);
        if (!rafId) rafId = requestAnimationFrame(stepLerp);
      }

      /* Onda 1: keyframes esparsos (1 a cada 4 + último) para scrubbing imediato; Onda 2: quadros intermediários */
      var queue = [];
      var seen = {};
      function enqueue(i) {
        if (i >= 0 && i < totalFrames && !seen[i]) { seen[i] = true; queue.push(i); }
      }
      enqueue(0);
      enqueue(totalFrames - 1);
      for (var k = 0; k < totalFrames; k += 4) enqueue(k);
      for (var m = 2; m < totalFrames; m += 4) enqueue(m);
      for (var r = 1; r < totalFrames; r++) enqueue(r);

      var cursor = 0;
      var activeLoads = 0;
      var maxConc = 6;
      function pump() {
        while (activeLoads < maxConc && cursor < queue.length) {
          (function (idx) {
            activeLoads++;
            var im = new Image();
            im.decoding = 'async';
            im.onload = function () {
              imgs[idx] = im;
              loaded[idx] = true;
              activeLoads--;
              if (idx === 0 && lastDrawn === -1) drawNearest(0);
              else if (Math.abs(idx - Math.round(currentF)) <= 3) drawNearest(Math.round(currentF));
              pump();
            };
            im.onerror = function () { activeLoads--; pump(); };
            im.src = baseUrl + 'f' + pad3(idx + 1) + '.webp';
          })(queue[cursor++]);
        }
      }

      if (heroPoster && heroPoster.complete && heroPoster.naturalWidth) {
        imgs[0] = heroPoster;
        loaded[0] = true;
      }
      resizeCanvas();
      window.addEventListener('resize', resizeCanvas, { passive: true });

      /* Adia o preload dos 87 frames para após window.load (ou 1º scroll), liberando o load inicial */
      var framesStarted = false;
      function startFrames() {
        if (framesStarted) return;
        framesStarted = true;
        pump();
      }
      if (document.readyState === 'complete') {
        startFrames();
      } else {
        window.addEventListener('load', startFrames, { once: true });
        window.addEventListener('scroll', startFrames, { once: true, passive: true });
      }

      motionSeq = { setProgress: setProgress };
    }
  }

  /* 3. Partículas douradas sutis no Hero */
  var dustWrap = document.getElementById('vcHeroDust');
  if (dustWrap && !reduced) {
    for (var i = 0; i < 14; i++) {
      var dot = document.createElement('span');
      dot.className = 'vc-dust';
      dot.style.left = (10 + Math.random() * 80) + '%';
      dot.style.top = (30 + Math.random() * 70) + '%';
      dot.style.animationDuration = (11 + Math.random() * 14) + 's';
      dot.style.animationDelay = (-Math.random() * 14) + 's';
      dustWrap.appendChild(dot);
    }
  }

  /* 4. Motor de Scroll 60fps (Compositor-only: transform & opacity) */
  var prog = document.getElementById('vcProgress');
  var storyTrack = document.getElementById('vcStoryTrack');
  var inkPath = document.getElementById('vcInkPath');
  var inkLen = inkPath ? inkPath.getTotalLength() : 500;
  if (inkPath) {
    inkPath.style.strokeDasharray = String(inkLen);
    inkPath.style.strokeDashoffset = String(inkLen);
  }

  var stepEls = document.querySelectorAll('.vc-story-step');
  var frameEls = document.querySelectorAll('.vc-story-frame');
  var scrubBtns = document.querySelectorAll('.vc-scrub-btn');
  var sections = document.querySelectorAll('[data-vc-section]');
  var activeScene = 0;

  function setScene(idx) {
    if (idx === activeScene) return;
    activeScene = idx;
    stepEls.forEach(function (el, n) { el.classList.toggle('is-active', n === idx); });
    frameEls.forEach(function (el, n) { el.classList.toggle('is-active', n === idx); });
  }
  stepEls.forEach(function (el, n) {
    el.addEventListener('click', function () { setScene(n); });
  });
  scrubBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.getElementById(btn.getAttribute('data-target'));
      if (target) target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
    });
  });

  function clamp01(v) { return v < 0 ? 0 : (v > 1 ? 1 : v); }

  var ticking = false;
  function updateScroll() {
    ticking = false;
    var y = window.scrollY || window.pageYOffset || 0;
    var maxY = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    if (prog) prog.style.transform = 'scaleX(' + Math.min(1, y / maxY).toFixed(4) + ')';
    if (header) header.classList.toggle('is-scrolled', y > 32);

    if (reduced) return;

    var vh = window.innerHeight || 800;
    if (heroSec) {
      var hRect = heroSec.getBoundingClientRect();
      var hTotal = Math.max(1, heroSec.offsetHeight - vh);
      var hp = clamp01(-hRect.top / hTotal);

      if (motionSeq) motionSeq.setProgress(hp);

      /* Beat 1: visível em 0% -> 26%, sai suavemente entre 26% -> 46% */
      var b1 = 1 - clamp01((hp - 0.24) / 0.22);
      if (heroBeat1) {
        heroBeat1.style.opacity = b1.toFixed(3);
        heroBeat1.style.transform = 'translate3d(0,' + ((1 - b1) * -32).toFixed(1) + 'px,0)';
        heroBeat1.classList.toggle('is-inactive', b1 < 0.08);
      }

      /* Scrim lateral alivia conforme o livro abre em destaque central */
      if (heroScrim) {
        heroScrim.style.opacity = (0.28 + b1 * 0.72).toFixed(3);
      }

      /* Marca d'água VOICE sobe e dissolve no mergulho da câmera */
      if (heroWatermark) {
        heroWatermark.style.opacity = (b1 * 0.9).toFixed(3);
        heroWatermark.style.transform = 'translate3d(-50%,calc(-50% + ' + (hp * -90).toFixed(1) + 'px),0)';
      }

      /* Beat 2: entra entre 54% -> 72% acima do livro aberto iluminado e acompanha a saída */
      var b2 = clamp01((hp - 0.54) / 0.18);
      if (heroBeat2) {
        heroBeat2.style.opacity = b2.toFixed(3);
        heroBeat2.style.transform = 'translate3d(0,' + ((1 - b2) * 24).toFixed(1) + 'px,0)';
        heroBeat2.classList.toggle('is-inactive', b2 < 0.25);
        heroBeat2.setAttribute('aria-hidden', b2 < 0.25 ? 'true' : 'false');
      }

      /* Indicador de rolagem some assim que o visitante inicia o movimento */
      if (scrollCue) {
        var cOp = 1 - clamp01(hp / 0.1);
        scrollCue.style.opacity = cOp.toFixed(3);
        scrollCue.style.pointerEvents = cOp < 0.1 ? 'none' : 'auto';
      }
    }

    if (storyTrack && window.innerWidth > 960) {
      var rect = storyTrack.getBoundingClientRect();
      var total = Math.max(1, storyTrack.offsetHeight - vh);
      var sp = clamp01(-rect.top / total);
      if (inkPath) inkPath.style.strokeDashoffset = (inkLen * (1 - sp)).toFixed(2);
      setScene(Math.min(3, Math.floor(sp * 4)));
    }

    if (scrubBtns.length && sections.length) {
      var curId = sections[0].getAttribute('id');
      sections.forEach(function (sec) {
        if (sec.getBoundingClientRect().top <= vh * 0.45) curId = sec.getAttribute('id');
      });
      scrubBtns.forEach(function (b) {
        b.classList.toggle('is-active', b.getAttribute('data-target') === curId);
      });
    }
  }

  function onScroll() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(updateScroll);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  updateScroll();

  /* 5. Filtros & Modal do Catálogo de Obras */
  var filterBtns = document.querySelectorAll('[data-book-filter]');
  var bookCards = document.querySelectorAll('[data-book-card]');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var type = btn.getAttribute('data-book-filter');
      filterBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
      bookCards.forEach(function (card) {
        var match = type === 'Todas' || card.getAttribute('data-book-type') === type;
        card.classList.toggle('is-hidden', !match);
      });
    });
  });

  var modal = document.getElementById('vcBookModal');
  if (modal) {
    var mCover = document.getElementById('vcModalCover');
    var mType = document.getElementById('vcModalType');
    var mTitle = document.getElementById('vcModalTitle');
    var mCredit = document.getElementById('vcModalCredit');
    var mHouse = document.getElementById('vcModalHouse');
    var mPages = document.getElementById('vcModalPages');
    var mIsbn = document.getElementById('vcModalIsbn');
    var mFlip = document.getElementById('vcModalFlip');
    var mPdf = document.getElementById('vcModalPdf');
    var closeBtn = document.getElementById('vcModalClose');

    function closeModal() {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
    }
    document.querySelectorAll('[data-open-book]').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var raw = trigger.getAttribute('data-book-json');
        if (!raw) return;
        try {
          var b = JSON.parse(raw);
          if (mCover) { mCover.src = b.cover || ''; mCover.alt = b.title || ''; }
          if (mType) mType.textContent = (b.type || '') + ' · ' + (b.year || '');
          if (mTitle) mTitle.textContent = b.title || '';
          if (mCredit) mCredit.textContent = b.credit || '';
          if (mHouse) mHouse.textContent = b.house || '';
          if (mPages) mPages.textContent = (b.pages || '') + ' páginas · ' + (b.year || '');
          if (mIsbn) mIsbn.textContent = b.isbn || '—';
          if (mFlip) {
            if (b.dflipId && b.pdf) {
              mFlip.href = b.pdf;
              mFlip.setAttribute('data-dflip-open', b.dflipId);
              mFlip.style.display = 'inline-flex';
            } else {
              mFlip.removeAttribute('data-dflip-open');
              mFlip.style.display = 'none';
            }
          }
          if (mPdf) {
            if (b.pdf) { mPdf.href = b.pdf; mPdf.style.display = 'inline-flex'; }
            else { mPdf.style.display = 'none'; }
          }
          modal.classList.add('is-open');
          modal.setAttribute('aria-hidden', 'false');
        } catch (e) {}
      });
    });
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
  }

  /* 5b. Gatilho unificado do dFlip 3D Lightbox com fallback seguro para PDF */
  document.addEventListener('click', function (e) {
    var link = e.target && e.target.closest ? e.target.closest('[data-dflip-open]') : null;
    if (!link) return;
    var targetId = link.getAttribute('data-dflip-open');
    if (!targetId) return;
    var dfTrigger = document.getElementById(targetId);
    if (dfTrigger && window.DFLIP) {
      e.preventDefault();
      if (modal && modal.classList.contains('is-open')) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
      }
      dfTrigger.click();
    }
  });

  /* 6. Player de Áudio Nativo do Artigo */
  document.querySelectorAll('[data-vc-audio]').forEach(function (box) {
    var a = box.querySelector('[data-vc-audio-el]');
    var playBtn = box.querySelector('[data-vc-audio-toggle]');
    var seek = box.querySelector('[data-vc-audio-seek]');
    var fill = box.querySelector('[data-vc-audio-fill]');
    var cur = box.querySelector('[data-vc-audio-cur]');
    var dur = box.querySelector('[data-vc-audio-dur]');
    var speedBtn = box.querySelector('[data-vc-audio-speed]');
    var skips = box.querySelectorAll('[data-vc-audio-skip]');
    var rates = [1, 1.25, 1.5, 1.75, 2];
    var ri = 0;
    if (!a) return;

    function fmt(sec) {
      if (!isFinite(sec) || sec < 0) return '0:00';
      var m = Math.floor(sec / 60);
      var s = Math.floor(sec % 60);
      return m + ':' + (s < 10 ? '0' : '') + s;
    }
    function sync(playing) {
      box.classList.toggle('is-playing', playing);
      if (playBtn) playBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
    }
    if (a.readyState >= 1 && isFinite(a.duration) && dur) dur.textContent = fmt(a.duration);
    if (playBtn) {
      playBtn.addEventListener('click', function () {
        if (a.paused) {
          var p = a.play();
          if (p && p.catch) p.catch(function () {});
        } else {
          a.pause();
        }
      });
    }
    a.addEventListener('play', function () { sync(true); });
    a.addEventListener('pause', function () { sync(false); });
    a.addEventListener('ended', function () { sync(false); });
    a.addEventListener('loadedmetadata', function () {
      if (dur && isFinite(a.duration)) dur.textContent = fmt(a.duration);
    });
    a.addEventListener('timeupdate', function () {
      if (cur) cur.textContent = fmt(a.currentTime);
      if (isFinite(a.duration) && a.duration > 0) {
        var pct = (a.currentTime / a.duration) * 100;
        if (fill) fill.style.width = pct.toFixed(2) + '%';
        if (seek) seek.value = Math.round(pct * 10);
        if (dur) dur.textContent = fmt(a.duration);
      }
    });
    if (seek) {
      seek.addEventListener('input', function () {
        if (isFinite(a.duration) && a.duration > 0) {
          var t = (parseFloat(seek.value) / 1000) * a.duration;
          a.currentTime = t;
          if (fill) fill.style.width = (parseFloat(seek.value) / 10).toFixed(2) + '%';
          if (cur) cur.textContent = fmt(t);
        }
      });
    }
    skips.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var delta = parseFloat(btn.getAttribute('data-vc-audio-skip')) || 0;
        if (isFinite(a.duration)) {
          a.currentTime = Math.max(0, Math.min(a.duration, (a.currentTime || 0) + delta));
        }
      });
    });
    if (speedBtn) {
      speedBtn.addEventListener('click', function () {
        ri = (ri + 1) % rates.length;
        a.playbackRate = rates[ri];
        speedBtn.textContent = rates[ri].toFixed(rates[ri] % 1 === 0 ? 1 : 2) + 'x';
      });
    }
  });
})();
