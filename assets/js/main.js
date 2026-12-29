/* Hashtag Media — site interactions (no dependencies) */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* Header shrink */
  var header = $('.site-header');
  var onScroll = function () { if (header) header.classList.toggle('is-scrolled', window.scrollY > 20); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* Mobile menu */
  var mm = $('#mobile-menu'), burger = $('.burger');
  function openMenu() { mm.hidden = false; burger.setAttribute('aria-expanded', 'true'); document.body.style.overflow = 'hidden'; var c = $('.mm-close', mm); if (c) c.focus(); }
  function closeMenu() { mm.hidden = true; burger.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; burger.focus(); }
  if (mm && burger) {
    burger.addEventListener('click', openMenu);
    $('.mm-close', mm).addEventListener('click', closeMenu);
    mm.addEventListener('click', function (e) { if (e.target === mm) closeMenu(); });
    $$('a', mm).forEach(function (a) { a.addEventListener('click', function () { if (!mm.hidden) closeMenu(); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !mm.hidden) closeMenu(); });
  }

  /* Reveal on scroll */
  var revealEls = $$('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealEls.forEach(function (el, i) { el.style.transitionDelay = (Math.min(i % 6, 5) * 60) + 'ms'; io.observe(el); });
  } else { revealEls.forEach(function (el) { el.classList.add('in'); }); }

  /* Subtle 3D tilt (desktop only) */
  if (finePointer && !reduce) {
    $$('.tilt').forEach(function (el) {
      var raf = null;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        if (raf) cancelAnimationFrame(raf);
        raf = requestAnimationFrame(function () {
          el.style.transitionDelay = '0ms';
          el.style.transform = 'perspective(900px) rotateX(' + (-y * 6).toFixed(2) + 'deg) rotateY(' + (x * 7).toFixed(2) + 'deg) translateY(-4px)';
        });
      });
      el.addEventListener('pointerleave', function () { if (raf) cancelAnimationFrame(raf); el.style.transform = ''; });
    });
  }

  /* Counters */
  var counters = $$('[data-count]');
  if (counters.length && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, end = parseFloat(el.getAttribute('data-count')), dec = parseInt(el.getAttribute('data-dec') || '0', 10), suf = el.getAttribute('data-suffix') || '';
        cio.unobserve(el);
        if (reduce) { el.textContent = end.toFixed(dec) + suf; return; }
        var t0 = null, dur = 1400;
        (function step(t) {
          if (!t0) t0 = t;
          var p = Math.min((t - t0) / dur, 1), v = end * (1 - Math.pow(1 - p, 3));
          el.textContent = v.toFixed(dec) + suf;
          if (p < 1) requestAnimationFrame(step);
        })(performance.now());
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { cio.observe(c); });
  }

  /* Generic tabs */
  $$('[data-tabs]').forEach(function (wrap) {
    var tabs = $$('.tab', wrap);
    tabs.forEach(function (t) {
      t.addEventListener('click', function () {
        tabs.forEach(function (x) { x.classList.toggle('is-active', x === t); x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
        var root = wrap.parentElement;
        $$('.tab-panel', root).forEach(function (p) {
          var show = p.getAttribute('data-panel') === t.getAttribute('data-tab');
          p.hidden = !show;
          if (show) $$('.reveal', p).forEach(function (r) { r.classList.add('in'); });
        });
      });
    });
  });

  /* Services hub: filter + search */
  var grid = $('#svc-grid');
  if (grid) {
    var cards = $$('.svc-card', grid), input = $('#svc-search'), countEl = $('#svc-count'), emptyEl = $('#svc-empty');
    var ftabs = $$('.ftab'), current = 'all';
    var params = new URLSearchParams(location.search);
    if (params.get('filter')) current = params.get('filter');
    if (params.get('q') && input) input.value = params.get('q');
    function apply() {
      var q = (input ? input.value : '').trim().toLowerCase(), n = 0;
      cards.forEach(function (c) {
        var okF = current === 'all' || c.getAttribute('data-filter') === current || c.getAttribute('data-team') === current;
        var okQ = !q || c.getAttribute('data-search').indexOf(q) !== -1;
        var show = okF && okQ;
        c.classList.toggle('is-hidden', !show);
        if (show) { n++; c.classList.add('in'); }
      });
      if (countEl) countEl.textContent = n;
      if (emptyEl) emptyEl.classList.toggle('show', n === 0);
      ftabs.forEach(function (t) { var on = t.getAttribute('data-filter') === current; t.classList.toggle('is-active', on); t.setAttribute('aria-pressed', on ? 'true' : 'false'); });
    }
    ftabs.forEach(function (t) {
      t.addEventListener('click', function () {
        current = t.getAttribute('data-filter'); apply();
        var u = new URL(location.href);
        if (current === 'all') u.searchParams.delete('filter'); else u.searchParams.set('filter', current);
        history.replaceState(null, '', u);
      });
    });
    if (input) input.addEventListener('input', apply);
    var reset = $('#svc-reset');
    if (reset) reset.addEventListener('click', function () { current = 'all'; if (input) input.value = ''; apply(); });
    apply();
  }

  /* Careers: department filter + apply dialog */
  var depts = $$('[data-dept]');
  if (depts.length) {
    depts.forEach(function (b) {
      b.addEventListener('click', function () {
        var d = b.getAttribute('data-dept');
        depts.forEach(function (x) { x.classList.toggle('is-active', x === b); });
        $$('.job').forEach(function (j) { j.classList.toggle('is-hidden', d !== 'all' && j.getAttribute('data-dept') !== d); });
      });
    });
  }
  var applyForm = $('#apply-form');
  if (applyForm) {
    var sel = $('select[name="job_id"]', applyForm);
    $$('[data-apply]').forEach(function (b) {
      b.addEventListener('click', function (e) {
        e.preventDefault();
        if (sel) sel.value = b.getAttribute('data-apply');
        applyForm.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        var first = $('input[name="name"]', applyForm);
        if (first) setTimeout(function () { try { first.focus({ preventScroll: true }); } catch (x) {} }, 500);
      });
    });
  }
  /* Open a job if linked directly (#job-3) */
  if (location.hash.indexOf('#job-') === 0) { var jd = $(location.hash); if (jd && jd.tagName === 'DETAILS') jd.open = true; }
  $$('.file-drop input[type=file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var b = inp.closest('.file-drop').querySelector('b');
      if (b && inp.files && inp.files[0]) b.textContent = inp.files[0].name;
    });
  });

  /* Simple client-side required check for nicer UX (server validates too) */
  $$('form.form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var bad = null;
      $$('[required]', f).forEach(function (el) { if (!bad && !String(el.value || '').trim() && el.type !== 'file') bad = el; });
      var file = $('input[type=file][required]', f);
      if (!bad && file && !file.files.length) bad = file;
      if (bad) { e.preventDefault(); (bad.type === 'file' ? bad.closest('.file-drop') : bad).scrollIntoView({ block: 'center', behavior: 'smooth' }); try { bad.focus({ preventScroll: true }); } catch (x) {} }
      else { var btn = $('button[type=submit]', f); if (btn) { btn.disabled = true; btn.style.opacity = '.7'; } }
    });
  });
})();
