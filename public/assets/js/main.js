(() => {
  'use strict';

  const header = document.querySelector('[data-site-header]');
  const toggleBtn = document.querySelector('[data-nav-toggle]');
  const closeBtn = document.querySelector('[data-drawer-close]');
  const drawer = document.querySelector('[data-mobile-drawer]');
  const backdrop = document.querySelector('[data-drawer-backdrop]');

  // Sticky navbar shadow on scroll
  const handleScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 20);
  };
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // Mobile drawer with focus trap + Escape support
  let lastFocused = null;
  const getFocusable = (container) =>
    Array.from(
      container.querySelectorAll(
        'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    );

  const openDrawer = () => {
    if (!drawer || !backdrop) return;
    lastFocused = document.activeElement;
    drawer.classList.add('is-open');
    backdrop.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';

    const focusables = getFocusable(drawer);
    if (focusables.length > 0) focusables[0].focus();
  };

  const closeDrawer = () => {
    if (!drawer || !backdrop) return;
    drawer.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    if (lastFocused instanceof HTMLElement) lastFocused.focus();
  };

  if (toggleBtn) toggleBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  if (drawer) {
    drawer.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeDrawer();
        return;
      }
      if (event.key === 'Tab') {
        const focusables = getFocusable(drawer);
        if (focusables.length === 0) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });

    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', closeDrawer);
    });
  }

  // Highlight active anchor nav link on home page
  const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
  const sectionMap = new Map();

  navLinks.forEach((link) => {
    const href = link.getAttribute('href') || '';
    const hashIdx = href.indexOf('#');
    if (hashIdx !== -1) {
      const id = href.slice(hashIdx + 1);
      const target = document.getElementById(id);
      if (target) sectionMap.set(target, link);
    }
  });

  if (sectionMap.size > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            navLinks.forEach((l) => l.classList.remove('is-active'));
            const matched = sectionMap.get(entry.target);
            if (matched) matched.classList.add('is-active');
          }
        });
      },
      { rootMargin: '-35% 0px -55% 0px' }
    );
    sectionMap.forEach((_, section) => observer.observe(section));
  }

  // Expand / collapse containers when content exceeds collapsed height (Visi, Misi, Tujuan)
  const COLLAPSED_HEIGHT = 185;
  const expandableCards = Array.from(document.querySelectorAll('[data-expandable-card]'));

  const syncExpandableCards = () => {
    expandableCards.forEach((card) => {
      const body = card.querySelector('[data-expandable-body]');
      const toggle = card.querySelector('[data-expandable-toggle]');
      const label = card.querySelector('[data-toggle-label]');
      if (!body || !toggle) return;

      const isExpanded = card.classList.contains('is-expanded');
      const fullHeight = body.scrollHeight;
      const overflows = fullHeight > COLLAPSED_HEIGHT + 4;

      if (overflows) {
        card.classList.add('is-overflowing');
        toggle.hidden = false;
        toggle.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
        body.style.maxHeight = isExpanded ? `${fullHeight}px` : `${COLLAPSED_HEIGHT}px`;
        if (label) label.textContent = isExpanded ? 'Ringkas' : 'Selengkapnya';
      } else {
        card.classList.remove('is-overflowing', 'is-expanded');
        toggle.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        body.style.maxHeight = '';
        if (label) label.textContent = 'Selengkapnya';
      }
    });
  };

  expandableCards.forEach((card) => {
    const body = card.querySelector('[data-expandable-body]');
    const toggle = card.querySelector('[data-expandable-toggle]');
    const label = card.querySelector('[data-toggle-label]');
    if (!body || !toggle) return;

    toggle.addEventListener('click', () => {
      const willExpand = !card.classList.contains('is-expanded');
      card.classList.toggle('is-expanded', willExpand);
      toggle.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
      body.style.maxHeight = willExpand ? `${body.scrollHeight}px` : `${COLLAPSED_HEIGHT}px`;
      if (label) label.textContent = willExpand ? 'Ringkas' : 'Selengkapnya';
    });
  });

  if (expandableCards.length > 0) {
    syncExpandableCards();
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(syncExpandableCards);
    }
    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(syncExpandableCards, 120);
    });
  }

  // Share button (Web Share API + clipboard fallback)
  document.querySelectorAll('[data-share-btn]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const shareData = {
        title: btn.getAttribute('data-share-title') || document.title,
        url: window.location.href,
      };
      if (navigator.share) {
        try {
          await navigator.share(shareData);
          return;
        } catch {
          // User cancelled or unavailable; fall through
        }
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
          await navigator.clipboard.writeText(window.location.href);
          const labelEl = btn.querySelector('[data-share-label]');
          if (labelEl) {
            const orig = labelEl.textContent;
            labelEl.textContent = 'Tautan Disalin';
            setTimeout(() => {
              labelEl.textContent = orig;
            }, 2000);
          }
        } catch {
          // Ignore clipboard errors
        }
      }
    });
  });

  // Scroll reveal for section headers, content blocks, and cards
  const revealTargets = document.querySelectorAll(
    '.section-header, .section__head, .section-title, .about-split > *, .vmt-card, .program-card, .step-card, .org-spotlight, .org-card, .facility-card, .news-card, .staff-card, .contact-card, .section__actions, .cta-banner, .info-banner, .filter-bar, .news-featured, .footer-grid > *'
  );

  if (revealTargets.length > 0) {
    revealTargets.forEach((el) => {
      el.classList.add('reveal');
      const parent = el.parentElement;
      if (parent && !el.classList.contains('section__head')) {
        const siblings = Array.from(parent.children).filter((child) =>
          child.matches('.about-split > *, .vmt-card, .program-card, .step-card, .org-card, .facility-card, .news-card, .staff-card, .contact-card, .footer-grid > *')
        );
        const idx = siblings.indexOf(el);
        if (idx > 0) {
          el.style.transitionDelay = `${(idx % 6) * 70}ms`;
        }
      }
    });

    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
      );

      revealTargets.forEach((el) => revealObserver.observe(el));

      document.querySelectorAll('.org-lead-wrap, .org-grid').forEach((el) => {
        revealObserver.observe(el);
      });
    } else {
      revealTargets.forEach((el) => el.classList.add('is-revealed'));
      document.querySelectorAll('.org-lead-wrap, .org-grid').forEach((el) => {
        el.classList.add('is-revealed');
      });
    }
  }
})();
