(() => {
  'use strict';

  function isEditMode() {
    return (
      typeof window.elementorFrontend !== 'undefined' &&
      typeof window.elementorFrontend.isEditMode === 'function' &&
      window.elementorFrontend.isEditMode()
    );
  }

  function parseConfig(shell) {
    try {
      return JSON.parse(shell.dataset.ppAssessment || '{}');
    } catch {
      return {};
    }
  }

  function initAssessmentShell(shell) {
    if (!shell || shell.dataset.ppInit === '1') return;
    const assessment = shell.querySelector('#market-assessment');
    if (!assessment) return;

    shell.dataset.ppInit = '1';

    const steps = [...assessment.querySelectorAll('.assessment-step')];
    const previous = shell.querySelector('#assessment-prev');
    const next = shell.querySelector('#assessment-next');
    const finish = shell.querySelector('#assessment-finish');
    const currentDisplay = shell.querySelector('#assessment-current');
    const result = shell.querySelector('#assessment-result');
    const editButton = shell.querySelector('#assessment-edit');
    const routeOutput = shell.querySelector('#roadmap-route');
    const timelineOutput = shell.querySelector('#roadmap-timeline');
    const teamOutput = shell.querySelector('#roadmap-team');
    const scopeOutput = shell.querySelector('#roadmap-scope');
    const whatsappLink = shell.querySelector('#assessment-whatsapp');

    if (!steps.length || !previous || !next || !finish || !result) return;

    let currentStep = 0;

    function showAssessmentStep(index, focus = true) {
      currentStep = index;
      steps.forEach((step, i) => {
        step.hidden = i !== index;
      });
      previous.hidden = index === 0;
      next.hidden = index === steps.length - 1;
      finish.hidden = index !== steps.length - 1;
      if (currentDisplay) {
        currentDisplay.textContent = String(index + 1);
      }
      if (focus && !isEditMode()) {
        const legend = steps[index].querySelector('legend');
        if (legend) {
          legend.tabIndex = -1;
          legend.focus({ preventScroll: true });
        }
      }
    }

    shell.hidden = false;
    assessment.noValidate = true;
    showAssessmentStep(0, false);

    next.addEventListener('click', () => {
      showAssessmentStep(Math.min(currentStep + 1, steps.length - 1));
    });

    previous.addEventListener('click', () => {
      showAssessmentStep(Math.max(currentStep - 1, 0));
    });

    if (editButton) {
      editButton.addEventListener('click', () => {
        result.hidden = true;
        assessment.hidden = false;
        showAssessmentStep(0);
      });
    }

    assessment.addEventListener('submit', (event) => {
      event.preventDefault();
      if (currentStep < steps.length - 1) {
        showAssessmentStep(currentStep + 1);
        return;
      }
      if (!assessment.reportValidity()) return;

      const config = parseConfig(shell);
      const routes = config.routes || {};
      const wa = config.whatsapp || {};
      const data = new FormData(assessment);

      const entityKey = String(data.get('entity') || '');
      const routeEntry = Object.hasOwn(routes, entityKey)
        ? routes[entityKey]
        : Object.values(routes)[0] || { route: '', timeline: '' };
      const route = routeEntry.route || '';
      const timeline = routeEntry.timeline || '';

      const checkedTeam = assessment.querySelector('[name="team"]:checked');
      const team = checkedTeam?.closest('label')?.querySelector('strong')?.textContent || '';

      const scopes = [...assessment.querySelectorAll('[name="scope"]:checked')]
        .map((input) => input.closest('label')?.querySelector('strong')?.textContent || '')
        .filter(Boolean);
      const joiner = wa.scopeJoiner || (document.documentElement.dir === 'rtl' ? '، ' : ', ');
      const scopeText = scopes.join(joiner) || wa.scopeFallback || '';

      if (routeOutput) routeOutput.textContent = route;
      if (timelineOutput) timelineOutput.textContent = timeline;
      if (teamOutput) teamOutput.textContent = team;
      if (scopeOutput) scopeOutput.textContent = scopeText;

      if (whatsappLink) {
        const waNumber = String(wa.number || '966552896133').replace(/\D+/g, '') || '966552896133';
        const lines = [
          wa.intro || '',
          `${wa.nameLbl || 'Name'}: ${data.get('name') || ''}`,
          `${wa.companyLbl || 'Company'}: ${data.get('company') || ''}`,
          `${wa.emailLbl || 'Email'}: ${data.get('email') || ''}`,
          `${wa.phoneLbl || 'Phone'}: ${data.get('phone') || ''}`,
          `${wa.routeLbl || 'Suggested route'}: ${route}`,
          `${wa.timelineLbl || 'Estimated timeline'}: ${timeline}`,
          `${wa.teamLbl || 'Team size'}: ${team}`,
          `${wa.scopeLbl || 'Services'}: ${scopeText}`,
        ].filter(Boolean);
        whatsappLink.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
      }

      assessment.hidden = true;
      result.hidden = false;
      if (!isEditMode()) {
        result.focus();
      }
    });
  }

  function initInScope(scope) {
    const root = scope && scope[0] ? scope[0] : scope || document;
    if (root.matches && root.matches('.assessment-shell')) {
      initAssessmentShell(root);
      return;
    }
    root.querySelectorAll('.assessment-shell').forEach(initAssessmentShell);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initInScope(document));
  } else {
    initInScope(document);
  }

  function registerElementorHook() {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction(
        'frontend/element_ready/pp_market_assessment.default',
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
