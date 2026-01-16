// Enable scroll-reveal styles (keeps content visible when JS is disabled).
document.documentElement.classList.add('reveal-enabled');

document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.getElementById('mainNavbar');
  const hero = document.getElementById('home');
  const pageHero = document.getElementById('page-hero');
  const navbarNav = document.getElementById('navbarNav');

  // Apply animation delay helpers (used by cards)
  document.querySelectorAll('[data-anim-delay]').forEach((el) => {
    const delay = el.getAttribute('data-anim-delay');
    if (delay) {
      el.style.animationDelay = `${delay}s`;
    }
  });

  // Scroll reveal (realtime & berita on landing)
  const revealEls = document.querySelectorAll('.reveal-on-scroll');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.12 }
      );

      revealEls.forEach((el) => observer.observe(el));
    } else {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    }
  }

  // Navbar transparency toggle
  if (navbar) {
    const toggleNavbar = () => {
      const scrolled = window.scrollY > 40;
      const hasHero = hero || pageHero;
      if (hasHero && !scrolled) {
        navbar.classList.remove('nav-solid');
      } else {
        navbar.classList.add('nav-solid');
      }
    };
    toggleNavbar();
    window.addEventListener('scroll', toggleNavbar);
  }

  // Fullscreen mobile nav overlay toggle
  if (navbarNav) {
    const handleShow = () => document.body.classList.add('mobile-nav-open');
    const handleHide = () => document.body.classList.remove('mobile-nav-open');

    navbarNav.addEventListener('shown.bs.collapse', handleShow);
    navbarNav.addEventListener('hidden.bs.collapse', handleHide);

    // auto close when clicking links
    navbarNav.querySelectorAll('.nav-link, .dropdown-item').forEach((el) => {
      el.addEventListener('click', () => {
        if (window.innerWidth < 992 && typeof bootstrap !== 'undefined') {
          const instance = bootstrap.Collapse.getInstance(navbarNav);
          if (instance) {
            instance.hide();
          }
        }
      });
    });

    // ensure fullscreen collapse height recalculates on resize
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 992) {
        document.body.classList.remove('mobile-nav-open');
        const instance = bootstrap.Collapse.getInstance(navbarNav);
        if (instance) {
          instance.hide();
        }
      }
    });
  }

  // Landing hero rotation
  if (hero) {
    const images = [
      hero.dataset.imageMain || hero.style.getPropertyValue('--hero-main') || '',
      hero.dataset.imageAlt1 || '',
      hero.dataset.imageAlt2 || ''
    ].filter(Boolean);

    if (images.length) {
      let idx = 0;
      setInterval(() => {
        idx = (idx + 1) % images.length;
        hero.style.backgroundImage =
          `linear-gradient(120deg, rgba(0,0,0,0.4), rgba(0,0,0,0.55)), url('${images[idx]}')`;
      }, 6000);
    }
  }
});
