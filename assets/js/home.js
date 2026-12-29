/* =====================================================================
   Hashtag Media — home.js
   Book intro (scroll to open / scroll back to close), hero viewfinder,
   reels carousel, marquee, service loops, dashboards, process, chapters.
   ===================================================================== */
(function () {
  'use strict';
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var html = document.documentElement;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (!gsap || !ST) return;

  /* =================================================================
     1. BOOK INTRO
     ================================================================= */
  var stage = $('#stage'), bookIntro = $('#book-intro'), book = $('#book'), cover = $('#bk-cover');
  var heroPlayed = false, bookST = null;

  // hero elements start hidden; they animate in when we "enter" the book
  var heroIns = $$('[data-hero-in]'), heroLines = $$('.hero-title .ht-in'), heroReels = $$('.reel');
  if (!reduce) {
    gsap.set(heroIns, { opacity: 0, y: 26 });
    gsap.set(heroLines, { yPercent: 108 });
    if (heroReels.length) gsap.set(heroReels, { opacity: 0, y: 80 });   // the work strip can be switched off in index.php
  }
  function playHero() {
    if (heroPlayed || reduce) return;
    heroPlayed = true;
    var htl = gsap.timeline({ defaults: { ease: 'power4.out' } })
      .to(heroIns[0] || {}, { opacity: 1, y: 0, duration: .8 }, 0)
      .to(heroIns[1] || {}, { opacity: 1, y: 0, duration: .8 }, .05)
      .to(heroLines, { yPercent: 0, duration: 1.15, stagger: .12 }, .1)
      .to(heroIns.slice(2), { opacity: 1, y: 0, duration: .9, stagger: .08 }, .45);
    if (heroReels.length) htl.to(heroReels, { opacity: 1, y: 0, duration: 1.1, stagger: .05 }, .5);
  }

  if (bookIntro && !reduce && !html.classList.contains('skip-book')) {
    // a refresh opens the site at the top with the book closed: the browser and ScrollTrigger
    // must not put back the old scroll position (that jump used to finish the book by itself)
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    if (ST.clearScrollMemory) ST.clearScrollMemory('manual');
    window.scrollTo(0, 0);
    HM.lock && HM.lock(true);
    var toTop = function () { window.scrollTo(0, 0); if (HM.lenis) HM.lenis.scrollTo(0, { immediate: true, force: true }); };
    window.addEventListener('load', function () { if (!html.classList.contains('intro-ready')) toTop(); });

    var steps = $$('.bi-steps span'), countEl = $('[data-book-count]'), shown = { v: 0 }, target = 0;
    var bkIns = $$('[data-bk-in]', book), draws = $$('[data-draw]', book), rings = $('.bk-rings', book), ui = $('.bi-ui', bookIntro);

    // logo build on the cover while loading
    gsap.from($$('.bk-front .cb'), { x: -30, y: -18, opacity: 0, duration: .6, ease: 'power3.out', stagger: { each: .07, from: 'end' }, delay: .15 });
    gsap.fromTo($('.bk-word'), { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: .9, ease: 'power3.inOut', delay: .8 });
    gsap.from(book, { y: 40, opacity: 0, duration: 1, ease: 'power3.out' });

    // prepare page content
    gsap.set(bkIns, { opacity: 0, y: 14 });
    draws.forEach(function (p) { var l = p.getTotalLength ? p.getTotalLength() : 300; gsap.set(p, { strokeDasharray: l, strokeDashoffset: l }); });

    var tick = gsap.to(shown, { v: 100, duration: 1.6, ease: 'none', onUpdate: function () { if (countEl) countEl.textContent = Math.round(Math.min(shown.v, target)); } });
    var minTime = new Promise(function (r) { setTimeout(r, 1500); });
    (HM.whenLoaded || function (cb) { window.addEventListener('load', cb); })(function () {
      target = 100;
      minTime.then(function () {
        if (countEl) countEl.textContent = '100';
        if (bookST && bookST.progress > 0) toTop();   // still on the closed book
        html.classList.add('intro-ready');
        HM.lock && HM.lock(false);
        HM.siteReady && HM.siteReady();
      });
    }, function (p) { target = Math.max(target, p * 100); });

    // the scroll-driven book: open → read → zoom inside → homepage
    var holeMax = function () { return Math.hypot(window.innerWidth, window.innerHeight) * .62; };
    var leftIns = $$('.bk-back [data-bk-in]', book), rightIns = $$('.bk-right [data-bk-in]', book);
    var leftDraw = $$('.bk-back [data-draw]', book), rightDraw = $$('.bk-right [data-draw]', book);
    var stepAt = [.07, .3, .5, .72];

    var makeBook = function (narrow) {
      gsap.set(book, { x: 0, xPercent: -25, rotate: -2.5, scale: 1, transformOrigin: '75% 50%' });
      var tl = gsap.timeline({ defaults: { ease: 'none' } });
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
        .to(bookIntro, { '--hole': function () { return holeMax() + 'px'; }, duration: .2, ease: 'power2.in' }, .8);

      bookST = HM.bookST = ST.create({
        trigger: stage, start: 'top top', end: function () { return '+=' + Math.round(window.innerHeight * (narrow ? 3.6 : 3.2)); },
        pin: true, scrub: 1, animation: tl, invalidateOnRefresh: true, anticipatePin: 1,
        // only a real scroll finishes the book — not a jump while the page is still loading
        onLeave: function () { if (html.classList.contains('intro-ready')) finishBook(true); else toTop(); },
        onUpdate: function (self) {
          var p = self.progress, idx = 0;
          while (idx < stepAt.length && p >= stepAt[idx]) idx++;
          steps.forEach(function (st, i) { st.classList.toggle('on', i === idx); });
          if (p > .84) { html.classList.add('intro-done'); playHero(); }
          else html.classList.remove('intro-done');
          bookIntro.style.visibility = p >= .999 ? 'hidden' : 'visible';
        }
      });
    };
    // One-way intro: once you are inside the website the book is removed for good.
    // Scrolling back up shows the hero, not the book — it only comes back on a full refresh.
    var bookDone = false;
    var finishBook = function (fade) {
      if (bookDone) return; bookDone = true;
      var done = function () {
        var st = HM.bookST, dist = st ? st.end - st.start : 0, y = window.scrollY;
        html.classList.add('intro-done', 'intro-ready');
        playHero();
        if (bookIntro.parentNode) bookIntro.parentNode.removeChild(bookIntro);
        if (st) st.kill();           // unpin the hero
        bookMM.kill(false);
        HM.bookST = null; HM.anchorFix = null;
        ST.refresh();
        var ny = Math.max(0, y - dist); // stay on the same content now that the pin space is gone
        if (HM.lenis) HM.lenis.scrollTo(ny, { immediate: true, force: true }); else window.scrollTo(0, ny);
        ST.update();
      };
      if (fade) gsap.to(bookIntro, { autoAlpha: 0, duration: .35, ease: 'power1.out', onComplete: done }); else done();
    };
    var bookMM = gsap.matchMedia();
    bookMM.add('(max-width: 760px)', function () { if (!bookDone) makeBook(true); });
    bookMM.add('(min-width: 761px)', function () { if (!bookDone) makeBook(false); });

    // menu links (#about, #work…) clicked while the book is still showing: finish it first
    HM.anchorFix = function (el) { finishBook(false); return el; };

    var skip = $('[data-skip-intro]');
    if (skip) skip.addEventListener('click', function (e) { e.preventDefault(); finishBook(true); });
  } else {
    // came here from another page (or reduced motion): no book, homepage straight away
    html.classList.add('intro-done', 'intro-ready');
    if (bookIntro) bookIntro.remove();
    if (reduce) { gsap.set(heroIns.concat(heroLines, heroReels), { clearProps: 'all' }); heroPlayed = true; }
    else gsap.delayedCall(.1, playHero);
    HM.siteReady && HM.siteReady();
    // opened with #about / #work from another page: land on that section
    var hashEl = location.hash && document.getElementById(location.hash.slice(1));
    if (hashEl) window.addEventListener('load', function () { setTimeout(function () { ST.refresh(); HM.scrollTo(hashEl, { offset: -110, immediate: true }); }, 80); });
  }

  /* =================================================================
     2. HERO — floating social icons + auto-playing work carousel
     ================================================================= */
  var heroEl = $('#hero'), heroOn = true;
  ST.create({ trigger: heroEl, start: 'top bottom', end: 'bottom top', onToggle: function (self) { heroOn = self.isActive; } });

  /* social icons: a few at a time rise up the sides — solid at the bottom, fading away as they go up */
  var social = $('[data-social]');
  if (social && !reduce) {
    var reelsBox = $('.reels', heroEl);
    var sizeSocial = function () { if (reelsBox) social.style.height = (reelsBox.offsetTop + 30) + 'px'; };
    sizeSocial(); window.addEventListener('resize', sizeSocial); window.addEventListener('load', sizeSocial);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(sizeSocial);
    var rise = $('[data-rise]', social), tpl = $('[data-rise-glyphs]', social);
    var glyphs = tpl ? Array.prototype.slice.call(tpl.content.children) : [];
    var side = 0, last = -1;
    var spawn = function () {
      if (!heroOn || document.hidden || !glyphs.length) return;
      var W = heroEl.clientWidth, H = social.offsetHeight, small = W < 760;
      var k; do { k = Math.floor(Math.random() * glyphs.length); } while (k === last && glyphs.length > 1); last = k;
      var el = glyphs[k].cloneNode(true);
      side = 1 - side;
      var x = side ? W * (small ? .02 + Math.random() * .06 : .03 + Math.random() * .1) : W * (small ? .92 + Math.random() * .06 : .87 + Math.random() * .1);
      var sz = small ? 28 : 36 + Math.random() * 10, y0 = H - sz - 10;
      el.style.width = el.style.height = sz + 'px';
      rise.appendChild(el);
      gsap.timeline({ onComplete: function () { if (el.parentNode) el.parentNode.removeChild(el); } })
        .set(el, { x: x - sz / 2, y: y0, scale: .6, opacity: 1, rotation: gsap.utils.random(-12, 12) })
        .to(el, { scale: 1, duration: .5, ease: 'back.out(2)' }, 0)
        .to(el, { y: H * .2, x: x - sz / 2 + (small ? gsap.utils.random(-6, 6) : gsap.utils.random(-30, 30)), rotation: gsap.utils.random(-20, 20), duration: 5, ease: 'sine.out' }, 0)
        .to(el, { opacity: 0, scale: .8, duration: 5, ease: 'power2.in' }, 0);
    };
    setInterval(spawn, window.innerWidth < 760 ? 1700 : 1100);
  }

  /* work carousel: always moving, drag to scrub, curved cover-flow depth */
  var reelTrack = $('[data-reels]');
  if (reelTrack && window.horizontalLoop) {
    var reels = $$('.reel', reelTrack);
    var reelLoop = horizontalLoop(reels, { repeat: -1, speed: .5, draggable: true, paddingRight: 18, snap: false, paused: reduce });
    if (!reduce) reelLoop.play();
    var inners = reels.map(function (r) { return $('.reel-in', r); });
    var setters = inners.map(function (el) { return { ry: gsap.quickSetter(el, 'rotateY', 'deg'), y: gsap.quickSetter(el, 'y', 'px'), s: gsap.quickSetter(el, 'scale') }; });
    if (!reduce) gsap.ticker.add(function () {
      if (!heroOn) return;
      var dr = reelLoop.draggable; if (reelLoop.paused() && !(dr && (dr.isPressed || dr.isThrowing))) reelLoop.play();
      var cx = window.innerWidth / 2;
      for (var i = 0; i < reels.length; i++) {
        var r = reels[i].getBoundingClientRect(), d = ((r.left + r.width / 2) - cx) / cx;
        d = Math.max(-1.4, Math.min(1.4, d));
        setters[i].ry(d * -14); setters[i].y(Math.abs(d) * Math.abs(d) * 26); setters[i].s(1 - Math.abs(d) * .06);
      }
    });
  }

  /* =================================================================
     4. SERVICE LOOPS — infinite, draggable, react to scroll speed
     ================================================================= */
  var loops = $$('[data-loop]').map(function (row) {
    var dir = parseFloat(row.getAttribute('data-loop')) || -1;
    var tl = horizontalLoop($$('.panel', row), { repeat: -1, speed: .5, draggable: true, paddingRight: 20, reversed: dir > 0, paused: reduce });
    ST.create({ trigger: row, start: 'top bottom', end: 'bottom top', onToggle: function (self) { if (reduce) return; if (self.isActive) { tl.reversed() ? tl.reverse() : tl.play(); } else tl.pause(); } });
    if (fine) { row.addEventListener('mouseenter', function () { gsap.to(tl, { timeScale: .2, duration: .6 }); }); row.addEventListener('mouseleave', function () { gsap.to(tl, { timeScale: 1, duration: .6 }); }); }
    return tl;
  });
  if (loops.length && !reduce) {
    ST.create({
      trigger: '#services', start: 'top bottom', end: 'bottom top',
      onUpdate: function (self) {
        var v = Math.min(Math.abs(self.getVelocity()) / 350, 4);
        loops.forEach(function (tl) { gsap.to(tl, { timeScale: 1 + v, duration: .2, overwrite: true }); gsap.to(tl, { timeScale: 1, duration: 1, delay: .25 }); });
      }
    });
  }

  /* =================================================================
     5. GROWTH DASHBOARDS
     ================================================================= */
  var grow = $('[data-grow]');
  if (grow) {
    var codeEl = $('[data-type]', grow);
    var CODE = [
      ['c', '<!-- yourbrand.in -->'], ['n', '\n'],
      ['t', '<section'], ['a', ' class'], ['n', '='], ['s', '"hero"'], ['t', '>'], ['n', '\n  '],
      ['t', '<h1>'], ['n', 'Grow with us'], ['t', '</h1>'], ['n', '\n  '],
      ['t', '<a'], ['a', ' href'], ['n', '='], ['s', '"/contact"'], ['t', '>'], ['n', 'Get a quote'], ['t', '</a>'], ['n', '\n'],
      ['t', '</section>'], ['n', '\n'],
      ['k', 'const'], ['n', ' seo = '], ['s', '"page one"'], ['n', ';\n'],
      ['k', 'await'], ['n', ' launch('], ['s', '"campaign"'], ['n', ');']
    ];
    var codeLen = CODE.reduce(function (n, t) { return n + t[1].length; }, 0);
    var esc = function (s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };
    var renderCode = function (n) {
      var out = '', left = Math.round(n);
      for (var i = 0; i < CODE.length && left > 0; i++) {
        var part = CODE[i][1].slice(0, left); left -= part.length;
        out += CODE[i][0] === 'n' ? esc(part) : '<span class="' + CODE[i][0] + '">' + esc(part) + '</span>';
      }
      codeEl.innerHTML = out + '<span class="cur"></span>';
    };
    var serp = $('[data-serp]', grow), rows = $$('li', serp), me = $('.me', serp), rankEl = $('[data-rank]', grow);
    var line = $('.ch-line', grow), area = $('.ch-area', grow), bars = $$('.ch-bars rect', grow);
    var lineLen = line.getTotalLength();
    var counters = $$('[data-to]', grow);
    var fmt = function (el, v) {
      var dec = parseInt(el.getAttribute('data-dec') || '0', 10), suf = el.getAttribute('data-suf') || '';
      if (el.getAttribute('data-fmt') === 'k') return (v >= 1000 ? (v / 1000).toFixed(1) + 'k' : Math.round(v));
      return v.toFixed(dec) + suf;
    };
    var gtl = gsap.timeline({ paused: true, repeat: -1, repeatDelay: 2.2 });
    var rowH = function () { var a = rows[0].getBoundingClientRect(), b = rows[1].getBoundingClientRect(); return b.top - a.top; };
    gtl.add(function () { renderCode(0); if (rankEl) rankEl.textContent = '7'; }, 0)
      .fromTo({ n: 0 }, { n: 0 }, { n: codeLen, duration: 3.2, ease: 'none', onUpdate: function () { renderCode(this.targets()[0].n); } }, 0)
      .fromTo($$('.lh-v', grow), { strokeDashoffset: 97.4 }, { strokeDashoffset: function (i, el) { return 97.4 * (1 - el.getAttribute('data-score') / 100); }, duration: 1.4, ease: 'power2.out', stagger: .15 }, 2.4)
      .fromTo(line, { strokeDasharray: lineLen, strokeDashoffset: lineLen }, { strokeDashoffset: 0, duration: 2, ease: 'power2.inOut' }, .3)
      .fromTo(area, { opacity: 0 }, { opacity: 1, duration: 1.2 }, 1)
      .fromTo(bars, { scaleY: 0 }, { scaleY: 1, duration: .8, stagger: .06, ease: 'back.out(1.6)' }, .4)
      .fromTo(me, { y: 0 }, { y: function () { return -3 * rowH(); }, duration: 1.6, ease: 'power3.inOut' }, 1)
      .fromTo(rows.slice(0, 3), { y: 0 }, { y: function () { return rowH(); }, duration: 1.6, ease: 'power3.inOut' }, 1)
      .fromTo({ r: 7 }, { r: 7 }, { r: 1, duration: 1.6, ease: 'power3.inOut', onUpdate: function () { if (rankEl) rankEl.textContent = Math.round(this.targets()[0].r); } }, 1);
    counters.forEach(function (el, i) {
      var to = parseFloat(el.getAttribute('data-to'));
      gtl.fromTo({ v: 0 }, { v: 0 }, { v: to, duration: 1.8, ease: 'power2.out', onUpdate: function () { el.textContent = fmt(el, this.targets()[0].v); } }, .3 + (i % 3) * .15);
    });
    gtl.to({}, { duration: 1.5 });
    if (reduce) { gtl.progress(.98).pause(); }
    else ST.create({ trigger: grow, start: 'top 75%', end: 'bottom top', onToggle: function (self) { self.isActive ? gtl.play() : gtl.pause(); } });
  }

  /* =================================================================
     6. PROCESS — draw the dashed arrows, pop the rings
     ================================================================= */
  var proc = $('[data-proc]');
  if (proc && !reduce) {
    var masks = $$('[data-mask]', proc);
    masks.forEach(function (p) { var l = p.getTotalLength(); gsap.set(p, { strokeDasharray: l, strokeDashoffset: l }); });
    gsap.set($$('.ps-head', proc), { opacity: 0 });
    var ptl = gsap.timeline({ scrollTrigger: { trigger: proc, start: 'top 75%', once: true } });
    $$('.ps', proc).forEach(function (ps, i) {
      ptl.from($('.ps-ring', ps), { scale: .6, opacity: 0, duration: .6, ease: 'back.out(1.7)' }, i * .35)
        .from([$('h3', ps), $('p', ps)], { y: 18, opacity: 0, duration: .5, stagger: .08 }, i * .35 + .15);
      var m = $('[data-mask]', ps), h = $('.ps-head', ps);
      if (m) ptl.to(m, { strokeDashoffset: 0, duration: .45, ease: 'power1.inOut' }, i * .35 + .3).to(h, { opacity: 1, duration: .15 }, i * .35 + .7);
    });
  }

  /* =================================================================
     7. CHAPTERS — dial + chapters (pinned)
     ================================================================= */
  var chap = $('#goals');
  if (chap) {
    var arts = $$('[data-chapter]', chap), chips = $$('[data-chip]', chap), stepBtns = $$('[data-step]', chap);
    var needle = $('[data-needle]', chap), nextEl = $('[data-next]', chap), n = arts.length, cur = -1;
    var names = arts.map(function (a) { return $('.cs-tag em', a).textContent; });
    var setChapter = function (i) {
      if (i === cur) return; cur = i;
      arts.forEach(function (a, k) { a.classList.toggle('is-on', k === i); });
      chips.forEach(function (c, k) { c.classList.toggle('on', k === i); });
      stepBtns.forEach(function (b, k) { b.classList.toggle('on', k === i); b.classList.toggle('done', k < i); });
      if (nextEl) nextEl.textContent = i < n - 1 ? names[i + 1] : 'Let’s talk';
      gsap.to(needle, { rotation: -40 + i * 20, svgOrigin: '0 300', duration: .9, ease: 'elastic.out(1,.6)' });
    };
    setChapter(0);
    if (!reduce) {
      var chapST = ST.create({
        trigger: chap, start: 'top top', end: function () { return '+=' + window.innerHeight * (n - 1) * .8; },
        pin: '.chap-pin', scrub: true,
        snap: { snapTo: 1 / (n - 1), duration: { min: .2, max: .6 }, delay: .05, ease: 'power2.inOut' },
        onUpdate: function (self) { setChapter(Math.round(self.progress * (n - 1))); }
      });
      stepBtns.forEach(function (b, k) {
        b.addEventListener('click', function () { HM.scrollTo(chapST.start + (chapST.end - chapST.start) * (k / (n - 1)) + 1, { duration: 1 }); });
      });
    } else {
      stepBtns.forEach(function (b, k) { b.addEventListener('click', function () { setChapter(k); }); });
    }
  }


  /* =================================================================
     ONE TEAM — hologram stage. Each service card pops its panel up from
     the projector, animates the panel, drops it back down, then moves on.
     ================================================================= */
  var holo = $('[data-holo]');
  if (holo) {
    var tabs = $$('.htab', holo), panels = $$('.hpanel', holo);
    var beam = $('.holo-beam', holo);
    var cur = -1, running = null, inView = false, hovering = false;

    var fmtNum = function (el, v) {
      var dec = parseInt(el.getAttribute('data-dec') || '0', 10), pre = el.getAttribute('data-pre') || '', suf = el.getAttribute('data-suf') || '';
      var n = dec ? v.toFixed(dec) : Math.round(v).toLocaleString(el.hasAttribute('data-in') ? 'en-IN' : 'en-US');
      return pre + n + suf;
    };
    var counts = function (tl, scope, at) {
      $$('[data-to]', scope).forEach(function (el, k) {
        var to = parseFloat(el.getAttribute('data-to')), o = { v: 0 };
        tl.to(o, { v: to, duration: 1.5, ease: 'power2.out', onUpdate: function () { el.textContent = fmtNum(el, o.v); } }, at + k * .08);
      });
    };
    var CODE = [
      ['c', '<!-- yourbrand.in -->'], ['n', '\n'], ['t', '<section'], ['a', ' class'], ['n', '='], ['s', '"hero"'], ['t', '>'], ['n', '\n  '],
      ['t', '<h1>'], ['n', 'Grow with Hashtag'], ['t', '</h1>'], ['n', '\n  '],
      ['t', '<a'], ['a', ' href'], ['n', '='], ['s', '"/contact"'], ['t', '>'], ['n', 'Get a quote'], ['t', '</a>'], ['n', '\n'],
      ['t', '</section>'], ['n', '\n'], ['k', '.hero'], ['n', ' { '], ['a', 'display'], ['n', ': grid; }']
    ];
    var codeLen = CODE.reduce(function (n, t) { return n + t[1].length; }, 0);
    var esc = function (x) { return x.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };
    var renderCode = function (el, n) {
      var out = '', left = Math.round(n);
      for (var i = 0; i < CODE.length && left > 0; i++) {
        var part = CODE[i][1].slice(0, left); left -= part.length;
        out += CODE[i][0] === 'n' ? esc(part) : '<span class="' + CODE[i][0] + '">' + esc(part) + '</span>';
      }
      el.innerHTML = out + '<span class="cur"></span>';
    };

    // what happens inside each panel while it is up
    var BUILD = {
      seo: function (p, tl, at) {
        var tx = $('[data-type-text]', p), full = tx.getAttribute('data-type-text'), o = { n: 0 };
        tl.to(o, { n: full.length, duration: 1.2, ease: 'none', onUpdate: function () { tx.textContent = full.slice(0, Math.round(o.n)); } }, at);
        var rows = $$('[data-rank-list] li', p), me = rows[rows.length - 1], num = $('[data-rank-num]', p), r = { v: 6 };
        var rowH = function () { return rows[1].offsetTop - rows[0].offsetTop; };
        tl.fromTo(me, { y: 0 }, { y: function () { return -3 * rowH(); }, duration: 1.1, ease: 'power3.inOut' }, at + 1.3)
          .fromTo(rows.slice(0, 3), { y: 0 }, { y: function () { return rowH(); }, duration: 1.1, ease: 'power3.inOut' }, at + 1.3)
          .to(r, { v: 1, duration: 1.1, ease: 'power3.inOut', onUpdate: function () { num.textContent = Math.round(r.v); } }, at + 1.3);
        counts(tl, $('.hp-kpi', p), at + 1.5);
      },
      ads: function (p, tl, at) {
        counts(tl, $('.hp-kpi', p), at);
        tl.fromTo($$('.hp-bars i', p), { scaleY: 0 }, { scaleY: 1, duration: .55, stagger: .06, ease: 'back.out(1.6)' }, at + .1)
          .fromTo($$('.hp-camps i', p), { scaleX: 0 }, { scaleX: 1, duration: .9, stagger: .14, ease: 'power2.out' }, at + .6);
      },
      analytics: function (p, tl, at) {
        var line = $('.hp-stroke', p), len = line.getTotalLength();
        counts(tl, p, at);
        tl.fromTo(line, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 1.6, ease: 'power2.inOut' }, at)
          .fromTo($('.hp-area', p), { opacity: 0 }, { opacity: 1, duration: 1 }, at + .6)
          .fromTo($('[data-donut]', p), { strokeDashoffset: 100 }, { strokeDashoffset: 32, duration: 1.4, ease: 'power2.out' }, at + .2);
      },
      social: function (p, tl, at) {
        counts(tl, p, at);
        tl.fromTo($$('.hp-grid span', p), { scale: .4, opacity: 0 }, { scale: 1, opacity: 1, duration: .5, stagger: .08, ease: 'back.out(2)' }, at + .1);
      },
      web: function (p, tl, at) {
        var code = $('[data-code]', p), o = { n: 0 };
        tl.to(o, { n: codeLen, duration: 2.2, ease: 'none', onUpdate: function () { renderCode(code, o.n); } }, at);
        tl.fromTo($$('.lv', p), { strokeDashoffset: 97.4 }, { strokeDashoffset: function (i, el) { return 97.4 * (1 - el.getAttribute('data-score') / 100); }, duration: 1.3, stagger: .15, ease: 'power2.out' }, at + 1.6);
        counts(tl, $('.hp-lh', p), at + 1.6);
      },
      events: function (p, tl, at) {
        counts(tl, p, at);
        tl.fromTo($('[data-fill]', p), { scaleX: 0 }, { scaleX: .92, duration: 1.4, ease: 'power2.out' }, at);
        $$('.hp-steps li', p).forEach(function (li, k) { tl.call(function () { li.classList.add('done'); }, null, at + .5 + k * .6); });
      }
    };

    var reset = function (p) {
      $$('[data-to]', p).forEach(function (el) { el.textContent = fmtNum(el, 0); });
      var tx = $('[data-type-text]', p); if (tx) tx.textContent = '';
      var code = $('[data-code]', p); if (code) code.innerHTML = '<span class="cur"></span>';
      var num = $('[data-rank-num]', p); if (num) num.textContent = '6';
      $$('.hp-steps li', p).forEach(function (li) { li.classList.remove('done'); });
    };

    var play = function (i) {
      if (running) running.kill();
      cur = i;
      tabs.forEach(function (t, k) { t.classList.toggle('on', k === i); t.setAttribute('aria-selected', k === i ? 'true' : 'false'); gsap.set($('.htab-bar', t), { scaleX: 0 }); });
      panels.forEach(function (p, k) { if (k !== i) gsap.set(p, { autoAlpha: 0 }); });
      var p = panels[i], key = p.getAttribute('data-hp');
      reset(p);
      var tl = gsap.timeline({ paused: !inView || hovering, onComplete: function () { play((i + 1) % panels.length); } });
      running = tl;
      tl.set(p, { autoAlpha: 1 }, 0)
        .fromTo(p, { y: 150, scale: .78, rotationX: 32, opacity: 0 }, { y: 0, scale: 1, rotationX: 6, opacity: 1, duration: .85, ease: 'back.out(1.25)' }, 0)
        .fromTo(beam, { opacity: .3 }, { opacity: 1, duration: .45, yoyo: true, repeat: 1, ease: 'power1.inOut' }, 0);
      BUILD[key](p, tl, .5);
      // as soon as this panel's animation has finished: short pause, drop it, next card
      var done = tl.duration() + .5, out = .55;
      tl.to(p, { y: 140, scale: .82, rotationX: 32, opacity: 0, duration: out, ease: 'power2.in' }, done)
        .set(p, { autoAlpha: 0 })
        .fromTo($('.htab-bar', tabs[i]), { scaleX: 0 }, { scaleX: 1, duration: done + out, ease: 'none' }, 0);
      if (reduce) { tl.seek(done).pause(); }
    };

    tabs.forEach(function (t, k) { t.addEventListener('click', function () { play(k); if (!reduce && inView) running.play(); }); });
    var scene = $('.holo-scene', holo);
    scene.addEventListener('mouseenter', function () { hovering = true; if (running) running.pause(); });
    scene.addEventListener('mouseleave', function () { hovering = false; if (running && inView && !reduce) running.play(); });
    ST.create({
      trigger: holo, start: 'top 80%', end: 'bottom 10%',
      onToggle: function (self) {
        inView = self.isActive;
        if (inView) { if (cur < 0) play(0); if (!reduce && !hovering && running) running.play(); }
        else if (running) running.pause();
      }
    });
    if (reduce) play(0);

    // title lines, rule and the quote underline
    if (!reduce) {
      gsap.from($$('[data-one-title] > span'), { yPercent: 70, opacity: 0, duration: 1, stagger: .12, ease: 'power4.out', scrollTrigger: { trigger: '[data-one-title]', start: 'top 85%', once: true } });
      gsap.from('.one-rule', { scaleX: 0, transformOrigin: 'left', duration: .8, ease: 'power3.out', scrollTrigger: { trigger: '.one-rule', start: 'top 90%', once: true } });
      gsap.from($$('.holo-tabs .htab'), { y: 30, opacity: 0, duration: .6, stagger: .07, ease: 'power3.out', scrollTrigger: { trigger: '.holo-tabs', start: 'top 92%', once: true } });
    }
    var quote = $('.one-quote');
    if (quote) ST.create({ trigger: quote, start: 'top 80%', once: true, onEnter: function () { quote.classList.add('in'); } });
  }


  /* =================================================================
     VISIT US — our building builds itself, floor by floor, as you scroll
     (pinned on desktop, scrubbed on phones). Lights, cars, clouds and
     the waving teammate are CSS loops that only run while in view.
     ================================================================= */
  var visit = $('[data-visit]');
  if (visit) {
    var vScene = $('.loc-scene', visit), vStops = $$('[data-ls]', visit), vFill = $('.lr-fill', visit);
    var vq = function (s) { return $$(s, vScene); };
    var vFloors = vq('.lc-fl'), STOP_AT = [.05, 2, 4, 7], LIT_AT = 7.6, vLast = -2;
    var vSync = function (t) {
      var i = -1;
      while (i + 1 < STOP_AT.length && t >= STOP_AT[i + 1]) i++;
      var all = t >= 9.4, key = all ? 9 : i;
      if (key === vLast) return; vLast = key;
      vStops.forEach(function (li, k) { li.classList.toggle('on', k === i); li.classList.toggle('done', k < i || all); });
      visit.classList.toggle('lit', t >= LIT_AT);
    };

    var vtl = gsap.timeline({ paused: true, defaults: { ease: 'power2.out' }, onUpdate: function () { vSync(vtl.time()); } });
    vtl
      // 1 · Panchkula — sky, sun, clouds, the street
      .from('#lc-sun', { y: 190, duration: 1.4 }, 0)
      .from(vq('.lc-cloud'), { x: function (k) { return k % 2 ? 300 : -300; }, opacity: 0, duration: 1.6, stagger: .15 }, 0)
      .from(vq('.lc-birds'), { opacity: 0, x: -60, duration: 1.2 }, .5)
      .from('#lc-ground', { y: 150, duration: 1.2, ease: 'back.out(1.2)' }, .3)
      .from(vq('.lc-tree'), { scale: 0, transformOrigin: '50% 100%', duration: .9, ease: 'back.out(2.2)', stagger: .2 }, 1)
      // 2 · Sector 16 — the neighbours and the tower pop up
      .from('#lc-left', { scaleY: 0, transformOrigin: '50% 100%', duration: 1.1, ease: 'back.out(1.4)' }, 2)
      .from('#lc-right', { scaleY: 0, transformOrigin: '50% 100%', duration: 1.1, ease: 'back.out(1.4)' }, 2.25)
      .from('#lc-tower', { y: 330, opacity: 0, duration: 1.2 }, 3.1)
      // 3 · SCF 261 — shop first, then floors drop in from the sky and stack
      .from(vFloors[0], { scaleY: 0, transformOrigin: '50% 100%', duration: .8, ease: 'back.out(1.7)' }, 4)
      .from(vFloors[1], { y: -440, duration: .9, ease: 'bounce.out' }, 4.6)
      .from(vFloors[2], { y: -440, duration: .9, ease: 'bounce.out' }, 5.3)
      .from('#lc-roof', { y: -440, duration: .8, ease: 'bounce.out' }, 6)
      // 4 · 2nd floor — board pops, lights on, the pin drops, "that's us"
      .from('#lc-board', { scale: 0, rotation: -10, transformOrigin: '50% 50%', duration: .9, ease: 'back.out(1.9)' }, 7)
      .from('#lc-person', { y: 34, duration: .6, ease: 'back.out(2)' }, 7.7)
      .from('#lc-pin', { y: -330, duration: 1, ease: 'bounce.out' }, 7.9)
      .from('#lc-pin-shadow', { scale: 0, transformOrigin: '50% 50%', duration: 1, ease: 'power2.in' }, 7.9)
      .from('#lc-callout', { scale: 0, rotation: -14, transformOrigin: '85% 100%', duration: .7, ease: 'back.out(2.2)' }, 8.7)
      .fromTo(vq('#lc-arrow path'), { strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: .45, stagger: .35, ease: 'power1.inOut' }, 9.1)
      .to({}, { duration: .9 });
    // the dotted route on the left fills along with the build
    if (vFill) vtl.fromTo(vFill, { scaleY: 0 }, { scaleY: 1, duration: 9.4, ease: 'none' }, 0);

    // run the CSS loops only while the section is on screen
    ST.create({ trigger: visit, start: 'top bottom', end: 'bottom top', onToggle: function (self) { visit.classList.toggle('inview', self.isActive); } });

    if (reduce) { vtl.progress(1); vSync(99); }
    else {
      var vmm = gsap.matchMedia();
      // pinned on every screen (short laptops and phones too): the building sits in the middle of the
      // screen and finishes floor by floor — only then does the next section come up
      var vCard = $('.loc-card', visit);
      vmm.add({ wide: '(min-width: 900px)', narrow: '(max-width: 899px)' }, function (ctx) {
        ST.create({
          trigger: vCard, pin: visit, scrub: 1, animation: vtl, anticipatePin: 1, invalidateOnRefresh: true,
          start: 'center center',
          end: function () { return '+=' + Math.round(window.innerHeight * (ctx.conditions.wide ? 1.7 : 1.5)); }
        });
      });
      // the pin above us adds scroll length: let everything below re-measure in page order
      ST.sort();
      if (HM.ready) HM.ready(function () { ST.sort(); });
    }

    // copy address
    var copyBtn = $('[data-loc-copy]', visit);
    if (copyBtn) copyBtn.addEventListener('click', function () {
      var txt = copyBtn.getAttribute('data-loc-copy'), label = $('span', copyBtn);
      var done = function () { copyBtn.classList.add('copied'); label.textContent = 'Copied!'; setTimeout(function () { copyBtn.classList.remove('copied'); label.textContent = 'Copy address'; }, 1800); };
      if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(txt).then(done, function () {});
      else { var ta = document.createElement('textarea'); ta.value = txt; ta.style.cssText = 'position:fixed;opacity:0'; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); done(); } catch (e) {} document.body.removeChild(ta); }
    });

    if (!reduce) gsap.from($$('[data-loc-title] > *'), { yPercent: 70, opacity: 0, duration: 1, stagger: .12, ease: 'power4.out', scrollTrigger: { trigger: '[data-loc-title]', start: 'top 88%', once: true } });
  }

  /* =================================================================
     TESTIMONIALS — click a photo to show its review; the ring turns
     to the next one by itself (paused on hover, off screen, or when
     the visitor uses the keyboard inside it)
     ================================================================= */
  (function () {
    var root = $('[data-tst]'); if (!root) return;
    var ring = $('[data-tst-ring]', root), bar = $('[data-tst-bar]', root);
    var slots = $$('[data-tst-slot]', root), quotes = $$('[data-tst-q]', root);
    var S = slots.length, N = quotes.length;
    if (!ring || !S || !N) return;
    var step = 360 / S, cur = 0;

    // k counts slots without wrapping, so the ring always turns the short way
    var show = function (k) {
      cur = k;
      var top = ((k % S) + S) % S, q = top % N;
      ring.style.setProperty('--rot', (-k * step) + 'deg');
      slots.forEach(function (s, i) { s.classList.toggle('is-on', i === top); });
      quotes.forEach(function (el, i) {
        el.classList.toggle('is-on', i === q);
        el.setAttribute('aria-hidden', i === q ? 'false' : 'true');
      });
      if (bar && !reduce) { bar.classList.remove('run'); void bar.offsetWidth; bar.classList.add('run'); }
    };
    var goTo = function (slot) {
      var d = (((slot - cur) % S) + S) % S;
      if (d > S / 2) d -= S;
      if (d) show(cur + d);
    };

    slots.forEach(function (s, i) { s.addEventListener('click', function () { goTo(i); }); });
    root.addEventListener('keydown', function (e) {
      if (!e.target.closest('[data-tst-slot]')) return;
      if (e.key === 'ArrowRight') { show(cur + 1); e.preventDefault(); }
      if (e.key === 'ArrowLeft') { show(cur - 1); e.preventDefault(); }
    });

    // the timer line under the review: when it fills up, go to the next one
    if (bar && !reduce) {
      bar.addEventListener('animationend', function (e) { if (e.animationName === 'tstBar') show(cur + 1); });
      if ('IntersectionObserver' in window) {
        root.classList.add('is-off');
        new IntersectionObserver(function (en) { root.classList.toggle('is-off', !en[0].isIntersecting); }, { threshold: .25 }).observe(root);
      }
      bar.classList.add('run');
    }
  })();

   /* =================================================================
     INSTA FAM — the title letters drop in, the phone and cards fly in,
     stickers pop, the follower count runs up; hearts and cards drift at
     different speeds while scrolling; posts get "double-tap" hearts
     ================================================================= */
  (function () {
    var fam = $('[data-fam]'); if (!fam) return;

    // double-tap hearts on the phone's posts, one at a time, while the section is on screen
    var posts = $$('[data-fam-post]', fam), last = -1, tapTimer = null;
    var tap = function () {
      var i; do { i = Math.floor(Math.random() * posts.length); } while (i === last && posts.length > 1);
      last = i; var p = posts[i];
      p.classList.remove('tap'); void p.offsetWidth; p.classList.add('tap');
    };
    posts.forEach(function (p) { p.addEventListener('animationend', function () { p.classList.remove('tap'); }); });
    if (posts.length && !reduce && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (en) {
        if (en[0].isIntersecting && !tapTimer) { tapTimer = setInterval(tap, 2200); }
        else if (!en[0].isIntersecting && tapTimer) { clearInterval(tapTimer); tapTimer = null; }
      }, { threshold: .2 }).observe(fam);
    }
    if (reduce) return;

    var count = $('[data-fam-count]', fam), to = parseFloat(count && count.getAttribute('data-fam-count')) || 0, num = { v: 0 };
    var tl = gsap.timeline({ scrollTrigger: { trigger: fam, start: 'top 70%', once: true } });
    tl.from($('.fam-no', fam), { y: 14, opacity: 0, duration: .4 }, 0)
      .from($$('.fam-title .l', fam), { yPercent: -140, opacity: 0, rotation: function () { return gsap.utils.random(-28, 28); }, duration: .75, ease: 'back.out(2.2)', stagger: .05 }, .05)
      .from($('.fam-handle', fam), { y: 14, opacity: 0, duration: .45 }, .45)
      .from($('.fam-phone', fam), { y: 150, rotation: 9, opacity: 0, duration: 1, ease: 'power3.out' }, .25)
      .from($$('.fam-heart', fam), { scale: 0, opacity: 0, duration: .6, ease: 'back.out(3)', stagger: { each: .04, from: 'random' } }, .2)
      .from($$('.fam-desc, .fam-big', fam), { y: 26, opacity: 0, duration: .6, ease: 'power2.out', stagger: .08 }, .4)
      .to(num, { v: to, duration: 1.4, ease: 'power2.out', onUpdate: function () { if (count) count.textContent = num.v.toFixed(1) + 'K'; } }, .5)
      .from($$('.fam-st', fam), { scale: 0, rotation: -50, opacity: 0, duration: .7, ease: 'back.out(2.4)', stagger: .14 }, .8)
      .from($('.fam-follow', fam), { xPercent: 105, duration: .8, ease: 'power3.out' }, 1);

    // big screens: hearts, stickers and cards drift at their own speed as you scroll
    gsap.matchMedia().add('(min-width: 981px)', function () {
      $$('[data-fam-speed]', fam).forEach(function (el) {
        var sp = parseFloat(el.getAttribute('data-fam-speed')) || .5;
        gsap.fromTo(el, { y: sp * 110 }, { y: -sp * 110, ease: 'none', scrollTrigger: { trigger: fam, start: 'top bottom', end: 'bottom top', scrub: .6 } });
      });
    });
  })();

  window.addEventListener('load', function () { ST.refresh(); });
})();
