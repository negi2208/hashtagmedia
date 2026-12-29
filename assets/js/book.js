/* =====================================================================
   Hashtag Media — book.js (inner pages)
   The homepage book intro on every other page. It plays when a page is
   opened fresh or refreshed (header.php decides), never when you click
   to it from another page of the site.
   The page waits at the top while you scroll (wheel / swipe / arrow keys):
   the book opens, you read both pages, then it zooms in and the page
   shows through. Scroll back up while it is open and it closes again.
   Once you are in, the book is gone until the next refresh.
   ===================================================================== */
(function () {
  'use strict';
  var gsap = window.gsap, HM = window.HM || {};
  var html = document.documentElement;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var bi = $('#book-intro');
  if (!gsap || !bi || !document.body.classList.contains('is-inner')) return;
  if (html.classList.contains('skip-book') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { bi.remove(); return; }

  HM.bookWait = true;                        // site.js: don't finish the page while the book is open
  if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
  if (window.ScrollTrigger && ScrollTrigger.clearScrollMemory) ScrollTrigger.clearScrollMemory('manual');
  var toTop = function () { window.scrollTo(0, 0); if (HM.lenis) HM.lenis.scrollTo(0, { immediate: true, force: true }); };
  toTop();
  HM.lock && HM.lock(true);
  window.addEventListener('load', function () { if (!done) toTop(); });

  var book = $('#book', bi), cover = $('#bk-cover', bi), rings = $('.bk-rings', bi), ui = $('.bi-ui', bi);
  var steps = $$('.bi-steps span', bi), countEl = $('[data-book-count]', bi);
  var bkIns = $$('[data-bk-in]', book), draws = $$('[data-draw]', book);
  var leftIns = $$('.bk-back [data-bk-in]', book), rightIns = $$('.bk-right [data-bk-in]', book);
  var leftDraw = $$('.bk-back [data-draw]', book), rightDraw = $$('.bk-right [data-draw]', book);

  /* ---------- 1. while loading: logo builds on the cover, counter runs ---------- */
  gsap.from($$('.bk-front .cb', bi), { x: -30, y: -18, opacity: 0, duration: .6, ease: 'power3.out', stagger: { each: .07, from: 'end' }, delay: .15 });
  gsap.fromTo($('.bk-word', bi), { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: .9, ease: 'power3.inOut', delay: .8 });
  gsap.from(book, { y: 40, opacity: 0, duration: 1, ease: 'power3.out' });
  gsap.set(bkIns, { opacity: 0, y: 14 });
  draws.forEach(function (p) { var l = p.getTotalLength ? p.getTotalLength() : 300; gsap.set(p, { strokeDasharray: l, strokeDashoffset: l }); });

  var ready = false, done = false, opened = false;
  var shown = { v: 0 }, target = 0;
  gsap.to(shown, { v: 100, duration: 1.6, ease: 'none', onUpdate: function () { if (countEl) countEl.textContent = Math.round(Math.min(shown.v, target)); } });
  var minTime = new Promise(function (r) { setTimeout(r, 1500); });
  (HM.whenLoaded || function (cb) { window.addEventListener('load', cb); })(function () {
    target = 100;
    minTime.then(function () {
      if (done) return;
      if (countEl) countEl.textContent = '100';
      toTop();
      html.classList.add('intro-ready');     // "Scroll to open the book" + Skip intro show up
      ready = true;
    });
  }, function (p) { target = Math.max(target, p * 100); });

  /* ---------- 2. the book: open → read → zoom inside → the page ---------- */
  var holeMax = function () { return Math.hypot(window.innerWidth, window.innerHeight) * .62; };
  var stepAt = [.07, .3, .44, .66], tl = null, pos = 0, goal = 0;

  var build = function (narrow) {
    gsap.set(book, { x: 0, xPercent: -25, rotate: -2.5, scale: 1, transformOrigin: '75% 50%' });
    tl = gsap.timeline({ paused: true, defaults: { ease: 'none' } });
    tl.to(book, { rotate: -1, scale: 1.03, duration: .07, ease: 'power1.inOut' }, 0)
      .to(cover, { rotateY: -180, duration: .26, ease: 'power2.inOut' }, .07)
      .to(rings, { opacity: 1, duration: .05 }, .18);
    if (narrow) {
      // phones: open, read the left page, slide to the right page, then enter
      tl.to(book, { xPercent: 25, rotate: 0, duration: .26, ease: 'power2.inOut' }, .07)
        .to(leftIns, { opacity: 1, y: 0, duration: .07, stagger: .014, ease: 'power2.out' }, .28)
        .to(leftDraw, { strokeDashoffset: 0, duration: .06, ease: 'power1.inOut' }, .33)
        .to(book, { xPercent: -25, duration: .16, ease: 'power2.inOut' }, .44)
        .to(rightIns, { opacity: 1, y: 0, duration: .07, stagger: .014, ease: 'power2.out' }, .52)
        .to(rightDraw, { strokeDashoffset: 0, duration: .06, stagger: .03, ease: 'power1.inOut' }, .56);
      stepAt = [.07, .3, .46, .72];
    } else {
      tl.to(book, { xPercent: 0, duration: .26, ease: 'power2.inOut' }, .07)
        .to(leftIns, { opacity: 1, y: 0, duration: .09, stagger: .018, ease: 'power2.out' }, .32)
        .to(leftDraw, { strokeDashoffset: 0, duration: .08, ease: 'power1.inOut' }, .38)
        .to(rightIns, { opacity: 1, y: 0, duration: .09, stagger: .018, ease: 'power2.out' }, .46)
        .to(rightDraw, { strokeDashoffset: 0, duration: .08, stagger: .04, ease: 'power1.inOut' }, .5);
      stepAt = [.07, .3, .44, .66];
    }
    tl.to({}, { duration: .06 }, .64)
      .to(ui, { opacity: 0, duration: .05 }, .7)
      .to(book, { scale: narrow ? 3 : 3.4, xPercent: -25, rotate: 0, duration: .3, ease: 'power2.in' }, .7)
      .to(bi, { '--hole': function () { return holeMax() + 'px'; }, duration: .2, ease: 'power2.in' }, .8);
    tl.progress(pos);
  };
  var mm = gsap.matchMedia();
  mm.add('(max-width: 760px)', function () { if (!done) build(true); });
  mm.add('(min-width: 761px)', function () { if (!done) build(false); });

  /* ---------- 3. your scrolling drives the book (the page itself stays still) ---------- */
  // how far you scroll to get through the book — the same as on the homepage
  var dist = function () { return window.innerHeight * (window.innerWidth <= 760 ? 3.6 : 3.2); };
  var push = function (px) { if (!ready || done) return; goal = Math.min(1, Math.max(0, goal + px / dist())); };

  var onWheel = function (e) {
    if (done) return;
    e.preventDefault();
    push(e.deltaY * (e.deltaMode === 1 ? 16 : e.deltaMode === 2 ? window.innerHeight : 1));
  };
  window.addEventListener('wheel', onWheel, { passive: false });

  var ty = null, tLast = 0, tVel = 0;
  bi.addEventListener('touchstart', function (e) { ty = e.touches[0].clientY; tLast = performance.now(); tVel = 0; }, { passive: true });
  bi.addEventListener('touchmove', function (e) {
    if (ty === null || done) return;
    e.preventDefault();
    var y = e.touches[0].clientY, now = performance.now(), d = ty - y;
    push(d * 1.6);
    tVel = d / Math.max(8, now - tLast); ty = y; tLast = now;
  }, { passive: false });
  bi.addEventListener('touchend', function () { if (ty !== null && Math.abs(tVel) > .25) push(tVel * 240); ty = null; }, { passive: true });

  var onKey = function (e) {
    if (done || !ready || e.altKey || e.ctrlKey || e.metaKey) return;
    var h = window.innerHeight;
    var d = { ArrowDown: 100, ArrowUp: -100, PageDown: h * .8, PageUp: -h * .8, ' ': e.shiftKey ? -h * .8 : h * .8, End: 1e5, Home: -1e5 }[e.key];
    if (d === undefined) return;
    e.preventDefault(); push(d);
  };
  window.addEventListener('keydown', onKey);

  /* ---------- 4. smooth follow + the page shows through ---------- */
  var tick = function (time, dt) {
    if (!tl || done) return;
    pos += (goal - pos) * (1 - Math.pow(1 - .085, (dt || 16.7) / 16.7));
    if (Math.abs(goal - pos) < .0005) pos = goal;
    tl.progress(pos);
    var idx = 0;
    while (idx < stepAt.length && pos >= stepAt[idx]) idx++;
    steps.forEach(function (s, i) { s.classList.toggle('on', i === idx); });
    if (pos > .8 && !opened) reveal();       // the zoom reaches the page: let its own entry animations start
    if (pos >= 1 && goal >= 1) finish(false);
  };
  gsap.ticker.add(tick);

  function reveal() {
    opened = true;
    html.classList.add('intro-done');
    if (!html.classList.contains('site-ready') && HM.siteReady) HM.siteReady();
  }
  function finish(fade) {
    if (done) return;
    done = true;
    if (!opened) reveal();
    var end = function () {
      gsap.ticker.remove(tick);
      window.removeEventListener('wheel', onWheel, { passive: false });
      window.removeEventListener('keydown', onKey);
      mm.kill(false);
      if (bi.parentNode) bi.parentNode.removeChild(bi);
      html.classList.add('intro-ready');
      HM.bookWait = false; HM.anchorFix = null;
      HM.lock && HM.lock(false);
      if (window.ScrollTrigger) ScrollTrigger.refresh();   // the scrollbar is back: re-measure the page
    };
    if (fade) gsap.to(bi, { autoAlpha: 0, duration: .35, ease: 'power1.out', onComplete: end }); else end();
  }

  // Skip intro, or an in-page link clicked while the book is open: go straight in
  var skip = $('[data-skip-intro]', bi);
  if (skip) skip.addEventListener('click', function (e) { e.preventDefault(); finish(true); });
  HM.anchorFix = function (el) { finish(false); return el; };
})();