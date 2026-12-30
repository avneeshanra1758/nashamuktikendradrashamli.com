/**
 * Main site interactions — menu, sticky header, FAQ, gallery lightbox, forms
 */
(function () {
  'use strict';

  const header = document.getElementById('site-header');
  const menuToggle = document.getElementById('menu-toggle');
  const mainNav = document.getElementById('main-nav');
  const servicesToggle = document.getElementById('services-toggle');

  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  if (menuToggle && mainNav) {
    function closeMobileNav() {
      menuToggle.setAttribute('aria-expanded', 'false');
      mainNav.classList.remove('is-open');
      document.body.classList.remove('nav-open');
      document.body.style.overflow = '';
      menuToggle.setAttribute('aria-label', 'Open menu');
      const dd = mainNav.querySelector('.has-dropdown.is-open');
      if (dd) {
        dd.classList.remove('is-open');
        const t = dd.querySelector('.dropdown-toggle');
        if (t) t.setAttribute('aria-expanded', 'false');
      }
    }

    function openMobileNav() {
      menuToggle.setAttribute('aria-expanded', 'true');
      mainNav.classList.add('is-open');
      document.body.classList.add('nav-open');
      document.body.style.overflow = 'hidden';
      menuToggle.setAttribute('aria-label', 'Close menu');
    }

    menuToggle.addEventListener('click', function () {
      const open = menuToggle.getAttribute('aria-expanded') === 'true';
      if (open) closeMobileNav();
      else openMobileNav();
    });

    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (!window.matchMedia('(max-width: 1100px)').matches) return;
        // Keep menu open when expanding Services submenu
        if (link.classList.contains('dropdown-toggle')) return;
        closeMobileNav();
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
        closeMobileNav();
      }
    });
  }

  if (servicesToggle) {
    servicesToggle.addEventListener('click', function (e) {
      if (!window.matchMedia('(max-width: 1100px)').matches) {
        // Desktop: allow navigation to services.php; mega-menu shows on hover
        return;
      }
      e.preventDefault();
      e.stopPropagation();
      const parent = servicesToggle.closest('.has-dropdown');
      if (!parent) return;
      const open = parent.classList.toggle('is-open');
      servicesToggle.setAttribute('aria-expanded', String(open));
    });
  }

  // Gallery filters + lightbox
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      const cat = btn.getAttribute('data-filter');
      galleryItems.forEach(function (item) {
        const show = cat === 'all' || item.getAttribute('data-category') === cat;
        item.style.display = show ? '' : 'none';
      });
    });
  });

  const lightbox = document.getElementById('lightbox');
  if (lightbox && galleryItems.length) {
    const lbImg = lightbox.querySelector('img');
    const lbClose = lightbox.querySelector('.lightbox-close');
    const lbPrev = lightbox.querySelector('.lightbox-prev');
    const lbNext = lightbox.querySelector('.lightbox-next');
    let current = 0;
    let visible = [];

    function refreshVisible() {
      visible = Array.from(galleryItems).filter(function (el) {
        return el.style.display !== 'none';
      });
    }

    function openAt(index) {
      refreshVisible();
      if (!visible.length) return;
      current = (index + visible.length) % visible.length;
      const btn = visible[current];
      lbImg.src = btn.getAttribute('data-full') || btn.querySelector('img').src;
      lbImg.alt = btn.querySelector('img').alt || '';
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      lbClose.focus();
    }

    function closeLb() {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    galleryItems.forEach(function (item, i) {
      item.addEventListener('click', function () {
        refreshVisible();
        openAt(visible.indexOf(item));
      });
    });

    if (lbClose) lbClose.addEventListener('click', closeLb);
    if (lbPrev) lbPrev.addEventListener('click', function () { openAt(current - 1); });
    if (lbNext) lbNext.addEventListener('click', function () { openAt(current + 1); });

    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) closeLb();
    });

    document.addEventListener('keydown', function (e) {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') openAt(current - 1);
      if (e.key === 'ArrowRight') openAt(current + 1);
    });
  }

  // Hero video: ensure muted autoplay works on mobile browsers
  const heroVideo = document.getElementById('hero-video');
  if (heroVideo) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) {
      heroVideo.removeAttribute('autoplay');
      heroVideo.pause();
    } else {
      heroVideo.muted = true;
      const playPromise = heroVideo.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(function () {
          // Autoplay blocked — keep poster visible
        });
      }
    }
  }

  // Contact form → WhatsApp with full enquiry details
  const form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = ((form.querySelector('[name="name"]') || {}).value || '').trim();
      const phone = ((form.querySelector('[name="phone"]') || {}).value || '').trim();
      const service = ((form.querySelector('[name="service"]') || {}).value || '').trim();
      const message = ((form.querySelector('[name="message"]') || {}).value || '').trim();
      const waNumber = (form.getAttribute('data-wa-number') || '917078991378').replace(/\D/g, '');

      if (!name || !phone || !message) {
        form.reportValidity();
        return;
      }

      const text = [
        'Namaste,',
        'Website se nayi enquiry aayi hai:',
        '',
        '*Name:* ' + name,
        '*Phone:* ' + phone,
        '*Service interest:* ' + service,
        '',
        '*Message:*',
        message,
        '',
        '— Sent from contact form (nasha website)'
      ].join('\n');

      const url = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(text);
      window.open(url, '_blank', 'noopener,noreferrer');
    });
  }
})();
