/* Plays the page illustrations only while they are on screen.
   Without JavaScript or with reduced motion they show their finished state. */
document.addEventListener('DOMContentLoaded', () => {
  if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) e.target.classList.add('il-play');
    e.target.classList.toggle('il-paused', !e.isIntersecting);
  }), { threshold: 0.15 });
  document.querySelectorAll('.il').forEach((el) => io.observe(el));
});
