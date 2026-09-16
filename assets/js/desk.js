/**
 * Quick look modal and card dragging.
 */
(function () {
  'use strict';

  var cards = Array.prototype.slice.call(document.querySelectorAll('.paper-card'));

  if (cards.length === 0) {
    return;
  }

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  var DRAG_THRESHOLD = 6;

  var viewer = document.getElementById('rich-bytes-viewer');
  var chrome = null;
  var urlPill = null;
  var colorChip = null;
  var heading = null;
  var typeLine = null;
  var description = null;
  var viewLink = null;
  var repoLink = null;
  var shot = null;
  var lastTrigger = null;

  function setText(element, value) {
    if (element) {
      element.textContent = value || '';
    }
  }

  function populate(card) {
    var data = card.dataset;
    var color = data.color || '#F5F1EB';

    setText(heading, data.title);
    setText(description, data.desc);
    setText(urlPill, data.url);
    setText(colorChip, color);

    if (data.type && data.year) {
      setText(typeLine, data.type + ' — ' + data.year);
    } else {
      setText(typeLine, data.type || data.year);
    }

    if (colorChip) {
      colorChip.style.background = color;
    }

    if (chrome) {
      chrome.style.background = color;
    }

    if (shot) {
      shot.style.background = color;

      if (data.shot) {
        shot.style.backgroundImage = 'url("' + encodeURI(data.shot) + '")';
        shot.textContent = '';
      } else {
        shot.style.backgroundImage = 'none';
        shot.textContent = data.title || '';
      }
    }

    if (viewLink && data.permalink) {
      viewLink.href = data.permalink;
    }

    if (repoLink) {
      if (data.repo) {
        repoLink.href = data.repo;
        repoLink.textContent = data.repoLabel || 'GitHub';
        repoLink.classList.remove('hidden');
      } else {
        repoLink.classList.add('hidden');
      }
    }
  }

  function openViewer(card, trigger) {
    populate(card);
    lastTrigger = trigger || null;
    document.documentElement.classList.add('has-modal-open');

    if (typeof viewer.showModal === 'function') {
      viewer.showModal();
    } else {
      viewer.setAttribute('open', 'open');
    }
  }

  function closeViewer() {
    if (typeof viewer.close === 'function') {
      viewer.close();
    } else {
      viewer.removeAttribute('open');
    }
  }

  if (viewer) {
    chrome = viewer.querySelector('[data-rich-bytes-viewer-chrome]');
    urlPill = viewer.querySelector('[data-rich-bytes-viewer-url]');
    colorChip = viewer.querySelector('[data-rich-bytes-viewer-color]');
    heading = viewer.querySelector('[data-rich-bytes-viewer-heading]');
    typeLine = viewer.querySelector('[data-rich-bytes-viewer-type]');
    description = viewer.querySelector('[data-rich-bytes-viewer-desc]');
    viewLink = viewer.querySelector('[data-rich-bytes-viewer-view]');
    repoLink = viewer.querySelector('[data-rich-bytes-viewer-repo]');
    shot = viewer.querySelector('[data-rich-bytes-viewer-shot]');

    var closeButton = viewer.querySelector('[data-rich-bytes-viewer-close]');

    if (closeButton) {
      closeButton.addEventListener('click', closeViewer);
    }

    viewer.addEventListener('close', function () {
      document.documentElement.classList.remove('has-modal-open');

      if (lastTrigger) {
        lastTrigger.focus();
        lastTrigger = null;
      }
    });

    viewer.addEventListener('click', function (event) {
      if (event.target === viewer) {
        closeViewer();
      }
    });
  }

  cards.forEach(function (card) {
    var pointer = null;

    if (viewer && card.classList.contains('is-modal-card')) {
      var trigger = card.querySelector('[data-rich-bytes-card-open]');
      var titleLink = card.querySelector('[data-rich-bytes-card-open-link]');

      if (trigger) {
        trigger.addEventListener('click', function (event) {
          event.preventDefault();
          openViewer(card, trigger);
        });
      }

      if (titleLink) {
        titleLink.addEventListener('click', function (event) {
          if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
            return;
          }

          event.preventDefault();
          openViewer(card, titleLink);
        });
      }

      card.addEventListener('click', function (event) {
        if (event.target.closest('a, button')) {
          return;
        }

        if (card.dataset.dragged === 'true') {
          card.dataset.dragged = 'false';

          return;
        }

        openViewer(card, trigger);
      });
    }

    if (reduceMotion.matches) {
      return;
    }

    card.addEventListener('pointerdown', function (event) {
      if (event.button !== 0 || event.target.closest('a, button')) {
        return;
      }

      pointer = {
        id: event.pointerId,
        x: event.clientX,
        y: event.clientY,
        moved: false
      };

      card.setPointerCapture(event.pointerId);
    });

    card.addEventListener('pointermove', function (event) {
      if (!pointer || event.pointerId !== pointer.id) {
        return;
      }

      var deltaX = event.clientX - pointer.x;
      var deltaY = event.clientY - pointer.y;

      if (!pointer.moved && Math.abs(deltaX) < DRAG_THRESHOLD && Math.abs(deltaY) < DRAG_THRESHOLD) {
        return;
      }

      if (!pointer.moved) {
        pointer.moved = true;
        card.classList.add('is-dragging');
        card.style.zIndex = '20';
      }

      card.style.transform = 'translate(' + deltaX + 'px, ' + deltaY + 'px) rotate(' + (deltaX / 40).toFixed(2) + 'deg)';
    });

    function endDrag(event) {
      if (!pointer || event.pointerId !== pointer.id) {
        return;
      }

      if (card.hasPointerCapture(event.pointerId)) {
        card.releasePointerCapture(event.pointerId);
      }

      if (pointer.moved) {
        card.dataset.dragged = 'true';
        card.classList.remove('is-dragging');
        card.style.zIndex = '';
      }

      pointer = null;
    }

    card.addEventListener('pointerup', endDrag);
    card.addEventListener('pointercancel', endDrag);
  });
})();
