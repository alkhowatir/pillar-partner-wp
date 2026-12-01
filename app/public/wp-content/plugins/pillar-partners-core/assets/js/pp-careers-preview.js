(() => {
  'use strict';

  function initCareerForm(careers) {
    if (!careers || careers.dataset.ppInit === '1') return;

    const fields = careers.querySelector('.career-fields');
    const fileInput = careers.querySelector('#career-cv');
    const status = careers.querySelector('.career-status');
    if (!fields || !status) return;

    careers.dataset.ppInit = '1';

    careers.addEventListener('input', () => {
      status.textContent = '';
    });

    for (const group of careers.querySelectorAll('.career-choices')) {
      let selected = group.querySelector('input:checked');

      group.addEventListener('change', () => {
        selected = group.querySelector('input:checked');
      });

      group.addEventListener('click', (event) => {
        const option = event.target;
        // Native radios activate before click listeners run, so compare against prior selection.
        if (option !== selected || !option.checked) return;
        option.checked = false;
        option.dispatchEvent(new Event('input', { bubbles: true }));
        option.dispatchEvent(new Event('change', { bubbles: true }));
      });

      group.addEventListener('keydown', (event) => {
        if (event.key !== ' ' || !event.target.matches('input[type="radio"]')) return;
        event.preventDefault();
        if (!event.repeat) event.target.click();
      });
    }

    if (fileInput) {
      fileInput.addEventListener('change', () => {
        const file = fileInput.files && fileInput.files[0];
        const invalid = Boolean(
          file && (file.size > 5 * 1024 * 1024 || !/\.(pdf|docx?)$/i.test(file.name))
        );
        fileInput.setCustomValidity(invalid ? careers.dataset.fileError || '' : '');
        if (invalid) fileInput.reportValidity();
      });
    }

    // Preview-only: validates locally and displays status without submitting to any backend.
    careers.addEventListener('submit', (event) => {
      event.preventDefault();
      status.textContent = careers.dataset.checked || '';
    });

    fields.disabled = false;
  }

  function initInScope(scope) {
    const root = scope && scope[0] ? scope[0] : scope || document;
    if (root.matches && root.matches('#career-form')) {
      initCareerForm(root);
      return;
    }
    root.querySelectorAll('#career-form').forEach(initCareerForm);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initInScope(document));
  } else {
    initInScope(document);
  }

  function registerElementorHook() {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction(
        'frontend/element_ready/pp_careers_preview.default',
        ($scope) => initInScope($scope)
      );
    }
  }

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    registerElementorHook();
  } else if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', registerElementorHook);
  } else {
    window.addEventListener('elementor/frontend/init', registerElementorHook);
  }
})();
