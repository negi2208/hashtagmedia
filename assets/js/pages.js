/* =====================================================================
   Hashtag Media — pages.js  (About · Services · Contact · Careers)
   1. Services filter — search + filter buttons (works without GSAP too)
   2. Careers tabs    — show the roles of one team
   3. Hero            — heading lines rise, the rest fades up
   4. Reveals         — anything marked data-ip-up comes up as it enters
   5. Count-ups       — numbers marked data-ip-num count up once
   6. About           — the hashtag locks together, the statement lights
                        up word by word, the steps fill in
   7. Contact         — the form card tilts in, the map pin drops
   8. Careers         — the ID card swings in on its lanyard, the hiring
                        steps light up along a line
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('ipg')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var refresh = function () { if (ST) ST.refresh(); };
  if (anim) { gsap.registerPlugin(ST); html.classList.add('ip-js'); }

  /* =================================================================
     1. SERVICES FILTER — ?filter=events and ?q=seo links still work
     ================================================================= */
  (function () {
    var list = $('[data-sv-list]');
    if (!list) return;
    var cards = $$('.sv-card', list), groups = $$('.sv-group', list), btns = $$('.sv-f');
    var input = $('#sv-q'), countEl = $('#sv-n'), empty = $('#sv-empty'), reset = $('#sv-reset');
    /* the sticky filter bar follows the header: right under it when it shows, at the top edge when it hides */
    var hdr = $('.site-header');
    if (hdr && window.MutationObserver) {
      var syncHdr = function () { html.classList.toggle('ip-hdr-off', hdr.classList.contains('is-hidden')); };
      new MutationObserver(syncHdr).observe(hdr, { attributes: true, attributeFilter: ['class'] });
      syncHdr();
    }
    var params = new URLSearchParams(location.search);
    var cur = params.get('filter') || 'all';
    if (input && params.get('q')) input.value = params.get('q');
    if (!btns.some(function (b) { return b.getAttribute('data-f') === cur; }) && cur !== 'digital' && cur !== 'events') cur = 'all';
    var apply = function (animate) {
      var q = (input ? input.value : '').trim().toLowerCase(), shown = [];
      cards.forEach(function (c) {
        var okF = cur === 'all' || c.getAttribute('data-filter') === cur || c.getAttribute('data-team') === cur;
        var okQ = !q || c.getAttribute('data-search').indexOf(q) !== -1;
        c.classList.toggle('is-hidden', !(okF && okQ));
        if (okF && okQ) shown.push(c);
      });
      groups.forEach(function (g) { g.classList.toggle('is-empty', !$$('.sv-card:not(.is-hidden)', g).length); });
      if (countEl) countEl.textContent = shown.length;
      if (empty) empty.classList.toggle('show', !shown.length);
      btns.forEach(function (b) { var on = b.getAttribute('data-f') === cur; b.classList.toggle('on', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); });
      if (animate && anim && shown.length) gsap.fromTo(shown, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .45, stagger: .025, ease: 'power3.out', overwrite: true });
      if (animate) refresh();
    };
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        cur = b.getAttribute('data-f'); apply(true);
        var u = new URL(location.href);
        if (cur === 'all') u.searchParams.delete('filter'); else u.searchParams.set('filter', cur);
        history.replaceState(null, '', u);
      });
    });
    var t;
    if (input) input.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { apply(true); }, 120); });
    if (reset) reset.addEventListener('click', function () { cur = 'all'; if (input) input.value = ''; apply(true); });
    apply(false);
  })();

  /* =================================================================
     2. CAREERS TABS
     ================================================================= */
  (function () {
    var tabs = $$('[data-ip-tab]');
    if (!tabs.length) return;
    tabs.forEach(function (b) {
      b.addEventListener('click', function () {
        var d = b.getAttribute('data-ip-tab');
        tabs.forEach(function (x) { var on = x === b; x.classList.toggle('on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        $$('.cr-job').forEach(function (j) { j.classList.toggle('is-hidden', d !== 'all' && j.getAttribute('data-ip-dept') !== d); });
        refresh();
      });
    });
    $$('.cr-job').forEach(function (j) { j.addEventListener('toggle', function () { setTimeout(refresh, 50); }); });
  })();

  if (!anim) return;

  /* =================================================================
     3. HERO
     ================================================================= */
  var hero = $('[data-ip-hero]');
  var heroTl = gsap.timeline({ paused: true, defaults: { ease: 'power4.out' } });
  if (hero) {
    var lines = $$('.ip-h1 .ln > span', hero), ins = $$('[data-ip-in]', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    heroTl.to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
      .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25);
  }

  /* =================================================================
     4. REVEALS
     ================================================================= */
  var ups = $$('[data-ip-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  /* =================================================================
     5. COUNT-UPS
     ================================================================= */
  $$('[data-ip-num]').forEach(function (el) {
    var to = parseFloat(el.getAttribute('data-ip-num')), dec = parseInt(el.getAttribute('data-dec') || '0', 10);
    if (isNaN(to)) return;
    var o = { v: 0 };
    var run = function (delay) { gsap.to(o, { v: to, duration: 1.6, delay: delay || 0, ease: 'power2.out', onUpdate: function () { el.textContent = o.v.toFixed(dec); } }); };
    el.textContent = (0).toFixed(dec);
    if (el.closest('[data-ip-hero]')) { ready(function () { run(.45); }); return; }   // hero numbers wait for the intro
    ST.create({ trigger: el, start: 'top 90%', once: true, onEnter: function () { run(); } });
  });

  /* =================================================================
     6. ABOUT
     ================================================================= */
  (function () {
    if (!body.classList.contains('ip-about')) return;

    /* the hashtag: bars slide in from four sides and lock */
    var tag = $('[data-ab-tag]');
    if (tag) {
      var from = { top: { yPercent: -130 }, bottom: { yPercent: 130 }, left: { xPercent: -130 }, right: { xPercent: 130 } };
      var bars = $$('.ab-bar', tag), core = $('.ab-core', tag);
      bars.forEach(function (b) { gsap.set(b, Object.assign({ opacity: 0 }, from[b.getAttribute('data-from')] || {})); });
      gsap.set(core, { scale: 0, rotation: -120 });
      heroTl.to(bars, { xPercent: 0, yPercent: 0, opacity: 1, duration: 1.1, stagger: .14, ease: 'expo.out' }, .2)
        .to(core, { scale: 1, rotation: 0, duration: .9, ease: 'back.out(1.8)' }, .95)
        .add(function () {                                   // a little float once it is built
          gsap.to(tag, { y: -12, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 });
        });
      /* scrolling away turns it a little */
      gsap.to($('.ab-tag-in', tag), { rotation: 9, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: .6 } });
    }

    /* the statement lights up word by word */
    var say = $('[data-ab-say]');
    if (say) {
      var walk = function (node) {                           // wraps each word, keeps <em> intact
        Array.prototype.slice.call(node.childNodes).forEach(function (n) {
          if (n.nodeType === 3) {
            var frag = document.createDocumentFragment();
            n.textContent.split(/(\s+)/).forEach(function (part) {
              if (!part) return;
              if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
              var s = document.createElement('span'); s.className = 'w'; s.textContent = part; frag.appendChild(s);
            });
            n.parentNode.replaceChild(frag, n);
          } else if (n.nodeType === 1) walk(n);
        });
      };
      walk(say);
      var words = $$('.w', say), lit = -1;
      ST.create({
        trigger: say, start: 'top 82%', end: 'bottom 48%', scrub: true,
        onUpdate: function (st) {
          var n = Math.round(st.progress * words.length) - 1;
          if (n === lit) return;
          words.forEach(function (w, i) { w.classList.toggle('on', i <= n); });
          lit = n;
        }
      });
    }

    /* the two team cards slide in from their sides, then their chips pop */
    $$('[data-ab-team]').forEach(function (card, i) {
      var chips = $$('.ab-chips li', card);
      gsap.set(card, { opacity: 0, x: i ? 70 : -70, rotation: i ? 2 : -2 });
      gsap.set(chips, { opacity: 0, scale: .85 });
      ST.create({
        trigger: card, start: 'top 85%', once: true,
        onEnter: function () {
          gsap.timeline()
            .to(card, { opacity: 1, x: 0, rotation: 0, duration: 1, ease: 'power4.out' })
            .to(chips, { opacity: 1, scale: 1, duration: .4, stagger: .03, ease: 'back.out(2)' }, .35);
        }
      });
    });

    /* how we work: each big number fills with colour as it reaches the middle */
    $$('[data-ab-step]').forEach(function (st) {
      var bits = $$('.ab-step-no, h3, p', st);
      gsap.set(bits, { opacity: 0, y: 30 });
      ST.create({
        trigger: st, start: 'top 82%', once: true,
        onEnter: function () { gsap.to(bits, { opacity: 1, y: 0, duration: .8, stagger: .1, ease: 'power3.out' }); }
      });
      ST.create({ trigger: st, start: 'top 62%', onEnter: function () { st.classList.add('on'); }, onLeaveBack: function () { st.classList.remove('on'); } });
    });
  })();

  /* =================================================================
     7. CONTACT
     ================================================================= */
  (function () {
    if (!body.classList.contains('ip-contact')) return;
    var card = $('[data-ct-card]');
    if (card) {
      var fields = $$('.field, .file-drop, .btn, .form-note', card);
      gsap.set(card, { opacity: 0, y: 60, rotation: 3, transformOrigin: '100% 100%' });
      gsap.set(fields, { opacity: 0, y: 14 });
      heroTl.to(card, { opacity: 1, y: 0, rotation: 0, duration: 1.1, ease: 'power4.out' }, .2)
        .to(fields, { opacity: 1, y: 0, duration: .5, stagger: .05, ease: 'power3.out' }, .6);
    }
    var rows = $$('.ct-row');
    if (rows.length) {
      gsap.set(rows, { opacity: 0, x: -24 });
      heroTl.to(rows, { opacity: 1, x: 0, duration: .6, stagger: .07, ease: 'power3.out' }, .5);
    }
    var frame = $('[data-ct-map]');
    if (frame) {
      var pin = $('.ct-pin', frame);
      gsap.set(frame, { opacity: 0, y: 50, rotation: -2 });
      if (pin) gsap.set(pin, { y: -160, opacity: 0 });
      ST.create({
        trigger: frame, start: 'top 82%', once: true,
        onEnter: function () {
          var tl = gsap.timeline().to(frame, { opacity: 1, y: 0, rotation: 0, duration: 1, ease: 'power4.out' });
          if (pin) tl.to(pin, { y: 0, opacity: 1, duration: .9, ease: 'bounce.out' }, .45);
        }
      });
    }
  })();

  /* =================================================================
     8. CAREERS
     ================================================================= */
  (function () {
    if (!body.classList.contains('ip-careers')) return;
    var badge = $('[data-cr-badge]');
    if (badge) {
      gsap.set(badge, { yPercent: -120, rotation: -28, opacity: 0 });
      heroTl.to(badge, { yPercent: 0, opacity: 1, duration: .7, ease: 'power3.in' }, .15)
        .to(badge, { rotation: 0, duration: 2.2, ease: 'elastic.out(1,.28)' }, '>-.05')
        .add(function () {
          gsap.fromTo(badge, { rotation: -2.2 }, { rotation: 2.2, duration: 2.4, ease: 'sine.inOut', yoyo: true, repeat: -1 });
        });
      /* it turns a little towards the pointer */
      var card = $('.cr-card', badge), wrap = badge.parentNode;
      if (card && window.matchMedia('(hover:hover)').matches) {
        var ry = gsap.quickTo(card, 'rotationY', { duration: .6, ease: 'power3.out' });
        wrap.addEventListener('pointermove', function (e) {
          var r = wrap.getBoundingClientRect();
          ry(((e.clientX - r.left) / r.width - .5) * 26);
        });
        wrap.addEventListener('pointerleave', function () { ry(0); });
      }
    }
    var steps = $('[data-cr-steps]');
    if (steps) {
      var line = $('.cr-line i', steps), items = $$('.cr-step', steps);
      if (line) gsap.set(line, { scaleX: 0 });
      ST.create({
        trigger: steps, start: 'top 78%', end: 'bottom 52%', scrub: true,
        onUpdate: function (st) {
          if (line) gsap.set(line, { scaleX: st.progress });
          items.forEach(function (it, i) { it.classList.toggle('on', st.progress >= i / items.length + .02 || st.progress > .98); });
        }
      });
    }
    var perks = $$('.cr-perk');
    if (perks.length) {
      gsap.set(perks, { opacity: 0, y: 40, rotation: function (i) { return i % 2 ? 2 : -2; } });
      ST.batch(perks, { start: 'top 88%', once: true, onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, rotation: 0, duration: .8, stagger: .08, ease: 'power3.out' }); } });
    }
  })();

  /* play the hero once the page intro has lifted */
  ready(function () { heroTl.play(); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(refresh);
  window.addEventListener('load', refresh);
})();
