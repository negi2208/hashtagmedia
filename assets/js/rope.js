/* =====================================================================
   Hashtag Media — rope.js  (every page)
   BACK TO TOP: our # girl shows up once you've scrolled; tap her and she
   pulls the rope while the page rides back up to the top.
   Markup: includes/rope.php · Styles: assets/css/rope.css
   ===================================================================== */
(function () {
  'use strict';
  var rope = document.querySelector('[data-backtop]');
  if (!rope) return;
  var gsap = window.gsap, html = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var q = function (s) { return rope.querySelector(s); };

  var ropeIn = false, busy = false, tick = false;
  var showRope = function (on) { if (on === ropeIn) return; ropeIn = on; rope.classList.toggle('is-in', on); };
  var checkRope = function () { tick = false; if (!busy) showRope((window.scrollY || html.scrollTop) > window.innerHeight * 1.2); };
  window.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(checkRope); } }, { passive: true });
  checkRope();

  var arms = q('.rp-arms'), bodyG = q('.rp-body'), wheel = q('.rp-wheel'), twist = q('.rp-twist'), badge = q('.rp-badge');
  rope.addEventListener('click', function () {
    if (busy) return;
    busy = true; rope.classList.add('is-pulling');
    var HM = window.HM || {};
    var y0 = window.scrollY || html.scrollTop;
    var dur = reduce ? .01 : Math.min(2.6, Math.max(1.3, y0 / 3500));
    if (gsap && !reduce) {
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
    // even pace (no fast start), so the page rises in time with her pulls
    var inOut = function (k) { return k < .5 ? 2 * k * k : 1 - Math.pow(-2 * k + 2, 2) / 2; };
    if (HM.lenis) HM.lenis.scrollTo(0, { duration: dur, easing: inOut, force: true });
    else if (HM.scrollTo) HM.scrollTo(0, { duration: dur });
    else window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    setTimeout(function () {
      rope.classList.remove('is-pulling');
      showRope(false);
      setTimeout(function () {
        if (gsap) { gsap.set(badge, { y: 0 }); gsap.set(twist, { strokeDashoffset: 0 }); }
        busy = false;
      }, 800);
    }, dur * 1000 + 250);
  });
})();
