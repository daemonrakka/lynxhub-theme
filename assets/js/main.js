/**
 * Lynxhub Theme — Main frontend interactions
 * - Sticky header blur state on scroll
 * - Dark / Light glassmorphism toggle with localStorage persistence
 * - Accessible mobile burger menu
 */
(function () {
  'use strict';

  var header = document.getElementById('siteHeader');
  var themeToggle = document.getElementById('lhThemeToggle');
  var burgerBtn = document.getElementById('lhBurgerBtn');
  var mobileMenu = document.getElementById('lhMobileMenu');
  var root = document.documentElement;

  var sunIcon =
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
    '<circle cx="12" cy="12" r="4"/>' +
    '<path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>' +
    '</svg>';

  var moonIcon =
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
    '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>' +
    '</svg>';

  // 1. Sticky header scrolled state.
  function updateHeaderState() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 18);
  }
  window.addEventListener('scroll', updateHeaderState, { passive: true });
  updateHeaderState();

  // 2. Dark / Light glassmorphism toggle.
  function applyTheme(mode) {
    var safeMode = mode === 'light' ? 'light' : 'dark';
    root.setAttribute('data-theme', safeMode);
    if (themeToggle) {
      themeToggle.innerHTML = safeMode === 'dark' ? sunIcon : moonIcon;
      themeToggle.setAttribute('aria-pressed', String(safeMode === 'light'));
    }
    try {
      localStorage.setItem('lynxhub-theme-mode', safeMode);
    } catch (e) {}
  }

  var initialMode = (window.lynxhubConfig && window.lynxhubConfig.defaultMode) || 'dark';
  try {
    initialMode = localStorage.getItem('lynxhub-theme-mode') || initialMode;
  } catch (e) {}
  applyTheme(initialMode);

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var current = root.getAttribute('data-theme');
      applyTheme(current === 'dark' ? 'light' : 'dark');
    });
  }

  // 3. Mobile burger menu.
  function setMobileMenu(open) {
    if (!mobileMenu || !burgerBtn) return;
    mobileMenu.classList.toggle('is-open', open);
    mobileMenu.setAttribute('aria-hidden', String(!open));
    burgerBtn.setAttribute('aria-expanded', String(open));
  }

  if (burgerBtn && mobileMenu) {
    burgerBtn.addEventListener('click', function () {
      setMobileMenu(!mobileMenu.classList.contains('is-open'));
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
        setMobileMenu(false);
        burgerBtn.focus();
      }
    });

    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMobileMenu(false);
      });
    });
  }
})();
