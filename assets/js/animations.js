/**
 * Premium GSAP animations — respects prefers-reduced-motion
 * Content always ends visible (fromTo → opacity 1) so nothing stays hidden.
 */
(function () {
  'use strict';

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function showAll() {
    document.querySelectorAll('[data-animate]').forEach(function (el) {
      el.classList.add('is-visible');
      el.style.opacity = '1';
      el.style.transform = 'none';
    });
  }

  function boot() {
    if (typeof gsap === 'undefined' || reduce) {
      showAll();
      return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // Safety: if anything fails, content must remain readable
    window.setTimeout(showAll, 2500);

    // Hero entrance
    if (document.querySelector('.hero-content')) {
      gsap.timeline({ defaults: { ease: 'power3.out' } })
        .fromTo('.hero-badge', { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 })
        .fromTo('.hero-content h1', { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9 }, '-=0.35')
        .fromTo('.hero-lead', { y: 28, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, '-=0.5')
        .fromTo('.hero-content .btn-group', { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 }, '-=0.35')
        .fromTo('.hero-location', { opacity: 0 }, { opacity: 1, duration: 0.5 }, '-=0.3');
    }

    if (document.querySelector('.page-hero h1')) {
      gsap.fromTo('.page-hero .eyebrow, .page-hero h1, .page-hero .lead',
        { y: 28, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.75, stagger: 0.12, ease: 'power3.out' }
      );
    }

    gsap.utils.toArray('[data-animate]').forEach(function (el) {
      // Skip if nested inside a grid that we stagger separately
      if (el.closest('.cards-grid, .approach-steps, .gallery-grid') &&
          el.parentElement &&
          el.parentElement.matches('.cards-grid, .approach-steps, .gallery-grid')) {
        // still animate individually for reliability
      }

      const type = el.getAttribute('data-animate');
      const from = { opacity: 0 };
      if (type === 'fade-up') from.y = 36;
      if (type === 'fade-left') from.x = -40;
      if (type === 'fade-right') from.x = 40;
      if (type === 'zoom') from.scale = 0.94;

      const to = { opacity: 1, x: 0, y: 0, scale: 1, duration: 0.85, ease: 'power2.out' };

      gsap.fromTo(el, from, {
        ...to,
        scrollTrigger: {
          trigger: el,
          start: 'top 90%',
          toggleActions: 'play none none none'
        },
        onStart: function () { el.classList.add('is-visible'); },
        onComplete: function () { el.style.opacity = '1'; }
      });
    });

    gsap.utils.toArray('.journey-item').forEach(function (item) {
      gsap.fromTo(item,
        { x: -24, opacity: 0 },
        {
          x: 0, opacity: 1, duration: 0.65,
          scrollTrigger: { trigger: item, start: 'top 90%' }
        }
      );
    });

    gsap.utils.toArray('.media-frame img').forEach(function (img) {
      gsap.to(img, {
        yPercent: 6,
        ease: 'none',
        scrollTrigger: {
          trigger: img.parentElement,
          start: 'top bottom',
          end: 'bottom top',
          scrub: true
        }
      });
    });
  }

  function start() {
    // Wait for deferred GSAP scripts
    var tries = 0;
    (function waitGsap() {
      tries += 1;
      if (typeof gsap !== 'undefined' || tries > 40) {
        boot();
        return;
      }
      setTimeout(waitGsap, 50);
    })();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }

  window.addEventListener('load', function () {
    if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
    showAll();
  });
})();
