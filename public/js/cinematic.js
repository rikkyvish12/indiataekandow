/* =========================================================
   INDIA TAEKWONDO — cinematic scroll engine
   GSAP + ScrollTrigger + Lenis
   ========================================================= */
(function () {
  'use strict';
  var body = document.body;
  var isHome = body.classList.contains('cine-home');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasGsap = typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined';

  /* ---------- header state ---------- */
  var header = document.getElementById('main-header');
  function onScrollHeader() { if (header) header.classList.toggle('is-scrolled', window.scrollY > 40); }
  window.addEventListener('scroll', onScrollHeader, { passive: true }); onScrollHeader();

  /* ---------- custom cursor ---------- */
  var cursor = document.querySelector('.cine-cursor');
  if (cursor && window.matchMedia('(hover: hover)').matches) {
    var cx = 0, cy = 0, tx = 0, ty = 0;
    window.addEventListener('pointermove', function (e) { tx = e.clientX; ty = e.clientY; });
    (function cl() { cx += (tx - cx) * 0.2; cy += (ty - cy) * 0.2; cursor.style.transform = 'translate(' + cx + 'px,' + cy + 'px)'; requestAnimationFrame(cl); })();
    document.addEventListener('mouseover', function (e) { cursor.classList.toggle('is-hover', !!e.target.closest('a,button,.tilt')); });
  }

  /* ---------- arena discipline tabs (works with or without GSAP) ---------- */
  var arenaTabs = document.querySelectorAll('[data-arena-tab]');
  var arenaPanels = document.querySelectorAll('[data-arena-panel]');
  if (arenaTabs.length && arenaPanels.length) {
    arenaTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var target = tab.getAttribute('data-arena-tab');
        arenaTabs.forEach(function (t) {
          var isActive = t === tab;
          t.classList.toggle('active', isActive);
          t.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        arenaPanels.forEach(function (p) {
          p.classList.toggle('active', p.getAttribute('data-arena-panel') === target);
        });
      });
    });
  }

  var loader = document.querySelector('.cine-loader');
  if (!hasGsap) { if (loader) loader.remove(); if (window.__heroIntro) window.__heroIntro(); return; }
  gsap.registerPlugin(ScrollTrigger);

  /* ---------- smooth scroll (home only, keeps inner-page plugins safe) ---------- */
  var lenis = null;
  if (isHome && !reduce && typeof Lenis !== 'undefined') {
    lenis = new Lenis({ lerp: 0.09, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
    gsap.ticker.lagSmoothing(0);
  }
  document.querySelectorAll('[data-scrollto]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var t = document.querySelector(a.getAttribute('href'));
      if (!t) return; e.preventDefault();
      lenis ? lenis.scrollTo(t, { duration: 1.6 }) : t.scrollIntoView({ behavior: 'smooth' });
    });
  });

  /* ---------- preloader + hero intro ---------- */
  function heroIntro() {
    if (window.__heroIntro) window.__heroIntro();
    var tl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    tl.from('.hero-title .line span', { yPercent: 115, duration: 1.3, stagger: 0.12 })
      .from('.hero-anim', { y: 40, opacity: 0, duration: 1, stagger: 0.12 }, '-=0.9')
      .from('.hero-meta', { opacity: 0, duration: 1 }, '-=0.6')
      .from('.main-header', { yPercent: -100, duration: 1 }, '-=1.2');
  }
  if (loader) {
    var ltl = gsap.timeline({ onComplete: function () { loader.remove(); if (isHome) heroIntro(); } });
    ltl.to('.ld-mark span', { y: 0, duration: 0.8, stagger: 0.06, ease: 'power4.out' })
       .to('.ld-bar i', { width: '100%', duration: 0.9, ease: 'power2.inOut' }, 0.2)
       .to('.ld-mark span', { yPercent: -110, duration: 0.6, stagger: 0.03, ease: 'power3.in' }, '+=0.15')
       .to(loader, { yPercent: -100, duration: 0.9, ease: 'power4.inOut' }, '-=0.2');
  } else if (isHome) heroIntro();

  if (!isHome) return;

  /* ---------- hero background slider ---------- */
  var slides = document.querySelectorAll('.hero-bg .slide');
  var dots = document.querySelectorAll('.hero-dots button');
  var heroSub = document.getElementById('heroSub');
  var heroLink = document.getElementById('heroLink');
  var cur = 0, timer;
  function go(i) {
    if (!slides.length) return;
    slides[cur].classList.remove('active'); if (dots[cur]) dots[cur].classList.remove('active');
    cur = (i + slides.length) % slides.length;
    slides[cur].classList.add('active'); if (dots[cur]) dots[cur].classList.add('active');
    var s = slides[cur], d = (s.dataset.desc || '').trim();
    if (heroSub && d) gsap.fromTo(heroSub, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.8, onStart: function () { heroSub.textContent = d.length > 140 ? d.slice(0, 140) + '…' : d; } });
    if (heroLink && s.dataset.url) { heroLink.href = s.dataset.url; heroLink.querySelector('span').textContent = s.dataset.btn || 'Discover More'; }
  }
  function auto() { clearInterval(timer); if (slides.length > 1) timer = setInterval(function () { go(cur + 1); }, 6500); }
  dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.i); auto(); }); });
  auto();

  gsap.to('.c-hero .hero-inner', { yPercent: 30, opacity: 0, ease: 'none', scrollTrigger: { trigger: '.c-hero', start: 'top top', end: 'bottom top', scrub: true } });

  /* =========================================================
     GENERIC SCROLL ANIMATIONS
     ========================================================= */
  gsap.utils.toArray('[data-split]').forEach(function (el) {
    gsap.from(el, { yPercent: 35, opacity: 0, skewY: 5, duration: 1.2, ease: 'power4.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
  });
  gsap.utils.toArray('.reveal-up').forEach(function (el) {
    gsap.from(el, { y: 60, opacity: 0, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%' } });
  });
  document.querySelectorAll('[data-words]').forEach(function (p) {
    p.innerHTML = p.textContent.trim().split(/\s+/).map(function (w) { return '<span class="w">' + w + '</span>'; }).join(' ');
    gsap.to(p.querySelectorAll('.w'), { opacity: 1, stagger: 0.05, ease: 'none', scrollTrigger: { trigger: p, start: 'top 80%', end: 'bottom 45%', scrub: true } });
  });
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var o = { v: 0 }, to = +el.dataset.count;
    ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: function () {
      gsap.to(o, { v: to, duration: 2, ease: 'power2.out', onUpdate: function () { el.textContent = Math.round(o.v); } });
    } });
  });
  gsap.utils.toArray('.c-cta .ring').forEach(function (r, i) {
    gsap.fromTo(r, { scale: 0.6, opacity: 0 }, { scale: 1.1, opacity: 1, ease: 'none', scrollTrigger: { trigger: '.c-cta', start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  // Horizontal news
  var track = document.querySelector('.news-track');
  if (track) {
    var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
    gsap.to(track, {
      x: function () { return -dist(); }, ease: 'none',
      scrollTrigger: { trigger: '.c-news', start: 'top top', end: function () { return '+=' + dist(); }, scrub: 1, pin: true, invalidateOnRefresh: true, anticipatePin: 1 }
    });
  }

  // 3D gallery entrance
  ScrollTrigger.batch('.g-item', {
    start: 'top 92%',
    onEnter: function (els) {
      gsap.fromTo(els, { opacity: 0, y: 120, rotationX: 35, z: -200 }, { opacity: 1, y: 0, rotationX: 0, z: 0, duration: 1.2, stagger: 0.1, ease: 'power3.out', overwrite: true });
    }
  });
  gsap.set('.g-item', { opacity: 0 });

  // Tilt
  if (window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.tilt').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        gsap.to(el, { rotationY: (x - 0.5) * 16, rotationX: (0.5 - y) * 14, transformPerspective: 900, duration: 0.4, ease: 'power2.out' });
        el.style.setProperty('--mx', x * 100 + '%'); el.style.setProperty('--my', y * 100 + '%');
      });
      el.addEventListener('pointerleave', function () { gsap.to(el, { rotationY: 0, rotationX: 0, duration: 0.7, ease: 'elastic.out(1,0.5)' }); });
    });
  }

  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
