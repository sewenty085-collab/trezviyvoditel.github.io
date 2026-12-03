function analyticsGoal(name) {
  const counter = document.documentElement.dataset.metricaId;
  if (counter && typeof window.ym === 'function') window.ym(Number(counter), 'reachGoal', name);
}

function startAnalytics() {
  const counter = document.documentElement.dataset.metricaId;
  if (!counter) return;

  window.ym = window.ym || function (...args) { (window.ym.a ||= []).push(args); };
  window.ym.l = Date.now();
  const script = document.createElement('script');
  script.src = 'https://mc.yandex.ru/metrika/tag.js';
  script.async = true;
  document.head.append(script);
  window.ym(Number(counter), 'init', { webvisor: false, clickmap: false, trackLinks: false });
}

const menu = document.querySelector('.mobile-nav');
const order = document.getElementById('order');
let orderModule;

function openOrderForm() {
  orderModule ||= import('./order.js').catch((error) => {
    orderModule = undefined;
    console.warn('Форма недоступна:', error.message);
  });
}

if (order) {
  if (location.hash === '#order' || typeof IntersectionObserver !== 'function') {
    openOrderForm();
  } else {
    const formObserver = new IntersectionObserver((entries) => {
      if (!entries.some((entry) => entry.isIntersecting)) return;
      formObserver.disconnect();
      openOrderForm();
    }, { rootMargin: '460px 0px' });
    formObserver.observe(order);
  }
}

document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) return;
  const action = event.target.closest('a');
  if (menu?.open && (!menu.contains(event.target) || action)) menu.open = false;
  if (!action) return;

  if (action.dataset.goal) analyticsGoal(action.dataset.goal);
  if (!action.dataset.order || !order) return;

  const service = action.dataset.order;
  order.dataset.requestedService = service;
  order.dispatchEvent(new CustomEvent('pilot:service', { detail: service }));
  openOrderForm();
  analyticsGoal('order_open_' + service);
});
document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && menu?.open) {
    menu.open = false;
    menu.querySelector('summary').focus();
  }
});
document.addEventListener('pilot:goal', (event) => analyticsGoal(event.detail));
startAnalytics();

function scheduleMotion() {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches || typeof IntersectionObserver !== 'function'
      || !document.querySelector('[data-motion-hero], [data-motion-group]')) return;

  const loadMotion = () => import('./motion.js')
    .then(({ startMotion }) => startMotion())
    .catch((error) => console.warn('Анимации недоступны:', error.message));
  const afterLoad = () => {
    if (typeof requestIdleCallback === 'function') requestIdleCallback(loadMotion, { timeout: 500 });
    else requestAnimationFrame(loadMotion);
  };
  if (document.readyState === 'complete') afterLoad();
  else window.addEventListener('load', afterLoad, { once: true });
}

scheduleMotion();
