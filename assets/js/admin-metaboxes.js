/**
 * Post editor behaviour for the theme's meta boxes.
 */
(function () {
  'use strict';

  var settings = window.richBytesAdmin || { strings: {} };

  var colorInput = document.getElementById('rich-bytes-color');
  var swatches = Array.prototype.slice.call(document.querySelectorAll('.rich-bytes-swatch'));

  function syncSwatchState(value) {
    swatches.forEach(function (swatch) {
      var pressed = swatch.getAttribute('data-color').toLowerCase() === String(value).toLowerCase();

      swatch.setAttribute('aria-pressed', pressed ? 'true' : 'false');
    });
  }

  if (colorInput && swatches.length) {
    swatches.forEach(function (swatch) {
      swatch.addEventListener('click', function () {
        var value = swatch.getAttribute('data-color');

        colorInput.value = value;
        syncSwatchState(value);
      });
    });

    colorInput.addEventListener('input', function () {
      syncSwatchState(colorInput.value);
    });
  }

  var features = document.getElementById('rich-bytes-features');

  if (features) {
    var rowsWrapper = features.querySelector('.rich-bytes-rows');
    var template = document.getElementById('rich-bytes-feature-template');
    var addButton = features.querySelector('[data-rich-bytes-add-row]');

    var renumber = function () {
      var rows = rowsWrapper.querySelectorAll('[data-rich-bytes-row]');

      Array.prototype.forEach.call(rows, function (row, index) {
        var number = row.querySelector('[data-rich-bytes-row-number]');

        if (number) {
          number.textContent = (settings.strings.rowLabel || 'Feature') + ' ' + (index + 1);
        }

        Array.prototype.forEach.call(row.querySelectorAll('input[name]'), function (input) {
          var open = input.name.indexOf('[');
          var close = input.name.indexOf(']', open);

          if (open === -1 || close === -1) {
            return;
          }

          input.name = input.name.slice(0, open + 1) + index + input.name.slice(close);
        });
      });

      features.setAttribute('data-next-index', String(rows.length));
    };

    if (addButton && template && rowsWrapper) {
      addButton.addEventListener('click', function () {
        var index = parseInt(features.getAttribute('data-next-index'), 10) || 0;
        var markup = template.innerHTML.split('__index__').join(String(index));
        var holder = document.createElement('div');

        holder.innerHTML = markup;

        var row = holder.querySelector('[data-rich-bytes-row]');

        if (!row) {
          return;
        }

        rowsWrapper.appendChild(row);
        renumber();

        var firstInput = row.querySelector('input');

        if (firstInput) {
          firstInput.focus();
        }
      });
    }

    features.addEventListener('click', function (event) {
      var remove = event.target.closest('[data-rich-bytes-remove-row]');

      if (!remove) {
        return;
      }

      var row = remove.closest('[data-rich-bytes-row]');

      if (row) {
        row.parentNode.removeChild(row);
        renumber();
      }
    });

    renumber();
  }

  var download = document.getElementById('rich-bytes-download');

  if (download && window.wp && window.wp.media) {
    var input = document.getElementById('rich-bytes-download-file');
    var nameOutput = download.querySelector('[data-rich-bytes-file-name]');
    var selectButton = download.querySelector('[data-rich-bytes-select-file]');
    var clearButton = download.querySelector('[data-rich-bytes-clear-file]');
    var frame = null;

    var describe = function (attachment) {
      var name = attachment.filename || attachment.title || '';

      if (typeof attachment.filesizeHumanReadable === 'string' && attachment.filesizeHumanReadable) {
        return name + ' (' + attachment.filesizeHumanReadable + ')';
      }

      return name;
    };

    if (selectButton) {
      selectButton.addEventListener('click', function () {
        if (!frame) {
          frame = window.wp.media({
            title: settings.strings.chooseFile || 'Choose a download file',
            button: { text: settings.strings.useFile || 'Use this file' },
            multiple: false
          });

          frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();

            if (input) {
              input.value = attachment.id;
            }

            if (nameOutput) {
              nameOutput.textContent = describe(attachment);
            }

            if (clearButton) {
              clearButton.disabled = false;
            }
          });
        }

        frame.open();
      });
    }

    if (clearButton) {
      clearButton.addEventListener('click', function () {
        if (input) {
          input.value = '';
        }

        if (nameOutput) {
          nameOutput.textContent = settings.strings.noFile || '';
        }

        clearButton.disabled = true;
      });
    }
  }
})();
