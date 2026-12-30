/* =====================================================================
   Hashtag Media — home-flow.js  (homepage only, loads after home.js)
   1. page colour flows from section to section
   2. HASHTAG letters drop in
   3. What we do — sideways scroll, letters fall into place
   4. Google search window  ·  5. Meta phone feed
   6. Dive in  ·  7. Work ring  ·  8. Rope back-to-top guy
   9. How we work — sideways, step by step  ·  10. Insta phone tilt + pings
   ===================================================================== */
(function () {
  'use strict';
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var html = document.documentElement;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var pad = function (n) { return String(n).padStart(2, '0'); };
  var rnd = function (a, b) { return a + Math.random() * (b - a); };
  if (!gsap || !ST) return;

  /* =================================================================
     1. COLOUR FLOW — the page background eases into each section's colour
     ================================================================= */
  var TONES = { night: '#161029', ink: '#0f0b19', paper: '#f1ece3', violet: '#5233ee', lilac: '#e7e1fb' };
  var toned = $$('[data-tone]');
  if (toned.length) {
    html.classList.add('fl-on');
    var curTone = '';
    var setTone = function (t) {
      if (t === curTone || !TONES[t]) return;
      curTone = t; document.body.style.backgroundColor = TONES[t]; document.body.setAttribute('data-flow', t);
    };
    setTone(toned[0].getAttribute('data-tone'));
    // whichever section sits on the line 55% down the screen sets the colour.
    // Measured on every scroll (both directions), so pinned sections and fast
    // jumps (rope, menu links) can never leave the old colour behind.
    var toneTick = false;
    var pickTone = function () {
      toneTick = false;
      var line = window.innerHeight * .55, pick = toned[0];
      // the last section that starts above the line (in the footer: the last one)
      for (var i = 0; i < toned.length; i++) {
        if (toned[i].getBoundingClientRect().top <= line) pick = toned[i]; else break;
      }
      setTone(pick.getAttribute('data-tone'));
    };
    var queueTone = function () { if (!toneTick) { toneTick = true; requestAnimationFrame(pickTone); } };
    window.addEventListener('scroll', queueTone, { passive: true });
    window.addEventListener('resize', queueTone);
    ST.addEventListener('refresh', queueTone);
    ST.addEventListener('scrollEnd', queueTone);
    // safety net: a pin refresh that lands right after a big jump can skip the
    // scroll event, so check once a second as well (only ~15 cheap measurements)
    setInterval(queueTone, 1000);
    pickTone();
  }

  /* =================================================================
     0. HERO INTRO — on phones show the first lines, then "Read more"
     ================================================================= */
  var hSub = $('.hero-sub'), hMore = $('.hero-more');
  if (hSub && hMore) {
    hSub.classList.add('is-clamp');
    hMore.hidden = false;
    // only show the button when the text is really cut off
    var checkMore = function () {
      var cut = hSub.classList.contains('is-open') || hSub.scrollHeight > hSub.clientHeight + 2;
      hMore.classList.toggle('is-on', cut && window.matchMedia('(max-width: 600px)').matches);
    };
    checkMore(); window.addEventListener('resize', checkMore);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(checkMore);
    hMore.addEventListener('click', function () {
      var open = hSub.classList.toggle('is-open');
      hMore.textContent = open ? 'Show less' : 'Read more';
      hMore.setAttribute('aria-expanded', open ? 'true' : 'false');
      ST.refresh();
    });
  }

  /* =================================================================
     2. HASHTAG — one letter at a time drops and bounces into place
     ================================================================= */
  var hx = $('[data-hx]');
  if (hx && !reduce) {
    var hl = $$('.hx-l', hx), hph = $('.hx-phone', hx), hheart = $('.hx-heart', hx);
    var htl = gsap.timeline({ defaults: { ease: 'none' } });
    hl.forEach(function (l, i) {
      var at = (i < 4 ? i : i + 1) * .11;          // a gap after HASH for the phone
      htl.fromTo(l, { yPercent: -175, rotation: rnd(-32, 32), opacity: 0 },
        { yPercent: 0, rotation: 0, opacity: 1, duration: .3, ease: 'bounce.out' }, at);
    });
    htl.fromTo(hph, { scale: 0, rotation: -50 }, { scale: 1, rotation: -7, duration: .28, ease: 'back.out(2.2)' }, .44)
      .fromTo(hheart, { scale: 0, rotation: -60 }, { scale: 1, rotation: 7, duration: .2, ease: 'back.out(3)' }, .62)
      .fromTo($('.hx-chip', hx), { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: .2 }, 0)
      .fromTo($$('.hx-says span, .hx-note', hx), { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: .22, stagger: .06 }, .7)
      .to({}, { duration: .2 });
    // laptops: pinned. Phones/tablets: no pin (it left a screen of empty space) — the word builds as it scrolls past
    gsap.matchMedia().add({ wide: '(min-width: 900px)', narrow: '(max-width: 899px)' }, function (ctx) {
      if (ctx.conditions.wide) {
        ST.create({ trigger: hx, start: 'top top', end: '+=70%', pin: '.hx-pin', anticipatePin: 1 });
        ST.create({ trigger: hx, start: 'top 62%', end: function () { return '+=' + Math.round(window.innerHeight * 1.32); }, scrub: .6, animation: htl, invalidateOnRefresh: true });
      } else {
        ST.create({ trigger: hx, start: 'top 90%', end: 'bottom 60%', scrub: .6, animation: htl, invalidateOnRefresh: true });
      }
    });
  }

  /* =================================================================
     2b. TWO TEAMS — the cards slide together, the "#" badge ties them
     ================================================================= */
  var tt = $('[data-tt]');
  if (tt && !reduce) {
    var ttCards = $$('[data-tt-card]', tt), ttKnot = $('[data-tt-knot]', tt);
    gsap.fromTo($$('.tt-w', tt), { yPercent: 70, opacity: 0 }, {
      yPercent: 0, opacity: 1, duration: .9, stagger: .12, ease: 'power3.out',
      scrollTrigger: { trigger: tt, start: 'top 78%', once: true }
    });
    var ttMM = gsap.matchMedia();
    ttMM.add('(min-width: 761px)', function () {
      gsap.timeline({ defaults: { ease: 'power2.out' }, scrollTrigger: { trigger: $('.tt-grid', tt), start: 'top 95%', end: 'top 40%', scrub: .8 } })
        .fromTo(ttCards[0], { xPercent: -12, y: 50, rotation: -5 }, { xPercent: 0, y: 0, rotation: 0, duration: 1 }, 0)
        .fromTo(ttCards[1], { xPercent: 12, y: 50, rotation: 5 }, { xPercent: 0, y: 0, rotation: 0, duration: 1 }, 0)
        .fromTo(ttKnot, { scale: 0, rotation: -140 }, { scale: 1, rotation: 0, duration: .45, ease: 'back.out(2)' }, .6);
    });
    ttMM.add('(max-width: 760px)', function () {
      ttCards.forEach(function (c, i) {
        gsap.fromTo(c, { y: 60, rotation: i ? 3 : -3 }, { y: 0, rotation: 0, ease: 'power2.out', scrollTrigger: { trigger: c, start: 'top 98%', end: 'top 60%', scrub: .6 } });
      });
      gsap.fromTo(ttKnot, { scale: 0, rotation: -140 }, { scale: 1, rotation: 0, ease: 'back.out(2)', scrollTrigger: { trigger: ttKnot, start: 'top 95%', end: 'top 70%', scrub: .6 } });
    });
  }

  /* =================================================================
     3. WHAT WE DO — pinned; the track slides left, letters fall in
     ================================================================= */
  var wd = $('[data-wd]');
  if (wd && !reduce) {
    var track = $('[data-wd-track]', wd), items = $$('[data-wd-item]', wd);
    var numEl = $('[data-wd-num]', wd), barEl = $('[data-wd-bar]', wd);
    var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
    // phones/tablets: each word fills the screen, so its letters must finish landing sooner
    var wdNarrow = window.matchMedia('(max-width: 899px)');
    // phones/tablets: each word fills the screen, so its letters must finish landing sooner
    var wdNarrow = window.matchMedia('(max-width: 899px)');
    var hTween = gsap.to(track, {
      x: function () { return -dist(); }, ease: 'none',
      scrollTrigger: {
        trigger: wd, start: 'top top', end: function () { return '+=' + dist(); },
        pin: '.wd-pin', scrub: .8, invalidateOnRefresh: true, anticipatePin: 1,
        onUpdate: function (self) { if (barEl) gsap.set(barEl, { scaleX: self.progress }); }
      }
    });
    items.forEach(function (it, k) {
      $$('.wd-l', it).forEach(function (l, j) {
        var dir = j % 2 ? 1 : -1;
        gsap.fromTo(l, { yPercent: dir * rnd(90, 190), rotation: rnd(-40, 40), opacity: 0 }, {
          yPercent: 0, rotation: 0, opacity: 1, ease: 'back.out(1.6)',
          scrollTrigger: {
            trigger: l, containerAnimation: hTween, scrub: true,
            start: function () { return wdNarrow.matches ? 'left 118%' : 'left 100%'; },
            end: function () { return wdNarrow.matches ? 'left 76%' : 'left 58%'; }
          }
        });
      });
      gsap.fromTo($('.wd-pic', it), { scale: .3, opacity: 0, rotation: k % 2 ? 30 : -30 }, {
        scale: 1, opacity: 1, rotation: k % 2 ? -5 : 5, ease: 'back.out(1.8)',
        scrollTrigger: { trigger: it, containerAnimation: hTween, start: 'left 80%', end: 'left 45%', scrub: true }
      });
      gsap.fromTo($('.wd-body', it), { x: 90, opacity: 0 }, {
        x: 0, opacity: 1, ease: 'power2.out',
        scrollTrigger: { trigger: it, containerAnimation: hTween, start: 'left 85%', end: 'left 50%', scrub: true }
      });
      ST.create({
        trigger: it, containerAnimation: hTween, start: 'left 55%', end: 'right 55%',
        onToggle: function (self) { if (self.isActive && numEl) numEl.textContent = pad(k + 1); },
        onLeaveBack: function () { if (k === 0 && numEl) numEl.textContent = '00'; }
      });
    });
  }

  /* =================================================================
     4. GOOGLE — the query types itself, "your brand" climbs to #1
     ================================================================= */
  var gg = $('[data-gg]');
  if (gg) {
    var typeEl = $('[data-gg-type]', gg), query = typeEl ? typeEl.getAttribute('data-gg-type') : '';
    var res = $('[data-gg-res]', gg), me = $('.gg-r.me', gg), others = $$('.gg-r:not(.me)', gg);
    var glabel = $('.gg-label', gg), pops = $$('.gg-pop', gg);
    gsap.set(glabel, { xPercent: -50, x: 0 });
    if (reduce) {
      if (res && me) res.insertBefore(me, res.firstChild);
      if (typeEl) typeEl.textContent = query;
    } else if (me && others.length) {
      var climb = function () { return me.offsetTop - others[0].offsetTop; };
      var drop = function () { return me.offsetHeight + 16; };
      var gtl = gsap.timeline({ paused: true, repeat: -1, repeatDelay: 1.2 });
      var typed = { n: 0 };
      gtl.set(others.concat(me), { y: 0 })
        .set(glabel, { scale: 0, opacity: 0 })
        .set(pops, { scale: 0, opacity: 0 })
        .set(typed, { n: 0 })
        .to(typed, { n: query.length, duration: query.length * .055, ease: 'none', onUpdate: function () { typeEl.textContent = query.slice(0, Math.round(typed.n)); } })
        .to(others, { y: drop, duration: 1, ease: 'power3.inOut' }, '+=.4')
        .to(me, { y: function () { return -climb(); }, duration: 1, ease: 'power3.inOut' }, '<')
        .to(glabel, { scale: 1, opacity: 1, duration: .45, ease: 'back.out(2.4)' }, '-=.15')
        .to(pops[0] || {}, { scale: 1, opacity: 1, duration: .45, ease: 'back.out(2)' }, '+=.35')
        .to(pops[1] || {}, { scale: 1, opacity: 1, duration: .45, ease: 'back.out(2)' }, '+=.5')
        .to({}, { duration: 3.2 })
        .to([glabel].concat(pops), { opacity: 0, duration: .3 })
        .to(others.concat(me), { y: 0, duration: .5, ease: 'power2.inOut' })
        .add(function () { typeEl.textContent = ''; });
      window.addEventListener('resize', function () { gtl.invalidate(); });
      ST.create({ trigger: $('[data-gg-stage]', gg), start: 'top 80%', end: 'bottom top', onToggle: function (self) { self.isActive ? gtl.play() : gtl.pause(); } });
    }
  }

  /* big headings + list rows on both ad sections */
  if (!reduce) $$('.ad').forEach(function (ad) {
    gsap.from($$('[data-ad-line]', ad), { yPercent: 50, opacity: 0, duration: .9, ease: 'power3.out', stagger: .12, scrollTrigger: { trigger: ad, start: 'top 72%', once: true } });
    var rows = $$('[data-ad-row]', ad);
    if (rows.length) gsap.from(rows, { x: -30, opacity: 0, duration: .6, ease: 'power2.out', stagger: .08, scrollTrigger: { trigger: rows[0], start: 'top 85%', once: true } });
  });

  /* =================================================================
     5. META — phone drifts, likes float up, bubble + sticker pop
     ================================================================= */
  var mt = $('[data-mt]');
  if (mt && !reduce) {
    var stage = $('[data-mt-stage]', mt), phone = $('[data-mt-phone]', mt), hearts = $('[data-mt-hearts]', mt);
    gsap.fromTo(phone, { y: 70, rotation: 9 }, { y: -50, rotation: 3, ease: 'none', scrollTrigger: { trigger: stage, start: 'top bottom', end: 'bottom top', scrub: 1 } });
    gsap.from($('.mt-bubble', mt), { scale: 0, rotation: -30, duration: .7, ease: 'back.out(2)', scrollTrigger: { trigger: stage, start: 'top 65%', once: true } });
    gsap.from($('.mt-sticker', mt), { scale: 0, rotation: 90, duration: .8, ease: 'back.out(2)', delay: .25, scrollTrigger: { trigger: stage, start: 'top 65%', once: true } });
    var heartSvg = ($('.mt-act svg', mt) || {}).outerHTML || '';
    var mtOn = false;
    ST.create({ trigger: stage, start: 'top bottom', end: 'bottom top', onToggle: function (self) { mtOn = self.isActive; } });
    setInterval(function () {
      if (!mtOn || document.hidden || !hearts || !heartSvg) return;
      var h = document.createElement('span'); h.innerHTML = heartSvg;
      h.style.left = rnd(55, 85) + '%';
      hearts.appendChild(h);
      gsap.timeline({ onComplete: function () { if (h.parentNode) h.parentNode.removeChild(h); } })
        .fromTo(h, { scale: 0, y: 0, x: 0, opacity: 1 }, { scale: rnd(.7, 1.15), duration: .35, ease: 'back.out(3)' })
        .to(h, { y: -rnd(180, 300), x: rnd(-40, 30), rotation: rnd(-25, 25), duration: 2, ease: 'power1.out' }, 0)
        .to(h, { opacity: 0, duration: .8 }, 1.2);
    }, 850);
  }

  /* =================================================================
     6. DIVE IN — letters rise, hold, then dive down out of sight
     ================================================================= */
  /* one timeline on one trigger: the section is tall and its inner screen is CSS-sticky,
     so nothing jumps when it starts or ends; scrub 1.2 smooths out fast scrolling */
  var dv = $('[data-dv]');
  if (dv && !reduce) {
    var dl = $$('.dv-l > span', dv), dsub = $('.dv-sub', dv), dword = $('.dv-word', dv);
    // laptops: a tall section with a sticky screen. Phones/tablets: no tall screen (it left a lot of empty space),
    // the letters rise as the words come up the screen and dive away as they leave
    gsap.matchMedia().add({ wide: '(min-width: 900px)', narrow: '(max-width: 899px)' }, function (ctx) {
      var wide = ctx.conditions.wide;
      dv.classList.toggle('is-sticky', wide);
      gsap.set(dl, { yPercent: 112, force3D: true });
      gsap.set(dsub, { y: 36, opacity: 0 });
      var dtl = gsap.timeline({ defaults: { ease: 'none' } });
      dtl.to(dl, { yPercent: 0, duration: .3, stagger: .03, ease: 'power3.out' }, 0)
        .to(dsub, { y: 0, opacity: 1, duration: .2, ease: 'power2.out' }, .2)
        .fromTo(dword, { scale: 1 }, { scale: 1.05, duration: .4, ease: 'sine.inOut' }, .3)
        .to(dsub, { y: 36, opacity: 0, duration: .18, ease: 'power1.in' }, .64)
        .to(dl, { yPercent: 112, duration: .3, stagger: .03, ease: 'power2.in' }, .68);
      ST.create(wide
        ? { trigger: dv, start: 'top 70%', end: 'bottom bottom', scrub: 1.2, animation: dtl }
        : { trigger: dv, start: 'top 88%', end: 'bottom 12%', scrub: .8, animation: dtl });
      return function () { dv.classList.remove('is-sticky'); };
    });
  }

  /* =================================================================
     7. SELECTED WORK — the card ring spins as you scroll (pinned)
     ================================================================= */
  var ringEl = $('[data-ring]');
  if (ringEl) {
    var rcards = $$('.wk-card', ringEl), RN = rcards.length, rstep = 360 / RN, rcur = -1;
    var rnum = $('[data-case-num]'), rbar = $('[data-case-bar]'), ciImg = $('[data-ci-img]'), ciT = $('[data-ci-title]'), ciS = $('[data-ci-sub]'), ciBox = $('.wk-info');
    var setFront = function (i) {
      if (i === rcur) return; rcur = i;
      if (rnum) rnum.textContent = pad(i + 1);
      if (rbar) rbar.style.width = ((i + 1) / RN * 100) + '%';
      var c = rcards[i];
      if (ciImg) ciImg.src = c.getAttribute('data-img');
      if (ciT) ciT.textContent = c.getAttribute('data-title');
      if (ciS) ciS.textContent = c.getAttribute('data-sub');
      if (ciBox && !reduce) gsap.fromTo(ciBox, { y: 8 }, { y: 0, duration: .35, ease: 'power2.out' });
    };
    var ring = { r: 0 };
    var renderRing = function () {
      gsap.set(ringEl, { rotationY: ring.r });
      rcards.forEach(function (c, i) {
        var a = (((i * rstep + ring.r) % 360) + 540) % 360 - 180, f = Math.cos(a / 57.3);
        c.style.opacity = (.16 + .84 * Math.max(0, (f + .25) / 1.25)).toFixed(3);
        c.style.filter = f > .92 ? '' : 'brightness(' + (.42 + .52 * Math.max(0, f)).toFixed(2) + ')';
      });
      setFront(((Math.round(-ring.r / rstep) % RN) + RN) % RN);
    };
    renderRing();

    /* keep the ring clear of the heading (and of the info pill at the bottom):
       the ring sits in the space left between them and its cards shrink until they fit */
    var wkPin = $('#cases .wk-pin'), wkHead = $('#cases .wk-head'), wkWrap = $('#cases .wk-ring-wrap'), wkEm = $('#cases .wk-title em');
    var fitRing = function () {
      if (!wkPin || !wkHead || !wkWrap) return;
      ringEl.style.removeProperty('--w');
      var base = ringEl.offsetWidth, H = wkPin.clientHeight;
      var drop = wkEm ? Math.round(parseFloat(getComputedStyle(wkEm).fontSize) * .2) : 12;   // room for the g / p tails
      var top = wkHead.offsetTop + wkHead.offsetHeight + drop + 14;
      var bot = ciBox && ciBox.offsetParent ? H - ciBox.offsetTop + 14 : 24;
      wkWrap.style.top = top + 'px';
      wkWrap.style.bottom = bot + 'px';
      wkPin.classList.add('wk-fit');
      var w = base;
      for (var k = 0; k < 8; k++) {
        ringEl.style.setProperty('--w', w + 'px');
        var pr = wkPin.getBoundingClientRect(), lo = 1e9, hi = -1e9;
        rcards.forEach(function (c) {
          if (+c.style.opacity < .3) return;
          var r = c.getBoundingClientRect();
          if (r.width < 2) return;
          lo = Math.min(lo, r.top - pr.top); hi = Math.max(hi, r.bottom - pr.top);
        });
        var over = Math.max(top - lo, hi - (H - bot));
        if (over <= 0 || w <= 170 || hi <= lo) break;
        w = Math.max(170, Math.floor(w * (1 - Math.min(.35, (over * 2 + 6) / (hi - lo)))));
      }
      // phones/tablets: the cards sit close under the heading (a quarter of the spare room above them, the rest below)
      if (window.matchMedia('(max-width: 899px)').matches && hi > lo) {
        var spare = (H - bot) - top - (hi - lo);
        if (spare > 30) wkWrap.style.bottom = (bot + Math.round(spare * .6)) + 'px';
      }
    };
    fitRing();
    var fitT;
    window.addEventListener('resize', function () { clearTimeout(fitT); fitT = setTimeout(fitRing, 120); });
    // measure again once GSAP has resized the pinned screen, so a resize can't leave the cards sized for the old height
    ST.addEventListener('refresh', fitRing);
    // and whenever the heading or the screen changes size (late fonts, phone toolbar, rotating the phone)
    if (window.ResizeObserver && wkHead && wkPin) {
      var fitRO = new ResizeObserver(function () { clearTimeout(fitT); fitT = setTimeout(fitRing, 80); });
      fitRO.observe(wkHead); fitRO.observe(wkPin);
    }
    window.addEventListener('load', fitRing);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitRing);

    if (!reduce) {
      var ringTween = gsap.to(ring, {
        r: -rstep * (RN - 1), ease: 'none', onUpdate: renderRing,
        scrollTrigger: {
          trigger: '#cases', start: 'top top', end: function () { return '+=' + Math.round(window.innerHeight * 2.6); },
          pin: '.wk-pin', scrub: .9, anticipatePin: 1,
          snap: { snapTo: 1 / (RN - 1), directional: false, inertia: false, delay: .12, duration: { min: .2, max: .6 }, ease: 'power2.inOut' }
        }
      });
      rcards.forEach(function (c, i) {
        c.addEventListener('click', function () { var st = ringTween.scrollTrigger; HM.scrollTo(st.start + (st.end - st.start) * (i / (RN - 1)) + 1, { duration: 1.2 }); });
      });
      gsap.from($$('.wk-title > *'), { yPercent: 60, opacity: 0, duration: .9, stagger: .12, ease: 'power3.out', scrollTrigger: { trigger: '#cases', start: 'top 70%', once: true } });
    } else {
      rcards.forEach(function (c, i) { c.addEventListener('click', function () { ring.r = -i * rstep; renderRing(); }); });
    }
  }

  /* =================================================================
     8. ROPE GUY — shows up once you've scrolled; tap him and he pulls
        the rope while the page rides back up to the top
     ================================================================= */
  var rope = $('[data-rope]');
  if (rope) {
    var ropeIn = false, busy = false;
    var showRope = function (on) { if (on === ropeIn) return; ropeIn = on; rope.classList.toggle('is-in', on); };
    var ropeTick = false;
    var checkRope = function () { ropeTick = false; if (!busy) showRope((window.scrollY || html.scrollTop) > window.innerHeight * 1.2); };
    window.addEventListener('scroll', function () { if (!ropeTick) { ropeTick = true; requestAnimationFrame(checkRope); } }, { passive: true });
    checkRope();
    var arms = $('.rp-arms', rope), bodyG = $('.rp-body', rope), wheel = $('.rp-wheel', rope), twist = $('.rp-twist', rope), badge = $('.rp-badge', rope);
    rope.addEventListener('click', function () {
      if (busy) return;
      busy = true; rope.classList.add('is-pulling');
      var y0 = window.scrollY || html.scrollTop;
      var dur = reduce ? .01 : Math.min(2.6, Math.max(1.3, y0 / 3500));
      if (!reduce) {
        var n = Math.max(3, Math.round(dur / .42)), d = dur / n;
        var tl = gsap.timeline();
        for (var i = 0; i < n; i++) {
          // hands slide down the rope, knees dip — hands never leave the rope
          tl.to(arms, { y: 11, duration: d * .55, ease: 'power2.in' }, i * d)
            .to(bodyG, { scaleY: .965, svgOrigin: '94 291', duration: d * .55, ease: 'power2.in' }, i * d)
            .to(arms, { y: 0, duration: d * .45, ease: 'power2.out' }, i * d + d * .55)
            .to(bodyG, { scaleY: 1, svgOrigin: '94 291', duration: d * .45, ease: 'power2.out' }, i * d + d * .55);
        }
        tl.to(twist, { strokeDashoffset: -170, duration: dur, ease: 'none' }, 0)
          .to(wheel, { rotation: 560, svgOrigin: '60 26', duration: dur, ease: 'none' }, 0)
          .to(badge, { y: -94, duration: dur, ease: 'power1.inOut' }, 0)
          .to(bodyG, { scaleY: 1, svgOrigin: '94 291', duration: .3 }, dur);
      }
      // even pace (no fast start), so the page rises in time with his pulls
      var inOut = function (k) { return k < .5 ? 2 * k * k : 1 - Math.pow(-2 * k + 2, 2) / 2; };
      if (HM.lenis) HM.lenis.scrollTo(0, { duration: dur, easing: inOut, force: true });
      else if (HM.scrollTo) HM.scrollTo(0, { duration: dur });
      else window.scrollTo({ top: 0, behavior: 'smooth' });
      setTimeout(function () {
        rope.classList.remove('is-pulling');
        showRope(false);
        setTimeout(function () { gsap.set(badge, { y: 0 }); gsap.set(twist, { strokeDashoffset: 0 }); busy = false; }, 800);
      }, dur * 1000 + 250);
    });
  }

  /* =================================================================
     9. HOW WE WORK — pinned like "What we do"; each step slides in,
        its ring spins in, letters drop, the dashed arrow draws itself
     ================================================================= */
  var hw = $('[data-hw]');
  if (hw && !reduce) {
    var hwTrack = $('[data-hw-track]', hw), hwSteps = $$('[data-hw-step]', hw);
    var hwNum = $('[data-hw-num]', hw), hwBar = $('[data-hw-bar]', hw);
    var hwDist = function () { return Math.max(0, hwTrack.scrollWidth - window.innerWidth); };
    var hwTween = gsap.to(hwTrack, {
      x: function () { return -hwDist(); }, ease: 'none',
      scrollTrigger: {
        trigger: hw, start: 'top top', end: function () { return '+=' + hwDist(); },
        pin: '.hw-pin', scrub: .8, invalidateOnRefresh: true, anticipatePin: 1,
        onUpdate: function (self) { if (hwBar) gsap.set(hwBar, { scaleX: self.progress }); }
      }
    });
    var inTrack = function (trigger, s, e) { return { trigger: trigger, containerAnimation: hwTween, start: s, end: e, scrub: true }; };
    hwSteps.forEach(function (st, k) {
      gsap.fromTo($('.hw-ring', st), { scale: .2, rotation: k % 2 ? 140 : -140, opacity: 0 },
        { scale: 1, rotation: 0, opacity: 1, ease: 'back.out(1.6)', scrollTrigger: inTrack(st, 'left 100%', 'left 62%') });
      $$('.hw-l', st).forEach(function (l, j) {
        gsap.fromTo(l, { yPercent: (j % 2 ? 1 : -1) * rnd(90, 170), rotation: rnd(-35, 35), opacity: 0 },
          { yPercent: 0, rotation: 0, opacity: 1, ease: 'back.out(1.6)', scrollTrigger: inTrack(l, 'left 100%', 'left 64%') });
      });
      gsap.fromTo($$('.hw-tag, .hw-d', st), { x: 70, opacity: 0 },
        { x: 0, opacity: 1, ease: 'power2.out', stagger: .15, scrollTrigger: inTrack(st, 'left 88%', 'left 52%') });
      ST.create({
        trigger: st, containerAnimation: hwTween, start: 'left 60%', end: 'right 60%',
        onToggle: function (self) { if (self.isActive && hwNum) hwNum.textContent = pad(k + 1); },
        onLeaveBack: function () { if (k === 0 && hwNum) hwNum.textContent = '00'; }
      });
    });
    $$('.hw-link', hw).forEach(function (svg) {
      var m = $('[data-hw-mask]', svg), head = $('.hw-head', svg);
      if (!m) return;
      var len = m.getTotalLength();
      gsap.set(m, { strokeDasharray: len, strokeDashoffset: len });
      gsap.timeline({ scrollTrigger: inTrack(svg, 'left 92%', 'left 58%') })
        .to(m, { strokeDashoffset: 0, ease: 'none', duration: 1 })
        .fromTo(head, { opacity: 0 }, { opacity: 1, duration: .2 }, .82);
    });
    var hwEnd = $('.hw-end', hw);
    if (hwEnd) gsap.fromTo(hwEnd.children, { y: 40, opacity: 0 },
      { y: 0, opacity: 1, ease: 'power2.out', stagger: .15, scrollTrigger: inTrack(hwEnd, 'left 95%', 'left 62%') });
  }

  /* =================================================================
     10. INSTA PHONE — tilts toward the mouse; little notifications
         drop in at the top of the screen while it's on screen
     ================================================================= */
  var fam = $('[data-fam]');
  if (fam && !reduce) {
    var tilt = $('.fam-tilt', fam);
    if (tilt && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      gsap.set(tilt, { transformPerspective: 1000 });
      var tiltX = gsap.quickTo(tilt, 'rotationX', { duration: .7, ease: 'power3.out' });
      var tiltY = gsap.quickTo(tilt, 'rotationY', { duration: .7, ease: 'power3.out' });
      fam.addEventListener('pointermove', function (e) {
        var r = tilt.getBoundingClientRect();
        var dx = (e.clientX - (r.left + r.width / 2)) / window.innerWidth;
        var dy = (e.clientY - (r.top + r.height / 2)) / window.innerHeight;
        tiltY(gsap.utils.clamp(-14, 14, dx * 30)); tiltX(gsap.utils.clamp(-10, 10, -dy * 22));
      });
      fam.addEventListener('pointerleave', function () { tiltX(0); tiltY(0); });
    }
    var toast = $('[data-fam-toast]', fam), msgEl = toast && $('[data-fam-msg]', toast);
    if (msgEl && 'IntersectionObserver' in window) {
      var msgs = toast.getAttribute('data-fam-toast').split('|'), mi = 0, pingT = null, hideT = null;
      var ping = function () {
        msgEl.textContent = msgs[mi++ % msgs.length];
        toast.classList.add('on');
        clearTimeout(hideT); hideT = setTimeout(function () { toast.classList.remove('on'); }, 2800);
      };
      new IntersectionObserver(function (en) {
        if (en[0].isIntersecting && !pingT) { hideT = setTimeout(ping, 1200); pingT = setInterval(ping, 4600); }
        else if (!en[0].isIntersecting && pingT) { clearInterval(pingT); pingT = null; clearTimeout(hideT); toast.classList.remove('on'); }
      }, { threshold: .3 }).observe(fam);
    }
  }

  /* pins were added after home.js made its own — put everything back in page order */
  var resort = function () { if (ST.sort) ST.sort(); ST.refresh(); };
  resort();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(resort);
  window.addEventListener('load', resort);
})();
