import { animate, createScope, stagger } from './vendor/anime.esm.min.js';

export function startMotion() {
  const preference = matchMedia('(prefers-reduced-motion: reduce)');
  if (preference.matches) return;

  const narrow = matchMedia('(max-width: 600px)').matches;
  const scope = createScope();
  const listeners = new AbortController();
  const ease = 'outQuart';

  function reveal(group) {
    const hero = group.hasAttribute('data-motion-hero');
    const items = group.querySelectorAll('[data-motion-item]');
    const photo = group.querySelector('[data-motion-photo]');
    scope.addOnce(() => {
      if (items.length) {
        animate(items, {
          opacity: [hero ? .76 : .52, 1],
          y: [hero ? (narrow ? 22 : 38) : (narrow ? 16 : 30), 0],
          delay: stagger(hero ? 160 : 135),
          duration: hero ? 2100 : 1900,
          ease: 'outCubic',
        });
      }
      if (photo) {
        animate(photo, {
          scale: [hero ? (narrow ? 1.025 : 1.04) : 1.045, 1],
          duration: hero ? 3200 : 2100,
          ease,
        });
      }
    });
  }

  const observer = new IntersectionObserver((entries) => {
    for (const entry of entries) {
      if (entry.isIntersecting) {
        observer.unobserve(entry.target);
        reveal(entry.target);
      }
    }
  }, { threshold: .12 });
  document.querySelectorAll('[data-motion-hero], [data-motion-group]').forEach((group) => observer.observe(group));

  scope.addOnce(() => {
    const header = [...document.querySelectorAll('.topbar .brand, .desktop-nav a, .topbar-actions, .mobile-nav')]
      .filter((element) => element.getClientRects().length !== 0);
    if (header.length && !location.hash) {
      animate(header, { opacity: [.8, 1], y: [-12, 0], delay: stagger(72), duration: 1050, ease });
    }
  });

  document.addEventListener('pointerover', (event) => {
    if (event.pointerType === 'touch' || !(event.target instanceof Element)) return;
    const action = event.target.closest('[data-motion-icon]');
    if (!action || (event.relatedTarget instanceof Node && action.contains(event.relatedTarget))) return;
    const icon = action.querySelector('.icon');
    if (icon) scope.addOnce(() => animate(icon, { rotate: [-10, 10, 0], scale: [1, 1.12, 1], duration: 900, ease }));
  }, { signal: listeners.signal });

  document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;
    const button = event.target.closest('.button-emerald');
    if (button && !button.matches(':disabled')) {
      scope.addOnce(() => animate(button, { scale: [.96, 1], duration: 550, ease }));
    }
  }, { signal: listeners.signal });

  document.addEventListener('toggle', (event) => {
    if (!(event.target instanceof HTMLDetailsElement) || !event.target.matches('.faq-list details[open]')) return;
    const answer = event.target.querySelector('p');
    if (answer) scope.addOnce(() => animate(answer, { opacity: [.62, 1], y: [-7, 0], duration: 430, ease }));
  }, { capture: true, signal: listeners.signal });

  preference.addEventListener('change', (event) => {
    if (event.matches) {
      observer.disconnect();
      listeners.abort();
      scope.revert();
    }
  }, { signal: listeners.signal });
}
