/**
* St. Francis Day & Boarding Primary School - Ntinda
* Main JavaScript File
*/

(function() {
  "use strict";

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader) return;
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled, { passive: true });
  window.addEventListener('load', toggleScrolled);

  /**
   * Accessible mobile navigation and independent dropdown toggles.
   * Keep dropdown links navigable; buttons only expand/collapse submenus.
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');
  const closeMobileNav = () => {
    document.body.classList.remove('mobile-nav-active');
    if (mobileNavToggleBtn) {
      mobileNavToggleBtn.classList.add('bi-list');
      mobileNavToggleBtn.classList.remove('bi-x');
      mobileNavToggleBtn.setAttribute('aria-expanded', 'false');
      mobileNavToggleBtn.setAttribute('aria-label', 'Open navigation menu');
    }
  };
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', () => {
      const open = document.body.classList.toggle('mobile-nav-active');
      mobileNavToggleBtn.classList.toggle('bi-list', !open);
      mobileNavToggleBtn.classList.toggle('bi-x', open);
      mobileNavToggleBtn.setAttribute('aria-expanded', String(open));
      mobileNavToggleBtn.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    });
  }
  document.querySelectorAll('#navmenu a').forEach(link => {
    link.addEventListener('click', closeMobileNav);
  });
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach((oldIcon, i) => {
    const anchor = oldIcon.closest('a');
    const item = anchor?.parentElement;
    const submenu = item?.querySelector(':scope > ul');
    if (!anchor || !submenu) return;
    oldIcon.remove();
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'dropdown-trigger';
    btn.setAttribute('aria-label', 'Toggle ' + anchor.textContent.trim() + ' submenu');
    btn.setAttribute('aria-expanded', 'false');
    submenu.id ||= 'school-submenu-' + (i + 1);
    btn.setAttribute('aria-controls', submenu.id);
    btn.innerHTML = '<i class="bi bi-chevron-down" aria-hidden="true"></i>';
    anchor.insertAdjacentElement('afterend', btn);
    btn.addEventListener('click', e => {
      e.preventDefault();
      const willOpen = !submenu.classList.contains('dropdown-active');
      // Close other open submenus so navigation stays clean
      document.querySelectorAll('.navmenu .dropdown-active').forEach(other => {
        if (other !== submenu) {
          other.classList.remove('dropdown-active');
          other.parentElement?.classList.remove('active');
          other.parentElement?.querySelector(':scope > .dropdown-trigger')?.setAttribute('aria-expanded', 'false');
        }
      });
      submenu.classList.toggle('dropdown-active', willOpen);
      item.classList.toggle('active', willOpen);
      btn.setAttribute('aria-expanded', String(willOpen));
    });
  });
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const wasMobileOpen = document.body.classList.contains('mobile-nav-active');
    closeMobileNav();
    if (wasMobileOpen && mobileNavToggleBtn) mobileNavToggleBtn.focus();
    document.querySelectorAll('.navmenu .dropdown-active').forEach(submenu => {
      submenu.classList.remove('dropdown-active');
      const btn = submenu.parentElement.querySelector(':scope > .dropdown-trigger');
      btn?.setAttribute('aria-expanded', 'false');
      submenu.parentElement.classList.remove('active');
    });
  });
  document.addEventListener('click', event => {
    if (document.body.classList.contains('mobile-nav-active') &&
        !event.target.closest('#navmenu')) closeMobileNav();
  });

  // Defer the multi-minute hero video: no network request until someone asks to play.
  const heroVideoButton = document.querySelector('.hero-video-button');
  const heroVideo = document.querySelector('.hero-container .video-background');
  if (heroVideo && heroVideoButton) {
    const icon = heroVideoButton.querySelector('.bi');
    const caption = heroVideoButton.querySelector('span');
    const source = heroVideo.querySelector('source[data-src]');
    const update = (playing) => {
      heroVideo.closest('.hero-container').classList.toggle('is-playing', playing);
      heroVideoButton.setAttribute('aria-pressed', String(playing));
      heroVideoButton.setAttribute('aria-label', playing ? 'Pause the school film' : 'Play the school film');
      icon.className = 'bi ' + (playing ? 'bi-pause-fill' : 'bi-play-fill');
      caption.textContent = playing ? 'Pause the school film' : 'Watch the school film';
    };
    heroVideoButton.addEventListener('click', async () => {
      if (!heroVideo.paused) { heroVideo.pause(); update(false); return; }
      if (source && source.dataset.src) {
        source.src = source.dataset.src;
        delete source.dataset.src;
        heroVideo.load();
      }
      try { await heroVideo.play(); update(true); }
      catch { update(false); caption.textContent = 'Video unavailable — please try again'; }
    });
    heroVideo.addEventListener('ended', () => update(false));
    document.addEventListener('visibilitychange', () => {
      if (document.hidden && !heroVideo.paused) { heroVideo.pause(); update(false); }
    });
  }

  /**
   * Branded Page Loader — smooth minimum visibility (~550ms) with 1.8s max safety cap
   */
  const sfLoader = document.querySelector('#sf-loader');
  if (sfLoader) {
    const startTime = performance.now();
    const minDisplayMs = 550;
    let dismissed = false;

    const scheduleHide = () => {
      if (dismissed) return;
      const elapsed = performance.now() - startTime;
      const remaining = Math.max(0, minDisplayMs - elapsed);
      setTimeout(() => {
        if (dismissed) return;
        dismissed = true;
        sfLoader.classList.add('is-hidden');
        setTimeout(() => sfLoader.remove(), 400);
      }, remaining);
    };

    if (document.readyState === 'complete') {
      scheduleHide();
    } else {
      window.addEventListener('load', scheduleHide, { once: true });
      setTimeout(scheduleHide, 1800);
    }
  }

  /**
   * Legacy Preloader fallback
   */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove();
    });
  }

  /**
   * Scroll top button
   */
  const scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  if (scrollTop) {
    scrollTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // Footer back-to-top button(s) & dynamic copyright year
  document.querySelectorAll('[data-back-to-top]').forEach(btn => {
    btn.addEventListener('click', () => {
      const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    });
  });

  const currentYear = String(new Date().getFullYear());
  document.querySelectorAll('[data-current-year]').forEach(el => {
    el.textContent = currentYear;
  });

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop, { passive: true });

  /**
   * Animation on scroll — fast, restrained motion (disabled on reduced-motion & small screens)
   */
  function aosInit() {
    if (typeof AOS === 'undefined') return;
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isSmallDevice = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
    AOS.init({
      duration: reducedMotion ? 0 : 240,
      offset: 30,
      easing: 'ease-out',
      once: true,
      mirror: false,
      disable: reducedMotion || isSmallDevice
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', aosInit);
  } else {
    aosInit();
  }

  /**
   * Vanilla JS Event Filtering with Empty State (Home & Events pages)
   */
  const eventFiltersContainer = document.querySelector('.event-filters');
  const eventsList = document.querySelector('#events-list');
  if (eventFiltersContainer && eventsList) {
    const selects = eventFiltersContainer.querySelectorAll('select');
    if (selects.length >= 2) {
      const monthSelect = selects[0];
      const categorySelect = selects[1];

      let emptyMsg = eventsList.parentElement.querySelector('.events-empty-state');
      if (!emptyMsg) {
        emptyMsg = document.createElement('div');
        emptyMsg.className = 'events-empty-state';
        emptyMsg.setAttribute('role', 'status');
        emptyMsg.hidden = true;
        emptyMsg.innerHTML = '<p>No archived school events match your selected filters.</p><button type="button" class="btn btn-outline-primary btn-sm">Reset Filters</button>';
        emptyMsg.querySelector('button').addEventListener('click', () => {
          monthSelect.selectedIndex = 0;
          categorySelect.selectedIndex = 0;
          filterEvents();
        });
        eventsList.insertAdjacentElement('afterend', emptyMsg);
      }

      const filterEvents = () => {
        const selectedMonth = monthSelect.value;
        const selectedCategory = categorySelect.value;
        let visibleCount = 0;
        eventsList.querySelectorAll('.event-card-wrapper').forEach(card => {
          const month = card.dataset.month || '';
          const category = card.dataset.category || '';
          const show =
            (selectedMonth === 'All Months' || month === selectedMonth) &&
            (selectedCategory === 'All Categories' || category === selectedCategory);
          card.style.display = show ? '' : 'none';
          if (show) visibleCount++;
        });
        emptyMsg.hidden = visibleCount > 0;
      };
      monthSelect.addEventListener('change', filterEvents);
      categorySelect.addEventListener('change', filterEvents);
    }
  }

  /**
   * Initiate Pure Counter
   */
  if (typeof PureCounter !== 'undefined') {
    new PureCounter();
  }

  /**
   * Init isotope layout and filters
   */
  if (typeof Isotope !== 'undefined' && typeof imagesLoaded !== 'undefined') {
    document.querySelectorAll('.isotope-layout').forEach(function(isotopeItem) {
      let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
      let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
      let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

      let initIsotope;
      imagesLoaded(isotopeItem.querySelector('.isotope-container'), function() {
        initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
          itemSelector: '.isotope-item',
          layoutMode: layout,
          filter: filter,
          sortBy: sort
        });
      });

      isotopeItem.querySelectorAll('.isotope-filters li').forEach(function(filters) {
        filters.setAttribute('role', 'button');
        filters.setAttribute('tabindex', '0');
        const applyFilter = function() {
          const active = isotopeItem.querySelector('.isotope-filters .filter-active');
          if (active) active.classList.remove('filter-active');
          filters.classList.add('filter-active');
          if (initIsotope) {
            initIsotope.arrange({
              filter: filters.getAttribute('data-filter')
            });
          }
          if (typeof AOS !== 'undefined') {
            AOS.refresh();
          }
        };
        filters.addEventListener('click', applyFilter, false);
        filters.addEventListener('keydown', function(e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            applyFilter();
          }
        });
      });
    });
  }

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    if (typeof Swiper === 'undefined') return;
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let configEl = swiperElement.querySelector(".swiper-config");
      if (!configEl) return;
      let config = JSON.parse(configEl.innerHTML.trim());

      if (swiperElement.classList.contains("swiper-tab") && typeof initSwiperWithCustomPagination === 'function') {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Initiate glightbox
   */
  if (typeof GLightbox !== 'undefined') {
    GLightbox({
      selector: '.glightbox'
    });
  }

  /**
   * Prevent digits in person name fields across all public forms (Contact, Admissions, Application Form)
   */
  document.querySelectorAll('input[name="name"], input[name$="_name"], input[name="surname"], input[name="given_name"], input[name="other_names"]').forEach(input => {
    input.addEventListener('input', () => {
      if (/\d/.test(input.value)) {
        input.value = input.value.replace(/\d+/g, '');
      }
    });
  });

  /**
   * Shared Footer Newsletter Validation & Submission
   */
  document.querySelectorAll('.footer-newsletter-form').forEach(function(form) {
    const emailInput = form.querySelector('input[type="email"]');
    if (!emailInput) return;

    function clearMessages() {
      emailInput.classList.remove('newsletter-error');
      form.querySelectorAll('.newsletter-error-msg, .newsletter-success-msg').forEach(el => el.remove());
    }

    emailInput.addEventListener('input', clearMessages);

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      clearMessages();

      const email = emailInput.value.replace(/[\u0000-\u001F\u007F<>]/g, '').trim().toLowerCase().slice(0, 180);
      emailInput.value = email;
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

      if (!email || !emailRegex.test(email)) {
        emailInput.classList.add('newsletter-error');
        const err = document.createElement('div');
        err.className = 'newsletter-error-msg';
          err.setAttribute('role', 'alert');
        err.textContent = 'Please enter a valid email address.';
        form.appendChild(err);
        return;
      }

      const action = form.getAttribute('action') || 'forms/newsletter.php';
      const formData = new FormData(form);
      const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
      const originalLabel = submitBtn ? (submitBtn.tagName === 'BUTTON' ? submitBtn.textContent : submitBtn.value) : '';

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        if (submitBtn.tagName === 'BUTTON') submitBtn.textContent = 'Subscribing…';
        else submitBtn.value = 'Subscribing…';
      }

      fetch(action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => { if (!res.ok) throw new Error('The newsletter service is unavailable. Please call the school.'); return res.json(); })
      .then(data => {
        if (data && data.success) {
          const msg = document.createElement('div');
          msg.className = 'newsletter-success-msg';
          msg.setAttribute('role', 'status');
          msg.textContent = data.message || 'Subscribed successfully!';
          form.appendChild(msg);
          form.reset();
        } else {
          const err = document.createElement('div');
          err.className = 'newsletter-error-msg';
          err.setAttribute('role', 'alert');
          err.textContent = (data && data.message) ? data.message : 'Subscription failed. Please try again.';
          form.appendChild(err);
        }
      })
      .catch(() => {
        const msg = document.createElement('div');
        msg.className = 'newsletter-error-msg';
        msg.setAttribute('role', 'alert');
        msg.textContent = 'We could not confirm your subscription. Please try again or contact the school.';
        form.appendChild(msg);
      })
      .finally(() => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.removeAttribute('aria-busy');
          if (submitBtn.tagName === 'BUTTON') submitBtn.textContent = originalLabel;
          else submitBtn.value = originalLabel;
        }
      });
    });
  });

})();
