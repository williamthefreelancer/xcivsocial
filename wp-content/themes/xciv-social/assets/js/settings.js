(function () {
  'use strict';

  var account = document.querySelector('[data-xciv-account-settings]');
  var profile = document.querySelector('[data-xciv-profile-settings]');
  if (!account && !profile) return;

  var cfg = window.xcivMemberSettings || {};
  var restNonce = cfg.restNonce || (window.xcivSocial && window.xcivSocial.restNonce) || '';

  function setStatus(form, message, isError) {
    var status = form.querySelector('[data-status]') || document.createElement('p');
    status.className = 'xciv-form__status' + (isError ? ' is-error' : '');
    status.setAttribute('data-status', '');
    status.hidden = false;
    status.textContent = message;
    if (!form.contains(status)) form.appendChild(status);
  }

  function postJson(url, payload) {
    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': restNonce
      },
      body: JSON.stringify(payload || {})
    }).then(function (res) {
      return res.json().then(function (data) {
        return { ok: res.ok, status: res.status, data: data };
      });
    });
  }

  function formToObject(form) {
    var data = {};
    var fd = new FormData(form);
    fd.forEach(function (value, key) {
      data[key] = value;
    });
    form.querySelectorAll('input[type="checkbox"]').forEach(function (input) {
      data[input.name] = input.checked;
    });
    return data;
  }

  function bindNav(root) {
    var nav = root.querySelector('[data-settings-nav]');
    if (!nav) return;
    nav.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.querySelectorAll('a').forEach(function (el) {
          el.classList.toggle('is-active', el === link);
        });
      });
    });
  }

  function bindAjaxForm(form, url, buildPayload, onSuccess) {
    if (!form || !url) return;
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      setStatus(form, 'Saving…');
      postJson(url, buildPayload(form))
        .then(function (result) {
          if (!result.ok) {
            var msg =
              (result.data && (result.data.message || (result.data.data && result.data.data.message))) ||
              'Could not save.';
            throw new Error(msg);
          }
          setStatus(form, (result.data && result.data.message) || 'Saved.');
          if (typeof onSuccess === 'function') onSuccess(result.data, form);
        })
        .catch(function (err) {
          setStatus(form, err.message || 'Could not save.', true);
        })
        .finally(function () {
          if (btn) btn.disabled = false;
        });
    });
  }

  if (account) {
    bindNav(account);
    bindAjaxForm(account.querySelector('[data-account-login]'), cfg.accountUrl, function (form) {
      var data = formToObject(form);
      return { action: 'email', email: data.email || '' };
    }, function (data) {
      var emailEl = account.querySelector('.xciv-settings__identity small');
      if (emailEl && data.email) emailEl.textContent = data.email;
    });

    bindAjaxForm(account.querySelector('[data-account-security]'), cfg.accountUrl, function (form) {
      var data = formToObject(form);
      return {
        action: 'password',
        current_password: data.current_password || '',
        new_password: data.new_password || '',
        new_password_confirm: data.new_password_confirm || ''
      };
    }, function (_data, form) {
      form.reset();
    });

    bindAjaxForm(account.querySelector('[data-account-notifications]'), cfg.accountUrl, function (form) {
      var data = formToObject(form);
      return {
        action: 'notifications',
        notify_messages: !!data.notify_messages,
        notify_events: !!data.notify_events,
        notify_connections: !!data.notify_connections,
        notify_digest: !!data.notify_digest
      };
    });

    account.querySelectorAll('[data-revoke-session]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        window.alert('Session management is coming soon. Sign out from this device via Log out.');
      });
    });

    var deactivate = account.querySelector('[data-deactivate]');
    if (deactivate) {
      deactivate.addEventListener('click', function () {
        window.alert('Membership deactivation is coming soon. Contact admissions for account changes.');
      });
    }
    var leave = account.querySelector('[data-leave-network]');
    if (leave) {
      leave.addEventListener('click', function () {
        window.alert('Leaving the network is coming soon. Contact admissions for account changes.');
      });
    }
  }

  if (profile) {
    bindNav(profile);
    bindAjaxForm(profile.querySelector('[data-profile-basics]'), cfg.profileUrl, function (form) {
      var data = formToObject(form);
      return {
        action: 'basics',
        display_name: data.display_name || '',
        headline: data.headline || '',
        vertical: data.vertical || '',
        city: data.city || '',
        company: data.company || ''
      };
    });

    bindAjaxForm(profile.querySelector('[data-profile-story]'), cfg.profileUrl, function (form) {
      var data = formToObject(form);
      return {
        action: 'story',
        about: data.about || '',
        bring: data.bring || '',
        seek: data.seek || '',
        markets: data.markets || '',
        languages: data.languages || ''
      };
    });

    bindAjaxForm(profile.querySelector('[data-profile-visibility]'), cfg.profileUrl, function (form) {
      var data = formToObject(form);
      return {
        action: 'visibility',
        show_in_directory: !!data.show_in_directory,
        allow_messages: !!data.allow_messages,
        show_events: !!data.show_events
      };
    });

    var previewName = profile.querySelector('[data-preview-name]');
    var previewHeadline = profile.querySelector('[data-preview-headline]');
    var nameInput = profile.querySelector('[data-sync-preview="name"]');
    var headlineInput = profile.querySelector('[data-sync-preview="headline"]');

    if (nameInput && previewName) {
      nameInput.addEventListener('input', function () {
        previewName.textContent = nameInput.value || 'Member';
      });
    }
    if (headlineInput && previewHeadline) {
      headlineInput.addEventListener('input', function () {
        previewHeadline.textContent = headlineInput.value || 'Headline';
      });
    }

    profile.querySelectorAll('[data-upload-avatar], [data-upload-cover]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        window.alert('Photo uploads are coming soon. Your initials show until media is wired.');
      });
    });
  }
})();
