/**
 * Sonakshi Industries Portal — Vanilla UI Controller
 * Handles:
 *  - Light/Dark theme switch (instant flip without transition flash + themechange event)
 *  - Mobile sidebar drawer (Escape + backdrop + focus return)
 *  - Native <dialog> modals & slide-over PDF Preview Drawer
 *  - One-click Drawing-Number Copy with in-place icon+text swap
 *  - Live Drawing-Number blueprint preview on drawing-number.php
 *  - Drag-and-drop PDF upload validation (extension + 2 MB cap)
 *  - Accessible password visibility toggle
 *  - Flash toast notifications (pause on hover, manual dismiss)
 *  - Accessible form validation with focusable error summary
 */

(function () {
  'use strict';

  /* ------------------------------------------------------------------------
   * 1. Theme Manager (no-transition flip per ui-animation)
   * ------------------------------------------------------------------------ */
  function getTheme() {
    return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function applyTheme(nextTheme) {
    const root = document.documentElement;
    root.setAttribute('data-theme-switching', '');
    root.setAttribute('data-theme', nextTheme);
    try {
      localStorage.setItem('sonakshi-theme', nextTheme);
    } catch (_) {}
    void document.body.offsetHeight; // Force reflow so flip is instant
    requestAnimationFrame(() => root.removeAttribute('data-theme-switching'));

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      const isDark = nextTheme === 'dark';
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      const swap = btn.querySelector('.t-icon-swap');
      if (swap) {
        swap.setAttribute('data-state', isDark ? 'b' : 'a');
      }
    });

    window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: nextTheme } }));
  }

  function initThemeToggles() {
    const current = getTheme();
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      const isDark = current === 'dark';
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      const swap = btn.querySelector('.t-icon-swap');
      if (swap) {
        swap.setAttribute('data-state', isDark ? 'b' : 'a');
      }
      btn.addEventListener('click', () => {
        applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 2. Mobile Sidebar Drawer
   * ------------------------------------------------------------------------ */
  function initSidebarDrawer() {
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtn = document.querySelector('[data-sidebar-close]');
    if (!sidebar || !backdrop || !openBtn) return;

    function open() {
      sidebar.classList.add('is-open');
      backdrop.classList.add('is-open');
      openBtn.setAttribute('aria-expanded', 'true');
      const firstLink = sidebar.querySelector('a, button');
      if (firstLink) firstLink.focus();
    }

    function close() {
      sidebar.classList.remove('is-open');
      backdrop.classList.remove('is-open');
      openBtn.setAttribute('aria-expanded', 'false');
      openBtn.focus();
    }

    openBtn.addEventListener('click', open);
    backdrop.addEventListener('click', close);
    if (closeBtn) closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
        close();
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 3. Native <dialog> Modals & PDF Preview Drawer
   * ------------------------------------------------------------------------ */
  function initDialogs() {
    const openers = new WeakMap();

    document.querySelectorAll('dialog').forEach((dlg) => {
      dlg.addEventListener('click', (e) => {
        if (e.target === dlg) {
          dlg.close();
        }
      });
      dlg.addEventListener('close', () => {
        const opener = openers.get(dlg);
        if (opener && typeof opener.focus === 'function') {
          opener.focus();
        }
        if (dlg.classList.contains('pdf-drawer')) {
          const frame = dlg.querySelector('iframe');
          if (frame) frame.src = 'about:blank';
        }
      });
    });

    document.addEventListener('click', (e) => {
      const closeTrigger = e.target.closest('[data-dialog-close]');
      if (closeTrigger) {
        const dlg = closeTrigger.closest('dialog');
        if (dlg) dlg.close();
        return;
      }

      // PDF Preview Drawer trigger
      const pdfTrigger = e.target.closest('[data-pdf-preview]');
      if (pdfTrigger) {
        e.preventDefault();
        const drawer = document.getElementById('pdfPreviewDrawer');
        if (!drawer) return;
        const previewUrl = pdfTrigger.getAttribute('data-pdf-preview');
        const downloadUrl = pdfTrigger.getAttribute('data-pdf-download') || previewUrl;
        const title = pdfTrigger.getAttribute('data-pdf-title') || 'Drawing PDF Preview';

        const titleEl = drawer.querySelector('[data-pdf-drawer-title]');
        const frame = drawer.querySelector('[data-pdf-drawer-frame]');
        const openNew = drawer.querySelector('[data-pdf-drawer-open]');
        const dlBtn = drawer.querySelector('[data-pdf-drawer-download]');

        if (titleEl) titleEl.textContent = title;
        if (frame) frame.src = previewUrl;
        if (openNew) openNew.href = previewUrl;
        if (dlBtn) dlBtn.href = downloadUrl;

        openers.set(drawer, pdfTrigger);
        drawer.showModal();
        return;
      }

      // Generic confirm / form modal trigger
      const modalTrigger = e.target.closest('[data-dialog-open]');
      if (modalTrigger) {
        const targetId = modalTrigger.getAttribute('data-dialog-open');
        const dlg = document.getElementById(targetId);
        if (!dlg) return;

        // Populate bound data fields inside the modal
        Array.from(modalTrigger.attributes).forEach((attr) => {
          if (!attr.name.startsWith('data-fill-')) return;
          const key = attr.name.slice('data-fill-'.length);
          dlg.querySelectorAll(`[data-slot="${key}"]`).forEach((el) => {
            if (el.tagName === 'INPUT' || el.tagName === 'SELECT' || el.tagName === 'TEXTAREA') {
              if (el.type === 'checkbox') {
                el.checked = attr.value === '1' || attr.value === 'true';
              } else {
                el.value = attr.value;
              }
            } else {
              el.textContent = attr.value;
            }
          });
        });

        openers.set(dlg, modalTrigger);
        dlg.showModal();
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 4. One-Click Drawing-Number Copy (In-Place Confirmation)
   * ------------------------------------------------------------------------ */
  function initCopyButtons() {
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-copy-text]');
      if (!btn) return;

      const text = btn.getAttribute('data-copy-text') || '';
      if (!text) return;

      let copied = false;
      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(text);
          copied = true;
        }
      } catch (_) {}

      if (!copied) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
          document.execCommand('copy');
          copied = true;
        } catch (_) {}
        document.body.removeChild(ta);
      }

      if (!copied) return;

      const swap = btn.querySelector('.t-icon-swap');
      const label = btn.querySelector('[data-copy-label]');
      const prevTimer = btn._copyTimer;
      if (prevTimer) clearTimeout(prevTimer);

      btn.classList.add('is-copied');
      if (swap) swap.setAttribute('data-state', 'b');
      if (label) label.textContent = 'Copied';

      btn._copyTimer = setTimeout(() => {
        btn.classList.remove('is-copied');
        if (swap) swap.setAttribute('data-state', 'a');
        if (label) label.textContent = 'Copy';
      }, 1700);
    });
  }

  /* ------------------------------------------------------------------------
   * 5. Live Drawing-Number Blueprint Preview
   * ------------------------------------------------------------------------ */
  function initDrawingNumberPreview() {
    const previewEl = document.getElementById('dwgPreviewCode');
    const form = document.getElementById('drawingNumberForm');
    if (!previewEl || !form) return;

    const fields = [
      { id: 'company_name', placeholder: '•' },
      { id: 'dwg_sheet_size', placeholder: '•' },
      { id: 'product_source', placeholder: '•' },
      { id: 'product_category', placeholder: '•' },
      { id: 'product_group', placeholder: '••' },
      { id: 'dwg_type', placeholder: '•' },
    ];

    function update() {
      const prefix = fields
        .map((f) => {
          const el = form.querySelector(`[name="${f.id}"]`);
          const val = el ? el.value.trim() : '';
          return val !== '' ? val : `<span class="dwg-preview__placeholder">${f.placeholder}</span>`;
        })
        .join('');
      previewEl.innerHTML = `${prefix}<span class="dwg-preview__placeholder">XXX</span>-R0`;
    }

    fields.forEach((f) => {
      const el = form.querySelector(`[name="${f.id}"]`);
      if (el) el.addEventListener('change', update);
    });
    update();
  }

  /* ------------------------------------------------------------------------
   * 6. Drag-and-Drop PDF Upload Zone
   * ------------------------------------------------------------------------ */
  function initDropzones() {
    const MAX_BYTES = 2 * 1024 * 1024;
    document.querySelectorAll('[data-dropzone]').forEach((zone) => {
      const input = zone.querySelector('input[type="file"]');
      const selectedBadge = zone.querySelector('[data-dropzone-selected]');
      const errorEl = zone.parentElement.querySelector('[data-dropzone-error]');
      if (!input) return;

      function renderFile(file) {
        if (errorEl) errorEl.textContent = '';
        if (!file) {
          if (selectedBadge) {
            selectedBadge.hidden = true;
            selectedBadge.textContent = '';
          }
          return;
        }
        const ext = file.name.split('.').pop().toLowerCase();
        if (ext !== 'pdf') {
          input.value = '';
          if (selectedBadge) selectedBadge.hidden = true;
          if (errorEl) errorEl.textContent = 'Only PDF files (.pdf) are supported.';
          return;
        }
        if (file.size > MAX_BYTES) {
          input.value = '';
          if (selectedBadge) selectedBadge.hidden = true;
          if (errorEl) errorEl.textContent = 'File exceeds the 2 MB maximum limit.';
          return;
        }
        const sizeKb = Math.max(1, Math.round(file.size / 1024));
        if (selectedBadge) {
          selectedBadge.hidden = false;
          selectedBadge.textContent = `${file.name} (${sizeKb} KB)`;
        }
      }

      input.addEventListener('change', () => renderFile(input.files[0]));

      ['dragenter', 'dragover'].forEach((ev) => {
        zone.addEventListener(ev, (e) => {
          e.preventDefault();
          zone.classList.add('is-dragover');
        });
      });

      ['dragleave', 'drop'].forEach((ev) => {
        zone.addEventListener(ev, (e) => {
          e.preventDefault();
          zone.classList.remove('is-dragover');
        });
      });

      zone.addEventListener('drop', (e) => {
        const files = e.dataTransfer && e.dataTransfer.files;
        if (!files || !files.length) return;
        try {
          const dt = new DataTransfer();
          dt.items.add(files[0]);
          input.files = dt.files;
        } catch (_) {}
        renderFile(files[0]);
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 7. Accessible Password Visibility Toggles
   * ------------------------------------------------------------------------ */
  function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const wrapper = btn.closest('.input-password');
        const input = wrapper ? wrapper.querySelector('input') : null;
        if (!input) return;
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        btn.setAttribute('aria-pressed', String(!showing));
        btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        const swap = btn.querySelector('.t-icon-swap');
        if (swap) swap.setAttribute('data-state', showing ? 'a' : 'b');
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 8. Toast Notifications (Session Flash Messages)
   * ------------------------------------------------------------------------ */
  function showToast(type, message) {
    let stack = document.getElementById('toastStack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'toastStack';
      stack.className = 'toast-stack';
      stack.setAttribute('aria-live', 'polite');
      stack.setAttribute('aria-atomic', 'false');
      document.body.appendChild(stack);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast--${type || 'info'}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const msg = document.createElement('div');
    msg.className = 'toast__msg';
    msg.textContent = message;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'toast__close';
    closeBtn.setAttribute('aria-label', 'Dismiss notification');
    closeBtn.innerHTML = '<svg class="icon icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

    toast.appendChild(msg);
    toast.appendChild(closeBtn);
    stack.appendChild(toast);

    let timer = null;
    function dismiss() {
      if (timer) clearTimeout(timer);
      toast.classList.add('is-leaving');
      setTimeout(() => toast.remove(), 170);
    }

    closeBtn.addEventListener('click', dismiss);
    toast.addEventListener('mouseenter', () => { if (timer) clearTimeout(timer); });
    toast.addEventListener('mouseleave', () => { timer = setTimeout(dismiss, 3200); });
    timer = setTimeout(dismiss, 4800);
  }

  function initFlashes() {
    const dataEl = document.getElementById('flashMessagesData');
    if (!dataEl) return;
    try {
      const items = JSON.parse(dataEl.textContent || '[]');
      if (Array.isArray(items)) {
        items.forEach((item) => {
          if (item && item.message) showToast(item.type, item.message);
        });
      }
    } catch (_) {}
  }

  /* ------------------------------------------------------------------------
   * 9. Accessible Form Validation + Focusable Error Summary
   * ------------------------------------------------------------------------ */
  function initFormValidation() {
    document.querySelectorAll('form[data-validate]').forEach((form) => {
      form.setAttribute('novalidate', '');
      form.addEventListener('submit', (e) => {
        const errors = [];
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('.field-error[data-client-error]').forEach((el) => el.remove());

        const controls = form.querySelectorAll('input, select, textarea');
        controls.forEach((field) => {
          if (field.disabled || field.type === 'hidden') return;
          if (!field.checkValidity()) {
            field.classList.add('is-invalid');
            const labelEl = field.id ? form.querySelector(`label[for="${field.id}"]`) : null;
            const labelText = labelEl ? labelEl.textContent.replace('*', '').trim() : (field.name || 'Field');
            const customMsg = field.getAttribute('data-error-msg') || field.validationMessage || `${labelText} is required.`;
            errors.push({ id: field.id, label: labelText, message: customMsg });

            const err = document.createElement('span');
            err.className = 'field-error';
            err.setAttribute('data-client-error', '1');
            err.textContent = customMsg;
            const container = field.closest('.form-group') || field.parentElement;
            if (container) container.appendChild(err);
          }
        });

        let summary = form.querySelector('[data-error-summary]');
        if (errors.length > 0) {
          e.preventDefault();
          if (!summary) {
            summary = document.createElement('div');
            summary.className = 'alert alert--error';
            summary.setAttribute('role', 'alert');
            summary.setAttribute('tabindex', '-1');
            summary.setAttribute('data-error-summary', '1');
            form.prepend(summary);
          }
          const listHtml = errors
            .map((err) => err.id
              ? `<li><a href="#${err.id}">${err.message}</a></li>`
              : `<li>${err.message}</li>`)
            .join('');
          summary.innerHTML = `<div><strong>Please fix the following before submitting:</strong><ul class="error-summary__list">${listHtml}</ul></div>`;
          summary.focus();
        } else if (summary) {
          summary.remove();
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 2b. Public Corporate Mobile Menu Toggle
   * ------------------------------------------------------------------------ */
  function initSiteMobileNav() {
    const toggle = document.querySelector('[data-site-menu-toggle]');
    const nav = document.getElementById('siteMobileNav');
    if (!toggle || !nav) return;

    function setOpen(open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
    }

    toggle.addEventListener('click', () => {
      setOpen(!nav.classList.contains('is-open'));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  /* Boot */
  document.addEventListener('DOMContentLoaded', () => {
    initThemeToggles();
    initSidebarDrawer();
    initSiteMobileNav();
    initDialogs();
    initCopyButtons();
    initDrawingNumberPreview();
    initDropzones();
    initPasswordToggles();
    initFlashes();
    initFormValidation();
  });

  window.SonakshiUI = { showToast, getTheme, applyTheme };
})();
