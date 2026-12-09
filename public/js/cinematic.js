/* =========================================================
   INDIA TAEKWONDO — Sports UI Controller
   Lightweight, zero-dependency, fast athletic interactions
   ========================================================= */
(function () {
  'use strict';

  /* ---------- Sticky header elevation ---------- */
  var header = document.getElementById('main-header');
  if (header) {
    var onScrollHeader = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    window.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();
  }

  /* ---------- Hero Action Slider ---------- */
  var slides = document.querySelectorAll('.tkd-hero-slides .tkd-slide');
  var dots = document.querySelectorAll('[data-slide-to]');
  var prevBtn = document.querySelector('[data-slide-prev]');
  var nextBtn = document.querySelector('[data-slide-next]');
  var heroSub = document.getElementById('heroSub');
  var heroLink = document.getElementById('heroLink');

  if (slides.length > 0) {
    var cur = 0;
    var timer = null;

    var goToSlide = function (index) {
      slides[cur].classList.remove('active');
      if (dots[cur]) dots[cur].classList.remove('active');

      cur = (index + slides.length) % slides.length;

      slides[cur].classList.add('active');
      if (dots[cur]) dots[cur].classList.add('active');

      var activeSlide = slides[cur];
      var desc = (activeSlide.dataset.desc || '').trim();
      if (heroSub && desc) {
        heroSub.textContent = desc.length > 170 ? desc.slice(0, 170) + '…' : desc;
      }
      if (heroLink && activeSlide.dataset.url) {
        heroLink.href = activeSlide.dataset.url;
        var span = heroLink.querySelector('span');
        if (span) {
          span.textContent = activeSlide.dataset.btn || 'Explore More';
        }
      }
    };

    var startAuto = function () {
      clearInterval(timer);
      if (slides.length > 1) {
        timer = setInterval(function () {
          goToSlide(cur + 1);
        }, 6000);
      }
    };

    dots.forEach(function (btn) {
      btn.addEventListener('click', function () {
        goToSlide(parseInt(btn.getAttribute('data-slide-to'), 10) || 0);
        startAuto();
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goToSlide(cur - 1);
        startAuto();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goToSlide(cur + 1);
        startAuto();
      });
    }

    startAuto();
  }

  /* ---------- Taekwondo Discipline Tabs ---------- */
  var tabs = document.querySelectorAll('[data-arena-tab]');
  var panels = document.querySelectorAll('[data-arena-panel]');
  if (tabs.length && panels.length) {
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var target = tab.getAttribute('data-arena-tab');
        tabs.forEach(function (t) {
          var isActive = t === tab;
          t.classList.toggle('active', isActive);
          t.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          p.classList.toggle('active', p.getAttribute('data-arena-panel') === target);
        });
      });
    });
  }
})();
