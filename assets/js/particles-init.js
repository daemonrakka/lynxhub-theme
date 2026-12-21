/**
 * Lynxhub Theme — Site-wide Christmas & Snow Particles Initializer
 * Uses the deduplicated shared-particles-engine (window.ParticlesEngine).
 */
(function () {
  'use strict';

  function boot() {
    if (!window.ParticlesEngine || !window.lynxhubParticlesConfig) {
      return;
    }
    var cfg = window.lynxhubParticlesConfig;
    if (!cfg.enabled) {
      return;
    }
    window.ParticlesEngine.mount(document.body, Object.assign({ mode: 'fixed', zIndex: 9999 }, cfg));
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
