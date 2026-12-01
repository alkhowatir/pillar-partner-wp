/**
 * Dual-initialization frontend JS for Pillar Partners (Hello Elementor Child + Elementor Free Editor preview).
 */
(() => {
  'use strict';

  const root = document.documentElement;
  root.classList.add('js-ready');

  const isArabic = () =>
    (root.lang || '').toLowerCase().startsWith('ar') || root.dir === 'rtl';

  const LEGACY_SERVICE_IDS = [
    'company-formation',
    'employee-affairs',
    'recruitment',
    'payroll',
    'government-platforms',
    'hr-systems',
  ];

  /**
   * Accessible mobile drawer toggle, Escape handling, outside click, and desktop resize sync.
   */
  function initMobileNav() {
    if (root.dataset.ppNavInit === 'true') {
      return;
    }
    root.dataset.ppNavInit = 'true';

    const menuButton = document.querySelector('.menu-toggle');
    const mobileNav = document.querySelector('#mobile-navigation');
    if (!menuButton || !mobileNav) {
      return;
    }

    const menuIcon = menuButton.querySelector('.icon');
    const compactNavigation = window.matchMedia('(max-width: 1099px)');
    menuButton.hidden = false;

    function setMenu(open, restoreFocus = false) {
      mobileNav.hidden = !open;
      menuButton.setAttribute('aria-expanded', String(open));
      const ar = isArabic();
      menuButton.setAttribute(
        'aria-label',
        ar
          ? `${open ? 'إغلاق' : 'فتح'} قائمة التنقل`
          : `${open ? 'Close' : 'Open'} navigation`
      );
      if (menuIcon) {
        menuIcon.className = `icon icon-${open ? 'close' : 'menu'}`;
      }
      if (restoreFocus) {
        menuButton.focus();
      }
    }

    menuButton.addEventListener('click', () => setMenu(mobileNav.hidden));

    mobileNav.addEventListener('click', (event) => {
      const link = event.target.closest('a');
      if (!link) {
        return;
      }
      setMenu(false);

      if (
        link.origin !== location.origin ||
        link.pathname !== location.pathname ||
        !link.hash
      ) {
        return;
      }

      const target = document.getElementById(link.hash.slice(1));
      if (target) {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !mobileNav.hidden) {
        setMenu(false, true);
      }
    });

    document.addEventListener('click', (event) => {
      if (!mobileNav.hidden && !event.target.closest('.site-header')) {
        setMenu(false);
      }
    });

    function syncMenuLayout() {
      if (compactNavigation.matches || mobileNav.hidden) {
        return;
      }
      const focusWasInMenu = mobileNav.contains(document.activeElement);
      setMenu(false);
      if (focusWasInMenu) {
        const firstDesktopLink = document.querySelector('.desktop-nav a');
        if (firstDesktopLink) {
          firstDesktopLink.focus();
        }
      }
    }

    compactNavigation.addEventListener('change', syncMenuLayout);
  }

  /**
   * Open service <details class="service-detail"> when targeted via hash or anchor click,
   * and support legacy #service-panel-* / #service-tab-* hash redirects.
   */
  function revealService(hash) {
    if (!hash || hash.length < 2) {
      return;
    }
    const detail = document.getElementById(hash.slice(1));
    if (detail && detail.matches('.service-detail')) {
      detail.open = true;
    }
  }

  function initServiceLinks() {
    if (root.dataset.ppServiceInit === 'true') {
      return;
    }
    root.dataset.ppServiceInit = 'true';

    let legacyMap = {};
    const oldServiceLinks = document.querySelector('#old-service-links');
    if (oldServiceLinks && oldServiceLinks.textContent) {
      try {
        legacyMap = JSON.parse(oldServiceLinks.textContent);
      } catch {
        legacyMap = {};
      }
    } else {
      LEGACY_SERVICE_IDS.forEach((id, index) => {
        legacyMap[`service-panel-${index}`] = `#${id}`;
        legacyMap[`service-tab-${index}`] = `#${id}`;
      });
    }

    const redirectOldService = () => {
      const section = location.hash.slice(1);
      if (section && Object.hasOwn(legacyMap, section)) {
        location.replace(legacyMap[section]);
      }
    };

    redirectOldService();
    revealService(location.hash);

    window.addEventListener('hashchange', () => {
      redirectOldService();
      revealService(location.hash);
    });

    document.addEventListener('click', (event) => {
      const link = event.target.closest('a[href*="#"]');
      if (!link || !link.hash) {
        return;
      }
      if (link.origin === location.origin && link.pathname === location.pathname) {
        revealService(link.hash);
      }
    });
  }

  /**
   * Keep copyright year current and preserve active section hash across language switches.
   */
  function initFooterAndLanguageLinks() {
    const yearEl = document.querySelector('#copyright-year');
    if (yearEl) {
      yearEl.textContent = String(new Date().getFullYear());
    }

    if (root.dataset.ppLangInit === 'true') {
      return;
    }
    root.dataset.ppLangInit = 'true';

    function updateLanguageLinks() {
      document.querySelectorAll('.language-switch').forEach((link) => {
        const base = link.dataset.baseHref || link.getAttribute('href');
        if (!base) {
          return;
        }
        link.dataset.baseHref = base;
        try {
          const destination = new URL(base, location.href);
          destination.hash = location.hash;
          link.href = destination.href;
        } catch {
          // Leave original href intact if malformed.
        }
      });
    }

    updateLanguageLinks();
    window.addEventListener('hashchange', updateLanguageLinks);
  }

  /**
   * Idempotent scroll reveal animations inside a DOM scope.
   * @param {Document|Element} scope
   */
  function initScrollReveals(scope = document) {
    if (!scope || typeof scope.querySelectorAll !== 'function') {
      return;
    }

    const targets = scope.querySelectorAll('.reveal-on-scroll:not([data-reveal-init])');
    if (!targets.length) {
      return;
    }

    if (
      window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
      typeof IntersectionObserver === 'undefined'
    ) {
      targets.forEach((el) => {
        el.classList.add('is-visible');
        el.dataset.revealInit = 'true';
      });
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach((el) => {
      el.dataset.revealInit = 'true';
      observer.observe(el);
    });
  }

  function initAll(scope = document) {
    initMobileNav();
    initServiceLinks();
    initFooterAndLanguageLinks();
    initScrollReveals(scope);
    revealService(location.hash);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initAll(document));
  } else {
    initAll(document);
  }

  window.addEventListener('elementor/frontend/init', () => {
    if (typeof elementorFrontend === 'undefined' || !elementorFrontend.hooks) {
      return;
    }

    elementorFrontend.hooks.addAction('frontend/element_ready/container', ($scope) => {
      if ($scope && $scope[0]) {
        initAll($scope[0]);
      }
    });

    elementorFrontend.hooks.addAction('frontend/element_ready/widget', ($scope) => {
      if ($scope && $scope[0]) {
        initAll($scope[0]);
      }
    });
  });
})();
