/**
 * JEWJ Technical Consultants Limited - Frontend Interactions & Animations (Vanilla JS)
 */
document.addEventListener('DOMContentLoaded', () => {
  // -------------------------------------------------------
  // 1. Page Progress Bar & Branded Loading Overlay
  // -------------------------------------------------------
  const loaderBar = document.createElement('div');
  loaderBar.className = 'page-loader-bar active';
  loaderBar.style.width = '45%';
  document.body.appendChild(loaderBar);

  const loaderOverlay = document.createElement('div');
  loaderOverlay.className = 'jewj-loading-overlay';
  loaderOverlay.innerHTML = `
    <div class="jewj-loader-box">
      <div class="jewj-spinner-ring"></div>
      <div class="jewj-loader-text">Loading...</div>
    </div>
  `;
  document.body.appendChild(loaderOverlay);

  const loaderTextEl = loaderOverlay.querySelector('.jewj-loader-text');

  window.showLoader = (text = 'Loading...') => {
    if (loaderTextEl) loaderTextEl.textContent = text;
    loaderOverlay.classList.add('active');
    loaderBar.classList.add('active');
    loaderBar.style.width = '75%';
  };

  window.hideLoader = () => {
    loaderOverlay.classList.remove('active');
    loaderBar.style.width = '100%';
    setTimeout(() => {
      loaderBar.classList.remove('active');
      loaderBar.style.width = '0%';
    }, 280);
  };

  // Finish initial page-load progress bar smoothly
  requestAnimationFrame(() => {
    loaderBar.style.width = '100%';
    setTimeout(() => {
      loaderBar.classList.remove('active');
      loaderBar.style.width = '0%';
    }, 320);
  });

  // Reset loaders when returning via browser Back/Forward cache
  window.addEventListener('pageshow', () => {
    window.hideLoader();
  });

  // Show top progress bar on internal page navigation
  document.querySelectorAll('a[href]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href') || '';
      if (
        !href ||
        href.startsWith('#') ||
        href.startsWith('mailto:') ||
        href.startsWith('tel:') ||
        link.target === '_blank' ||
        e.ctrlKey ||
        e.metaKey ||
        e.shiftKey
      ) {
        return;
      }
      loaderBar.classList.add('active');
      loaderBar.style.width = '72%';
    });
  });

  // Image load shimmer cleanup
  document.querySelectorAll('.card-media img, .gallery-item img').forEach((img) => {
    if (img.complete) {
      img.classList.add('loaded');
    } else {
      img.addEventListener('load', () => img.classList.add('loaded'));
      img.addEventListener('error', () => img.classList.add('loaded'));
    }
  });

  // -------------------------------------------------------
  // 2. Animated Mobile Hamburger Navigation
  // -------------------------------------------------------
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  if (navToggle && mainNav) {
    const closeMobileNav = () => {
      mainNav.classList.remove('open');
      navToggle.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };

    navToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = mainNav.classList.toggle('open');
      navToggle.classList.toggle('is-open', isOpen);
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    mainNav.querySelectorAll('a').forEach((navLink) => {
      navLink.addEventListener('click', () => closeMobileNav());
    });

    document.addEventListener('click', (e) => {
      if (mainNav.classList.contains('open') && !mainNav.contains(e.target) && !navToggle.contains(e.target)) {
        closeMobileNav();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mainNav.classList.contains('open')) {
        closeMobileNav();
      }
    });
  }

  // -------------------------------------------------------
  // 2b. Admin Portal Mobile Sidebar Drawer
  // -------------------------------------------------------
  const adminNavToggle = document.getElementById('adminNavToggle');
  const adminSidebar = document.getElementById('adminSidebar');
  const adminSidebarBackdrop = document.getElementById('adminSidebarBackdrop');
  const adminSidebarClose = document.getElementById('adminSidebarClose');
  if (adminNavToggle && adminSidebar) {
    const setAdminSidebarOpen = (open) => {
      adminSidebar.classList.toggle('open', open);
      if (adminSidebarBackdrop) adminSidebarBackdrop.classList.toggle('open', open);
      adminNavToggle.classList.toggle('is-open', open);
      adminNavToggle.setAttribute('aria-expanded', String(open));
    };

    adminNavToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      setAdminSidebarOpen(!adminSidebar.classList.contains('open'));
    });

    if (adminSidebarClose) {
      adminSidebarClose.addEventListener('click', () => setAdminSidebarOpen(false));
    }
    if (adminSidebarBackdrop) {
      adminSidebarBackdrop.addEventListener('click', () => setAdminSidebarOpen(false));
    }

    adminSidebar.querySelectorAll('.admin-nav a').forEach((link) => {
      link.addEventListener('click', () => setAdminSidebarOpen(false));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && adminSidebar.classList.contains('open')) {
        setAdminSidebarOpen(false);
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 860 && adminSidebar.classList.contains('open')) {
        setAdminSidebarOpen(false);
      }
    });
  }

  // Timetable Day Tabs
  document.querySelectorAll('[data-day-tabs]').forEach((group) => {
    const tabs = group.querySelectorAll('.day-tab');
    const panels = group.querySelectorAll('.day-panel');
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.day;
        tabs.forEach((t) => t.classList.remove('active'));
        panels.forEach((p) => p.classList.remove('active'));
        tab.classList.add('active');
        const activePanel = group.querySelector(`.day-panel[data-day="${target}"]`);
        if (activePanel) activePanel.classList.add('active');
      });
    });
  });

  // Generic Category Filter (Events, Gallery, Updates, Projects)
  document.querySelectorAll('[data-filter-group]').forEach((filterBar) => {
    const targetSelector = filterBar.dataset.filterGroup;
    const items = document.querySelectorAll(targetSelector);
    const buttons = filterBar.querySelectorAll('.filter-btn');

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        buttons.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');

        items.forEach((item) => {
          const cats = (item.dataset.category || '').split('|');
          if (filter === 'all' || cats.includes(filter)) {
            item.style.display = '';
            item.classList.remove('is-revealing');
            void item.offsetWidth;
            item.classList.add('is-revealing');
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  });

  // Modal Open/Close
  window.openModal = (modalId) => {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('open');
  };
  window.closeModal = (modalId) => {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('open');
  };

  document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.remove('open');
    });
  });
  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.modal');
      if (modal) modal.classList.remove('open');
    });
  });

  // Event RSVP Trigger Buttons
  document.querySelectorAll('[data-rsvp-event]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.rsvpEvent;
      const title = btn.dataset.eventTitle || 'Event';
      const idInput = document.getElementById('rsvpEventId');
      const titleEl = document.getElementById('rsvpEventTitle');
      const msgEl = document.getElementById('rsvpFormMsg');
      if (idInput) idInput.value = id;
      if (titleEl) titleEl.textContent = title;
      if (msgEl) {
        msgEl.className = 'form-msg';
        msgEl.textContent = '';
      }
      window.openModal('rsvpModal');
    });
  });

  // Program Application Trigger Buttons
  document.querySelectorAll('[data-apply-schedule]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.applySchedule;
      const title = btn.dataset.scheduleTitle || 'Program';
      const idInput = document.getElementById('applyScheduleId');
      const titleEl = document.getElementById('applyScheduleTitle');
      const msgEl = document.getElementById('applyFormMsg');
      if (idInput) idInput.value = id;
      if (titleEl) titleEl.textContent = title;
      if (msgEl) {
        msgEl.className = 'form-msg';
        msgEl.textContent = '';
      }
      window.openModal('applyModal');
    });
  });

  // Photo Gallery Lightbox
  document.querySelectorAll('.gallery-item[data-lightbox-src]').forEach((item) => {
    item.addEventListener('click', () => {
      const img = document.getElementById('lightboxImg');
      const title = document.getElementById('lightboxTitle');
      const cap = document.getElementById('lightboxCaption');
      if (img) img.src = item.dataset.lightboxSrc;
      if (title) title.textContent = item.dataset.lightboxTitle || '';
      if (cap) cap.textContent = item.dataset.lightboxCaption || '';
      window.openModal('lightboxModal');
    });
  });

  // AJAX Form Submissions (RSVP, Program Apply, Contact)
  document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgBox = form.querySelector('.form-msg');
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.textContent : 'Submit';

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('is-loading');
        submitBtn.textContent = 'Submitting...';
      }
      if (msgBox) {
        msgBox.className = 'form-msg';
        msgBox.textContent = '';
      }

      try {
        const res = await fetch(form.getAttribute('action') || 'api/submit.php', {
          method: 'POST',
          body: new FormData(form),
        });
        const data = await res.json();
        if (msgBox) {
          msgBox.className = 'form-msg ' + (data.ok ? 'success' : 'error');
          msgBox.textContent = data.message || (data.ok ? 'Submitted successfully.' : 'Submission failed.');
        }
        if (data.ok) {
          form.reset();
        }
      } catch (err) {
        if (msgBox) {
          msgBox.className = 'form-msg error';
          msgBox.textContent = 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.classList.remove('is-loading');
          submitBtn.textContent = originalText;
        }
      }
    });
  });

  // Standard (non-AJAX) Form Submissions: show button spinner & loader overlay
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  document.querySelectorAll('select[data-auto-submit]').forEach((sel) => {
    sel.addEventListener('change', () => {
      if (sel.form) {
        window.showLoader('Updating...');
        sel.form.submit();
      }
    });
  });

  document.querySelectorAll('form:not([data-ajax-form])').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (e.defaultPrevented) return;
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;
      }
      window.showLoader('Processing...');
    });
  });
});
