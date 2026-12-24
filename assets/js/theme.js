/* Light / dark theme. Loaded in <head> so the saved theme applies before the
   first paint. Light is the default; the visitor's choice is remembered. */
(() => {
  const KEY = 'abrarit-theme';
  const root = document.documentElement;
  const read = () => { try { return localStorage.getItem(KEY); } catch (err) { return null; } };
  const isDark = () => root.dataset.theme === 'dark';

  const apply = (dark) => {
    if (dark) root.dataset.theme = 'dark'; else delete root.dataset.theme;
    const btn = document.querySelector('.theme-toggle');
    if (btn) {
      const label = dark ? 'Switch to light mode' : 'Switch to dark mode';
      btn.setAttribute('aria-label', label);
      btn.title = label;
    }
  };

  apply(read() === 'dark');

  document.addEventListener('DOMContentLoaded', () => {
    const actions = document.querySelector('.header-actions');
    if (!actions) return;
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'theme-toggle';
    btn.innerHTML = '<svg class="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 14.2A8.5 8.5 0 119.8 3.5a6.8 6.8 0 0010.7 10.7z"/></svg><svg class="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>';
    actions.prepend(btn);
    apply(isDark());
    btn.addEventListener('click', () => {
      const dark = !isDark();
      apply(dark);
      try { localStorage.setItem(KEY, dark ? 'dark' : 'light'); } catch (err) { /* private mode */ }
    });
  });

  // Keep other open tabs in step
  window.addEventListener('storage', (e) => { if (e.key === KEY) apply(e.newValue === 'dark'); });
})();
