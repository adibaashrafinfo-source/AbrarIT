/* Project pages: hovering the desktop or phone mockup scrolls through the
   client's full homepage. Leaving stops it and returns to the top.
   On touch screens a tap starts and stops it. */
document.addEventListener('DOMContentLoaded', () => {
  if (!Element.prototype.animate || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const canHover = matchMedia('(hover: hover)').matches;

  document.querySelectorAll('.pd-scroll[data-full]').forEach((box) => {
    const frame = box.closest('.pd-browser, .pd-phone');
    let long = null;
    let anim = null;
    let active = false;
    let touch = false;

    const load = () => {
      if (long) return;
      long = new Image();
      long.className = 'pd-long';
      long.alt = '';
      long.decoding = 'async';
      long.onload = () => { box.append(long); if (active) run(); };
      long.src = box.dataset.full;
    };

    const offset = () => (long ? new DOMMatrixReadOnly(getComputedStyle(long).transform).m42 : 0);

    const move = (to, duration, easing) => {
      const from = offset();
      if (anim) anim.cancel();
      anim = long.animate(
        [{ transform: `translateY(${from}px)` }, { transform: `translateY(${to}px)` }],
        { duration, easing, fill: 'forwards' }
      );
      return anim;
    };

    const run = () => {
      const end = box.clientHeight - long.offsetHeight;
      if (end >= 0) return;
      long.classList.add('on');
      // Steady reading pace, based on the size of the frame
      move(end, Math.max(2500, ((offset() - end) / (box.clientHeight * 0.55)) * 1000), 'linear');
    };

    const start = () => {
      active = true;
      frame.classList.add('is-scrolling');
      if (long && long.isConnected) run(); else load();
    };

    const stop = () => {
      active = false;
      frame.classList.remove('is-scrolling');
      if (!long || !long.isConnected) return;
      const back = move(0, 700, 'cubic-bezier(.22,1,.36,1)');
      back.onfinish = () => { if (!active) long.classList.remove('on'); };
    };

    box.dataset.hint = canHover ? 'Hover to scroll' : 'Tap to scroll';

    frame.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') start(); });
    frame.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') stop(); });
    frame.addEventListener('focus', () => { if (frame.matches(':focus-visible')) start(); });
    frame.addEventListener('blur', () => { if (active) stop(); });
    frame.addEventListener('pointerdown', (e) => { touch = e.pointerType !== 'mouse'; });
    frame.addEventListener('click', (e) => {
      if (!touch) return;
      e.preventDefault();
      if (active) stop(); else start();
    });

    // Fetch ahead on desktop so the scroll starts at once
    if (canHover && !(navigator.connection && navigator.connection.saveData)) {
      window.addEventListener('load', () => setTimeout(load, 1200));
    }
  });
});
