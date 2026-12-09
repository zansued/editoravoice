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

  /* 2. Vídeo do Hero: respeita saveData / reduced-motion e pausa fora da tela */
  var heroVideo = document.getElementById('vcHeroVideo');
  if (heroVideo) {
    var saveData = navigator.connection && navigator.connection.saveData;
    if (reduced || saveData) {
      heroVideo.pause();
      heroVideo.removeAttribute('autoplay');
      heroVideo.style.display = 'none';
    } else if ('IntersectionObserver' in window) {
      var vio = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var pr = heroVideo.play();
            if (pr && pr.catch) pr.catch(function () {});
          } else {
            heroVideo.pause();
          }
        });
      }, { threshold: 0.08 });
      vio.observe(heroVideo);
    }
  }

  /* 3. Partículas douradas sutis no Hero */
  var dustWrap = document.getElementById('vcHeroDust');
  if (dustWrap && !reduced) {
    for (var i = 0; i < 16; i++) {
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
  var heroMedia = document.getElementById('vcHeroMedia');
  var heroWatermark = document.getElementById('vcHeroWatermark');
  var heroPortal = document.getElementById('vcHeroPortal');
  var curtainL = document.getElementById('vcCurtainL');
  var curtainR = document.getElementById('vcCurtainR');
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

  var ticking = false;
  function updateScroll() {
    ticking = false;
    var y = window.scrollY || window.pageYOffset || 0;
    var maxY = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    if (prog) prog.style.transform = 'scaleX(' + Math.min(1, y / maxY).toFixed(4) + ')';
    if (header) header.classList.toggle('is-scrolled', y > 32);

    if (reduced) return;

    var vh = window.innerHeight || 800;
    if (heroMedia && window.innerWidth > 920) {
      var hp = Math.max(0, Math.min(1, y / (vh * 0.78)));
      heroMedia.style.transform = 'translate3d(0,' + (hp * 46).toFixed(1) + 'px,0) scale(' + (1 + hp * 0.07).toFixed(4) + ')';
      if (heroWatermark) {
        heroWatermark.style.transform = 'translate3d(-50%,calc(-50% + ' + (hp * -72).toFixed(1) + 'px),0)';
      }
      if (heroPortal && finePtr) {
        heroPortal.style.transform = 'translate3d(0,' + (hp * -38).toFixed(1) + 'px,0)';
      }
      if (curtainL && curtainR) {
        var cp = Math.max(0, Math.min(1, (y - vh * 0.14) / (vh * 0.44)));
        if (cp > 0 && cp < 1) {
          var s = Math.sin(cp * Math.PI);
          var slide = (100 - s * 16).toFixed(2);
          curtainL.style.opacity = (s * 0.82).toFixed(3);
          curtainR.style.opacity = (s * 0.82).toFixed(3);
          curtainL.style.transform = 'translate3d(-' + slide + '%,0,0)';
          curtainR.style.transform = 'translate3d(' + slide + '%,0,0)';
        } else {
          curtainL.style.opacity = '0';
          curtainR.style.opacity = '0';
        }
      }
    }

    if (storyTrack && window.innerWidth > 960) {
      var rect = storyTrack.getBoundingClientRect();
      var total = Math.max(1, storyTrack.offsetHeight - vh);
      var sp = Math.max(0, Math.min(1, -rect.top / total));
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
