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
})();
