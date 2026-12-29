/* =====================================================================
   Hashtag Media — site.js (every page)
   Smooth scroll (Lenis) + GSAP: preloader, header, reveals, split headings,
   parallax, horizontal text, magnetic buttons.
   ===================================================================== */
(function () {
  'use strict';
  var html = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var HM = window.HM = window.HM || {};

  /* No GSAP (blocked / failed to load): show everything and stop here */
  if (typeof window.gsap === 'undefined') {
    html.classList.remove('is-loading'); html.classList.add('intro-done', 'intro-ready', 'no-gsap');
    var i0 = $('#intro'); if (i0) i0.remove();
    var b0 = $('#book-intro'); if (b0) b0.remove();
    return;
  }
  var gsap = window.gsap;
  var plugins = [window.ScrollTrigger, window.Draggable, window.InertiaPlugin, window.SplitText].filter(Boolean);
  gsap.registerPlugin.apply(gsap, plugins);
  var ST = window.ScrollTrigger;

  /* ---------------- Smooth scroll ---------------- */
  var lenis = null;
  if (!reduce && typeof window.Lenis === 'function') {
    lenis = new window.Lenis({ lerp: 0.1, wheelMultiplier: 1, smoothWheel: true });
    lenis.on('scroll', ST.update);
    gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
    gsap.ticker.lagSmoothing(0);
  }
  HM.lenis = lenis;
  HM.scrollTo = function (target, opts) {
    opts = opts || {};
    if (lenis) lenis.scrollTo(target, { offset: opts.offset || 0, duration: opts.duration || 1.4, immediate: !!opts.immediate });
    else {
      var y = typeof target === 'number' ? target : (typeof target === 'string' ? $(target) : target).getBoundingClientRect().top + window.scrollY + (opts.offset || 0);
      window.scrollTo({ top: y, behavior: opts.immediate ? 'auto' : 'smooth' });
    }
  };
  HM.lock = function (on) { if (lenis) { on ? lenis.stop() : lenis.start(); } document.body.style.overflow = on ? 'hidden' : ''; };

  /* in-page anchor links */
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href*="#"]');
    if (!a || a.hasAttribute('data-skip-intro')) return;
    var url = new URL(a.href, location.href);
    if (url.pathname !== location.pathname || !url.hash || url.hash === '#') return;
    var t = url.hash === '#top' ? 0 : document.getElementById(url.hash.slice(1));
    if (t === null) return;
    e.preventDefault();
    if (t !== 0 && HM.anchorFix) { var fixed = HM.anchorFix(t); if (typeof fixed === 'number') { HM.scrollTo(fixed); return; } }
    HM.scrollTo(t === 0 ? 0 : t, { offset: t === 0 ? 0 : -110 });
  });

  /* mobile menu ↔ smooth scroll */
  var mm = $('#mobile-menu');
  if (mm && lenis) new MutationObserver(function () { mm.hidden ? lenis.start() : lenis.stop(); }).observe(mm, { attributes: true, attributeFilter: ['hidden'] });

  /* ---------------- Header: hide on scroll down, show on scroll up ---------------- */
  var header = $('.site-header'), lastY = 0;
  ST.create({
    start: 0, end: 'max',
    onUpdate: function (self) {
      var y = self.scroll();
      if (header) header.classList.toggle('is-hidden', y > 260 && self.direction === 1 && y > lastY && !(mm && !mm.hidden));
      lastY = y;
    }
  });

  /* ---------------- Inner-page preloader ---------------- */
  var intro = $('#intro');
  function whenLoaded(cb, onProgress) {
    var imgs = $$('img').filter(function (im) { return im.loading !== 'lazy'; });
    var total = imgs.length + 1, done = 0, finished = false;
    function tick() { done++; onProgress && onProgress(Math.min(done / total, 1)); if (done >= total && !finished) { finished = true; cb(); } }
    imgs.forEach(function (im) { if (im.complete) tick(); else { im.addEventListener('load', tick, { once: true }); im.addEventListener('error', tick, { once: true }); } });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(tick); else tick();
    setTimeout(function () { if (!finished) { finished = true; cb(); } }, 5000);
  }
  HM.whenLoaded = whenLoaded;

  HM.ready = function (cb) { if (html.classList.contains('site-ready')) cb(); else document.addEventListener('hm:ready', cb, { once: true }); };
  function siteReady() { html.classList.remove('is-loading'); html.classList.add('site-ready'); document.dispatchEvent(new Event('hm:ready')); ST.refresh(); }
  HM.siteReady = siteReady;
  setTimeout(function () {
    if (html.classList.contains('site-ready') || HM.bookWait) return;   // the inner-page book is still open: book.js finishes it
    var bk = document.body.classList.contains('is-inner') && $('#book-intro'); if (bk) bk.remove();   // book.js missing: don't leave the book on top
    html.classList.add('intro-ready'); if (HM.lock) HM.lock(false); siteReady();
  }, 9000);

  /* Inner pages: fresh open / refresh → the book intro (book.js) instead of the small preloader.
     Coming from another page of the site → no preloader at all, the page opens straight away. */
  var bookIn = document.body.classList.contains('is-inner') && $('#book-intro');
  if (bookIn) {
    var skipBook = html.classList.contains('skip-book');
    if (skipBook || reduce) { bookIn.remove(); bookIn = null; }
    if ((bookIn || skipBook) && intro) { intro.remove(); intro = null; }
  }

  if (intro) {
    HM.lock(true);
    var cnt = $('[data-intro-count]', intro), bar = $('[data-intro-bar]', intro), shown = { v: 0 }, target = 0;
    var tl = gsap.timeline();
    tl.from($$('.cb', intro), { x: -34, y: -20, opacity: 0, duration: .55, ease: 'power3.out', stagger: { each: .06, from: 'end' } })
      .fromTo($('.intro-word', intro), { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: .7, ease: 'power3.inOut' }, '-=.2');
    var counter = gsap.to(shown, { v: 100, duration: 1.4, ease: 'none', paused: true, onUpdate: function () {
      var v = Math.min(shown.v, target);
      if (cnt) cnt.textContent = String(Math.round(v)).padStart(2, '0');
      if (bar) bar.style.width = v + '%';
    } });
    counter.play();
    var minTime = new Promise(function (r) { setTimeout(r, 1300); });
    whenLoaded(function () {
      target = 100;
      minTime.then(function () {
        gsap.to(shown, { v: 100, duration: .3, onUpdate: function () { if (cnt) cnt.textContent = Math.round(shown.v); if (bar) bar.style.width = shown.v + '%'; } });
        gsap.timeline({ delay: .35 })
          .to($('.intro-logo', intro), { y: -30, opacity: 0, duration: .45, ease: 'power2.in' })
          .to(intro, { yPercent: -100, duration: .9, ease: 'power4.inOut', onComplete: function () { intro.remove(); } }, '-=.1')
          .add(function () { HM.lock(false); siteReady(); }, '-=.55');
      });
    }, function (p) { target = Math.max(target, p * 100); });
  } else if (!html.classList.contains('page-book')) {
    // pages without a preloader (home handles its own in home.js)
    if (!$('#book-intro')) siteReady();
  }

  /* ---------------- Reveal helpers ---------------- */
  HM.ready(function () {
    if (reduce) return;

    /* fade-up */
    ST.batch('[data-up]', {
      start: 'top 88%', once: true,
      onEnter: function (els) { gsap.to(els, { opacity: 1, y: 0, duration: .9, ease: 'power3.out', stagger: .08, overwrite: true }); }
    });

    /* headings split into lines */
    if (window.SplitText) {
      $$('[data-split-lines]').forEach(function (el) {
        window.SplitText.create(el, {
          type: 'lines', mask: 'lines', autoSplit: true, linesClass: 'sl',
          onSplit: function (self) {
            return gsap.from(self.lines, { yPercent: 110, duration: 1.05, ease: 'power4.out', stagger: .09, scrollTrigger: { trigger: el, start: 'top 86%', once: true } });
          }
        });
      });
    }

    /* horizontal outlined words (move as you scroll) */
    $$('[data-hscroll]').forEach(function (el) {
      var amt = parseFloat(el.getAttribute('data-hscroll')) || -15;
      gsap.fromTo(el, { xPercent: amt > 0 ? -amt : 0 }, { xPercent: amt > 0 ? 0 : amt, ease: 'none', scrollTrigger: { trigger: el.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    /* parallax */
    $$('[data-parallax]').forEach(function (el) {
      var amt = parseFloat(el.getAttribute('data-parallax')) || 6;
      var img = $('img', el) || el;
      gsap.fromTo(img, { yPercent: -amt }, { yPercent: amt, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
  });
  if (!reduce && document.querySelector('[data-up]')) gsap.set('[data-up]', { opacity: 0, y: 34 });

  /* ---------------- Magnetic buttons ---------------- */
  if (fine && !reduce) {
    $$('.magnetic').forEach(function (el) {
      var xTo = gsap.quickTo(el, 'x', { duration: .5, ease: 'power3' }), yTo = gsap.quickTo(el, 'y', { duration: .5, ease: 'power3' });
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        xTo((e.clientX - r.left - r.width / 2) * .28); yTo((e.clientY - r.top - r.height / 2) * .35);
      });
      el.addEventListener('pointerleave', function () { xTo(0); yTo(0); });
    });
  }

  /* ---------------- Back to top ---------------- */
  $$('[data-to-top]').forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); HM.scrollTo(0, { duration: 2 }); }); });

  window.addEventListener('load', function () { ST.refresh(); });
})();

/* ---------------------------------------------------------------------
   horizontalLoop — GSAP helper for seamless, draggable loops
   (based on the helper in the GSAP docs)
   --------------------------------------------------------------------- */
function horizontalLoop(items, config) {
  var gsap = window.gsap, timeline;
  items = gsap.utils.toArray(items);
  config = config || {};
  gsap.context(function () {
    var onChange = config.onChange, lastIndex = 0,
      tl = gsap.timeline({ repeat: config.repeat, onUpdate: onChange && function () { var i = tl.closestIndex(); if (lastIndex !== i) { lastIndex = i; onChange(items[i], i); } }, paused: config.paused, defaults: { ease: 'none' }, onReverseComplete: function () { tl.totalTime(tl.rawTime() + tl.duration() * 100); } }),
      length = items.length, startX = items[0].offsetLeft, times = [], widths = [], spaceBefore = [], xPercents = [],
      curIndex = 0, indexIsDirty = false, center = config.center, pixelsPerSecond = (config.speed || 1) * 100,
      snap = config.snap === false ? function (v) { return v; } : gsap.utils.snap(config.snap || 1),
      timeOffset = 0, container = items[0].parentNode, totalWidth, timeWrap, proxy,
      getTotalWidth = function () { return items[length - 1].offsetLeft + xPercents[length - 1] / 100 * widths[length - 1] - startX + spaceBefore[0] + items[length - 1].offsetWidth * gsap.getProperty(items[length - 1], 'scaleX') + (parseFloat(config.paddingRight) || 0); },
      populateWidths = function () {
        var b1 = container.getBoundingClientRect(), b2;
        items.forEach(function (el, i) {
          widths[i] = parseFloat(gsap.getProperty(el, 'width', 'px'));
          xPercents[i] = snap(parseFloat(gsap.getProperty(el, 'x', 'px')) / widths[i] * 100 + gsap.getProperty(el, 'xPercent'));
          b2 = el.getBoundingClientRect();
          spaceBefore[i] = b2.left - (i ? b1.right : b1.left);
          b1 = b2;
        });
        gsap.set(items, { xPercent: function (i) { return xPercents[i]; } });
        totalWidth = getTotalWidth();
      },
      populateOffsets = function () {
        timeOffset = center ? tl.duration() * (container.offsetWidth / 2) / totalWidth : 0;
        if (center) times.forEach(function (t, i) { times[i] = timeWrap(tl.labels['label' + i] + tl.duration() * widths[i] / 2 / totalWidth - timeOffset); });
      },
      getClosest = function (values, value, wrap) {
        var i = values.length, closest = 1e10, index = 0, d;
        while (i--) { d = Math.abs(values[i] - value); if (d > wrap / 2) d = wrap - d; if (d < closest) { closest = d; index = i; } }
        return index;
      },
      populateTimeline = function () {
        var i, item, curX, distanceToStart, distanceToLoop;
        tl.clear();
        for (i = 0; i < length; i++) {
          item = items[i];
          curX = xPercents[i] / 100 * widths[i];
          distanceToStart = item.offsetLeft + curX - startX + spaceBefore[0];
          distanceToLoop = distanceToStart + widths[i] * gsap.getProperty(item, 'scaleX');
          tl.to(item, { xPercent: snap((curX - distanceToLoop) / widths[i] * 100), duration: distanceToLoop / pixelsPerSecond }, 0)
            .fromTo(item, { xPercent: snap((curX - distanceToLoop + totalWidth) / widths[i] * 100) }, { xPercent: xPercents[i], duration: (curX - distanceToLoop + totalWidth - curX) / pixelsPerSecond, immediateRender: false }, distanceToLoop / pixelsPerSecond)
            .add('label' + i, distanceToStart / pixelsPerSecond);
          times[i] = distanceToStart / pixelsPerSecond;
        }
        timeWrap = gsap.utils.wrap(0, tl.duration());
      },
      refresh = function (deep) {
        var progress = tl.progress();
        tl.progress(0, true);
        populateWidths();
        if (deep) populateTimeline();
        populateOffsets();
        if (deep && tl.draggable) tl.time(times[curIndex], true); else tl.progress(progress, true);
      },
      onResize = function () { refresh(true); };
    gsap.set(items, { x: 0 });
    populateWidths(); populateTimeline(); populateOffsets();
    window.addEventListener('resize', onResize);
    function toIndex(index, vars) {
      vars = vars || {};
      if (Math.abs(index - curIndex) > length / 2) index += index > curIndex ? -length : length;
      var newIndex = gsap.utils.wrap(0, length, index), time = times[newIndex];
      if (time > tl.time() !== index > curIndex && index !== curIndex) time += tl.duration() * (index > curIndex ? 1 : -1);
      if (time < 0 || time > tl.duration()) vars.modifiers = { time: timeWrap };
      curIndex = newIndex; vars.overwrite = true;
      gsap.killTweensOf(proxy);
      return vars.duration === 0 ? tl.time(timeWrap(time)) : tl.tweenTo(time, vars);
    }
    tl.toIndex = toIndex;
    tl.closestIndex = function (setCurrent) { var index = getClosest(times, tl.time(), tl.duration()); if (setCurrent) { curIndex = index; indexIsDirty = false; } return index; };
    tl.current = function () { return indexIsDirty ? tl.closestIndex(true) : curIndex; };
    tl.next = function (vars) { return toIndex(tl.current() + 1, vars); };
    tl.previous = function (vars) { return toIndex(tl.current() - 1, vars); };
    tl.times = times;
    tl.refresh = refresh;
    tl.progress(1, true).progress(0, true);
    if (config.reversed) { tl.vars.onReverseComplete(); tl.reverse(); }
    if (config.draggable && typeof window.Draggable === 'function') {
      proxy = document.createElement('div');
      var wrap = gsap.utils.wrap(0, 1), ratio, startProgress, draggable, lastSnap, initChangeX, wasPlaying, wasReversed,
        align = function () { tl.progress(wrap(startProgress + (draggable.startX - draggable.x) * ratio)); },
        syncIndex = function () { tl.closestIndex(true); };
      draggable = window.Draggable.create(proxy, {
        trigger: items[0].parentNode, type: 'x', inertia: typeof window.InertiaPlugin !== 'undefined', overshootTolerance: 0, minimumMovement: 6,
        onPressInit: function () {
          var x = this.x;
          gsap.killTweensOf(tl);
          wasPlaying = !tl.paused(); wasReversed = tl.reversed();
          tl.pause();
          startProgress = tl.progress();
          refresh();
          ratio = 1 / totalWidth;
          initChangeX = (startProgress / -ratio) - x;
          gsap.set(proxy, { x: startProgress / -ratio });
        },
        onDrag: align, onThrowUpdate: align,
        snap: config.snap === false ? undefined : function (value) {
          if (Math.abs(startProgress / -ratio - this.x) < 10) return lastSnap + initChangeX;
          var time = -(value * ratio) * tl.duration(), wrappedTime = timeWrap(time),
            snapTime = times[getClosest(times, wrappedTime, tl.duration())], dif = snapTime - wrappedTime;
          if (Math.abs(dif) > tl.duration() / 2) dif += dif < 0 ? tl.duration() : -tl.duration();
          lastSnap = (time + dif) / tl.duration() / -ratio;
          return lastSnap;
        },
        onRelease: function () { syncIndex(); if (draggable.isThrowing) indexIsDirty = true; if (!draggable.isThrowing && wasPlaying) { wasReversed ? tl.reverse() : tl.play(); } },
        onThrowComplete: function () { syncIndex(); if (wasPlaying) { wasReversed ? tl.reverse() : tl.play(); } }
      })[0];
      tl.draggable = draggable;
    }
    tl.closestIndex(true);
    lastIndex = curIndex;
    if (onChange) onChange(items[curIndex], curIndex);
    timeline = tl;
  });
  return timeline;
}

/* Influencers tab — the little buddy's eyes follow the cursor */
(function () {
  var buddy = document.querySelector('.infl-buddy'), pupils = buddy && buddy.querySelector('.bd-pupils');
  if (!pupils || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  var raf = 0;
  window.addEventListener('pointermove', function (e) {
    if (raf) return;
    raf = requestAnimationFrame(function () {
      raf = 0;
      var r = buddy.getBoundingClientRect(), dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height * .55);
      var d = Math.hypot(dx, dy) || 1, k = Math.min(d / 120, 1) * 2.2;
      pupils.setAttribute('transform', 'translate(' + (dx / d * k).toFixed(2) + ' ' + (dy / d * k).toFixed(2) + ')');
    });
  }, { passive: true });
})();