/* =====================================================================
   Hashtag Media — about.js  (About page redesign)
   1. Header sync  — the stacked cards move up when the header hides
   2. Hero         — the # builds itself from four bars; scrolling pins
                     the hero, moves the # to the middle, zooms in, and
                     a round window opens in its centre onto "Who we are"
   2b. Who we are  — the statement lights up word by word
   2c. Facts       — the four fact cards drop in
   3. Two teams    — each panel opens out of a slanted bar
   4. How we work  — earlier cards shrink and darken as the next stacks
   pages.js already does: heading lines, fade-ups and count-ups.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('ip-about')) return;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* =================================================================
     1. HEADER SYNC (works without GSAP too)
     ================================================================= */
  var hdr = $('.site-header');
  if (hdr && window.MutationObserver) {
    var syncHdr = function () { html.classList.toggle('ip-hdr-off', hdr.classList.contains('is-hidden')); };
    new MutationObserver(syncHdr).observe(hdr, { attributes: true, attributeFilter: ['class'] });
    syncHdr();
  }

  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  if (!gsap || !ST || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  gsap.registerPlugin(ST);
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };

  /* =================================================================
     2. HERO — build, then zoom into the centre of the #, and open a
        round window there that shows "Who we are" underneath
     ================================================================= */
  (function () {
    var hero = $('[data-au-hero]'), tag = $('[data-au-tag]'), who = $('[data-au-who]');
    if (!hero || !tag) return;
    var flo = $('.au-float', tag), core = $('.au-core', tag), coreTxt = $('.au-core-txt', tag);
    var bars = $$('.au-bar', tag), copy = $('[data-au-copy]', hero), hint = $('.au-hint', hero);

    /* build: the bars slide in from four sides and lock, then the centre spins in */
    var from = { top: { yPercent: -130 }, bottom: { yPercent: 130 }, left: { xPercent: -130 }, right: { xPercent: 130 } };
    bars.forEach(function (b) { gsap.set(b, Object.assign({ opacity: 0 }, from[b.getAttribute('data-from')] || {})); });
    gsap.set(core, { scale: 0, rotation: -120 });
    var floatTw = null, floating = false;
    var startFloat = function () {
      if (floating) return;
      floating = true;
      floatTw = gsap.fromTo(flo, { y: 0 }, { y: -12, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 });
    };
    var stopFloat = function () {
      if (!floating) return;
      floating = false;
      if (floatTw) floatTw.kill();
      gsap.to(flo, { y: 0, duration: .3, ease: 'power2.out' });
    };
    var built = false, atTop = true;
    ready(function () {
      gsap.timeline({ delay: .2, onComplete: function () { built = true; if (atTop) startFloat(); } })
        .to(bars, { xPercent: 0, yPercent: 0, opacity: 1, duration: 1.1, stagger: .14, ease: 'expo.out' }, 0)
        .to(core, { scale: 1, rotation: 0, duration: .9, ease: 'back.out(1.8)' }, .75);
    });

    /* "Who we are" is pulled up by one screen, so when the pin ends it sits
       exactly behind the hero: the window in the # shows it, no empty page */
    var tuck = function () { if (who) who.style.marginTop = -window.innerHeight + 'px'; };
    tuck();
    ST.addEventListener('refreshInit', tuck);

    /* where things are inside the hero, without the transforms */
    var offs = function (el) {
      var x = 0, y = 0;
      while (el && el !== hero) { x += el.offsetLeft; y += el.offsetTop; el = el.offsetParent; }
      return { x: x, y: y };
    };
    var m = {};
    var measure = function () {
      var vw = document.documentElement.clientWidth, vh = window.innerHeight;
      var W = hero.offsetWidth, H = hero.offsetHeight;
      var o = offs(tag), w = tag.offsetWidth, h = tag.offsetHeight;
      m.W = W; m.H = H;
      m.pinTop = H > vh + 2 ? vh - H : 0;                         // where the hero top sits while pinned
      m.cx = vw / 2; m.cy = vh / 2 - m.pinTop;                   // the screen centre, in hero coordinates
      m.dx = m.cx - (o.x + w / 2); m.dy = m.cy - (o.y + h / 2);
      var coreD = w * .25, goal = Math.min(vw, vh) * .62;
      m.s = Math.max(goal / coreD, 1.6);                         // zoom until the centre is ~60% of the screen
      m.r1 = Math.hypot(Math.max(m.cx, W - m.cx), Math.max(m.cy, H - m.cy)) + 4;   // a window this big = no hero left
      m.vh = vh;
    };
    measure();
    html.classList.add('au-zoom');

    /* the window: the hero is clipped to "everything except a circle".
       Browsers without clip-path path() simply fade the hero out instead. */
    var canCut = window.CSS && CSS.supports && CSS.supports('clip-path', 'path(evenodd, "M0 0H9V9H0Z")');
    var win = { r: 0 }, through = false;
    var r1 = function (n) { return Math.round(n * 10) / 10; };
    var paint = function () {
      var r = win.r;
      if (canCut) {
        if (r < .5) hero.style.clipPath = '';
        else hero.style.clipPath = 'path(evenodd, "M0 0H' + r1(m.W) + 'V' + r1(m.H) + 'H0Z M' + r1(m.cx - r) + ' ' + r1(m.cy) +
          'a' + r1(r) + ' ' + r1(r) + ' 0 1 0 ' + r1(2 * r) + ' 0a' + r1(r) + ' ' + r1(r) + ' 0 1 0 ' + r1(-2 * r) + ' 0Z")';
      } else hero.style.opacity = r > 0 ? Math.max(0, 1 - r / m.r1) : '';
      var t = r >= m.r1 - 1;
      if (t !== through) { through = t; hero.classList.toggle('au-through', t); }
    };

    var tl = gsap.timeline({ defaults: { ease: 'none' }, onUpdate: paint });
    tl.to(copy, { opacity: 0, y: -70, duration: .3, ease: 'power1.in' }, 0)
      .to(hint, { opacity: 0, duration: .08 }, 0)
      .to(tag, { x: function () { return m.dx; }, y: function () { return m.dy; }, scale: function () { return m.s; }, duration: .56, ease: 'power2.inOut' }, 0)
      .to(coreTxt, { opacity: 0, scale: .6, duration: .12, ease: 'power1.in' }, .34)
      .fromTo(win, { r: 0 }, { r: function () { return m.r1; }, duration: .54, ease: 'power1.in', immediateRender: false }, .46);

    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * 1.35); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onRefresh: paint,
      onUpdate: function (st) {
        atTop = st.progress < .002;
        if (atTop) { if (built) startFloat(); } else stopFloat();
      }
    });
  })();

  /* =================================================================
     2b. WHO WE ARE — the statement lights up word by word as you read
         on; the two team names get a marker stroke once they are lit
     ================================================================= */
  (function () {
    var say = $('[data-au-say]');
    if (!say) return;
    var walk = function (node) {                               // wraps each word, keeps <em> intact
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
            var sp = document.createElement('span'); sp.className = 'w'; sp.textContent = part; frag.appendChild(sp);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1) walk(n);
      });
    };
    walk(say);
    var words = $$('.w', say), lit = -2;
    var ems = $$('em', say).map(function (em) { var ws = $$('.w', em); return { el: em, last: words.indexOf(ws[ws.length - 1]) }; });
    ST.create({
      trigger: say, start: 'top 72%', end: 'bottom 34%', scrub: true,
      onUpdate: function (st) {
        var n = Math.round(st.progress * words.length) - 1;
        if (n === lit) return;
        lit = n;
        words.forEach(function (w, i) { w.classList.toggle('on', i <= n); });
        ems.forEach(function (e) { e.el.classList.toggle('lit', e.last > -1 && e.last <= n); });
      }
    });
  })();

  /* =================================================================
     2c. FACTS — the four cards drop in and settle at their tilt
     ================================================================= */
  (function () {
    var facts = $$('[data-au-fact]');
    if (!facts.length) return;
    gsap.set(facts, { opacity: 0, y: 70, rotation: function (i) { return i % 2 ? 10 : -10; } });
    ST.create({
      trigger: facts[0].parentNode, start: 'top 88%', once: true,
      onEnter: function () {
        gsap.to(facts, { opacity: 1, y: 0, rotation: 0, duration: .95, stagger: .1, ease: 'back.out(1.5)', clearProps: 'transform,opacity' });
      }
    });
  })();

  /* =================================================================
     3. TWO TEAMS — a slanted bar opens into the full panel
     ================================================================= */
  $$('[data-au-team]').forEach(function (card, i) {
    var bits = $$('.au-team-no, h3, p, .au-list li, .au-team-link', card);
    var shut = i ? 'polygon(52% 0%, 74% 0%, 48% 100%, 26% 100%)' : 'polygon(26% 0%, 48% 0%, 74% 100%, 52% 100%)';
    gsap.set(card, { clipPath: shut });
    gsap.set(bits, { opacity: 0, y: 26 });
    ST.create({
      trigger: card, start: 'top 82%', once: true,
      onEnter: function () {
        gsap.timeline({ delay: i * .12 })
          .to(card, { clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)', duration: 1.05, ease: 'expo.inOut', clearProps: 'clipPath' })
          .to(bits, { opacity: 1, y: 0, duration: .6, stagger: .035, ease: 'power3.out', clearProps: 'transform' }, .55);
      }
    });
  });

  /* =================================================================
     4. HOW WE WORK — the card underneath shrinks and darkens
     ================================================================= */
  (function () {
    var cards = $$('[data-au-card]'), marks = $$('.au-stack .au-mark');
    if (cards.length < 2 || marks.length !== cards.length) return;
    cards.forEach(function (card, i) {
      if (i === cards.length - 1) return;
      var left = cards.length - 1 - i;
      gsap.fromTo(card, { scale: 1, '--au-dim': 0 }, {
        scale: 1 - .05 * left, '--au-dim': .1 + .14 * left, ease: 'none',
        scrollTrigger: {
          trigger: marks[i + 1], start: 'top bottom',
          end: function () { return 'top ' + (parseFloat(getComputedStyle(cards[i + 1]).top) || 0) + 'px'; },
          scrub: true, invalidateOnRefresh: true
        }
      });
    });
  })();

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();