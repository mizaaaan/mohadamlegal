/* ==========================================================================
   Mohammad Adam — motion & interactions
   GSAP + ScrollTrigger + Lenis. Everything degrades gracefully without them
   and respects the visitor's "reduce motion" preference.
   ========================================================================== */
(function () {
  'use strict';

  var root = document.documentElement;
  var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';
  var motion = root.classList.contains('motion') && hasGsap;
  var isDesktop = window.matchMedia('(min-width: 901px)').matches;
  var rtl = document.documentElement.dir === 'rtl';
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var lenis = null;

  if (!motion) root.classList.remove('motion');
  if (hasGsap) gsap.registerPlugin(ScrollTrigger);

  var EASE = 'expo.out';
  var EASE_IO = 'power4.inOut';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ------------------------------------------------------------------
     Smooth scrolling (Lenis)
  ------------------------------------------------------------------ */
  function initLenis() {
    if (!motion || typeof window.Lenis === 'undefined') return;
    lenis = new Lenis({ duration: 1.15, easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); }, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);
  }

  function scrollToTop() {
    if (lenis) lenis.scrollTo(0, { duration: 1.6 });
    else window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  /* ------------------------------------------------------------------
     Text splitting — wraps every word in a mask, keeping <em> and <br>
  ------------------------------------------------------------------ */
  function splitWords(el) {
    if (el.classList.contains('is-split')) return $$('.w__i', el);
    var walk = function (node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (child) {
        if (child.nodeType === 3) {
          // Split on normal whitespace only, so a non-breaking space keeps words together
          var parts = child.textContent.split(/([ \t\n\r]+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (p) {
            if (p === '') return;
            if (/^[ \t\n\r]+$/.test(p)) { frag.appendChild(document.createTextNode(' ')); return; }
            var w = document.createElement('span'); w.className = 'w';
            var i = document.createElement('span'); i.className = 'w__i';
            i.textContent = p; w.appendChild(i); frag.appendChild(w);
          });
          node.replaceChild(frag, child);
        } else if (child.nodeType === 1 && child.tagName !== 'BR') {
          walk(child);
        }
      });
    };
    walk(el);
    el.classList.add('is-split');
    return $$('.w__i', el);
  }

  /* Wrap words (for the scroll-scrubbed highlight effect) */
  function wrapWords(el) {
    var words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words.map(function (w) { return '<span class="word">' + w.replace(/</g, '&lt;') + '</span>'; }).join(' ');
    return $$('.word', el);
  }

  /* ------------------------------------------------------------------
     Preloader + intro
  ------------------------------------------------------------------ */
  function runIntro() {
    var preloader = $('.preloader');
    var first = motion && preloader && !root.classList.contains('returning') && getComputedStyle(preloader).display !== 'none';
    try { sessionStorage.setItem('ma-visited', '1'); } catch (e) {}

    var cameFromTransition = false;
    try { cameFromTransition = sessionStorage.getItem('ma-transition') === '1'; sessionStorage.removeItem('ma-transition'); } catch (e) {}

    if (!motion) {
      root.classList.add('ready');
      if (preloader) preloader.remove();
      return;
    }

    var tl = gsap.timeline({ defaults: { ease: EASE } });

    if (first) {
      if (lenis) lenis.stop();
      var counter = { v: 0 };
      var countEl = $('.js-count', preloader);
      tl.to('.preloader__mark circle', { strokeDashoffset: 0, duration: 1.6, ease: 'power2.inOut' }, 0)
        .to('.preloader__mark path', { strokeDashoffset: 0, duration: 1.4, stagger: 0.2, ease: 'power2.inOut' }, 0.2)
        .fromTo('.preloader__name span', { yPercent: 110, y: 0 }, { yPercent: 0, y: 0, duration: 1.1 }, 0.6)
        .to(counter, { v: 100, duration: 1.8, ease: 'power2.inOut', onUpdate: function () { if (countEl) countEl.textContent = Math.round(counter.v); } }, 0)
        .to(preloader, { yPercent: -100, duration: 1.2, ease: EASE_IO }, 2.1)
        .add(function () { preloader.remove(); if (lenis) lenis.start(); }, 3.3);
      tl.add(heroIn(), 2.55);
    } else {
      if (preloader) preloader.remove();
      if (cameFromTransition) {
        gsap.set('.curtain__panel', { yPercent: 0 });
        tl.to('.curtain__panel', { yPercent: -100, duration: 1, ease: EASE_IO }, 0)
          .set('.curtain__panel', { yPercent: 100 });
        tl.add(heroIn(), 0.35);
      } else {
        tl.add(heroIn(), 0.05);
      }
    }
    root.classList.add('ready');
  }

  function heroIn() {
    var tl = gsap.timeline({ defaults: { ease: EASE } });
    var heroWords = $$('[data-hero-word]');
    var heroSplits = $$('[data-split-hero]');

    if (heroWords.length) tl.to(heroWords, { y: 0, yPercent: 0, duration: 1.6, stagger: 0.12 }, 0);
    heroSplits.forEach(function (el) {
      var words = splitWords(el);
      gsap.set(words, { yPercent: 110 });
      tl.to(words, { yPercent: 0, duration: 1.4, stagger: 0.05 }, 0);
    });
    if ($('[data-hero-portrait]')) {
      tl.to('[data-hero-portrait]', { clipPath: 'inset(0% 0 0 0)', duration: 1.8, ease: 'expo.inOut' }, 0.1);
      tl.from('[data-hero-portrait] img, [data-hero-portrait] .portrait-placeholder', { scale: 1.3, duration: 2.2 }, 0.1);
    }
    if ($('.hero__pitch')) tl.to('.hero__pitch .pitch-line', { strokeDashoffset: 0, duration: 3, stagger: 0.12, ease: 'power2.inOut' }, 0.2);
    tl.to('[data-hero-fade]', { opacity: 1, y: 0, duration: 1.2, stagger: 0.08 }, 0.5);
    $$('.page-hero [data-line], .post__header [data-line]').forEach(function (l) {
      tl.to(l, { scaleX: 1, duration: 1.6, ease: 'expo.inOut' }, 0.4);
    });
    return tl;
  }

  /* ------------------------------------------------------------------
     Scroll animations
  ------------------------------------------------------------------ */
  function initScrollAnimations() {
    if (!motion) return;

    // Headlines: word-by-word mask reveal
    $$('[data-split]:not([data-split-hero])').forEach(function (el) {
      var words = splitWords(el);
      gsap.set(words, { yPercent: 110 });
      gsap.to(words, {
        yPercent: 0, duration: 1.3, ease: EASE, stagger: 0.045,
        scrollTrigger: { trigger: el, start: 'top 88%' }
      });
    });

    // Fade up
    $$('[data-reveal]').forEach(function (el) {
      gsap.to(el, {
        opacity: 1, y: 0, duration: 1.3, ease: EASE,
        scrollTrigger: { trigger: el, start: 'top 90%' }
      });
    });

    // Staggered groups
    $$('[data-stagger]').forEach(function (group) {
      gsap.to(group.children, {
        opacity: 1, y: 0, duration: 1.2, ease: EASE, stagger: 0.1,
        scrollTrigger: { trigger: group, start: 'top 85%' }
      });
    });

    // Images: curtain wipe + settle
    $$('[data-reveal-img]').forEach(function (el) {
      var inner = el.querySelector('img, .portrait-placeholder, svg, .article-card__fallback');
      var tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 88%' } });
      tl.to(el, { clipPath: 'inset(0 0 0% 0)', duration: 1.5, ease: 'expo.inOut' });
      if (inner) tl.from(inner, { scale: 1.25, duration: 2, ease: EASE }, 0);
    });

    // Lines
    $$('[data-line]').forEach(function (el) {
      if (el.closest('.page-hero, .post__header')) return;
      gsap.to(el, { scaleX: 1, duration: 1.6, ease: 'expo.inOut', scrollTrigger: { trigger: el, start: 'top 92%' } });
    });

    // SVG line drawing (signature, success tick)
    $$('[data-draw]').forEach(function (path) {
      var len = path.getTotalLength ? path.getTotalLength() : 600;
      gsap.set(path, { strokeDasharray: len, strokeDashoffset: len });
      gsap.to(path, { strokeDashoffset: 0, duration: 2.4, ease: 'power2.inOut', scrollTrigger: { trigger: path, start: 'top 90%' } });
    });

    // Word-by-word highlight scrubbed by scroll
    $$('[data-words]').forEach(function (el) {
      var words = wrapWords(el);
      gsap.fromTo(words, { opacity: 0.16 }, {
        opacity: 1, ease: 'none', stagger: 0.1,
        scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: 0.6 }
      });
    });

    // Counters
    $$('[data-count]').forEach(function (el) {
      var target = parseInt(el.getAttribute('data-count'), 10) || 0;
      var obj = { v: 0 };
      gsap.to(obj, {
        v: target, duration: 2.4, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 90%' },
        onUpdate: function () { el.textContent = Math.round(obj.v); }
      });
    });

    // Parallax layers
    $$('[data-parallax]').forEach(function (el) {
      var speed = parseFloat(el.getAttribute('data-parallax')) || 0.1;
      gsap.fromTo(el, { yPercent: -speed * 100 }, {
        yPercent: speed * 100, ease: 'none',
        scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true }
      });
    });
    $$('[data-parallax-img]').forEach(function (img) {
      gsap.fromTo(img, { yPercent: -8 }, {
        yPercent: 4, ease: 'none',
        scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true }
      });
    });

    // Timeline rail
    var rail = $('[data-timeline-progress]');
    if (rail) {
      gsap.to(rail, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: '[data-timeline]', start: 'top 70%', end: 'bottom 60%', scrub: true } });
    }

    // Reading progress
    var read = $('[data-read-progress]');
    if (read) {
      gsap.to(read, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '[data-prose]', start: 'top 30%', end: 'bottom 70%', scrub: true } });
    }

    // Giant footer name
    var giant = $('[data-giant]');
    if (giant) {
      gsap.fromTo(giant, { yPercent: 70 }, { yPercent: 0, ease: 'none', scrollTrigger: { trigger: giant.parentElement, start: 'top bottom', end: 'bottom bottom', scrub: true } });
    }

    // Hero exit: content drifts and fades as you scroll away
    var hero = $('[data-hero]');
    if (hero) {
      gsap.to('.hero__content', { yPercent: -18, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
      gsap.to('.hero__pitch', { scale: 1.15, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    }
  }

  /* Horizontal practice-areas scroll (desktop) */
  function initHorizontal() {
    var section = $('[data-hscroll]');
    if (!section) return;
    var track = $('[data-hscroll-track]', section);
    var bar = $('[data-hscroll-progress]', section);

    if (!motion) return;
    var mm = gsap.matchMedia();
    mm.add('(min-width: 901px)', function () {
      var distance = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
      var tween = gsap.to(track, {
        // RTL: cards are laid out from the right, so the track moves the other way
        x: function () { return rtl ? distance() : -distance(); }, ease: 'none',
        scrollTrigger: {
          trigger: section, start: 'top top', end: function () { return '+=' + distance(); },
          pin: true, scrub: 0.8, invalidateOnRefresh: true, anticipatePin: 1,
          onUpdate: function (self) { if (bar) gsap.set(bar, { scaleX: self.progress }); }
        }
      });
      // Cards gently lift as they enter
      $$('.practice-card', track).forEach(function (card) {
        gsap.from(card, {
          y: 60, opacity: 0.3, ease: 'none',
          scrollTrigger: { trigger: card, containerAnimation: tween, start: rtl ? 'right 5%' : 'left 95%', end: rtl ? 'right 40%' : 'left 60%', scrub: true }
        });
      });
    });
  }

  /* Marquee that speeds up with scroll velocity */
  function initMarquee() {
    var track = $('[data-marquee]');
    if (!track || !motion) return;
    var loop = gsap.to(track, { xPercent: -50, ease: 'none', duration: 40, repeat: -1 });
    var timeScale = { v: 1 };
    ScrollTrigger.create({
      trigger: track, start: 'top bottom', end: 'bottom top',
      onUpdate: function (self) {
        var v = Math.min(5, 1 + Math.abs(self.getVelocity()) / 400);
        var dir = self.direction === -1 ? -1 : 1;
        gsap.to(timeScale, { v: v * dir, duration: 0.3, overwrite: true, onUpdate: function () { loop.timeScale(timeScale.v); } });
        gsap.to(timeScale, { v: dir, duration: 1.2, delay: 0.3, overwrite: false, onUpdate: function () { loop.timeScale(timeScale.v); } });
      }
    });
  }

  /* ------------------------------------------------------------------
     Header behaviour
  ------------------------------------------------------------------ */
  function initHeader() {
    var header = $('[data-header]');
    if (!header) return;
    var last = 0;
    var onScroll = function () {
      var y = window.scrollY || window.pageYOffset;
      header.classList.toggle('is-scrolled', y > 40);
      if (!document.body.classList.contains('menu-open')) {
        header.classList.toggle('is-hidden', y > 300 && y > last + 2);
        if (y < last - 2) header.classList.remove('is-hidden');
      }
      last = y;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------
     Full-screen menu
  ------------------------------------------------------------------ */
  function initMenu() {
    var toggle = $('[data-menu-toggle]');
    var menu = $('[data-menu]');
    if (!toggle || !menu) return;
    var open = false;
    var label = $('.menu-toggle__label', toggle);

    var setOpen = function (state) {
      open = state;
      toggle.setAttribute('aria-expanded', String(state));
      menu.setAttribute('aria-hidden', String(!state));
      document.body.classList.toggle('menu-open', state);
      if (label) label.textContent = state ? (toggle.getAttribute('data-label-close') || 'Close') : (toggle.getAttribute('data-label-open') || 'Menu');

      if (state) {
        menu.classList.add('is-open');
        if (lenis) lenis.stop();
        if (hasGsap) {
          gsap.timeline({ defaults: { ease: EASE } })
            .fromTo('.menu__bg', { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: 0.9, ease: 'expo.inOut' })
            .fromTo('.menu__link', { yPercent: 110, y: 0 }, { yPercent: 0, y: 0, duration: 1, stagger: 0.06 }, 0.35)
            .fromTo('.menu__foot', { opacity: 0 }, { opacity: 1, duration: 0.8 }, 0.6);
        } else {
          $$('.menu__link').forEach(function (l) { l.style.transform = 'none'; });
          $('.menu__bg').style.clipPath = 'none';
          $('.menu__foot').style.opacity = 1;
        }
      } else {
        if (lenis) lenis.start();
        if (hasGsap) {
          gsap.timeline({ onComplete: function () { menu.classList.remove('is-open'); } })
            .to('.menu__link', { yPercent: -110, duration: 0.5, stagger: 0.03, ease: 'power3.in' })
            .to('.menu__foot', { opacity: 0, duration: 0.3 }, 0)
            .to('.menu__bg', { clipPath: 'inset(0% 0 0 0)', duration: 0.01 })
            .to('.menu__bg', { clipPath: 'inset(0 0 100% 0)', duration: 0.7, ease: 'expo.inOut' });
        } else {
          menu.classList.remove('is-open');
        }
      }
    };

    toggle.addEventListener('click', function () { setOpen(!open); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && open) setOpen(false); });
  }

  /* ------------------------------------------------------------------
     Page transitions
  ------------------------------------------------------------------ */
  function initTransitions() {
    if (!motion) return;
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a');
      if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      var href = a.getAttribute('href');
      if (!href || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-transition')) return;
      if (/^(mailto:|tel:|#|javascript:)/i.test(href)) return;
      var url = new URL(a.href, location.href);
      if (url.origin !== location.origin) return;
      if (url.pathname.indexOf('/admin') === 0) return;
      if (url.pathname === location.pathname && url.search === location.search && url.hash) return;

      e.preventDefault();
      try { sessionStorage.setItem('ma-transition', '1'); } catch (err) {}
      if (lenis) lenis.stop();
      gsap.timeline({ onComplete: function () { location.href = url.href; } })
        .fromTo('.curtain__panel', { yPercent: 100 }, { yPercent: 0, duration: 0.8, ease: EASE_IO })
        .fromTo('.curtain__mark', { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.5, ease: EASE }, 0.45);
    });

    // Restore when coming back with the browser's back button (bfcache)
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) {
        gsap.set('.curtain__panel', { yPercent: 100 });
        gsap.set('.curtain__mark', { opacity: 0 });
        if (lenis) lenis.start();
      }
    });
  }

  /* ------------------------------------------------------------------
     Cursor & magnetic buttons (desktop only)
  ------------------------------------------------------------------ */
  function initCursor() {
    if (!motion || !finePointer) return;
    var cursor = $('.cursor');
    if (!cursor) return;
    var dot = $('.cursor__dot', cursor);
    var ring = $('.cursor__ring', cursor);
    var label = $('.cursor__label', cursor);
    var dx = gsap.quickTo(dot, 'x', { duration: 0.1, ease: 'power3' });
    var dy = gsap.quickTo(dot, 'y', { duration: 0.1, ease: 'power3' });
    var rx = gsap.quickTo(ring, 'x', { duration: 0.5, ease: 'power3' });
    var ry = gsap.quickTo(ring, 'y', { duration: 0.5, ease: 'power3' });

    window.addEventListener('mousemove', function (e) { cursor.classList.add('is-active'); dx(e.clientX); dy(e.clientY); rx(e.clientX); ry(e.clientY); }, { passive: true });
    document.addEventListener('mouseleave', function () { cursor.classList.add('is-hidden'); });
    document.addEventListener('mouseenter', function () { cursor.classList.remove('is-hidden'); });

    document.addEventListener('mouseover', function (e) {
      var target = e.target.closest('[data-cursor], a, button, input, textarea, select, label');
      if (!target) { cursor.classList.remove('is-hover', 'has-label'); return; }
      var text = target.getAttribute('data-cursor');
      if (text) { label.textContent = text; cursor.classList.add('has-label'); cursor.classList.remove('is-hover'); }
      else { cursor.classList.add('is-hover'); cursor.classList.remove('has-label'); }
    });
  }

  function initMagnetic() {
    if (!motion || !finePointer) return;
    $$('[data-magnetic]').forEach(function (el) {
      var xTo = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
      var yTo = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        xTo((e.clientX - (r.left + r.width / 2)) * 0.25);
        yTo((e.clientY - (r.top + r.height / 2)) * 0.35);
      });
      el.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
    });
  }

  /* ------------------------------------------------------------------
     Accordion (practice areas)
  ------------------------------------------------------------------ */
  function initAccordion() {
    $$('[data-accordion] .acc-item__head').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var panel = document.getElementById(btn.getAttribute('aria-controls'));
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!expanded));
        if (!expanded) {
          panel.hidden = false;
          if (motion) gsap.fromTo(panel, { height: 0, opacity: 0 }, { height: 'auto', opacity: 1, duration: 0.8, ease: EASE, onComplete: refresh });
          else refresh();
        } else if (motion) {
          gsap.to(panel, { height: 0, opacity: 0, duration: 0.5, ease: 'power3.inOut', onComplete: function () { panel.hidden = true; gsap.set(panel, { clearProps: 'height,opacity' }); refresh(); } });
        } else {
          panel.hidden = true;
        }
      });
    });

    // Open the area linked from the home page (e.g. /practice-areas#arbitration)
    if (location.hash) {
      var item = document.getElementById(location.hash.slice(1));
      var head = item && item.querySelector('.acc-item__head');
      if (head && head.getAttribute('aria-expanded') !== 'true') {
        head.click();
        setTimeout(function () {
          if (lenis) lenis.scrollTo(item, { offset: -100 });
          else item.scrollIntoView();
        }, 900);
      }
    }
  }

  function refresh() { if (hasGsap) ScrollTrigger.refresh(); }

  /* ------------------------------------------------------------------
     Gallery filter + lightbox
  ------------------------------------------------------------------ */
  function initGallery() {
    var grid = $('[data-gallery]');
    if (!grid) return;

    var filter = $('[data-gallery-filter]');
    if (filter) {
      filter.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-filter]');
        if (!btn) return;
        $$('.chip', filter).forEach(function (c) { c.classList.toggle('is-active', c === btn); });
        var value = btn.getAttribute('data-filter');
        var items = $$('.masonry__item', grid);
        var apply = function () {
          items.forEach(function (it) { it.classList.toggle('is-filtered', value !== '*' && it.getAttribute('data-album') !== value); });
          refresh();
        };
        if (motion) {
          gsap.to(grid, { opacity: 0, y: 20, duration: 0.3, ease: 'power2.in', onComplete: function () {
            apply();
            items.forEach(function (it) { gsap.set(it, { opacity: 1, y: 0 }); gsap.set($$('[data-reveal-img]', it), { clipPath: 'inset(0 0 0% 0)' }); });
            gsap.to(grid, { opacity: 1, y: 0, duration: 0.7, ease: EASE });
          } });
        } else {
          apply();
        }
      });
    }

    var lb = $('[data-lightbox-root]');
    if (!lb) return;
    var img = $('[data-lb-img]', lb);
    var cap = $('[data-lb-caption]', lb);
    var count = $('[data-lb-count]', lb);
    var current = 0;
    var lastFocus = null;

    var visibleButtons = function () {
      return $$('[data-lightbox]', grid).filter(function (b) { return !b.closest('.is-filtered'); });
    };
    var show = function (index) {
      var list = visibleButtons();
      if (!list.length) return;
      current = (index + list.length) % list.length;
      var btn = list[current];
      img.classList.remove('is-loaded');
      var src = btn.getAttribute('data-lightbox');
      var pre = new Image();
      pre.onload = function () { img.src = src; img.alt = btn.getAttribute('data-caption') || ''; requestAnimationFrame(function () { img.classList.add('is-loaded'); }); };
      pre.src = src;
      cap.textContent = btn.getAttribute('data-caption') || '';
      count.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(list.length).padStart(2, '0');
    };
    var open = function (btn) {
      lastFocus = btn;
      show(visibleButtons().indexOf(btn));
      lb.classList.add('is-open');
      lb.setAttribute('aria-hidden', 'false');
      if (lenis) lenis.stop();
      document.body.style.overflow = 'hidden';
      $('.lightbox__close', lb).focus();
    };
    var close = function () {
      lb.classList.remove('is-open');
      lb.setAttribute('aria-hidden', 'true');
      if (lenis) lenis.start();
      document.body.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    };

    grid.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-lightbox]');
      if (btn) open(btn);
    });
    $$('[data-lb-close]', lb).forEach(function (b) { b.addEventListener('click', close); });
    $('[data-lb-prev]', lb).addEventListener('click', function () { show(current - 1); });
    $('[data-lb-next]', lb).addEventListener('click', function () { show(current + 1); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(current + (rtl ? 1 : -1));
      if (e.key === 'ArrowRight') show(current + (rtl ? -1 : 1));
    });
    var startX = null;
    lb.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (startX === null) return;
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) show(current + ((dx < 0) !== rtl ? 1 : -1));
      startX = null;
    });
  }

  /* ------------------------------------------------------------------
     Small utilities
  ------------------------------------------------------------------ */
  function initUtilities() {
    $$('[data-to-top]').forEach(function (b) { b.addEventListener('click', scrollToTop); });
    $$('[data-copy]').forEach(function (b) {
      b.addEventListener('click', function () {
        var text = b.getAttribute('data-copy');
        var done = function () { var o = b.textContent; b.textContent = '✓'; setTimeout(function () { b.textContent = o; }, 1500); };
        if (navigator.clipboard) navigator.clipboard.writeText(text).then(done);
      });
    });
    // Anchor links inside a page use smooth scroll
    $$('a[href^="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        var id = a.getAttribute('href');
        if (id.length < 2) return;
        var t = document.querySelector(id);
        if (!t) return;
        e.preventDefault();
        if (lenis) lenis.scrollTo(t, { offset: -90 }); else t.scrollIntoView({ behavior: 'smooth' });
      });
    });
  }

  /* ------------------------------------------------------------------
     Boot
  ------------------------------------------------------------------ */
  function boot() {
    initLenis();
    initHeader();
    initMenu();
    initAccordion();
    initGallery();
    initUtilities();

    if (motion) {
      initScrollAnimations();
      initHorizontal();
      initMarquee();
      initTransitions();
      initCursor();
      initMagnetic();
    }
    runIntro();

    if (hasGsap) {
      window.addEventListener('load', refresh);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(refresh);
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
