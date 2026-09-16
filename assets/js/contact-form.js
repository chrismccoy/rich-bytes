/**
 * Contact form submission.
 */
(function () {
  'use strict';

  var settings = window.richBytesContact;
  var form = document.querySelector('[data-rich-bytes-contact-form]');

  if (!form || !settings || !settings.endpoint) {
    return;
  }

  var status = form.querySelector('[data-rich-bytes-contact-status]');
  var submit = form.querySelector('[data-rich-bytes-contact-submit]');
  var submitLabel = submit ? submit.textContent : '';

  function showStatus(message) {
    if (!status) {
      return;
    }

    status.textContent = message;
    status.classList.remove('hidden');
  }

  function clearErrors() {
    form.querySelectorAll('[data-rich-bytes-error]').forEach(function (element) {
      element.textContent = '';
      element.classList.add('hidden');

      var field = form.querySelector('[name="' + element.getAttribute('data-rich-bytes-error') + '"]');

      if (field) {
        field.removeAttribute('aria-invalid');
      }
    });
  }

  function showErrors(fields) {
    var first = null;

    Object.keys(fields || {}).forEach(function (name) {
      var element = form.querySelector('[data-rich-bytes-error="' + name + '"]');
      var field = form.querySelector('[name="' + name + '"]');

      if (element) {
        element.textContent = fields[name];
        element.classList.remove('hidden');
      }

      if (field) {
        field.setAttribute('aria-invalid', 'true');

        if (!first) {
          first = field;
        }
      }
    });

    if (first) {
      first.focus();
    }
  }

  function setPending(pending) {
    if (!submit) {
      return;
    }

    submit.disabled = pending;
    submit.textContent = pending ? settings.strings.sending : submitLabel;
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    clearErrors();
    setPending(true);

    var data = new FormData(form);
    var payload = {
      name: data.get('name') || '',
      email: data.get('email') || '',
      project_type: data.get('project_type') || '',
      message: data.get('message') || '',
      website: data.get('website') || ''
    };

    window
      .fetch(settings.endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': settings.nonce
        },
        body: JSON.stringify(payload)
      })
      .then(function (response) {
        return response.json().then(function (body) {
          return { ok: response.ok, body: body };
        });
      })
      .then(function (result) {
        setPending(false);

        if (result.ok && result.body && result.body.sent) {
          form.reset();
          showStatus(result.body.message);

          return;
        }

        var message = result.body && result.body.message ? result.body.message : settings.strings.network;
        var fields = result.body && result.body.data ? result.body.data.fields : null;

        showStatus(message);
        showErrors(fields);
      })
      .catch(function () {
        setPending(false);
        showStatus(settings.strings.network);
      });
  });
})();
