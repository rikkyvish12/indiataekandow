/* =========================================================
   INDIA TAEKWONDO — Interactive Olympic Sports UI Engine
   Zero-dependency, hardware-accelerated, accessible
   ========================================================= */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js-ready');

  /* ---------- Sticky Header + Scroll Progress + Back-to-Top ---------- */
  var header = document.getElementById('main-header');
  var progressBar = document.getElementById('tkdScrollProgress');
  var backTop = document.getElementById('tkdBackTop');

  var onScroll = function () {
    var scrollY = window.scrollY || window.pageYOffset || 0;
    if (header) {
      header.classList.toggle('is-scrolled', scrollY > 24);
    }
    if (progressBar) {
      var docH = document.documentElement.scrollHeight - window.innerHeight;
      var pct = docH > 0 ? Math.min(100, Math.max(0, (scrollY / docH) * 100)) : 0;
      progressBar.style.width = pct + '%';
    }
    if (backTop) {
      backTop.classList.toggle('is-visible', scrollY > 420);
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backTop) {
    backTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
    });
  }

  /* ---------- Scroll Reveal Choreography ---------- */
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    } else {
      var revObserver = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

      revealEls.forEach(function (el) { revObserver.observe(el); });
    }
  }

  /* ---------- Animated Stat Counters ---------- */
  var counters = document.querySelectorAll('[data-count-to]');
  if (counters.length && !prefersReduced && typeof IntersectionObserver !== 'undefined') {
    var countObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var target = parseInt(el.getAttribute('data-count-to'), 10);
        if (isNaN(target) || target <= 0) { obs.unobserve(el); return; }
        var duration = 1100;
        var startTime = null;
        var step = function (ts) {
          if (!startTime) startTime = ts;
          var progress = Math.min(1, (ts - startTime) / duration);
          var eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = String(Math.round(eased * target));
          if (progress < 1) {
            requestAnimationFrame(step);
          } else {
            el.textContent = String(target);
          }
        };
        requestAnimationFrame(step);
        obs.unobserve(el);
      });
    }, { threshold: 0.35 });

    counters.forEach(function (el) { countObserver.observe(el); });
  }

  /* ---------- Subtle Daylight Spotlight Hover ---------- */
  if (window.matchMedia && window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.tkd-spotlight').forEach(function (card) {
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', ((e.clientX - r.left) / r.width) * 100 + '%');
        card.style.setProperty('--my', ((e.clientY - r.top) / r.height) * 100 + '%');
      });
    });
  }

  /* ---------- Full-Width Hero Background Slideshow (Multi-Transition Engine) ---------- */
  var bgSlides = document.querySelectorAll('#tkdHeroBgSlideshow .tkd-bg-slide');
  var bgDots = document.querySelectorAll('[data-bg-slide-to]');
  var bgPrev = document.querySelector('[data-bg-prev]');
  var bgNext = document.querySelector('[data-bg-next]');
  var bgCounter = document.getElementById('heroSlideCounter');
  var heroSub = document.getElementById('heroSub');
  var heroLink = document.getElementById('heroLink');

  if (bgSlides.length > 1) {
    var fxList = ['fx-diagonal', 'fx-kenburns', 'fx-iris', 'fx-glide', 'fx-curtain'];
    var bgCur = 0;
    var fxIdx = 0;
    var bgTimer = null;
    var leaveTimer = null;

    var clearFxClasses = function (el) {
      el.classList.remove('fx-kenburns', 'fx-diagonal', 'fx-glide', 'fx-iris', 'fx-curtain', 'is-leaving');
    };

    var pad2 = function (n) { return n < 10 ? '0' + n : String(n); };

    var goToBgSlide = function (index) {
      var nextIdx = (index + bgSlides.length) % bgSlides.length;
      if (nextIdx === bgCur) return;

      var prevSlide = bgSlides[bgCur];
      var nextSlide = bgSlides[nextIdx];
      var fx = fxList[fxIdx % fxList.length];
      fxIdx++;

      // Keep outgoing slide visible underneath while incoming slide animates over it
      clearTimeout(leaveTimer);
      bgSlides.forEach(function (s) {
        if (s !== prevSlide && s !== nextSlide) {
          s.classList.remove('is-active');
          clearFxClasses(s);
        }
      });

      clearFxClasses(prevSlide);
      prevSlide.classList.remove('is-active');
      prevSlide.classList.add('is-leaving');

      clearFxClasses(nextSlide);
      void nextSlide.offsetWidth;
      nextSlide.classList.add('is-active');
      if (!prefersReduced) {
        nextSlide.classList.add(fx);
      }

      if (bgDots[bgCur]) bgDots[bgCur].classList.remove('is-active');
      bgCur = nextIdx;
      if (bgDots[bgCur]) {
        void bgDots[bgCur].offsetWidth;
        bgDots[bgCur].classList.add('is-active');
      }
      if (bgCounter) {
        bgCounter.textContent = pad2(bgCur + 1) + ' / ' + pad2(bgSlides.length);
      }

      // Sync optional hero subtitle & secondary link
      var desc = (nextSlide.dataset.desc || '').trim();
      if (heroSub && desc) {
        heroSub.textContent = desc.length > 175 ? desc.slice(0, 175) + '…' : desc;
      }
      if (heroLink && nextSlide.dataset.url) {
        heroLink.href = nextSlide.dataset.url;
        if (/^https?:\/\//i.test(nextSlide.dataset.url)) {
          heroLink.setAttribute('target', '_blank');
          heroLink.setAttribute('rel', 'noopener noreferrer');
        } else {
          heroLink.removeAttribute('target');
          heroLink.removeAttribute('rel');
        }
        var btnSpan = heroLink.querySelector('span');
        if (btnSpan) {
          btnSpan.textContent = nextSlide.dataset.btn || 'Explore More';
        }
      }

      leaveTimer = setTimeout(function () {
        prevSlide.classList.remove('is-leaving');
      }, 1250);
    };

    var startBgAuto = function () {
      clearInterval(bgTimer);
      bgTimer = setInterval(function () { goToBgSlide(bgCur + 1); }, 6000);
    };

    bgDots.forEach(function (btn) {
      btn.addEventListener('click', function () {
        goToBgSlide(parseInt(btn.getAttribute('data-bg-slide-to'), 10) || 0);
        startBgAuto();
      });
    });

    if (bgPrev) {
      bgPrev.addEventListener('click', function () { goToBgSlide(bgCur - 1); startBgAuto(); });
    }
    if (bgNext) {
      bgNext.addEventListener('click', function () { goToBgSlide(bgCur + 1); startBgAuto(); });
    }

    // Touch swipe across hero section
    var heroSection = document.getElementById('top');
    if (heroSection) {
      var swipeStartX = 0;
      heroSection.addEventListener('touchstart', function (e) { swipeStartX = e.changedTouches[0].screenX; }, { passive: true });
      heroSection.addEventListener('touchend', function (e) {
        var delta = e.changedTouches[0].screenX - swipeStartX;
        if (Math.abs(delta) > 45) {
          goToBgSlide(delta < 0 ? bgCur + 1 : bgCur - 1);
          startBgAuto();
        }
      }, { passive: true });
    }

    startBgAuto();
  }

  /* ---------- Legacy Hero Action Slider (Fallback) ---------- */
  var slides = document.querySelectorAll('.tkd-hero-slides .tkd-slide');
  var dots = document.querySelectorAll('[data-slide-to]');
  var prevBtn = document.querySelector('[data-slide-prev]');
  var nextBtn = document.querySelector('[data-slide-next]');

  if (slides.length > 0) {
    var cur = 0;
    var timer = null;

    var goToSlide = function (index) {
      slides[cur].classList.remove('active');
      if (dots[cur]) dots[cur].classList.remove('active');

      cur = (index + slides.length) % slides.length;

      slides[cur].classList.add('active');
      if (dots[cur]) {
        // Restart CSS progress bar cleanly
        void dots[cur].offsetWidth;
        dots[cur].classList.add('active');
      }

      var activeSlide = slides[cur];
      var desc = (activeSlide.dataset.desc || '').trim();
      if (heroSub && desc) {
        heroSub.textContent = desc.length > 175 ? desc.slice(0, 175) + '…' : desc;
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
        timer = setInterval(function () { goToSlide(cur + 1); }, 6000);
      }
    };

    dots.forEach(function (btn) {
      btn.addEventListener('click', function () {
        goToSlide(parseInt(btn.getAttribute('data-slide-to'), 10) || 0);
        startAuto();
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () { goToSlide(cur - 1); startAuto(); });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () { goToSlide(cur + 1); startAuto(); });
    }

    // Touch swipe on hero stage
    var stage = document.querySelector('.tkd-hero-slides');
    if (stage && slides.length > 1) {
      var touchStartX = 0;
      stage.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
      stage.addEventListener('touchend', function (e) {
        var delta = e.changedTouches[0].screenX - touchStartX;
        if (Math.abs(delta) > 45) {
          goToSlide(delta < 0 ? cur + 1 : cur - 1);
          startAuto();
        }
      }, { passive: true });
    }

    startAuto();
  }

  /* ---------- Discipline Tabs ---------- */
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

  /* ---------- Interactive Electronic PSS Match Scoreboard Demo ---------- */
  var pssRoot = document.getElementById('pssDemo');
  if (pssRoot) {
    var activeSide = 'hong';
    var scores = { hong: 0, chung: 0 };
    var scoreEls = {
      hong: document.getElementById('pssScoreHong'),
      chung: document.getElementById('pssScoreChung')
    };
    var burstEl = document.getElementById('pssBurst');
    var sideBtns = pssRoot.querySelectorAll('[data-pss-side]');
    var strikeBtns = pssRoot.querySelectorAll('[data-pss-pts]');
    var resetBtn = document.getElementById('pssReset');
    var burstTimer = null;

    sideBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeSide = btn.getAttribute('data-pss-side') || 'hong';
        sideBtns.forEach(function (b) {
          var isMe = b === btn;
          b.classList.toggle('active', isMe);
          b.setAttribute('aria-pressed', isMe ? 'true' : 'false');
        });
      });
    });

    strikeBtns.forEach(function (row) {
      row.addEventListener('click', function () {
        var pts = parseInt(row.getAttribute('data-pss-pts'), 10) || 0;
        if (!pts) return;
        scores[activeSide] += pts;
        var el = scoreEls[activeSide];
        if (el) {
          el.textContent = String(scores[activeSide]);
          el.classList.remove('pop');
          void el.offsetWidth;
          el.classList.add('pop');
          setTimeout(function () { el.classList.remove('pop'); }, 240);
        }
        if (burstEl) {
          clearTimeout(burstTimer);
          burstEl.textContent = '+' + pts + ' ' + (activeSide === 'hong' ? 'HONG' : 'CHUNG');
          burstEl.classList.remove('flash-hong', 'flash-chung');
          burstEl.classList.add(activeSide === 'hong' ? 'flash-hong' : 'flash-chung');
          burstTimer = setTimeout(function () {
            burstEl.classList.remove('flash-hong', 'flash-chung');
          }, 900);
        }
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        scores.hong = 0;
        scores.chung = 0;
        if (scoreEls.hong) scoreEls.hong.textContent = '0';
        if (scoreEls.chung) scoreEls.chung.textContent = '0';
        if (burstEl) {
          burstEl.textContent = 'Tap strike';
          burstEl.classList.remove('flash-hong', 'flash-chung');
        }
      });
    }
  }

  /* ---------- Interactive Belt Progression Preview ---------- */
  var beltBtns = document.querySelectorAll('.tkd-belt[data-belt-color]');
  var beltSash = document.getElementById('beltSash');
  var beltTitle = document.getElementById('beltTitle');
  var beltDesc = document.getElementById('beltDesc');

  if (beltBtns.length && beltSash && beltTitle && beltDesc) {
    var selectBelt = function (btn) {
      beltBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
      beltSash.style.background = btn.getAttribute('data-belt-color');
      beltTitle.textContent = btn.getAttribute('data-belt-title');
      beltDesc.textContent = btn.getAttribute('data-belt-desc');
    };
    beltBtns.forEach(function (btn) {
      btn.addEventListener('click', function () { selectBelt(btn); });
      btn.addEventListener('mouseenter', function () { selectBelt(btn); });
    });
  }

  /* ---------- 23-Point Transparency Disclosure Filter ---------- */
  var filterInput = document.getElementById('tkdDisclosureFilter');
  var filterTable = document.getElementById('tkdDisclosureTable');
  if (filterInput && filterTable) {
    filterInput.addEventListener('input', function () {
      var q = filterInput.value.trim().toLowerCase();
      filterTable.querySelectorAll('tbody tr').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
      });
    });
  }
})();
