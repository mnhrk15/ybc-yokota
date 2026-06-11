(() => {
  const header = document.getElementById('siteHeader');
  const toTop  = document.getElementById('toTop');
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let ticking = false;
  const update = () => {
    const y = window.scrollY;
    if (header) header.classList.toggle('is-shrink', y > 80);
    if (toTop)  toTop.classList.toggle('is-visible', y > 400);
    ticking = false;
  };
  const onScroll = () => {
    if (!ticking) {
      requestAnimationFrame(update);
      ticking = true;
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  update();

  if (toTop) {
    toTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
    });
  }

  /* ---------- mobile menu ---------- */
  const navToggle  = document.getElementById('navToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const mainEl     = document.getElementById('main');
  const footerEl   = document.querySelector('.site-footer');
  let prevBodyOverflow = '';
  let pendingCloseTimer = null;
  let pendingCloseHandler = null;

  const finalizeClose = () => {
    if (!mobileMenu) return;
    mobileMenu.hidden = true;
    if (pendingCloseHandler) {
      mobileMenu.removeEventListener('transitionend', pendingCloseHandler);
      pendingCloseHandler = null;
    }
    if (pendingCloseTimer) {
      clearTimeout(pendingCloseTimer);
      pendingCloseTimer = null;
    }
  };

  const setMenu = (open) => {
    if (!navToggle || !mobileMenu) return;
    navToggle.setAttribute('aria-expanded', String(open));
    navToggle.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
    if (open) {
      finalizeClose();
      prevBodyOverflow = document.body.style.overflow;
      mobileMenu.hidden = false;
      requestAnimationFrame(() => mobileMenu.setAttribute('data-open', 'true'));
      document.body.style.overflow = 'hidden';
      if (mainEl) mainEl.inert = true;
      if (footerEl) footerEl.inert = true;
      const firstLink = mobileMenu.querySelector('a');
      if (firstLink) setTimeout(() => firstLink.focus(), 120);
    } else {
      mobileMenu.removeAttribute('data-open');
      document.body.style.overflow = prevBodyOverflow;
      if (mainEl) mainEl.inert = false;
      if (footerEl) footerEl.inert = false;
      pendingCloseHandler = (e) => {
        if (e.target !== mobileMenu || e.propertyName !== 'opacity') return;
        finalizeClose();
      };
      mobileMenu.addEventListener('transitionend', pendingCloseHandler);
      pendingCloseTimer = setTimeout(finalizeClose, 450);
      navToggle.focus();
    }
  };

  if (navToggle) {
    navToggle.addEventListener('click', () => {
      const open = navToggle.getAttribute('aria-expanded') === 'true';
      setMenu(!open);
    });
  }
  if (mobileMenu) {
    mobileMenu.querySelectorAll('a').forEach((a) =>
      a.addEventListener('click', () => setMenu(false))
    );
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navToggle?.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
    }
  });
})();
