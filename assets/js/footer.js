/* =====================================================================
   Hashtag Media — footer.js  (the footer on every page)
   A soft fade-in: the link columns come up one after another the first
   time the footer scrolls into view.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var ft = document.querySelector('[data-hf]');
  if (!ft) return;
  var gsap = window.gsap, ST = window.ScrollTrigger;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!gsap || !ST || reduce) return;
  gsap.registerPlugin(ST);
  var cols = Array.prototype.slice.call(ft.querySelectorAll('[data-hf-col]'));
  if (!cols.length) return;
  gsap.set(cols, { opacity: 0, y: 16 });
  /* the footer is the last thing on the page: work out its scroll
     position after every pinned section above it (refreshPriority -1) */
  ST.create({
    trigger: ft, start: 'top 92%', once: true, refreshPriority: -1,
    onEnter: function () { gsap.to(cols, { opacity: 1, y: 0, duration: .7, stagger: .08, ease: 'power3.out' }); }
  });
})();
