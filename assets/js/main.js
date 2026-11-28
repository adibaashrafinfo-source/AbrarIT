/* Abrar IT — site interactions: nav, reveal, counters, testimonials, FAQ, filters */
document.addEventListener('DOMContentLoaded', () => {

  /* ---- Header scroll state ---- */
  const header = document.querySelector('.site-header');
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 10);

    const progress = document.querySelector('.scroll-progress');
    if (progress) {
      const h = document.documentElement;
      const scrolled = (h.scrollTop) / (h.scrollHeight - h.clientHeight) * 100;
      progress.style.width = scrolled + '%';
    }

    const backTop = document.querySelector('.back-to-top');
    if (backTop) backTop.classList.toggle('show', window.scrollY > 500);
  };
  document.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---- Mobile nav toggle ---- */
  const navToggle = document.querySelector('.nav-toggle');
  const mainNav = document.querySelector('.main-nav');
  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      mainNav.classList.toggle('open');
      navToggle.classList.toggle('open');
    });
    document.querySelectorAll('.nav-item.has-dropdown > a').forEach(a => {
      a.addEventListener('click', (e) => {
        if (window.innerWidth <= 860) {
          e.preventDefault();
          a.parentElement.classList.toggle('open');
        }
      });
    });
  }

  /* ---- Hero parallax blobs (fine-pointer, motion-ok devices only) ---- */
  const heroSection = document.querySelector('.hero');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasFinePointer = window.matchMedia('(pointer: fine)').matches;
  if (heroSection && !prefersReducedMotion && hasFinePointer) {
    const blobs = heroSection.querySelectorAll('.hero-blob');
    heroSection.addEventListener('mousemove', (e) => {
      const { innerWidth, innerHeight } = window;
      const x = (e.clientX / innerWidth - 0.5) * 2;
      const y = (e.clientY / innerHeight - 0.5) * 2;
      blobs.forEach((blob, i) => {
        const strength = i === 0 ? 18 : -14;
        blob.style.transform = `translate(${x * strength}px, ${y * strength}px)`;
      });
    });
  }

  /* ---- Back to top ---- */
  const backTop = document.querySelector('.back-to-top');
  if (backTop) {
    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---- Active nav link by current page ---- */
  const path = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href === path || (path === '' && href === 'index.html')) {
      link.classList.add('active');
    }
  });

  /* ---- Scroll reveal via IntersectionObserver ---- */
  const revealIO = ('IntersectionObserver' in window)
    ? new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            revealIO.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' })
    : null;

  window.observeReveals = function observeReveals(root = document) {
    const els = root.querySelectorAll('.reveal, .reveal-scale, .reveal-left, .reveal-right');
    els.forEach(el => (revealIO ? revealIO.observe(el) : el.classList.add('in')));
  };
  window.observeReveals();

  /* ---- Animated counters ---- */
  const counters = document.querySelectorAll('[data-count]');
  const animateCounter = (el) => {
    const target = parseFloat(el.getAttribute('data-count'));
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1600;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = Math.floor(eased * target);
      el.textContent = value + suffix;
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = target + suffix;
    };
    requestAnimationFrame(tick);
  };
  if (counters.length && 'IntersectionObserver' in window) {
    const cio = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          cio.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });
    counters.forEach(c => cio.observe(c));
  }

  /* ---- Testimonial slider ---- */
  const track = document.querySelector('.testi-track');
  if (track) {
    const slides = track.children.length;
    const dotsWrap = document.querySelector('.testi-dots');
    let index = 0;
    if (dotsWrap) {
      for (let i = 0; i < slides; i++) {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', `Show testimonial ${i + 1} of ${slides}`);
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goTo(i));
        dotsWrap.appendChild(dot);
      }
    }
    function goTo(i) {
      index = (i + slides) % slides;
      track.style.transform = `translateX(-${index * 100}%)`;
      if (dotsWrap) {
        [...dotsWrap.children].forEach((d, di) => d.classList.toggle('active', di === index));
      }
    }
    let auto = setInterval(() => goTo(index + 1), 5500);
    track.parentElement.addEventListener('mouseenter', () => clearInterval(auto));
    track.parentElement.addEventListener('mouseleave', () => { auto = setInterval(() => goTo(index + 1), 5500); });
  }

  /* ---- FAQ accordion ---- */
  document.querySelectorAll('.faq-item').forEach(item => {
    const q = item.querySelector('.faq-q');
    const a = item.querySelector('.faq-a');
    q.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      item.parentElement.querySelectorAll('.faq-item').forEach(other => {
        other.classList.remove('open');
        other.querySelector('.faq-a').style.maxHeight = null;
      });
      if (!isOpen) {
        item.classList.add('open');
        a.style.maxHeight = a.scrollHeight + 'px';
      }
    });
  });

  /* ---- Portfolio / grid filter ---- */
  window.bindPortfolioFilters = function bindPortfolioFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        document.querySelectorAll('[data-category]').forEach(card => {
          const show = filter === 'all' || card.getAttribute('data-category') === filter;
          card.style.display = show ? '' : 'none';
        });
      });
    });
  };
  window.bindPortfolioFilters();

  /* ---- Contact form: posts to the CMS backend (see assets/js/cms-config.js) ---- */
  const contactForm = document.querySelector('#contact-form');
  if (contactForm) {
    const note = document.querySelector('#contact-form-note');
    const showNote = (text) => {
      if (!note) return;
      note.textContent = text;
      note.style.display = 'block';
    };

    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = contactForm.querySelector('button[type="submit"]');
      const original = btn.innerHTML;
      if (note) note.style.display = 'none';

      const apiBase = window.CMS_API_BASE;
      if (!apiBase) {
        showNote("This form isn't connected to a backend yet. Once the admin panel is deployed (see cms/README.md) and assets/js/cms-config.js is set, messages sent here will reach the admin inbox. In the meantime, reach us directly via WhatsApp or email below.");
        return;
      }

      const payload = Object.fromEntries(new FormData(contactForm).entries());
      btn.disabled = true;
      btn.innerHTML = 'Sending…';

      try {
        const res = await fetch(apiBase.replace(/\/$/, '') + '/api.php?resource=contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json().catch(() => ({ ok: false }));

        if (res.ok && data.ok) {
          btn.innerHTML = 'Message Sent ✓';
          contactForm.reset();
          setTimeout(() => { btn.innerHTML = original; }, 3200);
        } else {
          btn.innerHTML = original;
          showNote((data.errors && data.errors.join(' ')) || 'Something went wrong sending your message. Please try again.');
        }
      } catch (err) {
        btn.innerHTML = original;
        showNote('Could not reach the server. Please check your connection and try again.');
      } finally {
        btn.disabled = false;
      }
    });
  }

  /* ---- Newsletter (static demo submit) ---- */
  window.bindNewsletterBox = function bindNewsletterBox(box) {
    const btn = box.querySelector('button');
    const input = box.querySelector('input');
    btn.addEventListener('click', () => {
      if (input.value.trim()) {
        input.value = '';
        input.placeholder = 'Subscribed! Thank you.';
        setTimeout(() => (input.placeholder = 'Your email address'), 3000);
      }
    });
  };
  document.querySelectorAll('.newsletter-box').forEach(window.bindNewsletterBox);
});
