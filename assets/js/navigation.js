/**
 * Mobile navigation panel.
 */
(function () {
  'use strict';

  var toggle = document.querySelector('[data-rich-bytes-menu-toggle]');
  var panel = document.querySelector('[data-rich-bytes-menu-panel]');

  if (!toggle || !panel) {
    return;
  }

  var FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled])';
  var desktop = window.matchMedia('(min-width: 1024px)');

  function focusable() {
    return Array.prototype.slice.call(panel.querySelectorAll(FOCUSABLE)).filter(function (element) {
      return element.offsetParent !== null;
    });
  }

  function isOpen() {
    return panel.classList.contains('is-open');
  }

  function open() {
    panel.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');

    var first = focusable()[0];

    if (first) {
      first.focus();
    }
  }

  function close(returnFocus) {
    panel.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');

    if (returnFocus) {
      toggle.focus();
    }
  }

  toggle.addEventListener('click', function () {
    if (isOpen()) {
      close(false);
    } else {
      open();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (!isOpen()) {
      return;
    }

    if (event.key === 'Escape') {
      close(true);

      return;
    }

    if (event.key !== 'Tab') {
      return;
    }

    var items = focusable();

    if (items.length === 0) {
      return;
    }

    var first = items[0];
    var last = items[items.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (!isOpen()) {
      return;
    }

    if (panel.contains(event.target) || toggle.contains(event.target)) {
      return;
    }

    close(false);
  });

  function handleBreakpoint(event) {
    if (event.matches && isOpen()) {
      close(false);
    }
  }

  if (typeof desktop.addEventListener === 'function') {
    desktop.addEventListener('change', handleBreakpoint);
  } else if (typeof desktop.addListener === 'function') {
    desktop.addListener(handleBreakpoint);
  }
})();
