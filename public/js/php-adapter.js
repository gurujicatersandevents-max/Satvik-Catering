/* PHP integration: form submissions and locally hosted, silent video previews. */
(() => {
  'use strict';

  function setupForm(id, statusId) {
    const form = document.getElementById(id);
    const status = document.getElementById(statusId);
    if (!form || !status) return;
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const button = form.querySelector('button[type="submit"], button:not([type])');
      if (button?.disabled) return;
      if (button) button.disabled = true;
      status.classList.remove('text-success', 'text-danger');
      status.setAttribute('role', 'status');
      status.textContent = 'Submitting…';
      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json' },
          credentials: 'same-origin'
        });
        const result = await response.json();
        const success = response.ok && result.ok;
        status.classList.toggle('text-success', success);
        status.classList.toggle('text-danger', !success);
        status.textContent = result.message || (success ? 'Thank you!' : 'Please check your details.');
        if (success) form.reset();
      } catch (error) {
        status.classList.add('text-danger');
        status.textContent = 'Unable to submit. Check your connection and try again.';
      } finally {
        if (button) button.disabled = false;
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupForm('contactForm', 'msgSubmit');
    setupForm('newslettersForm', 'newsletterStatus');

    const dialog = document.getElementById('satvikVideoDialog');
    const player = document.getElementById('satvikModalVideo');
    if (dialog && player) {
      document.querySelectorAll('a.popup-video').forEach(link => {
        link.addEventListener('click', event => {
          if (!dialog.showModal) return;
          event.preventDefault();
          player.src = link.getAttribute('href');
          dialog.showModal();
          player.play().catch(() => { });
        });
      });
      dialog.addEventListener('close', () => {
        player.pause();
        player.removeAttribute('src');
        player.load();
      });
      dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
      });
    }
    // Remove an interrupted loader after the rest of the page has become available.
    window.setTimeout(() => document.querySelector('.preloader')?.setAttribute('hidden', 'hidden'), 8000);
  });
})();
